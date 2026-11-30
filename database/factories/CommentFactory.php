<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Learning\Comment;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'commentable_type' => Lesson::class,
            'commentable_id' => Lesson::factory(),
            'parent_id' => null,
            'content' => fake()->paragraph(),
            'is_pinned' => false,
            'is_edited' => false,
        ];
    }

    public function reply(): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => Comment::factory(),
        ]);
    }

    public function pinned(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_pinned' => true,
        ]);
    }
}
