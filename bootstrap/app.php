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
        $middleware->trustProxies(at: '*');

        $middleware->redirectGuestsTo(fn () => route('login', absolute: false));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard', absolute: false));

        $middleware->alias([
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (\Symfony\Component\HttpFoundation\Response $response, \Throwable $e, \Illuminate\Http\Request $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi keamanan halaman telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.',
                    ], 419);
                }

                if ($request->is('logout')) {
                    return redirect(route('login', [], false));
                }

                if ($request->is('login')) {
                    return redirect(route('login', [], false))
                        ->withInput($request->only('email', 'login_scope', 'remember'))
                        ->withErrors([
                            'email' => 'Sesi halaman login telah kedaluwarsa. Halaman telah diperbarui, silakan klik Masuk kembali.',
                        ]);
                }

                return back()
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->withErrors([
                        'error' => 'Sesi keamanan halaman telah kedaluwarsa. Silakan kirim ulang form.',
                    ]);
            }

            return $response;
        });
    })->create();
