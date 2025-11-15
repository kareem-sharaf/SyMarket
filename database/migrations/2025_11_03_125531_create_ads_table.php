<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    /**
     * Run the migrations.
     * Create ads table for advertising system
     * إنشاء جدول ads لنظام الإعلانات
     */
    public function up(): void
    {
        Schema::create('ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('code'); // HTML/JS code for ad
            $table->string('position')->default('sidebar'); // sidebar, header, footer
            $table->boolean('active')->default(true);
            $table->integer('priority')->default(0); // Higher priority shows first
            $table->integer('views')->default(0);
            $table->integer('clicks')->default(0);
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->timestamps();

            $table->index(['active', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ads');
    }
};
