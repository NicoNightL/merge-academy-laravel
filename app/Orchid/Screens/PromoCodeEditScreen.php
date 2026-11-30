<?php

namespace App\Orchid\Screens;

use App\Models\Commerce\PromoCode;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;
use Illuminate\Http\Request;

class PromoCodeEditScreen extends Screen
{
    public $promoCode;

    public function name(): ?string
    {
        return 'Edit Promo Code: ' . ($this->promoCode->code ?? '');
    }

    public function description(): ?string
    {
        return 'Update promotional code';
    }

    public function query(PromoCode $promoCode): iterable
    {
        $this->promoCode = $promoCode;
        return [
            'promoCode' => $promoCode,
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Back to Promo Codes')
                ->icon('arrow-left')
                ->route('platform.promo-codes')
                ->method('redirect'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Rows::make([
                Input::make('promo_code.code')
                    ->title('Code')
                    ->placeholder('Enter promo code')
                    ->required()
                    ->maxlength(32)
                    ->value($this->promoCode->code),

                Input::make('promo_code.name')
                    ->title('Name')
                    ->placeholder('Promo code name')
                    ->required()
                    ->value($this->promoCode->name),

                TextArea::make('promo_code.description')
                    ->title('Description')
                    ->placeholder('Internal description')
                    ->rows(2)
                    ->value($this->promoCode->description),

                Select::make('promo_code.type')
                    ->title('Type')
                    ->options([
                        'percentage' => 'Percentage Discount',
                        'fixed_amount' => 'Fixed Amount Discount',
                    ])
                    ->required()
                    ->value($this->promoCode->type),

                Number::make('promo_code.value')
                    ->title('Value')
                    ->min(0)
                    ->required()
                    ->value($this->promoCode->value),

                Input::make('promo_code.currency')
                    ->title('Currency')
                    ->value($this->promoCode->currency)
                    ->maxlength(3),

                Number::make('promo_code.usage_limit')
                    ->title('Usage Limit')
                    ->min(1)
                    ->value($this->promoCode->usage_limit),

                Number::make('promo_code.usage_limit_per_user')
                    ->title('Usage Limit Per User')
                    ->min(1)
                    ->value($this->promoCode->usage_limit_per_user),

                Number::make('promo_code.min_order_amount')
                    ->title('Minimum Order Amount')
                    ->min(0)
                    ->value($this->promoCode->min_order_amount),

                Number::make('promo_code.max_discount_amount')
                    ->title('Max Discount Amount')
                    ->min(0)
                    ->value($this->promoCode->max_discount_amount),

                TextArea::make('promo_code.applicable_types')
                    ->title('Applicable Types (JSON)')
                    ->placeholder('["App\\Models\\Catalog\\Track"]')
                    ->rows(2)
                    ->value(is_array($this->promoCode->applicable_types) ? json_encode($this->promoCode->applicable_types) : ($this->promoCode->applicable_types ?? '')),

                TextArea::make('promo_code.excluded_ids')
                    ->title('Excluded IDs (JSON)')
                    ->placeholder('[1, 2, 3]')
                    ->rows(2)
                    ->value(is_array($this->promoCode->excluded_ids) ? json_encode($this->promoCode->excluded_ids) : ($this->promoCode->excluded_ids ?? '')),

                DateTimer::make('promo_code.starts_at')
                    ->title('Starts At')
                    ->format('YYYY-MM-DD HH:mm')
                    ->allowEmpty()
                    ->value($this->promoCode->starts_at?->format('Y-m-d H:i')),

                DateTimer::make('promo_code.ends_at')
                    ->title('Ends At')
                    ->format('YYYY-MM-DD HH:mm')
                    ->allowEmpty()
                    ->value($this->promoCode->ends_at?->format('Y-m-d H:i')),

                Switcher::make('promo_code.is_active')
                    ->title('Active')
                    ->sendTrueOrFalse()
                    ->value($this->promoCode->is_active),
            ]),
        ];
    }

    public function asyncUpdate(Request $request, PromoCode $promoCode)
    {
        $validated = $request->validate([
            'promo_code.code' => 'required|string|max:32|unique:promo_codes,code,' . $promoCode->id,
            'promo_code.name' => 'required|string|max:255',
            'promo_code.description' => 'nullable|string',
            'promo_code.type' => 'required|in:percentage,fixed_amount',
            'promo_code.value' => 'required|numeric|min:0',
            'promo_code.currency' => 'nullable|string|size:3',
            'promo_code.usage_limit' => 'nullable|integer|min:1',
            'promo_code.usage_limit_per_user' => 'nullable|integer|min:1',
            'promo_code.min_order_amount' => 'nullable|integer|min:0',
            'promo_code.max_discount_amount' => 'nullable|integer|min:0',
            'promo_code.applicable_types' => 'nullable|string',
            'promo_code.excluded_ids' => 'nullable|string',
            'promo_code.starts_at' => 'nullable|date',
            'promo_code.ends_at' => 'nullable|date|after_or_equal:promo_code.starts_at',
            'promo_code.is_active' => 'boolean',
        ]);

        $data = $validated['promo_code'];
        foreach (['applicable_types', 'excluded_ids'] as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = json_decode($data[$field], true) ?? [];
            }
        }

        $promoCode->update($data);

        return redirect()->route('platform.promo-codes')->with('success', 'Promo code updated successfully');
    }
}
