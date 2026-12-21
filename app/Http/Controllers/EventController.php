<?php

namespace App\Http\Controllers;

use App\Enums\EventStatus;
use App\Enums\UserRole;
use App\Models\Event;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Event::class);

        $user = $request->user();
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $sort = $request->query('sort', 'start_date');
        $direction = $request->query('direction', 'desc') === 'asc' ? 'asc' : 'desc';

        $allowedSorts = ['code', 'name', 'start_date', 'end_date', 'status'];
        if (! in_array($sort, $allowedSorts, true)) {
            $sort = 'start_date';
        }

        $events = Event::query()
            ->with('coordinator')
            ->withCount('logisticRequests')
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->where('coordinator_id', $user->id))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%")
                        ->orWhere('organizer', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderBy($sort, $direction)
            ->paginate(12)
            ->withQueryString();

        $statuses = EventStatus::cases();

        return view('events.index', compact('events', 'statuses', 'search', 'status', 'sort', 'direction'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Event::class);

        $statuses = EventStatus::cases();
        $coordinators = User::where('role', UserRole::KoordinatorEvent)->where('is_active', true)->orderBy('name')->get();
        $suggestedCode = $this->generateCode();

        return view('events.create', compact('statuses', 'coordinators', 'suggestedCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:40', 'unique:events,code'],
            'name' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(EventStatus::class)],
            'coordinator_id' => ['nullable', Rule::exists('users', 'id')->where('role', UserRole::KoordinatorEvent->value)->where('is_active', true)],
        ]);

        $user = $request->user();
        $coordinatorId = $user->isAdminGudang() && ! empty($validated['coordinator_id'])
            ? (int) $validated['coordinator_id']
            : $user->id;

        $event = Event::create([
            'coordinator_id' => $coordinatorId,
            'code' => ! empty($validated['code']) ? strtoupper(trim($validated['code'])) : $this->generateCode(),
            'name' => $validated['name'],
            'organizer' => $validated['organizer'],
            'location' => $validated['location'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
        ]);

        $this->activityLogger->log($user, 'event_created', 'events', "Event {$event->name} ({$event->code}) dibuat.", $event, $event->code);

        return redirect()->route('events.show', $event)->with('success', "Event {$event->name} berhasil dibuat.");
    }

    public function show(Event $event): View
    {
        Gate::authorize('view', $event);

        $event->load(['coordinator', 'logisticRequests.details.item', 'distributions.fieldOfficer', 'borrowings']);

        return view('events.show', compact('event'));
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);

        $statuses = EventStatus::cases();
        $coordinators = User::where('role', UserRole::KoordinatorEvent)->where('is_active', true)->orderBy('name')->get();

        return view('events.edit', compact('event', 'statuses', 'coordinators'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('events', 'code')->ignore($event->id)],
            'name' => ['required', 'string', 'max:255'],
            'organizer' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(EventStatus::class)],
            'coordinator_id' => ['nullable', Rule::exists('users', 'id')->where('role', UserRole::KoordinatorEvent->value)->where('is_active', true)],
        ]);

        $user = $request->user();
        if (! $user->isAdminGudang()) {
            unset($validated['coordinator_id']);
        }
        $validated['code'] = strtoupper(trim($validated['code']));

        $event->update($validated);

        $this->activityLogger->log($user, 'event_updated', 'events', "Event {$event->name} ({$event->code}) diperbarui.", $event, $event->code);

        return redirect()->route('events.show', $event)->with('success', "Event {$event->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('delete', $event);

        if ($event->logisticRequests()->exists()) {
            return back()->with('error', 'Event tidak dapat dihapus karena sudah memiliki permintaan logistik terkait.');
        }

        $event->delete();
        $this->activityLogger->log($request->user(), 'event_deleted', 'events', "Event {$event->name} ({$event->code}) dihapus.", $event, $event->code);

        return redirect()->route('events.index')->with('success', "Event {$event->name} berhasil dihapus.");
    }

    private function generateCode(): string
    {
        $year = now()->format('Y');
        $next = (int) Event::withTrashed()->max('id') + 1;

        do {
            $code = sprintf('EVT-%s-%03d', $year, $next);
            $exists = Event::withTrashed()->where('code', $code)->exists();
            $next++;
        } while ($exists);

        return $code;
    }
}
