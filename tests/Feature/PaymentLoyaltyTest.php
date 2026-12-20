<?php

namespace Tests\Feature;

use App\Models\CashFlow;
use App\Models\CashShift;
use App\Models\Customer;
use App\Models\LoyaltyLog;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentLoyaltyTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private CashShift $shift;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'owner']);
        $this->actingAs($this->user);

        $this->shift = CashShift::create([
            'user_id' => $this->user->id,
            'cashier_name' => $this->user->name,
            'status' => CashShift::STATUS_OPEN,
            'opening_cash' => 0,
            'opened_at' => now(),
        ]);
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => 'Es Kopi Susu Gula Aren',
            'category' => 'Coffee',
            'selling_price' => 18000,
            'cost_price' => 7500,
            'stock' => 50,
            'min_stock' => 5,
            'is_active' => true,
        ]);
    }

    public function test_cash_checkout_awards_points_and_records_loyalty_log(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('seller.pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => 'cash',
            'customer_phone' => '081234567890',
        ]);

        $response->assertSessionHas('success');

        $transaction = Transaction::firstOrFail();
        $customer = Customer::where('phone', '6281234567890')->firstOrFail();

        $this->assertEquals('paid', $transaction->payment_status);
        $this->assertEquals('claimed', $transaction->claim_status);
        $this->assertEquals(3, $customer->total_points);
        $this->assertDatabaseHas('loyalty_logs', [
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'points' => 3,
            'type' => 'earn',
        ]);
    }

    public function test_qris_checkout_marks_paid_records_cash_flow_and_awards_points(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('seller.pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'qris',
            'customer_phone' => '081298765432',
        ]);

        $transaction = Transaction::firstOrFail();
        $customer = Customer::where('phone', '6281298765432')->firstOrFail();

        $response->assertRedirect(route('seller.pos.receipt', $transaction->id))
            ->assertSessionHas('success');

        $this->assertEquals('paid', $transaction->payment_status);
        $this->assertEquals('claimed', $transaction->claim_status);
        $this->assertNotNull($transaction->claimed_at);
        $this->assertEquals(1, $customer->total_points);
        $this->assertEquals(1, LoyaltyLog::where('transaction_id', $transaction->id)->count());
        $this->assertEquals(1, CashFlow::where('transaction_id', $transaction->id)->count());
    }

    public function test_transfer_checkout_marks_paid_records_cash_flow_and_awards_points(): void
    {
        $product = $this->createProduct();

        $response = $this->post(route('seller.pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 3]],
            'payment_method' => 'transfer',
            'customer_phone' => '081311112222',
        ]);

        $transaction = Transaction::firstOrFail();
        $customer = Customer::where('phone', '6281311112222')->firstOrFail();

        $response->assertRedirect(route('seller.pos.receipt', $transaction->id))
            ->assertSessionHas('success');

        $this->assertEquals('paid', $transaction->payment_status);
        $this->assertEquals('claimed', $transaction->claim_status);
        $this->assertEquals(5, $customer->total_points);
        $this->assertEquals('Silver', $customer->tier);
        $this->assertDatabaseHas('loyalty_logs', [
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'points' => 5,
            'type' => 'earn',
        ]);
        $this->assertDatabaseHas('cash_flows', [
            'transaction_id' => $transaction->id,
            'type' => 'in',
            'category' => 'sales',
            'amount' => 54000,
        ]);
    }
}
