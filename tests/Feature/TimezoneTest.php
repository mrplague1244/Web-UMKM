<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TimezoneTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Aplikasi memakai WIB agar jam shift, struk, dan rekap harian
     * sesuai waktu kedai, bukan UTC.
     */
    public function test_application_uses_wib_timezone(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('+07:00', now()->format('P'));
    }

    /**
     * Data lama tersimpan dalam UTC. Migration harus menggeser kolom
     * datetime +7 jam, tetapi tidak menyentuh kolom tanggal saja.
     */
    public function test_existing_datetimes_are_shifted_but_date_only_columns_are_untouched(): void
    {
        DB::table('users')->insert([
            'name' => 'Uji Timezone',
            'email' => 'timezone@example.com',
            'password' => bcrypt('password'),
            'created_at' => '2026-01-01 00:00:00',
            'updated_at' => '2026-01-01 00:00:00',
        ]);

        DB::table('cash_flows')->insert([
            'type' => 'in',
            'category' => 'sales',
            'amount' => 1000,
            'description' => 'Uji timezone',
            'transaction_date' => '2026-01-01',
            'created_at' => '2026-01-01 00:00:00',
            'updated_at' => '2026-01-01 00:00:00',
        ]);

        $migration = require database_path('migrations/2026_12_13_000000_shift_datetimes_to_wib.php');
        $migration->up();

        $this->assertSame(
            '2026-01-01 07:00:00',
            DB::table('users')->where('email', 'timezone@example.com')->value('created_at')
        );

        $cashFlow = DB::table('cash_flows')->first();
        $this->assertSame('2026-01-01 07:00:00', $cashFlow->created_at);
        // Kolom tanggal saja tidak boleh bergeser.
        $this->assertSame('2026-01-01', $cashFlow->transaction_date);

        // down() harus mengembalikan nilai ke UTC semula.
        $migration->down();

        $this->assertSame(
            '2026-01-01 00:00:00',
            DB::table('users')->where('email', 'timezone@example.com')->value('created_at')
        );
    }
}
