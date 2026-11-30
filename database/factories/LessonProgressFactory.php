<?php

namespace Database\Factories;

use App\Enums\LessonProgressStatus;
use App\Models\Learning\LessonProgress;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonProgressFactory extends Factory
{
    protected $model = LessonProgress::class;

    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory(),
            'lesson_id' => Lesson::factory(),
            'status' => fake()->randomElement(LessonProgressStatus::cases()),
            'started_at' => now()->subDays(fake()->numberBetween(0, 30)),
            'completed_at' => fake()->boolean(60) ? now()->subDays(fake()->numberBetween(0, 10)) : null,
            'watch_time_seconds' => fake()->numberBetween(0, 3600),
            'quiz_score' => fake()->optional()->numberBetween(0, 100),
            'code_task_attempts' => 0,
            'last_code_submission_id' => null,
            'metadata' => [],
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LessonProgressStatus::Completed,
            'completed_at' => now(),
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LessonProgressStatus::InProgress,
            'completed_at' => null,
        ]);
    }

    public function notStarted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LessonProgressStatus::NotStarted,
            'started_at' => null,
            'completed_at' => null,
        ]);
    }
}
