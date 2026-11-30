<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'number' => $this->number,
            'user_id' => $this->user_id,
            'status' => $this->status,
            'type' => $this->type,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'tax' => $this->tax,
            'total' => $this->total,
            'currency' => $this->currency,
            'promo_code_id' => $this->promo_code_id,
            'items' => $this->whenLoaded('items', function () {
                return $this->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'purchasable_type' => $item->purchasable_type,
                        'purchasable_id' => $item->purchasable_id,
                        'quantity' => $item->quantity,
                        'unit_price' => $item->unit_price,
                        'total_price' => $item->total_price,
                        'purchasable' => $item->whenLoaded('purchasable', function () {
                            return [
                                'id' => $item->purchasable->id,
                                'title' => $item->purchasable->title,
                                'slug' => $item->purchasable->slug,
                            ];
                        }),
                    ];
                });
            }),
            'payments' => PaymentResource::collection($this->whenLoaded('payments')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
