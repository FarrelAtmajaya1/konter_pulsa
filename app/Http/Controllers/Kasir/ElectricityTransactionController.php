<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\ElectricityTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ElectricityTransactionController extends Controller
{
    public function index(Request $request)
    {
        // Filter opsional:
        // - date: untuk menampilkan transaksi pada tanggal tertentu (format YYYY-MM-DD)
        // Jika tidak diisi, default-nya menampilkan transaksi "hari ini"
        $date = $request->get('date'); // optional YYYY-MM-DD

        // Keyword pencarian (kode transaksi, id pelanggan, nomor meter, ref PLN)
        $q = trim((string) $request->get('q'));

        // Query daftar transaksi listrik untuk kasir yang sedang login
        $items = ElectricityTransaction::query()

            // Pastikan kasir hanya melihat transaksinya sendiri
            ->where('user_id', $request->user()->id)

            // Filter tanggal:
            // - jika $date diisi => tampilkan transaksi pada tanggal itu
            // - jika $date kosong => tampilkan transaksi pada tanggal hari ini (default)
            ->when(
                $date,
                fn($qq) => $qq->whereDate('created_at', $date),
                fn($qq) => $qq->whereDate('created_at', now()->toDateString())
            )

            // Filter keyword q jika q tidak kosong:
            // Dicari pada beberapa kolom agar pencarian fleksibel:
            // - transaction_code
            // - customer_id
            // - meter_number
            // - pln_ref_id
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('transaction_code', 'like', "%{$q}%")
                        ->orWhere('customer_id', 'like', "%{$q}%")
                        ->orWhere('meter_number', 'like', "%{$q}%")
                        ->orWhere('pln_ref_id', 'like', "%{$q}%");
                });
            })

            // Urutkan transaksi terbaru dulu
            ->latest()

            // Tampilkan 15 data per halaman
            ->paginate(15)

            // Agar filter date/q tetap terbawa saat pindah halaman pagination
            ->withQueryString();

        // Kirim ke view kasir.transaksi.listrik.index
        return view('kasir.transaksi.listrik.index', compact('items'));
    }

    public function create()
    {
        // Buat customer_id otomatis (contoh: CST260101ABCD)
        // - CST            : prefix
        // - ymd            : tanggal (2 digit tahun + bulan + hari)
        // - random(4)      : 4 karakter acak huruf besar
        // Ini dipakai untuk memudahkan input kasir (tidak perlu bikin manual)
        $customerId = 'CST' . now()->format('ymd') . Str::upper(Str::random(4));

        // Kirim customerId ke view form create
        return view('kasir.transaksi.listrik.create', compact('customerId'));
    }

    public function store(Request $request)
    {
        // Validasi input form pembuatan transaksi listrik
        $data = $request->validate([
            // id pelanggan wajib, string, max 15
            'customer_id' => ['required', 'string', 'max:15'],

            // nomor meter wajib, string, max 20
            'meter_number' => ['required', 'string', 'max:20'],

            // tipe listrik wajib: prabayar atau pascabayar
            'type' => ['required', 'in:prabayar,pascabayar'],

            // nominal minimal 1000 (biar tidak masuk angka terlalu kecil)
            'nominal' => ['required', 'integer', 'min:1000'],
        ]);

        // Ambil admin fee PLN dari config (konter.admin_fee_pln),
        // jika tidak ada, default 3000.
        $adminFee = (int) config('konter.admin_fee_pln', 3000);

        // Total yang dibayar customer = nominal + admin fee
        $total = (int) $data['nominal'] + $adminFee;

        try {
            // DB::transaction memastikan proses pembuatan transaksi berlangsung aman:
            // - jika sukses => data tersimpan
            // - jika error => dibatalkan (rollback)
            DB::transaction(function () use ($request, $data, $adminFee, $total) {

                // Membuat kode transaksi unik:
                // Format: TRX-PLN-YYYYMMDD-ABCDE
                // do-while dipakai karena random bisa saja "tabrakan" (walau kecil kemungkinannya),
                // jadi dicek dulu ke DB sampai benar-benar unik.
                do {
                    $code = 'TRX-PLN-' . now()->format('Ymd') . '-' . Str::upper(Str::random(5));
                } while (ElectricityTransaction::where('transaction_code', $code)->exists());

                // Simpan transaksi listrik ke database dengan status awal "pending"
                // token & pln_ref_id masih null karena belum sukses
                $trx = ElectricityTransaction::create([
                    'user_id' => $request->user()->id,
                    'customer_id' => $data['customer_id'],
                    'meter_number' => $data['meter_number'],
                    'type' => $data['type'],
                    'nominal' => (int) $data['nominal'],
                    'admin_fee' => $adminFee,
                    'total_amount' => $total,
                    'status' => 'pending',
                    'transaction_code' => $code,
                    'token' => null,
                    'pln_ref_id' => null,
                ]);

                // Simpan log audit "trx_create" ke laravel.log
                // Ini nanti bisa dibaca oleh AuditLogController untuk riwayat aktivitas
                Log::info('trx_create', [
                    'trx_type' => 'listrik',
                    'trx_id' => $trx->id,
                    'trx_code' => $trx->transaction_code,
                    'owner_user_id' => $trx->user_id,
                    'actor_id' => $request->user()->id,
                    'actor_role' => $request->user()->role,
                    'amount' => $trx->total_amount,
                    'ip' => $request->ip(),
                ]);
            });
        } catch (\Throwable $e) {
            // Jika error:
            // - kembalikan ke form
            // - withInput() agar input sebelumnya tidak hilang
            // - tampilkan pesan error
            return back()->withInput()->with('error', $e->getMessage());
        }

        // Jika sukses, redirect ke halaman list transaksi PLN kasir
        return redirect()->route('kasir.trx.pln.index')->with('success', 'Transaksi listrik dibuat (PENDING).');
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi input update status:
        // - status wajib dan hanya boleh success/failed/pending
        // - note opsional untuk catatan kasir
        $data = $request->validate([
            'status' => ['required', 'in:success,failed,pending'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            // DB::transaction dipakai agar update status + update token/ref berjalan konsisten
            DB::transaction(function () use ($request, $id, $data) {

                // Ambil transaksi berdasarkan id,
                // dan pastikan transaksi itu milik kasir yang sedang login.
                // lockForUpdate mengunci baris transaksi ini agar tidak diubah bersamaan oleh proses lain.
                $trx = ElectricityTransaction::lockForUpdate()
                    ->where('id', $id)
                    ->where('user_id', $request->user()->id)
                    ->firstOrFail();

                // Aturan: kasir hanya boleh mengubah transaksi yang masih PENDING.
                // Kalau status sudah success/failed, tidak boleh diubah lagi oleh kasir.
                if ($trx->status !== 'pending') {
                    abort(422, 'Kasir hanya boleh update transaksi yang masih PENDING.');
                }

                // Simpan status lama dan status baru (untuk log audit)
                $old = $trx->status;
                $new = $data['status'];

                // Jika status baru SUCCESS:
                // - buat referensi PLN (pln_ref_id)
                // - buat token jika tipe prabayar
                if ($new === 'success') {
                    $trx->pln_ref_id = 'PLN-' . Str::upper(Str::random(8));
                    $trx->token = $trx->type === 'prabayar' ? Str::upper(Str::random(20)) : null;
                } else {
                    // Jika bukan SUCCESS (failed/pending):
                    // - token & ref PLN harus null (karena belum dianggap berhasil)
                    $trx->pln_ref_id = null;
                    $trx->token = null;
                }

                // Update status lalu simpan
                $trx->status = $new;
                $trx->save();

                // Simpan log audit "status_update" ke laravel.log
                Log::info('status_update', [
                    'trx_type' => 'listrik',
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
            // Jika error, tampilkan pesan error ke halaman sebelumnya
            return back()->with('error', $e->getMessage());
        }

        // Jika sukses, kembali dengan pesan sukses
        return back()->with('success', 'Status listrik berhasil diubah.');
    }
}