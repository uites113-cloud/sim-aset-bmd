<?php

/**
 * Temporary one-time database bootstrap endpoint.
 * Remove this block after the database has been initialized.
 */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
    && parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/__ops/database-bootstrap') {
    $expected = getenv('OPS_MIGRATION_TOKEN') ?: '';
    $provided = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    if ($expected === '' || !hash_equals('Bearer ' . $expected, $provided)) {
        http_response_code(404);
        exit('Not found');
    }

    header('Content-Type: application/json; charset=utf-8');

    try {
        require __DIR__ . '/../vendor/autoload.php';

        $app = require __DIR__ . '/../bootstrap/app.php';
        $app->useStoragePath('/tmp/storage');

        $kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();

        $migrationExit = \Illuminate\Support\Facades\Artisan::call('migrate', [
            '--force' => true,
        ]);
        $migrationOutput = \Illuminate\Support\Facades\Artisan::output();

        if ($migrationExit !== 0) {
            http_response_code(500);
            echo json_encode([
                'ok' => false,
                'stage' => 'migrate',
                'output' => $migrationOutput,
            ]);
            exit;
        }

        $seedExit = \Illuminate\Support\Facades\Artisan::call('db:seed', [
            '--force' => true,
        ]);
        $seedOutput = \Illuminate\Support\Facades\Artisan::output();

        echo json_encode([
            'ok' => $seedExit === 0,
            'migrations' => $migrationOutput,
            'seeder' => $seedOutput,
        ]);

        if ($seedExit !== 0) {
            http_response_code(500);
        }
    } catch (\Throwable $e) {
        error_log('Database bootstrap failed: ' . $e);
        http_response_code(500);
        echo json_encode([
            'ok' => false,
            'error' => 'Bootstrap failed. Check Vercel runtime logs.',
        ]);
    }

    exit;
}

/**
 * Front controller Laravel untuk Vercel (runtime vercel-php).
 * Filesystem Vercel hanya-baca kecuali /tmp, jadi semua yang ditulis Laravel
 * (storage, cache view, cache paket) diarahkan ke /tmp.
 */

use Illuminate\Http\Request;

// Nilai bawaan hanya dipakai bila belum diset di Environment Variables Vercel.
$defaults = [
    'APP_ENV'               => 'production',
    'APP_DEBUG'              => 'false',
    'LOG_CHANNEL'            => 'stderr',
    'SESSION_DRIVER'         => 'cookie',
    'SESSION_SECURE_COOKIE'  => 'true',
    'CACHE_STORE'            => 'array',
    'QUEUE_CONNECTION'       => 'sync',
    'DB_CONNECTION'          => 'mysql',
    'VIEW_COMPILED_PATH'     => '/tmp/storage/framework/views',
    'APP_CONFIG_CACHE'       => '/tmp/config.php',
    'APP_ROUTES_CACHE'       => '/tmp/routes.php',
    'APP_EVENTS_CACHE'       => '/tmp/events.php',
    'APP_PACKAGES_CACHE'     => '/tmp/packages.php',
    'APP_SERVICES_CACHE'     => '/tmp/services.php',
];

foreach ($defaults as $key => $value) {
    if (getenv($key) === false) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

foreach (['app', 'framework/cache/data', 'framework/sessions', 'framework/views', 'logs'] as $dir) {
    $path = '/tmp/storage/' . $dir;

    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

define('LARAVEL_START', microtime(true));

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->useStoragePath('/tmp/storage');

$app->handleRequest(Request::capture());
