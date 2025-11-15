<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE `cryptos` MODIFY `price_change_percentage_1h` DECIMAL(18,8) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `price_change_percentage_7d` DECIMAL(18,8) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `ath_change_percentage` DECIMAL(18,8) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `atl_change_percentage` DECIMAL(18,8) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('ALTER TABLE `cryptos` MODIFY `price_change_percentage_1h` DECIMAL(10,4) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `price_change_percentage_7d` DECIMAL(10,4) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `ath_change_percentage` DECIMAL(10,4) NULL');
        DB::statement('ALTER TABLE `cryptos` MODIFY `atl_change_percentage` DECIMAL(10,4) NULL');
    }
};
