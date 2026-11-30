<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class AchievementResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'description' => $this->description,
            'icon' => $this->icon,
            'rarity' => $this->rarity,
            'section_id' => $this->section_id,
            'criteria' => $this->criteria,
            'xp_reward' => $this->xp_reward,
            'is_active' => $this->is_active,
            'section' => SectionResource::make($this->whenLoaded('section')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
