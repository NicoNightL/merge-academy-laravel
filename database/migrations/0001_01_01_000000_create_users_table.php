<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // citext is PostgreSQL only, use case-insensitive collation for SQLite
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Must-Fix #1: email citext NOT NULL with dummy for social-only users
            // For SQLite, use lower(email) for case-insensitive comparison
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable(); // nullable for social-only users
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestampsTz();

            // Avatar columns
            $table->string('avatar_type')->nullable(); // 'image' | 'initials' | 'gravatar'
            $table->string('avatar_value')->nullable(); // filename or initials

            // Index for social auth lookups
            $table->index('email');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestampTz('expires_at')->nullable();
            $table->timestampsTz();
            // morphs() creates index automatically, don't add duplicate
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personal_access_tokens');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
