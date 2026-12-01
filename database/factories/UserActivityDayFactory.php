<?php

namespace Database\Factories;

use App\Models\Gamification\UserActivityDay;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserActivityDayFactory extends Factory
{
    protected $model = UserActivityDay::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'date' => fake()->dateBetween('-1 year', 'today'),
            'timezone' => 'UTC',
            'xp_earned' => fake()->numberBetween(0, 1000),
            'lessons_completed' => fake()->numberBetween(0, 10),
            'minutes_spent' => fake()->numberBetween(0, 480),
        ];
    }
}
