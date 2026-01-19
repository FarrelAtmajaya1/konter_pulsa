<aside class="flex flex-col w-64 min-h-screen text-white bg-konter-primary">
    {{-- SIDEBAR KASIR --}}
    {{-- w-64 = lebar sidebar tetap
         bg-konter-primary = warna utama sidebar
         text-white = teks putih
         flex flex-col = isi disusun vertikal
         min-h-screen = sidebar minimal setinggi layar (agar footer/logout tetap di bawah) --}}

    {{-- Brand --}}
    <div class="flex items-center justify-center gap-3 px-4 py-3 border-b border-white/10">
        {{-- Area logo di bagian atas sidebar --}}
        <img src="{{ asset('logo-white.png') }}" alt="{{ config('app.name') }}" style="height: 90px; width: 90px;"
            class="object-contain shrink-0" loading="lazy" />
        {{-- asset('logo-white.png') = file logo dari folder public/
             alt = teks cadangan kalau gambar tidak muncul
             object-contain = logo tetap proporsional, tidak gepeng
             shrink-0 = logo tidak mengecil jika ruang sempit
             loading="lazy" = optimasi loading gambar --}}
    </div>

    {{-- User Info --}}
    <div class="px-4 py-3 border-b border-white/10">
        {{-- Menampilkan nama & email user (kasir) yang sedang login --}}
        <div class="text-[12px] text-white/85 truncate">
            {{ auth()->user()->name }}
            {{-- auth()->user() = data user login dari session
                 ->name = nama kasir --}}
        </div>
        <div class="text-[11px] text-white/60 truncate">
            {{ auth()->user()->email }}
            {{-- ->email = email kasir --}}
        </div>
        {{-- truncate = kalau teks panjang, dipotong jadi "..." agar tidak merusak layout --}}
    </div>

    {{-- Menu --}}
    <nav class="flex-1 p-3 space-y-1 text-sm">
        {{-- nav = daftar menu
             p-3 = padding menu
             space-y-1 = jarak antar menu
             text-sm = ukuran teks menu
             flex-1 = bagian menu mengambil sisa tinggi,
                      supaya bagian logout bisa “nempel” di bawah --}}

        <div class="px-3 pt-1 text-xs text-white/60">TRANSAKSI</div>
        {{-- Judul section menu "TRANSAKSI" (hanya teks penanda, bukan link) --}}

        <a href="{{ route('kasir.trx.pulsa.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('kasir.trx.pulsa.*') ? 'bg-white/10' : '' }}">
            Pulsa
        </a>
        {{-- Link ke halaman transaksi Pulsa/Data kasir
             route('kasir.trx.pulsa.index') = URL dari nama route
             request()->routeIs(...) = cek apakah halaman ini sedang aktif
             jika aktif -> diberi bg-white/10 agar terlihat dipilih --}}

        <a href="{{ route('kasir.trx.pln.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('kasir.trx.pln.*') ? 'bg-white/10' : '' }}">
            Listrik
        </a>
        {{-- Link ke halaman transaksi listrik/PLN kasir --}}

        <a href="{{ route('kasir.trx.ewallet.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('kasir.trx.ewallet.*') ? 'bg-white/10' : '' }}">
            E-Wallet
        </a>
        {{-- Link ke halaman transaksi e-wallet kasir --}}
    </nav>

    {{-- Logout di bawah --}}
    <div class="p-3 border-t border-white/10">
        {{-- Area logout dipisah dengan border atas dan ditempatkan paling bawah sidebar --}}
        <form method="POST" action="{{ route('logout') }}">
            {{-- Logout menggunakan POST (lebih aman) --}}
            @csrf
            {{-- CSRF token wajib untuk form POST di Laravel, mencegah request palsu --}}
            <button type="submit"
                class="flex items-center justify-center w-full gap-2 px-3 py-2 text-sm transition rounded-lg bg-white/10 hover:bg-white/15">
                {{-- Tombol logout full width
                     flex + gap-2 agar icon dan teks rapi sejajar
                     hover:bg-white/15 = efek hover sedikit lebih terang
                     transition = animasi halus --}}
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M10 16l4-4-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M14 12H3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                    <path d="M21 3v18" stroke="currentColor" stroke-width="2" opacity=".35" />
                </svg>
                {{-- Icon logout (SVG) supaya tidak perlu library icon tambahan --}}
                Logout
            </button>
        </form>
    </div>
</aside>
