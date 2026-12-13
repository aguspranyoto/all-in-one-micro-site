<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('slug', 100)->unique();
            $table->string('type', 32);
            $table->string('theme', 64);
            $table->string('plan_tier', 32)->default('free');
            $table->string('title', 160);
            $table->string('meta_description', 320)->nullable();
            $table->string('og_image', 255)->nullable();
            $table->json('payload');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_indexable')->default(true);
            $table->boolean('is_suspended')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'is_active', 'updated_at'], 'pages_user_active_updated_idx');
            $table->index(['is_active', 'is_suspended', 'is_indexable', 'expires_at'], 'pages_sitemap_idx');
            $table->index(['type', 'is_active', 'created_at'], 'pages_type_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
