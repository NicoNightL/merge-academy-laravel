<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_test_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('code_task_test_id')->constrained()->cascadeOnDelete();
            $table->string('status', 32); // accepted|wrong_answer|time_limit|memory_limit|runtime_error|compilation_error
            $table->text('output')->nullable();
            $table->text('error')->nullable();
            $table->integer('time_used')->nullable(); // ms
            $table->integer('memory_used')->nullable(); // KB
            $table->integer('score')->default(0);
            $table->timestampsTz();

            $table->index(['submission_id', 'code_task_test_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_test_results');
    }
};
