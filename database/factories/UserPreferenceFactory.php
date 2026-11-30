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
            'creative_category_ids' => [],
            'learning_goals' => [],
            'notifications' => [
                'email' => true,
                'push' => true,
                'telegram' => false,
                'marketing' => true,
                'weekly_digest' => true,
            ],
            'ui' => [
                'theme' => 'system',
                'language' => 'ru',
                'video_quality' => 'auto',
                'code_editor_theme' => 'vs-dark',
            ],
            'privacy' => [
                'show_profile' => true,
                'show_progress' => true,
                'show_certificates' => true,
                'allow_mentor_contact' => false,
            ],
        ];
    }
}
