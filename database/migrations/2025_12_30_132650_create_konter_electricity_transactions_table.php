<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konter_electricity_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('customer_id', 15);
            $table->string('meter_number', 20);
            $table->enum('type', ['prabayar', 'pascabayar']);
            $table->integer('nominal');
            $table->integer('admin_fee');
            $table->integer('total_amount');
            $table->enum('status', ['success', 'pending', 'failed']);
            $table->string('transaction_code', 50)->unique();
            $table->string('token', 100)->nullable();
            $table->string('pln_ref_id', 50)->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konter_electricity_transactions');
    }
};
