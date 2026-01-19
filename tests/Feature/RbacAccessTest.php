<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RbacAccessTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role): User
    {
        $u = User::factory()->state(['role' => $role])->create();
        Wallet::create(['user_id' => $u->id, 'balance' => 0]);
        return $u;
    }

    public function test_kasir_cannot_access_admin_routes(): void
    {
        $kasir = $this->makeUser('kasir');

        $this->actingAs($kasir)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_admin_can_access_admin_users(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/admin/users')
            ->assertStatus(200);
    }

    public function test_kasir_cannot_access_admin_laporan(): void
    {
        $kasir = $this->makeUser('kasir');

        $this->actingAs($kasir)
            ->get('/admin/laporan')
            ->assertStatus(403);
    }
}
