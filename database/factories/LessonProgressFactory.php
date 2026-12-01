<?php

namespace Database\Factories;

use App\Enums\LessonProgressStatus;
use App\Models\Learning\LessonProgress;
use App\Models\Learning\Enrollment;
use App\Models\Catalog\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonProgressFactory extends Factory
{
    protected $model = LessonProgress::class;

    public function definition(): array
    {
        $status = fake()->randomElement(LessonProgressStatus::cases());
        
        return [
            'enrollment_id' => Enrollment::factory(),
            'lesson_id' => Lesson::factory(),
            'status' => $status,
            'started_at' => $status !== LessonProgressStatus::NOT_STARTED ? fake()->dateTimeBetween('-1 month', 'now') : null,
            'completed_at' => $status === LessonProgressStatus::COMPLETED ? now() : null,
            'score' => in_array($status, [LessonProgressStatus::COMPLETED, LessonProgressStatus::FAILED]) ? fake()->numberBetween(0, 100) : null,
            'time_spent' => fake()->numberBetween(0, 7200),
            'meta' => [],
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => LessonProgressStatus::COMPLETED,
            'completed_at' => now(),
            'score' => fake()->numberBetween(60, 100),
        ]);
    }
}
