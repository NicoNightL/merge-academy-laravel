<?php

namespace Database\Factories;

use App\Models\Auth\User;
use App\Models\Catalog\Track;
use App\Models\Service\Certificate;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'track_id' => Track::factory(),
            'certificate_number' => 'CERT-'.now()->format('Y').'-'.fake()->unique()->randomNumber(6),
            'verification_code' => fake()->unique()->regexify('[A-Z0-9]{12}'),
            'snapshot' => [
                'user_name' => fake()->name(),
                'track_title' => fake()->sentence(3),
                'section_name' => fake()->words(2, true),
                'hours' => fake()->numberBetween(10, 100),
                'score' => fake()->numberBetween(70, 100),
                'issued_at' => now()->format('Y-m-d'),
            ],
            'pdf_media_id' => null,
            'issued_at' => now()->subDays(fake()->numberBetween(0, 365)),
            'revoked_at' => null,
            'revocation_reason' => null,
        ];
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'revoked_at' => now(),
            'revocation_reason' => 'Policy violation',
        ]);
    }
}
