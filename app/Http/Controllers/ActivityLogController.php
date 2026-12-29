<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        abort_unless($user && $user->isAdmin(), 403, 'Hanya Admin yang dapat melihat Riwayat Aktivitas.');

        $search    = trim((string) $request->input('q', ''));
        $modul     = trim((string) $request->input('modul', ''));
        $aktivitas = trim((string) $request->input('aktivitas', ''));
        $dari      = trim((string) $request->input('dari', ''));
        $sampai    = trim((string) $request->input('sampai', ''));
        $perPage   = (int) $request->input('per_page', 15);

        if (!in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 15;
        }
        if ($dari !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
            $dari = '';
        }
        if ($sampai !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
            $sampai = '';
        }

        $query = ActivityLog::query()->orderBy('created_at', 'asc')->orderBy('id', 'asc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('actor_name', 'like', "%{$search}%")
                    ->orWhere('actor_role', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%")
                    ->orWhere('modul', 'like', "%{$search}%")
                    ->orWhere('objek', 'like', "%{$search}%")
                    ->orWhere('rincian', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($modul !== '') {
            $query->where('modul', $modul);
        }

        if ($aktivitas !== '') {
            $query->where('aktivitas', $aktivitas);
        }

        if ($dari !== '') {
            $query->whereDate('created_at', '>=', $dari);
        }

        if ($sampai !== '') {
            $query->whereDate('created_at', '<=', $sampai);
        }

        // Urutan kronologis: Sebelumnya = riwayat lebih lama, Berikutnya = riwayat lebih baru.
        // Saat halaman pertama kali dibuka tanpa parameter ?page=, langsung tampilkan halaman terbaru.
        if (!$request->has('page')) {
            $totalMatching = (clone $query)->count();
            $lastPage      = max(1, (int) ceil($totalMatching / $perPage));
            $logs          = $query->paginate($perPage, ['*'], 'page', $lastPage)->withQueryString();
        } else {
            $logs = $query->paginate($perPage)->withQueryString();
        }

        $now          = now('Asia/Jakarta');
        $last24Hours  = $now->copy()->subHours(24);
        $weekStart    = $now->copy()->startOfWeek()->toDateString();

        // Pengguna aktif real-time berdasarkan sesi login yang sedang aktif
        $activeSessionCount = User::query()
            ->whereNotNull('active_session_id')
            ->where('active_session_id', '!=', '')
            ->count();

        $summary = [
            'total'       => ActivityLog::count(),
            'hari_ini'    => ActivityLog::where('created_at', '>=', $last24Hours)->count(),
            'minggu_ini'  => ActivityLog::whereDate('created_at', '>=', $weekStart)->count(),
            'aktor_aktif' => $activeSessionCount,
        ];

        $modulOptions = ActivityLog::query()
            ->select('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        $aktivitasOptions = ActivityLog::query()
            ->select('aktivitas')
            ->distinct()
            ->orderBy('aktivitas')
            ->pluck('aktivitas');

        return view('activity_logs.index', compact(
            'logs',
            'summary',
            'modulOptions',
            'aktivitasOptions',
            'search',
            'modul',
            'aktivitas',
            'dari',
            'sampai',
            'perPage'
        ));
    }
}