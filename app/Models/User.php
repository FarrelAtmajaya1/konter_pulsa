<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */

    use HasFactory, Notifiable;

    // Field yang boleh diisi lewat mass assignment (User::create([...])).
    // Ini untuk keamanan supaya kolom lain tidak bisa "disuntik" sembarangan.
    protected $fillable = [
        'name',     // nama user (admin/kasir)
        'email',    // email untuk login
        'password', // password (disimpan dalam bentuk hash)
        'role',     // role user: admin / kasir
    ];

    // Field yang disembunyikan saat model diubah ke array/json.
    // Tujuannya agar password tidak ikut tampil (lebih aman).
    protected $hidden = [
        'password',
    ];

    public function wallet()
    {
        // Relasi: 1 user punya 1 wallet.
        // Tabel wallet biasanya punya kolom user_id yang menunjuk ke user ini.
        return $this->hasOne(Wallet::class, 'user_id');
    }

    public function transactions()
    {
        // Relasi: 1 user (kasir) punya banyak transaksi produk (pulsa/data/e-wallet).
        // Ini mengarah ke model Transaction (tabel konter_transactions).
        return $this->hasMany(Transaction::class, 'user_id');
    }

    public function electricityTransactions()
    {
        // Relasi: 1 user (kasir) punya banyak transaksi listrik (PLN).
        // Ini mengarah ke model ElectricityTransaction (tabel konter_electricity_transactions).
        return $this->hasMany(ElectricityTransaction::class, 'user_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        // Casts = aturan otomatis Laravel saat membaca/menyimpan data kolom tertentu:
        // - email_verified_at dibaca sebagai objek datetime (Carbon)
        // - password => 'hashed' artinya:
        //   kalau kita set $user->password = '12345678', Laravel otomatis hash,
        //   jadi kita tidak perlu Hash::make secara manual (fitur Laravel modern)
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}