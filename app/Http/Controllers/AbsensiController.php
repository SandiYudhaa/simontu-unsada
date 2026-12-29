<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Absensi, AbsensiSetting, HariLiburAbsensi, Satker, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Schema, Storage};

// Controller untuk mengelola seluruh fitur absensi karyawan, presensi mandiri tanpa login, mode kerja WFO/WFA, izin, hari libur, serta pengaturan jadwal kerja.
class AbsensiController extends Controller
{
    // Menangani proses logika untuk fungsi ensureInternal
    private function ensureInternal(): void
    {
        abort_if(Auth::user()->isPelapor(), 403, 'Akses ditolak.');
    }

    // Menyiapkan dan mengolah data pendukung melalui metode resolveClientIp
    private function resolveClientIp(Request $request): string
    {
        return trim((string) $request->ip());
    }

    // Membatasi query hanya untuk pengguna internal aktif (mendukung akun multi-role yang juga punya role Pelapor)
    private function applyInternalUserFilter($query)
    {
        return $query->where('status', 'Aktif')
            ->where(function ($q) {
                $q->whereHas('roleUsers.role', fn ($r) => $r->where('nama_role', '!=', 'Pelapor'))
                  ->orWhereHas('roleUser.role', fn ($r) => $r->where('nama_role', '!=', 'Pelapor'));
            });
    }

    // Mengambil nama unit kerja utama dari role internal pengguna
    private function resolveEmployeeUnitName(User $user, bool $withCode = true): string
    {
        $user->loadMissing(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);
        $internalRole = $user->roleUsers->first(fn ($ru) => strcasecmp((string) ($ru->role?->nama_role ?? ''), 'Pelapor') !== 0 && $ru->satker);
        $satker = $internalRole?->satker ?? $user->roleUser?->satker;
        if (!$satker) {
            return 'Belum diatur';
        }
        $kode = trim((string) ($satker->kode_satker ?? ''));
        $nama = trim((string) ($satker->nama_satker ?? ''));
        if (!$withCode) {
            return $nama ?: ($kode ?: 'Belum diatur');
        }
        return ($kode !== '' && $nama !== '') ? "{$kode} - {$nama}" : ($nama ?: $kode ?: 'Belum diatur');
    }

    // Menangani proses logika untuk fungsi syncAlpaOtomatis
    private function syncAlpaOtomatis(string $bulan, AbsensiSetting $setting): void
    {
        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            return;
        }

        [$year, $month] = explode('-', $bulan);
        $today = now('Asia/Jakarta')->startOfDay();

        $monthStart = Carbon::create((int) $year, (int) $month, 1, 0, 0, 0, 'Asia/Jakarta')->startOfDay();
        $monthEnd   = $monthStart->copy()->endOfMonth()->startOfDay();

        if ($monthStart->greaterThanOrEqualTo($today)) {
            return;
        }

        $lastCheckDate = $monthEnd->lessThan($today)
            ? $monthEnd
            : $today->copy()->subDay();

        $workingDays = $setting->workingDaysArray();
        if (empty($workingDays)) {
            return;
        }

        $holidayDates = HariLiburAbsensi::daftarTanggalBulan($bulan);

        $internalUsers = $this->applyInternalUserFilter(User::query())
            ->get(['id', 'created_at']);

        if ($internalUsers->isEmpty()) {
            return;
        }

        $candidateDates = [];
        for ($d = $monthStart->copy(); $d->lessThanOrEqualTo($lastCheckDate); $d->addDay()) {
            $dateStr = $d->toDateString();
            if (in_array($d->dayOfWeekIso, $workingDays, true) && !in_array($dateStr, $holidayDates, true)) {
                $candidateDates[] = $dateStr;
            }
        }

        if (empty($candidateDates)) {
            return;
        }

        $existingKeys = Absensi::whereIn('user_id', $internalUsers->pluck('id'))
            ->whereIn('tanggal', $candidateDates)
            ->get(['user_id', 'tanggal'])
            ->map(fn ($a) => $a->user_id . '|' . $a->tanggal->toDateString())
            ->flip();

        $toInsert  = [];
        $timestamp = now();

        foreach ($internalUsers as $u) {
            $userStart = $u->created_at
                ? $u->created_at->copy()->timezone('Asia/Jakarta')->startOfDay()->toDateString()
                : $lastCheckDate->toDateString();

            foreach ($candidateDates as $dateStr) {
                if ($dateStr < $userStart) {
                    continue;
                }
                if (!$existingKeys->has($u->id . '|' . $dateStr)) {
                    $toInsert[] = [
                        'user_id'    => $u->id,
                        'tanggal'    => $dateStr,
                        'jam_masuk'  => null,
                        'jam_pulang' => null,
                        'status'     => 'Alpa',
                        'keterangan' => 'Tidak hadir tanpa keterangan',
                        'foto_bukti' => null,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ];
                }
            }
        }

