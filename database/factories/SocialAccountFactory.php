<?php

namespace Database\Factories;

use App\Enums\SocialProvider;
use App\Models\Service\SocialAccount;
use Illuminate\Database\Eloquent\Factories\Factory;

class SocialAccountFactory extends Factory
{
    protected $model = SocialAccount::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'provider' => fake()->randomElement(SocialProvider::cases()),
            'provider_user_id' => fake()->uuid(),
            'email' => fake()->safeEmail(),
            'name' => fake()->name(),
            'avatar_url' => fake()->imageUrl(),
            'access_token' => 'encrypted_token',
            'refresh_token' => 'encrypted_refresh',
            'token_expires_at' => now()->addDays(30),
            'metadata' => [],
        ];
    }
}
