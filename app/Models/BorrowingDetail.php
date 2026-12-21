<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BorrowingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'item_id',
        'allocated_qty',
        'returned_good_qty',
        'returned_damaged_qty',
    ];

    protected function casts(): array
    {
        return [
            'allocated_qty' => 'integer',
            'returned_good_qty' => 'integer',
            'returned_damaged_qty' => 'integer',
        ];
    }

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function getOutstandingQtyAttribute(): int
    {
        return max(0, $this->allocated_qty - $this->returned_good_qty - $this->returned_damaged_qty);
    }
}
