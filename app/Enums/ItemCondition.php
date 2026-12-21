<?php

namespace App\Enums;

enum ItemCondition: string
{
    case Baik = 'baik';
    case RusakRingan = 'rusak_ringan';
    case RusakBerat = 'rusak_berat';
    case DalamPerbaikan = 'dalam_perbaikan';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::RusakRingan => 'Rusak Ringan',
            self::RusakBerat => 'Rusak Berat',
            self::DalamPerbaikan => 'Dalam Perbaikan',
        };
    }

    public function isDamaged(): bool
    {
        return $this !== self::Baik;
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Baik => 'bg-green-500/10 border-green-500/20 text-green-400',
            self::RusakRingan => 'bg-yellow-500/10 border-yellow-500/20 text-yellow-400',
            self::RusakBerat => 'bg-red-500/10 border-red-500/20 text-red-400',
            self::DalamPerbaikan => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
        };
    }
}
