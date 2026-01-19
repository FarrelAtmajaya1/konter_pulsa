@extends('layouts.admin')

@section('title', 'Admin • Products')
@section('header', 'Products')
@section('subheader', 'Master produk (termasuk modal & stok)')

@section('content')
    <x-card>
        <div class="flex items-center justify-between mb-4">
            <div class="font-semibold">Daftar Produk</div>
            <a href="{{ route('admin.products.create') }}" class="btn-primary">+ Tambah</a>
        </div>

        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-3 mb-4">
            <form method="GET" action="{{ route('admin.products.index') }}"
                class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-2">

                <div>
                    <label class="text-sm text-konter-muted">Cari</label>
                    <input type="text" name="q" value="{{ request('q') }}" class="input-base w-full mt-1"
                        placeholder="Nama / nominal / provider...">
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Tipe</label>
                    <select id="type" name="type" class="input-base w-full mt-1">
                        <option value="">Semua</option>
                        @foreach (['pulsa', 'data', 'e_wallet'] as $t)
                            <option value="{{ $t }}" @selected(request('type') === $t)>{{ strtoupper($t) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="text-sm text-konter-muted">Provider</label>
                    <select id="provider" name="provider" class="input-base w-full mt-1">
                        <option value="">Semua</option>
                        @foreach ($providers as $p)
                            <option value="{{ $p->id }}" data-type="{{ $p->type }}"
                                @selected((string) request('provider') === (string) $p->id)>
                                {{ $p->name }} ({{ $p->type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2">
                    <button class="btn-secondary" type="submit">Terapkan</button>
                    <a class="btn-secondary" href="{{ route('admin.products.index') }}">Reset</a>
                </div>
            </form>

        </div>


        <div class="table-base">
            <table class="w-full">
                <thead class="table-head">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Provider</th>
                        <th class="px-4 py-3 text-left">Tipe</th>
                        <th class="px-4 py-3 text-right">Nominal</th>
                        <th class="px-4 py-3 text-right">Price</th>
                        <th class="px-4 py-3 text-right">Modal</th>
                        <th class="px-4 py-3 text-right">Stock</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $prd)
                        <tr class="table-row">
                            <td class="px-4 py-3">{{ $prd->name }}</td>
                            <td class="px-4 py-3">{{ $prd->provider?->name }}</td>
                            <td class="px-4 py-3"><x-badge status="info">{{ $prd->type }}</x-badge></td>
                            <td class="px-4 py-3 text-right">{{ number_format($prd->nominal) }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($prd->price) }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($prd->modal) }}</td>
                            <td class="px-4 py-3 text-right">{{ $prd->stock }}</td>
                            <td class="px-4 py-3 text-right space-x-2">
                                <a class="btn-secondary" href="{{ route('admin.products.edit', $prd->id) }}">Edit</a>
                                <form class="inline" method="POST"
                                    action="{{ route('admin.products.destroy', $prd->id) }}"
                                    onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf @method('DELETE')
                                    <x-button variant="danger" type="submit">Hapus</x-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </x-card>
@endsection


@push('scripts')
    <script>
        (function() {
            const typeEl = document.getElementById('type');
            const providerEl = document.getElementById('provider');
            if (!typeEl || !providerEl) return;

            function filterProviderByType(t) {
                Array.from(providerEl.options).forEach((opt, idx) => {
                    if (idx === 0) return; // "Semua"
                    opt.hidden = !!t && opt.dataset.type !== t;
                });

                // kalau provider yang kepilih gak sesuai, reset
                const selected = providerEl.options[providerEl.selectedIndex];
                if (t && selected?.dataset?.type && selected.dataset.type !== t) {
                    providerEl.value = '';
                }
            }

            // 1) TYPE -> filter provider
            typeEl.addEventListener('change', function() {
                filterProviderByType(typeEl.value);
            });

            // 2) PROVIDER -> set type mengikuti provider
            providerEl.addEventListener('change', function() {
                const selected = providerEl.options[providerEl.selectedIndex];
                const pType = selected?.dataset?.type || '';

                // kalau pilih "Semua" provider, jangan paksa type (biarin user)
                if (!pType) return;

                // set type sesuai provider, lalu filter provider biar konsisten
                if (typeEl.value !== pType) {
                    typeEl.value = pType;
                }
                filterProviderByType(pType);
            });

            // init: kalau ada provider terpilih dari query, set type ikut provider
            const initSelected = providerEl.options[providerEl.selectedIndex];
            const initPType = initSelected?.dataset?.type || '';
            if (initPType) {
                typeEl.value = initPType;
            }
            filterProviderByType(typeEl.value);
        })();
    </script>
@endpush
