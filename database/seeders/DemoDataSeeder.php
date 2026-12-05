<?php

namespace Database\Seeders;

use App\Enums\LessonType;
use App\Enums\TrackKind;
use App\Models\Catalog\Judge0Language;
use App\Models\Catalog\Lesson;
use App\Models\Catalog\Module;
use App\Models\Catalog\Section;
use App\Models\Catalog\Tag;
use App\Models\Auth\User;
use App\Models\Catalog\Track;
use App\Models\Learning\CodeTask;
use App\Models\Learning\CodeTaskTest;
use App\Models\Learning\QuizOption;
use App\Models\Learning\QuizQuestion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get sections
        $programming = Section::where('code', 'programming')->first();
        $agriculture = Section::where('code', 'agriculture')->first();

        
        // Get or create creator user
        $creator = User::firstOrCreate(
            ['email' => 'creator@merge.academy'],
            [
                'name' => 'Course Creator',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        // Assign creator role
        $creatorRole = DB::table('roles')->where('name', 'creator')->where('guard_name', 'web')->value('id');
        if ($creatorRole) {
            DB::table('model_has_roles')->upsert([
                'role_id' => $creatorRole,
                'model_id' => $creator->id,
                'model_type' => get_class($creator),
            ], ['role_id', 'model_id', 'model_type']);
        }


        if (! $programming || ! $agriculture) {
            $this->command->error('Sections not found. Run SectionSeeder first.');

            return;
        }

        // Get Python language
        $python = Judge0Language::where('slug', 'python')->first();
        $javascript = Judge0Language::where('slug', 'javascript')->first();

        // ===== TRACK 1: Python Basics =====
        $pythonBasics = Track::updateOrCreate(
            ['slug' => 'python-basics'],
            [
                'section_id' => $programming->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Python Basics for Creative Coding',
                'description' => 'Learn Python fundamentals through creative projects: drawing with turtle, generating art, and making simple games.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 20,
                ],
                'sort_order' => 1,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 1,
                'estimated_hours' => 20,
                'price_minor' => 0,
                'currency' => 'RUB',
            ]
        );

        // Modules for Python Basics
        $m1 = Module::updateOrCreate(
            ['track_id' => $pythonBasics->id, 'title' => 'Getting Started with Python'],
            [
                'track_id' => $pythonBasics->id,
                'title' => 'Getting Started with Python',
                'description' => 'Set up your environment and write your first Python programs',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $m2 = Module::updateOrCreate(
            ['track_id' => $pythonBasics->id, 'title' => 'Creative Drawing with Turtle'],
            [
                'track_id' => $pythonBasics->id,
                'title' => 'Creative Drawing with Turtle',
                'description' => 'Create beautiful geometric art using Python turtle graphics',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $m1->id],
                'is_published' => true,
            ]
        );

        $m3 = Module::updateOrCreate(
            ['track_id' => $pythonBasics->id, 'title' => 'Building Interactive Programs'],
            [
                'track_id' => $pythonBasics->id,
                'title' => 'Building Interactive Programs',
                'description' => 'Learn about user input, conditionals, and loops',
                'sort_order' => 3,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $m2->id],
                'is_published' => true,
            ]
        );

        // Lessons for Module 1
        $this->createLesson($m1, [
            'type' => LessonType::THEORY,
            'title' => 'Welcome to Python',
            'slug' => 'welcome-to-python',
            'description' => "Introduction to Python and why it's great for creative coding",
            'content' => ['html' => '<h2>Welcome!</h2><p>Python is a versatile language perfect for creative projects...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 15,
        ]);

        $this->createLesson($m1, [
            'type' => LessonType::VIDEO,
            'title' => 'Setting Up Your Environment',
            'slug' => 'setting-up-environment',
            'description' => 'Install Python and VS Code',
            'content' => ['video_url' => 'https://www.youtube.com/watch?v=example1', 'duration' => 600],
            'sort_order' => 2,
            'estimated_minutes' => 10,
        ]);

        $this->createLesson($m1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Your First Program: Hello World',
            'slug' => 'hello-world',
            'description' => 'Write and run your first Python program',
            'content' => ['language' => 'python', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 10, 'memory_limit' => 64],
            'sort_order' => 3,
            'estimated_minutes' => 15,
        ]);

        $this->createLesson($m1, [
            'type' => LessonType::QUIZ,
            'title' => 'Python Basics Quiz',
            'slug' => 'python-basics-quiz',
            'description' => 'Test your understanding of the basics',
            'content' => ['passing_score' => 70, 'shuffle_questions' => true],
            'sort_order' => 4,
            'estimated_minutes' => 10,
        ]);

        // Lessons for Module 2
        $turtleLesson = $this->createLesson($m2, [
            'type' => LessonType::THEORY,
            'title' => 'Introduction to Turtle Graphics',
            'slug' => 'intro-turtle-graphics',
            'description' => 'Learn the turtle module for drawing',
            'content' => ['html' => '<h2>Turtle Graphics</h2><p>The turtle module lets you draw...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($m2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Draw a Square',
            'slug' => 'draw-square',
            'description' => 'Use turtle to draw a square',
            'content' => ['language' => 'python', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($m2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Draw a Colorful Spiral',
            'slug' => 'draw-spiral',
            'description' => 'Create a beautiful spiral pattern',
            'content' => ['language' => 'python', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 20, 'memory_limit' => 64],
            'sort_order' => 3,
            'estimated_minutes' => 25,
        ]);

        $this->createLesson($m2, [
            'type' => LessonType::QUIZ,
            'title' => 'Turtle Graphics Quiz',
            'slug' => 'turtle-quiz',
            'description' => 'Test your turtle knowledge',
            'content' => ['passing_score' => 70],
            'sort_order' => 4,
            'estimated_minutes' => 10,
        ]);

        // Lessons for Module 3
        $this->createLesson($m3, [
            'type' => LessonType::THEORY,
            'title' => 'Variables and Data Types',
            'slug' => 'variables-data-types',
            'description' => 'Understanding variables, strings, numbers, and booleans',
            'content' => ['html' => '<h2>Variables</h2><p>Variables store data...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($m3, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Interactive Greeting Program',
            'slug' => 'interactive-greeting',
            'description' => 'Create a program that asks for your name and greets you',
            'content' => ['language' => 'python', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($m3, [
            'type' => LessonType::FIELD_TASK,
            'title' => 'Creative Project: Personal Art Generator',
            'slug' => 'personal-art-generator',
            'description' => 'Build a program that generates unique art based on your name',
            'content' => ['instructions' => 'Create a Python program that takes your name as input and generates a unique piece of art using turtle graphics. Submit your code and a screenshot.', 'file_types' => ['py', 'png']],
            'sort_order' => 3,
            'estimated_minutes' => 60,
        ]);

        $this->createLesson($m3, [
            'type' => LessonType::ASSIGNMENT,
            'title' => 'Final Project: Interactive Art Gallery',
            'slug' => 'interactive-art-gallery',
            'description' => 'Build a complete interactive art gallery program',
            'content' => ['prompt' => 'Create a Python program that displays a gallery of your turtle art. Users can navigate with keyboard arrows. Include at least 5 different drawings.', 'max_file_size' => 10485760],
            'sort_order' => 4,
            'estimated_minutes' => 120,
        ]);

        
        // ===== TRACK 2: Веб-дизайн (в Программирование) =====
        $webDesign = Track::updateOrCreate(
            ['slug' => 'web-design-fundamentals'],
            [
                'section_id' => $programming->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Основы веб-дизайна',
                'description' => 'HTML, CSS и принципы дизайна для создания красивых сайтов',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 25,
                ],
                'sort_order' => 2,
                'is_published' => true,
                'is_featured' => true,
                'difficulty' => 1,
                'estimated_hours' => 25,
                'price_minor' => 0,
                'currency' => 'RUB',
            ]
        );

        $wdModule1 = Module::updateOrCreate(
            ['track_id' => $webDesign->id, 'title' => 'Основы HTML и CSS'],
            [
                'track_id' => $webDesign->id,
                'title' => 'Основы HTML и CSS',
                'description' => 'Структура и стилизация веб-страниц',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($wdModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Введение в HTML',
            'slug' => 'intro-html',
            'description' => 'Структура HTML и семантические элементы',
            'content' => ['html' => '<h2>Основы HTML</h2><p>HTML задает структуру страницы...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($wdModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Создайте свою первую веб-страницу',
            'slug' => 'first-webpage',
            'description' => 'Создайте простую HTML страницу с заголовками, параграфами и изображениями',
            'content' => ['language' => 'html', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 10, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($wdModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Основы CSS',
            'slug' => 'css-fundamentals',
            'description' => 'Стилизация с CSS: селекторы, свойства и блочная модель',
            'content' => ['html' => '<h2>Основы CSS</h2><p>CSS стилизует ваш HTML...</p>'],
            'sort_order' => 3,
            'estimated_minutes' => 30,
        ]);

        $wdModule2 = Module::updateOrCreate(
            ['track_id' => $webDesign->id, 'title' => 'UI/UX и адаптивный дизайн'],
            [
                'track_id' => $webDesign->id,
                'title' => 'UI/UX и адаптивный дизайн',
                'description' => 'Принципы пользовательского интерфейса и адаптивная верстка',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $wdModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($wdModule2, [
            'type' => LessonType::THEORY,
            'title' => 'Принципы UX дизайна',
            'slug' => 'ux-principles',
            'description' => 'Пользовательский опыт и юзабилити',
            'content' => ['html' => '<h2>UX Дизайн</h2><p>Создавайте удобные интерфейсы...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($wdModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Адаптивная верстка с Flexbox',
            'slug' => 'responsive-flexbox',
            'description' => 'Создайте адаптивный макет с Flexbox',
            'content' => ['language' => 'css', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 40,
        ]);

        $this->createLesson($wdModule2, [
            'type' => LessonType::QUIZ,
            'title' => 'Тест: Веб-дизайн',
            'slug' => 'web-design-quiz',
            'description' => 'Проверьте знания по веб-дизайну',
            'content' => ['passing_score' => 70, 'shuffle_questions' => true],
            'sort_order' => 3,
            'estimated_minutes' => 20,
        ]);

        // ===== TRACK 3: Умная ферма IoT (в Сельское хозяйство) =====
        $smartFarm = Track::updateOrCreate(
            ['slug' => 'smart-farm-iot'],
            [
                'section_id' => $agriculture->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::QUEST,
                'title' => 'Умная ферма: IoT и автоматизация',
                'description' => 'Создайте автоматизированную ферму с датчиками и микроконтроллерами',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'quest',
                    'xp_per_lesson' => 150,
                    'quest_rewards' => [
                        'xp_bonus' => 500,
                        'achievement_slug' => 'smart-farmer',
                    ],
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 30,
                ],
                'sort_order' => 2,
                'is_published' => true,
                'is_featured' => true,
                'difficulty' => 2,
                'estimated_hours' => 30,
                'price_minor' => 1500000,
                'currency' => 'RUB',
            ]
        );

        $sfModule1 = Module::updateOrCreate(
            ['track_id' => $smartFarm->id, 'title' => 'Датчики и микроконтроллеры'],
            [
                'track_id' => $smartFarm->id,
                'title' => 'Датчики и микроконтроллеры',
                'description' => 'Arduino, ESP32, датчики почвы, климата и уровня воды',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($sfModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Введение в агро-IoT',
            'slug' => 'intro-agro-iot',
            'description' => 'Интернет вещей в современном сельском хозяйстве',
            'content' => ['html' => '<h2>Агро-IoT</h2><p>Умные фермы и прецизионное земледелие...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($sfModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Чтение данных с DHT22',
            'slug' => 'read-dht22',
            'description' => 'Получите температуру и влажность с датчика DHT22',
            'content' => ['language' => 'cpp', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 40,
        ]);

        $sfModule2 = Module::updateOrCreate(
            ['track_id' => $smartFarm->id, 'title' => 'Автоматизация и управление'],
            [
                'track_id' => $smartFarm->id,
                'title' => 'Автоматизация и управление',
                'description' => 'Реле, актуаторы, ПИД-регуляторы и веб-панель',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $sfModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($sfModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'ПИД-регулятор температуры',
            'slug' => 'pid-temperature',
            'description' => 'Реализуйте ПИД-управление нагревателем',
            'content' => ['language' => 'cpp', 'difficulty' => 'advanced'],
            'settings' => ['timeout' => 30, 'memory_limit' => 128],
            'sort_order' => 1,
            'estimated_minutes' => 60,
        ]);

        $this->createLesson($sfModule2, [
            'type' => LessonType::ASSIGNMENT,
            'title' => 'Финальный проект: Автоматизированная теплица',
            'slug' => 'auto-greenhouse',
            'description' => 'Создайте полную систему климат-контроля',
            'content' => ['prompt' => 'Напишите программу для ESP32: чтение датчиков, управление реле, поддержание целевой температуры/влажности, логирование данных, веб-дашборд.', 'max_file_size' => 10485760],
            'sort_order' => 2,
            'estimated_minutes' => 120,
        ]);
// ===== TRACK 4: JavaScript Basics (Programming) =====
        $jsBasics = Track::updateOrCreate(
            ['slug' => 'javascript-basics'],
            [
                'section_id' => $programming->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'JavaScript Basics for Web Development',
                'description' => 'Learn JavaScript fundamentals: variables, functions, DOM manipulation, and modern ES6+ features.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 25,
                ],
                'sort_order' => 2,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 1,
                'estimated_hours' => 25,
                'price_minor' => 0,
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 5: TypeScript Fundamentals (Programming) =====
        $tsFundamentals = Track::updateOrCreate(
            ['slug' => 'typescript-fundamentals'],
            [
                'section_id' => $programming->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'TypeScript Fundamentals',
                'description' => 'Add static typing to JavaScript. Learn interfaces, generics, and advanced type patterns.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 120,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 30,
                ],
                'sort_order' => 3,
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now(),
                'difficulty' => 2,
                'estimated_hours' => 30,
                'price_minor' => 299000, // 2990 RUB
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 6: React for Beginners (Programming) =====
        $reactBeginners = Track::updateOrCreate(
            ['slug' => 'react-for-beginners'],
            [
                'section_id' => $programming->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'React for Beginners',
                'description' => 'Build modern web apps with React: components, hooks, state management, and routing.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 150,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 40,
                ],
                'sort_order' => 4,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 2,
                'estimated_hours' => 40,
                'price_minor' => 599000, // 5990 RUB
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 7: Modern Agriculture Technologies (Agriculture) =====
        $modernAgri = Track::updateOrCreate(
            ['slug' => 'modern-agriculture-technologies'],
            [
                'section_id' => $agriculture->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Modern Agriculture Technologies',
                'description' => 'Precision farming, IoT sensors, drones, and data-driven agriculture.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 20,
                ],
                'sort_order' => 1,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 1,
                'estimated_hours' => 20,
                'price_minor' => 0,
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 8: Organic Farming Basics (Agriculture) =====
        $organicFarming = Track::updateOrCreate(
            ['slug' => 'organic-farming-basics'],
            [
                'section_id' => $agriculture->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Organic Farming Basics',
                'description' => 'Sustainable agriculture, soil health, composting, and certification standards.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 15,
                ],
                'sort_order' => 2,
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now(),
                'difficulty' => 1,
                'estimated_hours' => 15,
                'price_minor' => 149000, // 1490 RUB
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 9: Smart Greenhouse Automation (Agriculture) =====
        $smartGreenhouse = Track::updateOrCreate(
            ['slug' => 'smart-greenhouse-automation'],
            [
                'section_id' => $agriculture->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::QUEST,
                'title' => 'Smart Greenhouse Automation',
                'description' => 'Build automated greenhouse systems with Arduino/Raspberry Pi, sensors, and climate control.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'quest',
                    'xp_per_lesson' => 150,
                    'quest_rewards' => [
                        'complete_module_1' => 'sensor_kit_badge',
                        'complete_track' => 'smart_farmer_badge',
                    ],
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 25,
                ],
                'sort_order' => 3,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 3,
                'estimated_hours' => 25,
                'price_minor' => 399000, // 3990 RUB
                'currency' => 'RUB',
            ]
        );

        // ===== TRACK 10: Agricultural Data Science (Agriculture) =====
        $agriDataScience = Track::updateOrCreate(
            ['slug' => 'agricultural-data-science'],
            [
                'section_id' => $agriculture->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Agricultural Data Science',
                'description' => 'Analyze crop yields, weather patterns, and soil data with Python and ML.',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 120,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 30,
                ],
                'sort_order' => 4,
                'is_published' => true,
                'is_featured' => false,
                'published_at' => now(),
                'difficulty' => 2,
                'estimated_hours' => 30,
                'price_minor' => 449000, // 4490 RUB
                'currency' => 'RUB',
            ]
        );

        // ===== MODULES & LESSONS FOR NEW TRACKS =====

        // --- Track 4: JavaScript Basics ---
        $jsModule1 = Module::updateOrCreate(
            ['track_id' => $jsBasics->id, 'title' => 'JavaScript Fundamentals'],
            [
                'track_id' => $jsBasics->id,
                'title' => 'JavaScript Fundamentals',
                'description' => 'Core JS concepts: variables, functions, scope, and data types',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($jsModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Introduction to JavaScript',
            'slug' => 'intro-to-javascript',
            'description' => 'What is JavaScript and how it runs in browsers',
            'content' => ['html' => '<h2>Welcome to JavaScript</h2><p>JS is the language of the web...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($jsModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Variables and Data Types',
            'slug' => 'js-variables-datatypes',
            'description' => 'Learn let, const, var and primitive types',
            'content' => ['language' => 'javascript', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 10, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 25,
        ]);

        $this->createLesson($jsModule1, [
            'type' => LessonType::QUIZ,
            'title' => 'JS Basics Quiz',
            'slug' => 'js-basics-quiz',
            'description' => 'Test your understanding of JavaScript fundamentals',
            'content' => ['passing_score' => 70, 'shuffle_questions' => true],
            'sort_order' => 3,
            'estimated_minutes' => 15,
        ]);

        $jsModule2 = Module::updateOrCreate(
            ['track_id' => $jsBasics->id, 'title' => 'DOM Manipulation & Events'],
            [
                'track_id' => $jsBasics->id,
                'title' => 'DOM Manipulation & Events',
                'description' => 'Interact with HTML elements and handle user events',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $jsModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($jsModule2, [
            'type' => LessonType::VIDEO,
            'title' => 'DOM Basics',
            'slug' => 'dom-basics',
            'description' => 'Selecting and modifying HTML elements',
            'content' => ['video_url' => 'https://www.youtube.com/watch?v=dom1', 'duration' => 600],
            'sort_order' => 1,
            'estimated_minutes' => 15,
        ]);

        $this->createLesson($jsModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Interactive Counter',
            'slug' => 'interactive-counter',
            'description' => 'Build a click counter with buttons',
            'content' => ['language' => 'javascript', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

        // --- Track 5: TypeScript Fundamentals ---
        $tsModule1 = Module::updateOrCreate(
            ['track_id' => $tsFundamentals->id, 'title' => 'TypeScript Basics'],
            [
                'track_id' => $tsFundamentals->id,
                'title' => 'TypeScript Basics',
                'description' => 'Static typing, interfaces, and basic types',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($tsModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Why TypeScript?',
            'slug' => 'why-typescript',
            'description' => 'Benefits of static typing in JavaScript projects',
            'content' => ['html' => '<h2>TypeScript Advantages</h2><p>Catch errors before runtime...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 20,
        ]);

        $this->createLesson($tsModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Basic Types and Interfaces',
            'slug' => 'ts-basic-types',
            'description' => 'Define interfaces and use primitive types',
            'content' => ['language' => 'typescript', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

        $tsModule2 = Module::updateOrCreate(
            ['track_id' => $tsFundamentals->id, 'title' => 'Advanced Types'],
            [
                'track_id' => $tsFundamentals->id,
                'title' => 'Advanced Types',
                'description' => 'Generics, utility types, and conditional types',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $tsModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($tsModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Generic Functions',
            'slug' => 'ts-generics',
            'description' => 'Create reusable generic functions',
            'content' => ['language' => 'typescript', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 20, 'memory_limit' => 64],
            'sort_order' => 1,
            'estimated_minutes' => 35,
        ]);

        // --- Track 6: React for Beginners ---
        $reactModule1 = Module::updateOrCreate(
            ['track_id' => $reactBeginners->id, 'title' => 'React Fundamentals'],
            [
                'track_id' => $reactBeginners->id,
                'title' => 'React Fundamentals',
                'description' => 'Components, props, state, and hooks',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($reactModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Introduction to React',
            'slug' => 'intro-to-react',
            'description' => 'What is React and why use it?',
            'content' => ['html' => '<h2>React Overview</h2><p>Component-based UI library...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 25,
        ]);

        $this->createLesson($reactModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Your First Component',
            'slug' => 'first-react-component',
            'description' => 'Create a functional component with props',
            'content' => ['language' => 'javascript', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($reactModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'State with useState Hook',
            'slug' => 'react-usestate',
            'description' => 'Add interactivity with useState',
            'content' => ['language' => 'javascript', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 20, 'memory_limit' => 64],
            'sort_order' => 3,
            'estimated_minutes' => 35,
        ]);

        $reactModule2 = Module::updateOrCreate(
            ['track_id' => $reactBeginners->id, 'title' => 'React Patterns & Routing'],
            [
                'track_id' => $reactBeginners->id,
                'title' => 'React Patterns & Routing',
                'description' => 'Custom hooks, context, and React Router',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $reactModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($reactModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Custom Hook: useLocalStorage',
            'slug' => 'custom-hook-uselocalstorage',
            'description' => 'Build a reusable hook for localStorage',
            'content' => ['language' => 'javascript', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 20, 'memory_limit' => 64],
            'sort_order' => 1,
            'estimated_minutes' => 40,
        ]);

        $this->createLesson($reactModule2, [
            'type' => LessonType::ASSIGNMENT,
            'title' => 'Final Project: Todo App with Routing',
            'slug' => 'react-todo-app',
            'description' => 'Build a complete todo app with multiple pages',
            'content' => ['prompt' => 'Create a React todo app with: add/remove tasks, mark complete, filter (all/active/completed), and routing for /active and /completed pages.', 'max_file_size' => 10485760],
            'sort_order' => 2,
            'estimated_minutes' => 120,
        ]);

        // --- Track 7: Modern Agriculture Technologies ---
        $agriModule1 = Module::updateOrCreate(
            ['track_id' => $modernAgri->id, 'title' => 'Precision Farming Basics'],
            [
                'track_id' => $modernAgri->id,
                'title' => 'Precision Farming Basics',
                'description' => 'GPS guidance, variable rate technology, and yield mapping',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($agriModule1, [
            'type' => LessonType::THEORY,
            'title' => 'What is Precision Agriculture?',
            'slug' => 'what-is-precision-ag',
            'description' => 'Overview of technology-driven farming',
            'content' => ['html' => '<h2>Precision Agriculture</h2><p>Using data to optimize crop production...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 25,
        ]);

        $this->createLesson($agriModule1, [
            'type' => LessonType::VIDEO,
            'title' => 'GPS Guidance Systems',
            'slug' => 'gps-guidance',
            'description' => 'How RTK GPS enables centimeter-accurate steering',
            'content' => ['video_url' => 'https://www.youtube.com/watch?v=gps1', 'duration' => 900],
            'sort_order' => 2,
            'estimated_minutes' => 20,
        ]);

        $agriModule2 = Module::updateOrCreate(
            ['track_id' => $modernAgri->id, 'title' => 'IoT & Sensors in Agriculture'],
            [
                'track_id' => $modernAgri->id,
                'title' => 'IoT & Sensors in Agriculture',
                'description' => 'Soil moisture, weather stations, and crop monitoring',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $agriModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($agriModule2, [
            'type' => LessonType::THEORY,
            'title' => 'Sensor Types and Applications',
            'slug' => 'sensor-types',
            'description' => 'Moisture, temperature, humidity, and nutrient sensors',
            'content' => ['html' => '<h2>Agricultural Sensors</h2><p>Real-time field data collection...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($agriModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Read Sensor Data with Python',
            'slug' => 'read-sensor-data',
            'description' => 'Parse JSON from IoT sensor API',
            'content' => ['language' => 'python', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 35,
        ]);

        // --- Track 8: Organic Farming Basics ---
        $organicModule1 = Module::updateOrCreate(
            ['track_id' => $organicFarming->id, 'title' => 'Soil Health & Composting'],
            [
                'track_id' => $organicFarming->id,
                'title' => 'Soil Health & Composting',
                'description' => 'Building fertile soil naturally',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($organicModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Soil Food Web',
            'slug' => 'soil-food-web',
            'description' => 'Understanding the living soil ecosystem',
            'content' => ['html' => '<h2>Living Soil</h2><p>Bacteria, fungi, protozoa, and nematodes...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($organicModule1, [
            'type' => LessonType::VIDEO,
            'title' => 'Composting Methods',
            'slug' => 'composting-methods',
            'description' => 'Hot compost, vermicompost, and bokashi',
            'content' => ['video_url' => 'https://www.youtube.com/watch?v=compost1', 'duration' => 1200],
            'sort_order' => 2,
            'estimated_minutes' => 25,
        ]);

        $organicModule2 = Module::updateOrCreate(
            ['track_id' => $organicFarming->id, 'title' => 'Pest Management & Certification'],
            [
                'track_id' => $organicFarming->id,
                'title' => 'Pest Management & Certification',
                'description' => 'Biological controls and organic standards',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $organicModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($organicModule2, [
            'type' => LessonType::THEORY,
            'title' => 'Integrated Pest Management',
            'slug' => 'integrated-pest-management',
            'description' => 'Beneficial insects, crop rotation, and barriers',
            'content' => ['html' => '<h2>Natural Pest Control</h2><p>Work with nature, not against it...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($organicModule2, [
            'type' => LessonType::QUIZ,
            'title' => 'Organic Farming Quiz',
            'slug' => 'organic-farming-quiz',
            'description' => 'Test your knowledge of organic practices',
            'content' => ['passing_score' => 70, 'shuffle_questions' => true],
            'sort_order' => 2,
            'estimated_minutes' => 20,
        ]);

        // --- Track 9: Smart Greenhouse Automation ---
        $greenhouseModule1 = Module::updateOrCreate(
            ['track_id' => $smartGreenhouse->id, 'title' => 'Hardware & Sensors'],
            [
                'track_id' => $smartGreenhouse->id,
                'title' => 'Hardware & Sensors',
                'description' => 'Arduino/Raspberry Pi, relays, and environmental sensors',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($greenhouseModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Greenhouse Climate Control',
            'slug' => 'greenhouse-climate-control',
            'description' => 'Temperature, humidity, CO2, and light management',
            'content' => ['html' => '<h2>Controlled Environment</h2><p>Optimal growing conditions year-round...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($greenhouseModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Read DHT22 Sensor',
            'slug' => 'read-dht22',
            'description' => 'Get temperature and humidity from DHT22',
            'content' => ['language' => 'python', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 15, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 40,
        ]);

        $greenhouseModule2 = Module::updateOrCreate(
            ['track_id' => $smartGreenhouse->id, 'title' => 'Automation & Control'],
            [
                'track_id' => $smartGreenhouse->id,
                'title' => 'Automation & Control',
                'description' => 'Relays, actuators, and PID control loops',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $greenhouseModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($greenhouseModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'PID Temperature Controller',
            'slug' => 'pid-temperature-controller',
            'description' => 'Implement PID control for heater',
            'content' => ['language' => 'python', 'difficulty' => 'advanced'],
            'settings' => ['timeout' => 30, 'memory_limit' => 128],
            'sort_order' => 1,
            'estimated_minutes' => 60,
        ]);

        $this->createLesson($greenhouseModule2, [
            'type' => LessonType::ASSIGNMENT,
            'title' => 'Final Project: Automated Greenhouse',
            'slug' => 'automated-greenhouse-project',
            'description' => 'Build complete climate control system',
            'content' => ['prompt' => 'Create a Python program that reads sensors, controls relays, maintains target temperature/humidity, logs data, and has a web dashboard.', 'max_file_size' => 10485760],
            'sort_order' => 2,
            'estimated_minutes' => 120,
        ]);

        // --- Track 10: Agricultural Data Science ---
        $agriDataModule1 = Module::updateOrCreate(
            ['track_id' => $agriDataScience->id, 'title' => 'Crop Yield Analysis'],
            [
                'track_id' => $agriDataScience->id,
                'title' => 'Crop Yield Analysis',
                'description' => 'Historical yield data, weather correlation, and trends',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($agriDataModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Agricultural Data Sources',
            'slug' => 'agri-data-sources',
            'description' => 'USDA NASS, FAO, satellite imagery, and weather APIs',
            'content' => ['html' => '<h2>Data Sources</h2><p>Public and private agricultural datasets...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($agriDataModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Fetch USDA Crop Data',
            'slug' => 'fetch-usda-data',
            'description' => 'Query USDA Quick Stats API for corn yields',
            'content' => ['language' => 'python', 'difficulty' => 'medium'],
            'settings' => ['timeout' => 20, 'memory_limit' => 128],
            'sort_order' => 2,
            'estimated_minutes' => 40,
        ]);

        $agriDataModule2 = Module::updateOrCreate(
            ['track_id' => $agriDataScience->id, 'title' => 'Predictive Modeling'],
            [
                'track_id' => $agriDataScience->id,
                'title' => 'Predictive Modeling',
                'description' => 'ML models for yield prediction and disease detection',
                'sort_order' => 2,
                'unlock_rule' => ['type' => 'sequential', 'prerequisite_module_id' => $agriDataModule1->id],
                'is_published' => true,
            ]
        );

        $this->createLesson($agriDataModule2, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Yield Prediction with Random Forest',
            'slug' => 'yield-prediction-rf',
            'description' => 'Train ML model on weather and soil data',
            'content' => ['language' => 'python', 'difficulty' => 'advanced'],
            'settings' => ['timeout' => 60, 'memory_limit' => 256],
            'sort_order' => 1,
            'estimated_minutes' => 60,
        ]);

        $this->createLesson($agriDataModule2, [
            'type' => LessonType::ASSIGNMENT,
            'title' => 'Final Project: Crop Health Dashboard',
            'slug' => 'crop-health-dashboard',
            'description' => 'Build ML-powered crop monitoring dashboard',
            'content' => ['prompt' => 'Create a Python/Streamlit dashboard that: loads satellite NDVI data, predicts yield, detects anomalies, and visualizes field health maps.', 'max_file_size' => 10485760],
            'sort_order' => 2,
            'estimated_minutes' => 120,
        ]);

        
        // ===== TAGS =====
        $tags = [
            ['name' => 'Python', 'slug' => 'python', 'color' => '#3776AB', 'icon' => 'bi-filetype-py', 'sort_order' => 1],
            ['name' => 'JavaScript', 'slug' => 'javascript', 'color' => '#F7DF1E', 'icon' => 'bi-filetype-js', 'sort_order' => 2],
            ['name' => 'TypeScript', 'slug' => 'typescript', 'color' => '#3178C6', 'icon' => 'bi-filetype-ts', 'sort_order' => 3],
            ['name' => 'React', 'slug' => 'react', 'color' => '#61DAFB', 'icon' => 'bi-filetype-jsx', 'sort_order' => 4],
            ['name' => 'Unity', 'slug' => 'unity', 'color' => '#000000', 'icon' => 'bi-cpu', 'sort_order' => 5],
            ['name' => 'C#', 'slug' => 'csharp', 'color' => '#239120', 'icon' => 'bi-filetype-cs', 'sort_order' => 6],
            ['name' => 'Web Design', 'slug' => 'web-design', 'color' => '#EC1C24', 'icon' => 'bi-palette2', 'sort_order' => 7],
            ['name' => 'Figma', 'slug' => 'figma', 'color' => '#F24E1E', 'icon' => 'bi-filetype-fig', 'sort_order' => 8],
            ['name' => 'Agriculture', 'slug' => 'agriculture', 'color' => '#22C55E', 'icon' => 'bi-flower1', 'sort_order' => 9],
            ['name' => 'IoT', 'slug' => 'iot', 'color' => '#06B6D4', 'icon' => 'bi-wifi', 'sort_order' => 10],
            ['name' => 'Data Science', 'slug' => 'data-science', 'color' => '#8B5CF6', 'icon' => 'bi-bar-chart', 'sort_order' => 11],
            ['name' => 'Machine Learning', 'slug' => 'machine-learning', 'color' => '#EC4899', 'icon' => 'bi-cpu-fill', 'sort_order' => 12],
            ['name' => 'Automation', 'slug' => 'automation', 'color' => '#F97316', 'icon' => 'bi-gear', 'sort_order' => 13],
            ['name' => 'Sustainability', 'slug' => 'sustainability', 'color' => '#10B981', 'icon' => 'bi-leaf', 'sort_order' => 14],
            ['name' => 'Beginner Friendly', 'slug' => 'beginner-friendly', 'color' => '#6366F1', 'icon' => 'bi-star', 'sort_order' => 15],
            ['name' => 'Project Based', 'slug' => 'project-based', 'color' => '#F59E0B', 'icon' => 'bi-briefcase', 'sort_order' => 16],
        ];

        foreach ($tags as $tag) {
            Tag::updateOrCreate(
                ['slug' => $tag['slug']],
                array_merge($tag, ['is_active' => true])
            );
        }

        // Assign tags to tracks
        $pythonBasics->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['python', 'beginner-friendly', 'project-based'])->pluck('id'));
        $webDesign->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['web-design', 'figma', 'beginner-friendly', 'project-based'])->pluck('id'));
        $smartFarm->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['unity', 'csharp', 'project-based'])->pluck('id'));
        $jsBasics->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['javascript', 'beginner-friendly', 'project-based'])->pluck('id'));
        $tsFundamentals->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['typescript', 'javascript', 'project-based'])->pluck('id'));
        $reactBeginners->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['react', 'javascript', 'project-based'])->pluck('id'));
        $modernAgri->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['agriculture', 'iot', 'data-science', 'automation'])->pluck('id'));
        $organicFarming->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['agriculture', 'sustainability', 'beginner-friendly'])->pluck('id'));
        $smartGreenhouse->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['agriculture', 'iot', 'automation', 'project-based'])->pluck('id'));
        $agriDataScience->tags()->syncWithoutDetaching(Tag::whereIn('slug', ['agriculture', 'data-science', 'machine-learning', 'python'])->pluck('id'));

        // Assign secondary categories
        $webDesign->secondaryCategories()->syncWithoutDetaching([$agriculture->id]); // Web Design + Agriculture // Design + Programming
        $reactBeginners->secondaryCategories()->syncWithoutDetaching([$agriculture->id]); // React + Agriculture // React + Design
        $modernAgri->secondaryCategories()->syncWithoutDetaching([$programming->id]); // Modern Agri + Programming // Agriculture + Programming + Game Dev (IoT)
        $smartGreenhouse->secondaryCategories()->syncWithoutDetaching([$programming->id]); // Smart Greenhouse + Programming // Agriculture + Programming + Game Dev (IoT/Automation)
        $agriDataScience->secondaryCategories()->syncWithoutDetaching([$programming->id]); // Agri Data Science + Programming // Agriculture + Programming


        $this->command->info('Demo tracks, modules, and lessons seeded');
    }

    private function createLesson(Module $module, array $data): Lesson
    {
        $defaults = [
            'module_id' => $module->id,
            'type' => LessonType::THEORY,
            'title' => 'Untitled Lesson',
            'slug' => 'untitled-lesson',
            'description' => '',
            'content' => [],
            'settings' => [],
            'sort_order' => 1,
            'is_published' => true,
            'is_free' => false,
            'estimated_minutes' => 15,
        ];

        $lesson = Lesson::updateOrCreate(
            ['module_id' => $module->id, 'slug' => $data['slug']],
            array_merge($defaults, $data)
        );

        // Add quiz questions for quiz lessons
        if ($data['type'] === LessonType::QUIZ) {
            $this->addQuizQuestions($lesson);
        }

        // Add code task tests for code_task lessons
        if ($data['type'] === LessonType::CODE_TASK) {
            $this->addCodeTaskTests($lesson);
        }

        return $lesson;
    }

    private function addQuizQuestions(Lesson $lesson): void
    {
        $questions = [
            [
                'question' => 'What is the correct way to create a variable in Python?',
                'explanation' => 'Python uses simple assignment: x = 5',
                'type' => 'single_choice',
                'points' => 5,
            ],
            [
                'question' => 'Which of these are valid Python data types? (Select all that apply)',
                'explanation' => 'Python has int, float, str, bool, list, dict, tuple, set',
                'type' => 'multiple_choice',
                'points' => 10,
            ],
        ];

        foreach ($questions as $index => $q) {
            $question = QuizQuestion::updateOrCreate(
                ['lesson_id' => $lesson->id, 'sort_order' => $index + 1],
                array_merge($q, [
                    'lesson_id' => $lesson->id,
                    'sort_order' => $index + 1,
                    'settings' => ['shuffle_options' => true],
                ])
            );

            // Add options
            if ($q['type'] === 'single_choice') {
                $options = [
                    ['text' => 'x = 5', 'is_correct' => true, 'sort_order' => 1],
                    ['text' => 'var x = 5', 'is_correct' => false, 'sort_order' => 2],
                    ['text' => 'int x = 5', 'is_correct' => false, 'sort_order' => 3],
                    ['text' => 'let x = 5', 'is_correct' => false, 'sort_order' => 4],
                ];
            } else {
                $options = [
                    ['text' => 'int', 'is_correct' => true, 'sort_order' => 1],
                    ['text' => 'float', 'is_correct' => true, 'sort_order' => 2],
                    ['text' => 'str', 'is_correct' => true, 'sort_order' => 3],
                    ['text' => 'integer', 'is_correct' => false, 'sort_order' => 4],
                    ['text' => 'string', 'is_correct' => false, 'sort_order' => 5],
                ];
            }

            foreach ($options as $opt) {
                QuizOption::updateOrCreate(
                    ['question_id' => $question->id, 'sort_order' => $opt['sort_order']],
                    array_merge($opt, ['question_id' => $question->id])
                );
            }
        }
    }

    private function addCodeTaskTests(Lesson $lesson): void
    {
        // Find or create code task for this lesson
        $codeTask = CodeTask::firstOrCreate(
            ['lesson_id' => $lesson->id],
            [
                'lesson_id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'starter_code' => 'def solve():
    pass

if __name__ == "__main__":
    solve()',
                'solution_code' => 'def solve():
    print("Hello, World!")

if __name__ == "__main__":
    solve()',
                'time_limit' => 2.0,
                'memory_limit' => 256,
                'difficulty' => 'easy',
                'is_published' => true,
            ]
        );

        // Add test cases
        $tests = [
            [
                'input' => '',
                'expected_output' => 'Hello, World!
',
                'description' => 'Basic output test',
                'is_hidden' => false,
                'sort_order' => 1,
            ],
            [
                'input' => '',
                'expected_output' => 'Hello, World!
',
                'description' => 'Hidden verification test',
                'is_hidden' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($tests as $test) {
            CodeTaskTest::updateOrCreate(
                ['code_task_id' => $codeTask->id, 'sort_order' => $test['sort_order']],
                array_merge($test, ['code_task_id' => $codeTask->id, 'time_limit' => 1.0, 'memory_limit' => 128])
            );
        }
    }
}
