<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekSesiAktif
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $currentSessionId = $request->session()->getId();

        if (empty($user->active_session_id)) {
            $user->forceFill([
                'active_session_id' => $currentSessionId,
            ])->save();

            return $next($request);
        }

        if ($user->active_session_id !== $currentSessionId) {
            $alert = [
                'title'   => 'Sesi Berakhir Otomatis',
                'message' => 'Akun ini baru saja masuk dari perangkat atau browser lain. Jika ini bukan Anda, segera masuk kembali dan ganti kata sandi.',
                'time'    => $this->formatLoginTime($user->last_login_at),
                'ip'      => $user->last_login_ip ?: '-',
            ];

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            $request->session()->flash('security_alert', $alert);

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'valid'    => false,
                    'reason'   => 'session_replaced',
                    'redirect' => route('login'),
                ], 401);
            }

            return redirect()->route('login');
        }

        return $next($request);
    }

    private function formatLoginTime($timestamp): string
    {
        $dt = $timestamp
            ? $timestamp->copy()->timezone('Asia/Jakarta')
            : now('Asia/Jakarta');

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $monthName = $months[(int) $dt->format('n')] ?? $dt->format('M');

        return $dt->format('d') . ' ' . $monthName . ' ' . $dt->format('Y, H:i') . ' WIB';
    }
}