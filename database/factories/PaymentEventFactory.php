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
            'event_type' => fake()->randomElement(['payment.succeeded', 'payment.canceled', 'payment.waiting_for_capture', 'refund.succeeded']),
            'event_id' => 'evt_'.fake()->unique()->regexify('[a-z0-9]{24}'),
            'payload' => [],
            'processed_at' => now(),
        ];
    }
}
