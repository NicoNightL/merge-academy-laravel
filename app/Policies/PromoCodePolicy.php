<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Commerce\PromoCode;

class PromoCodePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('promo-codes.view');
    }

    public function view(User $user, PromoCode $promoCode): bool
    {
        return $user->can('promo-codes.view');
    }

    public function create(User $user): bool
    {
        return $user->can('promo-codes.create');
    }

    public function update(User $user, PromoCode $promoCode): bool
    {
        return $user->can('promo-codes.edit');
    }

    public function delete(User $user, PromoCode $promoCode): bool
    {
        return $user->can('promo-codes.delete');
    }
}
