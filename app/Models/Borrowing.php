<?php

namespace App\Models;

use App\Enums\BorrowingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_number',
        'logistic_request_id',
        'event_id',
        'borrower_id',
        'borrowed_date',
        'expected_return_date',
        'actual_return_date',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_date' => 'date',
            'expected_return_date' => 'date',
            'actual_return_date' => 'date',
            'status' => BorrowingStatus::class,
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

    public function borrower(): BelongsTo
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function returnRecords(): HasMany
    {
        return $this->hasMany(ReturnRecord::class);
    }
}
