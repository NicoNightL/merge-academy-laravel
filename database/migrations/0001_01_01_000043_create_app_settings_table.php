<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 128)->unique();
            $table->jsonb('value')->nullable();
            $table->string('type', 32)->default('json'); // json, string, int, bool
            $table->string('group', 64)->default('general');
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false); // accessible via API
            $table->timestampsTz();

            $table->index(['group', 'is_public']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
