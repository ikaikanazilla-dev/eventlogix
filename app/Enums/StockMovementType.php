<?php

namespace App\Enums;

enum StockMovementType: string
{
    case Initial = 'initial';
    case Addition = 'addition';
    case AdjustmentIn = 'adjustment_in';
    case AdjustmentOut = 'adjustment_out';
    case BorrowOut = 'borrow_out';
    case ReturnIn = 'return_in';
    case DamageDeduction = 'damage_deduction';
    case RepairRestore = 'repair_restore';

    public function label(): string
    {
        return match ($this) {
            self::Initial => 'Stok Awal',
            self::Addition => 'Penambahan Stok',
            self::AdjustmentIn => 'Penyesuaian Masuk (+)',
            self::AdjustmentOut => 'Penyesuaian Keluar (-)',
            self::BorrowOut => 'Keluar (Peminjaman)',
            self::ReturnIn => 'Masuk (Pengembalian)',
            self::DamageDeduction => 'Pengurangan (Rusak)',
            self::RepairRestore => 'Pemulihan (Perbaikan)',
        };
    }
}
