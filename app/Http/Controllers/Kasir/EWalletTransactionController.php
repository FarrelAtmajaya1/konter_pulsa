<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\EWalletTransaction;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EWalletTransactionController extends Controller
{
    public function index(Request $request)
    {
        // Filter opsional:
        // - date: menampilkan transaksi pada tanggal tertentu (YYYY-MM-DD)
        //   jika tidak diisi, default-nya transaksi "hari ini"
        $date = $request->get('date'); // optional

        // Keyword pencarian (kode transaksi / no HP / nama provider / recipient)
        $q = trim((string) $request->get('q'));

        // Query daftar transaksi e-wallet milik kasir yang sedang login
        $items = Transaction::query()

            // with(...) = eager loading relasi agar view tidak memicu query berulang:
            // - product.provider   : untuk menampilkan nama produk & provider
            // - eWalletTransaction : untuk menampilkan detail e-wallet (recipient, status, dll)
            ->with(['product.provider', 'eWalletTransaction'])

            // Pastikan kasir hanya melihat transaksinya sendiri
            ->where('user_id', $request->user()->id)

            // Hanya transaksi dengan product type e_wallet
            ->whereHas('product', fn($qq) => $qq->where('type', 'e_wallet'))

            // Filter tanggal:
            // - kalau date diisi => tampilkan transaksi pada tanggal tersebut
            // - kalau tidak => tampilkan transaksi hari ini
            ->when(
                $date,
                fn($qq) => $qq->whereDate('created_at', $date),
                fn($qq) => $qq->whereDate('created_at', now()->toDateString())
            )

            // Filter keyword q jika tidak kosong:
            // Pencarian dilakukan pada:
            // - transaction_code
            // - customer_phone
            // - nama provider (melalui relasi product.provider)
            // - recipient (melalui relasi eWalletTransaction)
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('transaction_code', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%")
                        ->orWhereHas('product.provider', fn($p) => $p->where('name', 'like', "%{$q}%"))
                        ->orWhereHas('eWalletTransaction', fn($e) => $e->where('recipient', 'like', "%{$q}%"));
                });
            })

            // Urutkan transaksi terbaru dulu
            ->latest()

            // Tampilkan 15 data per halaman
            ->paginate(15)

            // Agar filter date/q tetap terbawa saat pindah halaman pagination
            ->withQueryString();

        // Kirim ke view kasir.transaksi.ewallet.index
        return view('kasir.transaksi.ewallet.index', compact('items'));
    }


    public function create()
    {
        // Ambil daftar produk e-wallet untuk dropdown/daftar pilihan di form kasir
        // with('provider') agar nama provider bisa ditampilkan tanpa query tambahan
        // Diurutkan berdasarkan provider_id lalu nominal agar rapi saat ditampilkan
        $products = Product::with('provider')
            ->where('type', 'e_wallet')
            ->orderBy('provider_id')
            ->orderBy('nominal')
            ->get();

        // Kirim list produk ke view form create transaksi e-wallet
        return view('kasir.transaksi.ewallet.create', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi input form pembuatan transaksi e-wallet
        $data = $request->validate([
            // product_id wajib dan harus ada di tabel konter_products
            'product_id' => ['required', 'exists:konter_products,id'],

            // customer_phone = nomor tujuan e-wallet (wajib)
            'customer_phone' => ['required', 'string', 'max:20'],

            // recipient = nama penerima (wajib)
            'recipient' => ['required', 'string', 'max:100'],
        ]);

        try {
            // DB::transaction memastikan proses create transaksi berjalan aman
            DB::transaction(function () use ($request, $data) {

                // Ambil produk yang dipilih, sekaligus dikunci (lockForUpdate)
                // Tujuannya: kalau nanti ada proses stok, tidak bentrok dengan transaksi lain.
                $product = Product::lockForUpdate()->where('id', $data['product_id'])->firstOrFail();

                // Pastikan produk yang dipilih memang tipe e_wallet
                // (mencegah product_id palsu untuk tipe lain)
                if ($product->type !== 'e_wallet') {
                    abort(422, 'Produk bukan tipe e_wallet.');
                }

                // Buat kode transaksi unik:
                // Format: TRX-EWALLET-YYYYMMDD-ABCDE
                // do-while untuk memastikan tidak duplikat di database
                do {
                    $code = 'TRX-EWALLET-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
                } while (Transaction::where('transaction_code', $code)->exists());

                // Buat transaksi utama (tabel transactions)
                $trx = Transaction::create([
                    'user_id' => $request->user()->id,         // kasir yang membuat
                    'product_id' => $product->id,              // produk e-wallet
                    'customer_phone' => $data['customer_phone'],// nomor tujuan e-wallet
                    'amount' => $product->price,               // nominal bayar diambil dari harga produk
                    'status' => 'pending',                     // status awal pending
                    'transaction_code' => $code,               // kode transaksi unik
                ]);

                // Buat detail transaksi e-wallet (tabel e_wallet_transactions)
                // Menyimpan recipient, provider, amount, status, dan relasi ke transaksi utama
                EWalletTransaction::create([
                    'transaction_id' => $trx->id,
                    'provider_id' => $product->provider_id,
                    'recipient' => $data['recipient'],
                    'amount' => $product->price,
                    'status' => 'pending',
                ]);

                // Simpan audit log bahwa transaksi dibuat
                // Ini bisa ditampilkan di halaman audit log admin nantinya
                Log::info('trx_create', [
                    'trx_type' => 'e_wallet',
                    'trx_id' => $trx->id,
                    'trx_code' => $trx->transaction_code,
                    'owner_user_id' => $trx->user_id,
                    'actor_id' => $request->user()->id,
                    'actor_role' => $request->user()->role,
                    'amount' => $trx->amount,
                    'ip' => $request->ip(),
                ]);
            });
        } catch (\Throwable $e) {
            // Kalau error:
            // - kembali ke form
            // - input tetap ada (withInput)
            // - tampilkan pesan error
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Jika sukses, kembali ke list transaksi e-wallet kasir
        return redirect()->route('kasir.trx.ewallet.index')->with('success', 'Transaksi e-wallet dibuat (PENDING).');
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi input update status:
        // - status wajib: success/failed/pending
        // - note opsional sebagai catatan
        $data = $request->validate([
            'status' => ['required', 'in:success,failed,pending'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($request, $id, $data) {

                // Ambil transaksi + relasi product & detail eWalletTransaction
                // lockForUpdate agar aman dari update bersamaan
                // Pastikan transaksi:
                // - id sesuai
                // - milik kasir yang sedang login
                // - produk bertipe e_wallet
                $trx = Transaction::with(['product', 'eWalletTransaction'])
                    ->lockForUpdate()
                    ->where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->whereHas('product', fn($p) => $p->where('type', 'e_wallet'))
                    ->firstOrFail();

                // Aturan: kasir hanya boleh update transaksi yang masih pending
                if ($trx->status !== 'pending') {
                    abort(422, 'Kasir hanya boleh update transaksi yang masih PENDING.');
                }

                // Ambil detail e-wallet, jika tidak ada berarti data tidak lengkap
                $ew = $trx->eWalletTransaction;
                if (! $ew) abort(422, 'Data e-wallet tidak ditemukan.');

                // Simpan status lama dan status baru (untuk audit log)
                $old = $trx->status;
                $new = $data['status'];

                // Jika status baru SUCCESS:
                // - kurangi stok produk 1 (stok dianggap "terpakai" saat transaksi berhasil)
                if ($new === 'success') {
                    $product = Product::lockForUpdate()->findOrFail($trx->product_id);

                    // Kalau stok habis, tidak boleh set success
                    if ($product->stock <= 0) abort(422, 'Stok habis. Tidak bisa set SUCCESS.');

                    // Kurangi stok lalu simpan
                    $product->stock -= 1;
                    $product->save();
                }

                // Update status transaksi utama
                $trx->status = $new;
                $trx->save();

                // Update status transaksi detail e-wallet agar konsisten
                $ew->status = $new;
                $ew->save();

                // Simpan audit log perubahan status
                Log::info('status_update', [
                    'trx_type' => 'e_wallet',
                    'trx_id' => $trx->id,
                    'trx_code' => $trx->transaction_code,
                    'owner_user_id' => $trx->user_id,
                    'actor_id' => $request->user()->id,
                    'actor_role' => $request->user()->role,
                    'old_status' => $old,
                    'new_status' => $new,
                    'note' => $data['note'] ?? null,
                    'ip' => $request->ip(),
                ]);
            });
        } catch (\Throwable $e) {
            // Jika error, tampilkan pesan error
            return back()->with('error', $e->getMessage());
        }

        // Jika sukses, tampilkan pesan sukses
        return back()->with('success', 'Status e-wallet berhasil diubah.');
    }
}