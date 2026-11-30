<?php

namespace App\Models\Commerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'purchasable_type',
        'purchasable_id',
        'name',
        'description',
        'quantity',
        'unit_price_minor',
        'total_price_minor',
        'currency',
        'metadata',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price_minor' => 'integer',
        'total_price_minor' => 'integer',
        'currency' => 'string',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function purchasable(): MorphTo
    {
        return $this->morphTo();
    }

    // Methods
    public function getFormattedUnitPriceAttribute(): string
    {
        return number_format($this->unit_price_minor / 100, 2, ',', ' ').' '.strtoupper($this->currency);
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return number_format($this->total_price_minor / 100, 2, ',', ' ').' '.strtoupper($this->currency);
    }
}
