<?php

namespace Database\Factories;

use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(2),
            'name' => fake()->words(2, true),
            'description' => fake()->paragraph(),
            'icon' => fake()->randomElement(['code', 'design', 'video', 'music', '3d', 'game']),
            'color' => fake()->hexColor(),
            'sort_order' => fake()->numberBetween(1, 100),
            'is_active' => true,
            'settings' => [],
        ];
    }
}
