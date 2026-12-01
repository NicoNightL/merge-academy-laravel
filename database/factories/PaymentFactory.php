<?php

namespace Database\Factories;

use App\Models\Commerce\Payment;
use App\Models\Commerce\Order;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'yookassa_payment_id' => 'pay_' . Str::random(24),
            'yookassa_idempotence_key' => Str::uuid()->toString(),
            'amount_minor' => fake()->numberBetween(1000, 100000),
            'currency' => 'RUB',
            'status' => 'pending',
            'payment_method' => 'bank_card',
            'metadata' => [],
            'captured_at' => null,
            'refunded_at' => null,
        ];
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'captured_at' => now(),
        ]);
    }
}
