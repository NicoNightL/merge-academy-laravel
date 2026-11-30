<?php

namespace Database\Factories;

use App\Models\Learning\SubmissionTestResult;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionTestResultFactory extends Factory
{
    protected $model = SubmissionTestResult::class;

    public function definition(): array
    {
        return [
            'submission_id' => Submission::factory(),
            'test_id' => CodeTaskTest::factory(),
            'passed' => fake()->boolean(70),
            'stdout' => fake()->optional()->sentence(),
            'stderr' => null,
            'time_ms' => fake()->numberBetween(10, 500),
            'memory_kb' => fake()->numberBetween(1000, 10000),
            'exit_code' => 0,
        ];
    }

    public function passed(): static
    {
        return $this->state(fn (array $attributes) => [
            'passed' => true,
            'exit_code' => 0,
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'passed' => false,
            'stderr' => 'Wrong answer',
            'exit_code' => 1,
        ]);
    }
}
