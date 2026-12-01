<?php

namespace App\Enums;

enum OrderType: string
{
    case TRACK = 'track';
    case BUNDLE = 'bundle';
    case SUBSCRIPTION = 'subscription';

    public function label(): string
    {
        return match ($this) {
            self::TRACK => 'Track Purchase',
            self::BUNDLE => 'Bundle Purchase',
            self::SUBSCRIPTION => 'Subscription',
        };
    }
}
