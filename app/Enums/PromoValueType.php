<?php

namespace App\Enums;

enum PromoValueType: string
{
    case FixedMinor = 'fixed_minor';
    case Percent = 'percent';

    public function label(): string
    {
        return match ($this) {
            self::FixedMinor => 'Фиксированная сумма',
            self::Percent => 'Процент',
        };
    }
}
