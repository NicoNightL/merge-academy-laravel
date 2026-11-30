<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_task_language', function (Blueprint $table) {
            $table->id();
            $table->foreignId('code_task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('judge0_language_id')->constrained()->cascadeOnDelete();
            $table->text('starter_code')->nullable(); // language-specific starter
            $table->text('solution_code')->nullable(); // language-specific solution
            $table->jsonb('compile_options')->nullable(); // per-language override
            $table->jsonb('run_options')->nullable(); // per-language override
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();

            $table->unique(['code_task_id', 'judge0_language_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_task_language');
    }
};
