<?php

namespace Database\Seeders;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Seeder;

class Judge0LanguageSeeder extends Seeder
{
    public function run(): void
    {
        $languages = [
            ['judge0_id' => 71, 'name' => 'Python', 'slug' => 'python', 'version' => '3.10.0', 'file_extension' => 'py', 'compile_options' => null, 'run_options' => 'python3 {file}', 'sort_order' => 1],
            ['judge0_id' => 72, 'name' => 'JavaScript', 'slug' => 'javascript', 'version' => '18.15.0', 'file_extension' => 'js', 'compile_options' => null, 'run_options' => 'node {file}', 'sort_order' => 2],
            ['judge0_id' => 73, 'name' => 'TypeScript', 'slug' => 'typescript', 'version' => '5.0.3', 'file_extension' => 'ts', 'compile_options' => 'tsc {file}', 'run_options' => 'node {file}.js', 'sort_order' => 3],
            ['judge0_id' => 74, 'name' => 'Java', 'slug' => 'java', 'version' => '17.0.1', 'file_extension' => 'java', 'compile_options' => 'javac {file}', 'run_options' => 'java {file}', 'sort_order' => 4],
            ['judge0_id' => 75, 'name' => 'C++', 'slug' => 'cpp', 'version' => '11.2.0', 'file_extension' => 'cpp', 'compile_options' => 'g++ -std=c++17 -O2 -pipe -static -s {file} -o {file}.out', 'run_options' => '{file}.out', 'sort_order' => 5],
            ['judge0_id' => 76, 'name' => 'C#', 'slug' => 'csharp', 'version' => '6.0.0', 'file_extension' => 'cs', 'compile_options' => 'dotnet build {file}', 'run_options' => 'dotnet run --project {file}', 'sort_order' => 6],
            ['judge0_id' => 77, 'name' => 'Go', 'slug' => 'go', 'version' => '1.19', 'file_extension' => 'go', 'compile_options' => 'go build {file}', 'run_options' => '{file}', 'sort_order' => 7],
            ['judge0_id' => 78, 'name' => 'Rust', 'slug' => 'rust', 'version' => '1.64', 'file_extension' => 'rs', 'compile_options' => 'rustc {file}', 'run_options' => '{file}', 'sort_order' => 8],
            ['judge0_id' => 79, 'name' => 'PHP', 'slug' => 'php', 'version' => '8.2.0', 'file_extension' => 'php', 'compile_options' => null, 'run_options' => 'php {file}', 'sort_order' => 9],
            ['judge0_id' => 80, 'name' => 'Ruby', 'slug' => 'ruby', 'version' => '3.1.0', 'file_extension' => 'rb', 'compile_options' => null, 'run_options' => 'ruby {file}', 'sort_order' => 10],
            ['judge0_id' => 81, 'name' => 'Swift', 'slug' => 'swift', 'version' => '5.7', 'file_extension' => 'swift', 'compile_options' => 'swiftc {file}', 'run_options' => '{file}', 'sort_order' => 11],
            ['judge0_id' => 82, 'name' => 'Kotlin', 'slug' => 'kotlin', 'version' => '1.8.0', 'file_extension' => 'kt', 'compile_options' => 'kotlinc {file} -include-runtime -d {file}.jar', 'run_options' => 'java -jar {file}.jar', 'sort_order' => 12],
        ];

        foreach ($languages as $lang) {
            Judge0Language::updateOrCreate(
                ['judge0_id' => $lang['judge0_id']],
                array_merge($lang, ['is_active' => true])
            );
        }

        $this->command->info('Judge0 languages seeded successfully.');
    }
}
