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
        Schema::create('delivery_settings', function (Blueprint $table) {
            $table->id();
            $table->decimal('base_charge', 10, 2)->default(40); // Default charge
            $table->decimal('free_delivery_min_amount', 10, 2)->default(500); // free delivery above ₹500
            $table->decimal('cod_extra_charge', 10, 2)->default(30); // COD extra charge
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_settings');
    }
};
