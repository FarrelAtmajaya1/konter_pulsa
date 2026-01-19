<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ElectricityTransaction;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function pulsa(Request $request, $id)
    {
        // Ambil transaksi (tabel transactions) untuk struk pulsa/data berdasarkan ID.
        // Tujuan utama filter:
        // 1) Pastikan transaksi itu ada (id cocok)
        // 2) Pastikan transaksi milik kasir yang sedang login (user_id = user login)
        // 3) Pastikan transaksi ini memang jenis pulsa/data (bukan e-wallet)
        // 4) Ambil relasi yang dibutuhkan untuk tampilan struk (user, produk, provider)
        $trx = Transaction::query()
            // with(...) = eager loading agar data relasi langsung ikut terbawa:
            // - user             : data kasir (nama, dll)
            // - product.provider : data produk + providernya
            ->with(['user', 'product.provider'])
            // Filter transaksi berdasarkan id dari parameter URL
            ->where('id', $id)
            // Pastikan kasir hanya bisa cetak struk transaksinya sendiri
            ->where('user_id', $request->user()->id)
            // Pastikan transaksi ini adalah pulsa/data (menghindari akses ke transaksi lain)
            ->whereHas('product', fn($q) => $q->whereIn('type', ['pulsa', 'data']))
            // Ambil 1 data; kalau tidak ada, otomatis 404
            ->firstOrFail();

        // Tampilkan view struk pulsa dengan data transaksi $trx
        return view('kasir.struk.pulsa', compact('trx'));
    }

    public function ewallet(Request $request, $id)
    {
        // Ambil transaksi (tabel transactions) untuk struk e-wallet berdasarkan ID.
        // Polanya sama seperti pulsa, bedanya:
        // - filter product.type = e_wallet
        // - relasi tambahan eWalletTransaction.provider (detail e-wallet + provider)
        $trx = Transaction::query()
            // Relasi yang diperlukan untuk struk e-wallet:
            // - user
            // - product.provider
            // - eWalletTransaction.provider (detail transaksi e-wallet: recipient, provider, dsb)
            ->with(['user', 'product.provider', 'eWalletTransaction.provider'])
            ->where('id', $id)
            // Kasir hanya bisa cetak struk transaksi miliknya sendiri
            ->where('user_id', $request->user()->id)
            // Pastikan memang transaksi e_wallet
            ->whereHas('product', fn($q) => $q->where('type', 'e_wallet'))
            ->firstOrFail();

        // Tampilkan view struk e-wallet dengan data transaksi $trx
        return view('kasir.struk.ewallet', compact('trx'));
    }

    public function listrik(Request $request, $id)
    {
        // Untuk listrik, transaksinya ada di tabel/model terpisah: ElectricityTransaction
        // Jadi query-nya langsung ke ElectricityTransaction
        //
        // Tujuan filter:
        // - id cocok
        // - user_id = kasir yang login (supaya tidak bisa lihat struk kasir lain)
        // - ambil relasi user agar struk bisa tampilkan data kasir
        $trx = ElectricityTransaction::query()
            // with(['user']) = ambil data user/kasir yang membuat transaksi listrik
            ->with(['user'])
            ->where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        // Tampilkan view struk listrik dengan data transaksi $trx
        return view('kasir.struk.listrik', compact('trx'));
    }
}
