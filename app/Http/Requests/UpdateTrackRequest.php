<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('tracks.edit', $this->route('track'));
    }

    public function rules(): array
    {
        $trackId = $this->route('track')->id ?? null;
        
        return [
            'section_id' => 'sometimes|required|exists:sections,id',
            'title' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:100|unique:tracks,slug,' . $trackId . ',id,section_id,' . $this->section_id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'kind' => 'sometimes|required|in:standard,quest,seasonal,marathon,sandbox',
            'thumbnail' => 'nullable|url|max:500',
            'estimated_hours' => 'nullable|integer|min:0',
            'level' => 'sometimes|required|in:beginner,intermediate,advanced',
            'status' => 'sometimes|required|in:draft,published,archived',
            'is_free' => 'boolean',
            'price' => 'nullable|integer|min:0',
            'currency' => 'nullable|string|size:3',
            'instructor_id' => 'nullable|exists:users,id',
            'mechanics' => 'nullable|array',
            'settings' => 'nullable|array',
            'published_at' => 'nullable|date',
        ];
    }
}
