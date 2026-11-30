<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            // Must-Fix #4: lesson_progress.status CHECK constraint
            $table->string('status', 32)->default('not_started'); // CHECK applied below
            $table->integer('watch_time')->default(0); // seconds for video lessons
            $table->integer('attempts')->default(0);
            $table->decimal('score', 5, 2)->nullable(); // for quiz/code tasks
            $table->jsonb('payload')->nullable(); // submission data, answers, etc.
            $table->timestampTz('started_at')->nullable();
            $table->timestampTz('completed_at')->nullable();
            $table->timestampsTz();

            $table->unique(['enrollment_id', 'lesson_id']);
            $table->index(['enrollment_id', 'status']);
            $table->index(['lesson_id', 'status']);
        });

        // Must-Fix #4: CHECK constraint for lesson_progress.status
        DB::statement("ALTER TABLE lesson_progress ADD CONSTRAINT lesson_progress_status_check CHECK (status IN ('not_started', 'in_progress', 'completed', 'failed', 'skipped'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
    }
};
