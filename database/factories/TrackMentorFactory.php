<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Catalog\Track;
use App\Models\Catalog\TrackMentor;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrackMentorFactory extends Factory
{
    protected $model = TrackMentor::class;

    public function definition(): array
    {
        return [
            'track_id' => Track::factory(),
            'user_id' => User::factory(),
            'role' => fake()->randomElement(['lead', 'reviewer', 'assistant']),
        ];
    }

    public function lead(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'lead',
        ]);
    }

    public function reviewer(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'reviewer',
        ]);
    }
}
