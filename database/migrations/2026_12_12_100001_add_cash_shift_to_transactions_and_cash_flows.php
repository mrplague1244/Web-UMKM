<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hubungkan transaksi dan kas keluar ke sesi kas (shift).
     *
     * Kolom sengaja dibuat tanpa foreign key constraint agar tetap aman
     * di SQLite (SQLite tidak bisa menambah constraint pada tabel lama).
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_shift_id')->nullable()->after('cashier_name')->index();
            $table->unsignedBigInteger('user_id')->nullable()->after('cash_shift_id')->index();
        });

        Schema::table('cash_flows', function (Blueprint $table) {
            $table->unsignedBigInteger('cash_shift_id')->nullable()->after('transaction_id')->index();
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['cash_shift_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['cash_shift_id', 'user_id']);
        });

        Schema::table('cash_flows', function (Blueprint $table) {
            $table->dropIndex(['cash_shift_id']);
        });

        Schema::table('cash_flows', function (Blueprint $table) {
            $table->dropColumn('cash_shift_id');
        });
    }
};
