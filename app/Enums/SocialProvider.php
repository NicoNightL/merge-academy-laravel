<?php

namespace App\Enums;

enum SocialProvider: string
{
    case Google = 'google';
    case GitHub = 'github';
    case VK = 'vk';
    case Yandex = 'yandex';
    case Telegram = 'telegram';

    public function label(): string
    {
        return match ($this) {
            self::Google => 'Google',
            self::GitHub => 'GitHub',
            self::VK => 'ВКонтакте',
            self::Yandex => 'Яндекс',
            self::Telegram => 'Telegram',
        };
    }
}
