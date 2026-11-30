<?php

namespace Database\Factories;

use App\Enums\LessonType;
use App\Models\Learning\Lesson;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        return [
            'module_id' => Module::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'type' => fake()->randomElement(LessonType::cases()),
            'content' => ['blocks' => []],
            'video_url' => fake()->boolean(50) ? fake()->url() : null,
            'video_duration' => fake()->numberBetween(300, 3600),
            'sort_order' => fake()->numberBetween(1, 100),
            'is_published' => true,
            'is_free_preview' => fake()->boolean(20),
            'settings' => [],
        ];
    }

    public function theory(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => LessonType::Theory,
        ]);
    }

    public function video(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => LessonType::Video,
            'video_url' => fake()->url(),
        ]);
    }

    public function quiz(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => LessonType::Quiz,
        ]);
    }

    public function codeTask(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => LessonType::CodeTask,
        ]);
    }
}
