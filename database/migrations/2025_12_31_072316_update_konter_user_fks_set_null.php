<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aman untuk test sqlite (skip)
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        /**
         * 1) WALLET: kalau user dihapus, wallet ikut terhapus (lebih bersih)
         */
        Schema::table('konter_wallets', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        // bikin user_id nullable? tidak wajib kalau cascade, tapi aman konsisten
        DB::statement("ALTER TABLE konter_wallets MODIFY user_id BIGINT UNSIGNED NULL");

        Schema::table('konter_wallets', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->cascadeOnDelete();
        });

        /**
         * 2) TRANSAKSI PULSA/DATA/EWALLET (konter_transactions): SET NULL biar history aman
         */
        Schema::table('konter_transactions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        DB::statement("ALTER TABLE konter_transactions MODIFY user_id BIGINT UNSIGNED NULL");

        Schema::table('konter_transactions', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->nullOnDelete(); // ON DELETE SET NULL
        });

        /**
         * 3) TRANSAKSI LISTRIK (konter_electricity_transactions): SET NULL biar history aman
         */
        Schema::table('konter_electricity_transactions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        DB::statement("ALTER TABLE konter_electricity_transactions MODIFY user_id BIGINT UNSIGNED NULL");

        Schema::table('konter_electricity_transactions', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }
    }
};
