<?php

namespace App\Http\Controllers;

use App\Models\CashFlow;
use App\Models\CashShift;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashShiftController extends Controller
{
    /**
     * Halaman Kas & Tutup Kas.
     *
     * Kasir melihat shift aktifnya sendiri beserta riwayatnya.
     * Owner melihat seluruh shift yang sedang terbuka, rekap harian, dan
     * riwayat semua kasir.
     */
    public function index(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'cashier' => 'nullable|integer|exists:users,id',
        ]);

        $user = $request->user();
        $isOwner = $user->role === 'owner';

        $activeShift = CashShift::openFor($user);
        $activeSummary = $activeShift?->liveSummary();

        $historyQuery = CashShift::with('user')
            ->where('status', CashShift::STATUS_CLOSED)
            ->orderByDesc('closed_at');

        if (! $isOwner) {
            $historyQuery->where('user_id', $user->id);
        } elseif ($request->filled('cashier')) {
            $historyQuery->where('user_id', $request->integer('cashier'));
        }

        if ($request->filled('date')) {
            $historyQuery->whereDate('closed_at', $request->date('date'));
        }

        $shifts = $historyQuery->paginate(10)->withQueryString();

        $openShifts = $isOwner
            ? CashShift::with('user')->open()->orderBy('opened_at')->get()
            : collect();

        $cashiers = $isOwner
            ? User::whereIn('role', ['owner', 'cashier'])->orderBy('name')->get()
            : collect();

        $dailySummary = $isOwner ? $this->dailySummary() : null;

        $shiftTransactions = $activeShift
            ? $activeShift->transactions()->latest()->take(10)->get()
            : collect();

        $shiftCashFlows = $activeShift
            ? $activeShift->cashFlows()->where('type', 'out')->latest()->take(10)->get()
            : collect();

        return view('seller.shift', compact(
            'activeShift',
            'activeSummary',
            'shifts',
            'openShifts',
            'cashiers',
            'dailySummary',
            'shiftTransactions',
            'shiftCashFlows',
            'isOwner'
        ));
    }

    /**
     * Buka kas baru untuk pengguna yang sedang login.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'opening_cash' => 'required|numeric|min:0',
        ]);

        $user = $request->user();

        $opened = DB::transaction(function () use ($user, $validated) {
            $existing = CashShift::where('user_id', $user->id)
                ->where('status', CashShift::STATUS_OPEN)
                ->lockForUpdate()
                ->exists();

            if ($existing) {
                return false;
            }

            CashShift::create([
                'user_id' => $user->id,
                'cashier_name' => $user->name,
                'status' => CashShift::STATUS_OPEN,
                'opening_cash' => $validated['opening_cash'],
                'opened_at' => now(),
            ]);

            return true;
        });

        if (! $opened) {
            return back()->with('error', 'Anda masih memiliki shift kas yang terbuka. Tutup dulu sebelum membuka kas baru.');
        }

        return redirect()
            ->route('seller.shift')
            ->with('success', 'Kas berhasil dibuka. Selamat bekerja!');
    }

    /**
     * Tutup kas: hitung kas seharusnya, bandingkan dengan uang fisik,
     * simpan selisih dan snapshot laporan.
     */
    public function close(Request $request, CashShift $shift)
    {
        $this->authorizeShift($request, $shift);

        if (! $shift->isOpen()) {
            return back()->with('error', 'Shift kas ini sudah ditutup.');
        }

        $validated = $request->validate([
            'counted_cash' => 'required|numeric|min:0',
            'closing_notes' => 'nullable|string|max:500',
        ]);

        $countedCash = (float) $validated['counted_cash'];
        $expected = $shift->expectedCash();
        $difference = round($countedCash - $expected, 2);

        if (abs($difference) >= 0.01 && blank($validated['closing_notes'] ?? null)) {
            return back()
                ->withErrors(['closing_notes' => 'Catatan wajib diisi karena ada selisih kas sebesar Rp '.number_format(abs($difference), 0, ',', '.').'.'])
                ->withInput();
        }

        DB::transaction(function () use ($shift, $countedCash, $validated) {
            $locked = CashShift::whereKey($shift->id)->lockForUpdate()->firstOrFail();

            if (! $locked->isOpen()) {
                return;
            }

            $locked->close($countedCash, $validated['closing_notes'] ?? null);
        });

        return redirect()
            ->route('seller.shift.print', $shift)
            ->with('success', 'Kas berhasil ditutup.');
    }

    /**
     * Catat kas keluar dari laci selama shift (mis. beli es batu, gas, dll).
     */
    public function storeCashOut(Request $request, CashShift $shift)
    {
        $this->authorizeShift($request, $shift);

        if (! $shift->isOpen()) {
            return back()->with('error', 'Kas keluar hanya bisa dicatat pada shift yang masih terbuka.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'description' => 'required|string|max:255',
        ]);

        CashFlow::create([
            'type' => 'out',
            'category' => 'other',
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'cash_shift_id' => $shift->id,
            'transaction_date' => now()->toDateString(),
        ]);

        return back()->with('success', 'Kas keluar berhasil dicatat.');
    }

    /**
     * Laporan tutup kas siap cetak / simpan PDF.
     */
    public function print(Request $request, CashShift $shift)
    {
        $this->authorizeShift($request, $shift);

        $shift->load(['user', 'transactions' => fn ($query) => $query->latest(), 'cashFlows' => fn ($query) => $query->where('type', 'out')->latest()]);

        $store = config('beverage.store', []);
        $summary = $shift->isOpen() ? $shift->liveSummary() : [
            'cash_sales' => (float) $shift->total_cash_sales,
            'qris_sales' => (float) $shift->total_qris_sales,
            'transfer_sales' => (float) $shift->total_transfer_sales,
            'total_sales' => (float) $shift->total_cash_sales + (float) $shift->total_qris_sales + (float) $shift->total_transfer_sales,
            'cash_out' => (float) $shift->cash_out,
            'expected_cash' => (float) $shift->expected_cash,
        ];

        return view('seller.shift_print', compact('shift', 'store', 'summary'));
    }

    /**
     * Kasir hanya boleh mengakses shiftnya sendiri; owner boleh semua.
     */
    private function authorizeShift(Request $request, CashShift $shift): void
    {
        $user = $request->user();

        if ($shift->user_id !== $user->id && $user->role !== 'owner') {
            abort(403, 'Anda tidak berhak mengakses shift kas ini.');
        }
    }

    /**
     * Rekap seluruh transaksi hari ini untuk owner (semua kasir & shift).
     *
     * @return array<string, float|int>
     */
    private function dailySummary(): array
    {
        $today = now()->toDateString();

        $paidToday = Transaction::query()
            ->whereDate('created_at', $today)
            ->where('payment_status', 'paid');

        $cash = (float) (clone $paidToday)->where('payment_method', 'cash')->sum('total_amount');
        $qris = (float) (clone $paidToday)->where('payment_method', 'qris')->sum('total_amount');
        $transfer = (float) (clone $paidToday)->where('payment_method', 'transfer')->sum('total_amount');

        return [
            'shift_total' => CashShift::whereDate('opened_at', $today)->count(),
            'shift_open' => CashShift::whereDate('opened_at', $today)->where('status', CashShift::STATUS_OPEN)->count(),
            'cash_sales' => $cash,
            'qris_sales' => $qris,
            'transfer_sales' => $transfer,
            'total_sales' => $cash + $qris + $transfer,
            'difference' => (float) CashShift::whereDate('closed_at', $today)->sum('difference'),
        ];
    }
}
