<?php

namespace Database\Factories;

use App\Models\Service\Certificate;
use App\Models\Auth\User;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificateFactory extends Factory
{
    protected $model = Certificate::class;

    public function definition(): array
    {
        $user = User::factory()->create();
        $track = Track::factory()->create();
        
        return [
            'user_id' => $user->id,
            'track_id' => $track->id,
            'certificate_number' => 'CERT-' . fake()->unique()->numerify('########'),
            'verification_code' => Str::upper(Str::random(12)),
            'snapshot' => [
                'user_name' => $user->name,
                'track_title' => $track->title,
                'hours' => $track->estimated_hours ?? 10,
                'score' => fake()->numberBetween(70, 100),
                'issued_at' => now()->toISOString(),
                'certificate_number' => 'CERT-' . fake()->numerify('########'),
            ],
            'status' => 'active',
            'pdf_path' => null,
            'issued_at' => now(),
            'revoked_at' => null,
        ];
    }

    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'revoked',
            'revoked_at' => now(),
        ]);
    }
}
