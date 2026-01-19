@extends('layouts.admin')

@section('title', 'Admin • Trx Pulsa')
@section('header', 'Transaksi Pulsa')
@section('subheader', 'List semua transaksi pulsa + update status')

@section('content')
    <x-card>
        <form method="GET" class="flex flex-col md:flex-row md:items-end gap-3 mb-4">
            <div class="flex-1">
                <label class="text-sm text-konter-muted">Cari</label>
                <input name="q" value="{{ request('q') }}" class="input-base w-full mt-1"
                    placeholder="Kode / No HP / Nama kasir / Produk / Provider">
            </div>

            <div class="w-full md:w-48">
                <label class="text-sm text-konter-muted">Tanggal</label>
                <input type="date" name="date" value="{{ request('date') }}" class="input-base w-full mt-1">
            </div>

            <div class="w-full md:w-48">
                <label class="text-sm text-konter-muted">Status</label>
                <select name="status" class="input-base w-full mt-1">
                    <option value="">Semua</option>
                    @foreach (['pending', 'success', 'failed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button class="btn-secondary" type="submit">Terapkan</button>
                <a class="btn-secondary" href="{{ route('admin.trx.pulsa.index') }}">Reset</a>
            </div>
        </form>


        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Kasir</th>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">No HP</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $t)
                        <tr class="table-row">
                            <td class="px-4 py-3 font-mono text-xs">{{ $t->transaction_code }}</td>
                            <td class="px-4 py-3">{{ $t->user?->name }} (#{{ $t->user_id }})</td>
                            <td class="px-4 py-3">{{ $t->product?->provider?->name }} • {{ $t->product?->nominal }}</td>
                            <td class="px-4 py-3">{{ $t->customer_phone }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($t->amount) }}</td>
                            <td class="px-4 py-3"><x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge></td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.trx.pulsa.status', $t->id) }}"
                                    class="flex justify-end gap-2">
                                    @csrf @method('PUT')
                                    <select name="status" class="input-base">
                                        @foreach (['pending', 'success', 'failed'] as $s)
                                            <option value="{{ $s }}" @selected($t->status === $s)>
                                                {{ $s }}</option>
                                        @endforeach
                                    </select>
                                    <x-button variant="primary" type="submit">Simpan</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </x-card>
@endsection
