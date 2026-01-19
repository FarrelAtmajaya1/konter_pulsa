<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena tabelnya bernama "konter_products" (bukan default "products"),
    // maka harus ditulis manual.
    protected $table = 'konter_products';

    // Kolom yang boleh diisi lewat mass assignment (create/update pakai array).
    // Ini untuk keamanan (mencegah field lain terisi tanpa sengaja) dan memudahkan input.
    protected $fillable = [
        'name',        // nama produk (contoh: "Pulsa 10.000", "Data 5GB", "OVO 20.000")
        'type',        // jenis produk: pulsa / data / e_wallet
        'provider_id', // relasi ke provider (Telkomsel, Indosat, OVO, DANA, dll)
        'nominal',     // nominal produk (misal 10000, 20000, 50000)
        'price',       // harga jual ke pelanggan
        'modal',       // harga modal (biaya beli dari supplier)
        'stock'        // stok tersedia (berapa kali produk bisa dijual)
    ];

    public function provider()
    {
        // Relasi: setiap product punya satu provider.
        // belongsTo artinya kolom provider_id pada products mengarah ke id di tabel providers.
        return $this->belongsTo(Provider::class, 'provider_id');
    }
}
