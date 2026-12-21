<?php

namespace App\Enums;

enum BorrowingStatus: string
{
    case Active = 'active';
    case PartialReturned = 'partial_returned';
    case Returned = 'returned';
    case Overdue = 'overdue';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Aktif',
            self::PartialReturned => 'Dikembalikan Sebagian',
            self::Returned => 'Dikembalikan',
            self::Overdue => 'Terlambat',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Active => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
            self::PartialReturned => 'bg-yellow-500/10 border-yellow-500/20 text-yellow-400',
            self::Returned => 'bg-green-500/10 border-green-500/20 text-green-400',
            self::Overdue => 'bg-red-500/10 border-red-500/20 text-red-400',
        };
    }
}
