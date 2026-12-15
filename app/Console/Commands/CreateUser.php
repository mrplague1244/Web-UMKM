<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateUser extends Command
{
    /**
     * @var string
     */
    protected $signature = 'user:create
        {--name= : Nama lengkap pengguna}
        {--email= : Email yang dipakai untuk login}
        {--role=owner : Peran pengguna (owner atau cashier)}
        {--password= : Kata sandi (kosongkan agar dibuat otomatis)}';

    /**
     * @var string
     */
    protected $description = 'Membuat atau memperbarui akun pengelola (owner / kasir) tanpa membuka pendaftaran publik';

    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama pengguna');
        $email = $this->option('email') ?: $this->ask('Email login');
        $role = $this->option('role') ?: 'owner';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error("Email tidak valid: {$email}");

            return self::FAILURE;
        }

        if (! in_array($role, ['owner', 'cashier'], true)) {
            $this->error("Peran tidak dikenal: {$role}. Gunakan 'owner' atau 'cashier'.");

            return self::FAILURE;
        }

        $plainPassword = $this->option('password') ?: Str::password(14);
        $exists = User::where('email', $email)->exists();

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'role' => $role,
                'password' => $plainPassword,
            ]
        );

        $this->info($exists ? 'Akun diperbarui.' : 'Akun baru dibuat.');

        $this->table(
            ['ID', 'Nama', 'Email', 'Peran', 'Kata Sandi'],
            [[$user->id, $user->name, $user->email, $user->role, $plainPassword]]
        );

        $this->warn('Simpan kata sandi ini sekarang. Kata sandi tidak disimpan dalam bentuk terbaca di database.');

        return self::SUCCESS;
    }
}
