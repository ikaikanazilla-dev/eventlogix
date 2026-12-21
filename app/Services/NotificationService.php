<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Notifications\EventLogixNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    public function notifyUser(User $user, string $title, string $message, string $category = 'system', ?string $url = null): void
    {
        $user->notify(new EventLogixNotification($title, $message, $category, $url));
    }

    public function notifyRoles(array $roles, string $title, string $message, string $category = 'system', ?string $url = null): void
    {
        $roleValues = array_map(fn ($r) => $r instanceof UserRole ? $r->value : $r, $roles);

        $users = User::query()
            ->whereIn('role', $roleValues)
            ->where('is_active', true)
            ->get();

        if ($users->isNotEmpty()) {
            Notification::send($users, new EventLogixNotification($title, $message, $category, $url));
        }
    }
}
