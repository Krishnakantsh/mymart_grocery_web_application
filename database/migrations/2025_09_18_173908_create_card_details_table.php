<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('card_details', function (Blueprint $table) {
            $table->id();
            $table->string('holder');
            $table->string('card_number');
            $table->tinyInteger('expiration_month');
            $table->smallInteger('expiration_year');
            $table->string('cvv');
            $table->decimal('amount', 10, 2)->default(0);
            $table->enum('status', ['active', 'blocked', 'inactive'])->default('inactive');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('card_details');
    }
};
