<?php

use App\Http\Middleware\Role;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Support\Facades\Log;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(SecurityHeaders::class);
        $middleware->trustHosts(at: fn () => [
            '^'.preg_quote((string) parse_url(config('app.url'), PHP_URL_HOST)).'$',
        ], subdomains: false);
        $middleware->prependToPriorityList(SubstituteBindings::class, Role::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->report(function (QueryException $error) {
            // QueryException messages may include bound personal data.
            Log::error('database.query_failed', ['code' => $error->getCode()]);

            return false;
        });
    })->create();
