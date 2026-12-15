<?php

namespace Tests\Feature;

use App\Models\CashShift;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PhoneNormalizationTest extends TestCase
{
    use RefreshDatabase;

    private function owner(): User
    {
        return User::factory()->create(['role' => 'owner']);
    }

    public function test_customer_model_stores_canonical_phone_and_exposes_local_format(): void
    {
        $customer = Customer::create([
            'name' => 'Rina Amelia',
            'phone' => '0812-3456-7890',
            'total_points' => 0,
            'tier' => 'Bronze',
        ]);

        $this->assertSame('6281234567890', $customer->phone);
        $this->assertSame('081234567890', $customer->phone_local);
        $this->assertSame('081234567890', $customer->fresh()->phone_local);
    }

    public function test_crm_stores_normalized_phone_and_rejects_duplicates_in_other_formats(): void
    {
        $owner = $this->owner();

        $this->actingAs($owner)
            ->post(route('seller.crm.customer'), [
                'name' => 'Rina Amelia',
                'phone' => '0812-3456-7890',
            ])
            ->assertSessionHas('success');

        $stored = Customer::firstOrFail();
        $this->assertSame('6281234567890', $stored->phone);
        $this->assertSame('081234567890', $stored->phone_local);

        $this->actingAs($owner)
            ->post(route('seller.crm.customer'), [
                'name' => 'Rina Lain',
                'phone' => '+62 812 3456 7890',
            ])
            ->assertSessionHasErrors('phone');

        $this->assertSame(1, Customer::count());
    }

    public function test_crm_update_normalizes_new_phone(): void
    {
        $owner = $this->owner();
        $customer = Customer::create([
            'name' => 'Budi',
            'phone' => '085612345678',
            'total_points' => 0,
            'tier' => 'Bronze',
        ]);

        $this->actingAs($owner)
            ->put(route('seller.crm.customer.update', $customer->id), [
                'name' => 'Budi Santoso',
                'phone' => '0877-9988-7766',
            ])
            ->assertSessionHas('success');

        $this->assertSame('6287799887766', $customer->fresh()->phone);
    }

    public function test_customer_claim_matches_existing_customer_across_formats(): void
    {
        $customer = Customer::create([
            'name' => 'Dewi Lestari',
            'phone' => '081299998888',
            'total_points' => 0,
            'tier' => 'Bronze',
        ]);

        $transaction = Transaction::create([
            'invoice_code' => 'INV-PHONE-001',
            'total_amount' => 60000,
            'total_cost' => 25000,
            'gross_profit' => 35000,
            'payment_method' => 'qris',
            'claim_token' => 'TOKENPHONE',
            'claim_status' => 'unclaimed',
            'potential_points' => 6,
        ]);

        $this->post(route('customer.claim.process'), [
            'claim_token' => 'TOKENPHONE',
            'phone' => '+62 812-9999-8888',
            'name' => 'Dewi Lestari',
        ])->assertSessionHas('success');

        $this->assertSame(1, Customer::count());
        $this->assertSame(6, $customer->fresh()->total_points);
        $this->assertSame($customer->id, $transaction->fresh()->customer_id);
    }

    public function test_loyalty_page_and_api_lookup_accept_local_phone(): void
    {
        $customer = Customer::create([
            'name' => 'Rina Amelia',
            'phone' => '081298765432',
            'total_points' => 12,
            'tier' => 'Gold',
        ]);

        $this->get(route('customer.loyalty', ['phone' => '081298765432']))
            ->assertOk()
            ->assertSee('Rina Amelia');

        $this->getJson('/api/customer/6281298765432')
            ->assertOk()
            ->assertJsonPath('data.phone', '6281298765432')
            ->assertJsonPath('data.phone_local', '081298765432');
    }

    public function test_migration_normalizes_legacy_rows_and_merges_duplicates(): void
    {
        // Data lama ditulis langsung ke database agar tidak ikut dinormalisasi mutator.
        $primaryId = DB::table('customers')->insertGetId([
            'name' => 'Rina Amelia',
            'phone' => '0812-9999-8888',
            'total_points' => 3,
            'tier' => 'Bronze',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $duplicateId = DB::table('customers')->insertGetId([
            'name' => 'Rina (nomor internasional)',
            'phone' => '+62 812 9999 8888',
            'total_points' => 4,
            'tier' => 'Bronze',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $transactionId = DB::table('transactions')->insertGetId([
            'invoice_code' => 'INV-MIGRASI-001',
            'customer_id' => $duplicateId,
            'total_amount' => 50000,
            'total_cost' => 20000,
            'gross_profit' => 30000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'claim_token' => 'TOKENMIGRASI',
            'claim_status' => 'claimed',
            'potential_points' => 5,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $logId = DB::table('loyalty_logs')->insertGetId([
            'customer_id' => $duplicateId,
            'transaction_id' => $transactionId,
            'points' => 4,
            'type' => 'earn',
            'description' => 'Poin lama',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Jalankan ulang migrasi normalisasi di atas data lama tersebut.
        $migration = require database_path('migrations/2026_12_12_000001_normalize_customer_phone_numbers.php');
        $migration->up();

        $customers = DB::table('customers')->get();
        $this->assertCount(1, $customers);
        $this->assertSame('6281299998888', $customers->first()->phone);
        $this->assertSame(7, (int) $customers->first()->total_points);

        $this->assertSame($primaryId, (int) DB::table('transactions')->where('id', $transactionId)->value('customer_id'));
        $this->assertSame($primaryId, (int) DB::table('loyalty_logs')->where('id', $logId)->value('customer_id'));
    }

    public function test_pos_checkout_normalizes_customer_phone(): void
    {
        $owner = $this->owner();
        $this->actingAs($owner);

        // Checkout POS mensyaratkan kas sudah dibuka pada shift aktif.
        CashShift::create([
            'user_id' => $owner->id,
            'cashier_name' => $owner->name,
            'status' => CashShift::STATUS_OPEN,
            'opening_cash' => 0,
            'opened_at' => now(),
        ]);

        $product = Product::create([
            'name' => 'Es Kopi Susu',
            'category' => 'Coffee',
            'selling_price' => 18000,
            'cost_price' => 7500,
            'stock' => 20,
            'min_stock' => 2,
        ]);

        $this->post(route('seller.pos.checkout'), [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                ],
            ],
            'payment_method' => 'cash',
            'customer_phone' => '+62 812-9999-8888',
        ])->assertSessionHas('success');

        $customer = Customer::firstOrFail();
        $this->assertSame('6281299998888', $customer->phone);
        $this->assertSame('081299998888', $customer->phone_local);
    }

    public function test_invalid_phone_is_rejected_when_creating_customer(): void
    {
        $this->actingAs($this->owner())
            ->post(route('seller.crm.customer'), [
                'name' => 'Nomor Salah',
                'phone' => '12345',
            ])
            ->assertSessionHasErrors('phone');

        $this->assertSame(0, Customer::count());
    }
}
