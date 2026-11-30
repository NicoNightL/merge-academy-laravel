<?php

namespace Database\Factories;

use App\Models\Learning\CodeTaskTest;
use Illuminate\Database\Eloquent\Factories\Factory;

class CodeTaskTestFactory extends Factory
{
    protected $model = CodeTaskTest::class;

    public function definition(): array
    {
        return [
            'code_task_id' => CodeTask::factory(),
            'input' => fake()->optional()->sentence(),
            'expected_output' => fake()->sentence(),
            'description' => fake()->optional()->sentence(),
            'sort_order' => fake()->numberBetween(1, 20),
            'is_hidden' => fake()->boolean(50),
            'points' => fake()->numberBetween(1, 10),
            'time_limit_ms' => 2000,
            'memory_limit_mb' => 256,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_hidden' => true,
        ]);
    }

    public function visible(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_hidden' => false,
        ]);
    }
}
