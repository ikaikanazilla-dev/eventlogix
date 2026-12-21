<?php

namespace App\Services;

use App\Enums\BorrowingStatus;
use App\Enums\RequestStatus;
use App\Enums\StockMovementType;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Item;
use App\Models\LogisticRequest;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LogisticsRequestService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly NotificationService $notificationService,
    ) {}

    public function generateRequestNumber(): string
    {
        $year = now()->format('Y');
        $next = (int) LogisticRequest::withTrashed()->max('id') + 1;

        do {
            $num = sprintf('REQ-%s-%04d', $year, $next);
            $exists = LogisticRequest::withTrashed()->where('request_number', $num)->exists();
            $next++;
        } while ($exists);

        return $num;
    }

    public function generateBorrowingNumber(): string
    {
        $year = now()->format('Y');
        $next = (int) Borrowing::max('id') + 1;

        do {
            $num = sprintf('BRW-%s-%04d', $year, $next);
            $exists = Borrowing::where('borrowing_number', $num)->exists();
            $next++;
        } while ($exists);

        return $num;
    }

    public function submit(LogisticRequest $request, User $actor): LogisticRequest
    {
        return DB::transaction(function () use ($request, $actor) {
            /** @var LogisticRequest $locked */
            $locked = LogisticRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo(RequestStatus::Submitted)) {
                throw new InvalidArgumentException("Permintaan dengan status {$locked->status->label()} tidak dapat diajukan.");
            }

            if ($locked->details()->count() === 0) {
                throw new InvalidArgumentException('Permintaan logistik harus memiliki minimal satu item.');
            }

            if ($locked->event && $locked->event->status === \App\Enums\EventStatus::Cancelled) {
                throw new InvalidArgumentException('Tidak dapat mengajukan permintaan logistik untuk event yang sudah dibatalkan.');
            }

            $locked->status = RequestStatus::Submitted;
            $locked->requested_date = now()->toDateString();
            $locked->save();

            $this->activityLogger->log(
                $actor,
                'request_submitted',
                'logistics',
                "Permintaan logistik {$locked->request_number} diajukan untuk event {$locked->event->name}.",
                $locked,
                $locked->request_number,
            );

            $this->notificationService->notifyRoles(
                ['admin_gudang', 'manajer'],
                'Permintaan Logistik Baru',
                "{$actor->name} mengajukan permintaan {$locked->request_number} untuk {$locked->event->name}.",
                'logistics',
                route('logistics.show', $locked),
            );

            return $locked->fresh(['details.item', 'event']);
        });
    }

    public function markStockCheck(LogisticRequest $request, User $actor): LogisticRequest
    {
        return $this->simpleTransition($request, RequestStatus::StockCheck, $actor, 'request_stock_check', 'Pemeriksaan stok dimulai.');
    }

    /**
     * Approve request, lock inventory rows, allocate stock, and create Borrowing record.
     *
     * @param  array<int, int>|null  $approvedQuantities  Map of [request_detail_id => approved_qty]
     */
    public function approve(LogisticRequest $request, User $actor, ?array $approvedQuantities = null): LogisticRequest
    {
        return DB::transaction(function () use ($request, $actor, $approvedQuantities) {
            /** @var LogisticRequest $locked */
            $locked = LogisticRequest::query()
                ->with(['details', 'event', 'coordinator'])
                ->whereKey($request->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === RequestStatus::Approved || $locked->borrowing()->exists()) {
                throw new InvalidArgumentException("Permintaan {$locked->request_number} sudah pernah disetujui.");
            }

            if (! $locked->status->canTransitionTo(RequestStatus::Approved)) {
                throw new InvalidArgumentException("Transisi status dari {$locked->status->label()} ke Approved tidak diizinkan.");
            }

            $itemIds = $locked->details->pluck('item_id')->sort()->values()->all();
            $lockedItems = Item::query()
                ->whereIn('id', $itemIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $allocations = [];
            foreach ($locked->details as $detail) {
                $qty = $approvedQuantities !== null && array_key_exists($detail->id, $approvedQuantities)
                    ? (int) $approvedQuantities[$detail->id]
                    : (int) $detail->requested_qty;

                if ($qty <= 0 || $qty > $detail->requested_qty) {
                    throw new InvalidArgumentException("Jumlah disetujui untuk item #{$detail->item_id} tidak valid ({$qty}).");
                }

                /** @var Item|null $item */
                $item = $lockedItems->get($detail->item_id);
                if (! $item) {
                    throw new InvalidArgumentException("Item #{$detail->item_id} tidak ditemukan.");
                }

                if ($item->available_stock < $qty) {
                    throw new InvalidArgumentException(
                        "Stok {$item->name} ({$item->code}) tidak mencukupi. Diminta/Disetujui: {$qty}, Tersedia saat ini: {$item->available_stock}."
                    );
                }

                $allocations[] = [
                    'detail' => $detail,
                    'item' => $item,
                    'qty' => $qty,
                ];
            }

            $locked->status = RequestStatus::Approved;
            $locked->reviewed_by = $actor->id;
            $locked->reviewed_at = now();
            $locked->rejection_reason = null;
            $locked->save();

            $borrowing = Borrowing::create([
                'borrowing_number' => $this->generateBorrowingNumber(),
                'logistic_request_id' => $locked->id,
                'event_id' => $locked->event_id,
                'borrower_id' => $locked->coordinator_id,
                'borrowed_date' => now()->toDateString(),
                'expected_return_date' => $locked->event->end_date->copy()->addDay()->toDateString(),
                'status' => BorrowingStatus::Active,
                'notes' => "Alokasi otomatis dari persetujuan {$locked->request_number}",
            ]);

            foreach ($allocations as $row) {
                /** @var \App\Models\RequestDetail $detail */
                $detail = $row['detail'];
                /** @var Item $item */
                $item = $row['item'];
                $qty = $row['qty'];

                $prevAvail = $item->available_stock;
                $item->available_stock -= $qty;
                $item->borrowed_stock += $qty;
                $item->save();

                $detail->approved_qty = $qty;
                $detail->fulfilled_qty = $qty;
                $detail->save();

                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'item_id' => $item->id,
                    'allocated_qty' => $qty,
                    'returned_good_qty' => 0,
                    'returned_damaged_qty' => 0,
                ]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $actor->id,
                    'type' => StockMovementType::BorrowOut,
                    'quantity' => $qty,
                    'previous_available' => $prevAvail,
                    'new_available' => $item->available_stock,
                    'previous_total' => $item->total_stock,
                    'new_total' => $item->total_stock,
                    'reference_type' => Borrowing::class,
                    'reference_id' => $borrowing->id,
                    'reference_code' => $borrowing->borrowing_number,
                    'reason' => "Alokasi logistik {$locked->request_number} untuk {$locked->event->name}",
                ]);
            }

            $this->activityLogger->log(
                $actor,
                'request_approved',
                'logistics',
                "Permintaan {$locked->request_number} disetujui dan stok dialokasikan ({$borrowing->borrowing_number}).",
                $locked,
                $locked->request_number,
            );

            $this->notificationService->notifyUser(
                $locked->coordinator,
                'Permintaan Logistik Disetujui',
                "Permintaan {$locked->request_number} telah disetujui dan siap dipersiapkan.",
                'logistics',
                route('logistics.show', $locked),
            );

            return $locked->fresh(['details.item', 'borrowing']);
        });
    }

    public function reject(LogisticRequest $request, User $actor, string $reason): LogisticRequest
    {
        return DB::transaction(function () use ($request, $actor, $reason) {
            /** @var LogisticRequest $locked */
            $locked = LogisticRequest::query()->with('coordinator')->whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo(RequestStatus::Rejected)) {
                throw new InvalidArgumentException("Permintaan dengan status {$locked->status->label()} tidak dapat ditolak.");
            }

            $locked->status = RequestStatus::Rejected;
            $locked->reviewed_by = $actor->id;
            $locked->reviewed_at = now();
            $locked->rejection_reason = $reason;
            $locked->save();

            $this->activityLogger->log(
                $actor,
                'request_rejected',
                'logistics',
                "Permintaan {$locked->request_number} ditolak: {$reason}",
                $locked,
                $locked->request_number,
            );

            $this->notificationService->notifyUser(
                $locked->coordinator,
                'Permintaan Logistik Ditolak',
                "Permintaan {$locked->request_number} ditolak. Alasan: {$reason}",
                'logistics',
                route('logistics.show', $locked),
            );

            return $locked;
        });
    }

    public function transition(LogisticRequest $request, RequestStatus $nextStatus, User $actor): LogisticRequest
    {
        return $this->simpleTransition($request, $nextStatus, $actor, 'request_' . $nextStatus->value, "Status diubah ke {$nextStatus->label()}.");
    }

    private function simpleTransition(LogisticRequest $request, RequestStatus $nextStatus, User $actor, string $action, string $summaryPrefix): LogisticRequest
    {
        return DB::transaction(function () use ($request, $nextStatus, $actor, $action, $summaryPrefix) {
            /** @var LogisticRequest $locked */
            $locked = LogisticRequest::query()->whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($nextStatus)) {
                throw new InvalidArgumentException("Transisi status dari {$locked->status->label()} ke {$nextStatus->label()} tidak valid.");
            }

            $locked->status = $nextStatus;
            $locked->save();

            $this->activityLogger->log(
                $actor,
                $action,
                'logistics',
                "{$locked->request_number}: {$summaryPrefix}",
                $locked,
                $locked->request_number,
            );

            return $locked;
        });
    }
}
