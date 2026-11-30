<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('track_mentors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['lead', 'assistant', 'reviewer'])->default('assistant');
            $table->timestampsTz();

            $table->unique(['track_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('track_mentors');
    }
};
