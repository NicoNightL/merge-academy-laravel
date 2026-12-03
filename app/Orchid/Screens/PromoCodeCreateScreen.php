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

class PromoCodeCreateScreen extends Screen
{
    public function name(): ?string
    {
        return 'Create Promo Code';
    }

    public function description(): ?string
    {
        return 'Create a new promotional code';
    }

    public function query(): iterable
    {
        return [];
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
                            ->maxlength(32),

                        Select::make('promo_code.type')
                            ->title('Discount Type')
                            ->options([
                                'percentage' => 'Percentage',
                                'fixed_amount' => 'Fixed Amount',
                            ])
                            ->required()
                            ->value('percentage'),

                        Number::make('promo_code.value')
                            ->title('Value')
                            ->min(0)
                            ->value(0)
                            ->help('Percentage (0-100) or amount in minor units'),

                        Number::make('promo_code.usage_limit')
                            ->title('Usage Limit')
                            ->min(0)
                            ->value(0)
                            ->help('Total uses (0 = unlimited)'),

                        Number::make('promo_code.usage_limit_per_user')
                            ->title('Usage Limit Per User')
                            ->min(0)
                            ->value(1)
                            ->help('Max uses per user (0 = unlimited)'),

                        Number::make('promo_code.min_order_amount')
                            ->title('Min Order Amount (minor units)')
                            ->min(0)
                            ->value(0),

                        Number::make('promo_code.max_discount_amount')
                            ->title('Max Discount (minor units)')
                            ->min(0)
                            ->value(0),

                        DateTimer::make('promo_code.starts_at')
                            ->title('Starts At')
                            ->enableTime()
                            ->allowEmpty(),

                        DateTimer::make('promo_code.expires_at')
                            ->title('Expires At')
                            ->enableTime()
                            ->allowEmpty(),

                        Switcher::make('promo_code.is_active')
                            ->title('Active')
                            ->sendTrueOrFalse()
                            ->value(true),
                    ];
                }
            },
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'promo_code.code' => 'required|string|max:32|unique:promo_codes,code',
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

        PromoCode::create($validated['promo_code']);

        return redirect()->route('platform.promo-codes')->with('success', 'Promo code created successfully');
    }
}
