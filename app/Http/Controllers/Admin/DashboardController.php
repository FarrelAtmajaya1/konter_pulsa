<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\ElectricityTransaction;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil tanggal hari ini dalam format YYYY-MM-DD (contoh: 2026-01-01)
        // Ini dipakai untuk filter "data transaksi hari ini"
        $today = now()->toDateString();

        // Rentang waktu 7 hari terakhir:
        // - start: 6 hari yang lalu, jam 00:00:00 (awal hari)
        // - end  : hari ini, jam 23:59:59 (akhir hari)
        // Jadi totalnya 7 hari (hari ini + 6 hari sebelumnya)
        $start = now()->subDays(6)->startOfDay();
        $end   = now()->endOfDay();

        // ===== KPI TODAY =====
        // Bagian ini menghitung "ringkasan cepat" (KPI) khusus hari ini.
        // KPI yang dihitung:
        // - jumlah transaksi sukses (count)
        // - total omzet (sum nominal)
        // untuk 3 kategori: Pulsa/Data, E-Wallet, dan PLN/Listrik.

        // ===== PULSA/DATA HARI INI (COUNT) =====
        $pulsaTodayCount = Transaction::query()
            // Ambil transaksi yang dibuat hari ini (berdasarkan created_at)
            ->whereDate('created_at', $today)
            // Hanya transaksi yang sukses
            ->where('status', 'success')
            // Pastikan transaksi ini punya relasi product, dan product.type termasuk pulsa atau data
            // whereHas artinya: hanya ambil transaksi yang "punya product" dan memenuhi kondisi ini
            ->whereHas('product', fn($q) => $q->whereIn('type', ['pulsa', 'data']))
            // Hitung jumlah baris transaksi (berapa transaksi)
            ->count();

        // ===== PULSA/DATA HARI INI (OMZET) =====
        $pulsaTodayOmzet = (int) Transaction::query()
            ->whereDate('created_at', $today)
            ->where('status', 'success')
            ->whereHas('product', fn($q) => $q->whereIn('type', ['pulsa', 'data']))
            // Sum(amount) = jumlahkan nominal transaksi di kolom amount
            // (int) untuk memastikan hasilnya jadi angka bulat (bukan float/string)
            ->sum('amount');

        // ===== E-WALLET HARI INI (COUNT) =====
        $ewalletTodayCount = Transaction::query()
            ->whereDate('created_at', $today)
            ->where('status', 'success')
            // Di sini khusus product.type = e_wallet
            ->whereHas('product', fn($q) => $q->where('type', 'e_wallet'))
            ->count();

        // ===== E-WALLET HARI INI (OMZET) =====
        $ewalletTodayOmzet = (int) Transaction::query()
            ->whereDate('created_at', $today)
            ->where('status', 'success')
            ->whereHas('product', fn($q) => $q->where('type', 'e_wallet'))
            ->sum('amount');

        // ===== PLN/LISTRIK HARI INI (COUNT) =====
        // Untuk PLN memakai model ElectricityTransaction (tabel terpisah dari Transaction)
        $plnTodayCount = ElectricityTransaction::query()
            ->whereDate('created_at', $today)
            ->where('status', 'success')
            ->count();

        // ===== PLN/LISTRIK HARI INI (OMZET) =====
        // Di model listrik kolom total uangnya adalah total_amount (bukan amount)
        $plnTodayOmzet = (int) ElectricityTransaction::query()
            ->whereDate('created_at', $today)
            ->where('status', 'success')
            ->sum('total_amount');

        // Total KPI hari ini (gabungan semua kategori)
        $totalTodayCount = $pulsaTodayCount + $ewalletTodayCount + $plnTodayCount;
        $totalTodayOmzet = $pulsaTodayOmzet + $ewalletTodayOmzet + $plnTodayOmzet;

        // ===== DAILY 7 DAYS =====
        // Bagian ini membuat data rekap harian selama 7 hari terakhir.
        // Output akhirnya adalah array $dailyRows yang berisi data per tanggal:
        // - count & omzet pulsa
        // - count & omzet ewallet
        // - count & omzet pln
        // - total count & total omzet

        // ===== REKAP PULSA/DATA 7 HARI (GROUP BY TANGGAL) =====
        $pulsaDaily = Transaction::query()
            // selectRaw dipakai untuk memilih kolom hasil perhitungan SQL langsung:
            // - d = tanggal dari created_at
            // - c = jumlah transaksi per tanggal
            // - s = total omzet per tanggal
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c, SUM(amount) as s')
            // Hanya data dalam rentang 7 hari terakhir
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'success')
            ->whereHas('product', fn($q) => $q->whereIn('type', ['pulsa', 'data']))
            // groupBy('d') artinya: dikelompokkan berdasarkan tanggal
            ->groupBy('d')
            ->get()
            // keyBy('d') artinya: hasil collection diubah jadi map dengan key = tanggal
            // jadi nanti bisa akses cepat: $pulsaDaily['2026-01-01']
            ->keyBy('d');

        // ===== REKAP E-WALLET 7 HARI =====
        $ewalletDaily = Transaction::query()
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c, SUM(amount) as s')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'success')
            ->whereHas('product', fn($q) => $q->where('type', 'e_wallet'))
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        // ===== REKAP PLN/LISTRIK 7 HARI =====
        $plnDaily = ElectricityTransaction::query()
            // Kolom total uang untuk listrik adalah total_amount
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c, SUM(total_amount) as s')
            ->whereBetween('created_at', [$start, $end])
            ->where('status', 'success')
            ->groupBy('d')
            ->get()
            ->keyBy('d');

        // $dailyRows = array final untuk ditampilkan di dashboard (tabel/grafik)
        $dailyRows = [];

        // Loop 7 hari: dari $start sampai 6 hari setelahnya
        for ($i = 0; $i < 7; $i++) {
            // Buat string tanggal untuk hari ke-i (YYYY-MM-DD)
            // copy() penting agar $start tidak berubah permanen saat addDays()
            $d = $start->copy()->addDays($i)->toDateString();

            // Ambil data pulsa untuk tanggal $d dari map $pulsaDaily.
            // Jika tidak ada data hari itu, default 0.
            $pC = (int) ($pulsaDaily[$d]->c ?? 0); // pulsa count
            $pS = (int) ($pulsaDaily[$d]->s ?? 0); // pulsa omzet

            // Ambil data e-wallet untuk tanggal $d
            $eC = (int) ($ewalletDaily[$d]->c ?? 0); // ewallet count
            $eS = (int) ($ewalletDaily[$d]->s ?? 0); // ewallet omzet

            // Ambil data PLN untuk tanggal $d
            $lC = (int) ($plnDaily[$d]->c ?? 0); // pln count
            $lS = (int) ($plnDaily[$d]->s ?? 0); // pln omzet

            // Susun satu baris rekap untuk tanggal ini
            $dailyRows[] = [
                'date' => $d,

                // Pulsa/Data
                'pulsa_count' => $pC,
                'pulsa_omzet' => $pS,

                // E-wallet
                'ewallet_count' => $eC,
                'ewallet_omzet' => $eS,

                // PLN/Listrik
                'pln_count' => $lC,
                'pln_omzet' => $lS,

                // Total semua kategori (jumlah transaksi & omzet)
                'total_count' => $pC + $eC + $lC,
                'total_omzet' => $pS + $eS + $lS,
            ];
        }

        // Kirim semua data KPI dan rekap harian ke view admin.dashboard
        // compact(...) akan membuat array variabel untuk view dengan nama yang sama
        return view('admin.dashboard', compact(
            'pulsaTodayCount',
            'pulsaTodayOmzet',
            'ewalletTodayCount',
            'ewalletTodayOmzet',
            'plnTodayCount',
            'plnTodayOmzet',
            'totalTodayCount',
            'totalTodayOmzet',
            'dailyRows'
        ));
    }
}