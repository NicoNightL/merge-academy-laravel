<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Gamification\XpEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

class XpEventFactory extends Factory
{
    protected $model = XpEvent::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'source_type' => fake()->randomElement(['lesson_complete', 'track_complete', 'achievement_unlock', 'daily_login', 'streak_bonus', 'code_submission', 'quiz_pass', 'review_bonus', 'referral', 'admin_adjustment']),
            'source_id' => null,
            'amount' => fake()->numberBetween(10, 500),
            'description' => fake()->sentence(),
            'dedupe_key' => fake()->unique()->uuid(),
            'metadata' => [],
        ];
    }
}
