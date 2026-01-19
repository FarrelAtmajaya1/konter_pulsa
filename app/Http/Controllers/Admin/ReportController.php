<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter tanggal dari query string (URL):
        // - from default = 6 hari yang lalu (jadi total 7 hari termasuk hari ini)
        // - to   default = hari ini
        // Contoh URL: /admin/laporan?from=2025-12-01&to=2025-12-07
        $from = $request->query('from', now()->subDays(6)->toDateString());
        $to = $request->query('to', now()->toDateString());

        // Validasi input tanggal:
        // nullable artinya boleh kosong,
        // date artinya harus format tanggal yang valid jika diisi
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        // ===== OMZET PULSA =====
        // Menghitung total pemasukan (omzet) transaksi pulsa yang sukses pada rentang tanggal.
        // Query:
        // - konter_transactions = tabel transaksi produk (pulsa/data/e_wallet)
        // - join konter_products untuk mengetahui type produk
        // - filter status success
        // - filter product.type = pulsa
        // - filter tanggal dibuat (created_at) dari $from sampai $to (hanya bagian tanggalnya)
        $pulsaOmzet = (int) DB::table('konter_transactions')
            ->join('konter_products', 'konter_transactions.product_id', '=', 'konter_products.id')
            ->where('konter_transactions.status', 'success')
            ->where('konter_products.type', 'pulsa')
            // DB::raw('DATE(...)') dipakai agar yang dibandingkan hanya tanggalnya (tanpa jam)
            ->whereBetween(DB::raw('DATE(konter_transactions.created_at)'), [$from, $to])
            ->sum('konter_transactions.amount');

        // ===== OMZET PLN =====
        // Menghitung total pemasukan transaksi listrik (PLN) yang sukses pada rentang tanggal.
        // total_amount = total pembayaran listrik
        $plnOmzet = (int) DB::table('konter_electricity_transactions')
            ->where('status', 'success')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->sum('total_amount');

        // ===== PROFIT PULSA =====
        // Menghitung total keuntungan (profit) dari transaksi pulsa.
        // Rumus yang dipakai per transaksi:
        // (price - modal)
        // Lalu dijumlahkan untuk semua transaksi sukses pada rentang tanggal.
        //
        // Catatan penting:
        // - Query ini menjumlahkan "margin per produk", bukan amount transaksi.
        // - Jika setiap transaksi pulsa selalu 1 item, cara ini bisa dipakai sebagai profit total.
        $pulsaProfit = (int) DB::table('konter_transactions')
            ->join('konter_products', 'konter_transactions.product_id', '=', 'konter_products.id')
            ->where('konter_transactions.status', 'success')
            ->where('konter_products.type', 'pulsa')
            ->whereBetween(DB::raw('DATE(konter_transactions.created_at)'), [$from, $to])
            // sum(DB::raw(...)) agar bisa menjumlahkan hasil perhitungan SQL (price - modal)
            ->sum(DB::raw('(konter_products.price - konter_products.modal)'));

        // ===== PROFIT PLN =====
        // Profit transaksi listrik dihitung dari admin_fee (biaya admin dianggap keuntungan)
        $plnProfit = (int) DB::table('konter_electricity_transactions')
            ->where('status', 'success')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->sum('admin_fee');

        // Total profit gabungan pulsa + PLN
        $totalProfit = $pulsaProfit + $plnProfit;

        // ===== TOP 10 PULSA BERDASARKAN PROFIT =====
        // Mengambil 10 produk pulsa dengan profit terbesar selama rentang tanggal.
        // Tujuan: mengetahui produk pulsa mana yang paling menguntungkan.
        $topPulsa = DB::table('konter_transactions')
            ->join('konter_products', 'konter_transactions.product_id', '=', 'konter_products.id')
            ->join('konter_providers', 'konter_products.provider_id', '=', 'konter_providers.id')
            ->where('konter_transactions.status', 'success')
            ->where('konter_products.type', 'pulsa')
            ->whereBetween(DB::raw('DATE(konter_transactions.created_at)'), [$from, $to])

            // select kolom yang dibutuhkan untuk laporan ranking:
            // - nama produk
            // - nama provider
            // - qty     : jumlah transaksi produk tersebut
            // - omzet   : total amount transaksi produk tersebut
            // - profit  : total margin (price - modal) untuk semua transaksi produk tersebut
            ->select(
                'konter_products.name',
                'konter_providers.name as provider',
                DB::raw('COUNT(*) as qty'),
                DB::raw('SUM(konter_transactions.amount) as omzet'),
                DB::raw('SUM(konter_products.price - konter_products.modal) as profit')
            )

            // groupBy karena kita mengagregasi (COUNT/SUM) per produk
            ->groupBy('konter_products.id', 'konter_products.name', 'konter_providers.name')

            // Urutkan dari profit terbesar ke terkecil
            ->orderByDesc('profit')

            // Batasi hanya 10 data teratas
            ->limit(10)
            ->get();

        // Kirim semua hasil perhitungan ke view admin.laporan.index
        return view('admin.laporan.index', compact(
            'from',
            'to',
            'pulsaOmzet',
            'plnOmzet',
            'pulsaProfit',
            'plnProfit',
            'totalProfit',
            'topPulsa'
        ));
    }
}
