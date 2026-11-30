<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('judge0_languages', function (Blueprint $table) {
            $table->id();
            $table->integer('judge0_id')->unique(); // Judge0 internal ID
            $table->string('name'); // e.g., "Python 3.11"
            $table->string('slug', 64); // e.g., "python3"
            $table->string('version')->nullable();
            $table->string('file_extension', 16)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->jsonb('compile_options')->nullable();
            $table->jsonb('run_options')->nullable();
            $table->timestampsTz();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('judge0_languages');
    }
};
