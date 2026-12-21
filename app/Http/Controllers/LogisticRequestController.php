<?php

namespace App\Http\Controllers;

use App\Enums\RequestStatus;
use App\Models\Event;
use App\Models\Item;
use App\Models\LogisticRequest;
use App\Models\RequestDetail;
use App\Services\ActivityLogger;
use App\Services\LogisticsRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class LogisticRequestController extends Controller
{
    public function __construct(
        private readonly LogisticsRequestService $logisticsService,
        private readonly ActivityLogger $activityLogger,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', LogisticRequest::class);

        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $requests = LogisticRequest::query()
            ->with(['event', 'coordinator', 'details'])
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->where('coordinator_id', $user->id))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('request_number', 'like', "%{$search}%")
                        ->orWhere('destination', 'like', "%{$search}%")
                        ->orWhereHas('event', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = RequestStatus::cases();

        return view('logistics.index', compact('requests', 'statuses', 'search', 'status'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', LogisticRequest::class);

        $user = $request->user();
        $events = Event::query()
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->where('coordinator_id', $user->id))
            ->orderByDesc('start_date')
            ->get();

        $items = Item::with('category')->orderBy('name')->get();

        return view('logistics.create', compact('events', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', LogisticRequest::class);

        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'delivery_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'action' => ['nullable', Rule::in(['draft', 'submit'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'distinct', 'exists:items,id'],
            'items.*.requested_qty' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $user = $request->user();

        if ($user->isKoordinatorEvent() && $event->coordinator_id !== $user->id) {
            abort(403, 'Anda tidak dapat membuat permintaan untuk event koordinator lain.');
        }

        if ($event->status === \App\Enums\EventStatus::Cancelled) {
            return back()->withInput()->with('error', 'Tidak dapat membuat permintaan logistik untuk event yang dibatalkan.');
        }

        $logisticRequest = DB::transaction(function () use ($validated, $user) {
            $req = LogisticRequest::create([
                'request_number' => $this->logisticsService->generateRequestNumber(),
                'event_id' => $validated['event_id'],
                'coordinator_id' => $user->id,
                'requested_date' => now()->toDateString(),
                'delivery_date' => $validated['delivery_date'],
                'destination' => $validated['destination'],
                'notes' => $validated['notes'] ?? null,
                'status' => RequestStatus::Draft,
            ]);

            foreach ($validated['items'] as $row) {
                RequestDetail::create([
                    'logistic_request_id' => $req->id,
                    'item_id' => $row['item_id'],
                    'requested_qty' => $row['requested_qty'],
                    'notes' => $row['notes'] ?? null,
                ]);
            }

            $this->activityLogger->log($user, 'request_created', 'logistics', "Draft permintaan {$req->request_number} dibuat.", $req, $req->request_number);

            return $req;
        });

        if (($validated['action'] ?? 'draft') === 'submit') {
            $this->logisticsService->submit($logisticRequest, $user);

            return redirect()->route('logistics.show', $logisticRequest)->with('success', "Permintaan {$logisticRequest->request_number} berhasil diajukan.");
        }

        return redirect()->route('logistics.show', $logisticRequest)->with('success', "Draft permintaan {$logisticRequest->request_number} berhasil disimpan.");
    }

    public function show(LogisticRequest $logistic): View
    {
        Gate::authorize('view', $logistic);

        $logistic->load(['event', 'coordinator', 'reviewer', 'details.item.category', 'borrowing', 'distributions.fieldOfficer']);

        return view('logistics.show', compact('logistic'));
    }

    public function edit(LogisticRequest $logistic): View
    {
        Gate::authorize('update', $logistic);

        $logistic->load('details');
        $user = auth()->user();
        $events = Event::query()
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->where('coordinator_id', $user->id))
            ->orderByDesc('start_date')
            ->get();
        $items = Item::with('category')->orderBy('name')->get();

        return view('logistics.edit', compact('logistic', 'events', 'items'));
    }

    public function update(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('update', $logistic);

        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'delivery_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'distinct', 'exists:items,id'],
            'items.*.requested_qty' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($logistic, $validated) {
            $logistic->update([
                'event_id' => $validated['event_id'],
                'delivery_date' => $validated['delivery_date'],
                'destination' => $validated['destination'],
                'notes' => $validated['notes'] ?? null,
            ]);

            $logistic->details()->delete();
            foreach ($validated['items'] as $row) {
                RequestDetail::create([
                    'logistic_request_id' => $logistic->id,
                    'item_id' => $row['item_id'],
                    'requested_qty' => $row['requested_qty'],
                    'notes' => $row['notes'] ?? null,
                ]);
            }
        });

        return redirect()->route('logistics.show', $logistic)->with('success', "Permintaan {$logistic->request_number} berhasil diperbarui.");
    }

    public function submit(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('submit', $logistic);

        try {
            $this->logisticsService->submit($logistic, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Permintaan {$logistic->request_number} berhasil diajukan.");
    }

    public function stockCheck(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('review', $logistic);

        try {
            $this->logisticsService->markStockCheck($logistic, $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status diubah ke Stock Check.');
    }

    public function approve(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('review', $logistic);

        $validated = $request->validate([
            'approved_qty' => ['nullable', 'array'],
            'approved_qty.*' => ['integer', 'min:1'],
        ]);

        try {
            $this->logisticsService->approve($logistic, $request->user(), $validated['approved_qty'] ?? null);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Permintaan {$logistic->request_number} disetujui dan stok berhasil dialokasikan.");
    }

    public function reject(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('review', $logistic);

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        try {
            $this->logisticsService->reject($logistic, $request->user(), $validated['rejection_reason']);
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Permintaan {$logistic->request_number} telah ditolak.");
    }

    public function transition(Request $request, LogisticRequest $logistic): RedirectResponse
    {
        Gate::authorize('review', $logistic);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(RequestStatus::class)],
        ]);

        try {
            $this->logisticsService->transition($logistic, RequestStatus::from($validated['status']), $request->user());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status permintaan logistik diperbarui.');
    }
}
