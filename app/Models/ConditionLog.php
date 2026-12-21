<?php

namespace App\Models;

use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConditionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'event_id',
        'reported_by',
        'previous_condition',
        'current_condition',
        'quantity_affected',
        'inspection_date',
        'description',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'previous_condition' => ItemCondition::class,
            'current_condition' => ItemCondition::class,
            'quantity_affected' => 'integer',
            'inspection_date' => 'date',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
