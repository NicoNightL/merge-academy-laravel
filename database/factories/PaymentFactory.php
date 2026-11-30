<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'provider' => 'yookassa',
            'provider_payment_id' => 'pay_'.fake()->unique()->regexify('[a-z0-9]{24}'),
            'amount_minor' => fake()->numberBetween(10000, 500000),
            'currency' => 'RUB',
            'status' => fake()->randomElement(['pending', 'succeeded', 'canceled', 'failed']),
            'payment_method' => fake()->optional()->randomElement(['bank_card', 'sbp', 'yoo_money']),
            'receipt_url' => fake()->optional()->url(),
            'captured_at' => null,
            'canceled_at' => null,
            'refunded_amount_minor' => 0,
            'metadata' => [],
        ];
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'captured_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }

    public function canceled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'canceled',
            'canceled_at' => now(),
        ]);
    }
}
