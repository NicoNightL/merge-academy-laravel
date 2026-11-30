<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'module_id' => $this->module_id,
            'title' => $this->title,
            'slug' => $this->slug,
            'type' => $this->type,
            'content' => $this->content,
            'video_url' => $this->video_url,
            'video_duration' => $this->video_duration,
            'sort_order' => $this->sort_order,
            'status' => $this->status,
            'is_free_preview' => $this->is_free_preview,
            'settings' => $this->settings,
            'quiz_questions' => QuizQuestionResource::collection($this->whenLoaded('quizQuestions')),
            'code_task' => CodeTaskResource::make($this->whenLoaded('codeTask')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
