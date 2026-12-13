<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->string('submission_type', 32);
            $table->string('sender_name', 100);
            $table->string('sender_contact', 60)->nullable();
            $table->string('attendance_status', 20)->nullable();
            $table->unsignedTinyInteger('guest_count')->nullable();
            $table->text('message')->nullable();
            $table->json('meta')->nullable();
            $table->char('ip_hash', 64)->nullable();
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->index(['page_id', 'submission_type', 'is_approved', 'created_at'], 'submissions_page_type_approved_created_idx');
            $table->index(['page_id', 'ip_hash', 'created_at'], 'submissions_page_ip_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_submissions');
    }
};
