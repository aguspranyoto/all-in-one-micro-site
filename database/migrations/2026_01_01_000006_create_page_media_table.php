<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $table->string('disk_path', 255)->unique();
            $table->string('mime_type', 64);
            $table->unsignedInteger('size_bytes');
            $table->timestamp('created_at')->useCurrent();

            $table->index(['user_id', 'page_id'], 'page_media_user_page_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_media');
    }
};
