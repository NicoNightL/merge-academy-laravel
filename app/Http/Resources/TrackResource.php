<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TrackResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'section_id' => $this->section_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'short_description' => $this->short_description,
            'kind' => $this->kind,
            'thumbnail' => $this->thumbnail,
            'estimated_hours' => $this->estimated_hours,
            'level' => $this->level,
            'status' => $this->status,
            'is_free' => $this->is_free,
            'price' => $this->price,
            'currency' => $this->currency,
            'instructor_id' => $this->instructor_id,
            'mechanics' => $this->mechanics,
            'settings' => $this->settings,
            'published_at' => $this->published_at?->toISOString(),
            'section' => SectionResource::make($this->whenLoaded('section')),
            'modules' => ModuleResource::collection($this->whenLoaded('modules')),
            'modules_count' => $this->whenLoaded('modules', $this->modules->count()),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
