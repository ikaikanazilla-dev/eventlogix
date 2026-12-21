<?php

namespace App\Policies;

use App\Enums\RequestStatus;
use App\Models\LogisticRequest;
use App\Models\User;

class LogisticRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdminGudang() || $user->isKoordinatorEvent() || $user->isManajer();
    }

    public function view(User $user, LogisticRequest $logisticRequest): bool
    {
        if ($user->isAdminGudang() || $user->isManajer()) {
            return true;
        }

        return $user->isKoordinatorEvent() && $logisticRequest->coordinator_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isKoordinatorEvent() || $user->isAdminGudang();
    }

    public function update(User $user, LogisticRequest $logisticRequest): bool
    {
        if ($logisticRequest->status !== RequestStatus::Draft) {
            return false;
        }

        return $user->isAdminGudang() || ($user->isKoordinatorEvent() && $logisticRequest->coordinator_id === $user->id);
    }

    public function submit(User $user, LogisticRequest $logisticRequest): bool
    {
        return $logisticRequest->status === RequestStatus::Draft
            && ($user->isAdminGudang() || ($user->isKoordinatorEvent() && $logisticRequest->coordinator_id === $user->id));
    }

    public function review(User $user, LogisticRequest $logisticRequest): bool
    {
        return $user->isAdminGudang() || $user->isManajer();
    }
}
