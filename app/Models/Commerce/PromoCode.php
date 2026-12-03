<?php

namespace App\Models\Commerce;

use App\Enums\PromoCodeKind;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class PromoCode extends Model
{
    use HasFactory, \Orchid\Screen\AsSource;

    protected $fillable = [
        'code',
        'kind',
        'value',
        'usage_limit',
        'usage_count',
        'per_user_limit',
        'starts_at',
        'ends_at',
        'is_active',
        'applicable_to',
        'restrictions',
    ];

    protected $casts = [
        'kind' => PromoCodeKind::class,
        'value' => 'integer',
        'usage_limit' => 'integer',
        'usage_count' => 'integer',
        'per_user_limit' => 'integer',
        'starts_at' => 'date',
        'ends_at' => 'date',
        'is_active' => 'boolean',
        'applicable_to' => 'array',
        'restrictions' => 'array',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    // Relationships
    public function redemptions(): HasMany
    {
        return $this->hasMany(PromoCodeRedemption::class);
    }

    public function promoCodeables(): MorphToMany
    {
        return $this->morphToMany(Track::class, 'promo_codeable', 'promo_codeables')
            ->using(PromoCodeable::class)
            ->withPivot('id', 'created_at', 'updated_at')
            ->withTimestamps();
    }

    public function purchasables(): MorphToMany
    {
        return $this->morphToMany(Model::class, 'promo_codeable', 'promo_codeables')
            ->withPivot('id', 'created_at', 'updated_at')
            ->withTimestamps();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            });
    }

    public function scopeValid($query)
    {
        return $query->active()
            ->where(function ($q) {
                $q->whereNull('usage_limit')->orWhere('usage_count', '<', 'usage_limit');
            });
    }

    // Methods
    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }
        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function canBeUsedByUser(int $userId): bool
    {
        if (! $this->isValid()) {
            return false;
        }

        $userUsage = $this->redemptions()->where('user_id', $userId)->count();

        return $userUsage < $this->per_user_limit;
    }

    public function calculateDiscount(int $amountMinor): int
    {
        if ($this->kind === PromoCodeKind::PERCENT) {
            return (int) round($amountMinor * $this->value / 100);
        }

        return min($this->value, $amountMinor);
    }

    public function recordUsage(int $userId, int $orderId, int $discountMinor): void
    {
        $this->increment('usage_count');
        PromoCodeRedemption::create([
            'promo_code_id' => $this->id,
            'user_id' => $userId,
            'order_id' => $orderId,
            'discount_minor' => $discountMinor,
        ]);
    }
}
