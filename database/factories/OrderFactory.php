<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\OrderType;
use App\Models\Auth\User;
use App\Models\Commerce\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'number' => 'ORD-'.now()->format('Ymd').'-'.fake()->unique()->randomNumber(6),
            'status' => fake()->randomElement(OrderStatus::cases()),
            'type' => fake()->randomElement(OrderType::cases()),
            'subtotal_minor' => fake()->numberBetween(0, 500000),
            'discount_minor' => 0,
            'tax_minor' => 0,
            'total_minor' => fake()->numberBetween(0, 500000),
            'currency' => 'RUB',
            'paid_at' => null,
            'cancelled_at' => null,
            'refunded_at' => null,
            'metadata' => [],
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Pending,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Paid,
            'paid_at' => now(),
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Completed,
            'paid_at' => now()->subDays(fake()->numberBetween(1, 30)),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }

    public function trackPurchase(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => OrderType::TrackPurchase,
        ]);
    }

    public function subscription(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => OrderType::Subscription,
        ]);
    }
}
