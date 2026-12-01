<?php

namespace Database\Factories;

use App\Models\Commerce\PromoCodeRedemption;
use App\Models\Commerce\PromoCode;
use App\Models\Auth\User;
use App\Models\Commerce\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeRedemptionFactory extends Factory
{
    protected $model = PromoCodeRedemption::class;

    public function definition(): array
    {
        return [
            'promo_code_id' => PromoCode::factory(),
            'user_id' => User::factory(),
            'order_id' => Order::factory(),
            'discount_amount' => fake()->numberBetween(500, 10000),
        ];
    }
}
