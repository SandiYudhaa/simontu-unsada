{{-- Halaman Monitoring Kinerja Staff yang menampilkan akumulasi poin tugas, absensi, peringkat, dan ekspor laporan --}}
@extends('layouts.app')
{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Monitoring Kinerja')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
    $rowsCollection = collect($performanceRows);
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalKaryawan  = $rowsCollection->count();
    // Menyaring data yang berstatus aktif
    $aktifRows      = $rowsCollection->filter(fn ($r) => !empty($r['has_activity']));
    // Menghitung nilai persentase atau rata-rata indikator kinerja
    $rataPoin       = $aktifRows->count() > 0 ? round($aktifRows->avg('total_poin'), 1) : 0;
    // Menentukan data dengan capaian poin tertinggi pada periode aktif
    $topRow         = $aktifRows->first();
    // Menyiapkan variabel $poinTertinggi untuk kebutuhan tampilan
    $poinTertinggi  = $topRow['total_poin'] ?? 0;
    // Menentukan data dengan capaian poin tertinggi pada periode aktif
    $topNama        = $topRow['nama'] ?? 'Belum ada aktivitas';
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalTerlambat = $rowsCollection->sum('overdue');
    // Menentukan data dengan capaian poin tertinggi pada periode aktif
    $unitOptions    = $rowsCollection->map(fn ($r) => trim((string) ($r['satker_nama'] ?? $r['satker_kode'] ?? '')))->filter()->unique()->sort()->values();
    // Menyiapkan variabel $fmtPoin untuk kebutuhan tampilan
    $fmtPoin        = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.');
@endphp

<div class="space-y-5 sm:space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-3.5">
        <div class="min-w-0">
            <h3 class="text-sm sm:text-base font-bold text-slate-800">Rekapitulasi Poin Kinerja Staff</h3>
            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                Akumulasi poin tugas (dibagi rata untuk Multi-PIC) dan absensi | Periode <span class="font-semibold text-slate-700">{{ $periodeLabel }}</span>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0">
            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form method="GET" action="{{ route('monitoring.index') }}" class="w-full sm:w-auto">
                <select
                    name="periode"
                    onchange="this.form.submit()"
                    class="w-full sm:w-40 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($periodeOptions as $val => $label)
                        <option value="{{ $val }}" @selected($selectedPeriode === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>

            <a
                id="cetakRekapPdfBtn"
                data-base-url="{{ route('monitoring.cetak', ['periode' => $selectedPeriode]) }}"
                href="{{ route('monitoring.cetak', ['periode' => $selectedPeriode]) }}"
                target="_blank"
                rel="noopener"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Cetak Rekap PDF</span>
            </a>
        </div>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Staff Dinilai</div>
            <div class="text-2xl font-extrabold text-slate-800 tabular-nums">{{ $totalKaryawan }}</div>
            <div class="text-[10.5px] text-slate-400 leading-snug break-words">{{ $aktifRows->count() }} aktif periode ini</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Rata-rata Poin</div>
            <div class="text-2xl font-extrabold text-blue-600 tabular-nums">{{ $fmtPoin($rataPoin) }} <span class="text-xs font-semibold text-blue-400">pt</span></div>
            <div class="text-[10.5px] text-slate-400 leading-snug break-words">Dari staff aktif</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Poin Tertinggi</div>
            <div class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $fmtPoin($poinTertinggi) }} <span class="text-xs font-semibold text-emerald-400">pt</span></div>
            <div class="text-[10.5px] text-slate-500 leading-snug break-words">{{ $topNama }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Tugas Terlambat</div>
            <div class="text-2xl font-extrabold text-rose-600 tabular-nums">{{ $totalTerlambat }}</div>
            <div class="text-[10.5px] text-slate-400 leading-snug break-words">Melewati deadline</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Peringkat Poin Kinerja</h4>
                <p class="text-xs text-slate-400 mt-0.5">Diurutkan dari total poin tertinggi</p>
            </div>

            <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2 w-full lg:w-auto">
                <input
                    id="perfSearchInput"
                    type="text"
                    oninput="applyPerformanceFilter(true)"
                    placeholder="Cari nama staff atau jabatan..."
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full sm:w-52"
                >
                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($unitOptions->count() > 1)
                    <select id="perfUnitFilter" onchange="applyPerformanceFilter(true)" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                        <option value="">Semua Unit</option>
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($unitOptions as $unitKode)
                            <option value="{{ mb_strtolower($unitKode) }}">{{ $unitKode }}</option>
                        @endforeach
                    </select>
                @endif
                <select id="perfGradeFilter" onchange="applyPerformanceFilter(true)" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                    <option value="">Semua Predikat</option>
                    <option value="A">Sangat Baik (A)</option>
                    <option value="B">Baik (B)</option>
                    <option value="C">Cukup (C)</option>
                    <option value="D">Perlu Pembinaan (D)</option>
                    <option value="-">Belum Ada Aktivitas</option>
                </select>
            </div>
        </div>

        <div id="perfMobileList" class="md:hidden space-y-3">
            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
            @forelse($performanceRows as $i => $r)
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menyiapkan variabel $gradeCode untuk kebutuhan tampilan
                    $gradeCode = $r['grade_code'] ?? '-';
                    // Menentukan kelas warna tampilan sesuai kondisi item
                    $gradeClass = match($gradeCode) {
                        'A' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'B' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'C' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'D' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    // Membentuk inisial nama pengguna sebagai avatar cadangan
                    $inisial = collect(explode(' ', trim($r['nama'] ?? 'K')))
                        ->filter()->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    $unitNama = trim((string) ($r['satker_nama'] ?? $r['satker_kode'] ?? '-'));
                    $searchKey = mb_strtolower(($r['nama'] ?? '') . ' ' . $unitNama . ' ' . ($r['jabatan'] ?? ''));
                    $unitKey = mb_strtolower($unitNama);
                    $rankBadge = ($i === 0 && ($r['total_poin'] ?? 0) > 0)
                        ? 'bg-amber-100 text-amber-800 border border-amber-200'
                        : 'bg-slate-200/70 text-slate-700';
                    $ptTugas = (float) ($r['poin_tugas'] ?? 0);
                    $ptAbsen = (float) ($r['poin_absensi'] ?? 0);
                    $ptTotal = (float) ($r['total_poin'] ?? 0);
                    $stillOverdue = (int) ($r['still_overdue'] ?? max(0, (int) ($r['overdue'] ?? 0) - (int) ($r['done_late'] ?? 0)));
                    $doneLate = (int) ($r['done_late'] ?? 0);
                    $detailPayload = [
                        'nama' => $r['nama'] ?? '-',
                        'unit' => $unitNama,
                        'jabatan' => $r['jabatan'] ?? '-',
                        'total_tugas' => (int) ($r['total'] ?? 0),
                        'done_ontime' => (int) ($r['done_ontime'] ?? 0),
                        'done_late' => $doneLate,
                        'still_overdue' => $stillOverdue,
                        'poin_done_ontime' => (float) ($r['poin_done_ontime'] ?? 0),
                        'poin_done_late' => (float) ($r['poin_done_late'] ?? 0),
                        'poin_overdue' => (float) ($r['poin_overdue'] ?? -($stillOverdue * 5)),
                        'poin_tugas' => $ptTugas,
                        'hadir_tepat' => (int) ($r['hadir_tepat'] ?? 0),
                        'hadir_telat' => (int) ($r['hadir_telat'] ?? 0),
                        'izin_sakit' => (int) ($r['izin_sakit'] ?? 0),
                        'alpa' => (int) ($r['alpa'] ?? 0),
                        'poin_hadir_tepat' => (int) ($r['poin_hadir_tepat'] ?? ((int) ($r['hadir_tepat'] ?? 0) * 2)),
                        'poin_hadir_telat' => (int) ($r['poin_hadir_telat'] ?? ((int) ($r['hadir_telat'] ?? 0) * 1)),
                        'poin_alpa' => (int) ($r['poin_alpa'] ?? -((int) ($r['alpa'] ?? 0) * 3)),
                        'poin_absensi' => $ptAbsen,
                        'raw_total_poin' => (float) ($r['raw_total_poin'] ?? round($ptTugas + $ptAbsen, 1)),
                        'total_poin' => $ptTotal,
                        'predikat' => $r['predikat'] ?? '-',
                    ];
                @endphp
                <div class="perf-card rounded-2xl border border-slate-200/80 bg-slate-50/40 p-3.5 space-y-3" data-search="{{ $searchKey }}" data-unit="{{ $unitKey }}" data-grade="{{ $gradeCode }}">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-lg font-bold text-[11px] flex items-center justify-center shrink-0 tabular-nums {{ $rankBadge }}">#{{ $i + 1 }}</span>
                            <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">{{ $inisial }}</div>
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-xs leading-snug break-words">{{ $r['nama'] }}</div>
                                <div class="text-[11px] text-slate-500 leading-snug mt-0.5 break-words">
                                    <span class="font-semibold text-slate-600">{{ $unitNama }}</span> | {{ $r['jabatan'] }}
                                </div>
                            </div>
                        </div>
                        <button
                            type="button"
                            data-detail="{{ json_encode($detailPayload) }}" onclick="openPointDetailModal(this)"
                            class="text-right shrink-0 pl-1 group cursor-pointer focus:outline-none"
                            title="Lihat rincian perhitungan poin"
                        >
                            <div class="font-display text-lg font-extrabold text-blue-700 group-hover:text-blue-800 leading-none tabular-nums">{{ $fmtPoin($ptTotal) }}</div>
                            <div class="text-[10px] text-blue-600 font-semibold mt-0.5 underline decoration-blue-200">Rincian</div>
                        </button>
                    </div>

                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <div class="rounded-xl bg-white border border-slate-200/70 px-2.5 py-2">
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Poin Tugas</div>
                            <div class="font-bold {{ $ptTugas > 0 ? 'text-emerald-600' : ($ptTugas < 0 ? 'text-rose-600' : 'text-slate-700') }} mt-0.5 tabular-nums">{{ $ptTugas > 0 ? '+' : '' }}{{ $fmtPoin($ptTugas) }} pt</div>
                            <div class="text-[10px] text-slate-400 mt-0.5 leading-snug">
                                {{ $r['done_ontime'] }} tepat | {{ $doneLate }} selesai telat
                                @if($stillOverdue > 0)
                                    | <span class="text-rose-600 font-semibold">{{ $stillOverdue }} menunggak ({{ $fmtPoin(-$stillOverdue * 5) }})</span>
                                @endif
                            </div>
                        </div>
                        <div class="rounded-xl bg-white border border-slate-200/70 px-2.5 py-2">
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Poin Absensi</div>
                            <div class="font-bold {{ $ptAbsen > 0 ? 'text-blue-600' : ($ptAbsen < 0 ? 'text-rose-600' : 'text-slate-700') }} mt-0.5 tabular-nums">{{ $ptAbsen > 0 ? '+' : '' }}{{ $fmtPoin($ptAbsen) }} pt</div>
                            <div class="text-[10px] text-slate-400 mt-0.5 leading-snug">
                                {{ $r['hadir_tepat'] }} hadir | {{ $r['hadir_telat'] }} telat
                                @if((int) $r['alpa'] > 0)
                                    | <span class="text-rose-600 font-semibold">{{ $r['alpa'] }} alpa ({{ -((int) $r['alpa'] * 3) }})</span>
                                @else
                                    | 0 alpa
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1.5 border-t border-slate-200/70">
                        <span class="text-[11px] text-slate-400">Total Tugas: <strong class="text-slate-700">{{ $r['total'] }}</strong></span>
                        <span class="px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $gradeClass }}">{{ $r['predikat'] }}</span>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">Belum ada data kinerja staff untuk ditampilkan.</div>
            @endforelse
            <div id="perfEmptyMobile" class="hidden py-8 text-center text-slate-400 text-xs">Tidak ada staff yang cocok dengan filter.</div>
        </div>

        {{-- Pembungkus tabel responsif agar dapat digulir secara horizontal pada layar kecil --}}
        <div class="hidden md:block overflow-x-auto">
            {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
            <table class="w-full text-left border-collapse">
                {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                        <th class="py-3 px-3 w-11 text-center">#</th>
                        <th class="py-3 px-3">Staff &amp; Unit</th>
                        <th class="py-3 px-3 text-center">Poin Tugas</th>
                        <th class="py-3 px-3 text-center">Poin Absensi</th>
                        <th class="py-3 px-3 text-center">Total Poin</th>
                        <th class="py-3 px-3 text-right">Predikat</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody id="perfTableBody" class="divide-y divide-slate-100 text-xs">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($performanceRows as $i => $r)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menyiapkan variabel $gradeCode untuk kebutuhan tampilan
                            $gradeCode = $r['grade_code'] ?? '-';
                            // Menentukan kelas warna tampilan sesuai kondisi item
                            $gradeClass = match($gradeCode) {
                                'A' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'B' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'C' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'D' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            // Membentuk inisial nama pengguna sebagai avatar cadangan
                            $inisial = collect(explode(' ', trim($r['nama'] ?? 'K')))
                                ->filter()->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $unitNama = trim((string) ($r['satker_nama'] ?? $r['satker_kode'] ?? '-'));
                            $searchKey = mb_strtolower(($r['nama'] ?? '') . ' ' . $unitNama . ' ' . ($r['jabatan'] ?? ''));
                            $unitKey = mb_strtolower($unitNama);
                            $ptTugas = (float) ($r['poin_tugas'] ?? 0);
                            $ptAbsen = (float) ($r['poin_absensi'] ?? 0);
                            $ptTotal = (float) ($r['total_poin'] ?? 0);
                            $stillOverdue = (int) ($r['still_overdue'] ?? max(0, (int) ($r['overdue'] ?? 0) - (int) ($r['done_late'] ?? 0)));
                            $doneLate = (int) ($r['done_late'] ?? 0);
                            $rankBadge = ($i === 0 && $ptTotal > 0)
                                ? 'bg-amber-100 text-amber-800 border border-amber-200'
                                : 'bg-slate-100 text-slate-600';
                            $detailPayload = [
                                'nama' => $r['nama'] ?? '-',
                                'unit' => $unitNama,
                                'jabatan' => $r['jabatan'] ?? '-',
                                'total_tugas' => (int) ($r['total'] ?? 0),
                                'done_ontime' => (int) ($r['done_ontime'] ?? 0),
                                'done_late' => $doneLate,
                                'still_overdue' => $stillOverdue,
                                'poin_done_ontime' => (float) ($r['poin_done_ontime'] ?? 0),
                                'poin_done_late' => (float) ($r['poin_done_late'] ?? 0),
                                'poin_overdue' => (float) ($r['poin_overdue'] ?? -($stillOverdue * 5)),
                                'poin_tugas' => $ptTugas,
                                'hadir_tepat' => (int) ($r['hadir_tepat'] ?? 0),
                                'hadir_telat' => (int) ($r['hadir_telat'] ?? 0),
                                'izin_sakit' => (int) ($r['izin_sakit'] ?? 0),
                                'alpa' => (int) ($r['alpa'] ?? 0),
                                'poin_hadir_tepat' => (int) ($r['poin_hadir_tepat'] ?? ((int) ($r['hadir_tepat'] ?? 0) * 2)),
                                'poin_hadir_telat' => (int) ($r['poin_hadir_telat'] ?? ((int) ($r['hadir_telat'] ?? 0) * 1)),
                                'poin_alpa' => (int) ($r['poin_alpa'] ?? -((int) ($r['alpa'] ?? 0) * 3)),
                                'poin_absensi' => $ptAbsen,
                                'raw_total_poin' => (float) ($r['raw_total_poin'] ?? round($ptTugas + $ptAbsen, 1)),
                                'total_poin' => $ptTotal,
                                'predikat' => $r['predikat'] ?? '-',
                            ];
                        @endphp
                        <tr class="perf-tr hover:bg-slate-50/80 transition" data-search="{{ $searchKey }}" data-unit="{{ $unitKey }}" data-grade="{{ $gradeCode }}">
                            <td class="py-3 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg font-bold text-[11px] tabular-nums {{ $rankBadge }}">{{ $i + 1 }}</span>
                            </td>
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-800">{{ $r['nama'] }}</span>
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-semibold text-[10px]">{{ $unitNama }}</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $r['jabatan'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap tabular-nums">
                                <div class="font-bold text-xs {{ $ptTugas > 0 ? 'text-emerald-600' : ($ptTugas < 0 ? 'text-rose-600' : 'text-slate-600') }}">
                                    {{ $ptTugas > 0 ? '+' : '' }}{{ $fmtPoin($ptTugas) }} pt
                                </div>
                                <div class="text-[10.5px] text-slate-400 mt-0.5">
                                    {{ $r['done_ontime'] }} tepat | {{ $doneLate }} selesai telat
                                    @if($stillOverdue > 0)
                                        | <span class="text-rose-600 font-semibold">{{ $stillOverdue }} menunggak ({{ $fmtPoin(-$stillOverdue * 5) }})</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap tabular-nums">
                                <div class="font-bold text-xs {{ $ptAbsen > 0 ? 'text-blue-600' : ($ptAbsen < 0 ? 'text-rose-600' : 'text-slate-600') }}">
                                    {{ $ptAbsen > 0 ? '+' : '' }}{{ $fmtPoin($ptAbsen) }} pt
                                </div>
                                <div class="text-[10.5px] text-slate-400 mt-0.5">
                                    {{ $r['hadir_tepat'] }} hadir | {{ $r['hadir_telat'] }} telat
                                    @if((int) $r['alpa'] > 0)
                                        | <span class="text-rose-600 font-semibold">{{ $r['alpa'] }} alpa ({{ -((int) $r['alpa'] * 3) }})</span>
                                    @else
                                        | 0 alpa
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-3 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    data-detail="{{ json_encode($detailPayload) }}" onclick="openPointDetailModal(this)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200/80 text-blue-700 font-extrabold text-xs tabular-nums transition cursor-pointer"
                                    title="Klik untuk lihat rincian perhitungan poin"
                                >
                                    <span>{{ $fmtPoin($ptTotal) }} pt</span>
                                    <span class="text-[10px] font-semibold text-blue-500">Rincian</span>
                                </button>
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $gradeClass }}">
                                    {{ $r['predikat'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Belum ada data kinerja staff untuk ditampilkan.</td>
                        </tr>
                    @endforelse
                    <tr id="perfEmptyDesktop" class="hidden">
                        <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Tidak ada staff yang cocok dengan filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
        @if($totalKaryawan > 0)
            <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center justify-between sm:justify-start gap-2.5 text-xs text-slate-500">
                    <span id="perfPaginationInfo" class="tabular-nums">Menampilkan 1–{{ min(10, $totalKaryawan) }} dari {{ $totalKaryawan }} staff</span>
                    <div class="flex items-center gap-1.5">
                        <label for="perfPerPage" class="text-[11px] text-slate-400">Tampilkan</label>
                        <select id="perfPerPage" onchange="applyPerformanceFilter(true)" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-500">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>

                <div id="perfPaginationControls" class="flex items-center justify-center sm:justify-end gap-1 flex-wrap"></div>
            </div>
        @endif

        <details open class="group pt-3 border-t border-slate-100">
            <summary class="flex items-center justify-between cursor-pointer list-none select-none rounded-xl bg-slate-50 hover:bg-slate-100/80 border border-slate-200/70 px-3.5 py-2.5 text-xs font-semibold text-slate-700 transition">
                <span>Aturan Poin &amp; Skala Predikat</span>
                <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </summary>
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-3 text-[11px]">
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-3 space-y-1.5">
                    <div class="font-bold text-slate-700 text-[11px]">Aturan Poin Tugas</div>
                    <div class="text-slate-500 leading-relaxed">
                        Poin per tugas dibagi rata ke seluruh PIC. Selesai tepat waktu <strong class="text-emerald-700">100%</strong> jatah poin, selesai telat <strong class="text-amber-700">50%</strong> jatah poin, menunggak aktif <strong class="text-rose-600">-5 pt</strong>.
                    </div>
                </div>
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-3 space-y-1.5">
                    <div class="font-bold text-slate-700 text-[11px]">Aturan Poin Absensi</div>
                    <div class="text-slate-500 leading-relaxed">
                        Hadir tepat waktu <strong class="text-blue-700">+2</strong>, terlambat masuk <strong class="text-amber-700">+1</strong>, izin/sakit <strong class="text-slate-700">0</strong>, alpa <strong class="text-rose-600">-3</strong>.
                    </div>
                </div>
                <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-3 space-y-1.5">
                    <div class="font-bold text-slate-700 text-[11px]">Skala Predikat</div>
                    <div class="text-slate-500 leading-relaxed">
                        <strong class="text-emerald-700">A</strong> (&ge;100), <strong class="text-blue-700">B</strong> (70–99), <strong class="text-amber-700">C</strong> (40–69), <strong class="text-rose-600">D</strong> (&lt;40 pt).
                    </div>
                </div>
            </div>
        </details>
    </div>
</div>
{{-- Modal Rincian Perhitungan Poin Kinerja per Pegawai --}}
<div id="pointDetailModal" class="hidden fixed inset-0 z-50 bg-slate-950/55 backdrop-blur-sm flex items-center justify-center p-4" onclick="if(event.target === this) closePointDetailModal()">
    <div class="w-full max-w-lg rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-200/80 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h3 class="font-display text-sm sm:text-base font-bold text-slate-800 leading-snug" id="pdmNama">-</h3>
                <p class="text-[11.5px] text-slate-500 mt-0.5 leading-snug break-words" id="pdmMeta">-</p>
            </div>
            <button type="button" onclick="closePointDetailModal()" class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-500 hover:text-slate-800 hover:bg-slate-200/70 transition">Tutup</button>
        </div>

        <div class="p-5 space-y-4 text-xs">
            {{-- Rincian Poin Tugas --}}
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-700">1. Rincian Poin Tugas</span>
                    <span id="pdmSubTugas" class="font-extrabold tabular-nums text-slate-800">0 pt</span>
                </div>
                <div class="space-y-1.5 text-[11.5px] text-slate-600 pt-1 border-t border-slate-200/70">
                    <div class="flex items-center justify-between gap-2">
                        <span>Selesai tepat waktu (100% poin/PIC)</span>
                        <span id="pdmRowOntime" class="font-semibold tabular-nums text-slate-700">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span>Selesai melewati tenggat (50% poin/PIC)</span>
                        <span id="pdmRowDoneLate" class="font-semibold tabular-nums text-slate-700">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span>Masih menunggak / terlambat aktif (-5 pt per tugas)</span>
                        <span id="pdmRowOverdue" class="font-semibold tabular-nums text-rose-600">-</span>
                    </div>
                </div>
            </div>

            {{-- Rincian Poin Absensi --}}
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-700">2. Rincian Poin Absensi</span>
                    <span id="pdmSubAbsen" class="font-extrabold tabular-nums text-slate-800">0 pt</span>
                </div>
                <div class="space-y-1.5 text-[11.5px] text-slate-600 pt-1 border-t border-slate-200/70">
                    <div class="flex items-center justify-between gap-2">
                        <span>Hadir tepat waktu (+2 pt per hari)</span>
                        <span id="pdmRowHadir" class="font-semibold tabular-nums text-slate-700">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span>Hadir terlambat (+1 pt per hari)</span>
                        <span id="pdmRowHadirTelat" class="font-semibold tabular-nums text-slate-700">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span>Izin / Sakit (0 pt, netral)</span>
                        <span id="pdmRowIzin" class="font-semibold tabular-nums text-slate-500">-</span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span>Alpa (-3 pt per hari)</span>
                        <span id="pdmRowAlpa" class="font-semibold tabular-nums text-rose-600">-</span>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Total Poin --}}
            <div class="rounded-xl border border-blue-200/80 bg-blue-50/60 p-3.5 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-slate-800">Total Poin Akhir</span>
                    <span id="pdmTotalAkhir" class="text-sm font-extrabold text-blue-700 tabular-nums">0 pt</span>
                </div>
                <div class="flex items-center justify-between gap-2 text-[11.5px] text-slate-600">
                    <span>Predikat Kinerja</span>
                    <span id="pdmPredikat" class="font-bold text-slate-800">-</span>
                </div>
                <p id="pdmFloorNote" class="hidden text-[11px] text-amber-800 bg-amber-50 border border-amber-200/80 rounded-lg px-2.5 py-1.5 mt-1 leading-relaxed"></p>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    let currentPerfPage = 1;

    // Menjalankan fungsi buildPageList untuk mendukung interaksi antarmuka
    function buildPageList(current, total) {
        if (total <= 5) {
            return Array.from({ length: total }, (_, idx) => idx + 1);
        }
        const pages = [1];
        if (current > 3) pages.push('...');
        const start = Math.max(2, current - 1);
        const end = Math.min(total - 1, current + 1);
        for (let p = start; p <= end; p++) pages.push(p);
        if (current < total - 2) pages.push('...');
        pages.push(total);
        return pages;
    }

    // Menjalankan fungsi goToPerfPage untuk mendukung interaksi antarmuka
    function goToPerfPage(page) {
        currentPerfPage = page;
        applyPerformanceFilter(false);
    }

    // Memicu dialog cetak browser untuk menyimpan dokumen sebagai PDF
    function updateCetakPdfUrl(unitVal) {
        const btn = document.getElementById('cetakRekapPdfBtn');
        if (!btn) return;
        const base = btn.dataset.baseUrl || btn.getAttribute('href');
        const url = new URL(base, window.location.origin);
        if (unitVal) {
            url.searchParams.set('unit', unitVal);
        } else {
            url.searchParams.delete('unit');
        }
        btn.href = url.toString();
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function applyPerformanceFilter(resetPage = true) {
        if (resetPage) currentPerfPage = 1;

        const keyword = (document.getElementById('perfSearchInput')?.value || '').trim().toLowerCase();
        const unit    = document.getElementById('perfUnitFilter')?.value || '';
        const grade   = document.getElementById('perfGradeFilter')?.value || '';
        const perVal  = document.getElementById('perfPerPage')?.value || '10';

        updateCetakPdfUrl(unit);

        const mobileCards = Array.from(document.querySelectorAll('#perfMobileList .perf-card'));
        const desktopRows = Array.from(document.querySelectorAll('#perfTableBody .perf-tr'));
        const totalRows   = Math.max(mobileCards.length, desktopRows.length);

        const matchedIndices = [];
        for (let i = 0; i < totalRows; i++) {
            const el = desktopRows[i] || mobileCards[i];
            const matchText  = !keyword || (el.dataset.search || '').includes(keyword);
            const matchUnit  = !unit || (el.dataset.unit || '') === unit;
            const matchGrade = !grade || (el.dataset.grade || '') === grade;
            if (matchText && matchUnit && matchGrade) {
                matchedIndices.push(i);
            }
        }

        const totalMatched = matchedIndices.length;
        const perPage      = perVal === 'all' ? Math.max(1, totalMatched) : parseInt(perVal, 10) || 10;
        const totalPages   = Math.max(1, Math.ceil(totalMatched / perPage));
        if (currentPerfPage > totalPages) currentPerfPage = totalPages;
        if (currentPerfPage < 1) currentPerfPage = 1;

        const startOffset = (currentPerfPage - 1) * perPage;
        const endOffset   = startOffset + perPage;
        const visibleSet  = new Set(matchedIndices.slice(startOffset, endOffset));

        for (let i = 0; i < totalRows; i++) {
            const isVisible = visibleSet.has(i);
            if (mobileCards[i]) mobileCards[i].classList.toggle('hidden', !isVisible);
            if (desktopRows[i]) desktopRows[i].classList.toggle('hidden', !isVisible);
        }

        const emptyMobile  = document.getElementById('perfEmptyMobile');
        const emptyDesktop = document.getElementById('perfEmptyDesktop');
        if (emptyMobile)  emptyMobile.classList.toggle('hidden', totalRows === 0 || totalMatched > 0);
        if (emptyDesktop) emptyDesktop.classList.toggle('hidden', totalRows === 0 || totalMatched > 0);

        const infoEl = document.getElementById('perfPaginationInfo');
        if (infoEl) {
            if (totalMatched === 0) {
                infoEl.textContent = 'Menampilkan 0 dari ' + totalRows + ' staff';
            } else {
                const from = startOffset + 1;
                const to   = Math.min(endOffset, totalMatched);
                infoEl.textContent = 'Menampilkan ' + from + '–' + to + ' dari ' + totalMatched + ' staff';
            }
        }

        const ctrlEl = document.getElementById('perfPaginationControls');
        if (ctrlEl) {
            if (totalPages <= 1) {
                ctrlEl.innerHTML = '';
            } else {
                let html = '';
                const prevDisabled = currentPerfPage <= 1;
                html += '<button type="button" ' + (prevDisabled ? 'disabled' : 'onclick="goToPerfPage(' + (currentPerfPage - 1) + ')"') +
                    ' class="px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold transition ' +
                    (prevDisabled ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:bg-slate-50') +
                    '">Sebelumnya</button>';

                buildPageList(currentPerfPage, totalPages).forEach((item) => {
                    if (item === '...') {
                        html += '<span class="px-1.5 text-[11px] text-slate-400">...</span>';
                    } else {
                        const isActive = item === currentPerfPage;
                        html += '<button type="button" onclick="goToPerfPage(' + item + ')" class="min-w-[28px] px-2 py-1.5 rounded-lg border text-[11px] font-semibold tabular-nums transition ' +
                            (isActive ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 text-slate-600 hover:bg-slate-50') +
                            '">' + item + '</button>';
                    }
                });

                const nextDisabled = currentPerfPage >= totalPages;
                html += '<button type="button" ' + (nextDisabled ? 'disabled' : 'onclick="goToPerfPage(' + (currentPerfPage + 1) + ')"') +
                    ' class="px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold transition ' +
                    (nextDisabled ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:bg-slate-50') +
                    '">Berikutnya</button>';

                ctrlEl.innerHTML = html;
            }
        }
    }

    // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
    document.addEventListener('DOMContentLoaded', () => applyPerformanceFilter(true));
    function fmtPt(val) {
        const num = Number(val) || 0;
        const clean = Number.isInteger(num) ? String(num) : num.toFixed(1).replace(/\.0$/, '');
        return (num > 0 ? '+' : '') + clean + ' pt';
    }

    function openPointDetailModal(trigger) {
        const modal = document.getElementById('pointDetailModal');
        if (!modal || !trigger) return;
        let d = null;
        try {
            d = typeof trigger === 'string'
                ? JSON.parse(trigger)
                : (trigger.dataset && trigger.dataset.detail ? JSON.parse(trigger.dataset.detail) : trigger);
        } catch (e) {
            return;
        }
        if (!d) return;

        document.getElementById('pdmNama').textContent = d.nama || '-';
        document.getElementById('pdmMeta').textContent = (d.unit || '-') + ' | ' + (d.jabatan || '-');

        const subTugasEl = document.getElementById('pdmSubTugas');
        subTugasEl.textContent = fmtPt(d.poin_tugas);
        subTugasEl.className = 'font-extrabold tabular-nums ' + (d.poin_tugas > 0 ? 'text-emerald-600' : (d.poin_tugas < 0 ? 'text-rose-600' : 'text-slate-700'));

        document.getElementById('pdmRowOntime').textContent = `${d.done_ontime} tugas (${fmtPt(d.poin_done_ontime)})`;
        document.getElementById('pdmRowDoneLate').textContent = `${d.done_late} tugas (${fmtPt(d.poin_done_late)})`;
        document.getElementById('pdmRowOverdue').textContent = `${d.still_overdue} tugas (${fmtPt(d.poin_overdue)})`;

        const subAbsenEl = document.getElementById('pdmSubAbsen');
        subAbsenEl.textContent = fmtPt(d.poin_absensi);
        subAbsenEl.className = 'font-extrabold tabular-nums ' + (d.poin_absensi > 0 ? 'text-blue-600' : (d.poin_absensi < 0 ? 'text-rose-600' : 'text-slate-700'));

        document.getElementById('pdmRowHadir').textContent = `${d.hadir_tepat} hari (${fmtPt(d.poin_hadir_tepat)})`;
        document.getElementById('pdmRowHadirTelat').textContent = `${d.hadir_telat} hari (${fmtPt(d.poin_hadir_telat)})`;
        document.getElementById('pdmRowIzin').textContent = `${d.izin_sakit} hari (0 pt)`;
        document.getElementById('pdmRowAlpa').textContent = `${d.alpa} hari (${fmtPt(d.poin_alpa)})`;

        document.getElementById('pdmTotalAkhir').textContent = `${Number(d.total_poin || 0)} pt`;
        document.getElementById('pdmPredikat').textContent = d.predikat || '-';

        const floorNote = document.getElementById('pdmFloorNote');
        if (Number(d.raw_total_poin) < 0) {
            floorNote.textContent = `Hasil penjumlahan asli adalah ${fmtPt(d.raw_total_poin)} (${fmtPt(d.poin_tugas)} tugas dan ${fmtPt(d.poin_absensi)} absensi). Sesuai aturan sistem, Total Poin dibatasi pada nilai minimum 0 pt.`;
            floorNote.classList.remove('hidden');
        } else {
            floorNote.classList.add('hidden');
        }

        modal.classList.remove('hidden');
    }

    function closePointDetailModal() {
        const modal = document.getElementById('pointDetailModal');
        if (modal) modal.classList.add('hidden');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePointDetailModal();
    });
</script>
@endpush