<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom datetime yang perlu digeser saat timezone aplikasi berubah
     * dari UTC ke WIB (Asia/Jakarta). Kolom tanggal saja seperti
     * cash_flows.transaction_date tidak ikut karena tidak menyimpan jam.
     *
     * @var array<string, array<int, string>>
     */
    private array $columns = [
        'users' => ['email_verified_at', 'created_at', 'updated_at'],
        'password_reset_tokens' => ['created_at'],
        'failed_jobs' => ['failed_at'],
        'customers' => ['created_at', 'updated_at'],
        'loyalty_logs' => ['created_at', 'updated_at'],
        'materials' => ['created_at', 'updated_at'],
        'product_recipes' => ['created_at', 'updated_at'],
        'products' => ['created_at', 'updated_at'],
        'stock_movements' => ['created_at', 'updated_at'],
        'suppliers' => ['created_at', 'updated_at'],
        'transaction_items' => ['created_at', 'updated_at'],
        'transactions' => ['claimed_at', 'created_at', 'updated_at', 'sumopod_expires_at'],
        'cash_shifts' => ['opened_at', 'closed_at', 'created_at', 'updated_at'],
        'cash_flows' => ['created_at', 'updated_at'],
    ];

    /**
     * Timestamp lama tersimpan dalam UTC. Setelah aplikasi memakai WIB,
     * nilai yang sama akan dibaca 7 jam lebih awal, jadi seluruh datetime
     * digeser +7 jam agar jam yang tampil tetap benar.
     */
    public function up(): void
    {
        $this->shiftAll(7);
    }

    public function down(): void
    {
        $this->shiftAll(-7);
    }

    private function shiftAll(int $hours): void
    {
        $driver = DB::connection()->getDriverName();

        foreach ($this->columns as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (Schema::hasColumn($table, $column)) {
                    $this->shiftColumn($driver, $table, $column, $hours);
                }
            }
        }
    }

    private function shiftColumn(string $driver, string $table, string $column, int $hours): void
    {
        $modifier = ($hours >= 0 ? '+' : '-').abs($hours);
        $sql = match ($driver) {
            'sqlite' => sprintf(
                'UPDATE "%s" SET "%s" = datetime("%s", \'%s hours\') WHERE "%s" IS NOT NULL',
                $table, $column, $column, $modifier, $column
            ),
            'mysql', 'mariadb' => sprintf(
                'UPDATE `%s` SET `%s` = DATE_ADD(`%s`, INTERVAL %s HOUR) WHERE `%s` IS NOT NULL',
                $table, $column, $column, $modifier, $column
            ),
            'pgsql' => sprintf(
                'UPDATE "%s" SET "%s" = "%s" + INTERVAL \'%s hours\' WHERE "%s" IS NOT NULL',
                $table, $column, $column, $modifier, $column
            ),
            'sqlsrv' => sprintf(
                'UPDATE [%s] SET [%s] = DATEADD(HOUR, %d, [%s]) WHERE [%s] IS NOT NULL',
                $table, $column, $hours, $column, $column
            ),
            default => throw new RuntimeException("Driver database tidak didukung: {$driver}"),
        };

        DB::statement($sql);
    }
};
