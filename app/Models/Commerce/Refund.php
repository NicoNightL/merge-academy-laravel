<?php

namespace App\Models\Commerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'payment_id',
        'yookassa_refund_id',
        'yookassa_idempotence_key',
        'amount_minor',
        'currency',
        'status',
        'reason',
        'processed_at',
        'metadata',
    ];

    protected $casts = [
        'amount_minor' => 'integer',
        'currency' => 'string',
        'status' => 'string', // pending, succeeded, canceled
        'reason' => 'string',
        'processed_at' => 'datetime',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    // Scopes
    public function scopeSucceeded($query)
    {
        return $query->where('status', 'succeeded');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Methods
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->amount_minor / 100, 2, ',', ' ').' '.strtoupper($this->currency);
    }

    public function isSucceeded(): bool
    {
        return $this->status === 'succeeded';
    }
}
