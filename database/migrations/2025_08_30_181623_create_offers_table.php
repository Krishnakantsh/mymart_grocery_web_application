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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('slug')->nullable();
            $table->enum('offer_type', ['product', 'category', 'all'])->default('all');
            $table->decimal('offer_value', 10, 2)->nullable();
            $table->decimal('offer_percentage', 10, 2)->nullable();
            $table->date('start_date');
            $table->integer('max_count')->nullable();
            $table->string('coupon_code')->nullable();
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
