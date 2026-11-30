<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submission_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('submission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->enum('verdict', ['approved', 'rejected', 'needs_changes']);
            $table->text('comment')->nullable();
            $table->decimal('score', 5, 2)->nullable();
            $table->timestampTz('reviewed_at')->useCurrent();
            $table->timestampsTz();

            $table->index(['submission_id', 'verdict']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('submission_reviews');
    }
};
