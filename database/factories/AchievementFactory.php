<?php

namespace Database\Factories;

use App\Enums\AchievementRarity;
use App\Models\Gamification\Achievement;
use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class AchievementFactory extends Factory
{
    protected $model = Achievement::class;

    public function definition(): array
    {
        $rarity = fake()->randomElement(AchievementRarity::cases());
        
        return [
            'code' => fake()->unique()->bothify('ACH_??_####'),
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'icon' => 'bi-trophy',
            'rarity' => $rarity,
            'section_id' => fake()->boolean(50) ? Section::factory() : null,
            'criteria' => [
                'type' => 'lessons_completed',
                'threshold' => fake()->numberBetween(1, 50),
            ],
            'xp_reward' => $rarity->xpBonus() + fake()->numberBetween(10, 100),
            'is_active' => true,
        ];
    }
}
