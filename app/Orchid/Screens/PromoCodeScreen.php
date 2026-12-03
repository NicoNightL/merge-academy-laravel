<?php

namespace App\Orchid\Screens;

use App\Models\Commerce\PromoCode;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class PromoCodeScreen extends Screen
{
    public function name(): ?string
    {
        return 'Promo Codes';
    }

    public function description(): ?string
    {
        return 'Manage promotional codes';
    }

    public function query(): iterable
    {
        return [
            'promoCodes' => PromoCode::query()
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create Promo Code')
                ->icon('plus')
                ->route('platform.promo-code.create'),
        ];
    }

    public function layout(): iterable
    {
        $table = new class('promoCodes') extends Table
        {
            protected $target = 'promoCodes';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('code', 'Code')->sort()->width('100px'),
                    TD::make('name', 'Name')->sort(),
                    TD::make('type', 'Type')->width('120px')->render(function (PromoCode $p) {
                        return $p->type === 'percentage' ? 'Percentage' : 'Fixed Amount';
                    }),
                    TD::make('value', 'Value')->width('100px')->render(function (PromoCode $p) {
                        return $p->type === 'percentage' ? $p->value.'%' : $p->value / 100 .' '.$p->currency;
                    }),
                    TD::make('is_active', 'Active')->width('80px')->render(function (PromoCode $p) {
                        return $p->is_active
                        ? '<span class="badge badge-success">Yes</span>'
                        : '<span class="badge badge-secondary">No</span>';
                    }),
                    TD::make('used_count', 'Used')->width('80px')->render(function (PromoCode $p) {
                        return $p->used_count.' / '.($p->usage_limit ?: '∞');
                    }),
                    TD::make('starts_at', 'Starts')->sort()->width('180px'),
                    TD::make('ends_at', 'Ends')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (PromoCode $p) {
                        return Link::make('Edit')
                            ->route('platform.promo-code.edit', $p->id)
                            ->icon('pencil')
                            ->class('btn btn-sm btn-outline-primary me-1')
                            ->toHtml().
                        Link::make('Delete')
                            ->route('platform.promo-code.destroy', $p->id)
                            ->icon('trash')
                            ->class('btn btn-sm btn-outline-danger')
                            ->confirm('Are you sure you want to delete this promo code?')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Promo Codes');

        return [$table];
    }
}
