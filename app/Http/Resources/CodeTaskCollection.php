<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class CodeTaskCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($codeTask) {
                return [
                    'id' => $codeTask->id,
                    'lesson_id' => $codeTask->lesson_id,
                    'description' => $codeTask->description,
                    'time_limit' => $codeTask->time_limit,
                    'memory_limit' => $codeTask->memory_limit,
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
