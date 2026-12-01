<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_progress_id')->constrained('lesson_progress')->cascadeOnDelete();
            $table->foreignId('code_task_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Must-Fix #4: submissions.status CHECK constraint
            $table->string('status', 32)->default('pending'); // CHECK applied below
            // Should-Fix #12: versioned payload
            // { "v": 1, "code": "print('hello')", "language_id": 71 }
            $table->jsonb('payload')->nullable();
            $table->string('language_slug', 64)->nullable();
            $table->integer('time_used')->nullable(); // ms
            $table->integer('memory_used')->nullable(); // KB
            $table->text('error_output')->nullable();
            $table->decimal('score', 5, 2)->default(0.00);
            $table->jsonb('test_results')->nullable(); // aggregated results
            $table->timestampTz('submitted_at')->useCurrent();
            $table->timestampTz('judged_at')->nullable();
            $table->timestampsTz();

            $table->index(['user_id', 'status']);
            $table->index(['lesson_progress_id', 'status']);
            $table->index(['code_task_id', 'status']);
            $table->index(['submitted_at']);
        });

        // Must-Fix #4: CHECK constraint for submissions.status
        DB::statement("ALTER TABLE submissions ADD CONSTRAINT submissions_status_check CHECK (status IN ('pending', 'running', 'completed', 'failed', 'error', 'timeout', 'memory_limit', 'compilation_error'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
