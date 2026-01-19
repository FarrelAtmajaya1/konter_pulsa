@extends('layouts.admin')
{{-- File ini adalah halaman "Audit Log" untuk admin.
     Dia "menumpang" layout utama admin (layouts/admin.blade.php),
     jadi yang di sini hanya isi konten spesifik halaman audit. --}}

@section('title', 'Admin • Audit Log')
{{-- Mengisi @yield('title') di layout admin -> judul tab browser jadi "Admin • Audit Log" --}}

@section('header', 'Audit Log')
{{-- Mengisi bagian header (judul halaman) di layout admin --}}

@section('subheader', 'Riwayat perubahan transaksi (siapa ubah apa, kapan, transaksi mana).')
{{-- Mengisi subheader/penjelasan singkat di header halaman --}}

@section('content')
    {{-- Semua isi utama halaman dimasukkan ke section "content" --}}
    <x-card>
        {{-- <x-card> = komponen Blade (UI wrapper kartu) untuk membuat tampilan rapi --}}

        <form class="grid grid-cols-1 gap-3 mb-4 md:grid-cols-6">
            {{-- Form filter audit log.
           - grid-cols-1: di mobile satu kolom
           - md:grid-cols-6: di layar medium ke atas jadi 6 kolom
           - gap-3: jarak antar field
           - mb-4: margin bawah agar ada jarak ke tabel --}}

            <div class="md:col-span-2">
                {{-- Field pertama mengambil 2 kolom saat layar md ke atas --}}
                <label class="text-xs text-konter-muted">Cari (kode/status/catatan)</label>
                <input name="q" value="{{ request('q') }}" class="w-full mt-1 input-base"
                    placeholder="TRX-... / success / failed ...">
                {{-- name="q" = parameter query pencarian
             value="{{ request('q') }}" = menjaga nilai input tetap tampil setelah submit
             input-base = class styling input
             placeholder = contoh keyword yang bisa dicari --}}
            </div>

            <div>
                <label class="text-xs text-konter-muted">Tipe</label>
                <select name="type" class="w-full mt-1 input-base">
                    <option value="">Semua</option>
                    @foreach (['pulsa', 'listrik', 'e_wallet'] as $t)
                        <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
                {{-- Dropdown tipe transaksi:
             - value kosong = semua tipe
             - @selected(...) = otomatis memilih option sesuai query param type --}}
            </div>

            <div>
                <label class="text-xs text-konter-muted">Kasir (pemilik)</label>
                <input name="kasir" value="{{ request('kasir') }}" class="w-full mt-1 input-base"
                    placeholder="nama kasir">
                {{-- Filter berdasarkan nama kasir pemilik transaksi (owner_user_id) --}}
            </div>

            <div>
                <label class="text-xs text-konter-muted">Diubah oleh</label>
                <input name="actor" value="{{ request('actor') }}" class="w-full mt-1 input-base"
                    placeholder="nama pengubah">
                {{-- Filter berdasarkan nama orang yang mengubah status (actor_id) --}}
            </div>

            <div class="flex items-end gap-2">
                {{-- Tombol aksi filter --}}
                <x-button variant="secondary" type="submit">Filter</x-button>
                {{-- Submit form => reload halaman dengan query string filter --}}
                <a href="{{ route('admin.audit.index') }}" class="btn-secondary">Reset</a>
                {{-- Reset = kembali ke halaman audit tanpa query filter --}}
            </div>

            <div>
                <label class="text-xs text-konter-muted">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="w-full mt-1 input-base">
                {{-- Filter tanggal mulai (from) --}}
            </div>

            <div>
                <label class="text-xs text-konter-muted">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="w-full mt-1 input-base">
                {{-- Filter tanggal akhir (to) --}}
            </div>
        </form>

        <div class="table-base">
            {{-- Wrapper styling tabel (biasanya border, rounded, overflow, dll) --}}
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-left">Kode Transaksi</th>
                        <th class="px-4 py-3 text-left">Kasir (Pemilik)</th>
                        <th class="px-4 py-3 text-left">Diubah oleh</th>
                        <th class="px-4 py-3 text-left">Perubahan</th>
                        <th class="px-4 py-3 text-left">Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $e)
                        {{-- @forelse = loop data jika ada, kalau kosong masuk ke @empty --}}
                        @php
                            // nameMap dikirim dari controller:
                            // - key = user_id
                            // - value = user name
                            //
                            // owner_user_id = kasir pemilik transaksi
                            // actor_id = orang yang melakukan perubahan status
                            $ownerName = $e['owner_user_id'] ?? null ? $nameMap[$e['owner_user_id']] ?? '-' : '-';
                            $actorName = $e['actor_id'] ?? null ? $nameMap[$e['actor_id']] ?? '-' : '-';
                        @endphp

                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm">{{ $e['ts'] ?? '-' }}</td>
                            {{-- Waktu log (timestamp) --}}

                            <td class="px-4 py-3 text-sm">{{ $e['trx_type'] ?? '-' }}</td>
                            {{-- Jenis transaksi: pulsa / listrik / e_wallet --}}

                            <td class="px-4 py-3 font-mono text-xs">{{ $e['trx_code'] ?? '-' }}</td>
                            {{-- Kode transaksi, pakai font mono biar rapih seperti kode --}}

                            <td class="px-4 py-3">{{ $ownerName }}</td>
                            {{-- Nama kasir pemilik transaksi (diambil dari nameMap) --}}

                            <td class="px-4 py-3">
                                {{ $actorName }}
                                <span class="text-xs text-konter-muted">({{ $e['actor_role'] ?? '-' }})</span>
                            </td>
                            {{-- Nama yang mengubah + role-nya (admin/kasir) --}}

                            <td class="px-4 py-3">
                                @if (isset($e['old_status'], $e['new_status']))
                                    {{-- Jika log berisi perubahan status:
                       tampilkan status lama -> status baru memakai badge --}}
                                    <x-badge :status="$e['old_status']">{{ $e['old_status'] }}</x-badge>
                                    <span class="mx-1">→</span>
                                    <x-badge :status="$e['new_status']">{{ $e['new_status'] }}</x-badge>
                                @else
                                    {{-- Kalau bukan perubahan status (misal event lain),
                       tampilkan nama event-nya --}}
                                    {{ $e['event'] ?? '-' }}
                                @endif
                            </td>

                            <td class="px-4 py-3 text-sm">{{ $e['note'] ?? '-' }}</td>
                            {{-- Catatan opsional dari form update status (kalau ada) --}}
                        </tr>
                    @empty
                        {{-- Kalau tidak ada data log --}}
                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm text-konter-muted" colspan="7">Belum ada log.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
        {{-- Pagination Laravel.
         links() membuat tombol prev/next + nomor halaman,
         query string tetap terbawa karena controller pakai withQueryString() --}}
    </x-card>
@endsection
