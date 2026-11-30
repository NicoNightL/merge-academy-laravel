<?php

namespace Database\Factories;

use App\Models\Learning\CodeTask;
use Illuminate\Database\Eloquent\Factories\Factory;

class CodeTaskFactory extends Factory
{
    protected $model = CodeTask::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory()->codeTask(),
            'title' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'starter_code' => [],
            'solution_code' => [],
            'time_limit_ms' => 2000,
            'memory_limit_mb' => 256,
            'cpu_limit_ms' => 5000,
            'stack_limit_kb' => 8192,
            'settings' => [],
        ];
    }
}
