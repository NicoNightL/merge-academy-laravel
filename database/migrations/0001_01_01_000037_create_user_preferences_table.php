<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete()->primary();
            // Creative category IDs the user is interested in (stored as JSON for compatibility)
            $table->jsonb('creative_category_ids')->default('[]');
            // Learning goals as text array (stored as JSON for compatibility)
            $table->jsonb('learning_goals')->default('[]');
            // Bio / About me
            $table->text('bio')->nullable();
            // Timezone
            $table->string('timezone', 50)->nullable();
            // Two-factor authentication
            $table->boolean('two_factor_enabled')->default(false);
            $table->string('two_factor_secret')->nullable();
            $table->json('two_factor_recovery_codes')->nullable();
            // Notification settings
            // { "email": true, "push": true, "telegram": false, "marketing": true, "weekly_digest": true }
            $table->jsonb('notifications')->default('{"email":true,"push":true,"telegram":false,"marketing":true,"weekly_digest":true}');
            // UI preferences
            // { "theme": "system|light|dark", "language": "ru", "video_quality": "auto", "code_editor_theme": "vs-dark", "compact_mode": false, "animations": true }
            $table->jsonb('ui')->default('{"theme":"system","language":"ru","video_quality":"auto","code_editor_theme":"vs-dark","compact_mode":false,"animations":true}');
            // Privacy settings
            // { "show_profile": true, "show_progress": true, "show_certificates": true, "allow_mentor_contact": false }
            $table->jsonb('privacy')->default('{"show_profile":true,"show_progress":true,"show_certificates":true,"allow_mentor_contact":false}');
            $table->timestampsTz();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
