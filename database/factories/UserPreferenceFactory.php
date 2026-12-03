<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Service\UserPreference;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserPreferenceFactory extends Factory
{
    protected $model = UserPreference::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'creative_category_ids' => [fake()->numberBetween(1, 5), fake()->numberBetween(6, 10)],
            'learning_goals' => ['career_change', 'hobby_projects'],
            'notifications' => ['email' => true, 'push' => true, 'telegram' => false],
            'ui_preferences' => ['theme' => 'system', 'language' => 'ru'],
            'privacy_preferences' => ['profile_visible' => true, 'progress_visible' => true],
        ];
    }
}
