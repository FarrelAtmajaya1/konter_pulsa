@extends('layouts.admin')

@section('title', 'Admin • Trx Listrik')
@section('header', 'Transaksi Listrik')
@section('subheader', 'List semua transaksi listrik + update status')

@section('content')
    <x-card>
        <form class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-4">
            <div>
                <label class="text-xs text-konter-muted">Status</label>
                <select name="status" class="input-base mt-1 w-full">
                    <option value="">Semua</option>
                    @foreach (['success', 'pending', 'failed'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs text-konter-muted">Kasir </label>
                <input name="user_id" value="{{ request('user_id') }}" class="input-base mt-1 w-full" placeholder="opsional">
            </div>
            <div>
                <label class="text-xs text-konter-muted">Dari</label>
                <input type="date" name="from" value="{{ request('from') }}" class="input-base mt-1 w-full">
            </div>
            <div>
                <label class="text-xs text-konter-muted">Sampai</label>
                <input type="date" name="to" value="{{ request('to') }}" class="input-base mt-1 w-full">
            </div>
            <div class="flex items-end gap-2">
                <x-button variant="secondary" type="submit">Filter</x-button>
                <a class="btn-secondary" href="{{ route('admin.trx.pln.index') }}">Reset</a>
            </div>
        </form>

        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Kasir</th>
                        <th class="px-4 py-3 text-left">Customer</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">PLN Ref</th>
                        <th class="px-4 py-3 text-left">Token</th>
                        <th class="px-4 py-3 text-right">Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $t)
                        <tr class="table-row">
                            <td class="px-4 py-3 font-mono text-xs">{{ $t->transaction_code }}</td>
                            <td class="px-4 py-3">{{ $t->user?->name }} (#{{ $t->user_id }})</td>
                            <td class="px-4 py-3">{{ $t->customer_id }} • {{ $t->meter_number }}</td>
                            <td class="px-4 py-3"><x-badge status="info">{{ $t->type }}</x-badge></td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($t->total_amount) }}</td>
                            <td class="px-4 py-3"><x-badge :status="$t->status">{{ strtoupper($t->status) }}</x-badge></td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $t->pln_ref_id ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $t->token ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('admin.trx.pln.status', $t->id) }}"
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
