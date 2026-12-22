<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Middleware otorisasi untuk memverifikasi status keaktifan akun serta kecocokan hak akses role sebelum memasuki halaman tertentu.
class RoleMiddleware
{
    // Memproses permintaan yang masuk sebelum diteruskan ke controller tujuan
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->status !== 'Aktif') {
            if ($user->active_session_id === $request->session()->getId()) {
                $user->forceFill(['active_session_id' => null])->save();
            }
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'uname' => 'Akun Anda sedang nonaktif. Silakan hubungi Admin.',
            ]);
        }

        $userRole = $user->role_name;
        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Akses ditolak untuk peran Anda.');
        }

        return $next($request);
    }
}