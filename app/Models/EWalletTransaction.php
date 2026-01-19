<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EWalletTransaction extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena nama tabelnya tidak mengikuti default Laravel, maka ditulis manual.
    protected $table = 'konter_e_wallet_transactions';

    // Kolom yang boleh diisi lewat mass assignment (create/update pakai array).
    // Ini untuk keamanan dan memudahkan saat menyimpan data.
    protected $fillable = [
        'transaction_id', // relasi ke tabel transactions (transaksi utama)
        'provider_id',    // relasi ke tabel providers (provider e-wallet)
        'recipient',      // nama penerima (misal nama akun e-wallet)
        'amount',         // nominal pembayaran (biasanya sama dengan harga produk)
        'status'          // status detail e-wallet (pending/success/failed)
    ];

    public function transaction()
    {
        // Relasi: detail e-wallet ini "milik" satu transaksi utama.
        // belongsTo(Transaction::class, 'transaction_id') artinya:
        // kolom transaction_id pada tabel konter_e_wallet_transactions mengarah ke id di tabel transactions.
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function provider()
    {
        // Relasi: detail e-wallet ini terkait satu provider.
        // provider_id mengarah ke tabel providers.
        return $this->belongsTo(Provider::class, 'provider_id');
    }
}
