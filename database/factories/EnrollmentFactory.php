<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\Learning\Enrollment;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'track_id' => Track::factory(),
            'order_id' => null,
            'status' => EnrollmentStatus::Active,
            'started_at' => now(),
            'completed_at' => null,
            'expires_at' => null,
            'progress_percent' => 0,
            'current_module_id' => null,
            'current_lesson_id' => null,
            'metadata' => [],
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EnrollmentStatus::Completed,
            'completed_at' => now(),
            'progress_percent' => 100,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EnrollmentStatus::Expired,
            'expires_at' => now()->subDays(1),
        ]);
    }

    public function withOrder(): static
    {
        return $this->state(fn (array $attributes) => [
            'order_id' => Order::factory(),
        ]);
    }
}
