<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Event $event): bool
    {
        if ($user->isAdminGudang() || $user->isManajer() || $user->isPetugasLapangan()) {
            return true;
        }

        return $event->coordinator_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isKoordinatorEvent() || $user->isAdminGudang();
    }

    public function update(User $user, Event $event): bool
    {
        if ($user->isAdminGudang()) {
            return true;
        }

        return $user->isKoordinatorEvent() && $event->coordinator_id === $user->id;
    }

    public function delete(User $user, Event $event): bool
    {
        if ($user->isAdminGudang()) {
            return true;
        }

        return $user->isKoordinatorEvent() && $event->coordinator_id === $user->id;
    }
}
