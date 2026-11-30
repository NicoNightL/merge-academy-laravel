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
            'unlocked_at' => now()->subDays(fake()->numberBetween(0, 365)),
            'notification_sent' => true,
        ];
    }
}
