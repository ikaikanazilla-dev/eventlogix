<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'logistic_request_id',
        'item_id',
        'requested_qty',
        'approved_qty',
        'fulfilled_qty',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'requested_qty' => 'integer',
            'approved_qty' => 'integer',
            'fulfilled_qty' => 'integer',
        ];
    }

    public function logisticRequest(): BelongsTo
    {
        return $this->belongsTo(LogisticRequest::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
