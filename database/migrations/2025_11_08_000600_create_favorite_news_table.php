<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create pivot table for user favorite news.
     * إنشاء جدول وسيط للأخبار المفضلة للمستخدمين.
     */
    public function up(): void
    {
        Schema::create('favorite_news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('news_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'news_id']);
        });
    }

    /**
     * Drop pivot table.
     * حذف الجدول الوسيط.
     */
    public function down(): void
    {
        Schema::dropIfExists('favorite_news');
    }
};
