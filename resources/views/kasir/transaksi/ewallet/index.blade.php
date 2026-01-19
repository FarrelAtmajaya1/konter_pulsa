{{-- resources/views/kasir/transaksi/ewallet/index.blade.php --}}
@extends('layouts.kasir')

@section('title', 'Kasir • E-Wallet')
@section('header', 'Transaksi E-Wallet')
@section('subheader')
    Daftar transaksi
    {{ request('date')
        ? \Carbon\Carbon::parse(request('date'))->locale('id')->translatedFormat('d F Y')
        : now()->locale('id')->translatedFormat('d F Y') }}
@endsection

{{-- tombol kanan atas ikut layout kasir (top_actions) --}}
@section('top_actions')
    <a href="{{ route('kasir.trx.ewallet.create') }}">
        <x-button variant="primary">+ Buat Top Up</x-button>
    </a>
@endsection

@section('content')
    <x-card>


        {{-- FILTER --}}
        <form method="GET" action="{{ route('kasir.trx.ewallet.index') }}"
            class="flex flex-col md:flex-row md:items-end gap-3 mb-4">
            <div class="flex-1">
                <label class="text-sm text-konter-muted">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}" class="input-base w-full mt-1"
                    placeholder="Kode / tujuan / nama penerima / provider">
            </div>

            <div class="flex-1">
                <label class="text-sm text-konter-muted">Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                    class="input-base w-full mt-1">
            </div>

            <div class="flex gap-2">
                <button class="btn-secondary" type="submit">Tampilkan</button>
                <a class="btn-secondary" href="{{ route('kasir.trx.ewallet.index') }}">Hari ini</a>
            </div>
        </form>

        {{-- TABLE --}}
        <div class="table-base overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">Tujuan</th>
                        <th class="px-4 py-3 text-right">Bayar</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $t)
                        <tr class="table-row">
                            <td class="px-4 py-3">
                                <div class="font-mono text-xs">{{ $t->transaction_code }}</div>
                                <div class="text-xs text-konter-muted">{{ $t->created_at->format('d/m/Y H:i') }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold">
                                    {{ $t->product?->provider?->name ?? '-' }}
                                </div>
                                <div class="text-xs text-konter-muted">
                                    {{ $t->product?->name ?? 'E-Wallet' }} •
                                    {{ number_format($t->product?->nominal ?? 0) }}
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold">{{ $t->customer_phone }}</div>
                                <div class="text-xs text-konter-muted">
                                    {{ $t->eWalletTransaction?->recipient ?? '-' }}
                                </div>
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="text-sm font-semibold">Rp {{ number_format($t->amount) }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge>
                            </td>

                            <td class="px-4 py-3 text-right">
                                {{-- kalau sudah bukan pending, kasir tidak perlu lihat form besar (lebih clean) --}}
                                @if ($t->status === 'pending')
                                    <form method="POST" action="{{ route('kasir.trx.ewallet.status', $t->id) }}"
                                        class="flex flex-col md:flex-row md:items-center justify-end gap-2">
                                        @csrf @method('PUT')

                                        <select name="status" class="input-base">
                                            @foreach (['pending', 'success', 'failed'] as $s)
                                                <option value="{{ $s }}" @selected($t->status === $s)>
                                                    {{ $s }}</option>
                                            @endforeach
                                        </select>

                                        <input name="note" value="{{ old('note') }}" class="input-base md:w-48"
                                            placeholder="Catatan (opsional)">

                                        <x-button variant="primary" type="submit">Simpan</x-button>

                                    </form>
                                @else
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a target="_blank" href="{{ route('kasir.struk.ewallet', [$t->id, 'auto' => 1]) }}"
                                            class="btn-secondary">
                                            Cetak
                                        </a>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm text-konter-muted" colspan="6">
                                Belum ada transaksi e-wallet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </x-card>
@endsection
