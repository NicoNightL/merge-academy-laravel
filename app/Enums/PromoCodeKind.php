<?php

namespace App\Enums;

enum PromoCodeKind: string
{
    case PERCENT = 'percent';
    case FIXED = 'fixed';

    public function label(): string
    {
        return match ($this) {
            self::PERCENT => 'Percent',
            self::FIXED => 'Fixed Amount',
        };
    }
}
