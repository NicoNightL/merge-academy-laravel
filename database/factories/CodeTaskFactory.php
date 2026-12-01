<?php

namespace Database\Factories;

use App\Models\Learning\CodeTask;
use App\Models\Catalog\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class CodeTaskFactory extends Factory
{
    protected $model = CodeTask::class;

    public function definition(): array
    {
        return [
            'lesson_id' => Lesson::factory()->state(['type' => 'code_task']),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(3, true),
            'starter_code' => 'def solve():
    pass

if __name__ == "__main__":
    solve()',
            'solution_code' => 'def solve():
    print("Hello, World!")

if __name__ == "__main__":
    solve()',
            'time_limit' => 2.0,
            'memory_limit' => 256,
            'difficulty' => fake()->randomElement(['easy', 'medium', 'hard']),
            'is_published' => true,
        ];
    }
}
