{{-- resources/views/landing.blade.php --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="description"
        content="{{ config('app.name') }} — Konter online untuk top up pulsa dan token listrik. Cepat, jelas, dan rapi.">
    <title>{{ config('app.name') }} — Konter Online Pulsa & Token Listrik</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-konter-bg text-konter-text antialiased">
    {{-- Topbar --}}
    <header class="sticky top-0 z-50 border-b border-konter-border bg-white/80 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between gap-3">
            {{-- Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 min-w-0">
                <span
                    class="h-10 w-10 rounded-xl bg-white border border-konter-border overflow-hidden shrink-0 flex items-center justify-center">
                    <img src="{{ asset('logo-konter.png') }}" alt="{{ config('app.name') }}"
                        class="h-full w-full object-contain p-1" loading="lazy" decoding="async">
                </span>
                <div class="min-w-0 leading-tight">
                    <div class="font-semibold text-[15px] truncate">{{ config('app.name') }}</div>
                    <div class="text-[12px] text-konter-muted truncate">Konter online • cepat • status jelas</div>
                </div>
            </a>

            {{-- Desktop nav --}}
            <nav class="hidden lg:flex items-center gap-6 text-sm">
                <a href="#fitur" class="text-konter-muted hover:text-konter-text">Fitur</a>
                <a href="#layanan" class="text-konter-muted hover:text-konter-text">Layanan</a>
                <a href="#cara" class="text-konter-muted hover:text-konter-text">Cara kerja</a>
                <a href="#kepercayaan" class="text-konter-muted hover:text-konter-text">Kepercayaan</a>
                <a href="#faq" class="text-konter-muted hover:text-konter-text">FAQ</a>
            </nav>

            {{-- Actions --}}
            <div class="flex items-center gap-2 shrink-0">
                {{-- Mobile menu --}}
                <button id="btnMenu" type="button" class="lg:hidden btn-secondary" aria-expanded="false"
                    aria-controls="mobileMenu">
                    Menu
                </button>

                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('kasir.trx.pulsa.index') }}"
                        class="btn-primary hidden sm:inline-flex">
                        Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-secondary">Logout</button>
                    </form>
                @else
                    <a href="#mulai" class="btn-primary hidden sm:inline-flex">Mulai Transaksi</a>
                    <a href="{{ route('login') }}" class="btn-secondary">Login</a>
                @endauth
            </div>
        </div>

        {{-- Mobile menu panel --}}
        <div id="mobileMenu" class="lg:hidden hidden border-t border-konter-border bg-white">
            <div class="max-w-6xl mx-auto px-4 py-3 grid gap-1 text-sm">
                <a href="#fitur" class="rounded-lg px-3 py-2 hover:bg-slate-50">Fitur</a>
                <a href="#layanan" class="rounded-lg px-3 py-2 hover:bg-slate-50">Layanan</a>
                <a href="#cara" class="rounded-lg px-3 py-2 hover:bg-slate-50">Cara kerja</a>
                <a href="#kepercayaan" class="rounded-lg px-3 py-2 hover:bg-slate-50">Kepercayaan</a>
                <a href="#faq" class="rounded-lg px-3 py-2 hover:bg-slate-50">FAQ</a>
                <a href="#kontak" class="rounded-lg px-3 py-2 hover:bg-slate-50">Kontak</a>
            </div>
        </div>
    </header>

    <main>
        {{-- HERO --}}
        <section class="relative overflow-hidden">
            {{-- background accents --}}
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-28 -left-28 h-80 w-80 rounded-full bg-konter-accent/25 blur-3xl"></div>
                <div class="absolute -bottom-28 -right-28 h-80 w-80 rounded-full bg-konter-primary/15 blur-3xl"></div>
                <div
                    class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-konter-border to-transparent">
                </div>
            </div>

            <div class="relative max-w-6xl mx-auto px-4 py-14 md:py-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                    {{-- Copy --}}
                    <div>
                        <div
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-konter-border bg-white text-xs">
                            <span class="h-2 w-2 rounded-full bg-konter-accent"></span>
                            <span class="text-konter-muted">Konter online untuk transaksi harian — rapi, cepat,
                                jelas</span>
                        </div>

                        <h1 class="mt-4 text-3xl md:text-4xl font-extrabold leading-tight">
                            Top Up Pulsa & Token Listrik
                            <span class="text-konter-primary">tanpa ribet.</span>
                        </h1>

                        <p class="mt-4 text-konter-muted max-w-xl">
                            {{ config('app.name') }} membantu transaksi jadi lebih sederhana: pilih layanan, masukkan
                            tujuan,
                            proses pembayaran, lalu cek status. Bukti/struk tersedia saat transaksi sukses.
                        </p>

                        <div id="mulai" class="mt-6 flex flex-col sm:flex-row gap-3">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('kasir.trx.pulsa.index') }}"
                                    class="btn-primary px-6 py-3 text-base">
                                    Masuk Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-primary px-6 py-3 text-base">
                                    Mulai Transaksi
                                </a>
                            @endauth

                            <a href="#cara" class="btn-secondary px-6 py-3 text-base">
                                Lihat Cara Kerja
                            </a>
                        </div>

                        {{-- quick trust --}}
                        <div class="mt-8 grid grid-cols-1 sm:grid-cols-3 gap-3 max-w-xl">
                            <div class="card p-4">
                                <div class="text-xs text-konter-muted">Fokus</div>
                                <div class="mt-1 font-semibold">Cepat & Minim Salah</div>
                                <div class="mt-1 text-xs text-konter-muted">UI ringkas untuk transaksi</div>
                            </div>
                            <div class="card p-4">
                                <div class="text-xs text-konter-muted">Status</div>
                                <div class="mt-1 font-semibold">Transparan</div>
                                <div class="mt-1 text-xs text-konter-muted">Pending / Success / Failed</div>
                            </div>
                            <div class="card p-4">
                                <div class="text-xs text-konter-muted">Bukti</div>
                                <div class="mt-1 font-semibold">Struk Otomatis</div>
                                <div class="mt-1 text-xs text-konter-muted">Saat transaksi sukses</div>
                            </div>
                        </div>
                    </div>

                    {{-- Visual / UI mock --}}
                    <div class="card p-6 lg:p-7">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-sm font-semibold">Preview Antarmuka</div>
                                <div class="text-xs text-konter-muted">Transaksi • Status • Riwayat</div>
                            </div>
                            <span
                                class="inline-flex items-center gap-2 text-xs px-3 py-1 rounded-full bg-konter-accent/15 text-konter-primary border border-konter-accent/30">
                                <span class="h-2 w-2 rounded-full bg-konter-accent"></span>
                                Clean UI
                            </span>
                        </div>

                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="rounded-2xl border border-konter-border bg-white p-4">
                                <div class="text-xs text-konter-muted">Transaksi</div>
                                <div class="mt-1 font-semibold">Pilih layanan & input tujuan</div>

                                <div class="mt-3 space-y-2">
                                    <div class="h-10 rounded-xl bg-slate-50 border border-konter-border"></div>
                                    <div class="h-10 rounded-xl bg-slate-50 border border-konter-border"></div>
                                    <div class="h-10 rounded-xl bg-slate-50 border border-konter-border"></div>
                                </div>

                                <div class="mt-3">
                                    <div
                                        class="h-10 rounded-xl bg-konter-primary/10 border border-konter-primary/20 flex items-center justify-center text-sm font-semibold text-konter-primary">
                                        Bayar & Proses
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-konter-border bg-white p-4">
                                <div class="text-xs text-konter-muted">Status</div>
                                <div class="mt-1 font-semibold">Tracking mudah</div>

                                <div class="mt-3 space-y-2">
                                    <div
                                        class="flex items-center justify-between rounded-xl border border-konter-border bg-slate-50 px-3 py-2">
                                        <span class="text-xs text-konter-muted font-mono">TRX-8A21</span>
                                        <span class="text-xs font-semibold text-amber-700">PENDING</span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between rounded-xl border border-konter-border bg-slate-50 px-3 py-2">
                                        <span class="text-xs text-konter-muted font-mono">TRX-8A22</span>
                                        <span class="text-xs font-semibold text-emerald-700">SUCCESS</span>
                                    </div>
                                    <div
                                        class="flex items-center justify-between rounded-xl border border-konter-border bg-slate-50 px-3 py-2">
                                        <span class="text-xs text-konter-muted font-mono">TRX-8A23</span>
                                        <span class="text-xs font-semibold text-red-700">FAILED</span>
                                    </div>
                                </div>

                                <div class="mt-4 rounded-2xl border border-konter-border bg-slate-50 p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="text-sm font-semibold">Struk</div>
                                        <span class="text-xs text-konter-muted">tersedia saat sukses</span>
                                    </div>
                                    <div class="mt-3 grid grid-cols-3 gap-2 text-xs text-konter-muted">
                                        <div class="rounded-xl bg-white border border-konter-border p-3 text-center">
                                            Provider</div>
                                        <div class="rounded-xl bg-white border border-konter-border p-3 text-center">
                                            Nominal</div>
                                        <div class="rounded-xl bg-white border border-konter-border p-3 text-center">
                                            Kode</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 text-xs text-konter-muted">
                            *Tampilan preview untuk menggambarkan pengalaman transaksi — detail menyesuaikan sistem.
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- FITUR --}}
        <section id="fitur" class="scroll-mt-24 max-w-6xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                <div>
                    <div class="text-sm text-konter-muted">Fitur utama</div>
                    <h2 class="text-2xl font-bold mt-1">Didesain untuk transaksi cepat</h2>
                    <p class="mt-3 text-konter-muted">
                        Tampilan bersih, tombol jelas, dan minim distraksi agar nyaman dipakai setiap hari.
                    </p>
                </div>

                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="h-10 w-10 rounded-xl bg-konter-accent/15 border border-konter-accent/30 flex items-center justify-center shrink-0">
                                <svg class="h-5 w-5 text-konter-primary" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold">Alur ringkas</div>
                                <div class="text-sm text-konter-muted mt-1">Lebih sedikit klik, lebih sedikit salah
                                    input.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="h-10 w-10 rounded-xl bg-konter-accent/15 border border-konter-accent/30 flex items-center justify-center shrink-0">
                                <svg class="h-5 w-5 text-konter-primary" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2a10 10 0 100 20 10 10 0 000-20zm1 10.41l3.3 3.3-1.42 1.42L11 13.24V6h2v6.41z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold">Tracking status</div>
                                <div class="text-sm text-konter-muted mt-1">Pending / Success / Failed tampil jelas.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="h-10 w-10 rounded-xl bg-konter-accent/15 border border-konter-accent/30 flex items-center justify-center shrink-0">
                                <svg class="h-5 w-5 text-konter-primary" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19 3H5a2 2 0 00-2 2v14l4-3h12a2 2 0 002-2V5a2 2 0 00-2-2z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold">Bukti transaksi</div>
                                <div class="text-sm text-konter-muted mt-1">Struk rapi untuk transaksi sukses.</div>
                            </div>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="flex items-start gap-3">
                            <span
                                class="h-10 w-10 rounded-xl bg-konter-accent/15 border border-konter-accent/30 flex items-center justify-center shrink-0">
                                <svg class="h-5 w-5 text-konter-primary" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 1l3 5 6 .8-4.3 4.2 1 6-5.7-3-5.7 3 1-6L3 6.8 9 6l3-5z" />
                                </svg>
                            </span>
                            <div>
                                <div class="font-semibold">Tampilan elegan</div>
                                <div class="text-sm text-konter-muted mt-1">Nyaman untuk tabel dan angka.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- LAYANAN --}}
        <section id="layanan" class="scroll-mt-24 bg-white border-y border-konter-border">
            <div class="max-w-6xl mx-auto px-4 py-12">
                <div class="flex items-end justify-between gap-4 mb-7">
                    <div>
                        <div class="text-sm text-konter-muted">Layanan</div>
                        <h2 class="text-2xl font-bold mt-1">Yang bisa kamu transaksi</h2>
                        <p class="text-konter-muted mt-2">Pilih layanan, masukkan tujuan, lalu pantau status sampai
                            sukses.</p>
                    </div>
                    <div class="hidden md:flex items-center gap-2 text-xs text-konter-muted">
                        <span class="px-3 py-1 rounded-full border border-konter-border bg-white">Pulsa</span>
                        <span class="px-3 py-1 rounded-full border border-konter-border bg-white">Token PLN</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="card p-6">
                        <div class="text-lg font-semibold">Pulsa</div>
                        <p class="mt-2 text-sm text-konter-muted">Top up nominal populer untuk semua kebutuhan harian.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-konter-muted">
                            <span
                                class="px-2 py-1 rounded-lg bg-konter-accent/15 border border-konter-accent/30 text-konter-primary">Cepat</span>
                            <span class="px-2 py-1 rounded-lg bg-slate-50 border border-konter-border">Status
                                jelas</span>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="text-lg font-semibold">Token PLN</div>
                        <p class="mt-2 text-sm text-konter-muted">Masukkan ID pelanggan/meter, bayar, token tampil saat
                            sukses.</p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-konter-muted">
                            <span
                                class="px-2 py-1 rounded-lg bg-konter-accent/15 border border-konter-accent/30 text-konter-primary">Token</span>
                            <span class="px-2 py-1 rounded-lg bg-slate-50 border border-konter-border">Ada struk</span>
                        </div>
                    </div>

                    <div class="card p-6">
                        <div class="text-lg font-semibold">Riwayat</div>
                        <p class="mt-2 text-sm text-konter-muted">Semua transaksi tersimpan untuk pelacakan dan rekap.
                        </p>
                        <div class="mt-4 flex items-center gap-2 text-xs text-konter-muted">
                            <span
                                class="px-2 py-1 rounded-lg bg-konter-accent/15 border border-konter-accent/30 text-konter-primary">Rapi</span>
                            <span class="px-2 py-1 rounded-lg bg-slate-50 border border-konter-border">Mudah
                                dicari</span>
                        </div>
                    </div>
                </div>

                <div
                    class="mt-8 rounded-2xl border border-konter-border bg-slate-50 p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <div class="font-semibold">Mulai transaksi sekarang</div>
                        <div class="text-sm text-konter-muted">Untuk akses transaksi & riwayat, silakan login.</div>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('login') }}" class="btn-primary px-6 py-3">Login</a>
                        <a href="#cara" class="btn-secondary px-6 py-3">Cara Kerja</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- CARA KERJA --}}
        <section id="cara" class="scroll-mt-24 max-w-6xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div>
                    <div class="text-sm text-konter-muted">Cara kerja</div>
                    <h2 class="text-2xl font-bold mt-1">4 langkah sederhana</h2>
                    <p class="text-konter-muted mt-2">Alur dibuat jelas agar user paham apa yang dilakukan dan apa yang
                        didapat.</p>
                </div>

                <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="card p-5">
                        <div class="text-xs text-konter-muted">Step 1</div>
                        <div class="mt-1 font-semibold">Pilih layanan</div>
                        <div class="mt-2 text-sm text-konter-muted">Pulsa / Token PLN</div>
                    </div>
                    <div class="card p-5">
                        <div class="text-xs text-konter-muted">Step 2</div>
                        <div class="mt-1 font-semibold">Isi tujuan</div>
                        <div class="mt-2 text-sm text-konter-muted">No HP / ID meter</div>
                    </div>
                    <div class="card p-5">
                        <div class="text-xs text-konter-muted">Step 3</div>
                        <div class="mt-1 font-semibold">Lakukan pembayaran</div>
                        <div class="mt-2 text-sm text-konter-muted">Ikuti instruksi</div>
                    </div>
                    <div class="card p-5">
                        <div class="text-xs text-konter-muted">Step 4</div>
                        <div class="mt-1 font-semibold">Cek status</div>
                        <div class="mt-2 text-sm text-konter-muted">Struk saat sukses</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- KEPERCAYAAN --}}
        <section id="kepercayaan" class="scroll-mt-24 bg-white border-y border-konter-border">
            <div class="max-w-6xl mx-auto px-4 py-12">
                <div class="mb-7">
                    <div class="text-sm text-konter-muted">Kepercayaan</div>
                    <h2 class="text-2xl font-bold mt-1">Transaksi dibuat transparan</h2>
                    <p class="text-konter-muted mt-2 max-w-2xl">
                        Kode transaksi unik, status terbaca jelas, dan bukti otomatis saat sukses untuk mengurangi
                        kebingungan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="card p-6">
                        <div class="font-semibold">Kode transaksi unik</div>
                        <p class="mt-2 text-sm text-konter-muted">Memudahkan tracking dan mengurangi klaim ganda.</p>
                    </div>
                    <div class="card p-6">
                        <div class="font-semibold">Status yang jelas</div>
                        <p class="mt-2 text-sm text-konter-muted">Pending / Success / Failed terlihat tanpa menebak.
                        </p>
                    </div>
                    <div class="card p-6">
                        <div class="font-semibold">Struk rapi</div>
                        <p class="mt-2 text-sm text-konter-muted">Bukti transaksi tersedia saat sukses.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ --}}
        <section id="faq" class="scroll-mt-24 max-w-6xl mx-auto px-4 py-12">
            <div class="mb-7">
                <div class="text-sm text-konter-muted">FAQ</div>
                <h2 class="text-2xl font-bold mt-1">Pertanyaan yang sering ditanyakan</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                @php
                    $faqs = [
                        [
                            'q' => 'Apakah bisa transaksi untuk diri sendiri?',
                            'a' =>
                                'Bisa. Sistem dibuat untuk transaksi mandiri: pilih layanan, isi tujuan, lalu pantau status sampai sukses.',
                        ],
                        [
                            'q' => 'Berapa lama proses transaksi?',
                            'a' =>
                                'Umumnya cepat. Jika status pending, berarti transaksi sedang menunggu proses/verifikasi.',
                        ],
                        ['q' => 'Kapan struk tersedia?', 'a' => 'Struk tersedia saat transaksi berstatus SUCCESS.'],
                        [
                            'q' => 'Bagaimana jika salah nomor/ID tujuan?',
                            'a' =>
                                'Pastikan data tujuan benar sebelum submit. Kebijakan penanganan mengikuti ketentuan layanan yang berjalan di sistem.',
                        ],
                    ];
                @endphp

                @foreach ($faqs as $f)
                    <details class="card p-5">
                        <summary
                            class="cursor-pointer list-none font-semibold flex items-center justify-between gap-3">
                            <span>{{ $f['q'] }}</span>
                            <span class="text-konter-muted">+</span>
                        </summary>
                        <p class="mt-3 text-sm text-konter-muted">{{ $f['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer id="kontak" class="bg-white border-t border-konter-border">
        <div class="max-w-6xl mx-auto px-4 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="min-w-0">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo-konter.png') }}" class="h-9 w-9 object-contain"
                            alt="{{ config('app.name') }}">
                        <div class="min-w-0">
                            <div class="font-semibold truncate">{{ config('app.name') }}</div>
                            <div class="text-sm text-konter-muted truncate">Konter online • cepat • status jelas</div>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-konter-muted">
                        Top up dan bayar kebutuhan harian dengan tampilan yang rapi dan proses yang jelas.
                    </p>
                </div>

                <div>
                    <div class="font-semibold">Kontak</div>
                    <div class="mt-2 text-sm text-konter-muted">+62 857-0216-6980</div>
                    <div class="text-sm text-konter-muted">Jl. Pulorejo No. 146, Kota Mojokerto</div>
                    <div class="text-sm text-konter-muted">08.00 — 22.00 WIB</div>
                </div>

                <div>
                    <div class="font-semibold">Akses</div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="#mulai" class="btn-primary">Mulai</a>
                        <a href="#cara" class="btn-secondary">Cara Kerja</a>
                        @auth
                            <a class="btn-secondary"
                                href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('kasir.trx.pulsa.index') }}">
                                Dashboard
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn-secondary" type="submit">Logout</button>
                            </form>
                        @else
                            <a class="btn-secondary" href="{{ route('login') }}">Login</a>
                        @endauth
                    </div>
                    <div class="mt-3 text-xs text-konter-muted">
                        *Akun dibuat oleh admin (untuk operasional konter).
                    </div>
                </div>
            </div>

            <div
                class="mt-8 pt-6 border-t border-konter-border text-xs text-konter-muted flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                <div>© {{ date('Y') }} {{ config('app.name') }} • Semua Hak Dilindungi</div>
                <div>Theme: Navy + Cyan</div>
            </div>
        </div>
    </footer>

    {{-- Tiny script: mobile menu --}}
    <script>
        (function() {
            const btn = document.getElementById('btnMenu');
            const panel = document.getElementById('mobileMenu');
            if (!btn || !panel) return;

            btn.addEventListener('click', () => {
                const isOpen = !panel.classList.contains('hidden');
                panel.classList.toggle('hidden');
                btn.setAttribute('aria-expanded', String(!isOpen));
            });

            // close when clicking links
            panel.querySelectorAll('a').forEach(a => {
                a.addEventListener('click', () => {
                    panel.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                });
            });
        })();
    </script>
</body>

</html>
