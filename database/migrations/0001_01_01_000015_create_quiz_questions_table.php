<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->text('question');
            $table->string('type', 16)->default('single_choice'); // CHECK applied below: single_choice|multiple_choice|true_false
            $table->text('explanation')->nullable(); // shown after answer
            $table->integer('sort_order')->default(0);
            $table->integer('points')->default(1); // points for correct answer
            $table->integer('score')->default(1); // alias for points (backward compat)
            $table->jsonb('settings')->nullable(); // e.g., { "shuffle_options": true }
            $table->timestampsTz();

            $table->index(['lesson_id', 'sort_order']);
        });

        // Must-Fix #3: CHECK constraint for quiz_questions.type
        DB::statement("ALTER TABLE quiz_questions ADD CONSTRAINT quiz_questions_type_check CHECK (type IN ('single_choice', 'multiple_choice', 'true_false'))");
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_questions');
    }
};
