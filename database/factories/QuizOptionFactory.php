<?php

namespace Database\Factories;

use App\Models\Learning\QuizOption;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

class QuizOptionFactory extends Factory
{
    protected $model = QuizOption::class;

    public function definition(): array
    {
        return [
            'question_id' => QuizQuestion::factory(),
            'text' => fake()->sentence(),
            'is_correct' => fake()->boolean(25),
            'sort_order' => fake()->numberBetween(1, 5),
        ];
    }

    public function correct(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_correct' => true,
        ]);
    }
}
