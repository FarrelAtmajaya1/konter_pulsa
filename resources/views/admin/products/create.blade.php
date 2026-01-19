@extends('layouts.admin')

@section('title', 'Admin • Create Product')
@section('header', 'Tambah Produk')
@section('subheader', 'Produk pulsa/data/e_wallet')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.products.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium">Nama</label>
                <input name="name" value="{{ old('name') }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-konter-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <select id="type" name="type" class="input-base w-full mt-1">
                    @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                        <option value="{{ $t }}" @selected(old('type') === $t)>{{ $t }}</option>
                    @endforeach
                </select>

                <select id="provider_id" name="provider_id" class="input-base w-full mt-1">
                    <option value="">Pilih provider</option>
                    @foreach ($providers as $p)
                        <option value="{{ $p->id }}" data-type="{{ $p->type }}" @selected(old('provider_id') == $p->id)>
                            {{ $p->name }} ({{ $p->type }})
                        </option>
                    @endforeach
                </select>

            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-sm font-medium">Nominal</label>
                    <input name="nominal" type="number" value="{{ old('nominal', 10000) }}" class="input-base mt-1 w-full"
                        required>
                </div>
                <div>
                    <label class="text-sm font-medium">Price</label>
                    <input name="price" type="number" value="{{ old('price', 12000) }}" class="input-base mt-1 w-full"
                        required>
                </div>
                <div>
                    <label class="text-sm font-medium">Modal</label>
                    <input name="modal" type="number" value="{{ old('modal', 11000) }}" class="input-base mt-1 w-full"
                        required>
                </div>
                <div>
                    <label class="text-sm font-medium">Stock</label>
                    <input name="stock" type="number" value="{{ old('stock', 10) }}" class="input-base mt-1 w-full"
                        required>
                </div>
            </div>

            <div class="flex gap-2">
                <x-button variant="primary">Simpan</x-button>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </x-card>
@endsection

@push('scripts')
    <script>
        (function() {
            const typeEl = document.getElementById('type');
            const providerEl = document.getElementById('provider_id');

            function apply() {
                const t = typeEl.value;
                let anyVisible = false;

                Array.from(providerEl.options).forEach((opt, idx) => {
                    if (idx === 0) return; // placeholder
                    const ok = opt.dataset.type === t;
                    opt.hidden = !ok;
                    if (ok) anyVisible = true;
                });

                const selected = providerEl.options[providerEl.selectedIndex];
                if (selected && selected.dataset && selected.dataset.type && selected.dataset.type !== t) {
                    providerEl.value = '';
                }

                // kalau tidak ada provider sesuai tipe, tetap biarkan kosong (admin harus buat provider dulu)
                if (!anyVisible) providerEl.value = '';
            }

            typeEl.addEventListener('change', apply);
            apply();
        })();
    </script>
@endpush
