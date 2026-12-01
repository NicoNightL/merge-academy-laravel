<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\Learning\Enrollment;
use App\Models\Auth\User;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'track_id' => Track::factory(),
            'status' => fake()->randomElement(EnrollmentStatus::cases()),
            'enrolled_at' => now(),
            'completed_at' => fake()->boolean(30) ? now() : null,
            'expires_at' => fake()->boolean(20) ? fake()->dateTimeBetween('now', '+1 year') : null,
            'progress' => fake()->randomFloat(2, 0, 100),
            'price_paid_minor' => fake()->numberBetween(0, 50000),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EnrollmentStatus::ACTIVE,
            'completed_at' => null,
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => EnrollmentStatus::COMPLETED,
            'completed_at' => now(),
            'progress' => 100,
        ]);
    }
}
