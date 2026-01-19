<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PulsaTransactionController extends Controller
{
    /**
     * Catatan perbaikan:
     * - Pulsa module melayani: pulsa + data (sesuai kebutuhan “produk lain”)
     * - Kode transaksi aman dari race (dibuat di dalam transaction)
     * - Update status kasir: tetap hanya untuk transaksi miliknya + hanya jika masih pending
     * - Stok hanya dikurangi saat status berubah ke SUCCESS dan sebelumnya bukan success
     * - Validasi product_id: pastikan produk type pulsa/data
     */
    public function index(Request $request)
    {
        // Filter opsional:
        // - date: menampilkan transaksi pada tanggal tertentu (YYYY-MM-DD)
        //   jika tidak diisi, default menampilkan transaksi hari ini
        $date = $request->get('date'); // optional YYYY-MM-DD

        // Keyword pencarian (kode transaksi / no HP / nama produk / nominal / provider)
        $q = trim((string) $request->get('q'));

        // Query daftar transaksi pulsa/data milik kasir yang sedang login
        $items = Transaction::query()

            // with(['product.provider']) agar di view bisa tampilkan info produk + provider tanpa query tambahan
            ->with(['product.provider'])

            // Kasir hanya boleh melihat transaksi miliknya sendiri
            ->where('user_id', $request->user()->id)

            // Pastikan transaksi yang ditampilkan hanya untuk produk type pulsa atau data
            ->whereHas('product', fn($qq) => $qq->whereIn('type', ['pulsa', 'data']))

            // Filter tanggal:
            // - kalau date diisi => ambil transaksi pada tanggal itu
            // - kalau tidak => ambil transaksi hari ini
            ->when(
                $date,
                fn($qq) => $qq->whereDate('created_at', $date),
                fn($qq) => $qq->whereDate('created_at', now()->toDateString())
            )

            // Filter keyword q jika tidak kosong.
            // Pencarian dilakukan di beberapa kolom agar fleksibel:
            // - transaction_code
            // - customer_phone
            // - product.name / product.nominal
            // - provider.name
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('transaction_code', 'like', "%{$q}%")
                        ->orWhere('customer_phone', 'like', "%{$q}%")
                        ->orWhereHas('product', function ($p) use ($q) {
                            $p->where('name', 'like', "%{$q}%")
                                ->orWhere('nominal', 'like', "%{$q}%");
                        })
                        ->orWhereHas('product.provider', fn($p) => $p->where('name', 'like', "%{$q}%"));
                });
            })

            // Urutkan transaksi terbaru dulu
            ->latest()

            // Tampilkan 15 data per halaman
            ->paginate(15)

            // Agar filter date/q tetap terbawa saat pindah halaman pagination
            ->withQueryString();

        // Kirim list transaksi ke view kasir.transaksi.pulsa.index
        return view('kasir.transaksi.pulsa.index', compact('items'));
    }


    public function create()
    {
        // Ambil daftar produk yang bisa dijual di modul ini (pulsa + data)
        // with('provider') agar bisa tampilkan nama provider di dropdown/daftar produk
        // orderBy(...) agar urutan tampilannya rapi:
        // - type dulu (pulsa dulu lalu data, atau sebaliknya sesuai sorting)
        // - provider_id
        // - nominal
        $products = Product::with('provider')
            ->whereIn('type', ['pulsa', 'data'])
            ->orderBy('type')
            ->orderBy('provider_id')
            ->orderBy('nominal')
            ->get();

        // Kirim list produk ke view form create transaksi
        return view('kasir.transaksi.pulsa.create', compact('products'));
    }

    public function store(Request $request)
    {
        // Validasi input saat kasir membuat transaksi baru
        $data = $request->validate([
            // product_id wajib dan harus ada di tabel konter_products
            'product_id'     => ['required', 'exists:konter_products,id'],

            // nomor HP pelanggan wajib, max 20 karakter
            'customer_phone' => ['required', 'string', 'max:20'],
        ]);

        try {
            // DB::transaction dipakai agar pembuatan transaksi aman & konsisten
            DB::transaction(function () use ($request, $data) {

                // Ambil produk dan kunci datanya agar aman jika ada proses stok bersamaan
                $product = Product::lockForUpdate()->findOrFail($data['product_id']);

                // Pastikan produk yang dipilih benar-benar pulsa/data
                if (!in_array($product->type, ['pulsa', 'data'], true)) {
                    abort(422, 'Produk bukan tipe pulsa/data.');
                }

                // Buat kode transaksi unik.
                // Prefix dibedakan:
                // - data  => TRX-DATA-
                // - pulsa => TRX-PULSA-
                $prefix = $product->type === 'data' ? 'TRX-DATA-' : 'TRX-PULSA-';

                // do-while untuk memastikan kode tidak duplikat di database
                do {
                    $code = $prefix . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
                } while (Transaction::where('transaction_code', $code)->exists());

                // Buat transaksi utama di tabel transactions
                $trx = Transaction::create([
                    'user_id'          => $request->user()->id,     // kasir yang membuat
                    'product_id'       => $product->id,             // produk pulsa/data
                    'customer_phone'   => $data['customer_phone'],  // nomor HP pelanggan
                    'amount'           => $product->price,          // amount = harga jual produk
                    'status'           => 'pending',                // status awal pending
                    'transaction_code' => $code,                    // kode transaksi unik
                ]);

                // Simpan audit log transaksi dibuat
                Log::info('trx_create', [
                    'trx_type'      => $product->type,              // pulsa / data
                    'trx_id'        => $trx->id,
                    'trx_code'      => $trx->transaction_code,
                    'product_id'    => $product->id,
                    'product_type'  => $product->type,
                    'owner_user_id' => $trx->user_id,
                    'actor_id'      => $request->user()->id,
                    'actor_role'    => $request->user()->role,
                    'amount'        => $trx->amount,
                    'ip'            => $request->ip(),
                    'ua'            => (string) $request->userAgent(), // user-agent browser/perangkat (untuk jejak audit)
                ]);
            });
        } catch (\Throwable $e) {
            // Jika error:
            // - kembali ke form
            // - input tidak hilang (withInput)
            // - tampilkan pesan error
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Jika sukses, redirect ke halaman list transaksi pulsa/data kasir
        return redirect()
            ->route('kasir.trx.pulsa.index')
            ->with('success', 'Transaksi dibuat (PENDING).');
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi input update status:
        // - status wajib: success/failed/pending
        // - note opsional untuk catatan
        $data = $request->validate([
            'status' => ['required', 'in:success,failed,pending'],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        try {
            DB::transaction(function () use ($request, $id, $data) {

                // Ambil transaksi + relasi product dan kunci datanya
                // Pastikan transaksi:
                // - id sesuai
                // - milik kasir yang sedang login
                $trx = Transaction::with('product')
                    ->lockForUpdate()
                    ->where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->firstOrFail();

                // Aturan: kasir hanya boleh update transaksi yang masih pending
                if ($trx->status !== 'pending') {
                    abort(422, 'Kasir hanya boleh update transaksi yang masih PENDING.');
                }

                // Simpan status lama dan status baru (untuk audit log)
                $old = $trx->status;
                $new = $data['status'];

                // Jika statusnya sama (misal pending -> pending), hentikan.
                // Ini mencegah spam log + mencegah update yang tidak ada perubahan.
                if ($old === $new) {
                    abort(422, 'Status tidak berubah.');
                }

                // Jika status baru SUCCESS:
                // - kurangi stok produk 1 (karena transaksi dianggap berhasil)
                if ($new === 'success') {
                    $product = Product::lockForUpdate()->findOrFail($trx->product_id);

                    // Pastikan tipe produk masih sesuai (pulsa/data)
                    if (!in_array($product->type, ['pulsa', 'data'], true)) {
                        abort(422, 'Produk transaksi bukan tipe pulsa/data.');
                    }

                    // Cek stok harus ada
                    if ($product->stock <= 0) {
                        abort(422, 'Stok habis. Tidak bisa set SUCCESS.');
                    }

                    // Kurangi stok lalu simpan
                    $product->stock -= 1;
                    $product->save();
                }

                // Update status transaksi lalu simpan
                $trx->status = $new;
                $trx->save();

                // Simpan audit log perubahan status
                Log::info('status_update', [
                    'trx_type'      => $trx->product?->type ?? 'pulsa', // fallback jika product null
                    'trx_id'        => $trx->id,
                    'trx_code'      => $trx->transaction_code,
                    'owner_user_id' => $trx->user_id,
                    'actor_id'      => $request->user()->id,
                    'actor_role'    => $request->user()->role,
                    'old_status'    => $old,
                    'new_status'    => $new,
                    'note'          => $data['note'] ?? null,
                    'ip'            => $request->ip(),
                    'ua'            => (string) $request->userAgent(),
                ]);
            });
        } catch (\Throwable $e) {
            // Jika error, tampilkan pesan error
            return back()->with('error', $e->getMessage());
        }

        // Jika sukses, tampilkan pesan sukses
        return back()->with('success', 'Status berhasil diubah.');
    }
}
