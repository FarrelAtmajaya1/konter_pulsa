<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ElectricityTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ElectricityTransactionController extends Controller
{
    public function index(Request $request)
    {
        // Buat query dasar untuk mengambil transaksi listrik.
        // with('user') artinya: ikut ambil data user terkait (relasi) supaya di view bisa menampilkan nama user tanpa query berulang.
        // orderByDesc('id') artinya: urutkan dari ID terbesar (data terbaru) ke terkecil.
        $q = ElectricityTransaction::with('user')->orderByDesc('id');

        // Filter opsional dari form/URL:
        // Jika "status" diisi, tampilkan hanya transaksi dengan status tersebut (success/pending/failed)
        if ($request->filled('status')) $q->where('status', $request->status);

        // Jika "user_id" diisi, tampilkan hanya transaksi milik user tertentu
        if ($request->filled('user_id')) $q->where('user_id', $request->user_id);

        // Jika "from" diisi, tampilkan transaksi mulai dari tanggal ini (>=)
        // whereDate dipakai karena yang dibandingkan hanya tanggalnya (tanpa jam)
        if ($request->filled('from')) $q->whereDate('created_at', '>=', $request->from);

        // Jika "to" diisi, tampilkan transaksi sampai tanggal ini (<=)
        if ($request->filled('to')) $q->whereDate('created_at', '<=', $request->to);

        // paginate(15) artinya: data ditampilkan per halaman sebanyak 15 record.
        // Laravel otomatis menangani query ?page=1,2,3...
        $items = $q->paginate(15);

        // Kirim data ke view admin.transaksi.listrik.index
        // $items berisi data + informasi pagination (total, halaman, links, dll)
        return view('admin.transaksi.listrik.index', compact('items'));
    }

    public function updateStatus(Request $request, $id)
    {
        // Validasi input dari form update status:
        // - status wajib ada
        // - nilainya hanya boleh: success, pending, failed
        $data = $request->validate([
            'status' => ['required', 'in:success,pending,failed'],
        ]);

        // Ambil transaksi listrik berdasarkan $id
        // findOrFail: jika tidak ketemu, otomatis error 404 (aman supaya tidak update data yang tidak ada)
        $trx = ElectricityTransaction::findOrFail($id);

        // Aturan keamanan (policy aman):
        // Jika transaksi sudah SUCCESS, maka tidak boleh diturunkan/dibatalkan jadi pending/failed.
        // Tujuannya: mencegah transaksi yang sudah dianggap selesai malah berubah (bisa bikin laporan kacau).
        if ($trx->status === 'success' && $data['status'] !== 'success') {
            return back()->with('error', 'Status SUCCESS tidak boleh diubah ke status lain.');
        }

        // Jika status baru adalah SUCCESS, dan sebelumnya belum SUCCESS:
        // - buat pln_ref_id sebagai "nomor referensi" PLN
        // - buat token jika tipe transaksi prabayar
        if ($data['status'] === 'success' && $trx->status !== 'success') {
            // Contoh hasil: PLN-8K2JQ1AZ (random 8 karakter, huruf besar)
            $trx->pln_ref_id = 'PLN-' . Str::upper(Str::random(8));

            // Token hanya untuk prabayar.
            // Jika prabayar: token random 20 karakter huruf besar.
            // Jika pascabayar: token null (karena pascabayar tidak ada token)
            $trx->token = $trx->type === 'prabayar' ? Str::upper(Str::random(20)) : null;
        }

        // Jika status baru BUKAN success (berarti pending atau failed):
        // - hapus pln_ref_id dan token (karena transaksi dianggap belum selesai/ gagal)
        if ($data['status'] !== 'success') {
            $trx->pln_ref_id = null;
            $trx->token = null;
        }

        // Set status transaksi sesuai input
        $trx->status = $data['status'];

        // Simpan perubahan ke database
        $trx->save();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Status listrik berhasil diupdate.');
    }
}