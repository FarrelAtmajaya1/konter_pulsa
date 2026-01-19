<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('konter_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('type', ['pulsa', 'data', 'e_wallet']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konter_providers');
    }
};