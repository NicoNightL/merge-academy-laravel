<?php

namespace Database\Factories;

use App\Enums\LessonType;
use App\Models\Catalog\Lesson;
use App\Models\Catalog\Module;
use Illuminate\Database\Eloquent\Factories\Factory;

class LessonFactory extends Factory
{
    protected $model = Lesson::class;

    public function definition(): array
    {
        $type = fake()->randomElement(LessonType::cases());
        
        return [
            'module_id' => Module::factory(),
            'type' => $type,
            'title' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(5),
            'description' => fake()->paragraph(),
            'content' => $this->generateContent($type),
            'settings' => $this->generateSettings($type),
            'sort_order' => fake()->numberBetween(1, 50),
            'is_published' => true,
            'is_free' => fake()->boolean(20),
            'estimated_minutes' => fake()->numberBetween(10, 120),
        ];
    }

    private function generateContent(LessonType $type): array
    {
        return match ($type) {
            LessonType::THEORY => ['html' => fake()->paragraphs(5, true)],
            LessonType::VIDEO => ['video_url' => 'https://www.youtube.com/watch?v=' . Str::random(11), 'duration' => fake()->numberBetween(300, 3600)],
            LessonType::QUIZ => ['passing_score' => 70, 'shuffle_questions' => true],
            LessonType::CODE_TASK => ['language' => 'python', 'difficulty' => 'easy'],
            LessonType::FIELD_TASK => ['instructions' => fake()->paragraphs(2, true), 'file_types' => ['pdf', 'zip', 'png']],
            LessonType::ASSIGNMENT => ['prompt' => fake()->paragraph(), 'max_file_size' => 10485760],
        };
    }

    private function generateSettings(LessonType $type): array
    {
        return match ($type) {
            LessonType::VIDEO => ['autoplay' => false, 'show_controls' => true],
            LessonType::QUIZ => ['time_limit' => null, 'attempts' => 3],
            LessonType::CODE_TASK => ['timeout' => 30, 'memory_limit' => 256],
            default => [],
        };
    }
}