        if (!empty($toInsert)) {
            Absensi::insertOrIgnore($toInsert);
        }
    }

    // Menyiapkan dan mengolah data pendukung melalui metode getScopedEmployees
    private function getScopedEmployees($authUser, string $satkerFilter = '', string $search = '')
    {
        $query = $this->applyInternalUserFilter(
            User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
        )->orderBy('nama');

        if ($authUser->isAdmin()) {
            if ($satkerFilter !== '') {
                $query->where(function ($q) use ($satkerFilter) {
                    $q->whereHas('roleUsers', fn ($r) => $r->where('satker_id', (int) $satkerFilter))
                      ->orWhereHas('roleUser', fn ($r) => $r->where('satker_id', (int) $satkerFilter));
                });
            }
        } elseif ($authUser->isKepala()) {
            $mySatkerId = $authUser->satker_id ?? $authUser->roleUser?->satker_id;
            if ($mySatkerId) {
                $query->where(function ($q) use ($mySatkerId) {
                    $q->whereHas('roleUsers', fn ($r) => $r->where('satker_id', $mySatkerId))
                      ->orWhereHas('roleUser', fn ($r) => $r->where('satker_id', $mySatkerId));
                });
            } else {
                $query->where('id', $authUser->id);
            }
        } else {
            $query->where('id', $authUser->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('uname', 'like', '%' . $search . '%')
                  ->orWhereHas('karyawan', function ($k) use ($search) {
                      $k->where('nip', 'like', '%' . $search . '%')
                        ->orWhere('nidn', 'like', '%' . $search . '%')
                        ->orWhere('jabatan', 'like', '%' . $search . '%');
                  });
            });
        }

        return $query->get();
    }

    // Menyiapkan dan mengolah data pendukung melalui metode buildCheckInPayload
    private function buildCheckInPayload(AbsensiSetting $setting, Carbon $now, string $modeKerja, string $clientIp, string $catatanUser, string $sumberAbsen, ?string $fotoPath): array
    {
        [$hMasuk, $mMasuk] = array_map('intval', explode(':', $setting->jam_masuk));
        $jadwalMasuk      = $now->copy()->setTime($hMasuk, $mMasuk, 0);
        $batasToleransi   = $jadwalMasuk->copy()->addMinutes((int) $setting->toleransi_menit)->setSecond(59);

        if ($now->lessThanOrEqualTo($batasToleransi)) {
            $status     = 'Hadir';
            $keterangan = $catatanUser;
            if ($now->greaterThan($jadwalMasuk) && (int) $setting->toleransi_menit > 0) {
                $tolNote    = 'Dalam batas toleransi';
                $keterangan = $keterangan !== '' ? "{$keterangan} ({$tolNote})" : $tolNote;
            }
        } else {
            $status      = 'Terlambat';
            $lateMinutes = max(1, (int) $jadwalMasuk->diffInMinutes($now));
            $jamTelat    = intdiv($lateMinutes, 60);
            $menitTelat  = $lateMinutes % 60;
            $durasiTelat = $jamTelat > 0
                ? ($menitTelat > 0 ? "{$jamTelat} jam {$menitTelat} menit" : "{$jamTelat} jam")
                : "{$menitTelat} menit";
            $lateNote    = "Terlambat {$durasiTelat}";
            $keterangan  = $catatanUser !== '' ? "{$lateNote} — {$catatanUser}" : $lateNote;
        }

        $upperMode         = strtoupper($modeKerja);
        $mode              = in_array($upperMode, ['WFO', 'WFA'], true) ? $upperMode : 'WFO';
        $hasCampusIpConfig = $setting->hasCampusIpConfig();
        $isCampusIp        = $hasCampusIpConfig ? $setting->isCampusIp($clientIp) : true;
        $specialSchedule   = HariLiburAbsensi::cekModeKhususTanggal($now->toDateString());
        $dalamJaringan     = $isCampusIp;
        $outsideWarning    = false;

        // Jika Admin menetapkan jadwal WFA pada tanggal hari ini, terapkan mode WFA.
        if ($specialSchedule) {
            $mode         = 'WFA';
            $scheduleNote = "Jadwal WFA Admin: {$specialSchedule->keterangan}";
            $keterangan   = $keterangan !== '' ? "{$keterangan} [{$scheduleNote}]" : $scheduleNote;
        }

        return [
            'jam_masuk'             => $now->format('H:i:s'),
            'status'                => $status,
            'mode_kerja'            => $mode,
            'ip_address'            => $clientIp !== '' ? $clientIp : null,
            'dalam_jaringan_kampus' => $dalamJaringan,
            'sumber_absen'          => $sumberAbsen,
            'keterangan'            => $keterangan !== '' ? $keterangan : null,
            'foto_bukti'            => $fotoPath,
            '_outside_warning'      => $outsideWarning,
        ];
    }

    // Menampilkan halaman utama beserta data yang sudah disesuaikan dengan hak akses pengguna
    public function index(Request $request)
    {
        $this->ensureInternal();

        $user         = Auth::user()->load(['karyawan', 'roleUser.role', 'roleUser.satker']);
        $canViewRecap = $user->isAdmin() || $user->isKepala();
        $setting      = AbsensiSetting::current();
        $now          = now('Asia/Jakarta');
        $today        = $now->toDateString();

        $tab = (string) $request->input('tab', 'saya');
        if (!$canViewRecap || !in_array($tab, ['saya', 'rekap'], true)) {
            $tab = 'saya';
        }

        $rawMode = (string) $request->input('mode', 'harian');
        $mode = match ($rawMode) {
            'tanggal', 'harian'   => 'harian',
            'karyawan', 'bulanan' => 'bulanan',
            'tahunan'             => 'tahunan',
            default               => 'harian',
        };

        $fromMode = (string) $request->input('from', $mode);
        if (!in_array($fromMode, ['harian', 'bulanan', 'tahunan'], true)) {
            $fromMode = $mode;
        }

        $bulan = (string) $request->input('bulan', $now->format('Y-m'));
        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = $now->format('Y-m');
        }

        $tanggal = (string) $request->input('tanggal', $today);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = $today;
        }

        $tahun = (int) $request->input('tahun', $now->year);
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $now->year;
        }

        $detailBulan = (string) $request->input('detail_bulan', '');
        if ($detailBulan !== '' && !preg_match('/^(0[1-9]|1[0-2])$/', $detailBulan)) {
            $detailBulan = '';
        }

        $this->syncAlpaOtomatis($bulan, $setting);
        if ($tab === 'rekap' && $mode === 'harian') {
            $this->syncAlpaOtomatis(substr($tanggal, 0, 7), $setting);
        } elseif ($tab === 'rekap' && $mode === 'tahunan' && $tahun <= $now->year) {
            $maxM = ($tahun === $now->year) ? $now->month : 12;
            for ($m = 1; $m <= $maxM; $m++) {
                $this->syncAlpaOtomatis(sprintf('%04d-%02d', $tahun, $m), $setting);
            }
        }

        $statusFilter = (string) $request->input('status', '');
        $satkerFilter = $user->isAdmin() ? (string) $request->input('satker_id', '') : '';
        $search       = trim((string) $request->input('q', ''));
        $detailUserId = (int) $request->input('detail_user_id', 0);

        $todayAbsensi = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        $isEarlyCheckout         = $now->format('H:i') < $setting->jam_pulang;
        $todayHoliday            = HariLiburAbsensi::cekLiburTanggal($today);
        $selectedHoliday         = HariLiburAbsensi::cekLiburTanggal($tanggal);
        $todaySpecialSchedule    = HariLiburAbsensi::cekModeKhususTanggal($today);
        $selectedSpecialSchedule = HariLiburAbsensi::cekModeKhususTanggal($tanggal);
        $holidays                = ($user->isAdmin() && Schema::hasTable('hari_libur_absensi'))
            ? HariLiburAbsensi::orderByDesc('tanggal')->get()
            : collect();
        $clientIp                = $this->resolveClientIp($request);
        $hasCampusIpConfig       = $setting->hasCampusIpConfig();
        $isCampusNetwork         = $hasCampusIpConfig ? $setting->isCampusIp($clientIp) : true;
        $presensiPublikUrl       = route('presensi.publik');
        $defaultModeKerja        = ($todaySpecialSchedule || ($hasCampusIpConfig && !$isCampusNetwork))
            ? 'WFA'
            : 'WFO';

        [$myYear, $myMonth] = explode('-', $bulan);
        $myBaseQuery = Absensi::where('user_id', $user->id)
            ->whereYear('tanggal', (int) $myYear)
            ->whereMonth('tanggal', (int) $myMonth);

        $mySummaryRows = (clone $myBaseQuery)->select('status')->get();
        $myRekap = [
            'hadir'     => $mySummaryRows->where('status', 'Hadir')->count(),
            'terlambat' => $mySummaryRows->where('status', 'Terlambat')->count(),
            'izin'      => $mySummaryRows->where('status', 'Izin')->count(),
            'sakit'     => $mySummaryRows->where('status', 'Sakit')->count(),
            'alpa'      => $mySummaryRows->where('status', 'Alpa')->count(),
        ];

        $myAbsensiQuery = clone $myBaseQuery;
        if ($tab === 'saya' && $statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
            $myAbsensiQuery->where('status', $statusFilter);
        }
        $myAbsensis = $myAbsensiQuery->orderByDesc('tanggal')->orderByDesc('jam_masuk')->get();

        $satkers           = $user->isAdmin() ? Satker::orderBy('nama_satker')->get() : collect();
        $dailyRows         = collect();
        $dailySummary      = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0, 'belum_absen' => 0];
        $employeeSummaries = collect();
        $selectedUser      = null;
        $detailAbsensis    = collect();
        $detailRekap       = ['hadir' => 0, 'terlambat' => 0, 'izin' => 0, 'sakit' => 0, 'alpa' => 0];

        $selectedDateCarbon = Carbon::createFromFormat('Y-m-d', $tanggal, 'Asia/Jakarta');
        $prevDate           = $selectedDateCarbon->copy()->subDay()->toDateString();
        $nextDate           = $selectedDateCarbon->copy()->addDay()->toDateString();
        $isSelectedWorkday  = in_array($selectedDateCarbon->dayOfWeekIso, $setting->workingDaysArray(), true) && !$selectedHoliday;

        if ($canViewRecap && $tab === 'rekap') {
            $scopedEmployees = $this->getScopedEmployees($user, $satkerFilter, $search);
            $scopedIds       = $scopedEmployees->pluck('id');

            if ($detailUserId > 0) {
                $allAllowed   = $this->getScopedEmployees($user, '', '');
                $selectedUser = $allAllowed->firstWhere('id', $detailUserId);

                if ($selectedUser) {
                    $detailBase = Absensi::where('user_id', $selectedUser->id);

                    if ($mode === 'tahunan') {
                        $detailBase->whereYear('tanggal', $tahun);
                        if ($detailBulan !== '') {
                            $detailBase->whereMonth('tanggal', (int) $detailBulan);
                        }
                    } else {
                        $targetMonth = $mode === 'harian' ? substr($tanggal, 0, 7) : $bulan;
                        [$dy, $dm]   = explode('-', $targetMonth);
                        $detailBase->whereYear('tanggal', (int) $dy)->whereMonth('tanggal', (int) $dm);
                    }

                    $dSum = (clone $detailBase)->select('status')->get();
                    $detailRekap = [
                        'hadir'     => $dSum->where('status', 'Hadir')->count(),
                        'terlambat' => $dSum->where('status', 'Terlambat')->count(),
                        'izin'      => $dSum->where('status', 'Izin')->count(),
                        'sakit'     => $dSum->where('status', 'Sakit')->count(),
                        'alpa'      => $dSum->where('status', 'Alpa')->count(),
                    ];

                    if ($statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
                        $detailBase->where('status', $statusFilter);
                    }
                    $detailAbsensis = $detailBase->orderByDesc('tanggal')->orderByDesc('jam_masuk')->get();
                }
            } elseif ($mode === 'harian') {
                $dateRecords = Absensi::whereIn('user_id', $scopedIds)
                    ->whereDate('tanggal', $tanggal)
                    ->get()
                    ->keyBy('user_id');

                $allDailyRows = $scopedEmployees->map(function ($emp) use ($dateRecords, $tanggal, $today, $isSelectedWorkday) {
                    $rec = $dateRecords->get($emp->id);
                    if ($rec) {
                        $effStatus = $rec->status;
                    } elseif ($tanggal > $today) {
                        $effStatus = $isSelectedWorkday ? 'Belum Berjalan' : 'Hari Libur';
                    } elseif ($tanggal === $today) {
                        $effStatus = $isSelectedWorkday ? 'Belum Absen' : 'Hari Libur';
                    } else {
                        $effStatus = $isSelectedWorkday ? 'Belum Tercatat' : 'Hari Libur';
                    }

                    return (object) [
                        'user'             => $emp,
                        'absensi'          => $rec,
                        'effective_status' => $effStatus,
                    ];
                });

                $dailySummary = [
                    'hadir'       => $allDailyRows->where('effective_status', 'Hadir')->count(),
                    'terlambat'   => $allDailyRows->where('effective_status', 'Terlambat')->count(),
                    'izin'        => $allDailyRows->where('effective_status', 'Izin')->count(),
                    'sakit'       => $allDailyRows->where('effective_status', 'Sakit')->count(),
                    'alpa'        => $allDailyRows->where('effective_status', 'Alpa')->count(),
                    'belum_absen' => $allDailyRows->whereIn('effective_status', ['Belum Absen', 'Belum Tercatat', 'Belum Berjalan'])->count(),
                ];

                $dailyRows = $statusFilter !== ''
                    ? $allDailyRows->filter(function ($r) use ($statusFilter) {
                        if ($statusFilter === 'Belum Absen') {
                            return in_array($r->effective_status, ['Belum Absen', 'Belum Tercatat', 'Belum Berjalan'], true);
                        }
                        return $r->effective_status === $statusFilter;
                    })->values()
                    : $allDailyRows;
            } elseif ($mode === 'bulanan') {
                [$rYear, $rMonth] = explode('-', $bulan);
                $records = Absensi::whereIn('user_id', $scopedIds)
                    ->whereYear('tanggal', (int) $rYear)
                    ->whereMonth('tanggal', (int) $rMonth)
                    ->get()
                    ->groupBy('user_id');

                $employeeSummaries = $scopedEmployees->map(function ($emp) use ($records) {
                    $rows  = $records->get($emp->id, collect());
                    $hadir = $rows->where('status', 'Hadir')->count();
                    $telat = $rows->where('status', 'Terlambat')->count();
                    $total = $rows->count();
                    return (object) [
                        'user'      => $emp,
                        'hadir'     => $hadir,
                        'terlambat' => $telat,
                        'izin'      => $rows->where('status', 'Izin')->count(),
                        'sakit'     => $rows->where('status', 'Sakit')->count(),
                        'alpa'      => $rows->where('status', 'Alpa')->count(),
                        'persen'    => $total > 0 ? round((($hadir + $telat) / $total) * 100) : 0,
                    ];
                });
            } else {
                $records = Absensi::whereIn('user_id', $scopedIds)
                    ->whereYear('tanggal', $tahun)
                    ->get()
                    ->groupBy('user_id');

                $employeeSummaries = $scopedEmployees->map(function ($emp) use ($records) {
                    $rows  = $records->get($emp->id, collect());
                    $hadir = $rows->where('status', 'Hadir')->count();
                    $telat = $rows->where('status', 'Terlambat')->count();
                    $total = $rows->count();
                    return (object) [
                        'user'      => $emp,
                        'hadir'     => $hadir,
                        'terlambat' => $telat,
                        'izin'      => $rows->where('status', 'Izin')->count(),
                        'sakit'     => $rows->where('status', 'Sakit')->count(),
                        'alpa'      => $rows->where('status', 'Alpa')->count(),
                        'persen'    => $total > 0 ? round((($hadir + $telat) / $total) * 100) : 0,
                    ];
                });
            }
        }

        return view('absensi.index', compact(
            'user',
            'canViewRecap',
            'setting',
            'tab',
            'mode',
            'fromMode',
            'bulan',
            'tanggal',
            'tahun',
            'detailBulan',
            'today',
            'prevDate',
            'nextDate',
            'statusFilter',
            'satkerFilter',
            'search',
            'todayAbsensi',
            'isEarlyCheckout',
            'todayHoliday',
            'selectedHoliday',
            'todaySpecialSchedule',
            'selectedSpecialSchedule',
            'holidays',
            'clientIp',
            'hasCampusIpConfig',
            'isCampusNetwork',
            'presensiPublikUrl',
            'defaultModeKerja',
            'myRekap',
            'myAbsensis',
            'satkers',
            'dailyRows',
            'dailySummary',
            'employeeSummaries',
            'selectedUser',
            'detailAbsensis',
            'detailRekap'
        ));
    }

    // Memeriksa ketentuan hak akses atau kondisi validasi melalui metode checkIn
    public function checkIn(Request $request)
    {
        $this->ensureInternal();

        $data = $request->validate([
            'mode_kerja' => 'nullable|in:WFO,WFA',
            'keterangan' => 'nullable|string|max:500',
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $setting  = AbsensiSetting::current();
        $now      = now('Asia/Jakarta');
        $today    = $now->toDateString();
        $clientIp = $this->resolveClientIp($request);

        $window = $setting->checkAttendanceWindow('masuk', $now);
        if (!$window['allowed']) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi ditolak karena di luar jam presensi ({$window['message']}).", $today);

            return back()->with('error', $window['message']);
        }

        if (Absensi::where('user_id', Auth::id())->whereDate('tanggal', $today)->exists()) {
            return back()->with('error', 'Absensi hari ini sudah tercatat.');
        }

        $requestedMode   = strtoupper((string) ($data['mode_kerja'] ?? 'WFO'));
        $specialSchedule = HariLiburAbsensi::cekModeKhususTanggal($today);
        if (!$specialSchedule && $requestedMode === 'WFO' && $setting->hasCampusIpConfig() && !$setting->isCampusIp($clientIp)) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan absen masuk WFO ditolak karena alamat IP ({$clientIp}) berada di luar jaringan kampus.", $today);

            return back()->with('error', "Presensi WFO hanya dapat dilakukan dari jaringan kampus. IP Anda ({$clientIp}) terdeteksi di luar jaringan kampus. Gunakan jaringan kampus atau pilih mode WFA.");
        }

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('absensi/bukti', 'public')
            : null;

        $payload = $this->buildCheckInPayload(
            $setting,
            $now,
            $requestedMode,
            $clientIp,
            trim((string) ($data['keterangan'] ?? '')),
            'dashboard',
            $fotoPath
        );

        unset($payload['_outside_warning']);

        Absensi::create(array_merge([
            'user_id' => Auth::id(),
            'tanggal' => $today,
        ], $payload));

        $lokasiLabel = $payload['mode_kerja'] === 'WFA' ? 'Mode WFA' : 'Mode WFO (Kampus)';

        ActivityLog::record('Presensi', 'Absensi', "Absen masuk dashboard pukul {$now->format('H:i')} WIB ({$payload['status']}, {$lokasiLabel}).", $today);

        return redirect()->route('absensi.index', ['tab' => 'saya'])
            ->with('success', "Absen masuk tercatat pukul {$now->format('H:i')} WIB ({$payload['status']} — {$lokasiLabel}).");
    }

    // Memeriksa ketentuan hak akses atau kondisi validasi melalui metode checkOut
    public function checkOut(Request $request)
    {
        $this->ensureInternal();

        $data = $request->validate([
            'catatan_pulang'   => 'nullable|string|max:300',
            'foto_hasil_kerja' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'link_hasil_kerja' => 'nullable|url|max:500',
        ], [
            'foto_hasil_kerja.image' => 'Foto hasil pekerjaan harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_hasil_kerja.max'   => 'Ukuran foto hasil pekerjaan maksimal 20 MB.',
            'link_hasil_kerja.url'   => 'Link berkas hasil kerja harus berupa URL yang valid (diawali https:// atau http://).',
        ]);

        $setting  = AbsensiSetting::current();
        $now      = now('Asia/Jakarta');
        $today    = $now->toDateString();
        $clientIp = $this->resolveClientIp($request);

        $window = $setting->checkAttendanceWindow('pulang', $now);
        if (!$window['allowed']) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi ditolak karena di luar jam presensi ({$window['message']}).", $today);

            return back()->with('error', $window['message']);
        }

        $absensi = Absensi::where('user_id', Auth::id())
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absensi) {
            return back()->with('error', 'Anda belum melakukan absen masuk hari ini.');
        }

        if (!in_array($absensi->status, ['Hadir', 'Terlambat'], true)) {
            return back()->with('error', 'Status hari ini adalah ' . $absensi->status . '.');
        }

        if ($absensi->jam_pulang) {
            return back()->with('error', 'Absen pulang hari ini sudah tercatat.');
        }

        $isWfa = strtoupper((string) ($absensi->mode_kerja ?? 'WFO')) === 'WFA';
        if (!$isWfa && $setting->hasCampusIpConfig() && !$setting->isCampusIp($clientIp)) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan absen pulang WFO ditolak karena alamat IP ({$clientIp}) berada di luar jaringan kampus.", $today);

            return back()->with('error', "Absen pulang WFO hanya dapat dilakukan dari jaringan kampus. IP Anda ({$clientIp}) terdeteksi di luar jaringan kampus.");
        }

        $linkHasilKerja = trim((string) ($data['link_hasil_kerja'] ?? ''));
        $hasFotoHasil   = $request->hasFile('foto_hasil_kerja');
        if ($isWfa && !$hasFotoHasil && $linkHasilKerja === '') {
            return back()->withInput()->with('error', 'Untuk absen pulang WFA, wajib mengunggah foto hasil pekerjaan atau mengisi link berkas hasil kerja.');
        }

        $fotoHasilPath = $hasFotoHasil
            ? $request->file('foto_hasil_kerja')->store('absensi/hasil-kerja', 'public')
            : null;

        $keterangan    = trim((string) ($absensi->keterangan ?? ''));
        $catatanPulang = trim((string) ($data['catatan_pulang'] ?? ''));

        if ($now->format('H:i') < $setting->jam_pulang) {
            $earlyNote = "Pulang lebih awal sebelum {$setting->jam_pulang} WIB";
            if ($catatanPulang !== '') {
                $earlyNote .= " ({$catatanPulang})";
            }
            $keterangan = $keterangan !== '' ? "{$keterangan} | {$earlyNote}" : $earlyNote;
        } elseif ($catatanPulang !== '') {
            $keterangan = $keterangan !== '' ? "{$keterangan} | Pulang: {$catatanPulang}" : "Pulang: {$catatanPulang}";
        }

        $updatePayload = [
            'jam_pulang' => $now->format('H:i:s'),
            'keterangan' => $keterangan !== '' ? $keterangan : null,
        ];
        if (Schema::hasColumn('absensis', 'foto_hasil_kerja') && $fotoHasilPath) {
            $updatePayload['foto_hasil_kerja'] = $fotoHasilPath;
        }
        if (Schema::hasColumn('absensis', 'link_hasil_kerja') && $linkHasilKerja !== '') {
            $updatePayload['link_hasil_kerja'] = $linkHasilKerja;
        }

        $absensi->update($updatePayload);

        ActivityLog::record('Presensi', 'Absensi', "Absen pulang dashboard pukul {$now->format('H:i')} WIB.", $today);

        return redirect()->route('absensi.index', ['tab' => 'saya'])
            ->with('success', "Absen pulang tercatat pukul {$now->format('H:i')} WIB.");
    }

    // Memvalidasi dan menyimpan data baru melalui metode submitIzin
    public function submitIzin(Request $request)
    {
        $this->ensureInternal();

        $data = $request->validate([
            'status'     => 'required|in:Izin,Sakit',
            'keterangan' => 'required|string|max:500',
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $now   = now('Asia/Jakarta');
        $today = $now->toDateString();

        if (Absensi::where('user_id', Auth::id())->whereDate('tanggal', $today)->exists()) {
            return back()->with('error', 'Absensi hari ini sudah tercatat.');
        }

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('absensi/bukti', 'public')
            : null;

        Absensi::create([
            'user_id'      => Auth::id(),
            'tanggal'      => $today,
            'jam_masuk'    => null,
            'jam_pulang'   => null,
            'status'       => $data['status'],
            'ip_address'   => $this->resolveClientIp($request) ?: null,
            'sumber_absen' => 'dashboard',
            'keterangan'   => $data['keterangan'],
            'foto_bukti'   => $fotoPath,
        ]);

        ActivityLog::record('Presensi', 'Absensi', "Mengajukan {$data['status']} untuk tanggal {$data['tanggal']}.", $data['status']);

        return redirect()->route('absensi.index', ['tab' => 'saya'])
            ->with('success', "Pengajuan {$data['status']} berhasil disimpan.");
    }

    // Memvalidasi dan memperbarui data melalui metode updateSettings
    public function updateSettings(Request $request)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $request->validate([
            'jam_masuk'          => 'required|date_format:H:i',
            'jam_masuk_mulai'    => 'required|date_format:H:i',
            'jam_masuk_selesai'  => 'required|date_format:H:i|after_or_equal:jam_masuk_mulai',
            'toleransi_menit'    => 'required|integer|min:0|max:180',
            'jam_pulang'         => 'required|date_format:H:i',
            'jam_pulang_mulai'   => 'required|date_format:H:i',
            'jam_pulang_selesai' => 'required|date_format:H:i|after_or_equal:jam_pulang_mulai',
            'hari_kerja'         => 'required|array|min:1',
            'hari_kerja.*'       => 'in:1,2,3,4,5,6,7',
            'ip_kampus'          => 'nullable|string|max:2000',
        ], [
            'jam_masuk_selesai.after_or_equal'  => 'Batas akhir presensi masuk tidak boleh lebih awal dari jam mulai dibuka.',
            'jam_pulang_selesai.after_or_equal' => 'Batas akhir presensi pulang tidak boleh lebih awal dari jam mulai dibuka.',
        ]);

        $setting = AbsensiSetting::current();
        $payload = [
            'jam_masuk'       => $data['jam_masuk'],
            'toleransi_menit' => (int) $data['toleransi_menit'],
            'jam_pulang'      => $data['jam_pulang'],
            'hari_kerja'      => collect($data['hari_kerja'])->map(fn ($d) => (int) $d)->unique()->sort()->implode(','),
            'ip_kampus'       => trim((string) ($data['ip_kampus'] ?? '')) ?: null,
        ];

        if (Schema::hasColumn('absensi_settings', 'jam_masuk_mulai')) {
            $payload['jam_masuk_mulai']    = $data['jam_masuk_mulai'];
            $payload['jam_masuk_selesai']  = $data['jam_masuk_selesai'];
            $payload['jam_pulang_mulai']   = $data['jam_pulang_mulai'];
            $payload['jam_pulang_selesai'] = $data['jam_pulang_selesai'];
        }

        $setting->update($payload);

        ActivityLog::record('Pengaturan', 'Absensi', "Memperbarui jadwal presensi (Masuk {$data['jam_masuk_mulai']} - {$data['jam_masuk_selesai']} WIB, Pulang {$data['jam_pulang_mulai']} - {$data['jam_pulang_selesai']} WIB).", 'Jadwal Presensi');

        return back()->with('success', "Jadwal kerja & jam presensi diperbarui (Masuk {$data['jam_masuk_mulai']} – {$data['jam_masuk_selesai']} WIB, Pulang {$data['jam_pulang_mulai']} – {$data['jam_pulang_selesai']} WIB).");
    }

    // Memvalidasi dan menyimpan tanggal merah (Libur) maupun jadwal WFA/WFH per tanggal dari Admin
    public function storeHoliday(Request $request)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $request->validate([
            'tanggal'    => 'required|date',
            'jenis'      => 'nullable|in:Libur,WFA',
            'keterangan' => 'required|string|max:150',
        ]);

        $jenis = $data['jenis'] ?? HariLiburAbsensi::JENIS_LIBUR;
        $payload = ['keterangan' => trim($data['keterangan'])];
        if (Schema::hasColumn('hari_libur_absensi', 'jenis')) {
            $payload['jenis'] = $jenis;
        }

        HariLiburAbsensi::updateOrCreate(
            ['tanggal' => $data['tanggal']],
            $payload
        );

        if ($jenis === HariLiburAbsensi::JENIS_LIBUR) {
            Absensi::whereDate('tanggal', $data['tanggal'])
                ->where('status', 'Alpa')
                ->delete();
        }

        $label = $jenis === HariLiburAbsensi::JENIS_LIBUR ? 'Hari libur' : "Jadwal {$jenis}";
        ActivityLog::record('Tambah', 'Absensi', "Menambahkan {$label} tanggal {$data['tanggal']} ({$data['keterangan']}).", $data['tanggal']);

        return back()->with('success', "{$label} tanggal {$data['tanggal']} berhasil disimpan.");
    }

    // Memperbarui data tanggal libur atau jadwal khusus WFA terpilih dari Admin
    public function updateHoliday(Request $request, HariLiburAbsensi $holiday)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $request->validate([
            'tanggal'    => 'required|date|unique:hari_libur_absensi,tanggal,' . $holiday->id,
            'jenis'      => 'nullable|in:Libur,WFA',
            'keterangan' => 'required|string|max:150',
        ], [
            'tanggal.unique' => 'Tanggal tersebut sudah terdaftar pada jadwal libur/WFA lain.',
        ]);

        $jenis = $data['jenis'] ?? HariLiburAbsensi::JENIS_LIBUR;
        $payload = [
            'tanggal'    => $data['tanggal'],
            'keterangan' => trim($data['keterangan']),
        ];
        if (Schema::hasColumn('hari_libur_absensi', 'jenis')) {
            $payload['jenis'] = $jenis;
        }

        $holiday->update($payload);

        if ($jenis === HariLiburAbsensi::JENIS_LIBUR) {
            Absensi::whereDate('tanggal', $data['tanggal'])
                ->where('status', 'Alpa')
                ->delete();
        }

        $label = $jenis === HariLiburAbsensi::JENIS_LIBUR ? 'Hari libur' : "Jadwal {$jenis}";
        ActivityLog::record('Edit', 'Absensi', "Memperbarui {$label} tanggal {$data['tanggal']} ({$data['keterangan']}).", $data['tanggal']);

        return back()->with('success', "{$label} tanggal {$data['tanggal']} berhasil diperbarui.");
    }

    // Menghapus data tanggal libur atau jadwal khusus WFA terpilih
    public function destroyHoliday(HariLiburAbsensi $holiday)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $tgl   = $holiday->tanggal?->format('Y-m-d') ?? '';
        $jenis = $holiday->jenis ?? HariLiburAbsensi::JENIS_LIBUR;
        $label = $jenis === HariLiburAbsensi::JENIS_LIBUR ? 'Hari libur' : "Jadwal {$jenis}";
        $holiday->delete();

        ActivityLog::record('Hapus', 'Absensi', "Menghapus {$label} tanggal {$tgl}.", $tgl);

        return back()->with('success', "{$label} tanggal {$tgl} berhasil dihapus.");
    }

    // Menangani proses logika untuk fungsi showPresensiPublik
    public function showPresensiPublik(Request $request)
    {
        $setting           = AbsensiSetting::current();
        $now               = now('Asia/Jakarta');
        $today             = $now->toDateString();
        $todayHoliday         = HariLiburAbsensi::cekLiburTanggal($today);
        $todaySpecialSchedule = HariLiburAbsensi::cekModeKhususTanggal($today);
        $clientIp             = $this->resolveClientIp($request);
        $hasCampusIpConfig    = $setting->hasCampusIpConfig();
        $isCampusNetwork      = $hasCampusIpConfig ? $setting->isCampusIp($clientIp) : true;
        $defaultModeKerja     = ($todaySpecialSchedule || ($hasCampusIpConfig && !$isCampusNetwork))
            ? 'WFA'
            : 'WFO';

        return view('absensi.presensi_publik', compact(
            'setting',
            'today',
            'todayHoliday',
            'todaySpecialSchedule',
            'clientIp',
            'hasCampusIpConfig',
            'isCampusNetwork',
            'defaultModeKerja'
        ));
    }

    // Mencari data pegawai internal berdasarkan NIDN/NIP saat pengguna menekan Enter di halaman presensi publik
    public function lookupPegawaiPublik(Request $request)
    {
        $nidn = trim((string) $request->query('nidn', ''));
        if ($nidn === '') {
            return response()->json([
                'found'   => false,
                'message' => 'Masukkan NIDN atau NIP terlebih dahulu.',
            ], 422);
        }

        $user = $this->applyInternalUserFilter(
            User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
        )->whereHas('karyawan', function ($q) use ($nidn) {
            $q->where('nidn', $nidn)
              ->orWhere('nip', $nidn);
        })->first();

        if (!$user) {
            return response()->json([
                'found'   => false,
                'message' => 'NIDN atau NIP tidak ditemukan pada data pegawai internal aktif.',
            ], 404);
        }

        $today = now('Asia/Jakarta')->toDateString();
        $todayAbsensi = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        return response()->json([
            'found'      => true,
            'nama'       => $user->nama,
            'unit_kerja' => $this->resolveEmployeeUnitName($user),
            'today'      => [
                'has_checkin'  => (bool) ($todayAbsensi && $todayAbsensi->jam_masuk),
                'has_checkout' => (bool) ($todayAbsensi && $todayAbsensi->jam_pulang),
                'mode_kerja'   => $todayAbsensi ? strtoupper((string) ($todayAbsensi->mode_kerja ?? 'WFO')) : null,
                'jam_masuk'    => $todayAbsensi?->jam_masuk ? substr($todayAbsensi->jam_masuk, 0, 5) : null,
                'jam_pulang'   => $todayAbsensi?->jam_pulang ? substr($todayAbsensi->jam_pulang, 0, 5) : null,
            ],
        ]);
    }

    // Memvalidasi dan menyimpan presensi publik (WFO wajib IP kampus, pulang WFA memakai foto/link hasil kerja)
    public function submitPresensiPublik(Request $request)
    {
        $data = $request->validate([
            'nidn'             => 'required|string|max:50',
            'nama'             => 'required|string|max:150',
            'unit_kerja'       => 'nullable|string|max:150',
            'aksi'             => 'required|in:masuk,pulang',
            'mode_kerja'       => 'nullable|in:WFO,WFA',
            'keterangan'       => 'nullable|string|max:500',
            'foto_bukti'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'foto_hasil_kerja' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'link_hasil_kerja' => 'nullable|url|max:500',
        ], [
            'nidn.required'          => 'NIDN atau NIP wajib diisi.',
            'nama.required'          => 'Nama lengkap wajib diisi (tekan Enter setelah mengisi NIDN/NIP).',
            'foto_bukti.image'       => 'File foto harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_bukti.max'         => 'Ukuran foto maksimal 20 MB.',
            'foto_hasil_kerja.image' => 'File foto hasil pekerjaan harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto_hasil_kerja.max'   => 'Ukuran foto hasil pekerjaan maksimal 20 MB.',
            'link_hasil_kerja.url'   => 'Link berkas hasil kerja harus berupa URL yang valid (diawali https:// atau http://).',
        ]);

        $inputNama = mb_strtolower(preg_replace('/\s+/', ' ', trim($data['nama'])));
        $inputNidn = trim($data['nidn']);

        $candidates = $this->applyInternalUserFilter(
            User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
        )->whereHas('karyawan', function ($q) use ($inputNidn) {
            $q->where('nidn', $inputNidn)
              ->orWhere('nip', $inputNidn);
        })->get();

        $matchedUser = $candidates->first(function ($u) use ($inputNama) {
            $userNama = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) $u->nama)));
            return $userNama === $inputNama;
        });

        if (!$matchedUser) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi publik ditolak karena NIDN/NIP '{$inputNidn}' tidak cocok dengan data pegawai aktif.", $inputNidn);

            return back()->withInput()->with('error', 'Data Nama dan NIDN/NIP tidak cocok dengan akun pegawai internal aktif. Masukkan NIDN/NIP lalu klik Cari.');
        }

        $setting  = AbsensiSetting::current();
        $now      = now('Asia/Jakarta');
        $today    = $now->toDateString();
        $clientIp = $this->resolveClientIp($request);

        $window = $setting->checkAttendanceWindow($data['aksi'], $now);
        if (!$window['allowed']) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi publik {$matchedUser->nama} ditolak karena di luar jam presensi ({$window['message']}).", $today, $matchedUser);

            return back()->withInput()->with('error', $window['message']);
        }

        $existing = Absensi::where('user_id', $matchedUser->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($data['aksi'] === 'masuk') {
            if ($existing) {
                return back()->withInput()->with('error', "Absen masuk untuk {$matchedUser->nama} hari ini sudah tercatat.");
            }

            $requestedMode   = strtoupper((string) ($data['mode_kerja'] ?? 'WFO'));
            $specialSchedule = HariLiburAbsensi::cekModeKhususTanggal($today);
            if (!$specialSchedule && $requestedMode === 'WFO' && $setting->hasCampusIpConfig() && !$setting->isCampusIp($clientIp)) {
                ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi masuk WFO publik ditolak karena alamat IP ({$clientIp}) berada di luar jaringan kampus.", $today, $matchedUser);

                return back()->withInput()->with('error', "Presensi WFO hanya dapat dilakukan dari jaringan kampus. IP Anda ({$clientIp}) terdeteksi di luar jaringan kampus. Hubungkan ke jaringan kampus atau pilih mode WFA.");
            }

            if (!$request->hasFile('foto_bukti')) {
                return back()->withInput()->with('error', 'Foto Kesiapan Absen Pulang wajib diambil menggunakan kamera terlebih dahulu.');
            }

            $fotoPath = $request->file('foto_bukti')->store('absensi/bukti', 'public');

            $payload = $this->buildCheckInPayload(
                $setting,
                $now,
                $requestedMode,
                $clientIp,
                trim((string) ($data['keterangan'] ?? '')),
                'publik',
                $fotoPath
            );

            unset($payload['_outside_warning']);

            Absensi::create(array_merge([
                'user_id' => $matchedUser->id,
                'tanggal' => $today,
            ], $payload));

            $lokasiLabel = $payload['mode_kerja'] === 'WFA' ? 'Mode WFA' : 'Mode WFO (Kampus)';

            ActivityLog::record('Presensi', 'Absensi', "Presensi masuk publik pukul {$now->format('H:i')} WIB ({$payload['status']}, {$lokasiLabel}).", $today, $matchedUser);

            return redirect()->route('presensi.publik')
                ->with('success', "Presensi masuk {$matchedUser->nama} tercatat pukul {$now->format('H:i')} WIB ({$payload['status']} — {$lokasiLabel}).");
        }

        if (!$existing) {
            return back()->withInput()->with('error', "{$matchedUser->nama} belum tercatat melakukan absen masuk hari ini.");
        }

        if (!in_array($existing->status, ['Hadir', 'Terlambat'], true)) {
            return back()->withInput()->with('error', "Status {$matchedUser->nama} hari ini adalah {$existing->status}, tidak dapat melakukan absen pulang.");
        }

        if ($existing->jam_pulang) {
            return back()->withInput()->with('error', "Absen pulang {$matchedUser->nama} hari ini sudah tercatat pukul " . substr($existing->jam_pulang, 0, 5) . ' WIB.');
        }

        $isWfaCheckIn = strtoupper((string) ($existing->mode_kerja ?? 'WFO')) === 'WFA';

        if (!$isWfaCheckIn && $setting->hasCampusIpConfig() && !$setting->isCampusIp($clientIp)) {
            ActivityLog::record('Presensi Gagal', 'Absensi', "Percobaan presensi pulang WFO publik ditolak karena alamat IP ({$clientIp}) berada di luar jaringan kampus.", $today, $matchedUser);

            return back()->withInput()->with('error', "Absen pulang WFO hanya dapat dilakukan dari jaringan kampus. IP Anda ({$clientIp}) terdeteksi di luar jaringan kampus.");
        }

        $fotoPath       = null;
        $fotoHasilPath  = null;
        $linkHasilKerja = trim((string) ($data['link_hasil_kerja'] ?? ''));

        if ($isWfaCheckIn) {
            $hasFotoHasil = $request->hasFile('foto_hasil_kerja');
            if (!$hasFotoHasil && $linkHasilKerja === '') {
                return back()->withInput()->with('error', 'Untuk absen pulang WFA, wajib mengunggah foto hasil pekerjaan atau mengisi link berkas hasil kerja.');
            }
            if ($hasFotoHasil) {
                $fotoHasilPath = $request->file('foto_hasil_kerja')->store('absensi/hasil-kerja', 'public');
            }
        } else {
            if (!$request->hasFile('foto_bukti')) {
                return back()->withInput()->with('error', 'Foto Kesiapan untuk Kerja wajib diambil menggunakan kamera terlebih dahulu.');
            }
            $fotoPath = $request->file('foto_bukti')->store('absensi/bukti', 'public');
        }

        $keterangan    = trim((string) ($existing->keterangan ?? ''));
        $catatanPulang = trim((string) ($data['keterangan'] ?? ''));

        if ($now->format('H:i') < $setting->jam_pulang) {
            $earlyNote = "Pulang lebih awal sebelum {$setting->jam_pulang} WIB";
            if ($catatanPulang !== '') {
                $earlyNote .= " ({$catatanPulang})";
            }
            $keterangan = $keterangan !== '' ? "{$keterangan} | {$earlyNote}" : $earlyNote;
        } elseif ($catatanPulang !== '') {
            $keterangan = $keterangan !== '' ? "{$keterangan} | Pulang: {$catatanPulang}" : "Pulang: {$catatanPulang}";
        }

        $updateData = [
            'jam_pulang' => $now->format('H:i:s'),
            'keterangan' => $keterangan !== '' ? $keterangan : null,
        ];
        if ($fotoPath) {
            $updateData['foto_bukti'] = $existing->foto_bukti ?: $fotoPath;
        }
        if (Schema::hasColumn('absensis', 'foto_hasil_kerja') && $fotoHasilPath) {
            $updateData['foto_hasil_kerja'] = $fotoHasilPath;
        }
        if (Schema::hasColumn('absensis', 'link_hasil_kerja') && $linkHasilKerja !== '') {
            $updateData['link_hasil_kerja'] = $linkHasilKerja;
        }

        $existing->update($updateData);

        $modeLabel = $isWfaCheckIn ? 'WFA' : 'WFO';
        ActivityLog::record('Presensi', 'Absensi', "Presensi pulang publik ({$modeLabel}) pukul {$now->format('H:i')} WIB.", $today, $matchedUser);

        return redirect()->route('presensi.publik')
            ->with('success', "Presensi pulang {$matchedUser->nama} ({$modeLabel}) tercatat pukul {$now->format('H:i')} WIB.");
    }

    // Memvalidasi dan memperbarui data melalui metode adjust
    public function adjust(Request $request, Absensi $absensi)
    {
        abort_unless(Auth::user()->isAdmin(), 403);

        $data = $request->validate([
            'status'     => 'required|in:Hadir,Terlambat,Izin,Sakit,Alpa',
            'jam_masuk'  => 'nullable|date_format:H:i',
            'jam_pulang' => 'nullable|date_format:H:i',
            'keterangan' => 'nullable|string|max:500',
            'hapus_foto' => 'nullable|boolean',
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ]);

        $isPresentStatus = in_array($data['status'], ['Hadir', 'Terlambat'], true);
        $keterangan      = trim((string) ($data['keterangan'] ?? ''));

        $staleNotes = [
            'Tidak hadir tanpa keterangan',
            'Tidak hadir tanpa keterangan (otomatis oleh sistem)',
        ];
        if ($data['status'] !== 'Alpa' && (in_array($keterangan, $staleNotes, true) || $keterangan === '')) {
            $keterangan = 'Disesuaikan oleh Admin';
        }

        $fotoPath = $absensi->foto_bukti;
        if ($request->boolean('hapus_foto') && $fotoPath) {
            Storage::disk('public')->delete($fotoPath);
            $fotoPath = null;
        }
        if ($request->hasFile('foto_bukti')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto_bukti')->store('absensi/bukti', 'public');
        }

        $absensi->update([
            'status'     => $data['status'],
            'jam_masuk'  => $isPresentStatus && !empty($data['jam_masuk']) ? $data['jam_masuk'] . ':00' : null,
            'jam_pulang' => $isPresentStatus && !empty($data['jam_pulang']) ? $data['jam_pulang'] . ':00' : null,
            'keterangan' => $keterangan !== '' ? $keterangan : null,
            'foto_bukti' => $fotoPath,
        ]);

        $absensi->loadMissing('user');
        $empName = $absensi->user?->nama ?: 'Pegawai';
        $tglStr  = $absensi->tanggal ? $absensi->tanggal->format('Y-m-d') : '-';
        ActivityLog::record('Edit', 'Absensi', "Menyesuaikan data absensi {$empName} tanggal {$tglStr} menjadi status {$data['status']}.", $empName);

        return back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    // Mengekspor daftar data sesuai filter aktif ke dalam format berkas CSV
    public function exportCsv(Request $request)
    {
        $this->ensureInternal();

        $user         = Auth::user()->load('roleUser');
        $canViewRecap = $user->isAdmin() || $user->isKepala();
        $now          = now('Asia/Jakarta');
        $today        = $now->toDateString();

        $tab = (string) $request->input('tab', 'saya');
        if (!$canViewRecap || !in_array($tab, ['saya', 'rekap'], true)) {
            $tab = 'saya';
        }

        $rawMode      = (string) $request->input('mode', 'harian');
        $mode         = match ($rawMode) {
            'tanggal', 'harian'   => 'harian',
            'karyawan', 'bulanan' => 'bulanan',
            'tahunan'             => 'tahunan',
            default               => 'harian',
        };
        $bulan        = (string) $request->input('bulan', $now->format('Y-m'));
        $tanggal      = (string) $request->input('tanggal', $today);
        $tahun        = (int) $request->input('tahun', $now->year);
        $statusFilter = (string) $request->input('status', '');
        $satkerFilter = $user->isAdmin() ? (string) $request->input('satker_id', '') : '';
        $search       = trim((string) $request->input('q', ''));
        $detailUserId = (int) $request->input('detail_user_id', 0);

        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = $now->format('Y-m');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = $today;
        }

        if ($tab === 'saya') {
            [$y, $m] = explode('-', $bulan);
            $q = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                ->where('user_id', $user->id)
                ->whereYear('tanggal', (int) $y)
                ->whereMonth('tanggal', (int) $m);
            if ($statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
                $q->where('status', $statusFilter);
            }
            $rows     = $q->orderBy('tanggal')->get();
            $filename = "absensi-saya-{$bulan}.csv";
        } else {
            $scopedIds = $this->getScopedEmployees($user, $satkerFilter, $search)->pluck('id');
            $q = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                ->whereIn('user_id', $scopedIds);

            if ($mode === 'harian' && $detailUserId === 0) {
                $q->whereDate('tanggal', $tanggal);
                $filename = "rekap-absensi-{$tanggal}.csv";
            } elseif ($mode === 'tahunan') {
                $q->whereYear('tanggal', $tahun);
                if ($detailUserId > 0 && $scopedIds->contains($detailUserId)) {
                    $q->where('user_id', $detailUserId);
                    $filename = "rekap-absensi-{$detailUserId}-{$tahun}.csv";
                } else {
                    $filename = "rekap-absensi-tahunan-{$tahun}.csv";
                }
            } else {
                $targetM = $mode === 'harian' ? substr($tanggal, 0, 7) : $bulan;
                [$y, $m] = explode('-', $targetM);
                $q->whereYear('tanggal', (int) $y)->whereMonth('tanggal', (int) $m);
                if ($detailUserId > 0 && $scopedIds->contains($detailUserId)) {
                    $q->where('user_id', $detailUserId);
                    $filename = "rekap-absensi-{$detailUserId}-{$targetM}.csv";
                } else {
                    $filename = "rekap-absensi-{$targetM}.csv";
                }
            }

            if ($statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
                $q->where('status', $statusFilter);
            }
            $rows = $q->orderBy('tanggal')->orderBy('user_id')->get();
        }

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Tanggal', 'NIP', 'NIDN', 'Nama Karyawan', 'Unit / Satker', 'Jabatan',
                'Jam Masuk', 'Jam Pulang', 'Durasi Kerja', 'Status', 'Mode / Jaringan', 'IP Address', 'Sumber', 'Keterangan',
            ]);

            foreach ($rows as $row) {
                $isPresent = in_array($row->status, ['Hadir', 'Terlambat'], true);
                fputcsv($out, [
                    $row->tanggal ? $row->tanggal->format('Y-m-d') : '',
                    $row->user?->karyawan?->nip ?: 'Belum diisi',
                    $row->user?->karyawan?->nidn ?: '-',
                    $row->user?->nama ?: '',
                    $row->user?->roleUser?->satker?->nama_satker ?: 'Belum diatur',
                    $row->user?->karyawan?->jabatan ?: 'Staf Unit Kerja',
                    $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : ($isPresent ? 'Belum tercatat' : 'Tidak hadir'),
                    $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : ($isPresent ? 'Belum pulang' : 'Tidak hadir'),
                    $row->jam_masuk && $row->jam_pulang ? $row->durasi_kerja : ($isPresent ? 'Menunggu pulang' : 'Tidak hadir'),
                    $row->status,
                    $row->label_lokasi_kerja,
                    $row->ip_address ?: '-',
                    $row->sumber_absen === 'publik' ? 'Link Presensi' : 'Dashboard',
                    $row->keterangan ?: 'Tidak ada catatan',
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $this->ensureInternal();

        $user         = Auth::user()->load(['roleUser.satker', 'karyawan']);
        $canViewRecap = $user->isAdmin() || $user->isKepala();
        $setting      = AbsensiSetting::current();
        $now          = now('Asia/Jakarta');
        $today        = $now->toDateString();

        $tab = (string) $request->input('tab', 'saya');
        if (!$canViewRecap || !in_array($tab, ['saya', 'rekap'], true)) {
            $tab = 'saya';
        }

        $rawMode = (string) $request->input('mode', 'harian');
        $mode    = match ($rawMode) {
            'tanggal', 'harian'   => 'harian',
            'karyawan', 'bulanan' => 'bulanan',
            'tahunan'             => 'tahunan',
            default               => 'harian',
        };
        $bulan        = (string) $request->input('bulan', $now->format('Y-m'));
        $tanggal      = (string) $request->input('tanggal', $today);
        $tahun        = (int) $request->input('tahun', $now->year);
        $statusFilter = (string) $request->input('status', '');
        $satkerFilter = $user->isAdmin() ? (string) $request->input('satker_id', '') : '';
        $search       = trim((string) $request->input('q', ''));
        $detailUserId = (int) $request->input('detail_user_id', 0);

        if (!preg_match('/^\d{4}-\d{2}$/', $bulan)) {
            $bulan = $now->format('Y-m');
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = $today;
        }
        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = $now->year;
        }

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $namaHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu',
        ];

        $formatTanggalIndo = function (?Carbon $dt) use ($namaBulan): string {
            if (!$dt) return '-';
            return $dt->day . ' ' . ($namaBulan[$dt->month] ?? $dt->format('F')) . ' ' . $dt->year;
        };

        $formatBulanIndo = function (string $ym) use ($namaBulan): string {
            [$y, $m] = explode('-', $ym);
            return ($namaBulan[(int) $m] ?? $m) . ' ' . $y;
        };

        $satkerLabel = 'Semua Unit Kerja';
        if ($user->isAdmin()) {
            if ($satkerFilter !== '') {
                $satkerObj = Satker::find($satkerFilter);
                $satkerLabel = $satkerObj?->nama_satker ?: 'Unit Kerja Terpilih';
            }
        } else {
            $satkerLabel = $this->resolveEmployeeUnitName($user, false);
        }

        $reportType    = 'detail_log'; // 'detail_log' | 'daily_recap' | 'employee_summary'
        $judulLaporan  = 'Laporan Rekapitulasi Absensi';
        $periodeLabel  = '';
        $documentTitle = 'Rekap-Absensi-SIMONTU';
        $targetUser    = null;
        $detailRows    = collect();
        $dailyRows     = collect();
        $summaryRows   = collect();
        $holidayInfo   = null;
        $stats         = [
            'total'     => 0,
            'hadir'     => 0,
            'terlambat' => 0,
            'izin'      => 0,
            'sakit'     => 0,
            'alpa'      => 0,
            'belum'     => 0,
        ];

        if ($tab === 'saya') {
            $this->syncAlpaOtomatis($bulan, $setting);
            [$y, $m] = explode('-', $bulan);

            $q = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                ->where('user_id', $user->id)
                ->whereYear('tanggal', (int) $y)
                ->whereMonth('tanggal', (int) $m);

            if ($statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
                $q->where('status', $statusFilter);
            }

            $detailRows    = $q->orderBy('tanggal')->get();
            $targetUser    = $user;
            $reportType    = 'detail_log';
            $judulLaporan  = 'Laporan Riwayat Absensi Pegawai';
            $periodeLabel  = $formatBulanIndo($bulan);
            $documentTitle = 'Absensi-' . preg_replace('/[^A-Za-z0-9\-]+/', '-', (string) $user->nama) . '-' . $bulan;

            $stats = [
                'total'     => $detailRows->count(),
                'hadir'     => $detailRows->where('status', 'Hadir')->count(),
                'terlambat' => $detailRows->where('status', 'Terlambat')->count(),
                'izin'      => $detailRows->where('status', 'Izin')->count(),
                'sakit'     => $detailRows->where('status', 'Sakit')->count(),
                'alpa'      => $detailRows->where('status', 'Alpa')->count(),
                'belum'     => 0,
            ];
        } else {
            $scopedEmployees = $this->getScopedEmployees($user, $satkerFilter, $search);
            $scopedIds       = $scopedEmployees->pluck('id');

            if ($detailUserId > 0 && $scopedIds->contains($detailUserId)) {
                $targetUser = $scopedEmployees->firstWhere('id', $detailUserId);
                $reportType = 'detail_log';

                if ($mode === 'tahunan') {
                    $maxMonth = ($tahun === $now->year) ? $now->month : 12;
                    for ($mm = 1; $mm <= $maxMonth; $mm++) {
                        $this->syncAlpaOtomatis(sprintf('%04d-%02d', $tahun, $mm), $setting);
                    }
                    $q = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                        ->where('user_id', $detailUserId)
                        ->whereYear('tanggal', $tahun);
                    $periodeLabel  = 'Tahun ' . $tahun;
                    $documentTitle = 'Rekap-Absensi-' . preg_replace('/[^A-Za-z0-9\-]+/', '-', (string) ($targetUser->nama ?? 'Pegawai')) . '-' . $tahun;
                } else {
                    $targetM = $mode === 'harian' ? substr($tanggal, 0, 7) : $bulan;
                    $this->syncAlpaOtomatis($targetM, $setting);
                    [$y, $m] = explode('-', $targetM);
                    $q = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                        ->where('user_id', $detailUserId)
                        ->whereYear('tanggal', (int) $y)
                        ->whereMonth('tanggal', (int) $m);
                    $periodeLabel  = $formatBulanIndo($targetM);
                    $documentTitle = 'Rekap-Absensi-' . preg_replace('/[^A-Za-z0-9\-]+/', '-', (string) ($targetUser->nama ?? 'Pegawai')) . '-' . $targetM;
                }

                if ($statusFilter !== '' && in_array($statusFilter, ['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'], true)) {
                    $q->where('status', $statusFilter);
                }

                $detailRows   = $q->orderBy('tanggal')->get();
                $judulLaporan = 'Laporan Detail Absensi Pegawai';

                $stats = [
                    'total'     => $detailRows->count(),
                    'hadir'     => $detailRows->where('status', 'Hadir')->count(),
                    'terlambat' => $detailRows->where('status', 'Terlambat')->count(),
                    'izin'      => $detailRows->where('status', 'Izin')->count(),
                    'sakit'     => $detailRows->where('status', 'Sakit')->count(),
                    'alpa'      => $detailRows->where('status', 'Alpa')->count(),
                    'belum'     => 0,
                ];
            } elseif ($mode === 'harian') {
                $this->syncAlpaOtomatis(substr($tanggal, 0, 7), $setting);
                $reportType = 'daily_recap';
                $dt         = Carbon::parse($tanggal, 'Asia/Jakarta');

                $holidayInfo       = HariLiburAbsensi::whereDate('tanggal', $tanggal)->first();
                $isLibur           = $holidayInfo && $holidayInfo->jenis === 'Libur';
                $isSelectedWorkday = in_array($dt->dayOfWeekIso, $setting->workingDaysArray(), true) && !$isLibur;

                $dateRecords = Absensi::with(['user.karyawan', 'user.roleUser.satker'])
                    ->whereIn('user_id', $scopedIds)
                    ->whereDate('tanggal', $tanggal)
                    ->get()
                    ->keyBy('user_id');

                $allDailyRows = $scopedEmployees->map(function ($emp) use ($dateRecords, $tanggal, $today, $isSelectedWorkday, $isLibur) {
                    $rec = $dateRecords->get($emp->id);
                    if ($rec) {
                        $status = $rec->status;
                    } elseif ($isLibur) {
                        $status = 'Hari Libur';
                    } elseif (!$isSelectedWorkday) {
                        $status = 'Libur Akhir Pekan';
                    } elseif ($tanggal < $today) {
                        $status = 'Alpa';
                    } else {
                        $status = 'Belum Absen';
                    }

                    return [
                        'user'       => $emp,
                        'unit_kerja' => $this->resolveEmployeeUnitName($emp, false),
                        'record'     => $rec,
                        'status'     => $status,
                    ];
                });

                $dailyRows = $statusFilter !== ''
                    ? $allDailyRows->filter(fn ($r) => $r['status'] === $statusFilter)->values()
                    : $allDailyRows->values();

                $judulLaporan  = 'Laporan Rekapitulasi Absensi Harian';
                $hariIndo      = $namaHari[$dt->format('l')] ?? '';
                $periodeLabel  = ($hariIndo ? $hariIndo . ', ' : '') . $formatTanggalIndo($dt);
                $documentTitle = 'Rekap-Absensi-Harian-' . $tanggal;

                $stats = [
                    'total'     => $dailyRows->count(),
                    'hadir'     => $dailyRows->where('status', 'Hadir')->count(),
                    'terlambat' => $dailyRows->where('status', 'Terlambat')->count(),
                    'izin'      => $dailyRows->where('status', 'Izin')->count(),
                    'sakit'     => $dailyRows->where('status', 'Sakit')->count(),
                    'alpa'      => $dailyRows->where('status', 'Alpa')->count(),
                    'belum'     => $dailyRows->where('status', 'Belum Absen')->count(),
                ];
            } else {
                // Opsi A: Ringkasan per Karyawan (Mode Bulanan & Tahunan)
                $reportType = 'employee_summary';

                if ($mode === 'tahunan') {
                    $maxMonth = ($tahun === $now->year) ? $now->month : 12;
                    for ($mm = 1; $mm <= $maxMonth; $mm++) {
                        $this->syncAlpaOtomatis(sprintf('%04d-%02d', $tahun, $mm), $setting);
                    }
                    $records = Absensi::whereIn('user_id', $scopedIds)
                        ->whereYear('tanggal', $tahun)
                        ->get()
                        ->groupBy('user_id');

                    $judulLaporan  = 'Laporan Rekapitulasi Absensi Tahunan';
                    $periodeLabel  = 'Tahun ' . $tahun;
                    $documentTitle = 'Rekap-Absensi-Tahunan-' . $tahun;
                } else {
                    $this->syncAlpaOtomatis($bulan, $setting);
                    [$y, $m] = explode('-', $bulan);
                    $records = Absensi::whereIn('user_id', $scopedIds)
                        ->whereYear('tanggal', (int) $y)
                        ->whereMonth('tanggal', (int) $m)
                        ->get()
                        ->groupBy('user_id');

                    $judulLaporan  = 'Laporan Rekapitulasi Absensi Bulanan';
                    $periodeLabel  = $formatBulanIndo($bulan);
                    $documentTitle = 'Rekap-Absensi-Bulanan-' . $bulan;
                }

                $summaryRows = $scopedEmployees->map(function ($emp) use ($records) {
                    $empRecs   = $records->get($emp->id, collect());
                    $hadir     = $empRecs->where('status', 'Hadir')->count();
                    $terlambat = $empRecs->where('status', 'Terlambat')->count();
                    $izin      = $empRecs->where('status', 'Izin')->count();
                    $sakit     = $empRecs->where('status', 'Sakit')->count();
                    $alpa      = $empRecs->where('status', 'Alpa')->count();
                    $total     = $hadir + $terlambat + $izin + $sakit + $alpa;
                    $pct       = $total > 0 ? round((($hadir + $terlambat) / $total) * 100, 1) : 0.0;

                    return [
                        'user'       => $emp,
                        'unit_kerja' => $this->resolveEmployeeUnitName($emp, false),
                        'hadir'      => $hadir,
                        'terlambat'  => $terlambat,
                        'izin'       => $izin,
                        'sakit'      => $sakit,
                        'alpa'       => $alpa,
                        'total'      => $total,
                        'persen'     => $pct,
                    ];
                })->values();

                $stats = [
                    'total'     => $summaryRows->count(),
                    'hadir'     => $summaryRows->sum('hadir'),
                    'terlambat' => $summaryRows->sum('terlambat'),
                    'izin'      => $summaryRows->sum('izin'),
                    'sakit'     => $summaryRows->sum('sakit'),
                    'alpa'      => $summaryRows->sum('alpa'),
                    'belum'     => 0,
                ];
            }
        }

        $printedDateIndo = $formatTanggalIndo($now);
        $printedTimeIndo = $now->format('H:i') . ' WIB';
        $printedBy       = $user->nama ?: 'Administrator';
        $printedRole     = $user->isAdmin() ? 'Administrator SIMONTU' : ($user->isKepala() ? 'Kepala ' . $this->resolveEmployeeUnitName($user, false) : 'Pegawai');
        $targetUnitName  = $targetUser ? $this->resolveEmployeeUnitName($targetUser, false) : $satkerLabel;

        ActivityLog::record('Export', 'Absensi', "Membuka ekspor PDF: {$judulLaporan} ({$periodeLabel}).", $periodeLabel);

        return view('absensi.export_pdf', compact(
            'reportType',
            'judulLaporan',
            'periodeLabel',
            'documentTitle',
            'satkerLabel',
            'statusFilter',
            'search',
            'targetUser',
            'targetUnitName',
            'detailRows',
            'dailyRows',
            'summaryRows',
            'holidayInfo',
            'stats',
            'namaHari',
            'namaBulan',
            'printedDateIndo',
            'printedTimeIndo',
            'printedBy',
            'printedRole',
            'setting'
        ));
    }

}