<?php

namespace Database\Factories;

use App\Models\Gamification\Achievement;
use Illuminate\Database\Eloquent\Factories\Factory;

class AchievementFactory extends Factory
{
    protected $model = Achievement::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(3),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'icon' => fake()->randomElement(['trophy', 'medal', 'star', 'crown', 'badge', 'shield']),
            'category' => fake()->randomElement(['learning', 'streak', 'social', 'completion', 'special']),
            'condition' => [
                'type' => fake()->randomElement(['lessons_completed', 'tracks_completed', 'streak_days', 'xp_earned', 'quiz_perfect_score']),
                'threshold' => fake()->numberBetween(1, 100),
            ],
            'xp_reward' => fake()->numberBetween(100, 1000),
            'is_secret' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(1, 100),
        ];
    }

    public function secret(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_secret' => true,
        ]);
    }
}
