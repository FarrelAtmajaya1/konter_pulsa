<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konter_e_wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('provider_id');
            $table->string('recipient', 100);
            $table->integer('amount');
            $table->enum('status', ['success', 'pending', 'failed']);
            $table->timestamps();

            $table->foreign('transaction_id')->references('id')->on('konter_transactions');
            $table->foreign('provider_id')->references('id')->on('konter_providers');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konter_e_wallet_transactions');
    }
};