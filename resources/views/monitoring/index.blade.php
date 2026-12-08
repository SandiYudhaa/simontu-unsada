@extends('layouts.app')
@section('page_title', 'Monitoring Kinerja Karyawan')

@section('content')
@php
    // Perhitungan ringkasan statistik kinerja untuk kartu KPI
    $rowsCollection = collect($performanceRows);
    $totalKaryawan  = $rowsCollection->count();
    $rataSkor       = $totalKaryawan > 0 ? round($rowsCollection->avg('score'), 1) : 0;
    $jumlahPredA    = $rowsCollection->filter(fn ($r) => ($r['score'] ?? 0) >= 85)->count();
    $totalTerlambat = $rowsCollection->sum('overdue');
@endphp

{{-- Kartu judul halaman dan tombol cetak laporan PDF --}}
<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h3 class="text-base font-bold text-slate-800">Rekapitulasi Monitoring Kinerja Karyawan</h3>
        <p class="text-xs text-slate-500 mt-1">
            Penilaian dihitung otomatis dari bobot persentase progres (60%) dan ketepatan waktu penyelesaian (40%).
        </p>
    </div>
    <button
        type="button"
        onclick="downloadLaporanKinerjaPdf()"
        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition"
    >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        <span>Cetak Laporan Kinerja PDF</span>
    </button>
</div>

{{-- Ringkasan KPI monitoring kinerja --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1.5">
        <div class="text-xs font-medium text-slate-500">Karyawan Dinilai</div>
        <div class="text-2xl font-extrabold text-slate-800 tabular-nums">{{ $totalKaryawan }}</div>
        <div class="text-[11px] text-slate-400">Aktif dalam lingkup monitoring</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1.5">
        <div class="text-xs font-medium text-slate-500">Rata-rata Skor Kinerja</div>
        <div class="text-2xl font-extrabold text-blue-600 tabular-nums">{{ $rataSkor }}</div>
        <div class="text-[11px] text-slate-400">Skala penilaian 0 sampai 100</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1.5">
        <div class="text-xs font-medium text-slate-500">Predikat Sangat Baik (A)</div>
        <div class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $jumlahPredA }}</div>
        <div class="text-[11px] text-slate-400">Mencapai skor minimal 85</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1.5">
        <div class="text-xs font-medium text-slate-500">Total Tugas Terlambat</div>
        <div class="text-2xl font-extrabold text-rose-600 tabular-nums">{{ $totalTerlambat }}</div>
        <div class="text-[11px] text-slate-400">Melewati batas waktu pengerjaan</div>
    </div>
</div>

