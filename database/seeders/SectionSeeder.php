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
                'code' => 'design',
                'name' => 'Дизайн',
                'slug' => 'design',
                'description' => 'UI/UX, графический дизайн, 3D и креативные навыки',
                'icon' => 'bi-palette',
                'color' => '#EC4899',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'code' => 'gamedev',
                'name' => 'Геймдев',
                'slug' => 'gamedev',
                'description' => 'Создание игр: движки, графика, геймплей и публикация',
                'icon' => 'bi-controller',
                'color' => '#8B5CF6',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'devops',
                'name' => 'DevOps',
                'slug' => 'devops',
                'description' => 'CI/CD, контейнеры, облака и инфраструктура как код',
                'icon' => 'bi-gear',
                'color' => '#06B6D4',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 4,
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
                'sort_order' => 5,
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
