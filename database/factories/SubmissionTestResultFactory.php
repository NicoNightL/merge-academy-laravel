<?php

namespace Database\Factories;

use App\Models\Learning\SubmissionTestResult;
use App\Models\Learning\Submission;
use App\Models\Learning\CodeTaskTest;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionTestResultFactory extends Factory
{
    protected $model = SubmissionTestResult::class;

    public function definition(): array
    {
        return [
            'submission_id' => Submission::factory(),
            'test_id' => CodeTaskTest::factory(),
            'status' => fake()->randomElement(['passed', 'failed', 'error', 'timeout']),
            'output' => fake()->sentence(),
            'error' => null,
            'time_used' => fake()->randomFloat(3, 0.01, 1.0),
            'memory_used' => fake()->numberBetween(1024, 10000),
            'exit_code' => 0,
        ];
    }
}
