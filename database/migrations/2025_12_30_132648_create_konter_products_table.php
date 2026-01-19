<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konter_products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['pulsa', 'data', 'e_wallet']);
            $table->unsignedBigInteger('provider_id');
            $table->integer('nominal');
            $table->integer('price');
            $table->integer('modal');
            $table->integer('stock');
            $table->timestamps();

            $table->foreign('provider_id')->references('id')->on('konter_providers');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konter_products');
    }
};
