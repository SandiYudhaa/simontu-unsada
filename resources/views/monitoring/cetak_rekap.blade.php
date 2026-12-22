{{-- Templat pratinjau cetak PDF untuk rekap poin kinerja staff dan rincian tugas per periode --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Poin Kinerja &amp; Tugas — {{ $periodeLabel }} | SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Gaya CSS khusus untuk penyesuaian tampilan dan responsivitas --}}
    <style>
        /* Pengaturan ukuran kertas dan margin halaman cetak */
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        /* Penyesuaian tata letak khusus saat halaman dicetak ke PDF */
        @media print {
            body {
                background: #ffffff !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .no-print {
                display: none !important;
            }
            .page-break {
                page-break-before: always;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Menyiapkan variabel $fmtPoin untuk kebutuhan tampilan
    $fmtPoin = fn ($v) => rtrim(rtrim(number_format((float) $v, 1, '.', ''), '0'), '.');
    // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
    $rowsCol = collect($performanceRows);
    // Menyaring data yang berstatus aktif
    $aktifCol = $rowsCol->filter(fn ($r) => !empty($r['has_activity']));
    // Menghitung nilai persentase atau rata-rata indikator kinerja
    $rataPoin = $aktifCol->count() > 0 ? round($aktifCol->avg('total_poin'), 1) : 0;
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalTugasPeriode = $taskRows->count();
    // Menyiapkan variabel $selesaiPeriode untuk kebutuhan tampilan
    $selesaiPeriode = $taskRows->where('status', 'Selesai')->count();
    // Menyiapkan variabel $tanggalCetak untuk kebutuhan tampilan
    $tanggalCetak = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';
    // Menyiapkan variabel $tanggalTtd untuk kebutuhan tampilan
    $tanggalTtd = now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
@endphp

<div class="no-print sticky top-0 z-20 bg-slate-900 text-white px-4 py-3 shadow-md">
    <div class="max-w-6xl mx-auto flex flex-wrap items-center justify-between gap-3">
        <div class="text-xs sm:text-sm font-semibold">
            Pratinjau Cetak PDF | Periode {{ $periodeLabel }} ({{ $unitLabel }})
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold shadow-sm transition">
                Cetak / Simpan PDF
            </button>
            <button type="button" onclick="window.close()" class="px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto my-6 print:my-0 bg-white rounded-2xl print:rounded-none shadow-sm print:shadow-none border border-slate-200 print:border-0 p-6 sm:p-8 print:p-0 space-y-6">
    <div class="flex items-center gap-4 pb-4 border-b-2 border-slate-800">
        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" class="w-14 h-14 object-contain shrink-0">
        <div class="min-w-0 flex-1">
            <div class="text-xs font-bold uppercase tracking-widest text-blue-800">Universitas Darma Persada</div>
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight">
                LAPORAN REKAPITULASI POIN KINERJA &amp; TUGAS (SIMONTU)
            </h1>
            <div class="text-xs text-slate-600 mt-0.5">
                Jl. Taman Malaka Selatan No. 8, Pondok Kelapa, Duren Sawit, Jakarta Timur 13450
            </div>
        </div>
        <div class="text-right text-xs text-slate-600 shrink-0 space-y-0.5">
            <div>Periode: <strong class="text-slate-900">{{ $periodeLabel }}</strong></div>
            <div>Unit Kerja: <strong class="text-slate-900">{{ $unitLabel }}</strong></div>
            <div>Dicetak: <span class="font-mono text-[11px]">{{ $tanggalCetak }}</span></div>
        </div>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-4 gap-3 text-xs">
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5">
            <div class="text-[10.5px] text-slate-500 font-semibold uppercase">Total Staff Dinilai</div>
            <div class="text-lg font-extrabold text-slate-900 tabular-nums mt-0.5">{{ $rowsCol->count() }} Orang</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5">
            <div class="text-[10.5px] text-slate-500 font-semibold uppercase">Rata-rata Poin Aktif</div>
            <div class="text-lg font-extrabold text-blue-700 tabular-nums mt-0.5">{{ $fmtPoin($rataPoin) }} Poin</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5">
            <div class="text-[10.5px] text-slate-500 font-semibold uppercase">Total Tugas Periode</div>
            <div class="text-lg font-extrabold text-slate-900 tabular-nums mt-0.5">{{ $totalTugasPeriode }} Tugas</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5">
            <div class="text-[10.5px] text-slate-500 font-semibold uppercase">Tugas Selesai</div>
            <div class="text-lg font-extrabold text-emerald-700 tabular-nums mt-0.5">{{ $selesaiPeriode }} / {{ $totalTugasPeriode }}</div>
        </div>
    </div>

    <div class="space-y-2">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">1. Rekapitulasi Poin Kinerja Staff</h2>
            <span class="text-[10.5px] text-slate-500">
                Poin Tugas: 100% tepat waktu, 50% selesai telat, -5 menunggak (dibagi rata Multi-PIC) | Absensi: Hadir +2, Telat +1, Alpa -3
            </span>
        </div>

        {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
        <table class="w-full text-left border-collapse text-[11px] border border-slate-300">
            {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
            <thead>
                <tr class="bg-blue-900 text-white uppercase text-[10px] tracking-wider">
                    <th class="py-2 px-2 border border-blue-800 text-center w-9">No</th>
                    <th class="py-2 px-2.5 border border-blue-800">Nama Staff</th>
                    <th class="py-2 px-2.5 border border-blue-800">Unit &amp; Jabatan</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Tugas</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Tepat / Telat</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Hadir / Alpa</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Poin Tugas</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Poin Absen</th>
                    <th class="py-2 px-2 border border-blue-800 text-center">Total Poin</th>
                    <th class="py-2 px-2.5 border border-blue-800 text-center">Predikat</th>
                </tr>
            </thead>
            {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
            <tbody>
                {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                @forelse($performanceRows as $idx => $r)
                    {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                    @php
                        // Menyiapkan variabel $ptTugas untuk kebutuhan tampilan
                        $ptTugas = (float) ($r['poin_tugas'] ?? 0);
                        // Menyiapkan variabel $ptAbsen untuk kebutuhan tampilan
                        $ptAbsen = (float) ($r['poin_absensi'] ?? 0);
                        // Menghitung total keseluruhan data untuk kartu ringkasan
                        $ptTotal = (float) ($r['total_poin'] ?? 0);
                    @endphp
                    <tr class="{{ $idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold tabular-nums">{{ $idx + 1 }}</td>
                        <td class="py-1.5 px-2.5 border border-slate-200 font-semibold text-slate-900">{{ $r['nama'] }}</td>
                        <td class="py-1.5 px-2.5 border border-slate-200 text-slate-600">{{ $r['satker_kode'] }} | {{ $r['jabatan'] }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center tabular-nums">{{ $r['total'] }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center tabular-nums">{{ $r['done_ontime'] }} / {{ $r['overdue'] }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center tabular-nums">{{ $r['hadir_tepat'] }} / {{ $r['alpa'] }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold tabular-nums">{{ $ptTugas > 0 ? '+' : '' }}{{ $fmtPoin($ptTugas) }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold tabular-nums">{{ $ptAbsen > 0 ? '+' : '' }}{{ $fmtPoin($ptAbsen) }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-extrabold text-blue-800 tabular-nums">{{ $fmtPoin($ptTotal) }} pt</td>
                        <td class="py-1.5 px-2.5 border border-slate-200 text-center font-semibold">{{ $r['predikat'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="py-6 text-center text-slate-400 border border-slate-200">Belum ada data kinerja staff pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="space-y-2 pt-2">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">2. Rincian Daftar Tugas &amp; Poin ({{ $periodeLabel }})</h2>

        {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
        <table class="w-full text-left border-collapse text-[11px] border border-slate-300">
            {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
            <thead>
                <tr class="bg-slate-800 text-white uppercase text-[10px] tracking-wider">
                    <th class="py-2 px-2 border border-slate-700 text-center w-9">No</th>
                    <th class="py-2 px-2 border border-slate-700 whitespace-nowrap">Kode Tiket</th>
                    <th class="py-2 px-2.5 border border-slate-700">Judul Tugas &amp; Kategori</th>
                    <th class="py-2 px-2 border border-slate-700 text-center">Unit</th>
                    <th class="py-2 px-2.5 border border-slate-700">PIC Penanggung Jawab</th>
                    <th class="py-2 px-2 border border-slate-700 text-center">Poin Total</th>
                    <th class="py-2 px-2 border border-slate-700 text-center">Poin / PIC</th>
                    <th class="py-2 px-2 border border-slate-700 text-center whitespace-nowrap">Deadline</th>
                    <th class="py-2 px-2 border border-slate-700 text-center">Status</th>
                </tr>
            </thead>
            {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
            <tbody>
                {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                @forelse($taskRows as $idx => $t)
                    <tr class="{{ $idx % 2 === 1 ? 'bg-slate-50/70' : 'bg-white' }}">
                        <td class="py-1.5 px-2 border border-slate-200 text-center tabular-nums">{{ $idx + 1 }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 font-mono text-[10.5px] whitespace-nowrap">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</td>
                        <td class="py-1.5 px-2.5 border border-slate-200">
                            <div class="font-semibold text-slate-900">{{ $t->judul }}</div>
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            <div class="text-[10px] text-slate-500">{{ $t->jenis }}@if($t->sub_kategori) | {{ $t->sub_kategori }}@endif</div>
                        </td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold">{{ $t->targetSatker->kode_satker ?? '-' }}</td>
                        <td class="py-1.5 px-2.5 border border-slate-200">{{ $t->pic_names }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-bold tabular-nums">{{ (int) ($t->poin ?? 10) }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold text-blue-800 tabular-nums">{{ $fmtPoin($t->poin_per_pic) }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-mono text-[10.5px] whitespace-nowrap">{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}</td>
                        <td class="py-1.5 px-2 border border-slate-200 text-center font-semibold whitespace-nowrap">{{ $t->status }} ({{ $t->progres }}%)</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="py-6 text-center text-slate-400 border border-slate-200">Belum ada tugas tercatat pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-2 gap-8 pt-6 text-xs">
        <div class="text-slate-500">
            <div>Dicetak melalui sistem <strong class="text-slate-800">SIMONTU UNSADA</strong></div>
            <div>Oleh: {{ $user->nama }} ({{ $user->role_name }})</div>
        </div>
        <div class="text-center max-w-[240px] ml-auto">
            <div>Jakarta, {{ $tanggalTtd }}</div>
            <div class="font-semibold text-slate-800 mt-0.5">Mengetahui, Pimpinan / Kepala Unit</div>
            <div class="h-16"></div>
            <div class="border-b border-slate-800 pb-0.5 font-bold text-slate-900">{{ $user->isKepala() || $user->isAdmin() ? $user->nama : '........................................' }}</div>
            <div class="text-[10.5px] text-slate-500 mt-0.5">{{ $user->karyawan->jabatan ?? 'Kepala Unit Kerja' }}</div>
        </div>
    </div>
</div>
</body>
</html>