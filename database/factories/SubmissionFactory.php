<?php

namespace Database\Factories;

use App\Enums\SubmissionStatus;
use App\Models\Learning\Submission;
use App\Models\Auth\User;
use App\Models\Learning\CodeTask;
use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        $status = fake()->randomElement(SubmissionStatus::cases());
        
        return [
            'user_id' => User::factory(),
            'code_task_id' => CodeTask::factory(),
            'language_id' => Judge0Language::factory(),
            'status' => $status,
            'payload' => ['code' => 'print("Hello")', 'input' => ''],
            'result' => $status === SubmissionStatus::COMPLETED ? ['output' => 'Hello
', 'passed' => true] : null,
            'submitted_at' => now(),
            'started_at' => $status !== SubmissionStatus::PENDING ? now() : null,
            'finished_at' => $status->isFinal() ? now() : null,
            'time_used' => fake()->randomFloat(3, 0.01, 2.0),
            'memory_used' => fake()->numberBetween(1024, 50000),
            'error_message' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SubmissionStatus::COMPLETED,
            'result' => ['output' => 'Success
', 'passed' => true],
            'finished_at' => now(),
        ]);
    }
}
