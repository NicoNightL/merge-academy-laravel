<?php

namespace App\Models\Learning;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CodeTaskLanguage extends Model
{
    protected $table = 'code_task_language';

    protected $fillable = [
        'code_task_id',
        'language_id',
        'template',
        'boilerplate',
        'run_command',
        'compile_command',
    ];

    protected $casts = [
        'template' => 'string',
        'boilerplate' => 'string',
    ];

    public function codeTask(): BelongsTo
    {
        return $this->belongsTo(CodeTask::class);
    }
}
