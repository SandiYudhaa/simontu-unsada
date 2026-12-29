<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}">
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm 14mm;
        }

        * {
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: #e2e8f0;
            color: #0f172a;
            font-size: 11px;
            line-height: 1.45;
        }

        /* Toolbar pratinjau (hilang otomatis saat dicetak / simpan PDF) */
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: #0f172a;
            color: #f8fafc;
            padding: 10px 20px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.25);
        }

        .toolbar-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .toolbar-title {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .toolbar-hint {
            font-size: 11px;
            color: #cbd5e1;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-toolbar {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
            border-radius: 8px;
            padding: 8px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }

        .btn-toolbar:active {
            transform: scale(0.98);
        }

        .btn-print {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-print:hover {
            background: #1d4ed8;
        }

        .btn-close {
            background: rgba(255, 255, 255, 0.12);
            color: #f8fafc;
        }

        .btn-close:hover {
            background: rgba(255, 255, 255, 0.22);
        }

        /* Lembar kerja A4 Landscape pada layar */
        .page-wrapper {
            padding: 20px 16px 36px;
            display: flex;
            justify-content: center;
        }

        .sheet {
            width: 100%;
            max-width: 297mm;
            min-height: 190mm;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.14);
            padding: 14mm 15mm;
        }

        /* Kop Resmi UNSADA */
        .letterhead {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding-bottom: 10px;
            border-bottom: 2.5px solid #0f172a;
            position: relative;
        }

        .letterhead::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: -5px;
            height: 1px;
            background: #64748b;
        }

        .lh-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .lh-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .lh-org {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.04em;
            color: #0f172a;
            margin: 0;
            line-height: 1.2;
        }

        .lh-app {
            font-size: 11.5px;
            font-weight: 700;
            color: #1d4ed8;
            margin: 2px 0 0;
        }

        .lh-addr {
            font-size: 9.5px;
            color: #475569;
            margin: 2px 0 0;
        }

        .lh-doc {
            text-align: right;
            flex-shrink: 0;
        }

        .lh-badge {
            display: inline-block;
            background: #eff6ff;
            color: #1e40af;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 4px 10px;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .lh-printed {
            margin-top: 5px;
            font-size: 9.5px;
            color: #64748b;
        }

        /* Judul Laporan & Metadata */
        .report-header {
            margin-top: 16px;
            margin-bottom: 12px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .report-title {
            margin: 0;
            font-size: 14.5px;
            font-weight: 800;
            color: #0f172a;
        }

        .report-subtitle {
            margin: 3px 0 0;
            font-size: 11px;
            color: #475569;
        }

        .meta-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 8px 12px;
            margin-bottom: 12px;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 8px 14px;
        }

        .meta-item {
            min-width: 0;
        }

        .meta-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .meta-value {
            font-size: 10.5px;
            font-weight: 600;
            color: #0f172a;
            margin-top: 1px;
            word-break: break-word;
        }

        /* Kartu Ringkasan KPI */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 8px;
            margin-bottom: 14px;
        }

        .kpi-card {
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 7px 10px;
            text-align: center;
        }

        .kpi-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
        }

        .kpi-num {
            font-size: 16px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            margin-top: 2px;
            line-height: 1.15;
        }

        .kpi-total   { background: #f8fafc; border-color: #cbd5e1; }
        .kpi-total .kpi-num { color: #0f172a; }
        .kpi-hadir   { background: #ecfdf5; border-color: #a7f3d0; }
        .kpi-hadir .kpi-num { color: #047857; }
        .kpi-telat   { background: #fffbeb; border-color: #fde68a; }
        .kpi-telat .kpi-num { color: #b45309; }
        .kpi-izin    { background: #eff6ff; border-color: #bfdbfe; }
        .kpi-izin .kpi-num { color: #1d4ed8; }
        .kpi-sakit   { background: #f5f3ff; border-color: #ddd6fe; }
        .kpi-sakit .kpi-num { color: #6d28d9; }
        .kpi-alpa    { background: #fff1f2; border-color: #fecdd3; }
        .kpi-alpa .kpi-num { color: #be123c; }

        /* Info Hari Libur / WFA khusus mode harian */
        .notice-strip {
            margin-bottom: 12px;
            padding: 7px 12px;
            border-radius: 6px;
            background: #fffbeb;
            border: 1px solid #fcd34d;
            color: #78350f;
            font-size: 10.5px;
            font-weight: 600;
        }

        /* Tabel Data */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table.rekap-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        table.rekap-table thead {
            display: table-header-group;
        }

        table.rekap-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        table.rekap-table th {
            background: #1e293b;
            color: #ffffff;
            font-weight: 700;
            text-align: left;
            padding: 7px 8px;
            border: 1px solid #1e293b;
            font-size: 9.5px;
            letter-spacing: 0.02em;
            vertical-align: middle;
        }

        table.rekap-table th.center,
        table.rekap-table td.center {
            text-align: center;
        }

        table.rekap-table th.right,
        table.rekap-table td.right {
            text-align: right;
        }

        table.rekap-table td {
            padding: 6px 8px;
            border: 1px solid #cbd5e1;
            vertical-align: middle;
            color: #1e293b;
        }

        table.rekap-table tbody tr:nth-child(even) td {
            background: #f8fafc;
        }

        table.rekap-table tfoot td {
            background: #eef2ff;
            border: 1px solid #94a3b8;
            font-weight: 700;
            color: #0f172a;
            padding: 7px 8px;
        }

        .total-label-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            text-align: justify;
        }

        .total-label-count {
            font-weight: 600;
            color: #334155;
        }

        .num {
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }

        .emp-name {
            font-weight: 700;
            color: #0f172a;
        }

        .emp-sub {
            font-size: 9px;
            color: #64748b;
            margin-top: 1px;
        }

        /* Badge Status tanpa titik */
        .pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 700;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .pill-hadir   { background: #dcfce7; color: #166534; border-color: #bbf7d0; }
        .pill-telat   { background: #fef3c7; color: #92400e; border-color: #fde68a; }
        .pill-izin    { background: #dbeafe; color: #1e40af; border-color: #bfdbfe; }
        .pill-sakit   { background: #ede9fe; color: #5b21b6; border-color: #ddd6fe; }
        .pill-alpa    { background: #ffe4e6; color: #9f1239; border-color: #fecdd3; }
        .pill-netral  { background: #f1f5f9; color: #475569; border-color: #cbd5e1; }

        .pct-good { color: #047857; font-weight: 700; }
        .pct-mid  { color: #b45309; font-weight: 700; }
        .pct-low  { color: #be123c; font-weight: 700; }

        .empty-state {
            text-align: center;
            padding: 24px 12px;
            color: #64748b;
            font-style: italic;
        }

        /* Footer & Area Tanda Tangan */
        .doc-footer {
            margin-top: 18px;
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .footer-note {
            font-size: 9px;
            color: #64748b;
            max-width: 60%;
            line-height: 1.55;
            text-align: justify;
        }

        .signature-box {
            text-align: center;
            min-width: 210px;
            font-size: 10.5px;
            color: #0f172a;
        }

        .sig-space {
            height: 54px;
        }

        .sig-name {
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .sig-role {
            font-size: 9.5px;
            color: #475569;
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .sheet {
                padding: 16px;
            }
            .meta-box {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .kpi-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media print {
            body {
                background: #ffffff;
            }
            .print-toolbar {
                display: none !important;
            }
            .page-wrapper {
                padding: 0;
                display: block;
            }
            .sheet {
                max-width: none;
                min-height: auto;
                box-shadow: none;
                border-radius: 0;
                padding: 0;
            }
            .table-wrap {
                overflow: visible;
            }
        }
    </style>
</head>
<body>
    {{-- Bilah aksi pratinjau layar (otomatis tersembunyi saat dicetak ke PDF) --}}
    <div class="print-toolbar">
        <div class="toolbar-info">
            <div class="toolbar-title">{{ $judulLaporan }} ({{ $periodeLabel }})</div>
            <div class="toolbar-hint">Klik tombol Simpan PDF / Cetak di kanan, lalu pilih "Simpan sebagai PDF" (A4 Landscape).</div>
        </div>
        <div class="toolbar-actions">
            <button type="button" onclick="window.print()" class="btn-toolbar btn-print">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5z"/></svg>
                <span>Simpan PDF / Cetak</span>
            </button>
            <button type="button" onclick="window.close()" class="btn-toolbar btn-close">Tutup</button>
        </div>
    </div>

    <div class="page-wrapper">
        <main class="sheet">
            {{-- Kop Surat Resmi Universitas Darma Persada --}}
            <header class="letterhead">
                <div class="lh-brand">
                    <img
                        src="{{ asset('images/logo-unsada.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                        alt="Logo UNSADA"
                        class="lh-logo"
                    >
                    <div>
                        <h1 class="lh-org">UNIVERSITAS DARMA PERSADA</h1>
                        <div class="lh-app">Sistem Monitoring Kinerja dan Tugas (SIMONTU)</div>
                        <div class="lh-addr">Jl. Taman Malaka Selatan, Pondok Kelapa, Duren Sawit, Jakarta Timur 13450</div>
                    </div>
                </div>
                <div class="lh-doc">
                    <span class="lh-badge">Rekapitulasi Absensi</span>
                    <div class="lh-printed">Dicetak: {{ $printedDateIndo }}, {{ $printedTimeIndo }}</div>
                </div>
            </header>

            {{-- Judul Laporan --}}
            <div class="report-header">
                <div>
                    <h2 class="report-title">{{ $judulLaporan }}</h2>
                    <p class="report-subtitle">
                        Periode: <strong>{{ $periodeLabel }}</strong>
                        &nbsp;|&nbsp;
                        Jam Kerja Standar: {{ substr($setting->jam_masuk, 0, 5) }} - {{ substr($setting->jam_pulang, 0, 5) }} WIB
                        (Toleransi {{ $setting->toleransi_menit }} menit)
                    </p>
                </div>
            </div>

            {{-- Metadata Filter atau Identitas Pegawai --}}
            @if($reportType === 'detail_log' && $targetUser)
                <section class="meta-box">
                    <div class="meta-item">
                        <div class="meta-label">Nama Pegawai</div>
                        <div class="meta-value">{{ $targetUser->nama }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">NIP / NIDN</div>
                        <div class="meta-value num">
                            {{ $targetUser->karyawan?->nip ?: 'Belum diisi' }}
                            @if($targetUser->karyawan?->nidn)
                                / {{ $targetUser->karyawan->nidn }}
                            @endif
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Unit Kerja</div>
                        <div class="meta-value">{{ $targetUnitName }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Jabatan / Filter Status</div>
                        <div class="meta-value">
                            {{ $targetUser->karyawan?->jabatan ?: 'Staf Unit Kerja' }}
                            ({{ $statusFilter !== '' ? $statusFilter : 'Semua Status' }})
                        </div>
                    </div>
                </section>
            @else
                <section class="meta-box">
                    <div class="meta-item">
                        <div class="meta-label">Periode Laporan</div>
                        <div class="meta-value">{{ $periodeLabel }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Unit Kerja / Satker</div>
                        <div class="meta-value">{{ $satkerLabel }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Filter Status</div>
                        <div class="meta-value">{{ $statusFilter !== '' ? $statusFilter : 'Semua Status' }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Pencarian / Dicetak Oleh</div>
                        <div class="meta-value">{{ $search !== '' ? 'Kata kunci: ' . $search : $printedBy }}</div>
                    </div>
                </section>
            @endif

            {{-- Ringkasan Statistik --}}
            <section class="kpi-grid">
                <div class="kpi-card kpi-total">
                    <div class="kpi-label">{{ $reportType === 'detail_log' ? 'Total Catatan' : 'Total Pegawai' }}</div>
                    <div class="kpi-num">{{ $stats['total'] }}</div>
                </div>
                <div class="kpi-card kpi-hadir">
                    <div class="kpi-label">Hadir</div>
                    <div class="kpi-num">{{ $stats['hadir'] }}</div>
                </div>
                <div class="kpi-card kpi-telat">
                    <div class="kpi-label">Terlambat</div>
                    <div class="kpi-num">{{ $stats['terlambat'] }}</div>
                </div>
                <div class="kpi-card kpi-izin">
                    <div class="kpi-label">Izin</div>
                    <div class="kpi-num">{{ $stats['izin'] }}</div>
                </div>
                <div class="kpi-card kpi-sakit">
                    <div class="kpi-label">Sakit</div>
                    <div class="kpi-num">{{ $stats['sakit'] }}</div>
                </div>
                <div class="kpi-card kpi-alpa">
                    <div class="kpi-label">Alpa</div>
                    <div class="kpi-num">{{ $stats['alpa'] }}</div>
                </div>
            </section>

            @if($holidayInfo)
                <div class="notice-strip">
                    Catatan Tanggal ({{ $holidayInfo->jenis === 'Libur' ? 'Hari Libur' : 'Jadwal WFA' }}): {{ $holidayInfo->keterangan }}
                </div>
            @endif

            {{-- Tabel Utama Sesuai Jenis Laporan --}}
            <div class="table-wrap">
                @if($reportType === 'employee_summary')
                    {{-- Opsi A: Ringkasan per Karyawan (Bulanan & Tahunan) --}}
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 34px;">No</th>
                                <th style="width: 120px;">NIP / NIDN</th>
                                <th>Nama Pegawai</th>
                                <th>Unit Kerja</th>
                                <th class="center" style="width: 58px;">Hadir</th>
                                <th class="center" style="width: 72px;">Terlambat</th>
                                <th class="center" style="width: 52px;">Izin</th>
                                <th class="center" style="width: 54px;">Sakit</th>
                                <th class="center" style="width: 54px;">Alpa</th>
                                <th class="center" style="width: 66px;">Total</th>
                                <th class="center" style="width: 82px;">Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($summaryRows as $idx => $item)
                                @php
                                    $emp = $item['user'];
                                    $pctClass = $item['persen'] >= 85 ? 'pct-good' : ($item['persen'] >= 65 ? 'pct-mid' : 'pct-low');
                                @endphp
                                <tr>
                                    <td class="center num">{{ $idx + 1 }}</td>
                                    <td class="num">{{ $emp->karyawan?->nip ?: ($emp->karyawan?->nidn ?: '-') }}</td>
                                    <td class="emp-name">{{ $emp->nama }}</td>
                                    <td>{{ $item['unit_kerja'] }}</td>
                                    <td class="center num">{{ $item['hadir'] }}</td>
                                    <td class="center num">{{ $item['terlambat'] }}</td>
                                    <td class="center num">{{ $item['izin'] }}</td>
                                    <td class="center num">{{ $item['sakit'] }}</td>
                                    <td class="center num">{{ $item['alpa'] }}</td>
                                    <td class="center num" style="font-weight: 700;">{{ $item['total'] }}</td>
                                    <td class="center num {{ $pctClass }}">{{ number_format($item['persen'], 1) }}%</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="empty-state">Tidak ada data pegawai yang sesuai dengan filter yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($summaryRows->isNotEmpty())
                            @php
                                $grandTotal = $summaryRows->sum('total');
                                $grandPresent = $summaryRows->sum('hadir') + $summaryRows->sum('terlambat');
                                $grandPct = $grandTotal > 0 ? round(($grandPresent / $grandTotal) * 100, 1) : 0.0;
                            @endphp
                            <tfoot>
                                <tr>
                                    <td colspan="4"><div class="total-label-wrap"><span>TOTAL KESELURUHAN</span><span class="total-label-count">({{ $summaryRows->count() }} Pegawai)</span></div></td>
                                    <td class="center num">{{ $summaryRows->sum('hadir') }}</td>
                                    <td class="center num">{{ $summaryRows->sum('terlambat') }}</td>
                                    <td class="center num">{{ $summaryRows->sum('izin') }}</td>
                                    <td class="center num">{{ $summaryRows->sum('sakit') }}</td>
                                    <td class="center num">{{ $summaryRows->sum('alpa') }}</td>
                                    <td class="center num">{{ $grandTotal }}</td>
                                    <td class="center num">{{ number_format($grandPct, 1) }}%</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>

                @elseif($reportType === 'daily_recap')
                    {{-- Rekap Harian per Tanggal --}}
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 34px;">No</th>
                                <th style="width: 115px;">NIP / NIDN</th>
                                <th>Nama Pegawai</th>
                                <th>Unit Kerja</th>
                                <th class="center" style="width: 68px;">Masuk</th>
                                <th class="center" style="width: 68px;">Pulang</th>
                                <th class="center" style="width: 74px;">Durasi</th>
                                <th class="center" style="width: 80px;">Mode</th>
                                <th class="center" style="width: 84px;">Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($dailyRows as $idx => $item)
                                @php
                                    $emp = $item['user'];
                                    $rec = $item['record'];
                                    $st  = $item['status'];
                                    $pillClass = match ($st) {
                                        'Hadir'     => 'pill-hadir',
                                        'Terlambat' => 'pill-telat',
                                        'Izin'      => 'pill-izin',
                                        'Sakit'     => 'pill-sakit',
                                        'Alpa'      => 'pill-alpa',
                                        default     => 'pill-netral',
                                    };
                                @endphp
                                <tr>
                                    <td class="center num">{{ $idx + 1 }}</td>
                                    <td class="num">{{ $emp->karyawan?->nip ?: ($emp->karyawan?->nidn ?: '-') }}</td>
                                    <td class="emp-name">{{ $emp->nama }}</td>
                                    <td>{{ $item['unit_kerja'] }}</td>
                                    <td class="center num">{{ $rec && $rec->jam_masuk ? substr($rec->jam_masuk, 0, 5) : '-' }}</td>
                                    <td class="center num">{{ $rec && $rec->jam_pulang ? substr($rec->jam_pulang, 0, 5) : '-' }}</td>
                                    <td class="center num">{{ $rec && $rec->jam_masuk && $rec->jam_pulang ? $rec->durasi_kerja : '-' }}</td>
                                    <td class="center">{{ $rec ? $rec->mode_kerja : '-' }}</td>
                                    <td class="center"><span class="pill {{ $pillClass }}">{{ $st }}</span></td>
                                    <td>{{ $rec && $rec->keterangan ? $rec->keterangan : '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="empty-state">Tidak ada data presensi harian untuk filter yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($dailyRows->isNotEmpty())
                            <tfoot>
                                <tr>
                                    <td colspan="10">
                                        <div class="total-label-wrap">
                                            <span>TOTAL KESELURUHAN ({{ $dailyRows->count() }} Pegawai)</span>
                                            <span class="total-label-count">Hadir: {{ $stats['hadir'] }} | Terlambat: {{ $stats['terlambat'] }} | Izin: {{ $stats['izin'] }} | Sakit: {{ $stats['sakit'] }} | Alpa: {{ $stats['alpa'] }} | Belum Absen: {{ $stats['belum'] }}</span>
                                        </div>
                                    </td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>

                @else
                    {{-- Rincian Log per Tanggal (Absensi Saya / Detail Pegawai) --}}
                    <table class="rekap-table">
                        <thead>
                            <tr>
                                <th class="center" style="width: 34px;">No</th>
                                <th style="width: 118px;">Tanggal</th>
                                <th style="width: 72px;">Hari</th>
                                <th class="center" style="width: 72px;">Jam Masuk</th>
                                <th class="center" style="width: 72px;">Jam Pulang</th>
                                <th class="center" style="width: 80px;">Durasi</th>
                                <th class="center" style="width: 96px;">Mode Kerja</th>
                                <th class="center" style="width: 84px;">Status</th>
                                <th class="center" style="width: 84px;">Sumber</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($detailRows as $idx => $row)
                                @php
                                    $tglObj = $row->tanggal;
                                    $tglFmt = $tglObj
                                        ? $tglObj->day . ' ' . ($namaBulan[$tglObj->month] ?? $tglObj->format('M')) . ' ' . $tglObj->year
                                        : '-';
                                    $hariFmt = $tglObj ? ($namaHari[$tglObj->format('l')] ?? '') : '-';
                                    $pillClass = match ($row->status) {
                                        'Hadir'     => 'pill-hadir',
                                        'Terlambat' => 'pill-telat',
                                        'Izin'      => 'pill-izin',
                                        'Sakit'     => 'pill-sakit',
                                        'Alpa'      => 'pill-alpa',
                                        default     => 'pill-netral',
                                    };
                                @endphp
                                <tr>
                                    <td class="center num">{{ $idx + 1 }}</td>
                                    <td class="num">{{ $tglFmt }}</td>
                                    <td>{{ $hariFmt }}</td>
                                    <td class="center num">{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-' }}</td>
                                    <td class="center num">{{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '-' }}</td>
                                    <td class="center num">{{ $row->jam_masuk && $row->jam_pulang ? $row->durasi_kerja : '-' }}</td>
                                    <td class="center">{{ $row->label_lokasi_kerja ?: ($row->mode_kerja ?: '-') }}</td>
                                    <td class="center"><span class="pill {{ $pillClass }}">{{ $row->status }}</span></td>
                                    <td class="center">{{ $row->sumber_absen === 'publik' ? 'Link Presensi' : 'Dashboard' }}</td>
                                    <td>{{ $row->keterangan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="empty-state">Belum ada catatan absensi pada periode yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endif
            </div>

            {{-- Catatan Kaki & Pengesahan --}}
            <footer class="doc-footer">
                <div class="footer-note">
                    <strong>Catatan:</strong><br>
                    Dokumen ini dihasilkan secara otomatis melalui Sistem Monitoring Kinerja dan Tugas (SIMONTU) Universitas Darma Persada pada {{ $printedDateIndo }} pukul {{ $printedTimeIndo }}.
                </div>
                <div class="signature-box">
                    <div>Jakarta, {{ $printedDateIndo }}</div>
                    <div>Mengetahui,</div>
                    <div class="sig-space"></div>
                    <div class="sig-name">{{ $printedBy }}</div>
                    <div class="sig-role">{{ $printedRole }}</div>
                </div>
            </footer>
        </main>
    </div>
</body>
</html>