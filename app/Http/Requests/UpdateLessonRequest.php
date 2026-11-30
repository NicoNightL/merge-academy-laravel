<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('lessons.edit', $this->route('lesson'));
    }

    public function rules(): array
    {
        $lessonId = $this->route('lesson')->id ?? null;
        
        return [
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:100|unique:lessons,slug,' . $lessonId . ',id,module_id,' . $this->module_id,
            'type' => 'sometimes|required|in:theory,video,quiz,code_task,field_task,assignment',
            'content' => 'nullable|array',
            'video_url' => 'nullable|url|max:500',
            'video_duration' => 'nullable|integer|min:0',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'sometimes|required|in:draft,published,archived',
            'is_free_preview' => 'boolean',
            'settings' => 'nullable|array',
        ];
    }
}
