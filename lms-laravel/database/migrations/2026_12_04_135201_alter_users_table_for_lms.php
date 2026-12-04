<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'identity_number')) {
                $table->string('identity_number', 30)->unique()->after('id');
            }

            if (Schema::hasColumn('users', 'email')) {
                $table->string('email', 150)->nullable()->change();
            } else {
                $table->string('email', 150)->nullable()->unique();
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 20)->default('STUDENT')->after('password');
            }

            if (!Schema::hasColumn('users', 'study_program')) {
                $table->string('study_program', 100)->nullable()->after('role');
            }

            if (!Schema::hasColumn('users', 'batch_year')) {
                $table->integer('batch_year')->nullable()->after('study_program');
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 20)->nullable()->after('batch_year');
            }

            if (!Schema::hasColumn('users', 'avatar_url')) {
                $table->string('avatar_url', 500)->nullable()->after('phone');
            }

            if (!Schema::hasColumn('users', 'must_change_password')) {
                $table->boolean('must_change_password')->default(true)->after('avatar_url');
            }

            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('must_change_password');
            }

            if (!Schema::hasColumn('users', 'failed_login_count')) {
                $table->unsignedInteger('failed_login_count')->default(0)->after('is_active');
            }

            if (!Schema::hasColumn('users', 'locked_until')) {
                $table->timestamp('locked_until')->nullable()->after('failed_login_count');
            }

            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('locked_until');
            }

            $table->index('role');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);
            $table->dropUnique(['identity_number']);

            $table->dropColumn([
                'identity_number',
                'role',
                'study_program',
                'batch_year',
                'phone',
                'avatar_url',
                'must_change_password',
                'is_active',
                'failed_login_count',
                'locked_until',
                'last_login_at',
            ]);
        });
    }
};