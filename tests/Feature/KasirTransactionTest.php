<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Provider;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

class KasirTransactionTest extends TestCase
{
    use RefreshDatabase;

    private function kasir(): User
    {
        $u = User::factory()->kasir()->create();
        Wallet::create(['user_id' => $u->id, 'balance' => 0]);
        return $u;
    }

    public function test_kasir_can_post_pulsa_transaction(): void
    {
        $kasir = $this->kasir();

        $prov = Provider::create(['name' => 'Telkomsel', 'type' => 'pulsa']);
        $prod = Product::create([
            'name' => 'Pulsa 10K',
            'type' => 'pulsa',
            'provider_id' => $prov->id,
            'nominal' => 10000,
            'price' => 12000,
            'modal' => 11000,
            'stock' => 5,
        ]);

        $this->actingAs($kasir)
            ->post('/kasir/transaksi/pulsa', [
                'product_id' => $prod->id,
                'customer_phone' => '08123456789',
            ])
            ->assertRedirect('/kasir/transaksi/pulsa');

        $this->assertDatabaseHas('konter_transactions', [
            'user_id' => $kasir->id,
            'product_id' => $prod->id,
            'status' => 'pending',
        ]);
    }

    public function test_kasir_can_post_electricity_transaction(): void
    {
        $kasir = $this->kasir();

        $this->actingAs($kasir)
            ->post('/kasir/transaksi/listrik', [
                'customer_id' => 'CUSTX',
                'meter_number' => '1234567890',
                'type' => 'prabayar',
                'nominal' => 20000,
            ])
            ->assertRedirect('/kasir/transaksi/listrik');

        $this->assertDatabaseHas('konter_electricity_transactions', [
            'user_id' => $kasir->id,
            'status' => 'pending',
            'nominal' => 20000,
        ]);
    }
}
