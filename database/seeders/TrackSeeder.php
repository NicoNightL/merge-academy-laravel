<?php

namespace Database\Seeders;

use App\Enums\LessonType;
use App\Models\Catalog\Judge0Language;
use App\Models\Catalog\Module;
use App\Models\Catalog\Section;
use App\Models\Catalog\Track;
use App\Models\Learning\CodeTask;
use App\Models\Learning\CodeTaskLanguage;
use App\Models\Learning\CodeTaskTest;
use App\Models\Learning\Lesson;
use App\Models\Learning\QuizOption;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Seeder;

class TrackSeeder extends Seeder
{
    public function run(): void
    {
        $programming = Section::where('slug', 'programming')->first();
        $webDev = Section::where('slug', 'web-development')->first();
        $design = Section::where('slug', 'design')->first();
        $gameDev = Section::where('slug', 'game-dev')->first();

        // Python Basics Track
        $pythonTrack = Track::updateOrCreate(
            ['slug' => 'python-basics'],
            [
                'section_id' => $programming->id,
                'title' => 'Основы Python',
                'description' => 'Изучите основы программирования на Python с нуля. Переменные, циклы, функции, ООП и работа с файлами.',
                'slug' => 'python-basics',
                'kind' => 'standard',
                'thumbnail' => 'https://images.unsplash.com/photo-1526379095098-d400fd0bf935?w=800',
                'estimated_hours' => 40,
                'level' => 'beginner',
                'status' => 'published',
                'is_free' => true,
                'price' => 0,
                'currency' => 'RUB',
                'instructor_id' => null,
                'mechanics' => null,
                'settings' => ['certificate_template' => 'standard'],
                'published_at' => now(),
            ]
        );

        // Laravel Track
        $laravelTrack = Track::updateOrCreate(
            ['slug' => 'laravel-fundamentals'],
            [
                'section_id' => $webDev->id,
                'title' => 'Laravel: Основы фреймворка',
                'description' => 'Полный курс по Laravel: маршрутизация, контроллеры, Eloquent ORM, миграции, аутентификация, тестирование.',
                'slug' => 'laravel-fundamentals',
                'kind' => 'standard',
                'thumbnail' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=800',
                'estimated_hours' => 60,
                'level' => 'advanced',
                'status' => 'published',
                'is_free' => false,
                'price' => 2990000,
                'currency' => 'RUB',
                'instructor_id' => null,
                'mechanics' => null,
                'settings' => ['certificate_template' => 'standard', 'requires_prior_knowledge' => 'PHP basics'],
                'published_at' => now(),
            ]
        );

        // UI/UX Design Track
        $designTrack = Track::updateOrCreate(
            ['slug' => 'ui-ux-fundamentals'],
            [
                'section_id' => $design->id,
                'title' => 'Основы UI/UX дизайна',
                'description' => 'Принципы дизайна интерфейсов, UX-исследования, прототипирование в Figma, дизайн-системы.',
                'slug' => 'ui-ux-fundamentals',
                'kind' => 'standard',
                'thumbnail' => 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=800',
                'estimated_hours' => 50,
                'level' => 'intermediate',
                'status' => 'published',
                'is_free' => false,
                'price' => 2490000,
                'currency' => 'RUB',
                'instructor_id' => null,
                'mechanics' => null,
                'settings' => ['certificate_template' => 'design'],
                'published_at' => now(),
            ]
        );

        // Unity Game Dev Track
        $unityTrack = Track::updateOrCreate(
            ['slug' => 'unity-game-dev'],
            [
                'section_id' => $gameDev->id,
                'title' => 'Разработка игр на Unity',
                'description' => 'Создание 2D и 3D игр на Unity: C# скрипты, физика, анимация, UI, публикация в магазины приложений.',
                'slug' => 'unity-game-dev',
                'kind' => 'standard',
                'thumbnail' => 'https://images.unsplash.com/photo-1550745165-9bc0b258749f?w=800',
                'estimated_hours' => 80,
                'level' => 'advanced',
                'status' => 'published',
                'is_free' => false,
                'price' => 3490000,
                'currency' => 'RUB',
                'instructor_id' => null,
                'mechanics' => null,
                'settings' => ['certificate_template' => 'game'],
                'published_at' => now(),
            ]
        );

        // Create modules and lessons for Python Basics
        $this->createPythonTrackContent($pythonTrack);
        $this->createLaravelTrackContent($laravelTrack);

        $this->command->info('Demo tracks with content seeded successfully.');
    }

