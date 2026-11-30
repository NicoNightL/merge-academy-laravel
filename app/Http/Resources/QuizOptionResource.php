<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class QuizOptionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'quiz_question_id' => $this->quiz_question_id,
            'option_text' => $this->option_text,
            'is_correct' => $this->is_correct,
            'sort_order' => $this->sort_order,
            'feedback' => $this->feedback,
        ];
    }
}
