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
                'name' => 'Programming',
                'slug' => 'programming',
                'description' => 'Learn programming languages, algorithms, and software development',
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
                'name' => 'Design',
                'slug' => 'design',
                'description' => 'Master UI/UX design, graphic design, and visual creativity',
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
                'code' => 'music',
                'name' => 'Music & Audio',
                'slug' => 'music-audio',
                'description' => 'Music production, sound design, and audio engineering',
                'icon' => 'bi-music-note-beamed',
                'color' => '#8B5CF6',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 100,
                ],
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'code' => 'gamedev',
                'name' => 'Game Development',
                'slug' => 'game-development',
                'description' => 'Create games with Unity, Godot, and other engines',
                'icon' => 'bi-controller',
                'color' => '#F59E0B',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 150,
                ],
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'code' => 'datascience',
                'name' => 'Data Science',
                'slug' => 'data-science',
                'description' => 'Data analysis, machine learning, and AI fundamentals',
                'icon' => 'bi-graph-up',
                'color' => '#10B981',
                'settings' => [
                    'level_formula' => 'sqrt',
                    'xp_per_lesson' => 120,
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

        $this->command->info('Sections seeded: ' . count($sections));
    }
}
