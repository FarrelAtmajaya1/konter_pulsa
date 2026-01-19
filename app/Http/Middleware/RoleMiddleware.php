<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        // Middleware ini dipakai untuk membatasi akses berdasarkan ROLE.
        // Contoh penggunaan di route:
        // Route::middleware('role:admin')->group(...)
        // Artinya: hanya user dengan role "admin" yang boleh masuk.

        // Jika user belum login (tidak ada user di request),
        // hentikan dengan error 401 (Unauthorized / belum autentikasi).
        if (! $request->user()) {
            abort(401);
        }

        // Jika user login tapi role-nya tidak sesuai dengan role yang diminta,
        // hentikan dengan error 403 (Forbidden / tidak punya izin).
        if ($request->user()->role !== $role) {
            abort(403);
        }

        // Jika lolos semua pengecekan, lanjutkan request ke proses berikutnya
        // (controller/route yang dituju).
        return $next($request);
    }
}
