<?php

namespace App\Orchid\Screens\PromoCode;

use App\Models\Commerce\PromoCode;
use App\Orchid\Screens\BaseEditScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Card;

class PromoCodeEditScreen extends BaseEditScreen
{
    public function name(): ?string
    {
        return 'Edit Promo Code';
    }

    public function description(): ?string
    {
        return 'Edit promotional code details';
    }

    protected function getResourceName(): string
    {
        return 'promo-codes';
    }

    protected function getResourceRoute(): string
    {
        return 'platform.promo-code';
    }

    protected function getModel(): string
    {
        return PromoCode::class;
    }

    protected function getTitleField(): string
    {
        return 'code';
    }

    protected function getIcon(): string
    {
        return 'fas fa-ticket-alt';
    }

    public function query(PromoCode $promoCode): iterable
    {
        return [
            'promo_code' => $promoCode,
        ];
    }

    protected function getFormFields(): iterable
    {
        return [
            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            Input::make('promo_code.code')
                                ->title('Code')
                                ->placeholder('SUMMER2024')
                                ->required()
                                ->help('Unique promo code (uppercase, no spaces)'),

                            Select::make('promo_code.type')
                                ->title('Discount Type')
                                ->options([
                                    'percentage' => 'Percentage (%)',
                                    'fixed' => 'Fixed Amount',
                                ])
                                ->empty('Select type')
                                ->required(),

                            Input::make('promo_code.value')
                                ->title('Value')
                                ->type('number')
                                ->step('0.01')
                                ->min(0)
                                ->required()
                                ->help('Percentage (e.g. 20) or fixed amount in minor units (e.g. 5000 = 50.00 RUB)'),

                            Input::make('promo_code.currency')
                                ->title('Currency')
                                ->value('RUB')
                                ->maxlength(3)
                                ->help('ISO 4217 currency code'),
                        ];
                    }
                },
                'Basic Information',
                'fas fa-info-circle'
            ),

            new Card(
                new class extends Rows {
                    public function fields(): iterable {
                        return [
                            TextArea::make('promo_code.description')
                                ->title('Description')
                                ->rows(3)
                                ->placeholder('Internal description...'),

                            Input::make('promo_code.usage_limit')
                                ->title('Usage Limit')
                                ->type('number')
                                ->min(1)
                                ->placeholder('Leave empty for unlimited'),

                            Input::make('promo_code.usage_limit_per_user')
                                ->title('Usage Limit Per User')
                                ->type('number')
                                ->min(1)
                                ->value(1)
                                ->help('How many times a single user can use this code'),

                            DateTimer::make('promo_code.valid_from')
                                ->title('Valid From')
                                ->type('datetime-local')
                                ->format('Y-m-d\TH:i')
                                ->help('Start date/time'),

                            DateTimer::make('promo_code.valid_until')
                                ->title('Valid Until')
                                ->type('datetime-local')
                                ->format('Y-m-d\TH:i')
                                ->help('End date/time (optional)'),

                            CheckBox::make('promo_code.is_active')
                                ->title('Active')
                                ->value(true)
                                ->sendTrueOrFalse()
                                ->help('Whether the promo code is active'),

                            Input::make('promo_code.used_count')
                                ->title('Times Used')
                                ->type('number')
                                ->readonly()
                                ->popover('Number of times this code has been used'),
                        ];
                    }
                },
                'Settings & Limits',
                'fas fa-cogs'
            ),
        ];
    }

    protected function validationRules(): array
    {
        $id = $this->getModelInstance()?->id;
        return [
            'promo_code.code' => 'required|string|max:50|unique:promo_codes,code,'.$id,
            'promo_code.type' => 'required|in:percentage,fixed',
            'promo_code.value' => 'required|numeric|min:0',
            'promo_code.currency' => 'nullable|string|size:3',
            'promo_code.description' => 'nullable|string',
            'promo_code.usage_limit' => 'nullable|integer|min:1',
            'promo_code.usage_limit_per_user' => 'nullable|integer|min:1',
            'promo_code.valid_from' => 'nullable|date',
            'promo_code.valid_until' => 'nullable|date|after_or_equal:promo_code.valid_from',
            'promo_code.is_active' => 'boolean',
        ];
    }
}
