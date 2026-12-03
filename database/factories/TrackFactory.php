<?php

namespace Database\Factories;

use App\Enums\TrackKind;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

class TrackFactory extends Factory
{
    protected $model = Track::class;

    public function definition(): array
    {
        return [
            'section_id' => Section::factory(),
            'kind' => fake()->randomElement(TrackKind::cases()),
            'title' => fake()->sentence(3),
            'slug' => fake()->unique()->slug(4),
            'description' => fake()->paragraphs(3, true),
            'cover_image' => null,
            'mechanics' => [
                'version' => 1,
                'type' => 'linear',
            ],
            'settings' => [
                'xp_per_lesson' => 100,
                'certificate_enabled' => true,
            ],
            'sort_order' => fake()->numberBetween(1, 50),
            'is_published' => true,
            'is_featured' => fake()->boolean(20),
            'difficulty' => fake()->numberBetween(1, 5),
            'estimated_hours' => fake()->randomFloat(1, 5, 50),
            'price_minor' => fake()->boolean(30) ? fake()->numberBetween(5000, 50000) : 0,
            'currency' => 'RUB',
        ];
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'price_minor' => 0,
        ]);
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'price_minor' => fake()->numberBetween(5000, 50000),
        ]);
    }
}
