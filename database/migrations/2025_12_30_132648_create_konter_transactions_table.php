<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konter_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->string('customer_phone', 20);
            $table->integer('amount');

            $table->enum('status', ['success', 'pending', 'failed']);
            $table->string('transaction_code', 50)->unique();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
            $table->foreign('product_id')->references('id')->on('konter_products');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konter_transactions');
    }
};
