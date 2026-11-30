<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codeables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_code_id')->constrained()->cascadeOnDelete();
            $table->morphs('promo_codeable'); // track, bundle, section
            $table->timestampsTz();

            $table->unique(['promo_code_id', 'promo_codeable_type', 'promo_codeable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codeables');
    }
};
