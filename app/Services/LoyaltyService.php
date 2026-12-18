<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\LoyaltyLog;
use App\Models\Transaction;

class LoyaltyService
{
    /**
     * Berikan poin loyalitas untuk transaksi yang sudah lunas dan terhubung
     * ke pelanggan. Idempoten: poin hanya diberikan sekali per transaksi,
     * ditandai oleh LoyaltyLog bertipe 'earn'.
     *
     * @return int Jumlah poin yang baru diberikan (0 jika tidak ada / sudah pernah).
     */
    public function awardForTransaction(Transaction $transaction): int
    {
        if ($transaction->payment_status !== 'paid') {
            return 0;
        }

        $points = (int) $transaction->potential_points;

        if (! $transaction->customer_id || $points <= 0) {
            return 0;
        }

        $customer = Customer::lockForUpdate()->find($transaction->customer_id);

        if (! $customer) {
            return 0;
        }

        // Webhook bisa dikirim ulang atau berlomba dengan polling status.
        $alreadyAwarded = LoyaltyLog::where('transaction_id', $transaction->id)
            ->where('type', 'earn')
            ->exists();

        if ($alreadyAwarded) {
            return 0;
        }

        $customer->increment('total_points', $points);
        $customer->updateTier();

        LoyaltyLog::create([
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'points' => $points,
            'type' => 'earn',
            'description' => "Poin dari transaksi {$transaction->invoice_code}",
        ]);

        return $points;
    }
}
