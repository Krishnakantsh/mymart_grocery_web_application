<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rewards', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['per', 'flat', 'points'])->default('points');
            $table->enum('category', ['coupon', 'cashback', 'offer'])->default('cashback');

            $table->string('title')->nullable();
            $table->string('coupon_code')->nullable();

            $table->string('image')->nullable();
            $table->text('description')->nullable();

            $table->integer('points_required')->nullable();

            $table->decimal('value', 10, 2)->nullable();
            $table->decimal('max_discount', 10, 2)->nullable();

            $table->decimal('min_order_amount', 10, 2)->nullable();

            $table->integer('usage_limit')->nullable();
            $table->integer('per_user_limit')->nullable()->default(1);

            $table->date('start_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->integer('sort_order')->default(0);

            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('rewards');
    }
};
