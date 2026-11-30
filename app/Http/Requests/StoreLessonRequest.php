<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('lessons.create');
    }

    public function rules(): array
    {
        return [
            'module_id' => 'required|exists:modules,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:100|unique:lessons,slug,NULL,id,module_id,'.$this->module_id,
            'type' => 'required|in:theory,video,quiz,code_task,field_task,assignment',
            'content' => 'nullable|array',
            'video_url' => 'nullable|url|max:500',
            'video_duration' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:draft,published,archived',
            'is_free_preview' => 'boolean',
            'settings' => 'nullable|array',
        ];
    }
}
