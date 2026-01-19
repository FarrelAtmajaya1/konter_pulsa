@extends('layouts.admin')

@section('title', 'Admin • Create Provider')
@section('header', 'Tambah Provider')
@section('subheader', 'Provider untuk produk pulsa/data/E-wallet')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.providers.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="text-sm font-medium">Nama</label>
                <input name="name" value="{{ old('name') }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Tipe</label>
                <select name="type" class="input-base mt-1 w-full" required>
                    <option value="pulsa">pulsa</option>
                    <option value="data">data</option>
                    <option value="e_wallet">e_wallet</option>
                </select>
                @error('type')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <x-button variant="primary">Simpan</x-button>
                <a href="{{ route('admin.providers.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
