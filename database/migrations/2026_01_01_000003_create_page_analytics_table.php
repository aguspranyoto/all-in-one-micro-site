<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('page_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('wa_clicks_count')->default(0);

            $table->unique(['page_id', 'date'], 'page_analytics_page_date_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('page_analytics');
    }
};
