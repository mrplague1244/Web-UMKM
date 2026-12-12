<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidebarNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_sees_all_management_menus(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);

        $response = $this->actingAs($owner)->get(route('seller.pos'));

        $response->assertOk();
        $response->assertSee(route('seller.pos'));
        $response->assertSee(route('seller.shift'));
        $response->assertSee(route('seller.scm'));
        $response->assertSee(route('seller.erp'));
        $response->assertSee(route('seller.crm'));
        $response->assertSee(route('seller.analytics'));
    }

    public function test_cashier_only_sees_pos_and_cash_shift_menus(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $response = $this->actingAs($cashier)->get(route('seller.pos'));

        $response->assertOk();
        $response->assertSee(route('seller.pos'));
        $response->assertSee(route('seller.shift'));
        $response->assertDontSee(route('seller.scm'));
        $response->assertDontSee(route('seller.erp'));
        $response->assertDontSee(route('seller.crm'));
        $response->assertDontSee(route('seller.analytics'));
    }

    public function test_low_stock_banner_is_visible_to_all_but_restock_link_is_owner_only(): void
    {
        Material::create([
            'name' => 'Susu UHT Full Cream',
            'category' => 'Bahan Baku',
            'unit' => 'ml',
            'stock' => 100,
            'min_stock' => 500,
            'cost_per_unit' => 20,
            'is_active' => true,
        ]);

        $owner = User::factory()->create(['role' => 'owner']);
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($owner)
            ->get(route('seller.pos'))
            ->assertOk()
            ->assertSee('Stok menipis')
            ->assertSee('Restock')
            ->assertSee(route('seller.scm'));

        $this->actingAs($cashier->fresh())
            ->get(route('seller.pos'))
            ->assertOk()
            ->assertSee('Stok menipis')
            ->assertSee('Laporkan ke owner')
            ->assertDontSee(route('seller.scm'));
    }
}
