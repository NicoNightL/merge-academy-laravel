<?php

namespace App\Enums;

enum TrackKind: string
{
    case Standard = 'standard';
    case Quest = 'quest';
    case Seasonal = 'seasonal';
    case Marathon = 'marathon';
    case Sandbox = 'sandbox';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Стандартный',
            self::Quest => 'Квест',
            self::Seasonal => 'Сезонный',
            self::Marathon => 'Марафон',
            self::Sandbox => 'Песочница',
        };
    }
}
