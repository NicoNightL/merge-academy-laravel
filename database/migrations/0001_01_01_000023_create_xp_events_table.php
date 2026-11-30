<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('xp_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('section_id')->constrained()->cascadeOnDelete();
            $table->string('source', 64); // lesson_complete, quiz_pass, code_task_pass, daily_login, achievement, etc.
            $table->foreignId('source_id')->nullable(); // polymorphic reference (lesson_id, quiz_id, etc.)
            $table->string('source_type')->nullable(); // lesson, quiz, code_task, track, achievement
            $table->integer('xp_amount');
            $table->jsonb('metadata')->nullable(); // context data
            // Must-Fix #7: xp_events.dedupe_key NOT NULL + UNIQUE
            $table->string('dedupe_key', 160); // NOT NULL + UNIQUE
            $table->timestampTz('created_at')->useCurrent();

            $table->unique('dedupe_key'); // prevents duplicate XP awards
            $table->index(['user_id', 'section_id', 'created_at']);
            $table->index(['source', 'source_type', 'source_id']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('xp_events');
    }
};
