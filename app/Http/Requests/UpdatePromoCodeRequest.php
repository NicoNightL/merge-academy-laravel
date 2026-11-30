<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePromoCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('promo-codes.edit', $this->route('promoCode'));
    }

    public function rules(): array
    {
        $promoCodeId = $this->route('promoCode')->id ?? null;
        
        return [
            'code' => 'sometimes|required|string|max:32|unique:promo_codes,code,' . $promoCodeId,
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'sometimes|required|in:percentage,fixed_amount',
            'value' => 'sometimes|required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'usage_limit' => 'nullable|integer|min:1',
            'usage_limit_per_user' => 'nullable|integer|min:1',
            'min_order_amount' => 'nullable|integer|min:0',
            'max_discount_amount' => 'nullable|integer|min:0',
            'applicable_types' => 'nullable|array',
            'applicable_types.*' => 'string',
            'excluded_ids' => 'nullable|array',
            'excluded_ids.*' => 'integer',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'is_active' => 'boolean',
        ];
    }
}
