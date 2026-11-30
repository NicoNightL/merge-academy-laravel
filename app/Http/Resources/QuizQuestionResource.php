<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizQuestionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'lesson_id' => $this->lesson_id,
            'question' => $this->question,
            'type' => $this->type,
            'explanation' => $this->explanation,
            'sort_order' => $this->sort_order,
            'score' => $this->score,
            'settings' => $this->settings,
            'options' => QuizOptionResource::collection($this->whenLoaded('options')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
