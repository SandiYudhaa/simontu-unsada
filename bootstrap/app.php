<?php

use App\Http\Middleware\CekSesiAktif;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Konfigurasi inti aplikasi Laravel 12 mencakup routing, middleware sesi dan role, serta penanganan galat global
return Application::configure(basePath: dirname(__DIR__))
    // Mendaftarkan berkas rute web, perintah konsol, dan endpoint pemeriksaan status sistem
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Mengatur alias middleware otorisasi dan arah pengalihan otomatis pengguna
    ->withMiddleware(function (Middleware $middleware) {
        // Mendaftarkan alias middleware hak akses role dan sesi aktif tunggal
        $middleware->alias([
            'role'           => RoleMiddleware::class,
            'single.session' => CekSesiAktif::class,
        ]);

        // Mengarahkan pengguna yang belum masuk ke halaman login
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Mengarahkan pengguna yang sudah masuk sesuai status pemilihan role dan peran aktif
        $middleware->redirectUsersTo(function (Request $request) {
            if (!$request->session()->get('role_selected')) {
                return route('role.select');
            }

            return $request->user()?->isPelapor()
                ? route('pelapor.index')
                : route('dashboard');
        });
    })
    // Menangani respons galat HTTP umum agar pengguna diarahkan dengan pesan yang jelas
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            // Menangani galat 419 (token CSRF atau sesi halaman telah kedaluwarsa)
            if ($response->getStatusCode() === 419) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Sesi halaman telah kedaluwarsa. Silakan muat ulang halaman lalu coba kembali.',
                    ], 419);
                }

                // Jika terjadi saat keluar, arahkan langsung ke halaman masuk dengan pesan informasi
                if ($request->is('logout')) {
                    return redirect()->route('login')
                        ->with('info', 'Sesi Anda telah berakhir. Silakan masuk kembali.');
                }

                return redirect()->back()
                    ->withInput($request->except('password', 'password_confirmation', '_token'))
                    ->with('error', 'Sesi halaman telah kedaluwarsa. Silakan coba kembali.');
            }

            // Menangani galat 405 (metode HTTP tidak sesuai) dengan pengalihan aman ke halaman yang tepat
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