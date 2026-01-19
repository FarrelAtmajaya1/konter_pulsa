@extends('layouts.admin')

@section('title', 'Admin • Edit Provider')
@section('header', 'Edit Provider')
@section('subheader', 'Update informasi provider pulsa/data/E-wallet.')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.providers.update', $provider->id) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="text-sm font-medium">Nama</label>
                <input name="name" value="{{ old('name', $provider->name) }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div>
                <label class="text-sm font-medium">Tipe</label>
                <select name="type" class="input-base mt-1 w-full" required>
                    <option value="pulsa" @selected(old('type', $provider->type) === 'pulsa')>pulsa</option>
                    <option value="data" @selected(old('type', $provider->type) === 'data')>data</option>
                    <option value="e_wallet" @selected(old('type', $provider->type) === 'e_wallet')>e_wallet</option>
                </select>
                @error('type')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="flex gap-2">
                <x-button variant="primary">Update</x-button>
                <a href="{{ route('admin.providers.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
@endsection
