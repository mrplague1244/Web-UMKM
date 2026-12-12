<?php

namespace Tests\Feature;

use App\Models\CashShift;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CashShiftTest extends TestCase
{
    use RefreshDatabase;

    private function openShift(User $user, float $openingCash = 100000): CashShift
    {
        return CashShift::create([
            'user_id' => $user->id,
            'cashier_name' => $user->name,
            'status' => CashShift::STATUS_OPEN,
            'opening_cash' => $openingCash,
            'opened_at' => now(),
        ]);
    }

    private function makeTransaction(CashShift $shift, string $method, float $amount, string $status = 'paid'): Transaction
    {
        return Transaction::create([
            'invoice_code' => 'INV-'.Str::upper(Str::random(8)),
            'cash_shift_id' => $shift->id,
            'user_id' => $shift->user_id,
            'total_amount' => $amount,
            'total_cost' => 0,
            'gross_profit' => $amount,
            'payment_method' => $method,
            'payment_status' => $status,
            'claim_token' => Str::upper(Str::random(6)),
            'claim_status' => 'unclaimed',
            'potential_points' => 0,
        ]);
    }

    private function makeProduct(float $price = 18000): Product
    {
        return Product::create([
            'name' => 'Es Kopi Susu Gula Aren',
            'category' => 'Coffee',
            'selling_price' => $price,
            'cost_price' => 7500,
            'stock' => 50,
            'min_stock' => 5,
        ]);
    }

    /**
     * Kasir bisa membuka kas, tetapi tidak bisa membuka dua shift sekaligus.
     */
    public function test_cashier_can_open_shift_but_not_twice(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)
            ->post(route('seller.shift.open'), ['opening_cash' => 150000])
            ->assertRedirect(route('seller.shift'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('cash_shifts', [
            'user_id' => $cashier->id,
            'cashier_name' => $cashier->name,
            'status' => CashShift::STATUS_OPEN,
            'opening_cash' => 150000,
        ]);

        $this->actingAs($cashier)
            ->post(route('seller.shift.open'), ['opening_cash' => 200000])
            ->assertSessionHas('error');

        $this->assertSame(1, CashShift::where('user_id', $cashier->id)->count());
    }

    /**
     * Checkout ditolak jika kasir belum membuka kas.
     */
    public function test_checkout_is_rejected_without_an_open_shift(): void
    {
        $cashier = User::factory()->cashier()->create();
        $product = $this->makeProduct();

        $this->actingAs($cashier)
            ->post(route('seller.pos.checkout'), [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 1],
                ],
                'payment_method' => 'cash',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('transactions', 0);
    }

    /**
     * Checkout mengaitkan transaksi ke shift & kasir, serta kas seharusnya
     * hanya menghitung penjualan tunai yang lunas.
     */
    public function test_checkout_links_transaction_to_shift_and_cash_only_includes_cash_sales(): void
    {
        $cashier = User::factory()->cashier()->create();
        $shift = $this->openShift($cashier, 100000);
        $product = $this->makeProduct();

        $this->actingAs($cashier)
            ->post(route('seller.pos.checkout'), [
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 2],
                ],
                'payment_method' => 'cash',
            ])
            ->assertSessionHas('success');

        $transaction = Transaction::firstOrFail();
        $this->assertSame($shift->id, $transaction->cash_shift_id);
        $this->assertSame($cashier->id, $transaction->user_id);
        $this->assertSame($cashier->name, $transaction->cashier_name);

        // QRIS lunas dan transaksi tunai pending tidak menambah uang laci.
        $this->makeTransaction($shift, 'qris', 50000);
        $this->makeTransaction($shift, 'cash', 25000, 'pending');

        $shift = $shift->fresh();
        $this->assertSame(36000.0, $shift->cashSales());
        $this->assertSame(50000.0, $shift->qrisSales());
        $this->assertSame(136000.0, $shift->expectedCash());
    }

    /**
     * Tutup kas menyimpan snapshot total, kas fisik, dan selisih.
     */
    public function test_closing_shift_saves_totals_and_difference(): void
    {
        $cashier = User::factory()->cashier()->create();
        $shift = $this->openShift($cashier, 100000);

        $this->makeTransaction($shift, 'cash', 36000);
        $this->makeTransaction($shift, 'qris', 20000);
        $this->makeTransaction($shift, 'transfer', 10000);
        $this->makeTransaction($shift, 'cash', 5000, 'pending');

        $this->actingAs($cashier)
            ->post(route('seller.shift.cash-out', $shift), [
                'amount' => 5000,
                'description' => 'Beli es batu',
            ])
            ->assertSessionHas('success');

        // Kas seharusnya = 100.000 + 36.000 - 5.000 = 131.000.
        $this->actingAs($cashier)
            ->post(route('seller.shift.close', $shift), [
                'counted_cash' => 130000,
                'closing_notes' => 'Kurang Rp 1.000, kembalian tidak dicatat.',
            ])
            ->assertRedirect(route('seller.shift.print', $shift));

        $shift = $shift->fresh();

        $this->assertTrue($shift->isClosed());
        $this->assertNotNull($shift->closed_at);
        $this->assertSame(36000.0, (float) $shift->total_cash_sales);
        $this->assertSame(20000.0, (float) $shift->total_qris_sales);
        $this->assertSame(10000.0, (float) $shift->total_transfer_sales);
        $this->assertSame(5000.0, (float) $shift->cash_out);
        $this->assertSame(131000.0, (float) $shift->expected_cash);
        $this->assertSame(130000.0, (float) $shift->counted_cash);
        $this->assertSame(-1000.0, (float) $shift->difference);
    }

    /**
     * Selisih kas wajib disertai catatan.
     */
    public function test_closing_with_difference_requires_notes(): void
    {
        $cashier = User::factory()->cashier()->create();
        $shift = $this->openShift($cashier, 50000);

        $this->actingAs($cashier)
            ->post(route('seller.shift.close', $shift), [
                'counted_cash' => 49000,
            ])
            ->assertSessionHasErrors('closing_notes');

        $this->assertTrue($shift->fresh()->isOpen());

        $this->actingAs($cashier)
            ->post(route('seller.shift.close', $shift), [
                'counted_cash' => 49000,
                'closing_notes' => 'Uang kembalian kurang Rp 1.000.',
            ])
            ->assertRedirect(route('seller.shift.print', $shift));

        $shift = $shift->fresh();
        $this->assertTrue($shift->isClosed());
        $this->assertSame(-1000.0, (float) $shift->difference);
    }

    /**
     * Kasir tidak boleh menutup atau mencetak shift kasir lain.
     */
    public function test_cashier_cannot_access_another_cashiers_shift(): void
    {
        $cashierA = User::factory()->cashier()->create(['name' => 'Kasir Alpha']);
        $cashierB = User::factory()->cashier()->create(['name' => 'Kasir Beta']);

        $shift = $this->openShift($cashierA);
        $this->makeTransaction($shift, 'cash', 20000);

        $this->actingAs($cashierB)
            ->post(route('seller.shift.close', $shift), ['counted_cash' => 120000])
            ->assertForbidden();

        $this->actingAs($cashierB)
            ->get(route('seller.shift.print', $shift))
            ->assertForbidden();

        $this->assertTrue($shift->fresh()->isOpen());
    }

    /**
     * Owner melihat rekap harian dan semua shift, kasir hanya shift sendiri.
     */
    public function test_owner_sees_daily_summary_and_all_shifts_while_cashier_sees_only_own(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'name' => 'Pemilik Toko']);
        $cashierA = User::factory()->cashier()->create(['name' => 'Kasir Alpha']);
        $cashierB = User::factory()->cashier()->create(['name' => 'Kasir Beta']);

        $shiftA = $this->openShift($cashierA);
        $this->makeTransaction($shiftA, 'cash', 30000);
        $shiftA->close(130000, null);

        $shiftB = $this->openShift($cashierB, 50000);
        $this->makeTransaction($shiftB, 'qris', 25000);
        $shiftB->close(50000, null);

        $this->actingAs($owner)
            ->get(route('seller.shift'))
            ->assertOk()
            ->assertSee('Rekap Harian')
            ->assertSee('Kasir Alpha')
            ->assertSee('Kasir Beta')
            ->assertSee('Rp 55.000');

        $this->actingAs($cashierA->fresh())
            ->get(route('seller.shift'))
            ->assertOk()
            ->assertSee('Kasir Alpha')
            ->assertDontSee('Kasir Beta')
            ->assertDontSee('Rekap Harian');
    }

    /**
     * Owner boleh mencetak laporan shift kasir mana pun.
     */
    public function test_owner_can_print_any_shift_report(): void
    {
        $owner = User::factory()->create(['role' => 'owner']);
        $cashier = User::factory()->cashier()->create();
        $shift = $this->openShift($cashier, 50000);

        $this->makeTransaction($shift, 'cash', 15000);
        $shift->close(65000, null);

        $this->actingAs($owner)
            ->get(route('seller.shift.print', $shift))
            ->assertOk()
            ->assertSee('Laporan Tutup Kas')
            ->assertSee('Kasir')
            ->assertSee('Pas');
    }
}
