<?php

namespace App\Http\Controllers;

use App\Models\{Absensi, ActivityLog, Payroll, PayrollTemplate, Satker, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Controller untuk mengelola Master Komponen Gaji, Generate Payroll Bulanan terintegrasi Absensi, Finalisasi, serta Cetak Slip Gaji A4 UNSADA.
class PayrollController extends Controller
{
    private function ensureInternal(): void
    {
        abort_if(!Auth::check() || Auth::user()->isPelapor(), 403, 'Akses ditolak.');
    }

    private function applyInternalUserFilter($query)
    {
        return $query->where('status', 'Aktif')
            ->where(function ($q) {
                $q->whereHas('roleUsers.role', fn ($r) => $r->where('nama_role', '!=', 'Pelapor'))
                  ->orWhereHas('roleUser.role', fn ($r) => $r->where('nama_role', '!=', 'Pelapor'));
            });
    }

    private function resolveEmployeeUnitName(User $user): string
    {
        $user->loadMissing(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);
        $internalRole = $user->roleUsers->first(
            fn ($ru) => strcasecmp((string) ($ru->role?->nama_role ?? ''), 'Pelapor') !== 0 && $ru->satker
        );
        $satker = $internalRole?->satker ?? $user->roleUser?->satker;
        if (!$satker) {
            return '-';
        }
        $kode = trim((string) ($satker->kode_satker ?? ''));
        $nama = trim((string) ($satker->nama_satker ?? ''));
        return $nama !== '' ? $nama : ($kode !== '' ? $kode : '-');
    }

    private function sanitizePeriode(?string $raw): string
    {
        $val = trim((string) $raw);
        if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $val)) {
            return $val;
        }
        return now('Asia/Jakarta')->format('Y-m');
    }

    public function index(Request $request)
    {
        $this->ensureInternal();

        $user    = Auth::user()->loadMissing('karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker');
        $isAdmin = $user->isAdmin();
        $periode = $this->sanitizePeriode($request->input('periode'));

        $tab = (string) $request->input('tab', $isAdmin ? 'bulanan' : 'saya');
        if (!$isAdmin) {
            $tab = 'saya';
        } elseif (!in_array($tab, ['bulanan', 'master', 'saya'], true)) {
            $tab = 'bulanan';
        }

        $search       = trim((string) $request->input('q', ''));
        $satkerFilter = $isAdmin ? (string) $request->input('satker_id', '') : '';
        $statusFilter = $isAdmin ? (string) $request->input('status', '') : '';

        // Daftar slip gaji milik akun yang sedang login (hanya yang berstatus Final)
        $myPayrolls = Payroll::where('user_id', $user->id)
            ->where('status', 'Final')
            ->orderByDesc('periode')
            ->get();

        $satkers   = collect();
        $payrolls  = collect();
        $employees = collect();
        $templates = collect();
        $summary   = [
            'jumlah_slip'      => 0,
            'jumlah_final'     => 0,
            'jumlah_draft'     => 0,
            'total_pendapatan' => 0,
            'total_potongan'   => 0,
            'total_thp'        => 0,
        ];

        if ($isAdmin) {
            $satkers = Satker::orderBy('nama_satker')->get();

            $empQuery = $this->applyInternalUserFilter(
                User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
            )->orderBy('nama');

            if ($satkerFilter !== '') {
                $empQuery->where(function ($q) use ($satkerFilter) {
                    $q->whereHas('roleUsers', fn ($r) => $r->where('satker_id', (int) $satkerFilter))
                      ->orWhereHas('roleUser', fn ($r) => $r->where('satker_id', (int) $satkerFilter));
                });
            }

            if ($search !== '') {
                $empQuery->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('uname', 'like', "%{$search}%")
                      ->orWhereHas('karyawan', function ($k) use ($search) {
                          $k->where('nip', 'like', "%{$search}%")
                            ->orWhere('nidn', 'like', "%{$search}%")
                            ->orWhere('jabatan', 'like', "%{$search}%");
                      });
                });
            }

            $employees = $empQuery->get();
            $templates = PayrollTemplate::whereIn('user_id', $employees->pluck('id'))
                ->get()
                ->keyBy('user_id');

            $payQuery = Payroll::with(['user.karyawan'])
                ->where('periode', $periode)
                ->orderBy('nama_karyawan');

            if ($statusFilter !== '' && in_array($statusFilter, ['Draft', 'Final'], true)) {
                $payQuery->where('status', $statusFilter);
            }

            if ($satkerFilter !== '') {
                $payQuery->whereIn('user_id', $employees->pluck('id'));
            }

            if ($search !== '') {
                $payQuery->where(function ($q) use ($search) {
                    $q->where('nama_karyawan', 'like', "%{$search}%")
                      ->orWhere('nip', 'like', "%{$search}%")
                      ->orWhere('unit_kerja', 'like', "%{$search}%")
                      ->orWhere('jabatan', 'like', "%{$search}%");
                });
            }

            $payrolls = $payQuery->get();

            $allPeriodPayrolls = Payroll::where('periode', $periode)->get();
            $summary = [
                'jumlah_slip'      => $allPeriodPayrolls->count(),
                'jumlah_final'     => $allPeriodPayrolls->where('status', 'Final')->count(),
                'jumlah_draft'     => $allPeriodPayrolls->where('status', 'Draft')->count(),
                'total_pendapatan' => (int) $allPeriodPayrolls->sum('total_pendapatan'),
                'total_potongan'   => (int) $allPeriodPayrolls->sum('total_potongan'),
                'total_thp'        => (int) $allPeriodPayrolls->sum('take_home_pay'),
            ];
        }

        return view('payroll.index', compact(
            'user',
            'isAdmin',
            'tab',
            'periode',
            'search',
            'satkerFilter',
            'statusFilter',
            'satkers',
            'myPayrolls',
            'payrolls',
            'employees',
            'templates',
            'summary'
        ));
    }

    public function saveTemplate(Request $request, User $user)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat mengatur komponen gaji.');

        $validated = $request->validate([
            'gaji_pokok'          => 'required|integer|min:0',
            'tunj_makan'          => 'required|integer|min:0',
            'tunj_jabatan'        => 'required|integer|min:0',
            'tunj_fungsional'     => 'required|integer|min:0',
            'tunj_khusus'         => 'required|integer|min:0',
            'tarif_transport'     => 'required|integer|min:0',
            'pot_unsada'          => 'required|integer|min:0',
            'pot_kopkar'          => 'required|integer|min:0',
            'tarif_pot_terlambat' => 'required|integer|min:0',
            'tarif_pot_alpa'      => 'required|integer|min:0',
            'pot_bpjs'            => 'required|integer|min:0',
            'pot_masjid'          => 'required|integer|min:0',
            'pot_dana_sosial'     => 'required|integer|min:0',
            'pot_lain_lain'       => 'required|integer|min:0',
        ]);

        PayrollTemplate::updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        ActivityLog::record(
            'Edit',
            'Payroll',
            "Memperbarui master komponen gaji karyawan {$user->nama}.",
            $user->nama
        );

        return redirect()
            ->route('payroll.index', ['tab' => 'master', 'periode' => $this->sanitizePeriode($request->input('periode'))])
            ->with('success', "Master komponen gaji {$user->nama} berhasil disimpan.");
    }

    public function generate(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat men-generate payroll bulanan.');

        $periode   = $this->sanitizePeriode($request->input('periode'));
        $overwrite = (bool) $request->boolean('overwrite_draft', true);

        [$year, $month] = explode('-', $periode);

        $employees = $this->applyInternalUserFilter(
            User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
        )->orderBy('nama')->get();

        if ($employees->isEmpty()) {
            return redirect()
                ->route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode])
                ->with('error', 'Belum ada karyawan internal aktif untuk diproses payroll.');
        }

        $templates = PayrollTemplate::whereIn('user_id', $employees->pluck('id'))
            ->get()
            ->keyBy('user_id');

        $absensiGrouped = Absensi::whereIn('user_id', $employees->pluck('id'))
            ->whereYear('tanggal', (int) $year)
            ->whereMonth('tanggal', (int) $month)
            ->get(['user_id', 'status'])
            ->groupBy('user_id');

        $existingPayrolls = Payroll::where('periode', $periode)
            ->get()
            ->keyBy('user_id');

        $createdCount = 0;
        $updatedCount = 0;
        $skippedFinal = 0;

        foreach ($employees as $emp) {
            $existing = $existingPayrolls->get($emp->id);
            if ($existing && $existing->isFinal()) {
                $skippedFinal++;
                continue;
            }
            if ($existing && !$overwrite) {
                continue;
            }

            $tpl  = $templates->get($emp->id);
            $rows = $absensiGrouped->get($emp->id, collect());

            $hariHadir     = $rows->where('status', 'Hadir')->count();
            $hariTerlambat = $rows->where('status', 'Terlambat')->count();
            $hariAlpa      = $rows->where('status', 'Alpa')->count();
            $hariIzin      = $rows->where('status', 'Izin')->count();
            $hariSakit     = $rows->where('status', 'Sakit')->count();

            // Hari masuk kerja untuk tunjangan transport = Hadir + Terlambat
            $transportHari  = $hariHadir + $hariTerlambat;
            $transportTarif = (int) ($tpl?->tarif_transport ?? 0);
            $transportTotal = $transportHari * $transportTarif;

            $gajiPokok      = (int) ($tpl?->gaji_pokok ?? 0);
            $tunjMakan      = (int) ($tpl?->tunj_makan ?? 0);
            $tunjJabatan    = (int) ($tpl?->tunj_jabatan ?? 0);
            $tunjFungsional = (int) ($tpl?->tunj_fungsional ?? 0);
            $tunjKhusus     = (int) ($tpl?->tunj_khusus ?? 0);

            $totalPendapatan = $gajiPokok + $tunjMakan + $tunjJabatan + $tunjFungsional + $tunjKhusus + $transportTotal;

            $potUnsada     = (int) ($tpl?->pot_unsada ?? 0);
            $potKopkar     = (int) ($tpl?->pot_kopkar ?? 0);
            $potKehadiran  = ($hariTerlambat * (int) ($tpl?->tarif_pot_terlambat ?? 0))
                           + ($hariAlpa * (int) ($tpl?->tarif_pot_alpa ?? 0));
            $potBpjs       = (int) ($tpl?->pot_bpjs ?? 0);
            $potMasjid     = (int) ($tpl?->pot_masjid ?? 0);
            $potDanaSosial = (int) ($tpl?->pot_dana_sosial ?? 0);
            $potLainLain   = (int) ($tpl?->pot_lain_lain ?? 0);

            $totalPotongan = $potUnsada + $potKopkar + $potKehadiran + $potBpjs + $potMasjid + $potDanaSosial + $potLainLain;
            $takeHomePay   = $totalPendapatan - $totalPotongan;

            $karyawan     = $emp->karyawan;
            $namaLengkap  = trim((string) ($karyawan?->nama_lengkap_gelar ?: $emp->nama));
            $nip          = $karyawan?->nip ?: ($karyawan?->nidn ?: null);
            $jabatan      = $karyawan?->jabatan_struktural ?: ($karyawan?->jabatan ?: null);

            $payload = [
                'status'                => 'Draft',
                'nama_karyawan'         => $namaLengkap,
                'nip'                   => $nip,
                'unit_kerja'            => $this->resolveEmployeeUnitName($emp),
                'jabatan'               => $jabatan,
                'nama_bank'             => $karyawan?->nama_bank,
                'nomor_rekening'        => $karyawan?->nomor_rekening,
                'nama_rekening'         => $karyawan?->nama_rekening,
                'hari_hadir'            => $hariHadir,
                'hari_terlambat'        => $hariTerlambat,
                'hari_alpa'             => $hariAlpa,
                'hari_izin'             => $hariIzin,
                'hari_sakit'            => $hariSakit,
                'gaji_pokok'            => $gajiPokok,
                'tunj_makan'            => $tunjMakan,
                'tunj_jabatan'          => $tunjJabatan,
                'tunj_fungsional'       => $tunjFungsional,
                'tunj_khusus'           => $tunjKhusus,
                'transport_hari'        => $transportHari,
                'transport_tarif'       => $transportTarif,
                'transport_total'       => $transportTotal,
                'total_pendapatan'      => $totalPendapatan,
                'pot_unsada'            => $potUnsada,
                'pot_kopkar'            => $potKopkar,
                'pot_kehadiran'         => $potKehadiran,
                'pot_bpjs'              => $potBpjs,
                'pot_masjid'            => $potMasjid,
                'pot_dana_sosial'       => $potDanaSosial,
                'pot_lain_lain'         => $potLainLain,
                'total_potongan'        => $totalPotongan,
                'take_home_pay'         => $takeHomePay,
                'penandatangan_nama'    => $existing?->penandatangan_nama ?: 'Lina Erviana, S.E.',
                'penandatangan_jabatan' => $existing?->penandatangan_jabatan ?: 'Biro Perencanaan dan Keuangan',
                'generated_by'          => Auth::id(),
            ];

            if ($existing) {
                $existing->update($payload);
                $updatedCount++;
            } else {
                Payroll::create(array_merge([
                    'user_id' => $emp->id,
                    'periode' => $periode,
                ], $payload));
                $createdCount++;
            }
        }

        ActivityLog::record(
            'Tambah',
            'Payroll',
            "Generate payroll periode {$periode} (baru: {$createdCount}, diperbarui: {$updatedCount}, dilewati Final: {$skippedFinal}).",
            "Payroll {$periode}"
        );

        $msg = "Payroll periode {$periode} selesai diproses ({$createdCount} baru, {$updatedCount} diperbarui"
            . ($skippedFinal > 0 ? ", {$skippedFinal} berstatus Final tidak diubah" : '') . ').';

        return redirect()
            ->route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode])
            ->with('success', $msg);
    }

    public function update(Request $request, Payroll $payroll)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat mengubah data payroll.');

        $validated = $request->validate([
            'gaji_pokok'            => 'required|integer|min:0',
            'tunj_makan'            => 'required|integer|min:0',
            'tunj_jabatan'          => 'required|integer|min:0',
            'tunj_fungsional'       => 'required|integer|min:0',
            'tunj_khusus'           => 'required|integer|min:0',
            'transport_hari'        => 'required|integer|min:0|max:31',
            'transport_tarif'       => 'required|integer|min:0',
            'pot_unsada'            => 'required|integer|min:0',
            'pot_kopkar'            => 'required|integer|min:0',
            'pot_kehadiran'         => 'required|integer|min:0',
            'pot_bpjs'              => 'required|integer|min:0',
            'pot_masjid'            => 'required|integer|min:0',
            'pot_dana_sosial'       => 'required|integer|min:0',
            'pot_lain_lain'         => 'required|integer|min:0',
            'status'                => 'required|in:Draft,Final',
            'catatan'               => 'nullable|string|max:500',
            'penandatangan_nama'    => 'required|string|max:120',
            'penandatangan_jabatan' => 'required|string|max:150',
        ]);

        $transportTotal  = (int) $validated['transport_hari'] * (int) $validated['transport_tarif'];
        $totalPendapatan = (int) $validated['gaji_pokok']
            + (int) $validated['tunj_makan']
            + (int) $validated['tunj_jabatan']
            + (int) $validated['tunj_fungsional']
            + (int) $validated['tunj_khusus']
            + $transportTotal;

        $totalPotongan = (int) $validated['pot_unsada']
            + (int) $validated['pot_kopkar']
            + (int) $validated['pot_kehadiran']
            + (int) $validated['pot_bpjs']
            + (int) $validated['pot_masjid']
            + (int) $validated['pot_dana_sosial']
            + (int) $validated['pot_lain_lain'];

        $takeHomePay = $totalPendapatan - $totalPotongan;

        $payroll->update(array_merge($validated, [
            'transport_total'  => $transportTotal,
            'total_pendapatan' => $totalPendapatan,
            'total_potongan'   => $totalPotongan,
            'take_home_pay'    => $takeHomePay,
            'finalized_at'     => $validated['status'] === 'Final'
                ? ($payroll->finalized_at ?? now('Asia/Jakarta'))
                : null,
        ]));

        ActivityLog::record(
            'Edit',
            'Payroll',
            "Memperbarui slip gaji {$payroll->nama_karyawan} periode {$payroll->periode} (status: {$validated['status']}).",
            $payroll->nama_karyawan
        );

        return redirect()
            ->route('payroll.index', ['tab' => 'bulanan', 'periode' => $payroll->periode])
            ->with('success', "Slip gaji {$payroll->nama_karyawan} periode {$payroll->periode_label} berhasil diperbarui.");
    }

    public function finalizeAll(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat memfinalisasi payroll.');

        $periode = $this->sanitizePeriode($request->input('periode'));

        $count = Payroll::where('periode', $periode)
            ->where('status', 'Draft')
            ->update([
                'status'       => 'Final',
                'finalized_at' => now('Asia/Jakarta'),
            ]);

        if ($count > 0) {
            ActivityLog::record(
                'Edit',
                'Payroll',
                "Memfinalisasi {$count} slip gaji periode {$periode}.",
                "Payroll {$periode}"
            );
        }

        return redirect()
            ->route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode])
            ->with('success', $count > 0
                ? "{$count} slip gaji periode {$periode} berhasil difinalisasi dan kini dapat dilihat oleh masing-masing karyawan."
                : "Tidak ada slip gaji berstatus Draft pada periode {$periode}.");
    }

    public function destroy(Payroll $payroll)
    {
        abort_unless(Auth::user()?->isAdmin(), 403, 'Hanya Admin yang dapat menghapus data payroll.');

        $periode = $payroll->periode;
        $nama    = $payroll->nama_karyawan;
        $payroll->delete();

        ActivityLog::record(
            'Hapus',
            'Payroll',
            "Menghapus slip gaji {$nama} periode {$periode}.",
            $nama
        );

        return redirect()
            ->route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode])
            ->with('success', "Slip gaji {$nama} periode {$periode} berhasil dihapus.");
    }

    public function slip(Payroll $payroll)
    {
        $this->ensureInternal();

        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort_unless(
                (int) $payroll->user_id === (int) $user->id && $payroll->isFinal(),
                403,
                'Anda tidak memiliki akses ke slip gaji ini.'
            );
        }

        $payroll->loadMissing('user.karyawan');
        $terbilang = Payroll::terbilang((int) $payroll->take_home_pay) . ' Rupiah';

        return view('payroll.slip', compact('payroll', 'terbilang'));
    }
}