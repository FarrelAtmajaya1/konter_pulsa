<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    private function buildData(Request $request): array
    {
        // Ambil filter tanggal dari request:
        // - from default = 6 hari yang lalu (jadi total 7 hari termasuk hari ini)
        // - to   default = hari ini
        // Jadi kalau user tidak isi filter, otomatis tampil laporan 7 hari terakhir
        $from = $request->get('from', now()->subDays(6)->toDateString());
        $to   = $request->get('to', now()->toDateString());

        // Filter opsional: kasir berdasarkan nama (pencarian "like")
        // Contoh user isi: "budi" => nanti dicari nama yang mengandung "budi"
        $kasir = $request->get('kasir'); // nama kasir (like)

        // Ubah string tanggal menjadi Carbon dan set jamnya:
        // - startOfDay = 00:00:00 (awal hari)
        // - endOfDay   = 23:59:59 (akhir hari)
        // Supaya rentang tanggalnya mencakup seharian penuh
        $start = Carbon::parse($from)->startOfDay();
        $end   = Carbon::parse($to)->endOfDay();

        // Ambil nama tabel user dari model User (dinamis),
        // supaya kalau nama tabel user berubah, query ini tetap aman.
        $userTable = (new \App\Models\User)->getTable();

        // ===== Produk (pulsa/data/e_wallet) =====
        // Query ini mengambil rekap transaksi "produk" (bukan listrik),
        // yaitu transaksi yang ada di tabel konter_transactions (t)
        // lalu digabungkan dengan:
        // - konter_products (p)  : info produk (nama, type, modal, price, dll)
        // - konter_providers (pr): info provider
        // - tabel user (u)       : untuk filter kasir berdasarkan nama
        $productRows = DB::table('konter_transactions as t')
            ->join('konter_products as p', 'p.id', '=', 't.product_id')
            ->join('konter_providers as pr', 'pr.id', '=', 'p.provider_id')
            ->join($userTable . ' as u', 'u.id', '=', 't.user_id')

            // Ambil transaksi dalam rentang tanggal
            ->whereBetween('t.created_at', [$start, $end])

            // Hanya transaksi yang sukses
            ->where('t.status', 'success')

            // Kalau filter kasir diisi, cari berdasarkan nama user (like)
            ->when($kasir, fn($q) => $q->where('u.name', 'like', "%{$kasir}%"))

            // selectRaw dipakai untuk mengambil banyak kolom + agregasi SQL sekaligus:
            // - qty   : jumlah transaksi per produk
            // - omzet : total pemasukan (SUM(t.amount))
            // - profit: omzet - modal (SUM(t.amount - p.modal))
            ->selectRaw("
                p.id as product_id,
                p.name as product_name,
                p.type as product_type,
                p.nominal,
                p.price,
                p.modal,
                pr.name as provider_name,
                COUNT(*) as qty,
                SUM(t.amount) as omzet,
                SUM(t.amount - p.modal) as profit
            ")

            // groupBy supaya perhitungan COUNT/SUM dihitung per produk (bukan per transaksi)
            // Semua kolom non-agregat yang dipilih harus ikut dimasukkan ke groupBy
            ->groupBy('p.id', 'p.name', 'p.type', 'p.nominal', 'p.price', 'p.modal', 'pr.name')

            // Urutkan dari omzet terbesar dulu (produk paling laku/omzet terbesar di atas)
            ->orderByDesc('omzet')
            ->get();

        // $byType = rekap ringkas berdasarkan tipe produk saja (pulsa/data/e_wallet)
        // Jadi hasilnya per "p.type" bukan per produk detail.
        // Outputnya dipetakan jadi keyBy('type') agar mudah diakses:
        // contoh akses: $byType['pulsa']->qty, $byType['e_wallet']->omzet, dll
        $byType = DB::table('konter_transactions as t')
            ->join('konter_products as p', 'p.id', '=', 't.product_id')
            ->join($userTable . ' as u', 'u.id', '=', 't.user_id')
            ->whereBetween('t.created_at', [$start, $end])
            ->where('t.status', 'success')
            ->when($kasir, fn($q) => $q->where('u.name', 'like', "%{$kasir}%"))
            ->selectRaw("p.type, COUNT(*) as qty, SUM(t.amount) as omzet, SUM(t.amount - p.modal) as profit")
            ->groupBy('p.type')
            ->get()
            ->keyBy('type');

        // Total omzet & profit untuk semua produk (pulsa/data/e_wallet) berdasarkan hasil $productRows
        $produkOmzet = (int) $productRows->sum('omzet');
        $produkProfit = (int) $productRows->sum('profit');

        // ===== Listrik (PLN) =====
        // Query khusus transaksi listrik (tabel berbeda):
        // konter_electricity_transactions (e)
        // Join user untuk filter kasir berdasarkan nama.
        // Perhitungan:
        // - qty   : jumlah transaksi listrik sukses
        // - omzet : total_amount (jumlah pembayaran yang masuk)
        // - profit: admin_fee (anggap keuntungan dari admin fee)
        //
        // COALESCE dipakai agar jika hasil SUM null (tidak ada data),
        // maka dianggap 0 supaya tidak error saat di-cast ke int.
        $pln = DB::table('konter_electricity_transactions as e')
            ->join($userTable . ' as u', 'u.id', '=', 'e.user_id')
            ->whereBetween('e.created_at', [$start, $end])
            ->where('e.status', 'success')
            ->when($kasir, fn($q) => $q->where('u.name', 'like', "%{$kasir}%"))
            ->selectRaw("COUNT(*) as qty, COALESCE(SUM(e.total_amount),0) as omzet, COALESCE(SUM(e.admin_fee),0) as profit")
            // first() karena kita hanya butuh satu baris hasil agregat (bukan list)
            ->first();

        // Ambil hasil PLN, kalau null fallback 0
        $plnQty = (int) ($pln->qty ?? 0);
        $plnOmzet = (int) ($pln->omzet ?? 0);
        $plnProfit = (int) ($pln->profit ?? 0);

        // ===== Total =====
        // Total gabungan semua jenis transaksi:
        // - produk (pulsa/data/e_wallet)
        // - listrik (PLN)
        $totalOmzet = $produkOmzet + $plnOmzet;
        $totalProfit = $produkProfit + $plnProfit;

        // Return semua variabel yang dibutuhkan view dalam bentuk array
        // compact(...) otomatis membuat array dengan key sesuai nama variabel
        return compact(
            'from',
            'to',
            'kasir',
            'start',
            'end',
            'productRows',
            'byType',
            'produkOmzet',
            'produkProfit',
            'plnQty',
            'plnOmzet',
            'plnProfit',
            'totalOmzet',
            'totalProfit'
        );
    }

    public function index(Request $request)
    {
        // buildData() dipakai agar logika pengambilan data laporan tidak duplikat
        // (dipakai juga oleh fungsi pdf())
        $data = $this->buildData($request);

        // Tampilkan halaman laporan HTML (bukan PDF)
        return view('admin.laporan.index', $data);
    }

    public function pdf(Request $request)
    {
        // Ambil data yang sama persis seperti halaman laporan
        $data = $this->buildData($request);

        // Generate PDF memakai DomPDF(library PHP untuk bikin PDF dari HTML):
        // - loadView('admin.laporan.pdf', $data) => render Blade khusus PDF
        // - setPaper('A4', 'portrait') => ukuran kertas A4 posisi berdiri
        // - download(...) => langsung download file PDF dengan nama sesuai rentang tanggal
        return Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('A4', 'portrait')
            ->download('laporan-konter-' . $data['from'] . '-sd-' . $data['to'] . '.pdf');
    }
}
