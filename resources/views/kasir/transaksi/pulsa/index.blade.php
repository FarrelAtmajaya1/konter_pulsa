@extends('layouts.kasir')

@section('title', 'Kasir • Pulsa')

@section('header', 'Transaksi Pulsa')
@section('subheader')
    Daftar transaksi
    {{ request('date')
        ? \Carbon\Carbon::parse(request('date'))->locale('id')->translatedFormat('d F Y')
        : now()->locale('id')->translatedFormat('d F Y') }}
@endsection

{{-- tombol kanan atas ikut layout kasir (top_actions) --}}
@section('top_actions')
    <a href="{{ route('kasir.trx.pulsa.create') }}">
        <x-button variant="primary">+ Buat Transaksi</x-button>
    </a>
@endsection

@section('content')
    <x-card>
        {{-- Filter tanggal --}}
        <form method="GET" action="{{ route('kasir.trx.pulsa.index') }}"
            class="flex flex-col md:flex-row md:items-end gap-3 mb-4">
            <div class="flex-1">
                <label class="text-sm text-konter-muted">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}" class="input-base w-full mt-1"
                    placeholder="Kode / No. HP / Provider / Produk">
            </div>

            <div class="flex-1">
                <label class="text-sm text-konter-muted">Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                    class="input-base w-full mt-1">
            </div>

            <div class="flex gap-2">
                <button class="btn-secondary" type="submit">Tampilkan</button>
                <a class="btn-secondary" href="{{ route('kasir.trx.pulsa.index') }}">Hari ini</a>
            </div>
        </form>

        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">No HP</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $t)
                        <tr class="table-row">
                            <td class="px-4 py-3 font-mono text-xs">{{ $t->transaction_code }}</td>
                            <td class="px-4 py-3">{{ $t->product?->provider?->name }} •
                                {{ number_format($t->product?->nominal ?? 0) }}</td>
                            <td class="px-4 py-3">{{ $t->customer_phone }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($t->amount) }}</td>
                            <td class="px-4 py-3"><x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge></td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('kasir.trx.pulsa.status', $t->id) }}"
                                    class="flex justify-end gap-2">
                                    @csrf @method('PUT')
                                    <select name="status" class="input-base">
                                        @foreach (['pending', 'success', 'failed'] as $s)
                                            <option value="{{ $s }}" @selected($t->status === $s)>
                                                {{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <input name="note" class="input-base w-48" placeholder="catatan (opsional)">
                                    <x-button variant="primary" type="submit">Simpan</x-button>

                                    @if ($t->status === 'success')
                                        <a target="_blank" href="{{ route('kasir.struk.pulsa', [$t->id, 'auto' => 1]) }}"
                                            class="btn-secondary">
                                            Cetak
                                        </a>
                                    @endif


                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm text-konter-muted" colspan="6">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </x-card>
@endsection
