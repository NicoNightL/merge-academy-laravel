<?php

namespace Database\Factories;

use App\Models\Auth\User;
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
            'user_id' => User::factory(),
            'amount' => fake()->numberBetween(1000, 50000),
            'reason' => fake()->sentence(),
            'status' => 'pending',
            'yookassa_refund_id' => null,
            'processed_at' => null,
        ];
    }
}
