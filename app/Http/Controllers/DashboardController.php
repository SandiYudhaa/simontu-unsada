<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, MasterReferensi, Task, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\{Auth, Hash, Storage};
use Illuminate\Validation\Rule;

// Controller untuk menyajikan ringkasan statistik Dashboard, halaman Monitoring Kinerja khusus Staff, serta pratinjau cetak rekap PDF.
class DashboardController extends Controller
{
    // Menghitung ringkasan indikator atau akumulasi poin melalui metode hitungPoinTugas
    private function hitungPoinTugas(Collection $tasks): float
    {
        $poin = 0.0;
        foreach ($tasks as $t) {
            if ($t->status === 'Selesai') {
                $isLate = $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline);
                $share = (float) $t->poin_per_pic;
                $poin += $isLate ? round($share * 0.5, 1) : $share;
            } elseif ($t->status === 'Terlambat') {
                $poin -= 5.0;
            }
        }
        return round(max(0.0, $poin), 1);
    }

    // Menghitung ringkasan indikator atau akumulasi poin melalui metode ringkasanStatistik
    private function ringkasanStatistik(Collection $tasks): array
    {
        $total = $tasks->count();
        $done = $tasks->where('status', 'Selesai')->count();
        $overdueActive = $tasks->where('status', 'Terlambat')->count();
        $doneLate = $tasks->filter(fn ($t) => $t->status === 'Selesai' && $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline))->count();
        $lateTotal = $overdueActive + $doneLate;
        $inProgress = $tasks->filter(fn ($t) => !in_array($t->status, ['Selesai', 'Terlambat'], true))->count();
        $onTimePct = $total === 0 ? 100 : max(0, (int) round((($total - $lateTotal) / $total) * 100));

        return [
            'total'       => $total,
            'done'        => $done,
            'in_progress' => $inProgress,
            'overdue'     => $overdueActive,
            'late_total'  => $lateTotal,
            'on_time_pct' => $onTimePct,
            'poin'        => $this->hitungPoinTugas($tasks),
        ];
    }

    // Menyiapkan dan mengolah data pendukung melalui metode resolvePeriode
    private function resolvePeriode(Request $request): array
    {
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

        return [$selectedPeriode, $periodeOptions, $periodeLabel];
    }

    // Menampilkan halaman utama beserta data yang sudah disesuaikan dengan hak akses pengguna
    public function index()
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

        $query = Task::with(['pic', 'pics', 'targetSatker', 'pelapor'])->latest('id');
        if ($user->isStaff()) {
            $query->where(function ($sub) use ($user) {
                $sub->where('pic_user_id', $user->id)
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $user->id));
            });
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $query->where(function ($sub) use ($satkerId, $user) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhere('pic_user_id', $user->id)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId))
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $user->id))
                    ->orWhereHas('pics.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
            });
        }

        $tasks = $query->get();
        $incomingTasks = !$user->isStaff()
            ? $tasks->where('status', 'Menunggu Penugasan')->values()
            : collect();

        $scopeStats = $this->ringkasanStatistik($tasks);
        $totalTask  = $scopeStats['total'];
        $doneTask   = $scopeStats['done'];
        $progTask   = $scopeStats['in_progress'];
        $onTimePct  = $scopeStats['on_time_pct'];

        $myTasks = $tasks->filter(fn ($t) => $t->hasPic((int) $user->id))->values();
        $myStats = $this->ringkasanStatistik($myTasks);

        $unitMemberStats = [];
        if ($user->isKepala() || $user->isAdmin()) {
            $members = User::with(['karyawan', 'roleUser.role', 'roleUser.satker'])
                ->where('status', 'Aktif')
                ->get()
                ->filter(function ($u) use ($user) {
                    if (!$u->isStaff()) {
                        return false;
                    }
                    if ($user->isKepala()) {
                        return (int) $u->satker_id === (int) $user->satker_id;
                    }
                    return true;
                })
                ->values();

            foreach ($members as $m) {
                $mTasks = $tasks->filter(fn ($t) => $t->hasPic((int) $m->id))->values();
                $st = $this->ringkasanStatistik($mTasks);
                $unitMemberStats[] = [
                    'id'          => $m->id,
                    'nama'        => $m->nama,
                    'satker_kode' => $m->satker_kode,
                    'satker_nama' => $m->satker_name,
                    'jabatan'     => $m->karyawan->jabatan ?? 'Staf Unit Kerja',
                    'total'       => $st['total'],
                    'done'        => $st['done'],
                    'in_progress' => $st['in_progress'],
                    'overdue'     => $st['overdue'],
                    'on_time_pct' => $st['on_time_pct'],
                    'poin'        => $st['poin'],
                ];
            }

            usort($unitMemberStats, function ($a, $b) {
                if ($b['poin'] !== $a['poin']) {
                    return $b['poin'] <=> $a['poin'];
                }
                if ($b['done'] !== $a['done']) {
                    return $b['done'] <=> $a['done'];
                }
                return strcmp($a['nama'], $b['nama']);
            });
        }

        $recentTasks = $tasks->take(8);
        $performanceRows = $this->buildPerformanceData($user, 'all');
        $statusAwalList = MasterReferensi::daftarAktif(MasterReferensi::GRUP_STATUS_AWAL, ['Ditugaskan']);
        $assignedStatusCandidates = array_values(array_filter(
            $statusAwalList,
            fn ($item) => mb_strtolower(trim((string) $item)) !== 'menunggu penugasan'
        ));
        $defaultStatusAwal = collect($assignedStatusCandidates)
            ->first(fn ($item) => mb_strtolower(trim((string) $item)) === 'ditugaskan')
            ?? ($assignedStatusCandidates[0] ?? 'Ditugaskan');

        $topComplaintTopics = [];
        $topComplaintTotal = 0;
        $totalDistinctTopics = 0;

        if ($user->isAdmin() || $user->isKepala()) {
            $topComplaintTotal = $tasks->count();
            $groupedTopics = $tasks->groupBy(function ($t) {
                $label = trim((string) ($t->sub_kategori ?? ''));
                return $label !== '' ? $label : 'Lainnya';
            });

            $totalDistinctTopics = $groupedTopics->count();
            $mappedTopics = $groupedTopics->map(function ($items, $topic) use ($topComplaintTotal) {
                $count = $items->count();
                $done  = $items->where('status', 'Selesai')->count();
                return [
                    'topik'  => $topic,
                    'total'  => $count,
                    'done'   => $done,
                    'active' => $count - $done,
                    'pct'    => $topComplaintTotal > 0 ? round(($count / $topComplaintTotal) * 100, 1) : 0,
                ];
            })->values()->all();

            usort($mappedTopics, function ($a, $b) {
                if ($b['total'] !== $a['total']) {
                    return $b['total'] <=> $a['total'];
                }
                return strcmp($a['topik'], $b['topik']);
            });

            $topComplaintTopics = array_slice($mappedTopics, 0, 6);
        }

        return view('dashboard', compact(
            'user', 'totalTask', 'doneTask', 'progTask', 'onTimePct',
            'myStats', 'unitMemberStats', 'defaultStatusAwal',
            'topComplaintTopics', 'topComplaintTotal', 'totalDistinctTopics',
            'incomingTasks', 'recentTasks', 'performanceRows'
        ));
    }

    // Menampilkan halaman Monitoring Kinerja Staff lengkap dengan filter periode dan unit
    public function monitoring(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

        [$selectedPeriode, $periodeOptions, $periodeLabel] = $this->resolvePeriode($request);
        $performanceRows = $this->buildPerformanceData($user, $selectedPeriode);

        return view('monitoring.index', compact(
            'user',
            'performanceRows',
            'selectedPeriode',
            'periodeOptions',
            'periodeLabel'
        ));
    }

    // Menangani proses logika untuk fungsi cetakMonitoringPdf
    public function cetakMonitoringPdf(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load(['karyawan', 'roleUser.satker']);

        [$selectedPeriode, $periodeOptions, $periodeLabel] = $this->resolvePeriode($request);
        $unitFilter = trim((string) $request->query('unit', ''));

        $performanceRows = $this->buildPerformanceData($user, $selectedPeriode);
        if ($unitFilter !== '') {
            $unitLower = mb_strtolower($unitFilter);
            $performanceRows = array_values(array_filter(
                $performanceRows,
                fn ($r) => mb_strtolower((string) ($r['satker_kode'] ?? '')) === $unitLower
                    || mb_strtolower((string) ($r['satker_nama'] ?? '')) === $unitLower
            ));
        }

        $taskQuery = Task::with(['pic', 'pics', 'targetSatker'])->latest('tanggal')->latest('id');
        if ($user->isStaff()) {
            $taskQuery->where(function ($sub) use ($user) {
                $sub->where('pic_user_id', $user->id)
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $user->id));
            });
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $taskQuery->where(function ($sub) use ($satkerId) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId))
                    ->orWhereHas('pics.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
            });
        }

        $taskRows = $taskQuery->get();

        if ($selectedPeriode !== 'all') {
            $taskRows = $taskRows->filter(function ($t) use ($selectedPeriode) {
                $refDate = $t->tanggal ?? $t->created_at;
                return $refDate && $refDate->format('Y-m') === $selectedPeriode;
            })->values();
        }

        if ($unitFilter !== '') {
            $unitLower = mb_strtolower($unitFilter);
            $taskRows = $taskRows->filter(function ($t) use ($unitLower) {
                $kode = mb_strtolower((string) ($t->targetSatker->kode_satker ?? $t->pic?->satker_kode ?? ''));
                $nama = mb_strtolower((string) ($t->targetSatker->nama_satker ?? $t->pic?->roleUser?->satker?->nama_satker ?? ''));
                return $kode === $unitLower || $nama === $unitLower;
            })->values();
        }

        $unitLabel = $unitFilter !== ''
            ? ($performanceRows[0]['satker_nama'] ?? $unitFilter)
            : ($user->isKepala() ? ($user->roleUser?->satker?->nama_satker ?? $user->satker_kode) : 'Semua Unit Kerja');

        ActivityLog::record('Export', 'Monitoring Kinerja', 'Mencetak laporan rekapitulasi monitoring kinerja.', 'Rekap Kinerja');

        return view('monitoring.cetak_rekap', compact(
            'user',
            'performanceRows',
            'taskRows',
            'selectedPeriode',
            'periodeLabel',
            'unitLabel'
        ));
    }

    // Menangani proses logika untuk fungsi profile
    public function profile()
    {
        $user = Auth::user()->load(['karyawan', 'roleUser.role', 'roleUser.satker']);
        return view('profile.index', compact('user'));
    }

    // Menyiapkan dan mengolah data pendukung melalui metode buildPerformanceData
    private function buildPerformanceData(User $authUser, string $periode = 'all'): array
    {
        $staffUsers = User::with(['karyawan', 'roleUser.role', 'roleUser.satker', 'absensis'])
            ->get()
            ->filter(fn ($u) => $u->isStaff());

        if ($authUser->isStaff()) {
            $staffUsers = $staffUsers->where('id', $authUser->id);
        } elseif ($authUser->isKepala()) {
            $staffUsers = $staffUsers->filter(fn ($u) => (int) $u->satker_id === (int) $authUser->satker_id);
        }

        $allTasks = Task::with(['pic', 'pics'])->get();

        $rows = [];
        foreach ($staffUsers as $u) {
            $myTasks = $allTasks->filter(fn ($t) => $t->hasPic((int) $u->id))->values();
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
            $poinDoneOnTime = 0.0;
            $poinDoneLate = 0.0;
            $poinOverdue = 0.0;
            $poinTugas = 0.0;

            foreach ($myTasks as $t) {
                $share = (float) $t->poin_per_pic;
                if ($t->status === 'Selesai') {
                    $isLate = $t->deadline && $t->completed_date && $t->completed_date->gt($t->deadline);
                    if ($isLate) {
                        $doneLate++;
                        $lateShare = round($share * 0.5, 1);
                        $poinDoneLate += $lateShare;
                        $poinTugas += $lateShare;
                    } else {
                        $doneOnTime++;
                        $poinDoneOnTime += $share;
                        $poinTugas += $share;
                    }
                } elseif ($t->status === 'Terlambat') {
                    $stillOverdue++;
                    $poinOverdue -= 5.0;
                    $poinTugas -= 5.0;
                }
            }

            $poinDoneOnTime = round($poinDoneOnTime, 1);
            $poinDoneLate = round($poinDoneLate, 1);
            $poinOverdue = round($poinOverdue, 1);
            $poinTugas = round($poinTugas, 1);
            $overdue = $stillOverdue + $doneLate;
            $avgProg = $total === 0 ? 0 : (int) round($myTasks->avg('progres'));

            $hadirTepat = $myAbsensis->where('status', 'Hadir')->count();
            $hadirTelat = $myAbsensis->where('status', 'Terlambat')->count();
            $izinSakit  = $myAbsensis->whereIn('status', ['Izin', 'Sakit'])->count();
            $alpaCount  = $myAbsensis->where('status', 'Alpa')->count();
            $totalAbsen = $myAbsensis->count();

            $poinHadirTepat = $hadirTepat * 2;
            $poinHadirTelat = $hadirTelat * 1;
            $poinAlpa       = -($alpaCount * 3);
            $poinAbsensi    = $poinHadirTepat + $poinHadirTelat + $poinAlpa;
            $rawTotalPoin   = round($poinTugas + $poinAbsensi, 1);
            $totalPoin      = round(max(0.0, $rawTotalPoin), 1);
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

            $satkerNama = trim((string) ($u->roleUser?->satker?->nama_satker ?? $u->satker_nama ?? $u->satker_kode ?? '-'));

            $rows[] = [
                'nama'             => $u->nama,
                'satker_kode'      => $u->satker_kode,
                'satker_nama'      => $satkerNama !== '' ? $satkerNama : ($u->satker_kode ?: '-'),
                'jabatan'          => $u->karyawan->jabatan ?? 'Staf Unit Kerja',
                'total'            => $total,
                'done_ontime'      => $doneOnTime,
                'done_late'        => $doneLate,
                'still_overdue'    => $stillOverdue,
                'overdue'          => $overdue,
                'avg_prog'         => $avgProg,
                'hadir_tepat'      => $hadirTepat,
                'hadir_telat'      => $hadirTelat,
                'izin_sakit'       => $izinSakit,
                'alpa'             => $alpaCount,
                'poin_done_ontime' => $poinDoneOnTime,
                'poin_done_late'   => $poinDoneLate,
                'poin_overdue'     => $poinOverdue,
                'poin_tugas'       => $poinTugas,
                'poin_hadir_tepat' => $poinHadirTepat,
                'poin_hadir_telat' => $poinHadirTelat,
                'poin_alpa'        => $poinAlpa,
                'poin_absensi'     => $poinAbsensi,
                'raw_total_poin'   => $rawTotalPoin,
                'total_poin'       => $totalPoin,
                'score'            => $totalPoin,
                'has_activity'     => $hasActivity,
                'grade_code'       => $gradeCode,
                'predikat'         => $predikat,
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

    // Memvalidasi dan memperbarui data melalui metode updateProfile
    public function updateProfile(Request $request)
    {
        $user = Auth::user()->load('karyawan');

        $nipInput = trim((string) $request->input('nip', ''));
        $nikKaryawanInput = trim((string) $request->input('nik_karyawan', ''));
        $request->merge([
            'nip'          => $nipInput !== '' ? $nipInput : null,
            'nik_karyawan' => $nikKaryawanInput !== '' ? $nikKaryawanInput : null,
        ]);

        $rules = [
            'nama'    => 'required|string|max:120',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'jabatan' => 'nullable|string|max:150',
        ];

        if (!$user->isPelapor()) {
            $rules['nip'] = [
                'nullable',
                'string',
                'max:40',
                Rule::unique('karyawan', 'nip')->ignore($user->karyawan?->id),
            ];
            $rules['nik_karyawan'] = [
                'nullable',
                'string',
                'max:40',
                Rule::unique('karyawan', 'nik_karyawan')->ignore($user->karyawan?->id),
            ];
        }

        $data = $request->validate($rules, [
            'nama.required'       => 'Nama lengkap wajib diisi.',
            'email.required'      => 'Alamat email wajib diisi.',
            'email.email'         => 'Format alamat email tidak valid.',
            'email.unique'        => 'Email tersebut sudah terdaftar pada akun lain.',
            'nip.unique'          => 'NIP tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIP yang berbeda.',
            'nip.max'             => 'NIP maksimal 40 karakter.',
            'nik_karyawan.unique' => 'NIK Karyawan tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIK Karyawan yang berbeda.',
            'nik_karyawan.max'    => 'NIK Karyawan maksimal 40 karakter.',
        ]);

        $user->update([
            'nama'  => $data['nama'],
            'email' => $data['email'],
        ]);

        if (!$user->isPelapor()) {
            $nip = $data['nip'] ?? null;
            $nikKaryawan = $data['nik_karyawan'] ?? null;
            $jabatan = trim((string) ($data['jabatan'] ?? ''));

            if ($user->karyawan) {
                $user->karyawan->update([
                    'nama'         => $data['nama'],
                    'nip'          => $nip,
                    'nik_karyawan' => $nikKaryawan,
                    'jabatan'      => $jabatan !== '' ? $jabatan : $user->karyawan->jabatan,
                ]);
            } elseif ($nip !== null || $nikKaryawan !== null || $jabatan !== '') {
                $user->karyawan()->create([
                    'nama'         => $data['nama'],
                    'nip'          => $nip,
                    'nik_karyawan' => $nikKaryawan,
                    'jabatan'      => $jabatan !== '' ? $jabatan : 'Staf Unit Kerja',
                ]);
            }
        }

        ActivityLog::record('Edit', 'Profil', "Memperbarui data profil akun {$user->nama}.", $user->uname);

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    // Memvalidasi dan memperbarui data melalui metode updatePhoto
    public function updatePhoto(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'foto_profil.required' => 'Pilih foto profil terlebih dahulu.',
            'foto_profil.image'    => 'File harus berupa gambar yang valid.',
            'foto_profil.mimes'    => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto_profil.max'      => 'Ukuran foto maksimal 20 MB.',
        ]);

        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('avatars', 'public');
        $user->update(['foto_profil' => $path]);

        ActivityLog::record('Edit', 'Profil', "Memperbarui foto profil akun {$user->nama}.", $user->uname);

        return redirect()->route('profile.index')->with('success', 'Foto profil berhasil diperbarui.');
    }

    // Menghapus data terpilih melalui metode deletePhoto
    public function deletePhoto()
    {
        $user = Auth::user();
        if (!empty($user->foto_profil) && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->update(['foto_profil' => null]);

        ActivityLog::record('Hapus', 'Profil', "Menghapus foto profil akun {$user->nama}.", $user->uname);

        return redirect()->route('profile.index')->with('success', 'Foto profil berhasil dihapus.');
    }

    // Memvalidasi dan memperbarui data melalui metode updatePassword
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        ActivityLog::record('Reset Sandi', 'Profil', "Mengubah kata sandi akun {$user->nama} melalui halaman profil.", $user->uname);

        return redirect()->route('profile.index')->with('success', 'Kata sandi berhasil diperbarui.');
    }
}