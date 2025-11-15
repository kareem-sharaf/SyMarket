<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->decimal('open', 18, 6)->nullable()->after('price');
            $table->decimal('high', 18, 6)->nullable()->after('open');
            $table->decimal('low', 18, 6)->nullable()->after('high');
            $table->decimal('previous_close', 18, 6)->nullable()->after('low');
            $table->decimal('change', 18, 6)->nullable()->after('previous_close');
            $table->unsignedBigInteger('volume')->nullable()->after('change');
            $table->date('latest_trading_day')->nullable()->after('volume');
            $table->decimal('market_cap', 22, 2)->nullable()->after('latest_trading_day');
            $table->decimal('pe_ratio', 12, 4)->nullable()->after('market_cap');
            $table->decimal('peg_ratio', 12, 4)->nullable()->after('pe_ratio');
            $table->decimal('dividend_yield', 12, 4)->nullable()->after('peg_ratio');
            $table->decimal('profit_margin', 12, 4)->nullable()->after('dividend_yield');
            $table->decimal('eps', 12, 4)->nullable()->after('profit_margin');
            $table->decimal('beta', 12, 4)->nullable()->after('eps');
            $table->string('sector', 120)->nullable()->after('beta');
            $table->string('industry', 180)->nullable()->after('sector');
            $table->string('fiscal_year_end', 40)->nullable()->after('industry');
            $table->string('latest_quarter', 40)->nullable()->after('fiscal_year_end');
            $table->decimal('analyst_target_price', 18, 4)->nullable()->after('latest_quarter');
        });
    }

    public function down(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            $table->dropColumn([
                'open',
                'high',
                'low',
                'previous_close',
                'change',
                'volume',
                'latest_trading_day',
                'market_cap',
                'pe_ratio',
                'peg_ratio',
                'dividend_yield',
                'profit_margin',
                'eps',
                'beta',
                'sector',
                'industry',
                'fiscal_year_end',
                'latest_quarter',
                'analyst_target_price',
            ]);
        });
    }
};


