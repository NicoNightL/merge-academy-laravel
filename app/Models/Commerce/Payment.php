<?php

namespace App\Models\Commerce;

use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'order_id',
        'user_id',
        'yookassa_payment_id',
        'yookassa_idempotence_key',
        'amount_minor',
        'currency',
        'status',
        'payment_method',
        'captured_at',
        'cancelled_at',
        'cancellation_reason',
        'metadata',
    ];

    protected $casts = [
        'status' => 'string', // Will add PaymentStatus enum when created
        'amount_minor' => 'integer',
        'currency' => 'string',
        'captured_at' => 'datetime',
        'refunded_at' => 'datetime',
        'metadata' => 'array',
        'amount_minor' => 'integer',
        'currency' => 'string',
        'status' => 'string', // pending, waiting_for_capture, succeeded, canceled
        'payment_method' => 'string',
        'captured_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'cancellation_reason' => 'string',
        'metadata' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(PaymentEvent::class);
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

    public function scopeByYookassaId($query, string $id)
    {
        return $query->where('yookassa_payment_id', $id);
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

    public function canBeRefunded(): bool
    {
        return $this->isSucceeded() && $this->getRefundedAmount() < $this->amount_minor;
    }

    public function getRefundedAmount(): int
    {
        return $this->refunds()->where('status', 'completed')->sum('amount_minor');
    }

    public function getRefundableAmount(): int
    {
        return $this->amount_minor - $this->getRefundedAmount();
    }
}
