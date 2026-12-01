<?php

namespace App\Enums;

enum AchievementRarity: string
{
    case COMMON = 'common';
    case UNCOMMON = 'uncommon';
    case RARE = 'rare';
    case EPIC = 'epic';
    case LEGENDARY = 'legendary';

    public function label(): string
    {
        return match ($this) {
            self::COMMON => 'Common',
            self::UNCOMMON => 'Uncommon',
            self::RARE => 'Rare',
            self::EPIC => 'Epic',
            self::LEGENDARY => 'Legendary',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::COMMON => 'secondary',
            self::UNCOMMON => 'info',
            self::RARE => 'primary',
            self::EPIC => 'warning',
            self::LEGENDARY => 'danger',
        };
    }

    public function xpBonus(): int
    {
        return match ($this) {
            self::COMMON => 0,
            self::UNCOMMON => 50,
            self::RARE => 100,
            self::EPIC => 250,
            self::LEGENDARY => 500,
        };
    }
}
