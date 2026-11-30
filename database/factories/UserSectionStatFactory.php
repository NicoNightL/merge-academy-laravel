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
            'streak_days' => fake()->numberBetween(0, 365),
            'last_activity_date' => now()->subDays(fake()->numberBetween(0, 30)),
            'completed_tracks' => fake()->numberBetween(0, 20),
            'completed_lessons' => fake()->numberBetween(0, 200),
            'total_study_minutes' => fake()->numberBetween(0, 10000),
        ];
    }
}
