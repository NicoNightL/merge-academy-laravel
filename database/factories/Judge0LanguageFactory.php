<?php

namespace Database\Factories;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\Factory;

class Judge0LanguageFactory extends Factory
{
    protected $model = Judge0Language::class;

    public function definition(): array
    {
        $languages = [
            ['judge0_id' => 71, 'name' => 'Python', 'slug' => 'python', 'version' => '3.10.0', 'file_extension' => 'py'],
            ['judge0_id' => 63, 'name' => 'JavaScript', 'slug' => 'javascript', 'version' => '18.15.0', 'file_extension' => 'js'],
            ['judge0_id' => 62, 'name' => 'Java', 'slug' => 'java', 'version' => '17.0.1', 'file_extension' => 'java'],
            ['judge0_id' => 54, 'name' => 'C++', 'slug' => 'cpp', 'version' => '11.2.0', 'file_extension' => 'cpp'],
            ['judge0_id' => 50, 'name' => 'C', 'slug' => 'c', 'version' => '11.2.0', 'file_extension' => 'c'],
            ['judge0_id' => 60, 'name' => 'Go', 'slug' => 'go', 'version' => '1.19', 'file_extension' => 'go'],
            ['judge0_id' => 72, 'name' => 'Rust', 'slug' => 'rust', 'version' => '1.64.0', 'file_extension' => 'rs'],
        ];
        
        $lang = fake()->randomElement($languages);
        
        return [
            'judge0_id' => $lang['judge0_id'],
            'name' => $lang['name'],
            'slug' => $lang['slug'],
            'version' => $lang['version'],
            'file_extension' => $lang['file_extension'],
            'is_active' => true,
            'compile_options' => [],
            'run_options' => [],
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
