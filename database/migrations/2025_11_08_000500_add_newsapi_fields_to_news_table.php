<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add additional metadata fields required for NewsAPI integration.
     * إضافة الحقول الإضافية اللازمة لتكامل NewsAPI.
     */
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->string('author')->nullable()->after('title');
            $table->text('url')->nullable()->after('content');
            $table->string('url_hash', 64)->nullable()->after('url');
            $table->string('source_id')->nullable()->after('source');
            $table->string('category')->nullable()->after('source_id');
            $table->text('description')->nullable()->after('category');

            $table->index('category');
            $table->index('source');
            $table->unique('url_hash');
        });
    }

    /**
     * Reverse the migrations.
     * التراجع عن التغييرات.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropIndex(['source']);
            $table->dropUnique(['url_hash']);

            $table->dropColumn([
                'author',
                'url',
                'url_hash',
                'source_id',
                'category',
                'description',
            ]);
        });
    }
};
