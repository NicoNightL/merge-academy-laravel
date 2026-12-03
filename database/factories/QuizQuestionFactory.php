<?php

namespace Database\Factories;

use App\Models\Catalog\Lesson;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizQuestionFactory extends Factory
{
    protected $model = QuizQuestion::class;

    public function definition(): array
    {
        $types = ['single_choice', 'multiple_choice', 'true_false'];

        return [
            'lesson_id' => Lesson::factory()->state(['type' => 'quiz']),
            'question' => fake()->sentence(),
            'explanation' => fake()->paragraph(),
            'type' => fake()->randomElement($types),
            'sort_order' => fake()->numberBetween(1, 20),
            'points' => fake()->numberBetween(1, 10),
            'settings' => ['shuffle_options' => true],
        ];
    }
}
