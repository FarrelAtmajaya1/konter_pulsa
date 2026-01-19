{{-- resources/views/kasir/transaksi/listrik/index.blade.php --}}
@extends('layouts.kasir')

@section('title', 'Kasir • Listrik')
@section('header', 'Transaksi Listrik')
@section('subheader')
    Daftar transaksi
    {{ request('date')
        ? \Carbon\Carbon::parse(request('date'))->locale('id')->translatedFormat('d F Y')
        : now()->locale('id')->translatedFormat('d F Y') }}
@endsection

@section('top_actions')
    <a href="{{ route('kasir.trx.pln.create') }}">
        <x-button variant="primary">+ Buat Transaksi</x-button>
    </a>
@endsection

@section('content')
    <x-card>
        {{-- FILTER --}}
        <form method="GET" action="{{ route('kasir.trx.pln.index') }}"
            class="flex flex-col md:flex-row md:items-end gap-3 mb-4">
            <div class="flex-1">
                <label class="text-sm text-konter-muted">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}" class="input-base w-full mt-1"
                    placeholder="Kode / meter / customer / ref PLN">
            </div>

            <div class="flex-1">
                <label class="text-sm text-konter-muted">Tanggal</label>
                <input type="date" name="date" value="{{ request('date', now()->toDateString()) }}"
                    class="input-base w-full mt-1">
            </div>

            <div class="flex gap-2">
                <button class="btn-secondary" type="submit">Tampilkan</button>
                <a class="btn-secondary" href="{{ route('kasir.trx.pln.index') }}">Hari ini</a>
            </div>
        </form>

        {{-- TABLE (RINGKAS) --}}
        <div class="table-base overflow-x-auto">
            <table class="w-full min-w-[820px]">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Pelanggan</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($items as $t)
                        <tr class="table-row align-top">
                            <td class="px-4 py-3">
                                <div class="text-sm">{{ $t->created_at->format('d/m/Y H:i') }}</div>
                                <div class="text-xs text-konter-muted font-mono">{{ $t->transaction_code }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="text-sm font-semibold">{{ $t->meter_number }}</div>
                                <div class="text-xs text-konter-muted">Customer ID: {{ $t->customer_id }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <span class="text-sm uppercase">{{ $t->type }}</span>
                                <div class="text-xs text-konter-muted">
                                    Nominal: Rp {{ number_format($t->nominal) }} • Fee: Rp
                                    {{ number_format($t->admin_fee) }}
                                </div>

                                {{-- DETAIL (default tertutup) --}}
                                <details class="mt-2">
                                    <summary
                                        class="text-xs text-konter-accent cursor-pointer select-none inline-flex items-center gap-1">
                                        Detail
                                        <span class="text-konter-muted">• Ref PLN & Token</span>
                                    </summary>

                                    <div class="mt-2 p-3 rounded-xl border border-konter-border bg-slate-50">
                                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-3">
                                            <div class="text-xs">
                                                <div class="text-konter-muted">Ref PLN</div>
                                                <div class="font-mono">{{ $t->pln_ref_id ?? '-' }}</div>
                                            </div>

                                            <div class="text-xs flex-1">
                                                <div class="text-konter-muted">Token (prabayar)</div>

                                                @if ($t->type === 'prabayar' && $t->status === 'success' && $t->token)
                                                    <div class="flex items-start gap-2">
                                                        <div class="font-mono break-all" id="token-{{ $t->id }}">
                                                            {{ $t->token }}</div>
                                                        <button type="button" class="btn-secondary px-2 py-1 text-xs"
                                                            onclick="navigator.clipboard.writeText(document.getElementById('token-{{ $t->id }}').innerText)">
                                                            Copy
                                                        </button>
                                                    </div>
                                                @else
                                                    <div class="text-konter-muted">-</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </details>
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="text-sm font-semibold">Rp {{ number_format($t->total_amount) }}</div>
                            </td>

                            <td class="px-4 py-3">
                                <x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge>
                            </td>

                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                    {{-- UPDATE STATUS hanya saat pending --}}
                                    @if ($t->status === 'pending')
                                        <form method="POST" action="{{ route('kasir.trx.pln.status', $t->id) }}"
                                            class="inline-flex items-center gap-2">
                                            @csrf @method('PUT')
                                            <select name="status" class="input-base">
                                                @foreach (['pending', 'success', 'failed'] as $s)
                                                    <option value="{{ $s }}" @selected($t->status === $s)>
                                                        {{ $s }}</option>
                                                @endforeach
                                            </select>
                                            <button class="btn-primary" type="submit">Simpan</button>
                                        </form>
                                    @endif

                                    @if ($t->status === 'success')
                                        <a target="_blank" href="{{ route('kasir.struk.listrik', [$t->id, 'auto' => 1]) }}"
                                            class="btn-secondary">
                                            Cetak
                                        </a>
                                    @endif



                                </div>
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
