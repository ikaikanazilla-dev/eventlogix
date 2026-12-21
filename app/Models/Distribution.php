<?php

namespace App\Models;

use App\Enums\DistributionStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Distribution extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_number',
        'logistic_request_id',
        'event_id',
        'field_officer_id',
        'destination',
        'delivery_date',
        'status',
        'sender_name',
        'receiver_name',
        'receiver_phone',
        'picked_up_at',
        'delivered_at',
        'received_at',
        'returned_at',
        'handover_photo_path',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'delivery_date' => 'date',
            'status' => DistributionStatus::class,
            'picked_up_at' => 'datetime',
            'delivered_at' => 'datetime',
            'received_at' => 'datetime',
            'returned_at' => 'datetime',
        ];
    }

    public function logisticRequest(): BelongsTo
    {
        return $this->belongsTo(LogisticRequest::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function fieldOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_officer_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DistributionDetail::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(DistributionStatusHistory::class)->orderByDesc('created_at');
    }
}
