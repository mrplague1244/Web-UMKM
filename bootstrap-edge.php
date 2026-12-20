<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

echo "[bootstrap] Running database migrations...\n";
$exitCode = Artisan::call('migrate', ['--force' => true]);
echo Artisan::output();

if ($exitCode !== 0) {
    fwrite(STDERR, "[bootstrap] Migration failed with exit code {$exitCode}\n");
    exit($exitCode);
}

if (Schema::hasTable('users') && User::query()->count() === 0) {
    echo "[bootstrap] Empty users table detected — running initial DatabaseSeeder...\n";
    $seedExit = Artisan::call('db:seed', ['--force' => true]);
    echo Artisan::output();
    if ($seedExit !== 0) {
        fwrite(STDERR, "[bootstrap] Seeding failed with exit code {$seedExit}\n");
        exit($seedExit);
    }
} else {
    echo "[bootstrap] Users already exist — skipping seed.\n";
}

echo "[bootstrap] Done.\n";
