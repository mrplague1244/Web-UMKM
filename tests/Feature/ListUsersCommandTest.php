<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListUsersCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_list_displays_registered_users(): void
    {
        $owner = User::factory()->create([
            'name' => 'Pemilik Kedai',
            'email' => 'owner@umkm.com',
            'role' => 'owner',
        ]);

        $cashier = User::factory()->create([
            'name' => 'Kasir Satu',
            'email' => 'cashier@umkm.com',
            'role' => 'cashier',
        ]);

        $this->artisan('user:list')
            ->expectsOutputToContain($owner->email)
            ->expectsOutputToContain($cashier->email)
            ->expectsOutputToContain('Total akun: 2')
            ->assertSuccessful();
    }

    public function test_user_list_filters_by_role(): void
    {
        User::factory()->create([
            'email' => 'owner@umkm.com',
            'role' => 'owner',
        ]);

        User::factory()->create([
            'email' => 'cashier@umkm.com',
            'role' => 'cashier',
        ]);

        $this->artisan('user:list', ['--role' => 'cashier'])
            ->expectsOutputToContain('cashier@umkm.com')
            ->doesntExpectOutputToContain('owner@umkm.com')
            ->expectsOutputToContain('Total akun: 1')
            ->assertSuccessful();
    }

    public function test_user_list_rejects_invalid_role(): void
    {
        $this->artisan('user:list', ['--role' => 'admin'])
            ->expectsOutputToContain("Peran tidak dikenal: admin. Gunakan 'owner' atau 'cashier'.")
            ->assertFailed();
    }

    public function test_user_list_handles_empty_result(): void
    {
        $this->artisan('user:list')
            ->expectsOutputToContain('Belum ada akun yang sesuai.')
            ->assertSuccessful();
    }
}
