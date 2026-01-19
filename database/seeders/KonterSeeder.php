<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Provider;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\ElectricityTransaction;
use Illuminate\Support\Facades\Hash;

class KonterSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Konter',
            'email' => 'admin@konter.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $kasir = User::create([
            'name' => 'Kasir Konter',
            'email' => 'kasir@konter.test',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
        ]);

        Wallet::create(['user_id' => $admin->id, 'balance' => 0]);
        Wallet::create(['user_id' => $kasir->id, 'balance' => 0]);

        $telkomsel = Provider::create(['name' => 'Telkomsel', 'type' => 'pulsa']);
        $xl = Provider::create(['name' => 'XL', 'type' => 'pulsa']);
        Provider::create(['name' => 'DANA', 'type' => 'e_wallet']);

        $p1 = Product::create([
            'name' => 'Pulsa Telkomsel 10K',
            'type' => 'pulsa',
            'provider_id' => $telkomsel->id,
            'nominal' => 10000,
            'price' => 12000,
            'modal' => 11000,
            'stock' => 20,
        ]);

        $p2 = Product::create([
            'name' => 'Pulsa XL 25K',
            'type' => 'pulsa',
            'provider_id' => $xl->id,
            'nominal' => 25000,
            'price' => 27000,
            'modal' => 26000,
            'stock' => 10,
        ]);

        // Pulsa success → stok berkurang 1 (simulasi admin set success)
        Transaction::create([
            'user_id' => $kasir->id,
            'product_id' => $p1->id,
            'customer_phone' => '081234567890',
            'amount' => $p1->price,
            'status' => 'success',
            'transaction_code' => 'TRX-PULSA-' . now()->format('Ymd') . '-S001',
        ]);
        $p1->stock = $p1->stock - 1;
        $p1->save();

        Transaction::create([
            'user_id' => $kasir->id,
            'product_id' => $p2->id,
            'customer_phone' => '089876543210',
            'amount' => $p2->price,
            'status' => 'pending',
            'transaction_code' => 'TRX-PULSA-' . now()->format('Ymd') . '-P001',
        ]);

        Transaction::create([
            'user_id' => $kasir->id,
            'product_id' => $p1->id,
            'customer_phone' => '082200011122',
            'amount' => $p1->price,
            'status' => 'failed',
            'transaction_code' => 'TRX-PULSA-' . now()->format('Ymd') . '-F001',
        ]);

        // Listrik
        ElectricityTransaction::create([
            'user_id' => $kasir->id,
            'customer_id' => 'CUST001',
            'meter_number' => '1234567890',
            'type' => 'prabayar',
            'nominal' => 50000,
            'admin_fee' => 3000,
            'total_amount' => 53000,
            'status' => 'success',
            'transaction_code' => 'TRX-PLN-' . now()->format('Ymd') . '-S001',
            'token' => 'TOKENDEMO1234567890',
            'pln_ref_id' => 'PLN-DEMO1234',
        ]);

        ElectricityTransaction::create([
            'user_id' => $kasir->id,
            'customer_id' => 'CUST002',
            'meter_number' => '0987654321',
            'type' => 'pascabayar',
            'nominal' => 75000,
            'admin_fee' => 3000,
            'total_amount' => 78000,
            'status' => 'pending',
            'transaction_code' => 'TRX-PLN-' . now()->format('Ymd') . '-P001',
            'token' => null,
            'pln_ref_id' => null,
        ]);

        ElectricityTransaction::create([
            'user_id' => $kasir->id,
            'customer_id' => 'CUST003',
            'meter_number' => '1112223334',
            'type' => 'prabayar',
            'nominal' => 20000,
            'admin_fee' => 3000,
            'total_amount' => 23000,
            'status' => 'failed',
            'transaction_code' => 'TRX-PLN-' . now()->format('Ymd') . '-F001',
            'token' => null,
            'pln_ref_id' => null,
        ]);
    }
}
