<?php

namespace App\Enums;

enum UserRole: string
{
    case AdminGudang = 'admin_gudang';
    case KoordinatorEvent = 'koordinator_event';
    case PetugasLapangan = 'petugas_lapangan';
    case Manajer = 'manajer';

    public function label(): string
    {
        return match ($this) {
            self::AdminGudang => 'Admin Gudang',
            self::KoordinatorEvent => 'Koordinator Event',
            self::PetugasLapangan => 'Petugas Lapangan',
            self::Manajer => 'Manajer / Pimpinan',
        };
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::AdminGudang => 'admin-gudang.dashboard',
            self::KoordinatorEvent => 'koordinator-event.dashboard',
            self::PetugasLapangan => 'petugas-lapangan.dashboard',
            self::Manajer => 'manajer.dashboard',
        };
    }
}
