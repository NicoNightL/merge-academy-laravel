<?php

namespace App\Models\Learning;

use App\Models\Catalog\Judge0Language;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CodeTaskLanguage extends Pivot
{
    use HasFactory;

    protected $table = 'code_task_language';

    protected $fillable = [
        'code_task_id',
        'language_id',
        'starter_code',
        'solution_code',
    ];

    public $timestamps = true;

    protected $casts = [
        'starter_code' => 'string',
        'solution_code' => 'string',
    ];

    // Relationships
    public function codeTask()
    {
        return $this->belongsTo(CodeTask::class);
    }

    public function language()
    {
        return $this->belongsTo(Judge0Language::class, 'language_id');
    }
}
