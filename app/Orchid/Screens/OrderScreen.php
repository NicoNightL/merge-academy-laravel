<?php

namespace App\Orchid\Screens;

use App\Models\Commerce\Order;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class OrderScreen extends Screen
{
    public function name(): ?string
    {
        return 'Orders';
    }

    public function description(): ?string
    {
        return 'View and manage orders';
    }

    public function query(): iterable
    {
        return [
            'orders' => Order::query()
                ->with(['user', 'items', 'payments'])
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable {}

    public function layout(): iterable
    {
        $table = new class('orders') extends Table
        {
            protected $target = 'orders';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('number', 'Order Number')->sort(),
                    TD::make('user.name', 'Customer')->sort(),
                    TD::make('status', 'Status')->width('120px')->render(function (Order $o) {
                        $colors = [
                            'pending' => 'secondary',
                            'processing' => 'info',
                            'paid' => 'success',
                            'completed' => 'primary',
                            'cancelled' => 'secondary',
                            'refunded' => 'warning',
                            'failed' => 'danger',
                        ];
                        $color = $colors[$o->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst($o->status).'</span>';
                    }),
                    TD::make('type', 'Type')->width('120px'),
                    TD::make('total', 'Total')->width('100px')->render(function (Order $o) {
                        return $o->total / 100 .' '.$o->currency;
                    }),
                    TD::make('currency', 'Currency')->width('80px'),
                    TD::make('created_at', 'Created')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Order $o) {
                        return Link::make('View')
                            ->route('platform.order.view', $o->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Orders');

        return [$table];
    }
}
