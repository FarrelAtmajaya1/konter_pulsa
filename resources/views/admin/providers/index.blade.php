@extends('layouts.admin')

@section('title', 'Admin • Providers')
@section('header', 'Providers')
@section('subheader', 'Provider untuk produk pulsa/data/E-wallet')

@section('content')
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Daftar Providers</div>
            <a href="{{ route('admin.providers.create') }}" class="btn-primary">+ Tambah</a>
        </div>

        <form method="GET" class="flex flex-col md:flex-row md:items-end gap-3 mb-4">
            <div class="flex-1">
                <label class="text-sm text-konter-muted">Cari</label>
                <input name="q" value="{{ request('q') }}" class="input-base w-full mt-1" placeholder="Nama provider">
            </div>

            <div class="w-full md:w-60">
                <label class="text-sm text-konter-muted">Tipe</label>
                <select name="type" class="input-base w-full mt-1">
                    <option value="">Semua</option>
                    @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                        <option value="{{ $t }}" @selected(request('type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button class="btn-secondary" type="submit">Terapkan</button>
                <a class="btn-secondary" href="{{ route('admin.providers.index') }}">Reset</a>
            </div>
        </form>


        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($providers as $p)
                        <tr class="table-row">
                            <td class="px-4 py-3">{{ $p->name }}</td>
                            <td class="px-4 py-3"><x-badge status="info">{{ $p->type }}</x-badge></td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a class="btn-secondary" href="{{ route('admin.providers.edit', $p->id) }}">Edit</a>
                                <form class="inline" method="POST" action="{{ route('admin.providers.destroy', $p->id) }}"
                                    onsubmit="return confirm('Hapus provider ini?')">
                                    @csrf @method('DELETE')
                                    <x-button variant="danger" type="submit">Hapus</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $providers->links() }}</div>
    </x-card>
@endsection
