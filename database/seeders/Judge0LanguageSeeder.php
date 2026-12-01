<?php

namespace Database\Seeders;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Seeder;

class Judge0LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['judge0_id' => 71, 'name' => 'Python', 'slug' => 'python', 'version' => '3.10.0', 'file_extension' => 'py', 'sort_order' => 1],
            ['judge0_id' => 63, 'name' => 'JavaScript (Node.js)', 'slug' => 'javascript', 'version' => '18.15.0', 'file_extension' => 'js', 'sort_order' => 2],
            ['judge0_id' => 62, 'name' => 'Java', 'slug' => 'java', 'version' => '17.0.1', 'file_extension' => 'java', 'sort_order' => 3],
            ['judge0_id' => 54, 'name' => 'C++ (GCC)', 'slug' => 'cpp', 'version' => '11.2.0', 'file_extension' => 'cpp', 'sort_order' => 4],
            ['judge0_id' => 50, 'name' => 'C (GCC)', 'slug' => 'c', 'version' => '11.2.0', 'file_extension' => 'c', 'sort_order' => 5],
            ['judge0_id' => 60, 'name' => 'Go', 'slug' => 'go', 'version' => '1.19', 'file_extension' => 'go', 'sort_order' => 6],
            ['judge0_id' => 72, 'name' => 'Rust', 'slug' => 'rust', 'version' => '1.64.0', 'file_extension' => 'rs', 'sort_order' => 7],
            ['judge0_id' => 48, 'name' => 'C#', 'slug' => 'csharp', 'version' => '6.0', 'file_extension' => 'cs', 'sort_order' => 8],
            ['judge0_id' => 70, 'name' => 'TypeScript', 'slug' => 'typescript', 'version' => '4.9.5', 'file_extension' => 'ts', 'sort_order' => 9],
            ['judge0_id' => 85, 'name' => 'Kotlin', 'slug' => 'kotlin', 'version' => '1.8.0', 'file_extension' => 'kt', 'sort_order' => 10],
        ];

        foreach ($languages as $lang) {
            Judge0Language::updateOrCreate(
                ['judge0_id' => $lang['judge0_id']],
                array_merge($lang, [
                    'is_active' => true,
                    'compile_options' => [],
                    'run_options' => [],
                ])
            );
        }

        $this->command->info('Judge0 languages seeded: ' . count($languages));
    }
}
