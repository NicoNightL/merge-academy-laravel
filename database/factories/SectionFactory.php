<?php

namespace Database\Factories;

use App\Models\Catalog\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        $code = fake()->unique()->slug(2);
        return [
            'code' => $code,
            'name' => ucfirst($code),
            'description' => fake()->paragraph(),
            'icon' => 'bi-code-slash',
            'color' => '#' . fake()->hexColor(),
            'settings' => [
                'level_formula' => 'sqrt',
                'xp_per_lesson' => 50,
            ],
            'sort_order' => fake()->numberBetween(1, 100),
            'is_active' => true,
        ];
    }
}
