<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class EnrollmentCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($enrollment) {
                return [
                    'id' => $enrollment->id,
                    'user_id' => $enrollment->user_id,
                    'track_id' => $enrollment->track_id,
                    'status' => $enrollment->status,
                    'progress' => $enrollment->progress,
                    'completed_lessons' => $enrollment->completed_lessons,
                    'total_lessons' => $enrollment->total_lessons,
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
