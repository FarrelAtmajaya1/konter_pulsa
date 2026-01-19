{{-- resources/views/layouts/kasir.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Encoding karakter agar teks (termasuk Bahasa Indonesia) tampil benar -->
    <meta charset="utf-8">

    <!-- Membuat layout responsif di perangkat mobile -->
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- Judul halaman:
         - Halaman anak bisa mengisi @section('title')
         - Jika tidak diisi, default "Kasir Konter" -->
    <title>@yield('title', 'Kasir Konter')</title>

    <!-- Load CSS & JS dari Vite (Tailwind + JS global aplikasi) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-konter-bg">
    <!-- Wrapper utama:
         flex = membagi layout menjadi sidebar (kiri) + konten (kanan)
         min-h-screen = tinggi minimal 1 layar penuh -->
    <div class="flex min-h-screen">
        {{-- SIDEBAR  --}}
        <!-- Sidebar kasir (menu navigasi khusus kasir) -->
        @include('layouts.nav-kasir')

        <main class="flex-1">
            {{-- TOPBAR  --}}
            <!-- Header/topbar atas untuk halaman kasir -->
            <header class="bg-white border-b border-konter-border">
                <div class="flex items-center justify-between px-6 py-4">

                    <!-- Bagian kiri header: judul dan subjudul halaman -->
                    <div>
                        <!-- @yield('header') memungkinkan tiap halaman mengganti judul header.
                             Default: "Kasir" jika tidak diisi -->
                        <h1 class="text-lg font-semibold text-konter-text">@yield('header', 'Kasir')</h1>

                        <!-- Subjudul opsional dari halaman anak -->
                        <p class="text-sm text-konter-muted">@yield('subheader')</p>
                    </div>

                    {{-- slot untuk tombol action kanan atas (mis: + Buat Transaksi) --}}
                    <!-- Bagian kanan header: tempat tombol aksi khusus tiap halaman.
                         Contoh: tombol "+ Buat Transaksi" -->
                    <div class="flex items-center gap-2">
                        @yield('top_actions')

                        {{-- fallback logout di topbar kalau dibutuhkan (optional) --}}
                        {{-- Contoh form logout:
                             - sengaja dikomentari karena tidak selalu dipakai
                             - jika perlu, tinggal buka komentar ini --}}
                        {{-- <form method="POST" action="{{ route('logout') }}">
              @csrf
              <x-button variant="secondary" type="submit">Logout</x-button>
            </form> --}}
                    </div>
                </div>
            </header>

            <!-- Konten halaman -->
            <div class="p-6">
                <!-- Flash message: menampilkan notifikasi sukses/error dari controller -->
                @include('partials.flash')

                <!-- Tempat isi konten utama dari halaman anak -->
                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>
