<?php

namespace App\Http\Controllers;

use App\Enums\DistributionStatus;
use App\Enums\RequestStatus;
use App\Enums\UserRole;
use App\Models\Distribution;
use App\Models\LogisticRequest;
use App\Models\User;
use App\Services\DistributionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class DistributionController extends Controller
{
    public function __construct(
        private readonly DistributionService $distributionService,
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Distribution::class);

        $user = $request->user();
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));

        $distributions = Distribution::query()
            ->with(['event', 'fieldOfficer', 'logisticRequest'])
            ->when($user->isPetugasLapangan(), fn ($q) => $q->where('field_officer_id', $user->id))
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->whereHas('event', fn ($eq) => $eq->where('coordinator_id', $user->id)))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('distribution_number', 'like', "%{$search}%")
                        ->orWhere('destination', 'like', "%{$search}%")
                        ->orWhereHas('event', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = DistributionStatus::cases();

        return view('distributions.index', compact('distributions', 'statuses', 'status', 'search'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Distribution::class);

        $requests = LogisticRequest::query()
            ->with('event')
            ->whereIn('status', [
                RequestStatus::Approved,
                RequestStatus::Preparation,
                RequestStatus::ReadyForDistribution,
            ])
            ->whereDoesntHave('distributions')
            ->latest()
            ->get();

        $selectedRequestId = $request->query('request_id');
        $officers = User::where('role', UserRole::PetugasLapangan)->where('is_active', true)->orderBy('name')->get();

        return view('distributions.create', compact('requests', 'officers', 'selectedRequestId'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Distribution::class);

        $validated = $request->validate([
            'logistic_request_id' => ['required', 'exists:logistic_requests,id'],
            'field_officer_id' => ['nullable', Rule::exists('users', 'id')->where('role', UserRole::PetugasLapangan->value)->where('is_active', true)],
            'delivery_date' => ['required', 'date'],
            'destination' => ['required', 'string', 'max:255'],
            'sender_name' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $logisticRequest = LogisticRequest::findOrFail($validated['logistic_request_id']);

        try {
            $distribution = $this->distributionService->createFromRequest(
                $logisticRequest,
                $request->user(),
                $validated['field_officer_id'] ?? null,
                $validated['delivery_date'],
                $validated['destination'],
                $validated['sender_name'] ?? null,
                $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('distributions.show', $distribution)->with('success', "Distribusi {$distribution->distribution_number} berhasil dibuat.");
    }

    public function show(Distribution $distribution): View
    {
        Gate::authorize('view', $distribution);

        $distribution->load(['event', 'fieldOfficer', 'logisticRequest.borrowing', 'details.item', 'statusHistories.user']);

        return view('distributions.show', compact('distribution'));
    }

    public function updateStatus(Request $request, Distribution $distribution): RedirectResponse
    {
        Gate::authorize('updateStatus', $distribution);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(DistributionStatus::class)],
            'receiver_name' => ['nullable', 'string', 'max:255'],
            'receiver_phone' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
            'handover_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $photoPath = null;
        if ($request->hasFile('handover_photo')) {
            $file = $request->file('handover_photo');
            if (@getimagesize($file->getRealPath()) === false) {
                return back()->withErrors(['handover_photo' => 'File foto bukti serah terima tidak valid.']);
            }
            $photoPath = $file->store('handovers', 'public');
        }

        try {
            $this->distributionService->transitionStatus(
                $distribution,
                DistributionStatus::from($validated['status']),
                $request->user(),
                [
                    'receiver_name' => $validated['receiver_name'] ?? null,
                    'receiver_phone' => $validated['receiver_phone'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'handover_photo_path' => $photoPath,
                ]
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status distribusi {$distribution->distribution_number} berhasil diperbarui.");
    }

    public function suratJalan(Distribution $distribution): View
    {
        Gate::authorize('view', $distribution);

        $distribution->load(['event', 'fieldOfficer', 'logisticRequest', 'details.item.category']);

        return view('distributions.surat-jalan', compact('distribution'));
    }

    public function suratJalanPdf(Distribution $distribution): Response
    {
        Gate::authorize('view', $distribution);

        $distribution->load(['event', 'fieldOfficer', 'logisticRequest', 'details.item.category']);

        $pdf = Pdf::loadView('distributions.surat-jalan-pdf', compact('distribution'))
            ->setPaper('a4', 'portrait');

        return $pdf->download("Surat-Jalan-{$distribution->distribution_number}.pdf");
    }
}
