<?php

namespace App\Http\Controllers;

use App\Enums\BorrowingStatus;
use App\Enums\ItemCondition;
use App\Models\Borrowing;
use App\Services\BorrowingReturnService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class BorrowingController extends Controller
{
    public function __construct(
        private readonly BorrowingReturnService $returnService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $status = $request->query('status');
        $search = trim((string) $request->query('search', ''));

        $borrowings = Borrowing::query()
            ->with(['event', 'borrower', 'logisticRequest', 'details'])
            ->when($user->isKoordinatorEvent(), fn ($q) => $q->where('borrower_id', $user->id))
            ->when($user->isPetugasLapangan(), fn ($q) => $q->whereHas('logisticRequest.distributions', fn ($dq) => $dq->where('field_officer_id', $user->id)))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('borrowing_number', 'like', "%{$search}%")
                        ->orWhereHas('event', fn ($eq) => $eq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $statuses = BorrowingStatus::cases();

        return view('borrowings.index', compact('borrowings', 'statuses', 'status', 'search'));
    }

    public function show(Borrowing $borrowing): View
    {
        $user = auth()->user();
        if ($user->isKoordinatorEvent() && $borrowing->borrower_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke peminjaman ini.');
        }
        if ($user->isPetugasLapangan() && ! $borrowing->logisticRequest?->distributions()->where('field_officer_id', $user->id)->exists()) {
            abort(403, 'Anda tidak ditugaskan pada distribusi untuk peminjaman ini.');
        }

        $borrowing->load([
            'event',
            'borrower',
            'logisticRequest.distributions',
            'details.item',
            'returnRecords.inspector',
            'returnRecords.details.item',
        ]);

        $conditions = ItemCondition::cases();

        return view('borrowings.show', compact('borrowing', 'conditions'));
    }

    public function processReturn(Request $request, Borrowing $borrowing): RedirectResponse
    {
        $user = $request->user();
        if ($user->isPetugasLapangan() && ! $borrowing->logisticRequest?->distributions()->where('field_officer_id', $user->id)->exists()) {
            abort(403, 'Anda tidak ditugaskan pada distribusi untuk peminjaman ini.');
        }
        $validated = $request->validate([
            'distribution_id' => ['nullable', 'exists:distributions,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.borrowing_detail_id' => ['required', 'exists:borrowing_details,id'],
            'items.*.returned_qty' => ['required', 'integer', 'min:0', 'max:10000'],
            'items.*.condition' => ['required', Rule::enum(ItemCondition::class)],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $record = $this->returnService->processReturn(
                $borrowing,
                $request->user(),
                $validated['items'],
                $validated['distribution_id'] ?? null,
                $validated['notes'] ?? null
            );
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('borrowings.show', $borrowing)->with('success', "Pengembalian {$record->return_number} berhasil dicatat.");
    }
}
