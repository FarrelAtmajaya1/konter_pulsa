@extends('layouts.admin')
{{-- Halaman ini menggunakan layout utama admin (sidebar + header + container konten).
     Jadi file ini hanya mengisi bagian judul/header dan konten laporan. --}}

@section('title', 'Admin • Laporan')
{{-- Mengisi judul tab browser melalui @yield('title') di layout admin --}}

@section('header', 'Laporan')
{{-- Mengisi judul header halaman (di bagian atas halaman) --}}

@section('subheader', 'Omzet & profit (produk + listrik) dengan breakdown per produk.')
{{-- Penjelasan singkat tujuan halaman laporan --}}

@section('content')
    <x-card>
        {{-- Komponen card untuk membungkus isi laporan agar rapi --}}

        <form method="GET" class="grid grid-cols-1 gap-3 mb-4 md:grid-cols-4">
            {{-- Form filter laporan menggunakan GET supaya parameter muncul di URL (mudah dibagikan/cetak).
           grid-cols-1 (mobile) dan md:grid-cols-4 (desktop). --}}

            <div>
                <label class="text-sm text-konter-muted">Dari</label>
                <input type="date" name="from" value="{{ request('from', $from) }}" class="w-full mt-1 input-base">
                {{-- Input tanggal mulai:
             request('from', $from) = ambil dari query string jika ada,
             kalau tidak ada gunakan default $from dari controller --}}
            </div>

            <div>
                <label class="text-sm text-konter-muted">Sampai</label>
                <input type="date" name="to" value="{{ request('to', $to) }}" class="w-full mt-1 input-base">
                {{-- Input tanggal akhir --}}
            </div>

            <div>
                <label class="text-sm text-konter-muted">Kasir (nama)</label>
                <input name="kasir" value="{{ request('kasir', $kasir) }}" class="w-full mt-1 input-base"
                    placeholder="opsional...">
                {{-- Filter opsional berdasarkan nama kasir.
             Jika diisi, laporan hanya menghitung transaksi sukses dari kasir tersebut. --}}
            </div>

            <div class="flex items-end gap-2">
                {{-- Tombol aksi di bar filter --}}
                <button class="btn-primary" type="submit">Terapkan</button>
                {{-- Terapkan filter => reload halaman dengan query from/to/kasir --}}

                <a class="btn-secondary" href="{{ route('admin.laporan') }}">Reset</a>
                {{-- Reset => kembali tanpa query filter --}}

                <a class="btn-secondary" href="{{ route('admin.laporan.pdf', request()->query()) }}">Cetak PDF</a>
                {{-- Cetak PDF:
             - route('admin.laporan.pdf', request()->query()) = kirim semua query yang sedang aktif
               (from, to, kasir) agar PDF sesuai filter yang dipilih --}}
            </div>
        </form>

        <div class="grid grid-cols-1 gap-3 mb-5 md:grid-cols-4">
            {{-- Bagian KPI ringkasan (kotak angka) untuk cepat melihat total.
           4 kotak di desktop, 1 kolom di mobile. --}}

            <div class="p-4 card">
                <div class="text-xs text-konter-muted">Total Omzet</div>
                <div class="text-xl font-semibold">Rp {{ number_format($totalOmzet) }}</div>
                {{-- totalOmzet = omzet produk + omzet listrik (hanya status success) --}}
            </div>

            <div class="p-4 card">
                <div class="text-xs text-konter-muted">Total Profit</div>
                <div class="text-xl font-semibold">Rp {{ number_format($totalProfit) }}</div>
                {{-- totalProfit = profit produk + profit listrik --}}
            </div>

            <div class="p-4 card">
                <div class="text-xs text-konter-muted">Omzet Produk</div>
                <div class="text-xl font-semibold">Rp {{ number_format($produkOmzet) }}</div>
                {{-- produkOmzet = total omzet transaksi produk (pulsa/data/e_wallet) --}}
            </div>

            <div class="p-4 card">
                <div class="text-xs text-konter-muted">Omzet Listrik</div>
                <div class="text-xl font-semibold">Rp {{ number_format($plnOmzet) }}</div>
                {{-- plnOmzet = total_amount dari transaksi listrik sukses --}}
            </div>
        </div>

        <div class="mb-5">
            <div class="mb-2 text-sm font-semibold">Ringkasan per Tipe Produk (Success)</div>
            {{-- Tabel ringkas per tipe produk untuk melihat performa tiap kategori --}}

            <div class="table-base">
                <table class="w-full">
                    <thead class="table-head">
                        <tr>
                            <th class="px-4 py-3 text-left">Tipe</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3 text-right">Omzet</th>
                            <th class="px-4 py-3 text-right">Profit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                            @php
                                // $byType dikirim dari controller (hasil query group by type).
                                // Kalau tipe tidak ada datanya, maka null dan fallback ke 0.
                                $row = $byType[$t] ?? null;
                                $qty = (int) ($row->qty ?? 0);
                                $omz = (int) ($row->omzet ?? 0);
                                $prf = (int) ($row->profit ?? 0);
                            @endphp

                            <tr class="table-row">
                                <td class="px-4 py-3">{{ $t }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($qty) }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($omz) }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($prf) }}</td>
                            </tr>
                            {{-- Setiap baris: tipe + jumlah transaksi sukses + omzet + profit --}}
                        @endforeach

                        <tr class="table-row">
                            <td class="px-4 py-3 font-semibold">Listrik</td>
                            <td class="px-4 py-3 text-right">{{ number_format($plnQty) }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($plnOmzet) }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($plnProfit) }}</td>
                        </tr>
                        {{-- Listrik ditampilkan terpisah karena tabel listrik berbeda (konter_electricity_transactions) --}}
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="mb-2 text-sm font-semibold">Total Penjualan per Produk (Success)</div>
            {{-- Tabel detail per produk:
           menampilkan produk apa yang paling laku dan profitnya berapa --}}

            <div class="table-base">
                <table class="w-full">
                    <thead class="table-head">
                        <tr>
                            <th class="px-4 py-3 text-left">Produk</th>
                            <th class="px-4 py-3 text-left">Provider</th>
                            <th class="px-4 py-3 text-left">Tipe</th>
                            <th class="px-4 py-3 text-right">Nominal</th>
                            <th class="px-4 py-3 text-right">Qty</th>
                            <th class="px-4 py-3 text-right">Omzet</th>
                            <th class="px-4 py-3 text-right">Profit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productRows as $r)
                            {{-- $productRows = hasil query group by product dari controller.
                   Isinya sudah berupa ringkasan:
                   - qty (jumlah transaksi sukses)
                   - omzet (SUM amount)
                   - profit (SUM amount - modal) --}}

                            <tr class="table-row">
                                <td class="px-4 py-3">{{ $r->product_name }}</td>
                                <td class="px-4 py-3">{{ $r->provider_name }}</td>
                                <td class="px-4 py-3">{{ $r->product_type }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($r->nominal) }}</td>
                                <td class="px-4 py-3 text-right">{{ number_format($r->qty) }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($r->omzet) }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format($r->profit) }}</td>
                            </tr>
                            {{-- Baris per produk: membantu admin tahu produk mana paling menghasilkan --}}
                        @empty
                            <tr class="table-row">
                                <td class="px-4 py-3 text-konter-muted" colspan="7">
                                    Tidak ada transaksi sukses di rentang tanggal.
                                </td>
                            </tr>
                            {{-- Jika laporan kosong (tidak ada transaksi success), tampilkan pesan ini --}}
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </x-card>
@endsection
