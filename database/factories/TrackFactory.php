<?php

namespace Database\Factories;

use App\Enums\TrackKind;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrackFactory extends Factory
{
    protected $model = Track::class;

    public function definition(): array
    {
        return [
            'section_id' => Section::factory(),
            'code' => fake()->unique()->slug(3),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraphs(3, true),
            'short_description' => fake()->sentence(),
            'kind' => fake()->randomElement(TrackKind::cases()),
            'cover_image' => fake()->imageUrl(800, 450),
            'estimated_hours' => fake()->numberBetween(5, 100),
            'difficulty' => fake()->numberBetween(1, 5),
            'is_published' => true,
            'is_free' => fake()->boolean(30),
            'price_minor' => fake()->numberBetween(0, 500000),
            'currency' => 'RUB',
            'sort_order' => fake()->numberBetween(1, 100),
            'settings' => [],
            'published_at' => now()->subDays(fake()->numberBetween(1, 365)),
        ];
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_free' => true,
            'price_minor' => 0,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_free' => false,
            'price_minor' => fake()->numberBetween(100000, 500000),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
