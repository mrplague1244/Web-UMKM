<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashFlow extends Model
{
    use HasFactory;

    /**
     * Kategori kas keluar yang dihitung sebagai beban operasional.
     * Dipakai bersama oleh dashboard, laporan cetak, dan export CSV agar
     * angka laba bersih selalu konsisten.
     *
     * @var list<string>
     */
    public const OPERATIONAL_CATEGORIES = [
        'operational',
        'electricity',
        'rent',
        'salary',
        'other',
    ];

    protected $fillable = [
        'type', // in, out
        'category', // sales, restock, operational, electricity, etc.
        'amount',
        'description',
        'transaction_id',
        'cash_shift_id',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    /**
     * Catatan kas yang dibuat otomatis oleh sistem (penjualan POS / shift kas)
     * tidak boleh diubah manual agar buku kas tetap sinkron dengan transaksi.
     */
    public function isSystemGenerated(): bool
    {
        return $this->transaction_id !== null || $this->cash_shift_id !== null;
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function cashShift()
    {
        return $this->belongsTo(CashShift::class);
    }
}
