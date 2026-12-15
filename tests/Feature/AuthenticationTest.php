<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Uji Tampilan Halaman Login
     */
    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('Masuk');
        $response->assertSee('owner@umkm.com');
    }

    /**
     * Uji Pengguna Dapat Melakukan Login dengan Kredensial Valid
     */
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('login'), [
            'email' => 'admin@umkm.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('seller.pos'));
        $response->assertSessionHas('success');
    }

    /**
     * Email login tidak membedakan huruf besar/kecil (mis. hasil auto-capitalize perangkat mobile).
     */
    public function test_email_login_is_case_insensitive(): void
    {
        $user = User::factory()->create([
            'email' => 'owner@umkm.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post(route('login'), [
            'email' => ' Owner@UMKM.com ',
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('seller.pos'));
    }

    /**
     * Uji Login Ditolak Jika Kata Sandi Salah
     */
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login'), [
            'email' => 'admin@umkm.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    /**
     * Uji Pengguna Dapat Melakukan Logout
     */
    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('success');
    }

    /**
     * Uji Rute Seller Dialihkan ke Login Jika Belum Masuk (Unauthenticated)
     */
    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $response = $this->get(route('seller.pos'));
        $response->assertRedirect(route('login'));

        $responseScm = $this->get(route('seller.scm'));
        $responseScm->assertRedirect(route('login'));

        $responseErp = $this->get(route('seller.erp'));
        $responseErp->assertRedirect(route('login'));

        $responseCrm = $this->get(route('seller.crm'));
        $responseCrm->assertRedirect(route('login'));
    }

    /**
     * Uji Pendaftaran Publik Sudah Ditutup
     * (akun pengelola hanya dibuat lewat `php artisan user:create`)
     */
    public function test_public_registration_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();

        $response = $this->post('/register', [
            'name' => 'Penyusup',
            'email' => 'penyusup@umkm.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'owner',
        ]);

        $response->assertNotFound();
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'penyusup@umkm.com']);
    }

    /**
     * Uji Login Dibatasi Setelah Terlalu Banyak Percobaan Gagal
     */
    public function test_login_is_rate_limited_after_too_many_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@umkm.com',
            'password' => Hash::make('password123'),
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('login'), [
                'email' => 'admin@umkm.com',
                'password' => 'kata-sandi-salah',
            ])->assertSessionHasErrors('email');
        }

        // Percobaan ke-6, walau kata sandinya benar, harus diblokir.
        $response = $this->post(route('login'), [
            'email' => 'admin@umkm.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('email'));
        $this->assertGuest();
    }

    /**
     * Uji Kasir Tidak Boleh Membuka Halaman Manajemen (ERP/SCM/CRM/Analisis)
     */
    public function test_cashier_cannot_access_owner_only_pages(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)->get(route('seller.pos'))->assertOk();
        $this->actingAs($cashier)->get(route('seller.erp'))->assertForbidden();
        $this->actingAs($cashier)->get(route('seller.scm'))->assertForbidden();
        $this->actingAs($cashier)->get(route('seller.crm'))->assertForbidden();
        $this->actingAs($cashier)->get(route('seller.analytics'))->assertForbidden();
    }

    /**
     * Uji Owner Dapat Membuka Semua Halaman Manajemen
     */
    public function test_owner_can_access_management_pages(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $this->actingAs($owner)->get(route('seller.pos'))->assertOk();
        $this->actingAs($owner)->get(route('seller.erp'))->assertOk();
        $this->actingAs($owner)->get(route('seller.scm'))->assertOk();
        $this->actingAs($owner)->get(route('seller.crm'))->assertOk();
        $this->actingAs($owner)->get(route('seller.analytics'))->assertOk();
    }
}
