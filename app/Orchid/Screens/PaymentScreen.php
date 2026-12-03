<?php

namespace App\Orchid\Screens;

use App\Models\Commerce\Payment;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

class PaymentScreen extends Screen
{
    public function name(): ?string
    {
        return 'Payments';
    }

    public function description(): ?string
    {
        return 'View and manage payments';
    }

    public function query(): iterable
    {
        return [
            'payments' => Payment::query()
                ->with(['order', 'user'])
                ->latest()
                ->paginate(20),
        ];
    }

    public function commandBar(): iterable {}

    public function layout(): iterable
    {
        $table = new class('payments') extends Table
        {
            protected $target = 'payments';

            public function columns(): iterable
            {
                return [
                    TD::make('id', 'ID')->sort()->width('60px'),
                    TD::make('order.number', 'Order')->sort(),
                    TD::make('user.name', 'Customer')->sort(),
                    TD::make('status', 'Status')->width('150px')->render(function (Payment $p) {
                        $colors = [
                            'pending' => 'secondary',
                            'waiting_for_capture' => 'info',
                            'succeeded' => 'success',
                            'canceled' => 'secondary',
                            'refunded' => 'warning',
                            'partially_refunded' => 'warning',
                        ];
                        $color = $colors[$p->status] ?? 'secondary';

                        return '<span class="badge badge-'.$color.'">'.ucfirst(str_replace('_', ' ', $p->status)).'</span>';
                    }),
                    TD::make('amount', 'Amount')->width('100px')->render(function (Payment $p) {
                        return $p->amount / 100 .' '.$p->currency;
                    }),
                    TD::make('payment_method', 'Method')->width('120px'),
                    TD::make('paid_at', 'Paid At')->sort()->width('180px'),
                    TD::make('actions', 'Actions')->width('150px')->render(function (Payment $p) {
                        return Link::make('View')
                            ->route('platform.payment.view', $p->id)
                            ->icon('eye')
                            ->class('btn btn-sm btn-outline-primary')
                            ->toHtml();
                    }),
                ];
            }
        };
        $table->title('Payments');

        return [$table];
    }
}
