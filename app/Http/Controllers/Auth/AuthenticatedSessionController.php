<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        // Menampilkan halaman form login (resources/views/auth/login.blade.php)
        return view('auth.login');
    }

    public function store(Request $request)
    {
        // Validasi input login:
        // - email wajib dan formatnya harus email
        // - password wajib string
        // Jika tidak valid, Laravel otomatis balik ke halaman login + tampil error
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Auth::attempt(...) mencoba login dengan email & password.
        // Parameter kedua (false) = "remember me" dimatikan (tidak bikin login bertahan lama).
        //
        // Jika gagal (email/password salah), kembalikan ke halaman login dengan error.
        if (! Auth::attempt($credentials, false)) {
            return back()->withErrors([
                'email' => 'Email atau password salah.',
            ])->onlyInput('email'); // hanya mengisi ulang input email, password tetap kosong (lebih aman)
        }

        // Jika login berhasil, $request->user() berisi user yang sedang login
        $user = $request->user();

        // Setelah login, arahkan user berdasarkan role:
        // - admin -> masuk dashboard admin
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // - selain admin (kasir) -> masuk halaman transaksi pulsa kasir
        return redirect()->route('kasir.trx.pulsa.index');
    }

    public function destroy(Request $request)
    {
        // Logout user dari guard 'web' (guard default Laravel untuk session login)
        Auth::guard('web')->logout();

        // Invalidate session = menghapus session lama agar tidak bisa dipakai lagi
        $request->session()->invalidate();

        // Regenerate token CSRF = keamanan tambahan setelah logout
        $request->session()->regenerateToken();

        // Setelah logout, arahkan ke halaman utama (landing / homepage)
        return redirect('/');
    }
}
