<?php

namespace App\Policies;

use App\Models\Distribution;
use App\Models\User;

class DistributionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Distribution $distribution): bool
    {
        if ($user->isAdminGudang() || $user->isManajer()) {
            return true;
        }

        if ($user->isPetugasLapangan()) {
            return $distribution->field_officer_id === $user->id;
        }

        if ($user->isKoordinatorEvent()) {
            return $distribution->event->coordinator_id === $user->id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdminGudang();
    }

    public function updateStatus(User $user, Distribution $distribution): bool
    {
        if ($user->isAdminGudang()) {
            return true;
        }

        return $user->isPetugasLapangan() && $distribution->field_officer_id === $user->id;
    }
}
