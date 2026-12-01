<?php

namespace App\Policies;

use App\Models\Auth\User;
use App\Models\Commerce\PromoCode;

class PromoCodePolicy
{
    public function viewAny(?User $user): bool
    {
        return $user !== null && $user->can('view promo codes');
    }

    public function view(?User $user, PromoCode $promoCode): bool
    {
        return $user !== null && $user->can('view promo codes');
    }

    public function create(?User $user): bool
    {
        return $user !== null && $user->can('create promo codes');
    }

    public function update(?User $user, PromoCode $promoCode): bool
    {
        return $user !== null && $user->can('edit promo codes');
    }

    public function delete(?User $user, PromoCode $promoCode): bool
    {
        return $user !== null && $user->can('delete promo codes');
    }
}
