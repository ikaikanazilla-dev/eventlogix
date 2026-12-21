<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DistributionDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'distribution_id',
        'item_id',
        'allocated_qty',
        'delivered_qty',
        'returned_qty',
    ];

    protected function casts(): array
    {
        return [
            'allocated_qty' => 'integer',
            'delivered_qty' => 'integer',
            'returned_qty' => 'integer',
        ];
    }

    public function distribution(): BelongsTo
    {
        return $this->belongsTo(Distribution::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
