<?php

namespace App\Enums;

enum LessonProgressStatus: string
{
    case NotStarted = 'not_started';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Failed = 'failed';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::NotStarted => 'Не начато',
            self::InProgress => 'В процессе',
            self::Completed => 'Завершено',
            self::Failed => 'Провалено',
            self::Skipped => 'Пропущено',
        };
    }

    public function isFinished(): bool
    {
        return in_array($this, [self::Completed, self::Failed, self::Skipped]);
    }
}
