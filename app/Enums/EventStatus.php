<?php

namespace App\Enums;

enum EventStatus: string
{
    case Draft = 'draft';
    case Planned = 'planned';
    case InPreparation = 'in_preparation';
    case Ongoing = 'ongoing';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Planned => 'Terjadwal',
            self::InPreparation => 'Dalam Persiapan',
            self::Ongoing => 'Berlangsung',
            self::Completed => 'Selesai',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Draft => 'bg-white/5 border-white/10 text-gray-400',
            self::Planned => 'bg-blue-500/10 border-blue-500/20 text-blue-400',
            self::InPreparation => 'bg-yellow-500/10 border-yellow-500/20 text-yellow-400',
            self::Ongoing => 'bg-crimson-500/10 border-crimson-500/30 text-crimson-400',
            self::Completed => 'bg-green-500/10 border-green-500/20 text-green-400',
            self::Cancelled => 'bg-red-500/10 border-red-500/20 text-red-400',
        };
    }
}
