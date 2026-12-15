<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    /**
     * Pastikan akun demo tersedia di database deployment production (mis. Railway)
     * yang tidak menjalankan seeder. Di lingkungan lokal/testing akun disiapkan
     * lewat seeder / `php artisan user:create` agar tidak mengganggu test.
     */
    public function up(): void
    {
        if (config('app.env') !== 'production') {
            return;
        }

        $now = now();

        DB::table('users')->updateOrInsert(
            ['email' => 'owner@umkm.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'cashier@umkm.com'],
            [
                'name' => 'Cahier',
                'password' => Hash::make('password'),
                'role' => 'cashier',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );
    }

    public function down(): void
    {
        if (config('app.env') !== 'production') {
            return;
        }

        DB::table('users')->whereIn('email', ['owner@umkm.com', 'cashier@umkm.com'])->delete();
    }
};
