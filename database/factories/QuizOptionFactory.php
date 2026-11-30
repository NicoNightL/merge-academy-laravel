<?php

namespace Database\Factories;

use App\Models\Learning\QuizOption;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizOptionFactory extends Factory
{
    protected $model = QuizOption::class;

    public function definition(): array
    {
        return [
            'question_id' => QuizQuestion::factory(),
            'text' => fake()->sentence(),
            'is_correct' => false,
            'sort_order' => fake()->numberBetween(1, 5),
            'feedback' => fake()->optional()->sentence(),
        ];
    }

    public function correct(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_correct' => true,
        ]);
    }
}
