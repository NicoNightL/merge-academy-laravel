<?php

namespace App\Enums;

enum OrderType: string
{
    case Track = 'track';
    case Subscription = 'subscription';
    case Certificate = 'certificate';
    case Promo = 'promo';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Track => 'Трек',
            self::Subscription => 'Подписка',
            self::Certificate => 'Сертификат',
            self::Promo => 'Промокод',
            self::Manual => 'Ручной',
        };
    }
}
