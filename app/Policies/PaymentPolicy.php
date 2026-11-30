<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Commerce\Payment;

class PaymentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('payments.view');
    }

    public function view(User $user, Payment $payment): bool
    {
        return $user->id === $payment->user_id || $user->can('payments.view');
    }

    public function process(User $user): bool
    {
        return $user->can('payments.process');
    }

    public function refund(User $user): bool
    {
        return $user->can('payments.refund');
    }
}