    private function createPythonTrackContent(Track $track): void
    {
        // Module 1: Getting Started
        $module1 = Module::updateOrCreate(
            ['track_id' => $track->id, 'sort_order' => 1],
            [
                'title' => 'Введение в Python',
                'description' => 'Установка Python, настройка окружения, первый скрипт',
                'status' => 'published',
            ]
        );

        // Lessons for Module 1
        $lesson1 = Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 1],
            [
                'title' => 'Что такое Python и зачем он нужен',
                'slug' => 'what-is-python',
                'type' => LessonType::Theory,
                'content' => ['blocks' => [['type' => 'text', 'content' => 'Python — это высокоуровневый интерпретируемый язык программирования...']]],
                'status' => 'published',
                'is_free_preview' => true,
            ]
        );

        $lesson2 = Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 2],
            [
                'title' => 'Установка и настройка окружения',
                'slug' => 'setup-environment',
                'type' => LessonType::Video,
                'video_url' => 'https://www.youtube.com/watch?v=example',
                'video_duration' => 900,
                'status' => 'published',
                'is_free_preview' => true,
            ]
        );

        $lesson3 = Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 3],
            [
                'title' => 'Ваш первый скрипт: Hello World',
                'slug' => 'hello-world',
                'type' => LessonType::CodeTask,
                'status' => 'published',
            ]
        );

        // Code task for lesson 3
        $codeTask = CodeTask::updateOrCreate(
            ['lesson_id' => $lesson3->id],
            [
                'description' => 'Напишите программу, которая выводит "Hello, World!"',
                'starter_code' => '# Write your code here\n',
                'solution_code' => 'print("Hello, World!")',
                'time_limit' => 2,
                'memory_limit' => 256,
            ]
        );

        $pythonLang = Judge0Language::where('slug', 'python')->first();
        if ($pythonLang) {
            CodeTaskLanguage::updateOrCreate(
                ['code_task_id' => $codeTask->id, 'judge0_language_id' => $pythonLang->id],
                [
                    'starter_code' => '# Write your code here
',
                    'solution_code' => 'print("Hello, World!")',
                ]
            );

            CodeTaskTest::updateOrCreate(
                ['code_task_id' => $codeTask->id, 'sort_order' => 1],
                [
                    'input' => '',
                    'expected_output' => 'Hello, World!\n',
                    'name' => 'Basic output test',
                    'is_hidden' => false,
                    'score' => 10,
                ]
            );
        }

        // Quiz for Module 1
        $lesson4 = Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 4],
            [
                'title' => 'Проверка знаний: Основы Python',
                'slug' => 'module-1-quiz',
                'type' => LessonType::Quiz,
                'status' => 'published',
            ]
        );

        $q1 = QuizQuestion::updateOrCreate(
            ['lesson_id' => $lesson4->id, 'sort_order' => 1],
            ['question' => 'Какой оператор используется для вывода в Python?', 'type' => 'single', 'score' => 5]
        );
        QuizOption::updateOrCreate(['quiz_question_id' => $q1->id, 'option_text' => 'print()', 'is_correct' => true, 'sort_order' => 1]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q1->id, 'option_text' => 'echo()', 'is_correct' => false, 'sort_order' => 2]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q1->id, 'option_text' => 'console.log()', 'is_correct' => false, 'sort_order' => 3]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q1->id, 'option_text' => 'printf()', 'is_correct' => false, 'sort_order' => 4]);

        $q2 = QuizQuestion::updateOrCreate(
            ['lesson_id' => $lesson4->id, 'sort_order' => 2],
            ['question' => 'Какой из типов данных является изменяемым?', 'type' => 'single', 'score' => 5]
        );
        QuizOption::updateOrCreate(['quiz_question_id' => $q2->id, 'option_text' => 'list', 'is_correct' => true, 'sort_order' => 1]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q2->id, 'option_text' => 'tuple', 'is_correct' => false, 'sort_order' => 2]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q2->id, 'option_text' => 'str', 'is_correct' => false, 'sort_order' => 3]);
        QuizOption::updateOrCreate(['quiz_question_id' => $q2->id, 'option_text' => 'int', 'is_correct' => false, 'sort_order' => 4]);

        // Module 2: Variables and Data Types
        $module2 = Module::updateOrCreate(
            ['track_id' => $track->id, 'sort_order' => 2],
            [
                'title' => 'Переменные и типы данных',
                'description' => 'Переменные, числа, строки, списки, кортежи, словари',
                'status' => 'published',
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module2->id, 'sort_order' => 1],
            [
                'title' => 'Переменные и присваивание',
                'slug' => 'variables-assignment',
                'type' => LessonType::Theory,
                'content' => ['blocks' => [['type' => 'text', 'content' => 'Переменные в Python создаются при присваивании...']]],
                'status' => 'published',
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module2->id, 'sort_order' => 2],
            [
                'title' => 'Числовые типы данных',
                'slug' => 'numeric-types',
                'type' => LessonType::Theory,
                'content' => ['blocks' => [['type' => 'text', 'content' => 'int, float, complex...']]],
                'status' => 'published',
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module2->id, 'sort_order' => 3],
            [
                'title' => 'Строки и форматирование',
                'slug' => 'strings-formatting',
                'type' => LessonType::Video,
                'video_url' => 'https://www.youtube.com/watch?v=example2',
                'video_duration' => 1200,
                'status' => 'published',
            ]
        );
    }

    private function createLaravelTrackContent(Track $track): void
    {
        // Module 1: Introduction to Laravel
        $module1 = Module::updateOrCreate(
            ['track_id' => $track->id, 'sort_order' => 1],
            [
                'title' => 'Введение в Laravel',
                'description' => 'Установка, структура проекта, основные концепции',
                'status' => 'published',
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 1],
            [
                'title' => 'Что такое Laravel',
                'slug' => 'what-is-laravel',
                'type' => LessonType::Theory,
                'content' => ['blocks' => [['type' => 'text', 'content' => 'Laravel — это PHP фреймворк для веб-разработки...']]],
                'status' => 'published',
                'is_free_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 2],
            [
                'title' => 'Установка Laravel и настройка окружения',
                'slug' => 'laravel-installation',
                'type' => LessonType::Video,
                'video_url' => 'https://www.youtube.com/watch?v=laravel-install',
                'video_duration' => 1800,
                'status' => 'published',
                'is_free_preview' => true,
            ]
        );

        Lesson::updateOrCreate(
            ['module_id' => $module1->id, 'sort_order' => 3],
            [
                'title' => 'Структура Laravel проекта',
                'slug' => 'laravel-structure',
                'type' => LessonType::Theory,
                'content' => ['blocks' => [['type' => 'text', 'content' => 'app/, config/, database/, resources/, routes/...']]],
                'status' => 'published',
            ]
        );
    }
}
