<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('sections.create');
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:64|unique:sections,slug',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:64',
            'color' => 'nullable|string|max:7|regex:/^#[0-9a-fA-F]{6}$/',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'settings' => 'nullable|array',
        ];
    }
}
