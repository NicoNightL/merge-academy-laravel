<?php

namespace App\Enums;

enum LessonType: string
{
    case Theory = 'theory';
    case Video = 'video';
    case Quiz = 'quiz';
    case CodeTask = 'code_task';
    case FieldTask = 'field_task';
    case Assignment = 'assignment';

    public function label(): string
    {
        return match ($this) {
            self::Theory => 'Теория',
            self::Video => 'Видео',
            self::Quiz => 'Тест',
            self::CodeTask => 'Задача на код',
            self::FieldTask => 'Полевое задание',
            self::Assignment => 'Домашнее задание',
        };
    }

    public function isInteractive(): bool
    {
        return in_array($this, [self::Quiz, self::CodeTask, self::FieldTask, self::Assignment]);
    }
}
