<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang dipakai model ini.
    // Karena tabelnya bernama "konter_wallets" (bukan default "wallets"),
    // maka harus ditulis manual.
    protected $table = 'konter_wallets';

    // Kolom yang boleh diisi lewat mass assignment (create/update pakai array).
    // - user_id : pemilik wallet
    // - balance : saldo wallet
    protected $fillable = ['user_id', 'balance'];

    public function user()
    {
        // Relasi: wallet ini "milik" satu user.
        // belongsTo artinya kolom user_id pada wallet menunjuk ke id di tabel users.
        return $this->belongsTo(User::class, 'user_id');
    }
}
