<?php

namespace App\Orchid\Screens\PromoCode;

use App\Models\Commerce\PromoCode;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class PromoCodeListScreen extends BaseListScreen
{
    protected string $defaultSort = 'created_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'type' => ['type' => 'select'],
        'is_active' => ['type' => 'boolean'],
    ];

    protected array $searchableColumns = ['code', 'description'];

    public function name(): ?string
    {
        return 'Promo Codes';
    }

    public function description(): ?string
    {
        return 'Manage promotional codes';
    }

    protected function getResourceName(): string
    {
        return 'promo-codes';
    }

    protected function getResourceTitle(): string
    {
        return 'Promo Codes';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-ticket-alt';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return PromoCode::query()
            ->orderBy('created_at', 'desc');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('type')
                ->title('Discount Type')
                ->options([
                    '' => 'All',
                    'percentage' => 'Percentage',
                    'fixed' => 'Fixed Amount',
                ])
                ->empty('All Types')
                ->class('w-100'),

            CheckBox::make('is_active')
                ->title('Active Only')
                ->value('1')
                ->sendTrueOrFalse(),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('code', 'Code')->width('120px')->sort()->render(function (PromoCode $p) {
                return '<code class="bg-light px-2 py-1 rounded">'.$p->code.'</code>';
            }),
            TD::make('description', 'Description')->sort()->render(function (PromoCode $p) {
                $text = strlen($p->description) > 60 ? substr($p->description, 0, 60).'...' : $p->description;
                return '<strong>'.$text.'</strong>';
            }),
            TD::make('type', 'Type')->width('100px')->sort()->render(function (PromoCode $p) {
                return $p->type === 'percentage'
                    ? '<span class="badge badge-primary">% '.number_format($p->value).'</span>'
                    : '<span class="badge badge-info">'.number_format($p->value/100, 2).' '.($p->currency ?? 'RUB').'</span>';
            }),
            TD::make('usage_limit', 'Usage Limit')->width('100px')->sort()->render(function (PromoCode $p) {
                return $p->usage_limit ? $p->usage_limit : '<span class="text-muted">Unlimited</span>';
            }),
            TD::make('used_count', 'Used')->width('70px')->sort()->render(function (PromoCode $p) {
                return '<span class="fw-bold text-primary">'.$p->used_count.'</span>';
            }),
            TD::make('valid_from', 'Valid From')->width('110px')->sort()->render(function (PromoCode $p) {
                return (p->valid_from ? p->valid_from->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('valid_until', 'Valid Until')->width('110px')->sort()->render(function (PromoCode $p) {
                return (p->valid_until ? p->valid_until->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('is_active', 'Status')->width('90px')->sort()->render(function (PromoCode $p) {
                return $p->is_active
                    ? '<span class="badge badge-success">Active</span>'
                    : '<span class="badge badge-secondary">Inactive</span>';
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (PromoCode $p) {
                return (p->created_at ? p->created_at->format('d M Y') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('130px')->render(function (PromoCode $p) {
                return Link::make('View')
                    ->route('platform.promo-code.view', $p->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Edit')
                    ->route('platform.promo-code.edit', $p->id)
                    ->icon('pencil')
                    ->class('btn btn-sm btn-outline-secondary me-1')
                    ->toHtml().
                ($p->is_active
                    ? Link::make('Deactivate')
                        ->route('platform.promo-code.deactivate', $p->id)
                        ->icon('toggle-off')
                        ->class('btn btn-sm btn-outline-warning')
                        ->confirm('Deactivate?')
                        ->method('POST')
                        ->toHtml()
                    : Link::make('Activate')
                        ->route('platform.promo-code.activate', $p->id)
                        ->icon('toggle-on')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Activate?')
                        ->method('POST')
                        ->toHtml()
                );
            }),
        ];
    }
}
