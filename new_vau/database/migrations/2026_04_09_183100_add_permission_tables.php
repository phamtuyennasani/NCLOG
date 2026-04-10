<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Thêm guard_name vào bảng roles
        if (!Schema::hasColumn('roles', 'guard_name')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->string('guard_name', 50)->default('web')->after('name');
            });
            DB::table('roles')->update(['guard_name' => 'web']);
        }

        // 2. Thêm guard_name vào bảng permissions
        if (!Schema::hasColumn('permissions', 'guard_name')) {
            Schema::table('permissions', function (Blueprint $table) {
                $table->string('guard_name', 50)->default('web')->after('name');
            });
            DB::table('permissions')->update(['guard_name' => 'web']);
        }

        // 3. user_has_roles → morph table
        if (Schema::hasTable('user_has_roles') && !Schema::hasColumn('user_has_roles', 'model_type')) {
            DB::statement('ALTER TABLE `table_user_has_roles` DROP FOREIGN KEY user_has_roles_role_id_foreign');

            Schema::table('user_has_roles', function (Blueprint $table) {
                $table->renameColumn('user_id', 'model_id');
                $table->string('model_type', 100)->default('App\\Models\\User')->after('model_id');
                $table->index(['model_id', 'model_type']);
                $table->dropPrimary();
                $table->primary(['role_id', 'model_id', 'model_type']);
                $table->foreign('role_id')->references('id')->on('roles')->cascadeOnDelete();
            });
        }

        // 4. user_has_permissions → morph table
        if (Schema::hasTable('user_has_permissions') && !Schema::hasColumn('user_has_permissions', 'model_type')) {
            DB::statement('ALTER TABLE `table_user_has_permissions` DROP FOREIGN KEY user_has_permissions_permission_id_foreign');

            Schema::table('user_has_permissions', function (Blueprint $table) {
                $table->renameColumn('user_id', 'model_id');
                $table->string('model_type', 100)->default('App\\Models\\User')->after('model_id');
                $table->index(['model_id', 'model_type']);
                $table->dropPrimary();
                $table->primary(['permission_id', 'model_id', 'model_type']);
                $table->foreign('permission_id')->references('id')->on('permissions')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('user_has_roles', 'model_type')) {
            DB::statement('ALTER TABLE `table_user_has_roles` DROP FOREIGN KEY user_has_roles_role_id_foreign');
            Schema::table('user_has_roles', function (Blueprint $table) {
                $table->dropIndex(['model_id', 'model_type']);
                $table->dropColumn('model_type');
                $table->renameColumn('model_id', 'user_id');
                $table->primary(['role_id', 'user_id']);
                $table->foreign('role_id')->references('id')->on('roles');
            });
        }

        if (Schema::hasColumn('user_has_permissions', 'model_type')) {
            DB::statement('ALTER TABLE `table_user_has_permissions` DROP FOREIGN KEY user_has_permissions_permission_id_foreign');
            Schema::table('user_has_permissions', function (Blueprint $table) {
                $table->dropIndex(['model_id', 'model_type']);
                $table->dropColumn('model_type');
                $table->renameColumn('model_id', 'user_id');
                $table->primary(['permission_id', 'user_id']);
                $table->foreign('permission_id')->references('id')->on('permissions');
            });
        }
    }
};