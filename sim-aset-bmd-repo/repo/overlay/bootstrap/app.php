<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (\Throwable $e) {
            $request = request();

            if (! $request->isMethod('POST') || ! $request->is('login')) {
                return null;
            }

            $reportedAttribute = '_temporary_login_exception_reported';

            if ($request->attributes->get($reportedAttribute, false)) {
                return false;
            }

            $request->attributes->set($reportedAttribute, true);

            $isDatabaseException = $e instanceof \PDOException
                || str_starts_with($e::class, 'Illuminate\\Database\\');

            if ($isDatabaseException) {
                $sqlState = null;

                for ($current = $e; $current !== null; $current = $current->getPrevious()) {
                    if (! $current instanceof \PDOException) {
                        continue;
                    }

                    $code = $current->getCode();

                    if (is_string($code) && preg_match('/\A[A-Z0-9]{5}\z/i', $code) === 1) {
                        $sqlState = strtoupper($code);
                        break;
                    }
                }

                $safeMessage = $sqlState !== null
                    ? 'Database exception; SQLSTATE '.$sqlState
                    : 'Database exception; SQLSTATE unavailable';
            } else {
                $safeMessage = match (true) {
                    $e instanceof \TypeError => 'PHP type error; details withheld',
                    $e instanceof \Error => 'PHP error; details withheld',
                    $e instanceof \InvalidArgumentException => 'Invalid argument exception; details withheld',
                    $e instanceof \RuntimeException => 'Runtime exception; details withheld',
                    default => 'Unhandled exception; details withheld',
                };
            }

            $vercelRequestId = $request->header('x-vercel-id');

            if (! is_string($vercelRequestId)
                || preg_match('/\A[A-Za-z0-9:_-]{1,128}\z/', $vercelRequestId) !== 1) {
                $vercelRequestId = null;
            }

            Log::error('Temporary login exception report', [
                'exception_class' => $e::class,
                'message' => $safeMessage,
                'file' => basename($e->getFile()),
                'line' => $e->getLine(),
                'http_method' => $request->method(),
                'path' => '/'.ltrim($request->path(), '/'),
                'vercel_request_id' => $vercelRequestId,
            ]);

            return false;
        });
    })->create();
