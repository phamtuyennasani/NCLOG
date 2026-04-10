<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // table_user đã tồn tại từ hệ thống cũ — chỉ thêm cột nếu chưa có
        // Laravel mặc định dùng 'users' nhưng hệ thống cũ dùng 'table_user'
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'name')) {
                    $table->string('name')->nullable()->after('id');
                }
                if (!Schema::hasColumn('users', 'email')) {
                    $table->string('email')->unique()->nullable()->after('name');
                }
                if (!Schema::hasColumn('users', 'email_verified_at')) {
                    $table->timestamp('email_verified_at')->nullable()->after('email');
                }
                if (!Schema::hasColumn('users', 'password')) {
                    $table->string('password')->nullable()->after('email_verified_at');
                }
                if (!Schema::hasColumn('users', 'remember_token')) {
                    $table->rememberToken()->after('password');
                }
            });
        }

        if (Schema::hasTable('password_reset_tokens')) {
            Schema::table('password_reset_tokens', function (Blueprint $table) {
                if (!Schema::hasColumn('password_reset_tokens', 'email')) {
                    $table->string('email')->primary()->after('id');
                }
                if (!Schema::hasColumn('password_reset_tokens', 'token')) {
                    $table->string('token')->after('email');
                }
                if (!Schema::hasColumn('password_reset_tokens', 'created_at')) {
                    $table->timestamp('created_at')->nullable()->after('token');
                }
            });
        }

        if (Schema::hasTable('sessions')) {
            Schema::table('sessions', function (Blueprint $table) {
                if (!Schema::hasColumn('sessions', 'id')) {
                    $table->string('id')->primary()->after('id');
                }
                if (!Schema::hasColumn('sessions', 'user_id')) {
                    $table->foreignId('user_id')->nullable()->index()->after('id');
                }
                if (!Schema::hasColumn('sessions', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('user_id');
                }
                if (!Schema::hasColumn('sessions', 'user_agent')) {
                    $table->text('user_agent')->nullable()->after('ip_address');
                }
                if (!Schema::hasColumn('sessions', 'payload')) {
                    $table->longText('payload')->after('user_agent');
                }
                if (!Schema::hasColumn('sessions', 'last_activity')) {
                    $table->integer('last_activity')->index()->after('payload');
                }
            });
        }
    }

    public function down(): void
    {
        // Không drop — bảng đã tồn tại từ hệ thống cũ
    }
};
