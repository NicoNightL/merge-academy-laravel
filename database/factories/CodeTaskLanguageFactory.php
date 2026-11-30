<?php

namespace Database\Factories;

use App\Models\Catalog\Judge0Language;
use App\Models\Learning\CodeTask;
use App\Models\Learning\CodeTaskLanguage;
use Illuminate\Database\Eloquent\Factories\Factory;

class CodeTaskLanguageFactory extends Factory
{
    protected $model = CodeTaskLanguage::class;

    public function definition(): array
    {
        return [
            'code_task_id' => CodeTask::factory(),
            'language_id' => Judge0Language::factory(),
            'starter_code' => 'def solve():\n    pass',
            'solution_code' => 'def solve():\n    print("Hello World")',
        ];
    }
}
