<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena tabelnya bernama "konter_transactions" (bukan default "transactions"),
    // maka harus ditulis manual.
    protected $table = 'konter_transactions';

    // Kolom yang boleh diisi lewat mass assignment (create/update pakai array).
    // Ini dipakai agar lebih aman dan memudahkan saat Transaction::create([...]).
    protected $fillable = [
        'user_id',          // kasir yang membuat transaksi
        'product_id',       // produk yang dibeli (pulsa/data/e_wallet)
        'customer_phone',   // nomor tujuan (hp pelanggan / tujuan e-wallet)
        'amount',           // nominal bayar (biasanya harga jual produk)
        'status',           // pending / success / failed
        'transaction_code'  // kode transaksi unik (TRX-...)
    ];


    public function user()
    {
        // Relasi: transaksi ini "milik" satu user (kasir).
        //
        // withDefault(...) artinya jika user/kasirnya sudah dihapus,
        // relasi user tidak jadi null, tapi diganti data default ini.
        // Tujuannya agar laporan/struk tetap bisa tampil tanpa error.
        return $this->belongsTo(\App\Models\User::class)->withDefault([
            'name' => '(Kasir dihapus)',
            'email' => '-',
        ]);
    }


    public function product()
    {
        // Relasi: transaksi ini terkait satu produk.
        // product_id pada transaksi menunjuk ke id di tabel konter_products.
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function eWalletTransaction()
    {
        // Relasi: transaksi ini bisa punya 1 detail e-wallet.
        // Hanya dipakai jika produk.type = e_wallet.
        //
        // hasOne artinya:
        // - tabel konter_e_wallet_transactions punya kolom transaction_id
        //   yang menunjuk ke transaksi ini.
        return $this->hasOne(EWalletTransaction::class, 'transaction_id');
    }
}
