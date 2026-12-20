<?php

use App\Http\Middleware\CekSesiAktif;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role'           => RoleMiddleware::class,
            'single.session' => CekSesiAktif::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(function (Request $request) {
            if (!$request->session()->get('role_selected')) {
                return route('role.select');
            }

            return $request->user()?->isPelapor()
                ? route('pelapor.index')
                : route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi halaman kedaluwarsa. Muat ulang halaman lalu coba lagi.',
                    ], 419);
                }

                if ($request->is('logout')) {
                    return redirect()->route('login')
                        ->with('info', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
                }

                return redirect()->back()
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('error', 'Sesi halaman kedaluwarsa. Silakan coba lagi.');
            }

            if ($response->getStatusCode() === 405) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Metode permintaan tidak didukung untuk halaman ini.',
                    ], 405);
                }

                if ($request->user()) {
                    if (!$request->session()->get('role_selected')) {
                        return redirect()->route('role.select');
                    }

                    return redirect()->route($request->user()->isPelapor() ? 'pelapor.index' : 'dashboard');
                }

                return redirect()->route('login');
            }

            return $response;
        });
    })->create();