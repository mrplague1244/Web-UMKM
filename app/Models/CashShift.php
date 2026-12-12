<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Sesi kas (shift) kasir.
 *
 * Alur: kasir membuka kas dengan kas awal, seluruh transaksi POS selama
 * shift dikaitkan ke sini, lalu kas ditutup dengan mencocokkan uang fisik
 * di laci terhadap kas yang seharusnya ada.
 */
class CashShift extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'user_id',
        'cashier_name',
        'status',
        'opening_cash',
        'opened_at',
        'closed_at',
        'total_cash_sales',
        'total_qris_sales',
        'total_transfer_sales',
        'cash_out',
        'expected_cash',
        'counted_cash',
        'difference',
        'closing_notes',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'opening_cash' => 'decimal:2',
        'total_cash_sales' => 'decimal:2',
        'total_qris_sales' => 'decimal:2',
        'total_transfer_sales' => 'decimal:2',
        'cash_out' => 'decimal:2',
        'expected_cash' => 'decimal:2',
        'counted_cash' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function cashFlows(): HasMany
    {
        return $this->hasMany(CashFlow::class);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', self::STATUS_OPEN);
    }

    /**
     * Shift yang masih terbuka milik pengguna tertentu.
     */
    public static function openFor(?User $user): ?self
    {
        if (! $user) {
            return null;
        }

        return static::query()
            ->where('user_id', $user->id)
            ->where('status', self::STATUS_OPEN)
            ->latest('opened_at')
            ->first();
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    /**
     * Penjualan per metode yang sudah benar-benar dibayar.
     */
    public function paidSales(string $method): float
    {
        return (float) $this->transactions()
            ->where('payment_method', $method)
            ->where('payment_status', 'paid')
            ->sum('total_amount');
    }

    public function cashSales(): float
    {
        return $this->paidSales('cash');
    }

    public function qrisSales(): float
    {
        return $this->paidSales('qris');
    }

    public function transferSales(): float
    {
        return $this->paidSales('transfer');
    }

    /**
     * Kas keluar dari laci selama shift (mis. beli es batu).
     */
    public function cashOut(): float
    {
        return (float) $this->cashFlows()
            ->where('type', 'out')
            ->sum('amount');
    }

    /**
     * Uang tunai yang seharusnya ada di laci:
     * kas awal + penjualan tunai - kas keluar.
     */
    public function expectedCash(): float
    {
        return round((float) $this->opening_cash + $this->cashSales() - $this->cashOut(), 2);
    }

    /**
     * Ringkasan nilai yang dihitung langsung dari transaksi (dipakai saat
     * shift masih terbuka).
     *
     * @return array<string, float>
     */
    public function liveSummary(): array
    {
        $cash = $this->cashSales();
        $qris = $this->qrisSales();
        $transfer = $this->transferSales();
        $cashOut = $this->cashOut();

        return [
            'cash_sales' => $cash,
            'qris_sales' => $qris,
            'transfer_sales' => $transfer,
            'total_sales' => $cash + $qris + $transfer,
            'cash_out' => $cashOut,
            'expected_cash' => round((float) $this->opening_cash + $cash - $cashOut, 2),
        ];
    }

    /**
     * Tutup shift dan simpan snapshot angka final.
     */
    public function close(float $countedCash, ?string $notes = null): void
    {
        $summary = $this->liveSummary();
        $expected = $summary['expected_cash'];

        $this->fill([
            'status' => self::STATUS_CLOSED,
            'closed_at' => now(),
            'total_cash_sales' => $summary['cash_sales'],
            'total_qris_sales' => $summary['qris_sales'],
            'total_transfer_sales' => $summary['transfer_sales'],
            'cash_out' => $summary['cash_out'],
            'expected_cash' => $expected,
            'counted_cash' => $countedCash,
            'difference' => round($countedCash - $expected, 2),
            'closing_notes' => $notes,
        ]);

        $this->save();
    }

    /**
     * Selisih kas: positif = uang lebih, negatif = uang kurang.
     */
    public function differenceLabel(): string
    {
        $difference = (float) $this->difference;

        if (abs($difference) < 0.01) {
            return 'Pas';
        }

        return ($difference > 0 ? 'Lebih ' : 'Kurang ').'Rp '.number_format(abs($difference), 0, ',', '.');
    }
}
