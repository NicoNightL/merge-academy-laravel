<?php

namespace Database\Factories;

use App\Enums\PromoValueType;
use App\Models\Commerce\PromoCode;
use Illuminate\Database\Eloquent\Factories\Factory;

class PromoCodeFactory extends Factory
{
    protected $model = PromoCode::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->bothify('PROMO-????'),
            'value_type' => fake()->randomElement(PromoValueType::cases()),
            'value' => fake()->numberBetween(5, 50),
            'usage_limit' => fake()->optional()->numberBetween(10, 1000),
            'usage_count' => 0,
            'per_user_limit' => 1,
            'starts_at' => now(),
            'expires_at' => now()->addDays(fake()->numberBetween(7, 365)),
            'is_active' => true,
            'applicable_to' => [],
            'restrictions' => [],
        ];
    }

    public function percent(): static
    {
        return $this->state(fn (array $attributes) => [
            'value_type' => PromoValueType::Percent,
            'value' => fake()->numberBetween(5, 50),
        ]);
    }

    public function fixed(): static
    {
        return $this->state(fn (array $attributes) => [
            'value_type' => PromoValueType::Fixed,
            'value' => fake()->numberBetween(10000, 100000),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'expires_at' => now()->subDays(1),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
