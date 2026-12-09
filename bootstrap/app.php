<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => \App\Http\Middleware\EnsureAdmin::class,
        ]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('account.index'));
        // Trust the proxy headers sent by cPanel / Cloudflare so HTTPS is detected correctly.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Fresh upload that has not been installed yet (no tables, or DB not reachable):
        // send the owner to the web installer instead of showing a server error.
        $exceptions->render(function (\Illuminate\Database\QueryException $e, \Illuminate\Http\Request $request) {
            if ($request->is('install') || file_exists(\App\Http\Controllers\InstallController::lockFile())) {
                return null;
            }
            try {
                $installed = \Illuminate\Support\Facades\Schema::hasTable('migrations');
            } catch (\Throwable) {
                $installed = false;
            }

            return $installed ? null : redirect('/install');
        });
    })->create();
