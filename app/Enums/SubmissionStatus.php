<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case PENDING = 'pending';
    case RUNNING = 'running';
    case COMPLETED = 'completed';
    case FAILED = 'failed';
    case ERROR = 'error';
    case TIMEOUT = 'timeout';
    case MEMORY_LIMIT = 'memory_limit';
    case COMPILATION_ERROR = 'compilation_error';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::RUNNING => 'Running',
            self::COMPLETED => 'Completed',
            self::FAILED => 'Failed',
            self::ERROR => 'Error',
            self::TIMEOUT => 'Timeout',
            self::MEMORY_LIMIT => 'Memory Limit',
            self::COMPILATION_ERROR => 'Compilation Error',
        };
    }

    public function isFinal(): bool
    {
        return in_array($this, [
            self::COMPLETED, self::FAILED, self::ERROR,
            self::TIMEOUT, self::MEMORY_LIMIT, self::COMPILATION_ERROR,
        ]);
    }
}
