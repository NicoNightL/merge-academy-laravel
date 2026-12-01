<?php

namespace Database\Factories;

use App\Models\Catalog\Track;
use App\Models\Commerce\PromoCode;
use App\Models\Commerce\PromoCodeable;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeableFactory extends Factory
{
    protected $model = PromoCodeable::class;

    public function definition(): array
    {
        return [
            'promo_code_id' => PromoCode::factory(),
            'promo_codeable_type' => Track::class,
            'promo_codeable_id' => Track::factory(),
        ];
    }
}
