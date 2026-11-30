<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class TrackCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($track) {
                return [
                    'id' => $track->id,
                    'section_id' => $track->section_id,
                    'title' => $track->title,
                    'slug' => $track->slug,
                    'short_description' => $track->short_description,
                    'kind' => $track->kind,
                    'thumbnail' => $track->thumbnail,
                    'estimated_hours' => $track->estimated_hours,
                    'level' => $track->level,
                    'status' => $track->status,
                    'is_free' => $track->is_free,
                    'price' => $track->price,
                    'currency' => $track->currency,
                    'published_at' => $track->published_at?->toISOString(),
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
