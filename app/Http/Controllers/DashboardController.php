<?php

namespace App\Http\Controllers;

use App\Models\{Task, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Storage};

class DashboardController extends Controller
{
    public function index()
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

        $query = Task::with(['pic', 'targetSatker', 'pelapor'])->latest('id');
        if ($user->isStaff()) {
            $query->where('pic_user_id', $user->id);
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $query->where(function ($sub) use ($satkerId) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
            });
        }

        $tasks = $query->get();
        $incomingTasks = !$user->isStaff()
            ? $tasks->where('status', 'Menunggu Penugasan')->values()
            : collect();

        $totalTask = $tasks->count();
        $doneTask  = $tasks->where('status', 'Selesai')->count();
        $progTask  = $tasks->whereIn('status', ['In Progress', 'Pending', 'Menunggu Penugasan'])->count();
        $doneLate  = $tasks->filter(fn ($t) => $t->status === 'Selesai' && $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline))->count();
        $lateTask  = $tasks->where('status', 'Terlambat')->count() + $doneLate;
        $onTimePct = $totalTask === 0 ? 100 : max(0, (int) round((($totalTask - $lateTask) / $totalTask) * 100));

        $recentTasks = $tasks->take(8);
        $performanceRows = $this->buildPerformanceData($user, 'all');

        return view('dashboard', compact(
            'user', 'totalTask', 'doneTask', 'progTask', 'onTimePct',
            'incomingTasks', 'recentTasks', 'performanceRows'
        ));
    }

    public function monitoring(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

        $nowJkt = now('Asia/Jakarta');
        $defaultPeriode = $nowJkt->format('Y-m');
        $requested = trim((string) $request->query('periode', $defaultPeriode));

        if ($requested === 'all' || preg_match('/^\d{4}-\d{2}$/', $requested)) {
            $selectedPeriode = $requested;
        } else {
            $selectedPeriode = $defaultPeriode;
        }

        $periodeOptions = [];
        for ($m = 0; $m < 6; $m++) {
            $dt = $nowJkt->copy()->startOfMonth()->subMonths($m);
            $periodeOptions[$dt->format('Y-m')] = $dt->locale('id')->translatedFormat('F Y');
        }
        $periodeOptions['all'] = 'Semua Waktu';

        $periodeLabel = $periodeOptions[$selectedPeriode] ?? (
            $selectedPeriode === 'all'
                ? 'Semua Waktu'
                : Carbon::createFromFormat('Y-m', $selectedPeriode)->locale('id')->translatedFormat('F Y')
        );

        $performanceRows = $this->buildPerformanceData($user, $selectedPeriode);

        return view('monitoring.index', compact(
            'user',
            'performanceRows',
            'selectedPeriode',
            'periodeOptions',
            'periodeLabel'
        ));
    }

    public function profile()
    {
        $user = Auth::user()->load(['karyawan', 'roleUser.role', 'roleUser.satker']);
        return view('profile.index', compact('user'));
    }

    private function buildPerformanceData(User $authUser, string $periode = 'all'): array
    {
        $staffUsers = User::with(['karyawan', 'roleUser.role', 'roleUser.satker', 'tasks', 'absensis'])
            ->get()
            ->filter(fn ($u) => $u->isStaff());

        if ($authUser->isStaff()) {
            $staffUsers = $staffUsers->where('id', $authUser->id);
        } elseif ($authUser->isKepala()) {
            $staffUsers = $staffUsers->filter(fn ($u) => (int) $u->satker_id === (int) $authUser->satker_id);
        }

        $rows = [];
        foreach ($staffUsers as $u) {
            $myTasks = $u->tasks;
            $myAbsensis = $u->absensis;

            if ($periode !== 'all') {
                $myTasks = $myTasks->filter(function ($t) use ($periode) {
                    $refDate = $t->tanggal ?? $t->created_at;
                    return $refDate && $refDate->format('Y-m') === $periode;
                })->values();

                $myAbsensis = $myAbsensis->filter(function ($a) use ($periode) {
                    return $a->tanggal && $a->tanggal->format('Y-m') === $periode;
                })->values();
            }

            $total = $myTasks->count();
            $doneOnTime = 0;
            $doneLate = 0;
            $stillOverdue = 0;
            $poinTugas = 0;

            foreach ($myTasks as $t) {
                if ($t->status === 'Selesai') {
                    $isLate = $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline);
                    if ($isLate) {
                        $doneLate++;
                        $poinTugas += 5;
                    } else {
                        $doneOnTime++;
                        $poinTugas += match ($t->prioritas) {
                            'Tinggi' => 15,
                            'Rendah' => 5,
                            default  => 10,
                        };
                    }
                } elseif ($t->status === 'Terlambat') {
                    $stillOverdue++;
                    $poinTugas -= 5;
                }
            }

            $overdue = $stillOverdue + $doneLate;
            $avgProg = $total === 0 ? 0 : (int) round($myTasks->avg('progres'));

            $hadirTepat = $myAbsensis->where('status', 'Hadir')->count();
            $hadirTelat = $myAbsensis->where('status', 'Terlambat')->count();
            $izinSakit  = $myAbsensis->whereIn('status', ['Izin', 'Sakit'])->count();
            $alpaCount  = $myAbsensis->where('status', 'Alpa')->count();
            $totalAbsen = $myAbsensis->count();

            $poinAbsensi = ($hadirTepat * 2) + ($hadirTelat * 1) - ($alpaCount * 3);
            $totalPoin   = max(0, $poinTugas + $poinAbsensi);
            $hasActivity = $total > 0 || $totalAbsen > 0;

            if (!$hasActivity) {
                $predikat  = 'Belum Ada Aktivitas';
                $gradeCode = '-';
            } elseif ($totalPoin >= 100) {
                $predikat  = 'Sangat Baik (A)';
                $gradeCode = 'A';
            } elseif ($totalPoin >= 70) {
                $predikat  = 'Baik (B)';
                $gradeCode = 'B';
            } elseif ($totalPoin >= 40) {
                $predikat  = 'Cukup (C)';
                $gradeCode = 'C';
            } else {
                $predikat  = 'Perlu Pembinaan (D)';
                $gradeCode = 'D';
            }

            $rows[] = [
                'nama'         => $u->nama,
                'satker_kode'  => $u->satker_kode,
                'jabatan'      => $u->karyawan->jabatan ?? 'Staf Unit Kerja',
                'total'        => $total,
                'done_ontime'  => $doneOnTime,
                'done_late'    => $doneLate,
                'overdue'      => $overdue,
                'avg_prog'     => $avgProg,
                'hadir_tepat'  => $hadirTepat,
                'hadir_telat'  => $hadirTelat,
                'izin_sakit'   => $izinSakit,
                'alpa'         => $alpaCount,
                'poin_tugas'   => $poinTugas,
                'poin_absensi' => $poinAbsensi,
                'total_poin'   => $totalPoin,
                'score'        => $totalPoin,
                'has_activity' => $hasActivity,
                'grade_code'   => $gradeCode,
                'predikat'     => $predikat,
            ];
        }

        usort($rows, function ($a, $b) {
            if ($b['total_poin'] !== $a['total_poin']) {
                return $b['total_poin'] <=> $a['total_poin'];
            }
            if ($b['done_ontime'] !== $a['done_ontime']) {
                return $b['done_ontime'] <=> $a['done_ontime'];
            }
            return $b['hadir_tepat'] <=> $a['hadir_tepat'];
        });

        return $rows;
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'nama'    => 'required|string|max:120',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'jabatan' => 'nullable|string|max:150',
        ]);

        $user->update([
            'nama'  => $data['nama'],
            'email' => $data['email'],
        ]);

        if ($user->karyawan) {
            $user->karyawan->update([
                'nama'    => $data['nama'],
                'jabatan' => $data['jabatan'] ?: $user->karyawan->jabatan,
            ]);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image'    => 'File harus berupa gambar yang valid.',
            'foto_profil.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_profil.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('avatars', 'public');
        $user->update(['foto_profil' => $path]);

        return redirect()->route('profile.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    public function deletePhoto()
    {
        $user = Auth::user();
        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->update(['foto_profil' => null]);

        return redirect()->route('profile.index')->with('success', 'Foto profil berhasil dihapus.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui.');
    }
}