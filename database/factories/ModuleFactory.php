<?php

namespace Database\Factories;

use App\Models\Catalog\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition(): array
    {
        return [
            'track_id' => Track::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'sort_order' => fake()->numberBetween(1, 50),
            'unlock_rule' => null,
            'is_published' => true,
        ];
    }
}
