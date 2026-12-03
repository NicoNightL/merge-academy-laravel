<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Gamification\Achievement;
use App\Models\Gamification\UserAchievement;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserAchievementFactory extends Factory
{
    protected $model = UserAchievement::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'achievement_id' => Achievement::factory(),
            'progress' => fake()->numberBetween(0, 100),
            'unlocked_at' => fake()->boolean(30) ? now() : null,
        ];
    }

    public function unlocked(): static
    {
        return $this->state(fn (array $attributes) => [
            'progress' => 100,
            'unlocked_at' => now(),
        ]);
    }
}
