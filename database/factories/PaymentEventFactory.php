<?php

namespace Database\Factories;

use App\Models\Commerce\Payment;
use App\Models\Commerce\PaymentEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentEventFactory extends Factory
{
    protected $model = PaymentEvent::class;

    public function definition(): array
    {
        return [
            'payment_id' => Payment::factory(),
            'event_type' => fake()->randomElement(['payment.succeeded', 'payment.failed', 'payment.refunded']),
            'payload' => ['id' => Str::random(24)],
            'processed_at' => now(),
        ];
    }
}
