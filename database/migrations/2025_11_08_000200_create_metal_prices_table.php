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
        Schema::create('metal_prices', function (Blueprint $table) {
            $table->id();
            $table->string('metal', 10);
            $table->string('currency', 3);
            $table->decimal('price_per_ounce', 15, 6);
            $table->decimal('price_per_gram', 15, 6);
            $table->timestamp('fetched_at')->nullable();
            $table->timestamps();

            $table->unique(['metal', 'currency']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('metal_prices');
    }
};
