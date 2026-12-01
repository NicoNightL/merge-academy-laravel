<?php

namespace App\Enums;

enum LessonType: string
{
    case THEORY = 'theory';
    case VIDEO = 'video';
    case QUIZ = 'quiz';
    case CODE_TASK = 'code_task';
    case FIELD_TASK = 'field_task';
    case ASSIGNMENT = 'assignment';

    public function label(): string
    {
        return match ($this) {
            self::THEORY => 'Theory',
            self::VIDEO => 'Video',
            self::QUIZ => 'Quiz',
            self::CODE_TASK => 'Code Task',
            self::FIELD_TASK => 'Field Task',
            self::ASSIGNMENT => 'Assignment',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
