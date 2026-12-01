<?php

namespace Database\Factories;

use App\Enums\LessonType;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function socialOnly(): static
    {
        return $this->state(fn (array $attributes) => [
            'email' => 'telegram_' . fake()->unique()->numberBetween(1000, 9999) . '@merge.local',
            'password' => null,
        ]);
    }
}
