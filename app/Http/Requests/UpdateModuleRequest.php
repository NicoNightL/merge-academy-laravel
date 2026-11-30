<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateModuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('modules.edit', $this->route('module'));
    }

    public function rules(): array
    {
        $moduleId = $this->route('module')->id ?? null;
        
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'sometimes|required|in:draft,published,archived',
            'unlock_rule' => 'nullable|array',
            'available_at' => 'nullable|date',
        ];
    }
}
