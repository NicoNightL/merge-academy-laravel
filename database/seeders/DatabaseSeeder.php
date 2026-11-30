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
            TrackSeeder::class,
            AchievementSeeder::class,
        ]);
    }
}
