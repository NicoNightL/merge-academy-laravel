<?php

namespace App\Models\Commerce;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Auth\User;
use App\Models\Learning\Enrollment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'number',
        'user_id',
        'status',
        'type',
        'currency_minor',
        'currency',
        'metadata',
        'paid_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'number' => 'string',
        'status' => OrderStatus::class,
        'type' => OrderType::class,
        'currency_minor' => 'integer',
        'currency' => 'string',
        'metadata' => 'array',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'cancellation_reason' => 'string',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', OrderStatus::Pending);
    }

    public function scopePaid($query)
    {
        return $query->whereIn('status', [OrderStatus::Paid, OrderStatus::Completed]);
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Methods
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->currency_minor / 100, 2, ',', ' ').' '.strtoupper($this->currency);
    }

    public function canBePaid(): bool
    {
        return $this->status->canBePaid();
    }

    public function canBeRefunded(): bool
    {
        return $this->status->canBeRefunded();
    }

    public function markPaid(): void
    {
        $this->status = OrderStatus::Paid;
        $this->paid_at = now();
        $this->save();
    }

    public function markCompleted(): void
    {
        $this->status = OrderStatus::Completed;
        $this->save();
    }

    public function markCancelled(string $reason): void
    {
        $this->status = OrderStatus::Cancelled;
        $this->cancelled_at = now();
        $this->cancellation_reason = $reason;
        $this->save();
    }

    public function getTotalRefunded(): int
    {
        return $this->refunds()->where('status', 'completed')->sum('amount_minor');
    }

    public function getRefundableAmount(): int
    {
        return $this->currency_minor - $this->getTotalRefunded();
    }
}
