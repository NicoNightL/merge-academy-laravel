<?php

namespace Database\Seeders;

use App\Enums\PromoCodeKind;
use App\Models\Catalog\Track;
use App\Models\Commerce\PromoCode;
use App\Models\Commerce\PromoCodeable;
use Illuminate\Database\Seeder;

class PromoCodeSeeder extends Seeder
{
    public function run(): void
    {
        $tracks = Track::where('is_published', true)->get();

        $promoCodes = [
            [
                'code' => 'WELCOME20',
                'kind' => PromoCodeKind::PERCENT,
                'value' => 20,
                'usage_limit' => 1000,
                'usage_count' => 0,
                'per_user_limit' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addYear(),
                'is_active' => true,
                'applicable_to' => ['all'],
                'restrictions' => ['new_users_only' => true],
            ],
            [
                'code' => 'STUDENT50',
                'kind' => PromoCodeKind::PERCENT,
                'value' => 50,
                'usage_limit' => 500,
                'usage_count' => 0,
                'per_user_limit' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(6),
                'is_active' => true,
                'applicable_to' => ['all'],
                'restrictions' => ['student_verified' => true],
            ],
            [
                'code' => 'SAVE500',
                'kind' => PromoCodeKind::FIXED,
                'value' => 5000, // 500 RUB in minor units
                'usage_limit' => 200,
                'usage_count' => 0,
                'per_user_limit' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonths(3),
                'is_active' => true,
                'applicable_to' => ['tracks'],
                'restrictions' => ['min_order' => 10000],
            ],
            [
                'code' => 'EARLYBIRD',
                'kind' => PromoCodeKind::PERCENT,
                'value' => 30,
                'usage_limit' => 100,
                'usage_count' => 0,
                'per_user_limit' => 1,
                'starts_at' => now(),
                'ends_at' => now()->addMonth(),
                'is_active' => true,
                'applicable_to' => ['tracks'],
                'restrictions' => [],
            ],
        ];

        foreach ($promoCodes as $promo) {
            $promoCode = PromoCode::updateOrCreate(
                ['code' => $promo['code']],
                $promo
            );

            // Link to all tracks
            foreach ($tracks as $track) {
                PromoCodeable::firstOrCreate([
                    'promo_code_id' => $promoCode->id,
                    'promo_codeable_type' => Track::class,
                    'promo_codeable_id' => $track->id,
                ]);
            }
        }

        $this->command->info('Promo codes seeded: '.count($promoCodes));
    }
}
