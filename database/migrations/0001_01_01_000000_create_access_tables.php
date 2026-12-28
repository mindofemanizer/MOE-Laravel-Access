<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('access_permissions')) {
            Schema::create('access_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->string('description')->nullable();
                $table->timestamps();

                $table->unique(['name', 'guard_name']);
            });
        }

        if (! Schema::hasTable('access_roles')) {
            Schema::create('access_roles', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->string('description')->nullable();
                $table->timestamps();

                $table->unique(['name', 'guard_name']);
            });
        }

        if (! Schema::hasTable('access_role_has_permissions')) {
            Schema::create('access_role_has_permissions', function (Blueprint $table) {
                $table->foreignId('permission_id')
                    ->constrained('access_permissions')
                    ->cascadeOnDelete();
                $table->foreignId('role_id')
                    ->constrained('access_roles')
                    ->cascadeOnDelete();

                $table->primary(['permission_id', 'role_id']);
            });
        }

        // Pivot polimorfik. model_id bertipe string agar mendukung PK bigint
        // maupun ULID/UUID (ekosistem MOE memakai ULID untuk users).
        if (! Schema::hasTable('access_model_has_roles')) {
            Schema::create('access_model_has_roles', function (Blueprint $table) {
                $table->foreignId('role_id')
                    ->constrained('access_roles')
                    ->cascadeOnDelete();
                $table->string('model_type');
                $table->string('model_id');

                $table->index(['model_id', 'model_type'], 'access_model_has_roles_model_index');
                $table->primary(['role_id', 'model_id', 'model_type'], 'access_model_has_roles_primary');
            });
        }

        if (! Schema::hasTable('access_model_has_permissions')) {
            Schema::create('access_model_has_permissions', function (Blueprint $table) {
                $table->foreignId('permission_id')
                    ->constrained('access_permissions')
                    ->cascadeOnDelete();
                $table->string('model_type');
                $table->string('model_id');

                $table->index(['model_id', 'model_type'], 'access_model_has_permissions_model_index');
                $table->primary(['permission_id', 'model_id', 'model_type'], 'access_model_has_permissions_primary');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('access_model_has_permissions');
        Schema::dropIfExists('access_model_has_roles');
        Schema::dropIfExists('access_role_has_permissions');
        Schema::dropIfExists('access_roles');
        Schema::dropIfExists('access_permissions');
    }
};
