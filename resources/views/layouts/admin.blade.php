<!DOCTYPE html>
<html lang="id">

<head>
    <!-- Menentukan encoding karakter agar tulisan (termasuk huruf Indonesia) tampil normal -->
    <meta charset="utf-8">

    <!-- Membuat tampilan responsif di HP (skala mengikuti lebar layar device) -->
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- Judul halaman:
         - @yield('title', 'Admin Konter') artinya:
           jika halaman anak mengisi section 'title', maka pakai itu
           kalau tidak ada, default-nya "Admin Konter" -->
    <title>@yield('title', 'Admin Konter')</title>

    <!-- Memuat asset CSS & JS dari Vite:
         - resources/css/app.css
         - resources/js/app.js
         Jadi Tailwind + JS global aplikasi masuk dari sini -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-konter-bg">
    <!-- min-h-screen = tinggi minimal 1 layar penuh
         bg-konter-bg = warna background sesuai theme Tailwind config -->
    <div class="flex min-h-screen">
        {{-- SIDEBAR  --}}
        <!-- Include file sidebar admin (menu navigasi kiri).
             Biasanya berisi link: dashboard, produk, transaksi, laporan, user, dll -->
        @include('layouts.nav-admin')

        <main class="flex-1">
            <!-- Header admin (bagian atas):
                 biasanya berisi judul halaman, tombol logout, profile, dll -->
            @include('layouts.header-admin')

            <div class="p-6">
                <!-- Menampilkan pesan flash (notifikasi):
                     contoh: sukses tambah data, error validasi, dll -->
                @include('partials.flash')

                <!-- Tempat isi konten utama dari halaman anak.
                     Halaman lain akan mengisi @section('content') -->
                    @yield('content')
                </div>
            </main>
        </div>

        <!-- Tempat untuk menumpuk script tambahan dari halaman tertentu.
             Contoh di halaman anak:
             @push('scripts')
        <script>
            ...
        </script>
    @endpush
             Script-nya akan muncul di sini. -->
        @stack('scripts')
    </body>

    </html>
