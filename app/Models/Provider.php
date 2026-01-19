<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provider extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena tabelnya bernama "konter_providers" (bukan default "providers"),
    // maka harus ditulis manual.
    protected $table = 'konter_providers';

    // Kolom yang boleh diisi lewat mass assignment (create/update pakai array).
    // Provider hanya butuh:
    // - name : nama provider (Telkomsel, XL, DANA, OVO, dll)
    // - type : tipe provider untuk kategori produk (pulsa / data / e_wallet)
    protected $fillable = ['name', 'type'];

    public function products()
    {
        // Relasi: 1 provider punya banyak produk.
        // hasMany(Product::class, 'provider_id') artinya:
        // tabel konter_products punya kolom provider_id yang menunjuk ke provider ini.
        return $this->hasMany(Product::class, 'provider_id');
    }
}
