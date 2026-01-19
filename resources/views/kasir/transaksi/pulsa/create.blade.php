
@extends('layouts.kasir')

@section('title', 'Kasir • Buat Transaksi Pulsa')

@section('content')
  <div class="flex items-center justify-between mb-4">
    <div>
      <div class="text-xl font-semibold">Buat Transaksi Pulsa</div>
      <div class="text-sm text-konter-muted">Pilih produk, isi nomor pelanggan, simpan sebagai PENDING.</div>
    </div>
    <a href="{{ route('kasir.trx.pulsa.index') }}" class="btn-secondary">Kembali</a>
  </div>

  <x-card>
    <form method="POST" action="{{ route('kasir.trx.pulsa.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="text-sm text-konter-muted">Produk Pulsa</label>
        <select name="product_id" class="input-base w-full mt-1" required>
          <option value="">-- pilih produk --</option>
          @foreach($products as $p)
            <option value="{{ $p->id }}" @selected(old('product_id')==$p->id)>
              {{ $p->provider?->name }} • {{ number_format($p->nominal) }} • Harga: Rp {{ number_format($p->price) }} • Stok: {{ $p->stock }}
            </option>
          @endforeach
        </select>
        @error('product_id') <div class="text-sm text-konter-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-sm text-konter-muted">No HP Pelanggan</label>
        <input name="customer_phone" value="{{ old('customer_phone') }}" class="input-base w-full mt-1" placeholder="08xxxxxxxxxx" required>
        @error('customer_phone') <div class="text-sm text-konter-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="flex justify-end">
        <x-button variant="primary" type="submit">Buat (Pending)</x-button>
      </div>
    </form>
  </x-card>
@endsection
