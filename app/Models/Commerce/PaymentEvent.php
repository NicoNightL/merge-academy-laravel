<?php

namespace App\Models\Commerce;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'payment_id',
        'yookassa_event_id',
        'event_type',
        'payload',
        'processed_at',
    ];

    protected $casts = [
        'event_type' => 'string',
        'payload' => 'array',
        'processed_at' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    // Scopes
    public function scopeUnprocessed($query)
    {
        return $query->whereNull('processed_at');
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('event_type', $type);
    }
}
