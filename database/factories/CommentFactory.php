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
            'commentable_type' => 'App\Models\Catalog\Lesson',
            'commentable_id' => fake()->numberBetween(1, 100),
            'parent_id' => null,
            'content' => fake()->paragraph(),
            'is_approved' => true,
        ];
    }
}
