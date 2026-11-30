<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = [
        'permissions' => 'permissions',
        'roles' => 'roles',
        'model_has_permissions' => 'model_has_permissions',
        'model_has_roles' => 'model_has_roles',
        'role_has_permissions' => 'role_has_permissions',
    ];

    public function up(): void
    {
        Schema::create(self::TABLES['permissions'], function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestampsTz();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create(self::TABLES['roles'], function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name');
            $table->timestampsTz();

            $table->unique(['name', 'guard_name']);
        });

        Schema::create(self::TABLES['model_has_permissions'], function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained(self::TABLES['permissions'])->cascadeOnDelete();
            $table->morphs('model');
            $table->primary(['permission_id', 'model_id', 'model_type']);

            $table->index(['model_id', 'model_type']);
        });

        Schema::create(self::TABLES['model_has_roles'], function (Blueprint $table) {
            $table->foreignId('role_id')->constrained(self::TABLES['roles'])->cascadeOnDelete();
            $table->morphs('model');
            $table->primary(['role_id', 'model_id', 'model_type']);

            $table->index(['model_id', 'model_type']);
        });

        Schema::create(self::TABLES['role_has_permissions'], function (Blueprint $table) {
            $table->foreignId('permission_id')->constrained(self::TABLES['permissions'])->cascadeOnDelete();
            $table->foreignId('role_id')->constrained(self::TABLES['roles'])->cascadeOnDelete();
            $table->primary(['permission_id', 'role_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(self::TABLES['role_has_permissions']);
        Schema::dropIfExists(self::TABLES['model_has_roles']);
        Schema::dropIfExists(self::TABLES['model_has_permissions']);
        Schema::dropIfExists(self::TABLES['roles']);
        Schema::dropIfExists(self::TABLES['permissions']);
    }
};
