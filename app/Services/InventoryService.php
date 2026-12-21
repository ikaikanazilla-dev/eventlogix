<?php

namespace App\Services;

use App\Enums\ItemCondition;
use App\Enums\StockMovementType;
use App\Models\ConditionLog;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class InventoryService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly NotificationService $notificationService,
    ) {}

    public function generateUniqueCode(): string
    {
        $latestId = (int) Item::withTrashed()->max('id') + 1;

        do {
            $code = 'BRG-' . str_pad((string) $latestId, 4, '0', STR_PAD_LEFT);
            $exists = Item::withTrashed()->where('code', $code)->exists();
            $latestId++;
        } while ($exists);

        return $code;
    }

    public function adjustStock(
        Item $item,
        User $user,
        StockMovementType $type,
        int $quantity,
        string $reason,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?string $referenceCode = null,
    ): StockMovement {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Quantity must be greater than zero.');
        }

        return DB::transaction(function () use ($item, $user, $type, $quantity, $reason, $referenceType, $referenceId, $referenceCode) {
            /** @var Item $locked */
            $locked = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();

            $prevAvailable = $locked->available_stock;
            $prevTotal = $locked->total_stock;

            switch ($type) {
                case StockMovementType::Initial:
                case StockMovementType::Addition:
                case StockMovementType::AdjustmentIn:
                    $locked->available_stock += $quantity;
                    $locked->total_stock += $quantity;
                    break;

                case StockMovementType::AdjustmentOut:
                    if ($locked->available_stock < $quantity) {
                        throw new InvalidArgumentException("Stok tersedia ({$locked->available_stock}) tidak mencukupi untuk pengurangan ({$quantity}).");
                    }
                    $locked->available_stock -= $quantity;
                    $locked->total_stock -= $quantity;
                    break;

                case StockMovementType::DamageDeduction:
                    if ($locked->available_stock < $quantity) {
                        throw new InvalidArgumentException("Stok tersedia ({$locked->available_stock}) tidak mencukupi untuk pencatatan kerusakan ({$quantity}).");
                    }
                    $locked->available_stock -= $quantity;
                    $locked->damaged_stock += $quantity;
                    break;

                case StockMovementType::RepairRestore:
                    if ($locked->damaged_stock < $quantity) {
                        throw new InvalidArgumentException("Stok rusak ({$locked->damaged_stock}) lebih kecil dari jumlah perbaikan ({$quantity}).");
                    }
                    $locked->damaged_stock -= $quantity;
                    $locked->available_stock += $quantity;
                    break;

                default:
                    throw new InvalidArgumentException('Unsupported manual stock movement type.');
            }

            $locked->save();

            $movement = StockMovement::create([
                'item_id' => $locked->id,
                'user_id' => $user->id,
                'type' => $type,
                'quantity' => $quantity,
                'previous_available' => $prevAvailable,
                'new_available' => $locked->available_stock,
                'previous_total' => $prevTotal,
                'new_total' => $locked->total_stock,
                'reference_type' => $referenceType ?? Item::class,
                'reference_id' => $referenceId ?? $locked->id,
                'reference_code' => $referenceCode ?? $locked->code,
                'reason' => $reason,
            ]);

            $this->activityLogger->log(
                $user,
                'stock_' . $type->value,
                'inventory',
                "Stok {$locked->name} ({$locked->code}) diubah ({$type->label()}: {$quantity}). Tersedia: {$prevAvailable} -> {$locked->available_stock}.",
                $locked,
                $locked->code,
            );

            return $movement;
        });
    }

    public function recordCondition(
        Item $item,
        User $reporter,
        ItemCondition $newCondition,
        int $quantityAffected,
        string $inspectionDate,
        string $description,
        ?int $eventId = null,
        ?string $photoPath = null,
    ): ConditionLog {
        if ($quantityAffected <= 0) {
            throw new InvalidArgumentException('Jumlah unit terdampak minimal 1.');
        }

        return DB::transaction(function () use ($item, $reporter, $newCondition, $quantityAffected, $inspectionDate, $description, $eventId, $photoPath) {
            /** @var Item $locked */
            $locked = Item::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();
            $previousCondition = $locked->condition;

            $log = ConditionLog::create([
                'item_id' => $locked->id,
                'event_id' => $eventId,
                'reported_by' => $reporter->id,
                'previous_condition' => $previousCondition,
                'current_condition' => $newCondition,
                'quantity_affected' => $quantityAffected,
                'inspection_date' => $inspectionDate,
                'description' => $description,
                'photo_path' => $photoPath,
            ]);

            if ($newCondition->isDamaged() && $locked->available_stock >= $quantityAffected) {
                $prevAvail = $locked->available_stock;
                $locked->available_stock -= $quantityAffected;
                $locked->damaged_stock += $quantityAffected;

                StockMovement::create([
                    'item_id' => $locked->id,
                    'user_id' => $reporter->id,
                    'type' => StockMovementType::DamageDeduction,
                    'quantity' => $quantityAffected,
                    'previous_available' => $prevAvail,
                    'new_available' => $locked->available_stock,
                    'previous_total' => $locked->total_stock,
                    'new_total' => $locked->total_stock,
                    'reference_type' => ConditionLog::class,
                    'reference_id' => $log->id,
                    'reference_code' => $locked->code,
                    'reason' => "Kondisi {$newCondition->label()}: {$description}",
                ]);
            } elseif (! $newCondition->isDamaged() && $locked->damaged_stock >= $quantityAffected) {
                $prevAvail = $locked->available_stock;
                $locked->damaged_stock -= $quantityAffected;
                $locked->available_stock += $quantityAffected;

                StockMovement::create([
                    'item_id' => $locked->id,
                    'user_id' => $reporter->id,
                    'type' => StockMovementType::RepairRestore,
                    'quantity' => $quantityAffected,
                    'previous_available' => $prevAvail,
                    'new_available' => $locked->available_stock,
                    'previous_total' => $locked->total_stock,
                    'new_total' => $locked->total_stock,
                    'reference_type' => ConditionLog::class,
                    'reference_id' => $log->id,
                    'reference_code' => $locked->code,
                    'reason' => "Perbaikan selesai ({$newCondition->label()}): {$description}",
                ]);
            }

            $locked->condition = $newCondition;
            $locked->save();

            $this->activityLogger->log(
                $reporter,
                'condition_logged',
                'conditions',
                "Kondisi {$locked->name} ({$locked->code}) dicatat: {$previousCondition->label()} -> {$newCondition->label()} ({$quantityAffected} unit).",
                $log,
                $locked->code,
            );

            if ($newCondition->isDamaged()) {
                $this->notificationService->notifyRoles(
                    ['admin_gudang', 'manajer'],
                    'Laporan Kerusakan Barang',
                    "{$locked->name} ({$locked->code}) dilaporkan {$newCondition->label()} ({$quantityAffected} unit).",
                    'condition',
                    route('conditions.index'),
                );
            }

            return $log;
        });
    }
}
