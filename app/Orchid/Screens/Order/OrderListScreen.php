<?php

namespace App\Orchid\Screens\Order;

use App\Models\Commerce\Order;
use App\Orchid\Screens\BaseListScreen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\TD;
use Orchid\Screen\Actions\Link;

class OrderListScreen extends BaseListScreen
{
    protected string $defaultSort = 'created_at';
    protected string $defaultSortDirection = 'desc';

    protected array $filterableColumns = [
        'status' => ['type' => 'select'],
        'currency' => ['type' => 'select'],
    ];

    protected array $searchableColumns = ['number', 'user.name', 'user.email'];

    public function name(): ?string
    {
        return 'Orders';
    }

    public function description(): ?string
    {
        return 'Manage customer orders';
    }

    protected function getResourceName(): string
    {
        return 'orders';
    }

    protected function getResourceTitle(): string
    {
        return 'Orders';
    }

    protected function getResourceIcon(): string
    {
        return 'fas fa-shopping-cart';
    }

    protected function getQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Order::query()
            ->with(['user', 'items.track', 'payments'])
            ->withCount('items');
    }

    protected function getFilters(): iterable
    {
        return [
            Select::make('status')
                ->title('Status')
                ->options([
                    '' => 'All',
                    'pending' => 'Pending',
                    'paid' => 'Paid',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                    'refunded' => 'Refunded',
                    'failed' => 'Failed',
                ])
                ->empty('All Statuses')
                ->class('w-100'),

            DateTimer::make('created_from')
                ->title('From Date')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),

            DateTimer::make('created_to')
                ->title('To Date')
                ->type('date')
                ->format('Y-m-d')
                ->class('w-100'),
        ];
    }

    protected function getTableColumns(): iterable
    {
        return [
            TD::make('id', 'ID')->width('60px')->sort(),
            TD::make('number', 'Order #')->sort()->render(function (Order $order) {
                return '<code class="text-monospace">'.$order->number.'</code>';
            }),
            TD::make('user', 'Customer')->render(function (Order $order) {
                $user = $order->user;
                if (!$user) return 'Guest Order';
                $avatar = $user->avatar_url
                    ? '<img src="'.$user->avatar_url.'" class="rounded-circle me-2" width="28" height="28">'
                    : '<div class="rounded-circle bg-gradient-primary text-white d-inline-flex align-items-center justify-content-center me-2" style="width:28px;height:28px;font-size:10px;font-weight:700;">'.strtoupper(mb_substr($user->name, 0, 2)).'</div>';
                return $avatar . '<strong>'.$user->name.'</strong><br><small class="text-muted">'.$user->email.'</small>';
            }),
            TD::make('items_count', 'Items')->width('70px')->sort()->render(function (Order $order) {
                return '<span class="fw-bold">'.$order->items_count.'</span>';
            }),
            TD::make('total_minor', 'Total')->width('110px')->sort()->render(function (Order $order) {
                return '<strong>'.number_format($order->total_minor / 100, 2).'</strong> <span class="text-muted">'.($order->currency ?? 'RUB').'</span>';
            }),
            TD::make('status', 'Status')->width('100px')->sort()->render(function (Order $order) {
                $badges = [
                    'pending' => 'warning', 'paid' => 'success', 'completed' => 'success',
                    'cancelled' => 'danger', 'refunded' => 'info', 'failed' => 'danger',
                ];
                $badge = $badges[$order->status] ?? 'secondary';
                return '<span class="badge badge-'.$badge.'">'.ucfirst($order->status).'</span>';
            }),
            TD::make('created_at', 'Created')->width('130px')->sort()->render(function (Order $order) {
                return (order->created_at ? order->created_at->format('d M Y, H:i') : '<span class="text-muted">—</span>');
            }),
            TD::make('actions', 'Actions')->width('120px')->render(function (Order $order) {
                return Link::make('View')
                    ->route('platform.order.view', $order->id)
                    ->icon('eye')
                    ->class('btn btn-sm btn-outline-primary me-1')
                    ->toHtml().
                Link::make('Payments')
                    ->route('platform.payment.list', ['order_id' => $order->id])
                    ->icon('credit-card')
                    ->class('btn btn-sm btn-outline-info me-1')
                    ->toHtml().
                ($order->status === 'pending'
                    ? Link::make('Mark Paid')
                        ->route('platform.order.mark-paid', $order->id)
                        ->icon('check-circle')
                        ->class('btn btn-sm btn-outline-success')
                        ->confirm('Mark this order as paid?')
                        ->method('POST')
                        ->toHtml()
                    : ''
                );
            }),
        ];
    }
}
