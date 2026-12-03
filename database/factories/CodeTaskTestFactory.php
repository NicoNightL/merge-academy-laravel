<?php

namespace Database\Factories;

use App\Models\Learning\CodeTask;
use App\Models\Learning\CodeTaskTest;
use Illuminate\Database\Eloquent\Factories\Factory;

class CodeTaskTestFactory extends Factory
{
    protected $model = CodeTaskTest::class;

    public function definition(): array
    {
        return [
            'code_task_id' => CodeTask::factory(),
            'input' => fake()->words(3, true),
            'expected_output' => fake()->sentence(),
            'description' => fake()->sentence(),
            'is_hidden' => fake()->boolean(30),
            'sort_order' => fake()->numberBetween(1, 10),
            'time_limit' => 1.0,
            'memory_limit' => 128,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_hidden' => true,
        ]);
    }
}
