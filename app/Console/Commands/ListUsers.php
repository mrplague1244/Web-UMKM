<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class ListUsers extends Command
{
    /**
     * @var string
     */
    protected $signature = 'user:list
        {--role= : Filter berdasarkan peran pengguna (owner atau cashier)}';

    /**
     * @var string
     */
    protected $description = 'Menampilkan daftar akun pengelola (owner / kasir) yang terdaftar';

    public function handle(): int
    {
        $role = $this->option('role');

        if ($role !== null && ! in_array($role, ['owner', 'cashier'], true)) {
            $this->error("Peran tidak dikenal: {$role}. Gunakan 'owner' atau 'cashier'.");

            return self::FAILURE;
        }

        $users = User::query()
            ->when($role !== null, fn ($query) => $query->where('role', $role))
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'role', 'created_at']);

        if ($users->isEmpty()) {
            $this->info('Belum ada akun yang sesuai.');

            return self::SUCCESS;
        }

        $this->table(
            ['ID', 'Nama', 'Email', 'Peran', 'Dibuat'],
            $users->map(fn (User $user): array => [
                $user->id,
                $user->name,
                $user->email,
                $user->role,
                $user->created_at?->format('Y-m-d H:i') ?? '-',
            ])->all()
        );

        $this->info("Total akun: {$users->count()}");

        return self::SUCCESS;
    }
}
