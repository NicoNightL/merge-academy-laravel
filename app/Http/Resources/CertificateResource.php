<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CertificateResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'track_id' => $this->track_id,
            'number' => $this->number,
            'status' => $this->status,
            'issued_at' => $this->issued_at?->toISOString(),
            'revoked_at' => $this->revoked_at?->toISOString(),
            'verification_code' => $this->verification_code,
            'snapshot' => $this->snapshot,
            'pdf_path' => $this->pdf_path,
            'track' => TrackResource::make($this->whenLoaded('track')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
