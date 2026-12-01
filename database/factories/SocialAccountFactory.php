<?php

namespace Database\Factories;

use App\Models\Auth\SocialAccount;
use App\Models\Auth\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SocialAccountFactory extends Factory
{
    protected $model = SocialAccount::class;

    public function definition(): array
    {
        $providers = ['google', 'github', 'vk', 'yandex', 'telegram'];
        $provider = fake()->randomElement($providers);
        
        return [
            'user_id' => User::factory(),
            'provider' => $provider,
            'provider_id' => fake()->unique()->numerify('##########'),
            'provider_name' => fake()->name(),
            'provider_email' => fake()->safeEmail(),
            'avatar_url' => fake()->imageUrl(200, 200),
            'access_token' => Str::random(64),
            'refresh_token' => Str::random(64),
            'expires_at' => fake()->dateTimeBetween('now', '+1 year'),
            'raw_data' => ['provider' => $provider],
        ];
    }
}
