<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class SubmissionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'lesson_id' => $this->lesson_id,
            'code_task_id' => $this->code_task_id,
            'code' => $this->code,
            'language_id' => $this->language_id,
            'status' => $this->status,
            'score' => $this->score,
            'execution_time' => $this->execution_time,
            'memory_used' => $this->memory_used,
            'error_message' => $this->error_message,
            'stdout' => $this->stdout,
            'stderr' => $this->stderr,
            'test_results' => $this->whenLoaded('testResults', function () {
                return $this->testResults->map(function ($result) {
                    return [
                        'id' => $result->id,
                        'test_case_id' => $result->test_case_id,
                        'status' => $result->status,
                        'score' => $result->score,
                        'execution_time' => $result->execution_time,
                        'memory_used' => $result->memory_used,
                        'stdout' => $result->stdout,
                        'stderr' => $result->stderr,
                    ];
                });
            }),
            'reviews' => $this->whenLoaded('reviews', function () {
                return $this->reviews->map(function ($review) {
                    return [
                        'id' => $review->id,
                        'reviewer_id' => $review->reviewer_id,
                        'status' => $review->status,
                        'score' => $review->score,
                        'comment' => $review->comment,
                        'reviewed_at' => $review->reviewed_at?->toISOString(),
                    ];
                });
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
