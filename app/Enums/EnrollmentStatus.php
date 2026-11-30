<?php

namespace App\Enums;

enum EnrollmentStatus: string
{
    case Active = 'active';
    case Completed = 'completed';
    case Expired = 'expired';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'Активен',
            self::Completed => 'Завершен',
            self::Expired => 'Истек',
            self::Cancelled => 'Отменен',
            self::Refunded => 'Возвращен',
        };
    }

    public function isActive(): bool
    {
        return $this === self::Active;
    }

    public function isFinished(): bool
    {
        return in_array($this, [self::Completed, self::Expired, self::Cancelled, self::Refunded]);
    }
}
