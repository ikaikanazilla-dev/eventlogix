<?php

namespace App\Models;

use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnRecordDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'return_record_id',
        'borrowing_detail_id',
        'item_id',
        'returned_qty',
        'condition',
        'notes',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'returned_qty' => 'integer',
            'condition' => ItemCondition::class,
        ];
    }

    public function returnRecord(): BelongsTo
    {
        return $this->belongsTo(ReturnRecord::class);
    }

    public function borrowingDetail(): BelongsTo
    {
        return $this->belongsTo(BorrowingDetail::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }
}
