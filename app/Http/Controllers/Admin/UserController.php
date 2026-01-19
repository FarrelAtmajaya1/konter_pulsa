<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Wallet;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        // Ambil keyword pencarian dari query string (URL), contoh:
        // /admin/users?q=budi
        $q = trim((string) $request->get('q'));

        // Query daftar user untuk halaman index
        $users = User::query()

            // when($q !== '', ...) = hanya jalankan filter jika q tidak kosong
            ->when($q !== '', function ($qq) use ($q) {

                // where(function...) digunakan supaya kondisi OR tetap rapi di dalam 1 grup
                // Jadi user akan tampil jika:
                // - name mengandung q, ATAU
                // - email mengandung q, ATAU
                // - role mengandung q
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('role', 'like', "%{$q}%");
                });
            })

            // latest() = urutkan user terbaru dulu (umumnya created_at desc)
            ->latest()

            // paginate(15) = tampilkan 15 user per halaman
            ->paginate(15)

            // withQueryString() = agar saat pindah halaman pagination, parameter q tetap terbawa
            ->withQueryString();

        // Kirim data ke view admin.users.index
        return view('admin.users.index', compact('users'));
    }


    public function create()
    {
        // Tampilkan halaman form tambah user
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // Validasi input saat membuat user baru
        $data = $request->validate([
            // name wajib, string, max 255
            'name' => ['required', 'string', 'max:255'],

            // email wajib valid, unik (tidak boleh sama dengan user lain)
            // unique:users,email artinya cek ke tabel users kolom email
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],

            // role hanya boleh admin atau kasir
            'role' => ['required', 'in:admin,kasir'],

            // password wajib minimal 8 karakter
            'password' => ['required', 'string', 'min:8'],
        ]);

        // Simpan user baru ke database
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],

            // Hash::make membuat password tersimpan dalam bentuk hash (aman),
            // bukan teks asli yang bisa dibaca.
            'password' => Hash::make($data['password']),
        ]);

        // Sesuai skema: setiap user harus punya wallet
        // Jadi setelah user dibuat, otomatis dibuatkan wallet dengan saldo 0
        Wallet::create(['user_id' => $user->id, 'balance' => 0]);

        // Kembali ke halaman list user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat.');
    }

    public function edit($id)
    {
        // Ambil user yang akan diedit berdasarkan id
        // findOrFail: kalau tidak ketemu, otomatis 404
        $user = User::findOrFail($id);

        // Tampilkan halaman edit user dengan data user
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        // Ambil user yang akan diupdate
        $user = User::findOrFail($id);

        // Validasi input update:
        // - email harus unik, tapi boleh sama dengan email user ini sendiri
        //   (makanya ada ','.$user->id untuk pengecualian)
        // - password nullable artinya boleh kosong (tidak wajib ganti password)
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', 'in:admin,kasir'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        // Update field dasar
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        // Jika password diisi, baru password diubah (dan di-hash dulu)
        // Jika tidak diisi, password lama tetap dipakai
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        // Simpan perubahan user
        $user->save();

        // Kembali ke list user dengan pesan sukses
        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate.');
    }

    public function destroy(Request $request, $id)
    {
        // Ambil user yang akan dihapus
        // memakai full namespace, fungsinya sama dengan User::findOrFail
        $user = \App\Models\User::findOrFail($id);

        // Aturan keamanan:
        // Admin yang sedang login tidak boleh menghapus akun dirinya sendiri
        // (karena bisa membuat admin kehilangan akses)
        if ($request->user()->id == $user->id) {
            return back()->with('error', 'Tidak boleh menghapus akun sendiri.');
        }

        // Coba hapus user, jika ada error (misal constraint DB), tangkap exception-nya
        try {
            $user->delete();
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }

        // Pesan ini menjelaskan bahwa walaupun user dihapus,
        // transaksi tetap tersimpan (biasanya karena dibuat aturan relasi / soft logic di DB)
        return back()->with('success', 'User berhasil dihapus. Riwayat transaksi tetap tersimpan.');
    }
}