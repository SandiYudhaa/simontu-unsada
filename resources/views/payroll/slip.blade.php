<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji {{ $payroll->nama_karyawan }} ({{ $payroll->periode_label }}) - UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f1f5f9;
            color: #0f172a;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .slip-sheet {
                box-shadow: none !important;
                border: 1px solid #cbd5e1 !important;
                border-radius: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
            }
        }
    </style>
</head>
@php
    $rp = fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');
    $tglCetak = ($payroll->finalized_at ?? now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $tglCetakLabel = $tglCetak->format('d') . ' ' . ($bulanIndo[(int) $tglCetak->month] ?? $tglCetak->format('F')) . ' ' . $tglCetak->format('Y');
    $rekeningLabel = trim(($payroll->nama_bank ? $payroll->nama_bank . ' ' : '') . ($payroll->nomor_rekening ?: ''));
@endphp
<body class="py-5 px-3 sm:px-6">

    {{-- Bar Aksi (Disembunyikan saat cetak) --}}
    <div class="no-print max-w-[210mm] mx-auto mb-4 flex flex-wrap items-center justify-between gap-2.5">
        <a href="{{ route('payroll.index', ['periode' => $payroll->periode]) }}"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            <span>Kembali ke Payroll</span>
        </a>

        <button type="button" onclick="window.print()"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak atau Simpan PDF (A4)</span>
        </button>
    </div>

    {{-- Lembar Slip Gaji A4 Resmi UNSADA --}}
    <div class="slip-sheet max-w-[210mm] mx-auto bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        {{-- Kop Surat Universitas Darma Persada --}}
        <div class="px-6 sm:px-8 py-5 border-b-2 border-[#0f2547] flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 min-w-0">
                <img
                    src="{{ asset('images/logo-unsada.png') }}?v=2"
                    onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                    alt="Logo UNSADA"
                    class="w-14 h-14 object-contain shrink-0"
                >
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-[#1b3b6f]">Universitas Darma Persada</div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">SLIP GAJI KARYAWAN</h1>
                    <p class="text-[11px] text-slate-500 mt-0.5">Jl. Taman Malaka Selatan, Pondok Kelapa, Jakarta Timur 13450</p>
                </div>
            </div>
            <div class="text-right shrink-0">
                <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">Periode Pembayaran</div>
                <div class="text-sm sm:text-base font-extrabold text-[#0f2547]">{{ $payroll->periode_label }}</div>
                <div class="mt-1 inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $payroll->isFinal() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                    {{ $payroll->isFinal() ? 'RESMI' : 'DRAFT' }}
                </div>
            </div>
        </div>

        {{-- Identitas Karyawan --}}
        <div class="px-6 sm:px-8 py-4 bg-slate-50/70 border-b border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-2 text-xs">
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">Nama Karyawan</span>
                <span class="font-bold text-slate-900 text-right">{{ $payroll->nama_karyawan }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">NIP / NIK</span>
                <span class="font-semibold text-slate-800 text-right tabular-nums">{{ $payroll->nip ?: '-' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">Unit Kerja</span>
                <span class="font-semibold text-slate-800 text-right">{{ $payroll->unit_kerja ?: '-' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">Jabatan</span>
                <span class="font-semibold text-slate-800 text-right">{{ $payroll->jabatan ?: '-' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">Rekening Transfer</span>
                <span class="font-semibold text-slate-800 text-right tabular-nums">{{ $rekeningLabel !== '' ? $rekeningLabel : '-' }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-slate-500">Rekap Absensi</span>
                <span class="font-semibold text-slate-800 text-right tabular-nums">
                    Hadir {{ $payroll->hari_hadir }}, Telat {{ $payroll->hari_terlambat }}, Alpa {{ $payroll->hari_alpa }}
                </span>
            </div>
        </div>

        {{-- Rincian Pendapatan (Income) dan Potongan (Deductions) --}}
        <div class="px-6 sm:px-8 py-5 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
            {{-- Kolom Pendapatan --}}
            <div class="rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-4 py-2.5 bg-[#0f2547] text-white font-bold uppercase tracking-wider text-[11px]">
                        Pendapatan (Income)
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">1. Basic (Gaji Pokok)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->gaji_pokok) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">2. Lunch (Tunj. Makan)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->tunj_makan) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">3. Structural (Tunj. Jabatan)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->tunj_jabatan) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">4. Functional (Tunj. Fungsional)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->tunj_fungsional) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">5. Others (Tunj. Khusus)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->tunj_khusus) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-start justify-between gap-2">
                            <div>
                                <div class="text-slate-700">6. Transport (Transpor)</div>
                                <div class="text-[10.5px] text-slate-400 tabular-nums">{{ $payroll->transport_hari }} hari &times; {{ $rp($payroll->transport_tarif) }}</div>
                            </div>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->transport_total) }}</span>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 bg-[#eef3fa] border-t border-[#d6e2f2] flex items-center justify-between font-bold text-[#0f2547]">
                    <span>TOTAL PENDAPATAN</span>
                    <span class="tabular-nums">{{ $rp($payroll->total_pendapatan) }}</span>
                </div>
            </div>

            {{-- Kolom Potongan --}}
            <div class="rounded-xl border border-slate-200 overflow-hidden flex flex-col justify-between">
                <div>
                    <div class="px-4 py-2.5 bg-slate-800 text-white font-bold uppercase tracking-wider text-[11px]">
                        Potongan (Deductions)
                    </div>
                    <div class="divide-y divide-slate-100">
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">1. Univ. (Unsada)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_unsada) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">2. Co-op (Kopkar MDP)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_kopkar) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-start justify-between gap-2">
                            <div>
                                <div class="text-slate-700">3. Attendance (Kehadiran)</div>
                                <div class="text-[10.5px] text-slate-400 tabular-nums">Terlambat {{ $payroll->hari_terlambat }} hari, Alpa {{ $payroll->hari_alpa }} hari</div>
                            </div>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_kehadiran) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">4. Social Security Agency (BPJS)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_bpjs) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">5. Mosque (Masjid)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_masjid) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">6. Charities (Dana Sosial)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_dana_sosial) }}</span>
                        </div>
                        <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-slate-700">7. Others (Lain-lain)</span>
                            <span class="font-semibold text-slate-900 tabular-nums">{{ $rp($payroll->pot_lain_lain) }}</span>
                        </div>
                    </div>
                </div>
                <div class="px-4 py-3 bg-rose-50 border-t border-rose-200 flex items-center justify-between font-bold text-rose-700">
                    <span>TOTAL POTONGAN</span>
                    <span class="tabular-nums">{{ $rp($payroll->total_potongan) }}</span>
                </div>
            </div>
        </div>

        {{-- Take Home Pay & Terbilang --}}
        <div class="px-6 sm:px-8 pb-5">
            <div class="rounded-2xl bg-[#0f2547] text-white px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <div class="text-[11px] font-semibold uppercase tracking-widest text-slate-300">Take Home Pay (Gaji Bersih Diterima)</div>
                    <div class="text-[11px] text-slate-200 italic mt-0.5">Terbilang: {{ $terbilang }}</div>
                </div>
                <div class="text-xl sm:text-2xl font-extrabold tabular-nums tracking-tight">{{ $rp($payroll->take_home_pay) }}</div>
            </div>

            @if(!empty($payroll->catatan))
                <div class="mt-3 rounded-xl bg-slate-50 border border-slate-200 px-4 py-2.5 text-[11px] text-slate-600">
                    <span class="font-bold text-slate-700">Catatan:</span> {{ $payroll->catatan }}
                </div>
            @endif
        </div>

        {{-- Tanda Tangan Resmi Biro Perencanaan dan Keuangan --}}
        <div class="px-6 sm:px-8 pt-2 pb-7 flex flex-col sm:flex-row items-start sm:items-end justify-between gap-6 text-xs">
            <div class="text-[10.5px] text-slate-400 max-w-xs leading-relaxed">
                Dokumen ini diterbitkan secara elektronik melalui Sistem Monitoring Kinerja dan Tugas (SIMONTU) Universitas Darma Persada dan berlaku sebagai bukti pembayaran gaji resmi.
            </div>
            <div class="text-center min-w-[220px] self-end">
                <div class="text-slate-600">Jakarta, {{ $tglCetakLabel }}</div>
                <div class="font-bold text-slate-800 mt-0.5">{{ $payroll->penandatangan_jabatan ?: 'Biro Perencanaan dan Keuangan' }}</div>
                <div class="h-16"></div>
                <div class="font-extrabold text-slate-900 underline underline-offset-4">{{ $payroll->penandatangan_nama ?: 'Lina Erviana, S.E.' }}</div>
            </div>
        </div>
    </div>
</body>
</html>