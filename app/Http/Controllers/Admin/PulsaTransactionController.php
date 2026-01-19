<?php

namespace App\Http\Controllers\Admin;

use Throwable;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class PulsaTransactionController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input filter dari query string (URL):
        // q      : keyword pencarian (kode transaksi / no hp / nama kasir / nama produk / provider)
        // status : status transaksi (success/pending/failed)
        // date   : tanggal transaksi (filter 1 hari tertentu)
        $q = trim((string) $request->get('q'));
        $status = $request->get('status');
        $date = $request->get('date');

        // Query transaksi untuk produk tipe pulsa & data
        $items = Transaction::query()

            // with(...) = eager loading relasi agar view tidak memicu banyak query berulang:
            // - user             : kasir/pembuat transaksi
            // - product.provider : info produk dan providernya
            ->with(['user', 'product.provider'])

            // whereHas('product', ...) = hanya ambil transaksi yang product.type termasuk pulsa atau data
            ->whereHas('product', fn($qq) => $qq->whereIn('type', ['pulsa', 'data']))

            // Filter tanggal hanya jika date diisi
            // whereDate memastikan yang dibandingkan hanya tanggalnya (tanpa jam)
            ->when($date, fn($qq) => $qq->whereDate('created_at', $date))

            // Filter status hanya jika status diisi
            ->when($status, fn($qq) => $qq->where('status', $status))

            // Filter keyword q jika q tidak kosong:
            // Dicari di banyak tempat agar pencarian lebih fleksibel:
            // - transaction_code
            // - customer_phone
            // - nama user (kasir)
            // - nama product
            // - nama provider product
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('transaction_code', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('product', fn($p) => $p->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('product.provider', fn($pr) => $pr->where('name', 'like', "%{$q}%"));
                });
            })

            // latest() = urutkan dari transaksi terbaru dulu (created_at desc)
            ->latest()

            // paginate(20) = tampilkan 20 transaksi per halaman
            ->paginate(20)

            // withQueryString() = filter tetap ikut terbawa saat pindah halaman pagination
            ->withQueryString();

        // Kirim data ke view admin.transaksi.pulsa.index
        return view('admin.transaksi.pulsa.index', compact('items'));
    }


    public function updateStatus(Request $request, $id)
    {
        // Validasi input update status:
        // status wajib dan hanya boleh success/pending/failed
        $data = $request->validate([
            'status' => ['required', 'in:success,pending,failed'],
        ]);

        try {
            // DB::transaction memastikan operasi update status + stok berjalan aman:
            // - jika sukses: semua tersimpan
            // - jika ada error: dibatalkan semua (rollback)
            DB::transaction(function () use ($id, $data) {

                // Ambil transaksi + relasi product
                // lockForUpdate = mengunci baris transaksi saat update, supaya tidak bentrok dengan proses lain
                $trx = Transaction::with('product')->lockForUpdate()->findOrFail($id);

                // Aturan bisnis: SUCCESS tidak boleh dibatalkan
                // Jika transaksi sudah success, tidak boleh diubah jadi pending/failed
                if ($trx->status === 'success' && $data['status'] !== 'success') {
                    abort(422, 'Status SUCCESS tidak boleh diubah ke status lain.');
                }

                // Saat transisi ke success (dari selain success) → stok produk dikurangi 1
                // Tujuannya: stok hanya berkurang saat transaksi benar-benar dianggap berhasil
                if ($data['status'] === 'success' && $trx->status !== 'success') {

                    // Kunci juga data produk supaya pengurangan stok aman dari race-condition
                    $product = Product::lockForUpdate()->findOrFail($trx->product_id);

                    // Kalau stok habis, tidak boleh set success
                    if ($product->stock <= 0) {
                        abort(422, 'Stok produk habis. Tidak bisa set SUCCESS.');
                    }

                    // Kurangi stok 1 lalu simpan
                    $product->stock = $product->stock - 1;
                    $product->save();
                }

                // Update status transaksi sesuai input lalu simpan
                $trx->status = $data['status'];
                $trx->save();
            });
        } catch (Throwable $e) {
            // Jika terjadi error apa pun:
            // - transaksi DB akan rollback otomatis
            // - tampilkan pesan error ke user
            return back()->with('error', $e->getMessage());
        }

        // Jika tidak ada error, tampilkan pesan sukses
        return back()->with('success', 'Status transaksi berhasil diupdate.');
    }
}
