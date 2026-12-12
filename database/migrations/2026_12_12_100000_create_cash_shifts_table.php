<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Sesi kas (shift) kasir: dibuka dengan kas awal, ditutup dengan
     * perhitungan kas fisik dan selisih.
     */
    public function up(): void
    {
        Schema::create('cash_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('cashier_name');
            $table->string('status')->default('open'); // open, closed

            $table->decimal('opening_cash', 14, 2)->default(0);
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();

            // Snapshot saat shift ditutup (agar laporan lama tidak berubah
            // ketika transaksi atau kas keluar diedit di kemudian hari).
            $table->decimal('total_cash_sales', 14, 2)->default(0);
            $table->decimal('total_qris_sales', 14, 2)->default(0);
            $table->decimal('total_transfer_sales', 14, 2)->default(0);
            $table->decimal('cash_out', 14, 2)->default(0);
            $table->decimal('expected_cash', 14, 2)->default(0);
            $table->decimal('counted_cash', 14, 2)->nullable();
            $table->decimal('difference', 14, 2)->nullable();
            $table->text('closing_notes')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'opened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_shifts');
    }
};
