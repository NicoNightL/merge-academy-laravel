<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Learning\Submission;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'code_task_id' => CodeTask::factory(),
            'language_id' => Judge0Language::factory(),
            'code' => 'print("Hello World")',
            'status' => fake()->randomElement(SubmissionStatus::cases()),
            'stdout' => null,
            'stderr' => null,
            'compile_output' => null,
            'time_ms' => fake()->optional()->numberBetween(50, 2000),
            'memory_kb' => fake()->optional()->numberBetween(5000, 50000),
            'exit_code' => null,
            'test_results' => null,
            'score' => fake()->optional()->numberBetween(0, 100),
            'submission_number' => 1,
            'metadata' => [],
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SubmissionStatus::Completed,
            'stdout' => 'Hello World',
            'exit_code' => 0,
            'score' => 100,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SubmissionStatus::Failed,
            'stderr' => 'Runtime error',
            'exit_code' => 1,
            'score' => 0,
        ]);
    }

    public function compilationError(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SubmissionStatus::CompilationError,
            'compile_output' => 'Syntax error on line 1',
            'exit_code' => -1,
            'score' => 0,
        ]);
    }
}
