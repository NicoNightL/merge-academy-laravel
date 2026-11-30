<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('track_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('track_id')->constrained()->cascadeOnDelete();
            $table->foreignId('prerequisite_track_id')->constrained('tracks')->cascadeOnDelete();
            $table->enum('type', ['hard', 'soft'])->default('hard'); // hard = required, soft = recommended
            $table->timestampsTz();

            $table->unique(['track_id', 'prerequisite_track_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('track_prerequisites');
    }
};
