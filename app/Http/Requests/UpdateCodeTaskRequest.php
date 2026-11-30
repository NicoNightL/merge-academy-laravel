<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCodeTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('code-tasks.edit', $this->route('codeTask'));
    }

    public function rules(): array
    {
        return [
            'description' => 'sometimes|required|string',
            'starter_code' => 'nullable|string',
            'solution_code' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1|max:300',
            'memory_limit' => 'nullable|integer|min:16|max:1024',
            'max_code_length' => 'nullable|integer|min:0',
            'metadata' => 'nullable|array',
            'languages' => 'nullable|array',
            'languages.*.judge0_language_id' => 'required|exists:judge0_languages,id',
            'languages.*.starter_code' => 'nullable|string',
            'languages.*.solution_code' => 'nullable|string',
            'languages.*.is_primary' => 'boolean',
            'tests' => 'nullable|array',
            'tests.*.name' => 'required|string|max:255',
            'tests.*.input' => 'nullable|string',
            'tests.*.expected_output' => 'nullable|string',
            'tests.*.expected_error' => 'nullable|string',
            'tests.*.time_limit' => 'nullable|integer|min:1',
            'tests.*.memory_limit' => 'nullable|integer|min:16',
            'tests.*.score' => 'required|integer|min:0',
            'tests.*.is_hidden' => 'boolean',
            'tests.*.sort_order' => 'integer|min:0',
        ];
    }
}
