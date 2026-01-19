<aside class="flex flex-col w-64 overflow-hidden text-white bg-konter-primary">
    {{-- SIDEBAR CONTAINER --}}
    {{-- w-64 = lebar sidebar (±256px)
         bg-konter-primary = warna utama sidebar dari theme Tailwind
         text-white = warna teks putih
         flex flex-col = isi sidebar disusun vertikal
         overflow-hidden = mencegah elemen keluar area sidebar --}}

    {{-- Brand --}}
    <div class="flex items-center justify-center gap-3 px-4 py-3 border-b border-white/10">
        {{-- Bagian logo brand di atas sidebar --}}
        <img src="{{ asset('logo-white.png') }}" alt="{{ config('app.name') }}" style="height: 90px; width: 90px;"
            class="object-contain shrink-0" loading="lazy" />
        {{-- asset('logo-white.png') = ambil file dari folder public/
             alt = teks alternatif jika gambar gagal load
             style height/width 90px = ukuran logo
             object-contain = gambar tidak “ketarik”, tetap proporsional
             shrink-0 = gambar tidak mengecil saat ruang sempit
             loading="lazy" = gambar dimuat saat dibutuhkan (lebih ringan) --}}
    </div>

    {{-- User Info --}}
    <div class="px-4 py-3 border-b border-white/10">
        {{-- Menampilkan informasi user yang sedang login (admin) --}}
        <div class="text-[12px] text-white/85 truncate">
            {{ auth()->user()->name }}
            {{-- auth()->user() = user yang sedang login
                 ->name = nama user --}}
        </div>
        <div class="text-[11px] text-white/60 truncate">
            {{ auth()->user()->email }}
            {{-- ->email = email user --}}
        </div>
        {{-- truncate = kalau teks kepanjangan, dipotong jadi "..." supaya tidak merusak layout --}}
    </div>

    {{-- Menu --}}
    @php
        // Variabel untuk menentukan apakah menu "Transaksi" harus terbuka (open) atau tidak.
        // Logikanya:
        // - Kalau route sekarang berada di salah satu halaman transaksi (pulsa / ewallet / pln),
        //   maka accordion "Transaksi" otomatis terbuka.
        $isTrxOpen =
            request()->routeIs('admin.trx.pulsa.*') ||
            request()->routeIs('admin.trx.ewallet.*') ||
            request()->routeIs('admin.trx.pln.*');
    @endphp

    <nav class="flex-1 p-2 space-y-1 overflow-y-auto text-sm">
        {{-- nav = container menu navigasi sidebar
             p-2 = padding
             space-y-1 = jarak antar item menu
             text-sm = ukuran teks kecil
             flex-1 = nav mengambil sisa tinggi sidebar
             overflow-y-auto = kalau menu panjang, bisa di-scroll --}}

        <a href="{{ route('admin.dashboard') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.dashboard') ? 'bg-white/10' : '' }}">
            Dashboard
        </a>
        {{-- Link menuju dashboard admin
             route('admin.dashboard') = menghasilkan URL berdasarkan nama route
             hover:bg-white/10 = efek hover (lebih terang)
             request()->routeIs(...) = cek apakah route aktif sekarang
             jika aktif, diberi bg-white/10 supaya terlihat “sedang dipilih” --}}

        <a href="{{ route('admin.users.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.users.*') ? 'bg-white/10' : '' }}">
            Users
        </a>
        {{-- Link ke manajemen user (admin/kasir) --}}

        <a href="{{ route('admin.providers.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.providers.*') ? 'bg-white/10' : '' }}">
            Providers
        </a>
        {{-- Link ke data provider (Telkomsel, XL, OVO, DANA, dll) --}}

        <a href="{{ route('admin.products.index') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.products.*') ? 'bg-white/10' : '' }}">
            Products
        </a>
        {{-- Link ke data produk (pulsa/data/e-wallet) --}}

        {{-- Transaksi (Accordion) --}}
        <details class="rounded-lg" {{ $isTrxOpen ? 'open' : '' }}>
            {{-- details + summary dipakai untuk accordion tanpa JS
                 Jika $isTrxOpen true, atribut "open" ditambahkan -> otomatis terbuka --}}

            <summary
                class="flex items-center justify-between px-3 py-2 list-none rounded-lg cursor-pointer select-none hover:bg-white/10">
                {{-- summary = header accordion yang bisa diklik
                     list-none = hilangkan marker default
                     cursor-pointer = kursor tangan
                     select-none = teks tidak bisa terseleksi saat diklik
                     flex + justify-between = teks kiri, icon panah kanan --}}

                <span class="text-sm">Transaksi</span>

                <svg class="h-3.5 w-3.5 text-white/70 transition-transform duration-200 details-open:rotate-180"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
                {{-- Icon panah:
                     details-open:rotate-180 = kalau accordion terbuka, panah diputar 180 derajat
                     transition-transform duration-200 = animasi halus --}}
            </summary>

            <div class="pl-3 mt-1 space-y-1 border-l border-white/10">
                {{-- Isi submenu transaksi:
                     pl-3 + border-l = ada garis kiri sebagai penanda submenu --}}

                <a href="{{ route('admin.trx.pulsa.index') }}"
                    class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.trx.pulsa.*') ? 'bg-white/10' : '' }}">
                    Pulsa/Data
                </a>
                {{-- Link transaksi pulsa & data --}}

                <a href="{{ route('admin.trx.ewallet.index') }}"
                    class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.trx.ewallet.*') ? 'bg-white/10' : '' }}">
                    E-Wallet
                </a>
                {{-- Link transaksi e-wallet --}}

                <a href="{{ route('admin.trx.pln.index') }}"
                    class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.trx.pln.*') ? 'bg-white/10' : '' }}">
                    Listrik
                </a>
                {{-- Link transaksi listrik/PLN --}}
            </div>
        </details>

        <div class="pt-1"></div>
        {{-- Spacer kecil supaya jarak menu lebih enak dilihat --}}

        <a href="{{ route('admin.laporan') }}"
            class="block rounded-lg px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.laporan') ? 'bg-white/10' : '' }}">
            Laporan
        </a>
        {{-- Link ke halaman laporan (rekap omzet/profit/top produk, dll) --}}
    </nav>

    <div class="px-4 py-3 border-t border-white/10 text-[11px] text-white/60 truncate">
        {{ config('app.name') }}
        {{-- Footer sidebar (nama aplikasi), ditaruh di bawah dan tetap terlihat --}}
    </div>
</aside>
