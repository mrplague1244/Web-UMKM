<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom Sumopod yang tidak lagi digunakan dari tabel transactions.
     */
    public function up(): void
    {
        $columns = [
            'sumopod_payment_id',
            'sumopod_status',
            'sumopod_payment_url',
            'sumopod_expires_at',
            'sumopod_fee',
        ];

        $existing = array_values(array_filter(
            $columns,
            fn (string $column): bool => Schema::hasColumn('transactions', $column)
        ));

        if ($existing !== []) {
            Schema::table('transactions', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('transactions', 'sumopod_payment_id')) {
                $table->string('sumopod_payment_id')->nullable()->after('payment_method');
            }
            if (! Schema::hasColumn('transactions', 'sumopod_status')) {
                $table->string('sumopod_status')->nullable()->after('sumopod_payment_id');
            }
            if (! Schema::hasColumn('transactions', 'sumopod_payment_url')) {
                $table->text('sumopod_payment_url')->nullable()->after('sumopod_status');
            }
            if (! Schema::hasColumn('transactions', 'sumopod_expires_at')) {
                $table->timestamp('sumopod_expires_at')->nullable()->after('sumopod_payment_url');
            }
            if (! Schema::hasColumn('transactions', 'sumopod_fee')) {
                $table->decimal('sumopod_fee', 14, 2)->default(0)->after('sumopod_expires_at');
            }
        });
    }
};
