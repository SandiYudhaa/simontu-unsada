@extends('layouts.app')
@section('page_title', 'Monitoring Kinerja')

@section('content')
@php
    $rowsCollection = collect($performanceRows);
    $totalKaryawan  = $rowsCollection->count();
    $aktifRows      = $rowsCollection->filter(fn ($r) => !empty($r['has_activity']));
    $rataPoin       = $aktifRows->count() > 0 ? round($aktifRows->avg('total_poin'), 1) : 0;
    $topRow         = $aktifRows->first();
    $poinTertinggi  = $topRow['total_poin'] ?? 0;
    $topNama        = $topRow['nama'] ?? 'Belum ada aktivitas';
    $totalTerlambat = $rowsCollection->sum('overdue');
@endphp

<div class="space-y-5 sm:space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 flex flex-col md:flex-row md:items-center justify-between gap-3.5">
        <div class="min-w-0">
            <h3 class="text-sm sm:text-base font-bold text-slate-800">Rekapitulasi Poin Kinerja Karyawan</h3>
            <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                Akumulasi poin tugas (sesuai prioritas) dan absensi &bull; Periode <span class="font-semibold text-slate-700">{{ $periodeLabel }}</span>
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0">
            <form method="GET" action="{{ route('monitoring.index') }}" class="w-full sm:w-auto">
                <select
                    name="periode"
                    onchange="this.form.submit()"
                    class="w-full sm:w-40 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                    @foreach($periodeOptions as $val => $label)
                        <option value="{{ $val }}" @selected($selectedPeriode === $val)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>

            <button
                type="button"
                onclick="downloadLaporanKinerjaPdf()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition shrink-0"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Cetak PDF</span>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Karyawan Dinilai</div>
            <div class="text-2xl font-extrabold text-slate-800 tabular-nums">{{ $totalKaryawan }}</div>
            <div class="text-[10.5px] text-slate-400 truncate">{{ $aktifRows->count() }} aktif periode ini</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Rata-rata Poin</div>
            <div class="text-2xl font-extrabold text-blue-600 tabular-nums">{{ $rataPoin }} <span class="text-xs font-semibold text-blue-400">pt</span></div>
            <div class="text-[10.5px] text-slate-400 truncate">Dari karyawan aktif</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Poin Tertinggi</div>
            <div class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $poinTertinggi }} <span class="text-xs font-semibold text-emerald-400">pt</span></div>
            <div class="text-[10.5px] text-slate-500 truncate">{{ $topNama }}</div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-4 space-y-1">
            <div class="text-[11px] sm:text-xs font-medium text-slate-500">Tugas Terlambat</div>
            <div class="text-2xl font-extrabold text-rose-600 tabular-nums">{{ $totalTerlambat }}</div>
            <div class="text-[10.5px] text-slate-400 truncate">Melewati deadline</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Peringkat Poin Kinerja</h4>
                <p class="text-xs text-slate-400 mt-0.5">Diurutkan dari total poin tertinggi</p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <input
                    id="perfSearchInput"
                    type="text"
                    oninput="filterPerformanceRows()"
                    placeholder="Cari nama karyawan atau unit..."
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full sm:w-52"
                >
                <select id="perfGradeFilter" onchange="filterPerformanceRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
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
            @forelse($performanceRows as $i => $r)
                @php
                    $gradeCode = $r['grade_code'] ?? '-';
                    $gradeClass = match($gradeCode) {
                        'A' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'B' => 'bg-blue-50 text-blue-700 border-blue-200',
                        'C' => 'bg-amber-50 text-amber-700 border-amber-200',
                        'D' => 'bg-rose-50 text-rose-700 border-rose-200',
                        default => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                    $inisial = collect(explode(' ', trim($r['nama'] ?? 'K')))
                        ->filter()->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                    $searchKey = mb_strtolower(($r['nama'] ?? '') . ' ' . ($r['satker_kode'] ?? '') . ' ' . ($r['jabatan'] ?? ''));
                    $rankBadge = ($i === 0 && ($r['total_poin'] ?? 0) > 0)
                        ? 'bg-amber-100 text-amber-800 border border-amber-200'
                        : 'bg-slate-200/70 text-slate-700';
                    $ptTugas = (int) ($r['poin_tugas'] ?? 0);
                    $ptAbsen = (int) ($r['poin_absensi'] ?? 0);
                @endphp
                <div class="perf-row rounded-2xl border border-slate-200/80 bg-slate-50/40 p-3.5 space-y-3" data-search="{{ $searchKey }}" data-grade="{{ $gradeCode }}">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-6 h-6 rounded-lg font-bold text-[11px] flex items-center justify-center shrink-0 tabular-nums {{ $rankBadge }}">#{{ $i + 1 }}</span>
                            <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">{{ $inisial }}</div>
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-xs leading-snug">{{ $r['nama'] }}</div>
                                <div class="text-[11px] text-slate-500 leading-snug mt-0.5">
                                    <span class="font-semibold text-slate-600">{{ $r['satker_kode'] }}</span> &bull; {{ $r['jabatan'] }}
                                </div>
                            </div>
                        </div>
                        <div class="text-right shrink-0 pl-1">
                            <div class="font-display text-lg font-extrabold text-blue-700 leading-none tabular-nums">{{ $r['total_poin'] }}</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">poin</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2 text-[11px]">
                        <div class="rounded-xl bg-white border border-slate-200/70 px-2.5 py-2">
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Poin Tugas</div>
                            <div class="font-bold {{ $ptTugas > 0 ? 'text-emerald-600' : ($ptTugas < 0 ? 'text-rose-600' : 'text-slate-700') }} mt-0.5 tabular-nums">{{ $ptTugas > 0 ? '+' : '' }}{{ $ptTugas }} pt</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $r['done_ontime'] }} tepat &bull; {{ $r['overdue'] }} telat</div>
                        </div>
                        <div class="rounded-xl bg-white border border-slate-200/70 px-2.5 py-2">
                            <div class="text-[10px] text-slate-400 font-semibold uppercase">Poin Absensi</div>
                            <div class="font-bold {{ $ptAbsen > 0 ? 'text-blue-600' : ($ptAbsen < 0 ? 'text-rose-600' : 'text-slate-700') }} mt-0.5 tabular-nums">{{ $ptAbsen > 0 ? '+' : '' }}{{ $ptAbsen }} pt</div>
                            <div class="text-[10px] text-slate-400 mt-0.5">{{ $r['hadir_tepat'] }} hadir &bull; {{ $r['alpa'] }} alpa</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1.5 border-t border-slate-200/70">
                        <span class="text-[11px] text-slate-400">Total Tugas: <strong class="text-slate-700">{{ $r['total'] }}</strong></span>
                        <span class="px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $gradeClass }}">{{ $r['predikat'] }}</span>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-slate-400 text-xs">Belum ada data kinerja karyawan untuk ditampilkan.</div>
            @endforelse
        </div>

        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                        <th class="py-3 px-3 w-11 text-center">#</th>
                        <th class="py-3 px-3">Karyawan &amp; Unit</th>
                        <th class="py-3 px-3 text-center">Poin Tugas</th>
                        <th class="py-3 px-3 text-center">Poin Absensi</th>
                        <th class="py-3 px-3 text-center">Total Poin</th>
                        <th class="py-3 px-3 text-right">Predikat</th>
                    </tr>
                </thead>
                <tbody id="perfTableBody" class="divide-y divide-slate-100 text-xs">
                    @forelse($performanceRows as $i => $r)
                        @php
                            $gradeCode = $r['grade_code'] ?? '-';
                            $gradeClass = match($gradeCode) {
                                'A' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'B' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'C' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'D' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                            $inisial = collect(explode(' ', trim($r['nama'] ?? 'K')))
                                ->filter()->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                            $searchKey = mb_strtolower(($r['nama'] ?? '') . ' ' . ($r['satker_kode'] ?? '') . ' ' . ($r['jabatan'] ?? ''));
                            $ptTugas = (int) ($r['poin_tugas'] ?? 0);
                            $ptAbsen = (int) ($r['poin_absensi'] ?? 0);
                            $rankBadge = ($i === 0 && ($r['total_poin'] ?? 0) > 0)
                                ? 'bg-amber-100 text-amber-800 border border-amber-200'
                                : 'bg-slate-100 text-slate-600';
                        @endphp
                        <tr class="perf-row hover:bg-slate-50/80 transition" data-search="{{ $searchKey }}" data-grade="{{ $gradeCode }}">
                            <td class="py-3.5 px-3 text-center">
                                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg font-bold text-[11px] tabular-nums {{ $rankBadge }}">{{ $i + 1 }}</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-800">{{ $r['nama'] }}</span>
                                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold text-[10px]">{{ $r['satker_kode'] }}</span>
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $r['jabatan'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap tabular-nums">
                                <div class="font-bold text-xs {{ $ptTugas > 0 ? 'text-emerald-600' : ($ptTugas < 0 ? 'text-rose-600' : 'text-slate-600') }}">
                                    {{ $ptTugas > 0 ? '+' : '' }}{{ $ptTugas }} pt
                                </div>
                                <div class="text-[10.5px] text-slate-400 mt-0.5">
                                    {{ $r['done_ontime'] }} tepat &bull; {{ $r['overdue'] }} telat ({{ $r['total'] }})
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap tabular-nums">
                                <div class="font-bold text-xs {{ $ptAbsen > 0 ? 'text-blue-600' : ($ptAbsen < 0 ? 'text-rose-600' : 'text-slate-600') }}">
                                    {{ $ptAbsen > 0 ? '+' : '' }}{{ $ptAbsen }} pt
                                </div>
                                <div class="text-[10.5px] text-slate-400 mt-0.5">
                                    {{ $r['hadir_tepat'] }} hadir &bull; {{ $r['hadir_telat'] }} telat &bull; {{ $r['alpa'] }} alpa
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-xl bg-blue-50 border border-blue-100 text-blue-700 font-extrabold text-xs tabular-nums">
                                    {{ $r['total_poin'] }} pt
                                </span>
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $gradeClass }}">
                                    {{ $r['predikat'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Belum ada data kinerja karyawan untuk ditampilkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-3 text-[11px]">
            <div class="rounded-xl bg-slate-50/80 border border-slate-200/70 p-3 space-y-1.5">
                <div class="font-bold text-slate-700 text-[11px]">Aturan Poin Tugas</div>
                <div class="text-slate-500 leading-relaxed">
                    Tepat waktu: <strong class="text-slate-700">Tinggi +15</strong>, <strong class="text-slate-700">Sedang +10</strong>, <strong class="text-slate-700">Rendah +5</strong>. Selesai telat <strong class="text-amber-700">+5</strong>, menunggak <strong class="text-rose-600">-5</strong>.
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
    </div>
</div>
@endsection

@push('scripts')
<script>
    const performanceReportData = @json($performanceRows);
    const performancePeriodeLabel = @json($periodeLabel);

    function filterPerformanceRows() {
        const keyword = (document.getElementById('perfSearchInput')?.value || '').trim().toLowerCase();
        const grade   = document.getElementById('perfGradeFilter')?.value || '';

        document.querySelectorAll('.perf-row').forEach((row) => {
            const matchText  = !keyword || (row.dataset.search || '').includes(keyword);
            const matchGrade = !grade || row.dataset.grade === grade;
            row.classList.toggle('hidden', !(matchText && matchGrade));
        });
    }

    function downloadLaporanKinerjaPdf() {
        if (!window.jspdf || !window.jspdf.jsPDF) {
            alert('Pustaka PDF belum siap. Pastikan koneksi internet aktif lalu muat ulang halaman.');
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const tanggalCetak = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Jakarta',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
        }).format(new Date());

        doc.setFont('helvetica', 'bold');
        doc.setFontSize(14);
        doc.text('UNIVERSITAS DARMA PERSADA', 14, 15);
        doc.setFontSize(11);
        doc.text('LAPORAN REKAPITULASI POIN KINERJA KARYAWAN (SIMONTU)', 14, 21);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        doc.text('Periode: ' + performancePeriodeLabel + ' | Tanggal Cetak: ' + tanggalCetak, 14, 27);
        doc.text('Poin Tugas: Tinggi +15, Sedang +10, Rendah +5, Selesai Telat +5, Menunggak -5 | Absensi: Hadir +2, Telat +1, Alpa -3', 14, 32);

        const bodyRows = (performanceReportData || []).map((r, idx) => [
            idx + 1,
            r.nama || '-',
            (r.satker_kode || '-') + ' - ' + (r.jabatan || '-'),
            (r.done_ontime ?? 0) + ' / ' + (r.overdue ?? 0),
            (r.hadir_tepat ?? 0) + ' / ' + (r.alpa ?? 0),
            (r.poin_tugas > 0 ? '+' : '') + (r.poin_tugas ?? 0),
            (r.poin_absensi > 0 ? '+' : '') + (r.poin_absensi ?? 0),
            (r.total_poin ?? 0) + ' pt',
            r.predikat || '-',
        ]);

        doc.autoTable({
            startY: 37,
            head: [['No', 'Nama Karyawan', 'Unit & Jabatan', 'Tugas (Tepat/Telat)', 'Absen (Hadir/Alpa)', 'Poin Tugas', 'Poin Absen', 'Total Poin', 'Predikat']],
            body: bodyRows,
            theme: 'grid',
            headStyles: { fillColor: [30, 58, 138], textColor: 255, fontSize: 8.5 },
            bodyStyles: { fontSize: 8.5, textColor: 30 },
            columnStyles: {
                0: { halign: 'center', cellWidth: 10 },
                3: { halign: 'center', cellWidth: 30 },
                4: { halign: 'center', cellWidth: 28 },
                5: { halign: 'center', cellWidth: 20 },
                6: { halign: 'center', cellWidth: 20 },
                7: { halign: 'center', cellWidth: 22 },
            },
        });

        doc.save('Laporan_Poin_Kinerja_SIMONTU_UNSADA.pdf');
    }
</script>
@endpush