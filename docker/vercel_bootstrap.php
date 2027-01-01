<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';

$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

// Kunci advisory session-level; koneksi langsung Neon (unpooled) mendukung ini.
$lockId = 731902027;
DB::statement("SELECT pg_advisory_lock({$lockId})");

$exitCode = 0;

try {
    $code = Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]);
    echo Artisan::output();
    if ($code !== 0) {
        $exitCode = $code;
    }

    if ($exitCode === 0 && getenv('SEED_DEMO_DATA') === 'true') {
        $users = DB::table('users')->count();
        if ($users === 0) {
            echo "Mengisi data demo awal...\n";
            $code = Artisan::call('db:seed', ['--force' => true, '--no-interaction' => true]);
            echo Artisan::output();
            if ($code !== 0) {
                $exitCode = $code;
            }
        }
    }
} finally {
    DB::statement("SELECT pg_advisory_unlock({$lockId})");
}

exit($exitCode);
