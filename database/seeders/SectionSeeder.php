<?php

namespace Database\Seeders;

use App\Models\Catalog\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'code' => 'programming',
                'name' => 'Программирование',
                'slug' => 'programming',
                'description' => 'Изучай языки программирования, алгоритмы и программную разработку',
                'icon' => 'bi-code-slash',
                'color' => '#3B82F6',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'code' => 'agriculture',
                'name' => 'Сельское хозяйство',
                'slug' => 'agriculture',
                'description' => 'Современное земледелие, агротехнологии и фермерство',
                'icon' => 'bi-flower1',
                'color' => '#22C55E',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
        ];

        foreach ($sections as $section) {
            Section::updateOrCreate(
                ['code' => $section['code']],
                $section
            );
        }

        $this->command->info('Sections seeded: '.count($sections));
    }
}
