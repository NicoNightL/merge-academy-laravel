<?php

namespace App\Enums;

enum TrackKind: string
{
    case STANDARD = 'standard';
    case QUEST = 'quest';
    case SEASONAL = 'seasonal';
    case MARATHON = 'marathon';
    case SANDBOX = 'sandbox';

    public function label(): string
    {
        return match ($this) {
            self::STANDARD => 'Standard',
            self::QUEST => 'Quest',
            self::SEASONAL => 'Seasonal',
            self::MARATHON => 'Marathon',
            self::SANDBOX => 'Sandbox',
        };
    }
}
