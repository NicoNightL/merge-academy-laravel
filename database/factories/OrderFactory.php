<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Commerce\Order;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'number' => 'ORD-' . fake()->unique()->numerify('########'),
            'user_id' => User::factory(),
            'status' => fake()->randomElement(OrderStatus::cases()),
            'type' => fake()->randomElement(OrderType::cases()),
            'total_minor' => fake()->numberBetween(1000, 100000),
            'discount_minor' => 0,
            'tax_minor' => 0,
            'currency' => 'RUB',
            'paid_at' => fake()->boolean(60) ? now() : null,
            'cancelled_at' => null,
            'refunded_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::PAID,
            'paid_at' => now(),
        ]);
    }
}
