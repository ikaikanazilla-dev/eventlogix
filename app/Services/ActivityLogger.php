<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    public function log(
        ?User $user,
        string $action,
        string $module,
        string $summary,
        ?Model $reference = null,
        ?string $referenceCode = null,
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $user?->id,
            'action' => $action,
            'module' => $module,
            'reference_type' => $reference ? $reference::class : null,
            'reference_id' => $reference?->getKey(),
            'reference_code' => $referenceCode,
            'summary' => $summary,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}
