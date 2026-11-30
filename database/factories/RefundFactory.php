<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Commerce\Order;
use App\Models\Commerce\Payment;
use App\Models\Commerce\Refund;
use Illuminate\Database\Eloquent\Factories\Factory;

class RefundFactory extends Factory
{
    protected $model = Refund::class;

    public function definition(): array
    {
        return [
            'payment_id' => Payment::factory(),
            'order_id' => Order::factory(),
            'user_id' => User::factory(),
            'amount_minor' => fake()->numberBetween(1000, 100000),
            'reason' => fake()->randomElement(['customer_request', 'duplicate_payment', 'technical_issue', 'content_not_delivered']),
            'status' => fake()->randomElement(['pending', 'succeeded', 'failed', 'canceled']),
            'provider_refund_id' => fake()->optional()->regexify('ref_[a-z0-9]{24}'),
            'processed_at' => null,
            'metadata' => [],
        ];
    }

    public function succeeded(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'succeeded',
            'processed_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
        ]);
    }
}
