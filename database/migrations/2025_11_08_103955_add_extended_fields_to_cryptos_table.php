<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('cryptos', function (Blueprint $table) {
            $table->string('image_url')->nullable()->after('change_percent');
            $table->unsignedInteger('market_cap_rank')->nullable()->index()->after('image_url');
            $table->decimal('market_cap', 26, 2)->nullable()->after('market_cap_rank');
            $table->decimal('total_volume', 26, 2)->nullable()->after('market_cap');
            $table->decimal('circulating_supply', 26, 8)->nullable()->after('total_volume');
            $table->decimal('total_supply', 26, 8)->nullable()->after('circulating_supply');
            $table->decimal('max_supply', 26, 8)->nullable()->after('total_supply');
            $table->decimal('high_24h', 26, 8)->nullable()->after('max_supply');
            $table->decimal('low_24h', 26, 8)->nullable()->after('high_24h');
            $table->decimal('price_change_24h', 26, 8)->nullable()->after('low_24h');
            $table->decimal('price_change_percentage_1h', 10, 4)->nullable()->after('price_change_24h');
            $table->decimal('price_change_percentage_7d', 10, 4)->nullable()->after('price_change_percentage_1h');
            $table->decimal('ath', 26, 8)->nullable()->after('price_change_percentage_7d');
            $table->decimal('ath_change_percentage', 10, 4)->nullable()->after('ath');
            $table->timestamp('ath_date')->nullable()->after('ath_change_percentage');
            $table->decimal('atl', 26, 8)->nullable()->after('ath_date');
            $table->decimal('atl_change_percentage', 10, 4)->nullable()->after('atl');
            $table->timestamp('atl_date')->nullable()->after('atl_change_percentage');
            $table->timestamp('last_traded_at')->nullable()->after('atl_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cryptos', function (Blueprint $table) {
            $table->dropColumn([
                'image_url',
                'market_cap_rank',
                'market_cap',
                'total_volume',
                'circulating_supply',
                'total_supply',
                'max_supply',
                'high_24h',
                'low_24h',
                'price_change_24h',
                'price_change_percentage_1h',
                'price_change_percentage_7d',
                'ath',
                'ath_change_percentage',
                'ath_date',
                'atl',
                'atl_change_percentage',
                'atl_date',
                'last_traded_at',
            ]);
        });
    }
};
