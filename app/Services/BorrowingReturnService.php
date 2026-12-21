<?php

namespace App\Services;

use App\Enums\BorrowingStatus;
use App\Enums\ItemCondition;
use App\Enums\StockMovementType;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\ConditionLog;
use App\Models\Item;
use App\Models\ReturnRecord;
use App\Models\ReturnRecordDetail;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BorrowingReturnService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly NotificationService $notificationService,
    ) {}

    public function generateReturnNumber(): string
    {
        $year = now()->format('Y');
        $next = (int) ReturnRecord::max('id') + 1;

        do {
            $num = sprintf('RET-%s-%04d', $year, $next);
            $exists = ReturnRecord::where('return_number', $num)->exists();
            $next++;
        } while ($exists);

        return $num;
    }

    /**
     * Process full or partial return with condition inspection.
     *
     * @param  array<int, array{borrowing_detail_id:int, returned_qty:int, condition:string, notes?:string|null, photo_path?:string|null}>  $itemsPayload
     */
    public function processReturn(
        Borrowing $borrowing,
        User $inspector,
        array $itemsPayload,
        ?int $distributionId = null,
        ?string $notes = null,
    ): ReturnRecord {
        $filtered = array_values(array_filter($itemsPayload, fn (array $row) => (int) ($row['returned_qty'] ?? 0) > 0));
        if (empty($filtered)) {
            throw new InvalidArgumentException('Minimal satu item harus memiliki jumlah pengembalian lebih dari 0.');
        }

        return DB::transaction(function () use ($borrowing, $inspector, $filtered, $distributionId, $notes) {
            /** @var Borrowing $lockedBorrowing */
            $lockedBorrowing = Borrowing::query()
                ->with(['details', 'event'])
                ->whereKey($borrowing->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBorrowing->status === BorrowingStatus::Returned) {
                throw new InvalidArgumentException("Peminjaman {$lockedBorrowing->borrowing_number} sudah dikembalikan sepenuhnya.");
            }

            if ($distributionId !== null && ! \App\Models\Distribution::whereKey($distributionId)->where('logistic_request_id', $lockedBorrowing->logistic_request_id)->exists()) {
                throw new InvalidArgumentException('Distribusi yang dipilih tidak sesuai dengan peminjaman ini.');
            }

            $detailIds = collect($filtered)->pluck('borrowing_detail_id')->all();
            $lockedDetails = BorrowingDetail::query()
                ->where('borrowing_id', $lockedBorrowing->id)
                ->whereIn('id', $detailIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $itemIds = $lockedDetails->pluck('item_id')->unique()->sort()->values()->all();
            $lockedItems = Item::query()
                ->whereIn('id', $itemIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $returnRecord = ReturnRecord::create([
                'return_number' => $this->generateReturnNumber(),
                'borrowing_id' => $lockedBorrowing->id,
                'distribution_id' => $distributionId,
                'inspected_by' => $inspector->id,
                'return_date' => now()->toDateString(),
                'notes' => $notes,
            ]);

            $hasDamaged = false;

            foreach ($filtered as $row) {
                /** @var BorrowingDetail|null $detail */
                $detail = $lockedDetails->get((int) $row['borrowing_detail_id']);
                if (! $detail) {
                    throw new InvalidArgumentException("Detail peminjaman #{$row['borrowing_detail_id']} tidak ditemukan.");
                }

                $qty = (int) $row['returned_qty'];
                $outstanding = $detail->outstanding_qty;
                if ($qty <= 0 || $qty > $outstanding) {
                    throw new InvalidArgumentException(
                        "Jumlah pengembalian ({$qty}) melebihi sisa pinjaman ({$outstanding}) untuk item #{$detail->item_id}."
                    );
                }

                $condition = ItemCondition::from($row['condition']);
                /** @var Item $item */
                $item = $lockedItems->get($detail->item_id);

                if ($item->borrowed_stock < $qty) {
                    throw new InvalidArgumentException("Inkonsistensi stok dipinjam pada item {$item->code}.");
                }

                $prevAvail = $item->available_stock;
                $item->borrowed_stock -= $qty;

                if ($condition === ItemCondition::Baik) {
                    $detail->returned_good_qty += $qty;
                    $item->available_stock += $qty;
                    $movementType = StockMovementType::ReturnIn;
                    $reason = "Pengembalian kondisi Baik ({$returnRecord->return_number})";
                } else {
                    // Damaged items NEVER return to available_stock automatically
                    $hasDamaged = true;
                    $detail->returned_damaged_qty += $qty;
                    $item->damaged_stock += $qty;
                    $movementType = StockMovementType::DamageDeduction;
                    $reason = "Pengembalian {$condition->label()} ({$returnRecord->return_number})";

                    ConditionLog::create([
                        'item_id' => $item->id,
                        'event_id' => $lockedBorrowing->event_id,
                        'reported_by' => $inspector->id,
                        'previous_condition' => $item->condition,
                        'current_condition' => $condition,
                        'quantity_affected' => $qty,
                        'inspection_date' => now()->toDateString(),
                        'description' => $row['notes'] ?? "Kerusakan ditemukan saat pengembalian {$returnRecord->return_number}",
                        'photo_path' => $row['photo_path'] ?? null,
                    ]);
                }

                $item->save();
                $detail->save();

                ReturnRecordDetail::create([
                    'return_record_id' => $returnRecord->id,
                    'borrowing_detail_id' => $detail->id,
                    'item_id' => $item->id,
                    'returned_qty' => $qty,
                    'condition' => $condition,
                    'notes' => $row['notes'] ?? null,
                    'photo_path' => $row['photo_path'] ?? null,
                ]);

                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $inspector->id,
                    'type' => $movementType,
                    'quantity' => $qty,
                    'previous_available' => $prevAvail,
                    'new_available' => $item->available_stock,
                    'previous_total' => $item->total_stock,
                    'new_total' => $item->total_stock,
                    'reference_type' => ReturnRecord::class,
                    'reference_id' => $returnRecord->id,
                    'reference_code' => $returnRecord->return_number,
                    'reason' => $reason,
                ]);
            }

            // Recompute overall borrowing status
            $allDetails = $lockedBorrowing->details()->get();
            $remainingOutstanding = $allDetails->sum(fn (BorrowingDetail $d) => $d->outstanding_qty);

            if ($remainingOutstanding === 0) {
                $lockedBorrowing->status = BorrowingStatus::Returned;
                $lockedBorrowing->actual_return_date = now()->toDateString();
            } else {
                $lockedBorrowing->status = BorrowingStatus::PartialReturned;
            }
            $lockedBorrowing->save();

            $this->activityLogger->log(
                $inspector,
                'return_processed',
                'borrowings',
                "Pengembalian {$returnRecord->return_number} dicatat untuk {$lockedBorrowing->borrowing_number}. Status: {$lockedBorrowing->status->label()}.",
                $returnRecord,
                $returnRecord->return_number,
            );

            $this->notificationService->notifyRoles(
                ['admin_gudang', 'manajer'],
                $hasDamaged ? 'Pengembalian dengan Kerusakan' : 'Pengembalian Barang Dicatat',
                "Pengembalian {$returnRecord->return_number} untuk {$lockedBorrowing->event->name} telah diverifikasi oleh {$inspector->name}.",
                'return',
                route('borrowings.show', $lockedBorrowing),
            );

            return $returnRecord->fresh(['details.item', 'borrowing']);
        });
    }
}
