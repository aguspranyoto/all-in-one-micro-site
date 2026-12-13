<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id', 64)->nullable()->unique()->after('email_verified_at');
            $table->string('avatar', 255)->nullable()->after('google_id');
            $table->string('password')->nullable()->change();
            $table->string('role', 20)->default('user')->after('password');
            $table->unsignedInteger('reseller_credits')->default(0)->after('role');
            $table->boolean('is_suspended')->default(false)->after('reseller_credits');

            $table->index(['role', 'is_suspended'], 'users_role_suspended_idx');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_role_suspended_idx');
            $table->dropColumn(['google_id', 'avatar', 'role', 'reseller_credits', 'is_suspended']);
            $table->string('password')->nullable(false)->change();
        });
    }
};
