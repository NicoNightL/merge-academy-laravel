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
            Rows::make([
                Input::make('promo_code.code')
                    ->title('Code')
                    ->placeholder('Enter promo code (e.g., SUMMER20)')
                    ->required()
                    ->maxlength(32),

                Input::make('promo_code.name')
                    ->title('Name')
                    ->placeholder('Promo code name')
                    ->required(),

                TextArea::make('promo_code.description')
                    ->title('Description')
                    ->placeholder('Internal description')
                    ->rows(2),

                Select::make('promo_code.type')
                    ->title('Type')
                    ->options([
                        'percentage' => 'Percentage Discount',
                        'fixed_amount' => 'Fixed Amount Discount',
                    ])
                    ->required()
                    ->value('percentage'),

                Number::make('promo_code.value')
                    ->title('Value')
                    ->min(0)
                    ->required()
                    ->help('Percentage (0-100) or amount in minor units'),

                Input::make('promo_code.currency')
                    ->title('Currency')
                    ->value('RUB')
                    ->maxlength(3),

                Number::make('promo_code.usage_limit')
                    ->title('Usage Limit')
                    ->min(1)
                    ->help('Total uses (0 = unlimited)'),

                Number::make('promo_code.usage_limit_per_user')
                    ->title('Usage Limit Per User')
                    ->min(1)
                    ->value(1),

                Number::make('promo_code.min_order_amount')
                    ->title('Minimum Order Amount')
                    ->min(0)
                    ->value(0)
                    ->help('In minor units'),

                Number::make('promo_code.max_discount_amount')
                    ->title('Max Discount Amount')
                    ->min(0)
                    ->value(0)
                    ->help('For percentage type, in minor units (0 = no limit)'),

                TextArea::make('promo_code.applicable_types')
                    ->title('Applicable Types (JSON)')
                    ->placeholder('["App\\Models\\Catalog\\Track"]')
                    ->rows(2),

                TextArea::make('promo_code.excluded_ids')
                    ->title('Excluded IDs (JSON)')
                    ->placeholder('[1, 2, 3]')
                    ->rows(2),

                DateTimer::make('promo_code.starts_at')
                    ->title('Starts At')
                    ->format('YYYY-MM-DD HH:mm')
                    ->allowEmpty(),

                DateTimer::make('promo_code.ends_at')
                    ->title('Ends At')
                    ->format('YYYY-MM-DD HH:mm')
                    ->allowEmpty(),

                Switcher::make('promo_code.is_active')
                    ->title('Active')
                    ->sendTrueOrFalse()
                    ->value(true),
            ]),
        ];
    }

    public function asyncCreate(Request $request)
    {
        $validated = $request->validate([
            'promo_code.code' => 'required|string|max:32|unique:promo_codes,code',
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

        PromoCode::create($data);

        return redirect()->route('platform.promo-codes')->with('success', 'Promo code created successfully');
    }
}
