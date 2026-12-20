<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\CashShift;
use App\Models\Customer;
use App\Models\Material;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Services\LoyaltyService;
use App\Support\PhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function __construct(
        protected LoyaltyService $loyalty,
    ) {}

    /**
     * Tampilan Layar Kasir POS Minuman
     */
    public function index(Request $request)
    {
        $selectedCategory = $request->get('category', 'all');

        $query = Product::where('is_active', true);
        if ($selectedCategory !== 'all') {
            $query->where('category', $selectedCategory);
        }
        $products = $query->with('recipes.material')->orderBy('name')->get();

        $categories = config('beverage.categories', []);
        $variants = config('beverage.variants', []);
        $store = config('beverage.store', []);

        // Ambil data bahan yang menipis untuk notifikasi di header
        $lowStockMaterials = Material::where('is_active', true)
            ->whereRaw('stock <= min_stock')
            ->get();

        // Shift kas aktif milik kasir yang sedang login.
        $activeShift = CashShift::openFor($request->user());

        return view('seller.pos', compact('products', 'categories', 'variants', 'store', 'selectedCategory', 'lowStockMaterials', 'activeShift'));
    }

    /**
     * Proses Checkout Pesanan Kasir POS
     * Mengintegrasikan:
     * - ERP: Pembuatan transaksi, perhitungan HPP, laba kotor, dan pencatatan kas masuk otomatis
     * - SCM: Pengurangan stok bahan baku otomatis berdasarkan resep (BOM)
     * - CRM: Pembuatan claim_token untuk struk / QR Code pelanggan
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.ice_level' => 'nullable|string',
            'items.*.sugar_level' => 'nullable|string',
            'items.*.topping' => 'nullable|string',
            'items.*.notes' => 'nullable|string',
            'payment_method' => 'required|in:cash,qris,transfer',
            'customer_phone' => 'nullable|string',
        ]);

        // Transaksi wajib berada dalam sesi kas yang terbuka. Ini mencegah
        // penjualan "liar" yang tidak pernah masuk rekap tutup kas.
        $activeShift = CashShift::openFor($request->user());

        if (! $activeShift) {
            return back()
                ->with('error', 'Kas belum dibuka. Buka kas terlebih dahulu sebelum memproses transaksi.')
                ->withInput();
        }

        return DB::transaction(function () use ($request, $activeShift) {
            $totalAmount = 0;
            $totalCost = 0;
            $itemsData = [];

            // 1. Hitung total belanja dan HPP
            foreach ($request->items as $itemInput) {
                $product = Product::with('recipes.material')->findOrFail($itemInput['product_id']);
                $qty = (int) $itemInput['quantity'];

                $unitPrice = $product->selling_price;
                $unitCost = $product->cost_price;

                // Ekstra biaya topping jika dipilih
                $topping = $itemInput['topping'] ?? null;
                if ($topping && isset(config('beverage.variants.toppings')[$topping])) {
                    $unitPrice += config('beverage.variants.toppings')[$topping];
                }

                $subtotal = $unitPrice * $qty;
                $subtotalCost = $unitCost * $qty;

                $totalAmount += $subtotal;
                $totalCost += $subtotalCost;

                $itemsData[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'unit_cost' => $unitCost,
                    'subtotal' => $subtotal,
                    'subtotal_cost' => $subtotalCost,
                    'ice_level' => $itemInput['ice_level'] ?? 'Normal Ice',
                    'sugar_level' => $itemInput['sugar_level'] ?? 'Normal (100%)',
                    'topping' => $topping,
                    'notes' => $itemInput['notes'] ?? null,
                ];

                // SCM Integration: Kurangi stok bahan baku berdasarkan resep minuman
                if ($product->recipes->isNotEmpty()) {
                    foreach ($product->recipes as $recipe) {
                        $material = $recipe->material;
                        if ($material) {
                            $usedQty = $recipe->quantity * $qty;
                            $material->decrement('stock', $usedQty);

                            StockMovement::create([
                                'material_id' => $material->id,
                                'type' => 'out',
                                'quantity' => $usedQty,
                                'unit_cost' => $material->cost_per_unit,
                                'reference_no' => 'SALE-' . date('Ymd'),
                                'notes' => "Pemakaian resep {$qty}x {$product->name}",
                            ]);
                        }
                    }
                }

                // Kurangi stok ketersediaan porsi produk
                $product->decrement('stock', $qty);
            }

            // 2. Hubungkan customer jika ada nomor telepon di kasir
            $customerId = null;
            $customerPhone = PhoneNumber::normalize($request->input('customer_phone'));
            if ($customerPhone !== null) {
                $customer = Customer::firstOrCreate(
                    ['phone' => $customerPhone],
                    ['name' => 'Pelanggan ' . substr($customerPhone, -4)]
                );
                $customerId = $customer->id;
            }

            $grossProfit = $totalAmount - $totalCost;
            $pointsPerAmount = config('beverage.loyalty.amount_per_point', 10000);
            $potentialPoints = (int) floor($totalAmount / $pointsPerAmount);

            // Kode Struk & Claim Token Unik
            $invoiceCode = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $claimToken = strtoupper(Str::random(6));

            // Semua metode pembayaran (cash, qris, transfer) dikonfirmasi langsung oleh kasir.
            $claimNow = $customerId !== null;

            // 3. Simpan Transaksi Penjualan
            $transaction = Transaction::create([
                'invoice_code'  => $invoiceCode,
                'customer_id'   => $customerId,
                'total_amount'  => $totalAmount,
                'total_cost'    => $totalCost,
                'gross_profit'  => $grossProfit,
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'claim_token'   => $claimToken,
                'claim_status'  => $claimNow ? 'claimed' : 'unclaimed',
                'claimed_at'    => $claimNow ? now() : null,
                'potential_points' => $potentialPoints,
                'cashier_name'  => $request->user()->name,
                'cash_shift_id' => $activeShift->id,
                'user_id'       => $request->user()->id,
            ]);

            // 4. Simpan Detail Item Transaksi
            foreach ($itemsData as $row) {
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $row['product']->id,
                    'product_name'   => $row['product']->name,
                    'quantity'       => $row['quantity'],
                    'unit_price'     => $row['unit_price'],
                    'unit_cost'      => $row['unit_cost'],
                    'subtotal'       => $row['subtotal'],
                    'subtotal_cost'  => $row['subtotal_cost'],
                    'ice_level'      => $row['ice_level'],
                    'sugar_level'    => $row['sugar_level'],
                    'topping'        => $row['topping'],
                    'notes'          => $row['notes'],
                ]);
            }

            // 5. Catat kas masuk
            CashFlow::create([
                'type'             => 'in',
                'category'         => 'sales',
                'amount'           => $totalAmount,
                'description'      => "Penjualan POS Minuman ({$invoiceCode})",
                'transaction_id'   => $transaction->id,
                'cash_shift_id'    => $activeShift->id,
                'transaction_date' => now()->toDateString(),
            ]);

            // 6. Catat poin loyalitas jika pelanggan sudah diketahui
            $this->loyalty->awardForTransaction($transaction);

            // 7. Redirect ke halaman struk
            return redirect()->route('seller.pos.receipt', $transaction->id)
                ->with('success', 'Pesanan berhasil diselesaikan!');
        });
    }

    /**
     * Tampilan Struk Kasir Termal & Kode QR Klaim Poin
     */
    public function getReceipt($id)
    {
        $transaction = Transaction::with(['items.product', 'customer'])->findOrFail($id);
        $store = config('beverage.store', []);

        return view('seller.pos_receipt', compact('transaction', 'store'));
    }
}
