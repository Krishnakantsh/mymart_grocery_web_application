<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('user_rewards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')->constrained()->onDelete('cascade');

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->foreignId('reward_id')->constrained()->onDelete('cascade');

            $table->foreignId('product_id')->nullable()->constrained()->onDelete('cascade');

            $table->enum('status', ['pending', 'claimed', 'expired'])->default('pending');

            $table->timestamp('claimed_at')->nullable();

            $table->boolean('is_reveal')->default(0);

            $table->timestamp('expired_at')->nullable();

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('user_rewards');
    }
};
