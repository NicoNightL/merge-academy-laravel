<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTrackRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('tracks.create');
    }

    public function rules(): array
    {
        return [
            'section_id' => 'required|exists:sections,id',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:100|unique:tracks,slug,NULL,id,section_id,'.$this->section_id,
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'kind' => 'required|in:standard,quest,seasonal,marathon,sandbox',
            'thumbnail' => 'nullable|url|max:500',
            'estimated_hours' => 'nullable|integer|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'status' => 'required|in:draft,published,archived',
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
