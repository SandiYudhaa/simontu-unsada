<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\{Auth, DB, Schema};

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
        if ($dari !== '' && $sampai !== '' && $dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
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
        $last7Days    = $now->copy()->subDays(7);

        // Pengguna aktif real-time berdasarkan sesi login yang sedang aktif
        $activeSessionCount = User::query()
            ->whereNotNull('active_session_id')
            ->where('active_session_id', '!=', '')
            ->count();

        $summary = [
            'total'       => ActivityLog::count(),
            'hari_ini'    => ActivityLog::where('created_at', '>=', $last24Hours)->count(),
            'minggu_ini'  => ActivityLog::where('created_at', '>=', $last7Days)->count(),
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

    public function publicMonitor(Request $request)
    {
        $now         = now('Asia/Jakarta');
        $last24Hours = $now->copy()->subHours(24);
        $last7Days   = $now->copy()->subDays(7);

        $onlineUsers = User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
            ->whereNotNull('active_session_id')
            ->where('active_session_id', '!=', '')
            ->orderBy('nama')
            ->get();

        $sessionTimes = [];
        if ($onlineUsers->isNotEmpty() && Schema::hasTable('sessions')) {
            $sessionIds = $onlineUsers->pluck('active_session_id')->filter()->values()->all();
            if (!empty($sessionIds)) {
                $sessionTimes = DB::table('sessions')
                    ->whereIn('id', $sessionIds)
                    ->pluck('last_activity', 'id')
                    ->all();
            }
        }

        $monthNames = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $onlineRows = $onlineUsers->map(function (User $u) use ($sessionTimes, $monthNames) {
            $loginDt = null;
            if (!empty($u->last_login_at)) {
                $loginDt = Carbon::parse($u->last_login_at)->timezone('Asia/Jakarta');
            } elseif (!empty($sessionTimes[$u->active_session_id])) {
                $loginDt = Carbon::createFromTimestamp((int) $sessionTimes[$u->active_session_id], 'Asia/Jakarta');
            }

            $lastActiveLabel = 'Sedang aktif';
            if ($loginDt) {
                $mon = $monthNames[(int) $loginDt->format('n')] ?? $loginDt->format('M');
                $lastActiveLabel = $loginDt->format('d') . ' ' . $mon . ' ' . $loginDt->format('Y, H:i') . ' WIB';
            }

            $unitNama = $u->roleUser?->satker?->nama_satker
                ?: ($u->roleUser?->satker?->kode_satker
                ?: ($u->roleUsers->first()?->satker?->nama_satker
                ?: ($u->roleUsers->first()?->satker?->kode_satker ?: 'Unit Kerja')));

            $roleNama = $u->roleUser?->role?->nama_role
                ?: ($u->roleUsers->first()?->role?->nama_role ?: 'Pengguna');

            return [
                'id'           => $u->id,
                'nama'         => $u->nama,
                'nidn_nip'     => $u->karyawan?->nidn_nip ?: ($u->email ?: '-'),
                'unit'         => $unitNama,
                'role'         => $roleNama,
                'last_active'  => $lastActiveLabel,
            ];
        })->values();

        $summary = [
            'aktor_aktif' => $onlineRows->count(),
            'hari_ini'    => ActivityLog::where('created_at', '>=', $last24Hours)->count(),
            'minggu_ini'  => ActivityLog::where('created_at', '>=', $last7Days)->count(),
            'total'       => ActivityLog::count(),
        ];

        $search    = trim((string) $request->input('q', ''));
        $modul     = trim((string) $request->input('modul', ''));
        $aktivitas = trim((string) $request->input('aktivitas', ''));
        $perPage   = (int) $request->input('per_page', 15);
        if (!in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $logQuery = ActivityLog::query()->orderBy('created_at', 'asc')->orderBy('id', 'asc');

        if ($search !== '') {
            $logQuery->where(function ($q) use ($search) {
                $q->where('actor_name', 'like', "%{$search}%")
                    ->orWhere('actor_role', 'like', "%{$search}%")
                    ->orWhere('modul', 'like', "%{$search}%")
                    ->orWhere('aktivitas', 'like', "%{$search}%")
                    ->orWhere('objek', 'like', "%{$search}%")
                    ->orWhere('rincian', 'like', "%{$search}%");
            });
        }

        if ($modul !== '') {
            $logQuery->where('modul', $modul);
        }

        if ($aktivitas !== '') {
            $logQuery->where('aktivitas', $aktivitas);
        }

        if (!$request->has('page')) {
            $totalMatching = (clone $logQuery)->count();
            $lastPage      = max(1, (int) ceil($totalMatching / $perPage));
            $logs          = $logQuery->paginate($perPage, ['*'], 'page', $lastPage)->withQueryString();
        } else {
            $logs = $logQuery->paginate($perPage)->withQueryString();
        }

        $modulOptions = ActivityLog::query()
            ->select('modul')
            ->distinct()
            ->orderBy('modul')
            ->pluck('modul');

        $todayLogs = ActivityLog::where('created_at', '>=', $last24Hours)->get(['modul']);
        $todayTotal = max(1, $todayLogs->count());
        $moduleBreakdown = $todayLogs
            ->groupBy('modul')
            ->map(fn ($items, $mod) => [
                'modul' => $mod ?: 'Lainnya',
                'total' => $items->count(),
                'pct'   => round(($items->count() / $todayTotal) * 100, 1),
            ])
            ->sortByDesc('total')
            ->take(5)
            ->values();

        $recentLogins = ActivityLog::query()
            ->where('aktivitas', 'Login')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $recentLogouts = ActivityLog::query()
            ->where('aktivitas', 'Logout')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        return view('activity_logs.publik', compact(
            'onlineRows',
            'recentLogins',
            'recentLogouts',
            'summary',
            'logs',
            'modulOptions',
            'moduleBreakdown',
            'search',
            'modul',
            'aktivitas',
            'perPage'
        ));
    }

    public function publicForceLogout(Request $request, User $user)
    {
        $oldSessionId = $user->active_session_id;

        $user->forceFill(['active_session_id' => null])->save();

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where(function ($q) use ($oldSessionId, $user) {
                    if ($oldSessionId) {
                        $q->where('id', $oldSessionId);
                    }
                    $q->orWhere('user_id', $user->id);
                })
                ->delete();
        }

        if (Auth::check() && (int) Auth::id() === (int) $user->id) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $user->loadMissing('roleUser.role', 'roleUsers.role');
        $actorRole = $user->roleUser?->role?->nama_role
            ?: ($user->roleUsers->first()?->role?->nama_role ?: 'Pengguna');

        ActivityLog::create([
            'user_id'    => $user->id,
            'actor_name' => $user->nama,
            'actor_role' => $actorRole,
            'aktivitas'  => 'Logout',
            'modul'      => 'Autentikasi',
            'objek'      => $user->nama,
            'rincian'    => "Sesi aktif {$user->nama} diakhiri melalui halaman Monitor Aktivitas.",
            'ip_address' => $this->resolveClientIp($request),
            'created_at' => now('Asia/Jakarta'),
        ]);

        return redirect()
            ->route('activity.publik')
            ->with('success', "Sesi aktif {$user->nama} berhasil diakhiri.");
    }

    public function publicForceLogoutAll(Request $request)
    {
        $onlineUsers = User::query()
            ->whereNotNull('active_session_id')
            ->where('active_session_id', '!=', '')
            ->get();

        $count = $onlineUsers->count();
        if ($count === 0) {
            return redirect()
                ->route('activity.publik')
                ->with('success', 'Tidak ada sesi pengguna aktif yang perlu diakhiri.');
        }

        $sessionIds = $onlineUsers->pluck('active_session_id')->filter()->values()->all();
        $userIds    = $onlineUsers->pluck('id')->all();

        User::whereIn('id', $userIds)->update(['active_session_id' => null]);

        if (Schema::hasTable('sessions')) {
            DB::table('sessions')
                ->where(function ($q) use ($sessionIds, $userIds) {
                    if (!empty($sessionIds)) {
                        $q->whereIn('id', $sessionIds);
                    }
                    $q->orWhereIn('user_id', $userIds);
                })
                ->delete();
        }

        if (Auth::check() && in_array((int) Auth::id(), array_map('intval', $userIds), true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        ActivityLog::create([
            'user_id'    => Auth::id(),
            'actor_name' => Auth::user()?->nama ?: 'Sistem',
            'actor_role' => Auth::user()?->role_name ?: 'Admin',
            'aktivitas'  => 'Logout',
            'modul'      => 'Autentikasi',
            'objek'      => 'Semua Sesi Aktif',
            'rincian'    => "Mengakhiri seluruh {$count} sesi pengguna aktif melalui halaman Monitor Sesi.",
            'ip_address' => $this->resolveClientIp($request),
            'created_at' => now('Asia/Jakarta'),
        ]);

        return redirect()
            ->route('activity.publik')
            ->with('success', "Berhasil mengakhiri seluruh {$count} sesi pengguna aktif.");
    }

    private function resolveClientIp(Request $request): ?string
    {
        $forwarded = $request->header('X-Forwarded-For');
        $ip = $forwarded ? trim(explode(',', $forwarded)[0]) : $request->ip();
        return $ip ? mb_substr($ip, 0, 45) : null;
    }
}