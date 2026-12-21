<?php

namespace App\Models;

use App\Enums\ItemCondition;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'description',
        'total_stock',
        'available_stock',
        'borrowed_stock',
        'damaged_stock',
        'min_stock_threshold',
        'storage_location',
        'condition',
        'image_path',
    ];

    protected function casts(): array
    {
        return [
            'condition' => ItemCondition::class,
            'total_stock' => 'integer',
            'available_stock' => 'integer',
            'borrowed_stock' => 'integer',
            'damaged_stock' => 'integer',
            'min_stock_threshold' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ItemCategory::class, 'category_id');
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function conditionLogs(): HasMany
    {
        return $this->hasMany(ConditionLog::class);
    }

    public function requestDetails(): HasMany
    {
        return $this->hasMany(RequestDetail::class);
    }

    public function borrowingDetails(): HasMany
    {
        return $this->hasMany(BorrowingDetail::class);
    }

    public function distributionDetails(): HasMany
    {
        return $this->hasMany(DistributionDetail::class);
    }

    public function isLowStock(): bool
    {
        return $this->available_stock <= $this->min_stock_threshold;
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . $this->image_path) : null;
    }
}
