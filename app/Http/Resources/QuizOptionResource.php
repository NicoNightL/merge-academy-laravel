<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizOptionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'question_id' => $this->question_id,
            'text' => $this->text,
            'is_correct' => $this->is_correct,
            'sort_order' => $this->sort_order,
            'feedback' => $this->feedback,
        ];
    }
}
