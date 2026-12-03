<?php

namespace App\Orchid\Screens;

use App\Models\Commerce\PromoCode;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Number;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\Switcher;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Screen;

class PromoCodeEditScreen extends Screen
{
    public $promoCode;

    public function name(): ?string
    {
        return 'Edit Promo Code: '.($this->promoCode->code ?? '');
    }

    public function description(): ?string
    {
        return 'Update promo code details';
    }

    public function query(PromoCode $promoCode): iterable
    {
        $this->promoCode = $promoCode;

        return [
            'promo_code' => $promoCode,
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
            new class extends Rows
            {
                public function fields(): iterable
                {
                    return [
                        Input::make('promo_code.code')
                            ->title('Code')
                            ->placeholder('Enter promo code (e.g., SAVE20)')
                            ->required()
                            ->maxlength(32)
                            ->value($this->promoCode->code),

                        Select::make('promo_code.type')
                            ->title('Discount Type')
                            ->options([
                                'percentage' => 'Percentage',
                                'fixed_amount' => 'Fixed Amount',
                            ])
                            ->required()
                            ->value($this->promoCode->type),

                        Number::make('promo_code.value')
                            ->title('Value')
                            ->min(0)
                            ->value($this->promoCode->value ?? 0)
                            ->help('Percentage (0-100) or amount in minor units'),

                        Number::make('promo_code.usage_limit')
                            ->title('Usage Limit')
                            ->min(0)
                            ->value($this->promoCode->usage_limit ?? 0)
                            ->help('Total uses (0 = unlimited)'),

                        Number::make('promo_code.usage_limit_per_user')
                            ->title('Usage Limit Per User')
                            ->min(0)
                            ->value($this->promoCode->usage_limit_per_user ?? 1)
                            ->help('Max uses per user (0 = unlimited)'),

                        Number::make('promo_code.min_order_amount')
                            ->title('Min Order Amount (minor units)')
                            ->min(0)
                            ->value($this->promoCode->min_order_amount ?? 0),

                        Number::make('promo_code.max_discount_amount')
                            ->title('Max Discount (minor units)')
                            ->min(0)
                            ->value($this->promoCode->max_discount_amount ?? 0),

                        DateTimer::make('promo_code.starts_at')
                            ->title('Starts At')
                            ->enableTime()
                            ->allowEmpty()
                            ->value($this->promoCode->starts_at),

                        DateTimer::make('promo_code.expires_at')
                            ->title('Expires At')
                            ->enableTime()
                            ->allowEmpty()
                            ->value($this->promoCode->expires_at),

                        Switcher::make('promo_code.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value($this->promoCode->is_active),
                    ];
                }
            },
        ];
    }

    public function asyncEdit(Request $request)
    {
        $validated = $request->validate([
            'promo_code.code' => 'required|string|max:32|unique:promo_codes,code,'.$this->promoCode->id,
            'promo_code.type' => 'required|in:percentage,fixed_amount',
            'promo_code.value' => 'required|integer|min:0',
            'promo_code.usage_limit' => 'nullable|integer|min:0',
            'promo_code.usage_limit_per_user' => 'nullable|integer|min:0',
            'promo_code.min_order_amount' => 'nullable|integer|min:0',
            'promo_code.max_discount_amount' => 'nullable|integer|min:0',
            'promo_code.starts_at' => 'nullable|date',
            'promo_code.expires_at' => 'nullable|date',
            'promo_code.is_active' => 'nullable|boolean',
        ]);

        $this->promoCode->update($validated['promo_code']);

        return redirect()->route('platform.promo-codes')->with('success', 'Promo code updated successfully');
    }
}
