<?php

namespace App\Services;

use App\Models\CashFlow;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class PaymentConfirmationService
{
    public function __construct(protected LoyaltyService $loyalty) {}

    /**
     * Konfirmasi pembayaran non-tunai (QRIS/transfer) sebagai lunas.
     * Aman dipanggil berulang dari webhook maupun polling status: kas masuk
     * dan poin loyalitas tidak akan tercatat ganda.
     *
     * @param  array{status?: string, payment_id?: ?string, fee?: int|float|string|null}  $attributes
     */
    public function confirmPaid(Transaction $transaction, array $attributes = []): Transaction
    {
        return DB::transaction(function () use ($transaction, $attributes) {
            $locked = Transaction::lockForUpdate()->findOrFail($transaction->id);

            if (! empty($attributes['status'])) {
                $locked->sumopod_status = $attributes['status'];
            }
            if (! empty($attributes['payment_id'])) {
                $locked->sumopod_payment_id = $attributes['payment_id'];
            }
            if (array_key_exists('fee', $attributes) && $attributes['fee'] !== null) {
                $locked->sumopod_fee = $attributes['fee'];
            }

            if ($locked->payment_status === 'paid') {
                $locked->save();

                return $locked;
            }

            $locked->payment_status = 'paid';
            $locked->save();

            // Catat kas masuk sekali saja meskipun webhook/polling terpanggil ulang.
            if (! $locked->cashFlow()->exists()) {
                CashFlow::create([
                    'type' => 'in',
                    'category' => 'sales',
                    'amount' => $locked->total_amount,
                    'description' => 'Pembayaran '.strtoupper($locked->payment_method).' (Sumopod) - '.$locked->invoice_code,
                    'transaction_id' => $locked->id,
                    'cash_shift_id' => $locked->cash_shift_id,
                    'transaction_date' => now()->toDateString(),
                ]);
            }

            // Pelanggan sudah diketahui sejak checkout → klaim otomatis dan
            // poin diberikan setelah pembayaran benar-benar lunas.
            if ($locked->customer_id) {
                if ($locked->claim_status !== 'claimed') {
                    $locked->claim_status = 'claimed';
                    $locked->claimed_at = now();
                    $locked->save();
                }

                $this->loyalty->awardForTransaction($locked);
            }

            return $locked;
        });
    }
}
