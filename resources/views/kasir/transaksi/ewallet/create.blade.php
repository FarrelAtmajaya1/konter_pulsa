
@extends('layouts.kasir')

@section('title', 'Kasir • Buat Transaksi E-Wallet')

@section('content')
  <x-card>
    <form method="POST" action="{{ route('kasir.trx.ewallet.store') }}" class="space-y-4">
      @csrf

      <div>
        <label class="text-sm text-konter-muted">Produk E-Wallet</label>
        <select name="product_id" class="input-base w-full mt-1" required>
          <option value="">-- pilih produk --</option>
          @foreach($products as $p)
            <option value="{{ $p->id }}" @selected(old('product_id')==$p->id)>
              {{ $p->provider?->name }} • {{ number_format($p->nominal) }} • Harga: Rp {{ number_format($p->price) }}
            </option>
          @endforeach
        </select>
        @error('product_id') <div class="text-sm text-konter-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-sm text-konter-muted">No Tujuan</label>
        <input name="customer_phone" value="{{ old('customer_phone') }}" class="input-base w-full mt-1" placeholder="08xxxxxxxxxx" required>
        @error('customer_phone') <div class="text-sm text-konter-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div>
        <label class="text-sm text-konter-muted">Nama/ID Penerima (opsional di dunia nyata, tapi kita simpan)</label>
        <input name="recipient" value="{{ old('recipient') }}" class="input-base w-full mt-1" placeholder="Nama akun / catatan tujuan" required>
        @error('recipient') <div class="text-sm text-konter-danger mt-1">{{ $message }}</div> @enderror
      </div>

      <div class="flex items-center justify-between">
        <a href="{{ route('kasir.trx.ewallet.index') }}" class="btn-secondary">Kembali</a>
        <x-button variant="primary" type="submit">Buat (Pending)</x-button>
      </div>
    </form>
  </x-card>
@endsection
