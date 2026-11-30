<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateQuizQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('quiz-questions.edit', $this->route('question'));
    }

    public function rules(): array
    {
        return [
            'question' => 'sometimes|required|string',
            'type' => 'sometimes|required|in:single,multiple,true_false',
            'explanation' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'score' => 'nullable|integer|min:0',
            'settings' => 'nullable|array',
            'options' => 'nullable|array',
            'options.*.option_text' => 'required|string|max:500',
            'options.*.is_correct' => 'boolean',
            'options.*.sort_order' => 'integer|min:0',
            'options.*.feedback' => 'nullable|string',
        ];
    }
}
