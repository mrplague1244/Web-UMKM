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
use Illuminate\Support\Facades\Http;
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

    /**
     * Transaksi tunai langsung lunas: poin masuk dan tercatat di LoyaltyLog.
     */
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

    /**
     * QRIS dengan nomor pelanggan: poin baru diberikan setelah webhook melunasi,
     * dan webhook yang dikirim ulang tidak menggandakan poin maupun kas masuk.
     */
    public function test_qris_checkout_awards_points_when_webhook_confirms_paid(): void
    {
        Http::fake([
            '*' => Http::response([
                'payment_id' => 'pay-webhook-1',
                'status' => 'pending',
                'payment_link_url' => 'https://pay.example.test/pay-webhook-1',
                'fee' => 500,
                'expires_at' => now()->addHours(2)->toIso8601String(),
            ], 200),
        ]);

        $product = $this->createProduct();

        $response = $this->post(route('seller.pos.checkout'), [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'qris',
            'customer_phone' => '081298765432',
        ]);

        $response->assertStatus(302);

        $transaction = Transaction::firstOrFail();
        $customer = Customer::where('phone', '6281298765432')->firstOrFail();

        $this->assertEquals('pending', $transaction->payment_status);
        $this->assertEquals('unclaimed', $transaction->claim_status);
        $this->assertNull($transaction->claimed_at);
        $this->assertEquals(0, $customer->total_points);
        $this->assertDatabaseMissing('loyalty_logs', ['transaction_id' => $transaction->id]);
        $this->assertDatabaseMissing('cash_flows', ['transaction_id' => $transaction->id]);

        config(['services.sumopod.webhook_secret' => '']);

        $payload = [
            'payment_id' => 'pay-webhook-1',
            'order_id' => $transaction->invoice_code,
            'status' => 'paid',
            'amount' => 18000,
            'fee' => 650,
        ];

        $this->postJson(route('webhook.sumopod'), $payload)->assertOk();

        $transaction->refresh();
        $customer->refresh();

        $this->assertEquals('paid', $transaction->payment_status);
        $this->assertEquals('claimed', $transaction->claim_status);
        $this->assertNotNull($transaction->claimed_at);
        $this->assertEquals(1, $customer->total_points);
        $this->assertDatabaseHas('loyalty_logs', [
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'points' => 1,
            'type' => 'earn',
        ]);
        $this->assertDatabaseHas('cash_flows', [
            'transaction_id' => $transaction->id,
            'type' => 'in',
            'category' => 'sales',
            'amount' => 18000,
        ]);

        // Kirim ulang webhook (retry): tidak boleh menggandakan poin/kas.
        $this->postJson(route('webhook.sumopod'), $payload)->assertOk();

        $this->assertEquals(1, $customer->fresh()->total_points);
        $this->assertEquals(1, LoyaltyLog::where('transaction_id', $transaction->id)->count());
        $this->assertEquals(1, CashFlow::where('transaction_id', $transaction->id)->count());
    }

    /**
     * Polling status pembayaran juga mengonfirmasi lunas, memberi poin sekali,
     * dan mencatat kas masuk tepat satu kali.
     */
    public function test_payment_status_polling_confirms_paid_and_awards_points_once(): void
    {
        Http::fake([
            '*' => Http::response([
                'status' => 'paid',
                'payment_id' => 'pay-poll-1',
            ], 200),
        ]);

        $customer = Customer::create([
            'name' => 'Rina',
            'phone' => '081311112222',
        ]);

        $transaction = Transaction::create([
            'invoice_code' => 'INV-POLL-1',
            'customer_id' => $customer->id,
            'total_amount' => 50000,
            'total_cost' => 20000,
            'gross_profit' => 30000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
            'claim_token' => 'POLL001',
            'claim_status' => 'unclaimed',
            'potential_points' => 5,
            'cash_shift_id' => $this->shift->id,
            'sumopod_payment_id' => 'pay-poll-1',
            'sumopod_status' => 'pending',
        ]);

        $response = $this->getJson(route('seller.pos.payment.status', $transaction->id));

        $response->assertOk()->assertJson(['status' => 'paid']);

        $transaction->refresh();
        $customer->refresh();

        $this->assertEquals('paid', $transaction->payment_status);
        $this->assertEquals('claimed', $transaction->claim_status);
        $this->assertNotNull($transaction->claimed_at);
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
            'amount' => 50000,
        ]);

        // Polling ulang tidak boleh menambah poin/kas lagi.
        $this->getJson(route('seller.pos.payment.status', $transaction->id))
            ->assertOk()
            ->assertJson(['status' => 'paid']);

        $this->assertEquals(5, $customer->fresh()->total_points);
        $this->assertEquals(1, LoyaltyLog::where('transaction_id', $transaction->id)->count());
        $this->assertEquals(1, CashFlow::where('transaction_id', $transaction->id)->count());
    }
}
