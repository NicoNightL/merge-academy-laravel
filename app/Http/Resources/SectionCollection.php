<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SectionCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($section) {
                return [
                    'id' => $section->id,
                    'title' => $section->title,
                    'slug' => $section->slug,
                    'description' => $section->description,
                    'icon' => $section->icon,
                    'color' => $section->color,
                    'sort_order' => $section->sort_order,
                    'is_active' => $section->is_active,
                    'tracks_count' => $section->whenLoaded('tracks', $section->tracks->count()),
                ];
            }),
            'meta' => [
                'total' => $this->total(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
            ],
        ];
    }
}
