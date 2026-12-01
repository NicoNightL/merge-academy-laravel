<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description'); // problem statement
            $table->text('starter_code')->nullable();
            $table->text('solution_code')->nullable(); // reference solution
            $table->integer('time_limit')->default(2); // seconds
            $table->integer('memory_limit')->default(256); // MB
            $table->integer('max_code_length')->default(50000);
            $table->string('difficulty', 16)->default('easy'); // easy|medium|hard
            $table->boolean('is_published')->default(false);
            $table->jsonb('metadata')->nullable(); // additional config
            $table->timestampsTz();

            $table->index('lesson_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_tasks');
    }
};
