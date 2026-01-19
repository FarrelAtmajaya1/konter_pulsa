@extends('layouts.admin')

@section('title', 'Admin • Transaksi E-Wallet')
@section('header', 'Transaksi E-Wallet')
@section('subheader', 'Monitoring semua top up e-wallet.')

@section('content')
    <x-card>
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-4">
            <div>
                <label class="text-sm text-konter-muted">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="input-base w-full mt-1">
            </div>
            <div>
                <label class="text-sm text-konter-muted">Status</label>
                <select name="status" class="input-base w-full mt-1">
                    <option value="">Semua</option>
                    @foreach (['success', 'pending', 'failed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-sm text-konter-muted">Kasir (nama)</label>
                <input name="kasir" value="{{ request('kasir') }}" class="input-base w-full mt-1"
                    placeholder="ketik nama...">
            </div>
            <div class="flex items-end gap-2">
                <button class="btn-primary" type="submit">Filter</button>
                <a class="btn-secondary" href="{{ route('admin.trx.ewallet.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Waktu</th>
                        <th class="px-4 py-3 text-left">Kasir</th>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Provider</th>
                        <th class="px-4 py-3 text-left">Tujuan</th>
                        <th class="px-4 py-3 text-right">Jumlah</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $t)
                        <tr class="table-row">
                            <td class="px-4 py-3 text-sm">{{ $t->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->user?->name ?? '-' }} (#{{ $t->user_id }})</td>
                            <td class="px-4 py-3 text-xs font-mono">{{ $t->transaction_code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $t->product?->provider?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                <div>{{ $t->customer_phone }}</div>
                                <div class="text-xs text-konter-muted">{{ $t->eWalletTransaction?->recipient ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right text-sm">Rp {{ number_format($t->amount) }}</td>
                            <td class="px-4 py-3"><x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge></td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.trx.ewallet.status', $t->id) }}"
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
                            </td>
                        </tr>
                    @empty
                        <tr class="table-row">
                            <td class="px-4 py-3 text-konter-muted" colspan="8">Belum ada transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </x-card>
@endsection
