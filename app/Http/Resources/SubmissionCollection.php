<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\ResourceCollection;

class SubmissionCollection extends ResourceCollection
{
    public function toArray($request): array
    {
        return [
            'data' => $this->collection->map(function ($submission) {
                return [
                    'id' => $submission->id,
                    'user_id' => $submission->user_id,
                    'lesson_id' => $submission->lesson_id,
                    'code_task_id' => $submission->code_task_id,
                    'status' => $submission->status,
                    'score' => $submission->score,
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
