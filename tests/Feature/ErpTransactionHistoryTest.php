<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Tests\TestCase;

class ErpTransactionHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->create(['role' => 'owner']);
    }

    private function makeTransaction(array $overrides = [], array $items = []): Transaction
    {
        $defaults = [
            'invoice_code' => 'INV-'.Str::upper(Str::random(10)),
            'total_amount' => 20000,
            'total_cost' => 8000,
            'gross_profit' => 12000,
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'claim_token' => Str::upper(Str::random(12)),
            'claim_status' => 'unclaimed',
            'potential_points' => 2,
            'cashier_name' => 'Kasir Toko',
        ];

        $createdAt = $overrides['created_at'] ?? null;
        unset($overrides['created_at']);

        $transaction = Transaction::create(array_merge($defaults, $overrides));

        if ($createdAt !== null) {
            $transaction->forceFill(['created_at' => $createdAt])->save();
        }

        foreach ($items as $item) {
            TransactionItem::create(array_merge([
                'transaction_id' => $transaction->id,
                'product_name' => 'Es Kopi Susu',
                'quantity' => 1,
                'unit_price' => 20000,
                'unit_cost' => 8000,
                'subtotal' => 20000,
                'subtotal_cost' => 8000,
            ], $item));
        }

        return $transaction;
    }

    /**
     * Tab default tetap menampilkan ringkasan arus kas dan daftar transaksi terakhir.
     */
    public function test_default_tab_still_shows_summary(): void
    {
        $this->makeTransaction(['invoice_code' => 'INV-RECENT-001'], [
            ['product_name' => 'Matcha Latte'],
        ]);

        $response = $this->actingAs($this->owner)->get(route('seller.erp'));

        $response->assertOk();
        $response->assertViewIs('seller.erp');
        $response->assertViewHas('tab', 'ringkasan');
        $response->assertViewHas('transactions', null);
        $response->assertSee('Transaksi Kasir Terakhir');
        $response->assertSee('Tampilkan Semua Riwayat Transaksi');
        $response->assertSee('INV-RECENT-001');
        $response->assertDontSee('id="trxFilterForm"', false);
    }

    /**
     * Tab transaksi menampilkan seluruh transaksi dengan pagination 20 per halaman.
     */
    public function test_transaction_tab_lists_all_transactions_with_pagination(): void
    {
        $oldest = null;

        for ($i = 1; $i <= 25; $i++) {
            $transaction = $this->makeTransaction([
                'invoice_code' => sprintf('INV-PAGE-%02d', $i),
                'created_at' => Carbon::parse('2026-12-01 10:00:00')->addMinutes($i),
            ]);

            if ($i === 1) {
                $oldest = $transaction;
            }
        }

        $response = $this->actingAs($this->owner)
            ->get(route('seller.erp', ['tab' => 'transaksi']));

        $response->assertOk();
        $response->assertViewHas('tab', 'transaksi');

        $paginator = $response->viewData('transactions');
        $this->assertSame(25, $paginator->total());
        $this->assertSame(20, $paginator->count());
        $this->assertSame('INV-PAGE-25', $paginator->first()->invoice_code);
        $response->assertSee('INV-PAGE-25');
        $response->assertDontSee('INV-PAGE-01');
        $response->assertSee(route('seller.pos.receipt', $paginator->first()->id), false);
        $response->assertSee('page=2', false);

        $pageTwo = $this->actingAs($this->owner)
            ->get(route('seller.erp', ['tab' => 'transaksi', 'page' => 2]));

        $pageTwo->assertOk();
        $pageTwo->assertSee('INV-PAGE-01');
        $pageTwo->assertSee($oldest->invoice_code);
    }

    /**
     * Pencarian mencakup invoice, pelanggan, nomor HP (format lokal/62),
     * kasir, dan nama produk tanpa menggandakan baris transaksi.
     */
    public function test_search_matches_invoice_customer_phone_cashier_and_product(): void
    {
        $rina = Customer::create([
            'name' => 'Rina Amelia',
            'phone' => '0812-3456-7890',
            'total_points' => 0,
            'tier' => 'Bronze',
        ]);
        $budi = Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '085612345678',
            'total_points' => 0,
            'tier' => 'Bronze',
        ]);

        $this->makeTransaction([
            'invoice_code' => 'INV-SEARCH-ALPHA',
            'customer_id' => $rina->id,
            'cashier_name' => 'Sari Kasir',
        ], [
            ['product_name' => 'Thai Tea'],
            ['product_name' => 'Thai Tea Jumbo'],
        ]);

        $this->makeTransaction([
            'invoice_code' => 'INV-SEARCH-BETA',
            'customer_id' => $budi->id,
            'cashier_name' => 'Andi Kasir',
        ], [
            ['product_name' => 'Es Kopi Susu'],
        ]);

        $this->actingAs($this->owner);

        // Invoice
        $response = $this->get(route('seller.erp', ['tab' => 'transaksi', 'trx_q' => 'SEARCH-ALPHA']));
        $response->assertOk();
        $response->assertSee('INV-SEARCH-ALPHA');
        $response->assertDontSee('INV-SEARCH-BETA');
        $response->assertViewHas('transactionSummary', fn ($summary) => $summary['count'] === 1);

        // Nama pelanggan
        $response = $this->get(route('seller.erp', ['tab' => 'transaksi', 'trx_q' => 'Rina']));
        $response->assertSee('INV-SEARCH-ALPHA');
        $response->assertDontSee('INV-SEARCH-BETA');

        // Nomor HP dengan format lokal (08...) maupun internasional (+62...)
        foreach (['0812-3456-7890', '+62 812 3456 7890'] as $phone) {
            $response = $this->get(route('seller.erp', ['tab' => 'transaksi', 'trx_q' => $phone]));
            $response->assertSee('INV-SEARCH-ALPHA');
            $response->assertDontSee('INV-SEARCH-BETA');
            $response->assertViewHas('transactionSummary', fn ($summary) => $summary['count'] === 1);
        }

        // Nama kasir
        $response = $this->get(route('seller.erp', ['tab' => 'transaksi', 'trx_q' => 'Andi Kasir']));
        $response->assertSee('INV-SEARCH-BETA');
        $response->assertDontSee('INV-SEARCH-ALPHA');

        // Nama produk; transaksi dengan dua item cocok tidak boleh duplikat
        $response = $this->get(route('seller.erp', ['tab' => 'transaksi', 'trx_q' => 'Thai Tea']));
        $response->assertSee('INV-SEARCH-ALPHA');
        $response->assertDontSee('INV-SEARCH-BETA');
        $response->assertViewHas('transactionSummary', fn ($summary) => $summary['count'] === 1);
        $this->assertSame(1, $response->viewData('transactions')->total());
    }

    /**
     * Filter tanggal, metode, dan status digabung secara AND; ringkasan mengikuti hasil filter.
     */
    public function test_filters_by_date_method_status_and_summary_follow_filters(): void
    {
        $this->makeTransaction([
            'invoice_code' => 'INV-FILTER-PASS',
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'total_amount' => 50000,
            'total_cost' => 20000,
            'gross_profit' => 30000,
            'created_at' => Carbon::parse('2026-12-10 09:00:00'),
        ]);

        $this->makeTransaction([
            'invoice_code' => 'INV-FILTER-WRONG-METHOD',
            'payment_method' => 'cash',
            'payment_status' => 'paid',
            'created_at' => Carbon::parse('2026-12-10 10:00:00'),
        ]);

        $this->makeTransaction([
            'invoice_code' => 'INV-FILTER-WRONG-STATUS',
            'payment_method' => 'qris',
            'payment_status' => 'pending',
            'created_at' => Carbon::parse('2026-12-10 11:00:00'),
        ]);

        $this->makeTransaction([
            'invoice_code' => 'INV-FILTER-WRONG-DATE',
            'payment_method' => 'qris',
            'payment_status' => 'paid',
            'created_at' => Carbon::parse('2026-11-30 23:59:59'),
        ]);

        $this->actingAs($this->owner);

        $response = $this->get(route('seller.erp', [
            'tab' => 'transaksi',
            'trx_start' => '2026-12-01',
            'trx_end' => '2026-12-10',
            'trx_method' => 'qris',
            'trx_status' => 'paid',
        ]));

        $response->assertOk();
        $response->assertSee('INV-FILTER-PASS');
        $response->assertDontSee('INV-FILTER-WRONG-METHOD');
        $response->assertDontSee('INV-FILTER-WRONG-STATUS');
        $response->assertDontSee('INV-FILTER-WRONG-DATE');
        $response->assertViewHas('transactionSummary', function ($summary) {
            return $summary['count'] === 1
                && (float) $summary['revenue'] === 50000.0
                && (float) $summary['profit'] === 30000.0;
        });

        // Filter status pending saja
        $pending = $this->get(route('seller.erp', [
            'tab' => 'transaksi',
            'trx_status' => 'pending',
        ]));

        $pending->assertSee('INV-FILTER-WRONG-STATUS');
        $pending->assertDontSee('INV-FILTER-PASS');
        $pending->assertViewHas('transactionSummary', fn ($summary) => $summary['count'] === 1);
    }

    /**
     * Nilai filter tidak valid diabaikan dengan aman; wildcard LIKE dibuang dari kata kunci.
     */
    public function test_invalid_filters_and_wildcards_are_handled_safely(): void
    {
        $this->makeTransaction(['invoice_code' => 'INV-SAFE-001']);
        $this->makeTransaction(['invoice_code' => 'INV-SAFE-002']);

        $this->actingAs($this->owner);

        $response = $this->get(route('seller.erp', [
            'tab' => 'transaksi',
            'trx_start' => '2026-02-31',
            'trx_end' => 'not-a-date',
            'trx_method' => 'bitcoin',
            'trx_status' => 'cancelled',
            'trx_q' => '%%__',
        ]));

        $response->assertOk();
        $response->assertViewHas('trxFilters', function ($filters) {
            return $filters['keyword'] === ''
                && $filters['start'] === null
                && $filters['end'] === null
                && $filters['method'] === null
                && $filters['status'] === null;
        });
        $response->assertViewHas('transactions', fn ($paginator) => $paginator->total() === 2);
    }

    /**
     * Link pagination mempertahankan query string pencarian & filter.
     */
    public function test_pagination_preserves_filter_query_string(): void
    {
        for ($i = 1; $i <= 22; $i++) {
            $this->makeTransaction([
                'invoice_code' => sprintf('INV-KOPI-%02d', $i),
            ]);
        }

        $response = $this->actingAs($this->owner)->get(route('seller.erp', [
            'tab' => 'transaksi',
            'trx_q' => 'KOPI',
            'trx_method' => 'cash',
        ]));

        $response->assertOk();

        $paginator = $response->viewData('transactions');
        $this->assertSame(22, $paginator->total());

        $pageTwoUrl = $paginator->url(2);
        $this->assertStringContainsString('tab=transaksi', $pageTwoUrl);
        $this->assertStringContainsString('trx_q=KOPI', $pageTwoUrl);
        $this->assertStringContainsString('trx_method=cash', $pageTwoUrl);
    }

    /**
     * Kasir tidak boleh membuka halaman ERP (termasuk tab riwayat transaksi).
     */
    public function test_cashier_cannot_access_transaction_history(): void
    {
        $cashier = User::factory()->create(['role' => 'cashier']);

        $this->actingAs($cashier)
            ->get(route('seller.erp', ['tab' => 'transaksi']))
            ->assertForbidden();
    }
}
