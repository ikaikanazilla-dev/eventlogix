<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar_path',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        foreach ($roles as $role) {
            $roleEnum = $role instanceof UserRole ? $role : UserRole::tryFrom($role);
            if ($roleEnum && $this->role === $roleEnum) {
                return true;
            }
        }

        return false;
    }

    public function isAdminGudang(): bool
    {
        return $this->role === UserRole::AdminGudang;
    }

    public function isKoordinatorEvent(): bool
    {
        return $this->role === UserRole::KoordinatorEvent;
    }

    public function isPetugasLapangan(): bool
    {
        return $this->role === UserRole::PetugasLapangan;
    }

    public function isManajer(): bool
    {
        return $this->role === UserRole::Manajer;
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class, 'coordinator_id');
    }

    public function logisticRequests(): HasMany
    {
        return $this->hasMany(LogisticRequest::class, 'coordinator_id');
    }

    public function assignedDistributions(): HasMany
    {
        return $this->hasMany(Distribution::class, 'field_officer_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
