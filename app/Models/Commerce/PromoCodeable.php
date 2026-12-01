<?php

namespace App\Models\Commerce;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class PromoCodeable extends Model
{
    protected $table = 'promo_codeables';

    protected $fillable = [
        'promo_code_id',
        'promo_codeable_type',
        'promo_codeable_id',
    ];

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function promoCodeable(): MorphTo
    {
        return $this->morphTo();
    }
}
