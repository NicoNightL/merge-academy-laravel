<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Ожидает оплаты',
            self::Paid => 'Оплачен',
            self::Completed => 'Завершен',
            self::Cancelled => 'Отменен',
            self::Refunded => 'Возвращен',
            self::Failed => 'Ошибка',
        };
    }

    public function canBePaid(): bool
    {
        return $this === self::Pending;
    }

    public function canBeRefunded(): bool
    {
        return in_array($this, [self::Paid, self::Completed]);
    }
}
