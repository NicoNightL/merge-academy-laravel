<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('orders.create');
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.purchasable_type' => 'required|string|in:App\\Models\\Catalog\\Track',
            'items.*.purchasable_id' => 'required|integer|exists:tracks,id',
            'promo_code' => 'nullable|string|max:32|exists:promo_codes,code',
        ];
    }
}
