<?php

namespace Database\Factories;

use App\Enums\PromoCodeKind;
use App\Models\Commerce\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeFactory extends Factory
{
    protected $model = PromoCode::class;

    public function definition(): array
    {
        $kind = fake()->randomElement(PromoCodeKind::cases());
        
        return [
            'code' => fake()->unique()->bothify('PROMO-???-####'),
            'kind' => $kind,
            'value' => $kind === PromoCodeKind::PERCENT ? fake()->numberBetween(5, 50) : fake()->numberBetween(500, 5000),
            'usage_limit' => fake()->numberBetween(10, 1000),
            'usage_count' => 0,
            'per_user_limit' => 1,
            'starts_at' => now(),
            'ends_at' => fake()->dateTimeBetween('+1 month', '+1 year'),
            'is_active' => true,
            'applicable_to' => ['all'],
            'restrictions' => [],
        ];
    }

    public function percent(): static
    {
        return $this->state(fn (array $attributes) => [
            'kind' => PromoCodeKind::PERCENT,
            'value' => fake()->numberBetween(5, 50),
        ]);
    }

    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'kind' => PromoCodeKind::FIXED,
            'value' => fake()->numberBetween(500, 5000),
        ]);
    }
}
