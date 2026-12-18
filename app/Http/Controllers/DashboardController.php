<?php

namespace App\Http\Controllers;

use App\Models\{Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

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
        $performanceRows = $this->buildPerformanceData($user);

        return view('dashboard', compact(
            'user', 'totalTask', 'doneTask', 'progTask', 'onTimePct',
            'incomingTasks', 'recentTasks', 'performanceRows'
        ));
    }

    public function monitoring()
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');
        $performanceRows = $this->buildPerformanceData($user);

        return view('monitoring.index', compact('user', 'performanceRows'));
    }

    public function profile()
    {
        $user = Auth::user()->load(['karyawan', 'roleUser.role', 'roleUser.satker']);
        return view('profile.index', compact('user'));
    }

    private function buildPerformanceData(User $authUser): array
    {
        $staffUsers = User::with(['karyawan', 'roleUser.role', 'roleUser.satker', 'tasks'])
            ->where('status', 'Aktif')
            ->get()
            ->filter(fn ($u) => $u->isStaff());

        if ($authUser->isStaff()) {
            $staffUsers = $staffUsers->where('id', $authUser->id);
        } elseif ($authUser->isKepala()) {
            $staffUsers = $staffUsers->filter(fn ($u) => (int) $u->satker_id === (int) $authUser->satker_id);
        }

        $rows = [];
        foreach ($staffUsers as $u) {
            $myTasks    = $u->tasks;
            $total      = $myTasks->count();
            $doneOnTime = $myTasks->filter(fn ($t) => $t->status === 'Selesai' && (!$t->deadline || !$t->completed_date || $t->completed_date->lte($t->deadline)))->count();
            $doneLate   = $myTasks->filter(fn ($t) => $t->status === 'Selesai' && $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline))->count();
            $overdue    = $myTasks->where('status', 'Terlambat')->count() + $doneLate;
            $avgProg    = $total === 0 ? 0 : (int) round($myTasks->avg('progres'));
            $onTimeRate = $total === 0 ? 100 : (int) round((($total - $overdue) / $total) * 100);
            $score      = $total === 0 ? 0 : max(0, min(100, (int) round(($avgProg * 0.6) + ($onTimeRate * 0.4))));

            $predikat = 'Belum Ada Tugas';
            if ($total > 0) {
                if ($score >= 85) {
                    $predikat = 'Sangat Baik (A)';
                } elseif ($score >= 70) {
                    $predikat = 'Baik (B)';
                } elseif ($score >= 55) {
                    $predikat = 'Cukup (C)';
                } else {
                    $predikat = 'Perlu Pembinaan (D)';
                }
            }

            $rows[] = [
                'nama'        => $u->nama,
                'satker_kode' => $u->satker_kode,
                'jabatan'     => $u->karyawan->jabatan ?? 'Staf Unit Kerja',
                'total'       => $total,
                'done_ontime' => $doneOnTime,
                'overdue'     => $overdue,
                'avg_prog'    => $avgProg,
                'score'       => $score,
                'predikat'    => $predikat,
            ];
        }

        usort($rows, fn ($a, $b) => $b['score'] <=> $a['score']);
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

        $nama  = trim($data['nama']);
        $email = trim($data['email']);

        $user->update([
            'nama'  => $nama,
            'email' => $email,
        ]);

        if ($user->karyawan) {
            $user->karyawan->update([
                'nama'    => $nama,
                'jabatan' => trim((string) ($data['jabatan'] ?? '')) ?: $user->karyawan->jabatan,
            ]);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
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