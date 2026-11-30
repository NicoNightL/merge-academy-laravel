<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Pending = 'pending';
    case Running = 'running';
    case Completed = 'completed';
    case Failed = 'failed';
    case Error = 'error';
    case Timeout = 'timeout';
    case MemoryLimit = 'memory_limit';
    case CompilationError = 'compilation_error';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Ожидает',
            self::Running => 'Выполняется',
            self::Completed => 'Завершено',
            self::Failed => 'Ошибка',
            self::Error => 'Ошибка системы',
            self::Timeout => 'Превышено время',
            self::MemoryLimit => 'Превышена память',
            self::CompilationError => 'Ошибка компиляции',
        };
    }

    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Completed, self::Failed, self::Error,
            self::Timeout, self::MemoryLimit, self::CompilationError,
        ]);
    }

    public function isSuccess(): bool
    {
        return $this === self::Completed;
    }
}
