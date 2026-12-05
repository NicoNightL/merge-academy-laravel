<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'tags' => 'tags',
        'taggables' => 'taggables',
    ];

    public function up(): void
    {
        Schema::create(self::TABLES['tags'], function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 64)->nullable(); // sections.code for scoping
            $table->string('color', 7)->nullable(); // hex color
            $table->string('icon', 64)->nullable(); // Bootstrap Icons class
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->jsonb('metadata')->nullable();
            $table->timestampsTz();

            $table->index(['type', 'slug']);
        });

        Schema::create(self::TABLES['taggables'], function (Blueprint $table) {
            $table->foreignId('tag_id')->constrained(self::TABLES['tags'])->cascadeOnDelete();
            $table->morphs('taggable');
            $table->primary(['tag_id', 'taggable_type', 'taggable_id']);
            $table->timestampsTz();
            // morphs() creates index automatically, don't add duplicate
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(self::TABLES['taggables']);
        Schema::dropIfExists(self::TABLES['tags']);
    }
};
