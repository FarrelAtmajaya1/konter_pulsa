{{-- resources/views/admin/products/edit.blade.php --}}
@extends('layouts.admin')

@section('title', 'Admin • Edit Product')
@section('header', 'Edit Produk')
@section('subheader', 'Update master produk')

@section('content')
    <x-card>
        <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="text-sm text-konter-muted">Nama</label>
                <input name="name" value="{{ old('name', $product->name) }}" class="input-base mt-1 w-full" required>
                @error('name')
                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Type + Provider (sync) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-konter-muted">Tipe</label>
                    <select id="type" name="type" class="input-base w-full mt-1" required>
                        @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                            <option value="{{ $t }}" @selected(old('type', $product->type) === $t)>
                                {{ strtoupper($t) }}
                            </option>
                        @endforeach
                    </select>
                    @error('type')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Provider</label>
                    <select id="provider_id" name="provider_id" class="input-base w-full mt-1" required>
                        <option value="">Pilih provider</option>
                        @foreach ($providers as $p)
                            <option value="{{ $p->id }}" data-type="{{ $p->type }}"
                                @selected((string) old('provider_id', $product->provider_id) === (string) $p->id)>
                                {{ $p->name }} ({{ $p->type }})
                            </option>
                        @endforeach
                    </select>
                    @error('provider_id')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                    <div class="text-xs text-konter-muted mt-1">Provider otomatis mengikuti tipe.</div>
                </div>
            </div>

            {{-- Nominal / Price / Modal / Stock --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="text-sm text-konter-muted">Nominal</label>
                    <input name="nominal" type="number" min="1" value="{{ old('nominal', $product->nominal) }}"
                        class="input-base mt-1 w-full" required>
                    @error('nominal')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Price</label>
                    <input name="price" type="number" min="0" value="{{ old('price', $product->price) }}"
                        class="input-base mt-1 w-full" required>
                    @error('price')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Modal</label>
                    <input name="modal" type="number" min="0" value="{{ old('modal', $product->modal) }}"
                        class="input-base mt-1 w-full" required>
                    @error('modal')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Stock</label>
                    <input name="stock" type="number" min="0" value="{{ old('stock', $product->stock) }}"
                        class="input-base mt-1 w-full" required>
                    @error('stock')
                        <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="flex items-center gap-2">
                <x-button variant="primary" type="submit">Update</x-button>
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
            if (!typeEl || !providerEl) return;

            function filterProviders(t) {
                Array.from(providerEl.options).forEach((opt, idx) => {
                    if (idx === 0) return; // placeholder
                    opt.hidden = !!t && opt.dataset.type !== t;
                });

                const selected = providerEl.options[providerEl.selectedIndex];
                if (t && selected?.dataset?.type && selected.dataset.type !== t) {
                    providerEl.value = '';
                }
            }

            // TYPE -> filter provider
            typeEl.addEventListener('change', function() {
                filterProviders(typeEl.value);
            });

            // PROVIDER -> set type mengikuti provider
            providerEl.addEventListener('change', function() {
                const selected = providerEl.options[providerEl.selectedIndex];
                const pType = selected?.dataset?.type || '';
                if (!pType) return;

                if (typeEl.value !== pType) typeEl.value = pType;
                filterProviders(pType);
            });

            // init: kalau provider sudah kepilih, pakai tipe provider sebagai acuan
            const initSelected = providerEl.options[providerEl.selectedIndex];
            const initTypeFromProvider = initSelected?.dataset?.type || '';
            if (initTypeFromProvider) typeEl.value = initTypeFromProvider;

            filterProviders(typeEl.value);
        })();
    </script>
@endpush
