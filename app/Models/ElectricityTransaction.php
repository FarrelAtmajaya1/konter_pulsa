<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectricityTransaction extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena nama tabelnya tidak mengikuti default Laravel (biasanya "electricity_transactions"),
    // maka harus ditulis manual.
    protected $table = 'konter_electricity_transactions';

    // Daftar kolom yang boleh diisi melalui mass assignment (create/update pakai array).
    // Ini dipakai agar:
    // - lebih aman (mencegah field lain terisi tanpa sengaja)
    // - memudahkan saat create([...]) atau update([...])
    protected $fillable = [
        'user_id',          // kasir yang membuat transaksi listrik
        'customer_id',      // kode pelanggan internal (misal CSTxxxx)
        'meter_number',     // nomor meter / ID pelanggan PLN
        'type',             // prabayar / pascabayar
        'nominal',          // nominal yang dibeli/dibayar (tanpa admin fee)
        'admin_fee',        // biaya admin (keuntungan)
        'total_amount',     // total yang dibayar (nominal + admin fee)
        'status',           // pending / success / failed
        'transaction_code', // kode transaksi unik (misal TRX-PLN-...)
        'token',            // token listrik (hanya prabayar), bisa null
        'pln_ref_id'        // referensi PLN (misal PLN-XXXX), bisa null
    ];

    public function user()
    {
        // Relasi: setiap transaksi listrik "milik" satu user (kasir).
        // belongsTo(User::class) artinya kolom user_id pada transaksi mengarah ke tabel users.
        //
        // withDefault(...) artinya: kalau user-nya sudah dihapus,
        // relasi user tidak akan null, tapi diganti data default ini.
        // Tujuannya: halaman laporan/struk tidak error dan tetap bisa tampil
        // walaupun akun kasir sudah tidak ada.
        return $this->belongsTo(User::class)->withDefault([
            'name' => '(Kasir dihapus)',
            'email' => '-',
        ]);
    }
}
