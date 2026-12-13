<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('page_id')->nullable()->constrained()->nullOnDelete();
            $table->string('plan_type', 40);
            $table->unsignedBigInteger('amount');
            $table->string('payment_status', 20)->default('pending');
            $table->string('payment_gateway', 32)->default('midtrans');
            $table->string('payment_gateway_ref', 120)->nullable()->unique();
            $table->timestamp('paid_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'payment_status', 'created_at'], 'transactions_user_status_created_idx');
            $table->index(['payment_status', 'paid_at'], 'transactions_status_paid_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
