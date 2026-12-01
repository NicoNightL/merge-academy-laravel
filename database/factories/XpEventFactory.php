<?php

namespace Database\Factories;

use App\Models\Gamification\XpEvent;
use App\Models\Auth\User;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class XpEventFactory extends Factory
{
    protected $model = XpEvent::class;

    public function definition(): array
    {
        $sources = ['lesson_complete', 'quiz_pass', 'code_task_submit', 'achievement_unlock', 'streak_bonus'];
        $source = fake()->randomElement($sources);
        
        return [
            'user_id' => User::factory(),
            'section_id' => Section::factory(),
            'source_type' => $source,
            'source_id' => fake()->numberBetween(1, 1000),
            'amount' => fake()->numberBetween(10, 500),
            'dedupe_key' => $source . '_' . fake()->unique()->numberBetween(1, 10000),
            'meta' => [],
        ];
    }
}
