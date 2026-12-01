<?php

namespace Database\Factories;

use App\Models\Service\AppSettings;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppSettingsFactory extends Factory
{
    protected $model = AppSettings::class;

    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'value' => ['setting' => fake()->word()],
            'type' => 'json',
            'group' => fake()->randomElement(['general', 'payment', 'email', 'judge0']),
            'description' => fake()->sentence(),
        ];
    }
}
