<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_task_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('code_task_id')->constrained()->cascadeOnDelete();
            $table->string('name')->nullable(); // test case name
            $table->text('description')->nullable(); // description of what this test verifies
            $table->text('input')->nullable(); // stdin input
            $table->text('expected_output')->nullable(); // expected stdout
            $table->text('expected_error')->nullable(); // expected stderr
            $table->integer('time_limit')->nullable(); // override task default
            $table->integer('memory_limit')->nullable(); // override task default
            $table->integer('score')->default(1); // points for this test
            $table->boolean('is_hidden')->default(true); // hidden from student
            $table->integer('sort_order')->default(0);
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();

            $table->index(['code_task_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_task_tests');
    }
};
