<?php

namespace App\Services;

use App\Models\Catalog\Judge0Language;
use App\Models\Learning\CodeTask;
use App\Models\Learning\CodeTaskLanguage;
use App\Models\Learning\CodeTaskTest;
use Illuminate\Http\Request;

class CodeTaskService
{
    public function getAll(?Request $request = null)
    {
        $query = CodeTask::query()->with(['lesson', 'languages.judge0Language', 'tests']);

        if ($request && $request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        return $query->get();
    }

    public function getPaginated(?Request $request = null, int $perPage = 15)
    {
        $query = CodeTask::query()->with(['lesson', 'languages.judge0Language', 'tests']);

        if ($request && $request->has('lesson_id')) {
            $query->where('lesson_id', $request->lesson_id);
        }

        if ($request && $request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function create(array $data): CodeTask
    {
        $languages = $data['languages'] ?? [];
        $tests = $data['tests'] ?? [];

        unset($data['languages'], $data['tests']);

        $codeTask = CodeTask::create($data);

        foreach ($languages as $langData) {
            CodeTaskLanguage::create(array_merge($langData, ['code_task_id' => $codeTask->id]));
        }

        foreach ($tests as $index => $testData) {
            CodeTaskTest::create(array_merge($testData, ['code_task_id' => $codeTask->id, 'sort_order' => $index + 1]));
        }

        return $codeTask->load(['languages.judge0Language', 'tests']);
    }

    public function update(CodeTask $codeTask, array $data): CodeTask
    {
        $languages = $data['languages'] ?? [];
        $tests = $data['tests'] ?? [];

        unset($data['languages'], $data['tests']);

        $codeTask->update($data);

        if (! empty($languages)) {
            $codeTask->languages()->delete();
            foreach ($languages as $langData) {
                CodeTaskLanguage::create(array_merge($langData, ['code_task_id' => $codeTask->id]));
            }
        }

        if (! empty($tests)) {
            $codeTask->tests()->delete();
            foreach ($tests as $index => $testData) {
                CodeTaskTest::create(array_merge($testData, ['code_task_id' => $codeTask->id, 'sort_order' => $index + 1]));
            }
        }

        return $codeTask->fresh()->load(['languages.judge0Language', 'tests']);
    }

    public function delete(CodeTask $codeTask): void
    {
        $codeTask->delete();
    }

    public function addLanguage(CodeTask $codeTask, array $data): CodeTaskLanguage
    {
        return CodeTaskLanguage::create(array_merge($data, ['code_task_id' => $codeTask->id]));
    }

    public function updateLanguage(CodeTaskLanguage $language, array $data): CodeTaskLanguage
    {
        $language->update($data);

        return $language->fresh();
    }

    public function deleteLanguage(CodeTaskLanguage $language): void
    {
        $language->delete();
    }

    public function addTest(CodeTask $codeTask, array $data): CodeTaskTest
    {
        $maxOrder = $codeTask->tests()->max('sort_order') ?? 0;

        return CodeTaskTest::create(array_merge($data, ['code_task_id' => $codeTask->id, 'sort_order' => $maxOrder + 1]));
    }

    public function updateTest(CodeTaskTest $test, array $data): CodeTaskTest
    {
        $test->update($data);

        return $test->fresh();
    }

    public function deleteTest(CodeTaskTest $test): void
    {
        $test->delete();
    }

    public function reorderTests(CodeTask $codeTask, array $tests): void
    {
        foreach ($tests as $index => $testData) {
            CodeTaskTest::where('id', $testData['id'])
                ->update(['sort_order' => $index + 1]);
        }
    }

    public function getSupportedLanguages(): array
    {
        return Judge0Language::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'version', 'file_extension'])
            ->toArray();
    }

    public function validateSolution(CodeTask $codeTask, string $code, int $languageId): array
    {
        // This would call Judge0Service to run the code against all tests
        // For now, return a placeholder
        return [
            'status' => 'pending',
            'message' => 'Validation queued',
        ];
    }
}
