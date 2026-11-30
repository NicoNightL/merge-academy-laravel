<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CodeTaskResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'lesson_id' => $this->lesson_id,
            'description' => $this->description,
            'starter_code' => $this->starter_code,
            'time_limit' => $this->time_limit,
            'memory_limit' => $this->memory_limit,
            'max_code_length' => $this->max_code_length,
            'metadata' => $this->metadata,
            'languages' => $this->whenLoaded('languages', function () {
                return $this->languages->map(function ($lang) {
                    return [
                        'id' => $lang->id,
                        'judge0_language_id' => $lang->judge0_language_id,
                        'starter_code' => $lang->starter_code,
                        'solution_code' => $lang->solution_code,
                        'is_primary' => $lang->is_primary,
                        'language' => $lang->whenLoaded('judge0Language', function () {
                            return [
                                'id' => $lang->judge0Language->id,
                                'name' => $lang->judge0Language->name,
                                'slug' => $lang->judge0Language->slug,
                                'version' => $lang->judge0Language->version,
                            ];
                        }),
                    ];
                });
            }),
            'tests' => $this->whenLoaded('tests', function () {
                return $this->tests->map(function ($test) {
                    return [
                        'id' => $test->id,
                        'name' => $test->name,
                        'input' => $test->input,
                        'expected_output' => $test->expected_output,
                        'expected_error' => $test->expected_error,
                        'time_limit' => $test->time_limit,
                        'memory_limit' => $test->memory_limit,
                        'score' => $test->score,
                        'is_hidden' => $test->is_hidden,
                        'sort_order' => $test->sort_order,
                    ];
                });
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
