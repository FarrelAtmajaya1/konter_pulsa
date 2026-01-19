<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EWalletTransactionController extends Controller
{
    public function index(Request $request)
    {
        // Ambil input filter dari query string (URL):
        // q      : keyword umum (kode transaksi / no hp / recipient ewallet)
        // status : status transaksi (success/pending/failed)
        // from   : tanggal mulai
        // to     : tanggal akhir
        // kasir  : nama kasir (nama user yang membuat transaksi)
        $q = trim((string) $request->get('q', ''));
        $status = (string) $request->get('status', '');
        $from = $request->get('from');
        $to = $request->get('to');
        $kasir = trim((string) $request->get('kasir', ''));

        // Query transaksi untuk produk tipe e_wallet
        $items = Transaction::query()
            // with(...) = eager loading relasi agar di view tidak terjadi query berulang-ulang (N+1 problem)
            // - user                         : info kasir/pembuat transaksi
            // - product.provider             : provider dari produk
            // - eWalletTransaction.provider  : provider dari detail transaksi e-wallet (jika ada)
            ->with(['user', 'product.provider', 'eWalletTransaction.provider'])

            // whereHas('product', ...) = hanya ambil transaksi yang product-nya bertipe e_wallet
            ->whereHas('product', fn($p) => $p->where('type', 'e_wallet'))

            // when($status, ...) = filter status hanya jika status diisi (tidak kosong)
            ->when($status, fn($qq) => $qq->where('status', $status))

            // Filter tanggal mulai hanya jika from diisi
            ->when($from, fn($qq) => $qq->whereDate('created_at', '>=', $from))

            // Filter tanggal akhir hanya jika to diisi
            ->when($to, fn($qq) => $qq->whereDate('created_at', '<=', $to))

            // Filter berdasarkan nama kasir (nama user)
            // whereHas('user', ...) artinya: cari transaksi yang user-nya punya name LIKE %kasir%
            ->when($kasir, function ($qq) use ($kasir) {
                $qq->whereHas('user', fn($u) => $u->where('name', 'like', "%{$kasir}%"));
            })

            // Filter keyword umum (q) jika diisi
            // Di sini keyword dicari ke beberapa tempat:
            // - transaction_code
            // - customer_phone
            // - recipient pada tabel eWalletTransaction (relasi)
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('transaction_code', 'like', "%{$q}%")
                      ->orWhere('customer_phone', 'like', "%{$q}%")
                      ->orWhereHas('eWalletTransaction', fn($ew) => $ew->where('recipient', 'like', "%{$q}%"));
                });
            })

            // latest() = urutkan data terbaru dulu (biasanya berdasarkan created_at)
            ->latest()

            // paginate(15) = tampilkan 15 data per halaman
            ->paginate(15)

            // withQueryString() = saat pindah halaman pagination,
            // filter yang sudah dipilih tetap ikut terbawa (q/status/from/to/kasir tidak hilang)
            ->withQueryString();

        // Kirim ke view admin.transaksi.ewallet.index
        return view('admin.transaksi.ewallet.index', compact('items'));
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi input:
        // - status wajib dan hanya boleh success/pending/failed
        // - note opsional (boleh kosong), maksimal 255 karakter
        $data = $request->validate([
            'status' => ['required', 'in:success,pending,failed'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            // DB::transaction(...) memastikan semua perubahan di dalamnya:
            // - sukses semua, atau
            // - kalau ada error, semuanya dibatalkan (rollback)
            // Ini penting agar stok & status tidak jadi "setengah berubah"
            DB::transaction(function () use ($request, $id, $data) {

                // Ambil transaksi e-wallet berdasarkan id, sekaligus relasi product & eWalletTransaction
                // lockForUpdate() mengunci baris data ini selama transaksi berjalan,
                // agar tidak bentrok jika ada admin lain update status di waktu yang sama
                $trx = Transaction::with(['product', 'eWalletTransaction'])
                    ->lockForUpdate()
                    ->where('id', $id)

                    // Pastikan yang di-update benar-benar transaksi product type e_wallet
                    // (biar tidak bisa salah update transaksi jenis lain)
                    ->whereHas('product', fn($p) => $p->where('type', 'e_wallet'))
                    ->firstOrFail();

                // Simpan status lama dan status baru (untuk log audit)
                $old = $trx->status;
                $new = $data['status'];

                // Ambil data detail e-wallet transaction (relasi)
                $ew = $trx->eWalletTransaction;

                // Jika detail e-wallet tidak ada, hentikan dengan error 422 (data tidak valid)
                if (! $ew) abort(422, 'Data e-wallet transaction tidak ditemukan.');

                // Aturan stok:
                // Jika status diubah menjadi SUCCESS dari status selain success,
                // maka stok produk harus dikurangi 1.
                // Tujuannya: stok hanya berkurang saat transaksi benar-benar dianggap berhasil.
                if ($new === 'success' && $old !== 'success') {

                    // Kunci juga produk agar pengurangan stok aman dari race-condition
                    $product = Product::lockForUpdate()->findOrFail($trx->product_id);

                    // Kalau stok habis, tidak boleh set SUCCESS
                    if ($product->stock <= 0) abort(422, 'Stok habis. Tidak bisa set SUCCESS.');

                    // Kurangi stok 1
                    $product->stock -= 1;
                    $product->save();
                }

                // Update status di tabel transactions
                $trx->status = $new;
                $trx->save();

                // Update status juga di tabel e_wallet_transactions (relasi)
                // (biar konsisten antara tabel utama dan detail)
                $ew->status = $new;
                $ew->save();

                // Simpan audit log ke laravel.log.
                // Ini nantinya dibaca oleh AuditLogController (yang kamu buat sebelumnya).
                Log::info('status_update', [
                    'trx_type' => 'e_wallet',                 // jenis transaksi
                    'trx_id' => $trx->id,                     // id transaksi
                    'trx_code' => $trx->transaction_code,     // kode transaksi
                    'owner_user_id' => $trx->user_id,         // kasir/pemilik transaksi (yang membuat)
                    'actor_id' => $request->user()->id,       // siapa yang mengubah status (admin yg login)
                    'actor_role' => $request->user()->role,   // role actor
                    'old_status' => $old,                     // status sebelumnya
                    'new_status' => $new,                     // status sesudahnya
                    'note' => $data['note'] ?? null,          // catatan opsional dari admin
                    'ip' => $request->ip(),                   // IP pengakses (untuk jejak audit)
                ]);
            });
        } catch (\Throwable $e) {
            // Jika terjadi error apa pun, tampilkan pesan error ke halaman sebelumnya
            // (DB::transaction otomatis rollback kalau error terjadi di dalam)
            return back()->with('error', $e->getMessage());
        }

        // Jika sukses, kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Status e-wallet berhasil diubah.');
    }
}