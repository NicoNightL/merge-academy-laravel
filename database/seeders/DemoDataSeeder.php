<?php

namespace Database\Seeders;

use App\Enums\LessonType;
use App\Enums\TrackKind;
use App\Models\Catalog\Judge0Language;
use App\Models\Catalog\Lesson;
use App\Models\Catalog\Module;
use App\Models\Catalog\Section;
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
        $design = Section::where('code', 'design')->first();
        $gamedev = Section::where('code', 'gamedev')->first();

        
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


        if (! $programming || ! $design || ! $gamedev) {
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

        // ===== TRACK 2: Web Design Fundamentals =====
        $webDesign = Track::updateOrCreate(
            ['slug' => 'web-design-fundamentals'],
            [
                'section_id' => $design->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::STANDARD,
                'title' => 'Web Design Fundamentals',
                'description' => 'Learn HTML, CSS, and design principles to create beautiful websites',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'linear',
                    'xp_per_lesson' => 100,
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 25,
                ],
                'sort_order' => 1,
                'is_published' => true,
                'is_featured' => true,
                'difficulty' => 1,
                'estimated_hours' => 25,
                'price_minor' => 0,
                'currency' => 'RUB',
            ]
        );

        $wdModule1 = Module::updateOrCreate(
            ['track_id' => $webDesign->id, 'title' => 'HTML & CSS Basics'],
            [
                'track_id' => $webDesign->id,
                'title' => 'HTML & CSS Basics',
                'description' => 'Structure and style web pages',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($wdModule1, [
            'type' => LessonType::THEORY,
            'title' => 'Introduction to HTML',
            'slug' => 'intro-html',
            'description' => 'Learn HTML structure and semantic elements',
            'content' => ['html' => '<h2>HTML Basics</h2><p>HTML provides the structure...</p>'],
            'sort_order' => 1,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($wdModule1, [
            'type' => LessonType::CODE_TASK,
            'title' => 'Build Your First Webpage',
            'slug' => 'first-webpage',
            'description' => 'Create a simple HTML page with headings, paragraphs, and images',
            'content' => ['language' => 'html', 'difficulty' => 'easy'],
            'settings' => ['timeout' => 10, 'memory_limit' => 64],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

        $this->createLesson($wdModule1, [
            'type' => LessonType::THEORY,
            'title' => 'CSS Fundamentals',
            'slug' => 'css-fundamentals',
            'description' => 'Styling with CSS: selectors, properties, and the box model',
            'content' => ['html' => '<h2>CSS Basics</h2><p>CSS styles your HTML...</p>'],
            'sort_order' => 3,
            'estimated_minutes' => 30,
        ]);

        // ===== TRACK 3: Unity Game Dev Intro =====
        $unityIntro = Track::updateOrCreate(
            ['slug' => 'unity-game-dev-intro'],
            [
                'section_id' => $gamedev->id,
                'creator_id' => $creator->id,
                'kind' => TrackKind::QUEST,
                'title' => 'Unity Game Development: Beginner Quest',
                'description' => 'Build your first 2D game in Unity through guided quests',
                'mechanics' => [
                    'version' => 1,
                    'type' => 'quest',
                    'xp_per_lesson' => 150,
                    'quest_rewards' => [
                        'complete_module_1' => 'sprite_pack_1',
                        'complete_track' => 'unity_beginner_badge',
                    ],
                ],
                'settings' => [
                    'certificate_enabled' => true,
                    'estimated_hours' => 30,
                ],
                'sort_order' => 1,
                'is_published' => true,
                'is_featured' => true,
                'published_at' => now(),
                'difficulty' => 2,
                'estimated_hours' => 30,
                'price_minor' => 499000, // 4990 RUB
                'currency' => 'RUB',
            ]
        );

        $unityModule1 = Module::updateOrCreate(
            ['track_id' => $unityIntro->id, 'title' => 'Unity Interface & First Scene'],
            [
                'track_id' => $unityIntro->id,
                'title' => 'Unity Interface & First Scene',
                'description' => 'Navigate Unity and create your first scene',
                'sort_order' => 1,
                'unlock_rule' => ['type' => 'sequential'],
                'is_published' => true,
            ]
        );

        $this->createLesson($unityModule1, [
            'type' => LessonType::VIDEO,
            'title' => 'Unity Editor Tour',
            'slug' => 'unity-editor-tour',
            'description' => 'Explore the Unity interface',
            'content' => ['video_url' => 'https://www.youtube.com/watch?v=unity1', 'duration' => 900],
            'sort_order' => 1,
            'estimated_minutes' => 15,
        ]);

        $this->createLesson($unityModule1, [
            'type' => LessonType::FIELD_TASK,
            'title' => 'Create Your First Scene',
            'slug' => 'create-first-scene',
            'description' => 'Set up a 2D scene with a player sprite',
            'content' => ['instructions' => 'Create a new 2D scene in Unity. Add a ground, a player sprite, and a camera. Take a screenshot.', 'file_types' => ['png', 'jpg']],
            'sort_order' => 2,
            'estimated_minutes' => 30,
        ]);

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