{{-- Tabel peringkat dan rincian kinerja karyawan --}}
<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h4 class="text-sm font-bold text-slate-800">Daftar Penilaian Kinerja</h4>
            <p class="text-xs text-slate-400 mt-0.5">Diurutkan berdasarkan skor kinerja tertinggi</p>
        </div>

        {{-- Pencarian dan filter predikat --}}
        <div class="flex flex-wrap items-center gap-2">
            <input
                id="perfSearchInput"
                type="text"
                oninput="filterPerformanceRows()"
                placeholder="Cari nama karyawan atau unit..."
                class="rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-56"
            >
            <select id="perfGradeFilter" onchange="filterPerformanceRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500">
                <option value="">Semua Predikat</option>
                <option value="A">Sangat Baik (A)</option>
                <option value="B">Baik (B)</option>
                <option value="C">Cukup (C)</option>
                <option value="D">Perlu Pembinaan (D)</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                    <th class="py-3 px-3 w-12">No</th>
                    <th class="py-3 px-3">Karyawan</th>
                    <th class="py-3 px-3">Unit &amp; Jabatan</th>
                    <th class="py-3 px-3 text-center">Total</th>
                    <th class="py-3 px-3 text-center">Tepat Waktu</th>
                    <th class="py-3 px-3 text-center">Terlambat</th>
                    <th class="py-3 px-3 min-w-[140px]">Rata-rata Progres</th>
                    <th class="py-3 px-3 text-center">Skor</th>
                    <th class="py-3 px-3">Predikat</th>
                </tr>
            </thead>
            <tbody id="perfTableBody" class="divide-y divide-slate-100 text-xs">
                @forelse($performanceRows as $i => $r)
                    @php
                        $score = (float) ($r['score'] ?? 0);
                        $gradeCode = $score >= 85 ? 'A' : ($score >= 70 ? 'B' : ($score >= 55 ? 'C' : 'D'));

                        $gradeClass = match($gradeCode) {
                            'A' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'B' => 'bg-blue-50 text-blue-700 border-blue-200',
                            'C' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default => 'bg-rose-50 text-rose-700 border-rose-200',
                        };

                        $barColor = match($gradeCode) {
                            'A' => 'bg-emerald-500',
                            'B' => 'bg-blue-600',
                            'C' => 'bg-amber-500',
                            default => 'bg-rose-500',
                        };

                        $inisial = collect(explode(' ', trim($r['nama'] ?? 'K')))
                            ->filter()
                            ->take(2)
                            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                            ->implode('');

                        $searchKey = mb_strtolower(($r['nama'] ?? '') . ' ' . ($r['satker_kode'] ?? '') . ' ' . ($r['jabatan'] ?? ''));
                    @endphp
                    <tr class="perf-row hover:bg-slate-50/80 transition" data-search="{{ $searchKey }}" data-grade="{{ $gradeCode }}">
                        <td class="py-3.5 px-3 font-semibold text-slate-500 tabular-nums">{{ $i + 1 }}</td>
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                                    {{ $inisial }}
                                </div>
                                <div class="font-semibold text-slate-800 whitespace-nowrap">{{ $r['nama'] }}</div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3">
                            <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $r['satker_kode'] }}</span>
                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $r['jabatan'] }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-center font-bold text-slate-700 tabular-nums">{{ $r['total'] }}</td>
                        <td class="py-3.5 px-3 text-center font-bold text-emerald-600 tabular-nums">{{ $r['done_ontime'] }}</td>
                        <td class="py-3.5 px-3 text-center font-bold {{ ($r['overdue'] ?? 0) > 0 ? 'text-rose-600' : 'text-slate-400' }} tabular-nums">{{ $r['overdue'] }}</td>
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, (int) $r['avg_prog'])) }}%"></div>
                                </div>
                                <span class="font-semibold text-slate-700 tabular-nums w-9 text-right">{{ $r['avg_prog'] }}%</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-center font-extrabold text-slate-900 text-sm tabular-nums">{{ $r['score'] }}</td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $gradeClass }}">
                                {{ $r['predikat'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-10 text-center text-slate-400 text-xs">Belum ada data kinerja karyawan untuk ditampilkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Keterangan skala predikat --}}
    <div class="pt-3 border-t border-slate-100 flex flex-wrap items-center gap-3 text-[11px] text-slate-500">
        <span class="font-semibold text-slate-600">Skala Predikat:</span>
        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-medium">A (85 - 100) Sangat Baik</span>
        <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 font-medium">B (70 - 84) Baik</span>
        <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 font-medium">C (55 - 69) Cukup</span>
        <span class="px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 font-medium">D (&lt; 55) Perlu Pembinaan</span>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const performanceReportData = @json($performanceRows);

    // Filter baris tabel berdasarkan pencarian nama/unit dan predikat
    function filterPerformanceRows() {
        const keyword = (document.getElementById('perfSearchInput')?.value || '').trim().toLowerCase();
        const grade   = document.getElementById('perfGradeFilter')?.value || '';

        document.querySelectorAll('#perfTableBody .perf-row').forEach((row) => {
            const matchText  = !keyword || (row.dataset.search || '').includes(keyword);
            const matchGrade = !grade || row.dataset.grade === grade;
            row.classList.toggle('hidden', !(matchText && matchGrade));
        });
    }

    // Pembuatan dan pengunduhan dokumen laporan kinerja dalam format PDF
    function downloadLaporanKinerjaPdf() {
        if (!window.jspdf || !window.jspdf.jsPDF) {
            alert('Pustaka PDF belum siap. Pastikan koneksi internet aktif lalu muat ulang halaman.');
            return;
        }

        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });
        const tanggalCetak = new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric',
        }).format(new Date());

        // Kop dokumen laporan
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(14);
        doc.text('UNIVERSITAS DARMA PERSADA', 14, 15);
        doc.setFontSize(11);
        doc.text('LAPORAN REKAPITULASI MONITORING KINERJA KARYAWAN (SIMONTU)', 14, 21);

        doc.setFont('helvetica', 'normal');
        doc.setFontSize(9);
        doc.text('Tanggal Cetak: ' + tanggalCetak + ' | Rumus Penilaian: 60% Rata-rata Progres + 40% Ketepatan Waktu', 14, 27);

        const bodyRows = (performanceReportData || []).map((r, idx) => [
            idx + 1,
            r.nama || '-',
            (r.satker_kode || '-') + ' - ' + (r.jabatan || '-'),
            r.total ?? 0,
            r.done_ontime ?? 0,
            r.overdue ?? 0,
            (r.avg_prog ?? 0) + '%',
            r.score ?? 0,
            r.predikat || '-',
        ]);

        doc.autoTable({
            startY: 32,
            head: [['No', 'Nama Karyawan', 'Unit & Jabatan', 'Total', 'Tepat Waktu', 'Terlambat', 'Progres', 'Skor', 'Predikat']],
            body: bodyRows,
            theme: 'grid',
            headStyles: { fillColor: [30, 58, 138], textColor: 255, fontSize: 9 },
            bodyStyles: { fontSize: 8.5, textColor: 30 },
            columnStyles: {
                0: { halign: 'center', cellWidth: 10 },
                3: { halign: 'center', cellWidth: 16 },
                4: { halign: 'center', cellWidth: 24 },
                5: { halign: 'center', cellWidth: 22 },
                6: { halign: 'center', cellWidth: 20 },
                7: { halign: 'center', cellWidth: 16 },
            },
        });

        doc.save('Laporan_Kinerja_SIMONTU_UNSADA.pdf');
    }
</script>
@endpush