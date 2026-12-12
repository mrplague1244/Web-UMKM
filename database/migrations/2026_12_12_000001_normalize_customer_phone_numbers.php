<?php

use App\Support\PhoneNumber;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Migrasi Normalisasi Nomor Handphone Pelanggan
|--------------------------------------------------------------------------
|
| Mengubah seluruh nomor pelanggan lama (08xx, +62xx, 62xx, dsb.) menjadi
| format kanonik 62xxxxxxxxx. Pelanggan yang nomornya sama setelah
| dinormalisasi digabungkan: transaksi & riwayat poin dipindahkan ke
| pelanggan utama (id terkecil), total poin dijumlahkan, lalu duplikat
| dihapus agar tidak melanggar unique index `customers.phone`.
|
*/

return new class extends Migration
{
    public function up(): void
    {
        $customers = DB::table('customers')->orderBy('id')->get(['id', 'phone', 'total_points']);

        if ($customers->isEmpty()) {
            return;
        }

        // Langkah 1: beri nomor sementara yang unik agar proses perapian tidak
        // bertabrakan dengan unique index saat nomor dinormalisasi satu per satu.
        foreach ($customers as $customer) {
            DB::table('customers')->where('id', $customer->id)->update([
                'phone' => '__migrasi_phone_'.$customer->id,
            ]);
        }

        $primaryByPhone = [];

        // Langkah 2: normalisasi sekaligus gabungkan pelanggan dengan nomor yang sama.
        foreach ($customers as $customer) {
            $phone = PhoneNumber::normalize($customer->phone);

            if ($phone === null) {
                // Nomor tidak berisi digit sama sekali: kembalikan nilai aslinya.
                DB::table('customers')->where('id', $customer->id)->update(['phone' => $customer->phone]);

                continue;
            }

            if (! isset($primaryByPhone[$phone])) {
                DB::table('customers')->where('id', $customer->id)->update(['phone' => $phone]);
                $primaryByPhone[$phone] = $customer->id;

                continue;
            }

            // Duplikat: pindahkan riwayat ke pelanggan utama lalu hapus duplikatnya.
            $primaryId = $primaryByPhone[$phone];

            DB::table('transactions')->where('customer_id', $customer->id)->update(['customer_id' => $primaryId]);
            DB::table('loyalty_logs')->where('customer_id', $customer->id)->update(['customer_id' => $primaryId]);

            $primaryPoints = (int) DB::table('customers')->where('id', $primaryId)->value('total_points');

            DB::table('customers')->where('id', $primaryId)->update([
                'total_points' => $primaryPoints + (int) $customer->total_points,
            ]);

            DB::table('customers')->where('id', $customer->id)->delete();
        }
    }

    public function down(): void
    {
        // Tidak dapat dibalik: data pelanggan duplikat sudah digabungkan.
    }
};
