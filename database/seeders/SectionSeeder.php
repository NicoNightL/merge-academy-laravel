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
                'description' => 'Изучение языков программирования, алгоритмов и архитектуры ПО',
                'icon' => 'code',
                'color' => '#3B82F6',
                'sort_order' => 1,
                'is_active' => true,
                'settings' => ['difficulty_levels' => ['beginner', 'intermediate', 'advanced']],
            ],
            [
                'code' => 'web-development',
                'name' => 'Веб-разработка',
                'slug' => 'web-development',
                'description' => 'Создание современных веб-приложений: фронтенд, бэкенд, полный стек',
                'icon' => 'globe',
                'color' => '#8B5CF6',
                'sort_order' => 2,
                'is_active' => true,
                'settings' => ['technologies' => ['React', 'Vue', 'Laravel', 'Node.js']],
            ],
            [
                'code' => 'design',
                'name' => 'Дизайн',
                'slug' => 'design',
                'description' => 'UI/UX дизайн, графический дизайн, 3D моделирование и анимация',
                'icon' => 'palette',
                'color' => '#EC4899',
                'sort_order' => 3,
                'is_active' => true,
                'settings' => ['tools' => ['Figma', 'Blender', 'After Effects']],
            ],
            [
                'code' => 'game-dev',
                'name' => 'Геймдев',
                'slug' => 'game-dev',
                'description' => 'Разработка игр: Unity, Unreal Engine, геймдизайн, игровая графика',
                'icon' => 'gamepad',
                'color' => '#F59E0B',
                'sort_order' => 4,
                'is_active' => true,
                'settings' => ['engines' => ['Unity', 'Unreal Engine', 'Godot']],
            ],
            [
                'code' => 'data-science',
                'name' => 'Data Science & AI',
                'slug' => 'data-science',
                'description' => 'Машинное обучение, анализ данных, нейросети, LLM',
                'icon' => 'brain',
                'color' => '#10B981',
                'sort_order' => 5,
                'is_active' => true,
                'settings' => ['frameworks' => ['PyTorch', 'TensorFlow', 'Hugging Face']],
            ],
            [
                'code' => 'devops',
                'name' => 'DevOps & Cloud',
                'slug' => 'devops',
                'description' => 'CI/CD, контейнеризация, облачная инфраструктура, Kubernetes',
                'icon' => 'server',
                'color' => '#6366F1',
                'sort_order' => 6,
                'is_active' => true,
                'settings' => ['platforms' => ['AWS', 'GCP', 'Azure', 'DigitalOcean']],
            ],
        ];

        foreach ($sections as $section) {
            Section::updateOrCreate(
                ['code' => $section['code']],
                $section
            );
        }

        $this->command->info('Sections seeded successfully.');
    }
}
