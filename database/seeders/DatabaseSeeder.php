<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SectionSeeder::class,
            RolePermissionSeeder::class,
            Judge0LanguageSeeder::class,
            DemoDataSeeder::class,
            AchievementSeeder::class,
            PromoCodeSeeder::class,
        ]);
    }
}
