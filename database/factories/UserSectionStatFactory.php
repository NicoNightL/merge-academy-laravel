<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Catalog\Section;
use App\Models\Gamification\UserSectionStat;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserSectionStatFactory extends Factory
{
    protected $model = UserSectionStat::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'section_id' => Section::factory(),
            'total_xp' => fake()->numberBetween(0, 10000),
            'streak_days' => fake()->numberBetween(0, 100),
            'last_activity_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
