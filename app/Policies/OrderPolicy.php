<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Commerce\Order;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('orders.view');
    }

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->can('orders.view');
    }

    public function create(User $user): bool
    {
        return $user->can('orders.create');
    }

    public function update(User $user, Order $order): bool
    {
        return $user->can('orders.edit');
    }

    public function refund(User $user, Order $order): bool
    {
        return $user->can('orders.refund');
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->can('orders.cancel');
    }
}
