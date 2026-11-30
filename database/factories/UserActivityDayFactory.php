<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Gamification\UserActivityDay;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserActivityDayFactory extends Factory
{
    protected $model = UserActivityDay::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'activity_date' => now()->subDays(fake()->numberBetween(0, 365))->format('Y-m-d'),
            'timezone' => 'Europe/Moscow',
            'xp_earned' => fake()->numberBetween(0, 500),
            'minutes_studied' => fake()->numberBetween(0, 180),
            'lessons_completed' => fake()->numberBetween(0, 10),
            'tracks_progressed' => fake()->numberBetween(0, 3),
            'metadata' => [],
        ];
    }
}
