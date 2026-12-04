<?php

namespace App\Orchid\Screens\Payment;

use App\Models\Commerce\Payment;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\CheckBox;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class PaymentListScreen extends BaseListScreen
{
    protected string $defaultSort = 'created_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'status' => ['type' => 'select'],
        'currency' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['yookassa_payment_id', 'order.number'];

    public function name(): ?string
    {
        return 'Payments';
    }

    public function description(): ?string
    {
        return 'Manage payment transactions';
    }

    protected function getResourceName(): string
    {
        return 'payments';
    }

    protected function getResourceTitle(): string
    {
        return 'Payments';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-credit-card';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Payment::query()
            ->with(['order', 'user'])
            ->orderBy('created_at', 'desc');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('status')
                ->title('Status')
                ->options([
                    '' => 'All',
                    'pending' => 'Pending',
                    'waiting_for_capture' => 'Waiting for Capture',
                    'succeeded' => 'Succeeded',
                    'canceled' => 'Canceled',
                    'refunded' => 'Refunded',
                    'partial_refund' => 'Partial Refund',
                ])
                ->empty('All Statuses')
                ->class('w-100'),

            Select::make('currency')
                ->title('Currency')
                ->options([
                    '' => 'All',
                    'RUB' => 'RUB',
                    'USD' => 'USD',
                    'EUR' => 'EUR',
                ])
                ->empty('All Currencies')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('yookassa_payment_id', 'YooKassa ID')->width('180px')->sort()->render(function (Payment $p) {
                return '<code class="bg-light px-2 py-1 rounded small">'.$p->yookassa_payment_id.'</code>';
            }),
            TD::make('order.number', 'Order')->width('130px')->sort()->render(function (Payment $p) {
                return $p->order
                    ? Link::make($p->order->number)
                        ->route('platform.order.view', $p->order->id)
                        ->toHtml()
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('user.name', 'Customer')->width('150px')->sort()->render(function (Payment $p) {
                return $p->user
                    ? '<small>'.$p->user->name.' <span class="text-muted">('.($p->user->email).')</span></small>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('amount', 'Amount')->width('100px')->sort()->render(function (Payment $p) {
                return '<span class="fw-bold text-primary">'.number_format($p->amount / 100, 2, ',', ' ').' '.strtoupper($p->currency).'</span>';
            }),
            TD::make('status', 'Status')->width('130px')->sort()->render(function (Payment $p) {
                $colors = [
                    'pending' => 'warning',
                    'waiting_for_capture' => 'info',
                    'succeeded' => 'success',
                    'canceled' => 'danger',
                    'refunded' => 'secondary',
                    'partial_refund' => 'primary',
                ];
                $color = $colors[$p->status] ?? 'secondary';
                $labels = [
                    'pending' => 'Pending',
                    'waiting_for_capture' => 'Waiting Capture',
                    'succeeded' => 'Succeeded',
                    'canceled' => 'Canceled',
                    'refunded' => 'Refunded',
                    'partial_refund' => 'Partial Refund',
                ];
                return '<span class="badge badge-'.$color.'">'.($labels[$p->status] ?? $p->status).'</span>';
            }),
            TD::make('payment_method_type', 'Method')->width('110px')->sort()->render(function (Payment $p) {
                return $p->payment_method_type
                    ? '<span class="badge badge-info">'.ucfirst($p->payment_method_type).'</span>'
                    : '<span class="text-muted">—</span>';
            }),
            TD::make('captured_at', 'Captured')->width('120px')->sort()->render(function (Payment $p) {
                return ($p->captured_at ? $p->captured_at->format('d M Y H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('created_at', 'Created')->width('120px')->sort()->render(function (Payment $p) {
                return ($p->created_at ? $p->created_at->format('d M Y H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('150px')->render(function (Payment $p) {
                $actions = Link::make('View')
                    ->route('platform.payment.view', $p->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml();

                if ($p->status === 'succeeded') {
                    $actions .= Link::make('Refund')
                        ->route('platform.payment.refund', $p->id)
                        ->icon('undo')
                        ->class('btn btn-sm btn-outline-warning me-1')
                        ->confirm('Create refund?')
                        ->method('POST')
                        ->toHtml();
                }

                return $actions;
            }),
        ];
    }
}
