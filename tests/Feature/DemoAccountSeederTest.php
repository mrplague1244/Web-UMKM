<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MinumanUmkmSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seeder menyiapkan akun owner & kasir yang bisa dipakai siapa pun yang menjalankan repo.
     */
    public function test_seeder_creates_demo_owner_and_cashier_accounts(): void
    {
        $this->seed(MinumanUmkmSeeder::class);

        $owner = User::where('email', 'owner@umkm.com')->first();
        $cashier = User::where('email', 'cashier@umkm.com')->first();

        $this->assertNotNull($owner);
        $this->assertSame('Owner', $owner->name);
        $this->assertSame('owner', $owner->role);
        $this->assertTrue(Hash::check('password', $owner->password));

        $this->assertNotNull($cashier);
        $this->assertSame('Cahier', $cashier->name);
        $this->assertSame('cashier', $cashier->role);
        $this->assertTrue(Hash::check('password', $cashier->password));

        // Kedua akun hasil seeder bisa login dan diarahkan sesuai perannya.
        $this->post(route('login'), [
            'email' => 'owner@umkm.com',
            'password' => 'password',
        ])->assertRedirect(route('seller.pos'));
        $this->assertAuthenticatedAs($owner);

        $this->post(route('logout'));

        $this->post(route('login'), [
            'email' => 'cashier@umkm.com',
            'password' => 'password',
        ])->assertRedirect(route('seller.pos'));
        $this->assertAuthenticatedAs($cashier);
    }
}
