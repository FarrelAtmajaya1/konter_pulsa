{{-- resources/views/kasir/transaksi/listrik/create.blade.php --}}
@extends('layouts.kasir')

@section('title', 'Kasir • Buat Transaksi Listrik')
@section('header', 'Buat Transaksi Listrik')
@section('subheader', 'Customer ID dibuat otomatis.')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('kasir.trx.pln.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- CUSTOMER ID (auto from controller) --}}
                <div>
                    <label class="text-sm text-konter-muted">Customer ID</label>
                    <input name="customer_id" value="{{ old('customer_id', $customerId) }}" class="input-base w-full mt-1"
                        readonly>
                    @error('customer_id')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                    <div class="text-xs text-konter-muted mt-1">Otomatis dibuat sistem (max 15 karakter).</div>
                </div>

                <div>
                    <label class="text-sm text-konter-muted">No. Meter</label>
                    <input name="meter_number" value="{{ old('meter_number') }}" class="input-base w-full mt-1"
                        placeholder="contoh: 1234567890">
                    @error('meter_number')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Tipe</label>
                    <select name="type" class="input-base w-full mt-1">
                        <option value="prabayar" @selected(old('type') === 'prabayar')>Prabayar</option>
                        <option value="pascabayar" @selected(old('type') === 'pascabayar')>Pascabayar</option>
                    </select>
                    @error('type')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Nominal</label>
                    <input type="number" name="nominal" value="{{ old('nominal') }}" class="input-base w-full mt-1"
                        min="1000" step="1000" placeholder="contoh: 50000">
                    @error('nominal')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                    <div class="text-xs text-konter-muted mt-1">Total = nominal + admin fee (otomatis).</div>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-button variant="primary" type="submit">Simpan (Pending)</x-button>
                <a href="{{ route('kasir.trx.pln.index') }}" class="btn-secondary">Kembali</a>
            </div>
        </form>
    </x-card>
@endsection
