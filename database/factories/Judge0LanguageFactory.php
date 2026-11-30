<?php

namespace Database\Factories;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\Factory;

class Judge0LanguageFactory extends Factory
{
    protected $model = Judge0Language::class;

    protected $languages = [
        ['judge0_id' => 71, 'name' => 'Python', 'alias' => 'python', 'version' => '3.10.0', 'file_extension' => 'py'],
        ['judge0_id' => 72, 'name' => 'JavaScript', 'alias' => 'javascript', 'version' => '18.15.0', 'file_extension' => 'js'],
        ['judge0_id' => 73, 'name' => 'TypeScript', 'alias' => 'typescript', 'version' => '5.0.3', 'file_extension' => 'ts'],
        ['judge0_id' => 74, 'name' => 'Java', 'alias' => 'java', 'version' => '17.0.1', 'file_extension' => 'java'],
        ['judge0_id' => 75, 'name' => 'C++', 'alias' => 'cpp', 'version' => '11.2.0', 'file_extension' => 'cpp'],
        ['judge0_id' => 76, 'name' => 'C#', 'alias' => 'csharp', 'version' => '6.0.0', 'file_extension' => 'cs'],
        ['judge0_id' => 77, 'name' => 'Go', 'alias' => 'go', 'version' => '1.19', 'file_extension' => 'go'],
        ['judge0_id' => 78, 'name' => 'Rust', 'alias' => 'rust', 'version' => '1.64', 'file_extension' => 'rs'],
    ];

    public function definition(): array
    {
        $lang = fake()->randomElement($this->languages);

        return [
            'judge0_id' => $lang['judge0_id'],
            'name' => $lang['name'],
            'alias' => $lang['alias'],
            'version' => $lang['version'],
            'file_extension' => $lang['file_extension'],
            'is_active' => true,
            'compile_command' => '',
            'run_command' => '',
            'display_order' => fake()->numberBetween(1, 50),
        ];
    }
}
