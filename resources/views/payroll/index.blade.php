@extends('layouts.app')

@section('page_title', $isAdmin ? 'Payroll Karyawan' : 'Slip Gaji Saya')

@section('content')
@php
    $rp = fn ($v) => 'Rp ' . number_format((int) $v, 0, ',', '.');
    $periodeCarbon = \Carbon\Carbon::createFromFormat('Y-m', $periode, 'Asia/Jakarta');
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $periodeLabel = ($bulanIndo[(int) $periodeCarbon->month] ?? $periodeCarbon->format('F')) . ' ' . $periodeCarbon->year;
@endphp

<div class="space-y-5">
    {{-- Header Kontrol & Tab Navigasi --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-5 space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
            <div class="min-w-0">
                <h2 class="font-display text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    {{ $isAdmin ? 'Payroll dan Slip Gaji Karyawan' : 'Slip Gaji Saya' }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $isAdmin
                        ? 'Kelola master komponen gaji, generate payroll bulanan terintegrasi absensi, dan cetak slip gaji resmi UNSADA.'
                        : 'Daftar slip gaji resmi Anda yang telah difinalisasi oleh Biro Perencanaan dan Keuangan.' }}
                </p>
            </div>

            @if($isAdmin)
                <div class="grid grid-cols-3 sm:inline-flex items-center gap-1 bg-slate-100/90 p-1 rounded-xl border border-slate-200/70 w-full sm:w-auto shrink-0">
                    <a href="{{ route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode]) }}"
                       class="text-center px-2 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold whitespace-nowrap transition {{ $tab === 'bulanan' ? 'bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                        <span class="sm:hidden">Bulanan</span>
                        <span class="hidden sm:inline">Payroll Bulanan</span>
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'master', 'periode' => $periode]) }}"
                       class="text-center px-2 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold whitespace-nowrap transition {{ $tab === 'master' ? 'bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                        Master Gaji
                    </a>
                    <a href="{{ route('payroll.index', ['tab' => 'saya', 'periode' => $periode]) }}"
                       class="text-center px-2 sm:px-3.5 py-2 rounded-lg text-[11px] sm:text-xs font-semibold whitespace-nowrap transition {{ $tab === 'saya' ? 'bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900 hover:bg-white' }}">
                        <span class="sm:hidden">Slip Saya</span>
                        <span class="hidden sm:inline">Slip Gaji Saya</span>
                    </a>
                </div>
            @endif
        </div>

        @if($isAdmin && $tab === 'bulanan')
            <div class="pt-3 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-2.5 sm:gap-3">
                <form method="GET" action="{{ route('payroll.index') }}" class="flex items-center gap-2.5 w-full md:w-auto">
                    <input type="hidden" name="tab" value="bulanan">
                    <label for="periodeSelect" class="text-xs font-semibold text-slate-600 shrink-0">Periode</label>
                    <input id="periodeSelect" type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()"
                           class="flex-1 md:flex-none md:w-48 rounded-xl border border-slate-200 bg-slate-50 focus:bg-white px-3.5 py-2 text-xs font-semibold text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                </form>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full md:w-auto">
                    <form method="POST" action="{{ route('payroll.generate') }}" class="w-full sm:w-auto" onsubmit="return confirm('Generate payroll periode {{ $periodeLabel }} dari Master Gaji dan data Absensi bulan tersebut? Slip berstatus Final tidak akan ditimpa.')">
                        @csrf
                        <input type="hidden" name="periode" value="{{ $periode }}">
                        <input type="hidden" name="overwrite_draft" value="1">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 sm:py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm transition">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Generate Payroll {{ $periodeLabel }}</span>
                        </button>
                    </form>

                    @if($summary['jumlah_draft'] > 0)
                        <form method="POST" action="{{ route('payroll.finalizeAll') }}" class="w-full sm:w-auto" onsubmit="return confirm('Finalisasi seluruh {{ $summary['jumlah_draft'] }} slip gaji Draft pada periode {{ $periodeLabel }} agar dapat dilihat oleh karyawan?')">
                            @csrf
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Finalisasi Semua ({{ $summary['jumlah_draft'] }})</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>

    {{-- TAB 1: PAYROLL BULANAN (ADMIN) --}}
    @if($isAdmin && $tab === 'bulanan')
        {{-- Ringkasan KPI Periode --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div id="payKpiHeader" class="px-4 sm:px-6 py-3.5 border-b border-slate-100 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Ringkasan Payroll {{ $periodeLabel }}</h3>
                </div>
                <button type="button" onclick="togglePaySection('pay_kpi')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0">
                    <span data-pay-label="pay_kpi">Sembunyikan</span>
                    <svg data-pay-icon="pay_kpi" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                </button>
            </div>
            <div id="paySection_pay_kpi" class="p-4 sm:p-5 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-3.5 sm:p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Total Slip</div>
                    <div class="mt-1 text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums">{{ $summary['jumlah_slip'] }}</div>
                    <div class="mt-1 text-[11px] text-slate-500">Final: {{ $summary['jumlah_final'] }} · Draft: {{ $summary['jumlah_draft'] }}</div>
                </div>
                <div class="rounded-xl border border-[#d6e2f2] bg-[#eef3fa]/60 p-3.5 sm:p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-[#1b3b6f]">Total Pendapatan</div>
                    <div class="mt-1 text-base sm:text-lg font-extrabold text-slate-900 tabular-nums break-words">{{ $rp($summary['total_pendapatan']) }}</div>
                    <div class="mt-1 text-[11px] text-slate-500">Gaji pokok, tunjangan, transpor</div>
                </div>
                <div class="rounded-xl border border-rose-200/80 bg-rose-50/50 p-3.5 sm:p-4">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-rose-700">Total Potongan</div>
                    <div class="mt-1 text-base sm:text-lg font-extrabold text-rose-700 tabular-nums break-words">{{ $rp($summary['total_potongan']) }}</div>
                    <div class="mt-1 text-[11px] text-slate-500">Kehadiran, BPJS, iuran, lainnya</div>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/50 p-3.5 sm:p-4">
                    <div class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-wide text-emerald-700">Take Home Pay</div>
                    <div class="mt-1 text-base sm:text-lg font-extrabold text-emerald-700 tabular-nums break-words">{{ $rp($summary['total_thp']) }}</div>
                    <div class="mt-1 text-[11px] text-slate-500">Total bersih dibayarkan</div>
                </div>
            </div>
        </div>

        {{-- Daftar Slip Gaji Periode --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div id="payListHeader" class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-2">
                <div class="flex items-start justify-between gap-2.5">
                    <div class="min-w-0 flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <h3 class="text-sm sm:text-base font-bold text-slate-800 leading-snug">Daftar Payroll {{ $periodeLabel }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">
                            {{ $payrolls->count() }} Karyawan
                        </span>
                    </div>
                    <button type="button" onclick="togglePaySection('pay_list')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0">
                        <span data-pay-label="pay_list">Sembunyikan</span>
                        <svg data-pay-icon="pay_list" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    </button>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Periksa nominal, sesuaikan potongan atau tunjangan jika perlu, lalu finalisasi agar karyawan dapat mencetak slip gaji.</p>
            </div>

            <div id="paySection_pay_list">
                <form method="GET" action="{{ route('payroll.index') }}" class="px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50/50 grid grid-cols-1 sm:grid-cols-12 gap-2.5 text-xs">
                    <input type="hidden" name="tab" value="bulanan">
                    <input type="hidden" name="periode" value="{{ $periode }}">
                    <div class="sm:col-span-4">
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIP, unit, atau jabatan..."
                               class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div class="sm:col-span-3">
                        <select name="satker_id" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-medium outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                            <option value="">Semua Unit Kerja</option>
                            @foreach($satkers as $s)
                                <option value="{{ $s->id }}" @selected((string) $satkerFilter === (string) $s->id)>{{ $s->nama_satker }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <select name="status" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-medium outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                            <option value="">Semua Status</option>
                            <option value="Draft" @selected($statusFilter === 'Draft')>Draft</option>
                            <option value="Final" @selected($statusFilter === 'Final')>Final</option>
                        </select>
                    </div>
                    <div class="sm:col-span-3 flex items-center gap-1.5">
                        <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white font-semibold shadow-sm transition">
                            Terapkan
                        </button>
                        @if($search !== '' || $satkerFilter !== '' || $statusFilter !== '')
                            <a href="{{ route('payroll.index', ['tab' => 'bulanan', 'periode' => $periode]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>

                @if($payrolls->isEmpty())
                    <div class="px-6 py-10 text-center space-y-2">
                        <div class="text-xs font-semibold text-slate-700">Belum ada data payroll untuk periode {{ $periodeLabel }}.</div>
                        <div class="text-[11px] text-slate-400">Lengkapi dulu komponen di tab Master Gaji, lalu klik tombol Generate Payroll {{ $periodeLabel }} di atas.</div>
                    </div>
                @else
                    {{-- Mobile Cards --}}
                    <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3 lg:hidden">
                        @foreach($payrolls as $p)
                            @php
                                $editPayload = [
                                    'action'                => route('payroll.update', $p),
                                    'nama'                  => $p->nama_karyawan,
                                    'periode_label'         => $p->periode_label,
                                    'absensi_info'          => "Hadir {$p->hari_hadir}, Terlambat {$p->hari_terlambat}, Alpa {$p->hari_alpa}, Izin {$p->hari_izin}, Sakit {$p->hari_sakit}",
                                    'gaji_pokok'            => $p->gaji_pokok,
                                    'tunj_makan'            => $p->tunj_makan,
                                    'tunj_jabatan'          => $p->tunj_jabatan,
                                    'tunj_fungsional'       => $p->tunj_fungsional,
                                    'tunj_khusus'           => $p->tunj_khusus,
                                    'transport_hari'        => $p->transport_hari,
                                    'transport_tarif'       => $p->transport_tarif,
                                    'pot_unsada'            => $p->pot_unsada,
                                    'pot_kopkar'            => $p->pot_kopkar,
                                    'pot_kehadiran'         => $p->pot_kehadiran,
                                    'pot_bpjs'              => $p->pot_bpjs,
                                    'pot_masjid'            => $p->pot_masjid,
                                    'pot_dana_sosial'       => $p->pot_dana_sosial,
                                    'pot_lain_lain'         => $p->pot_lain_lain,
                                    'status'                => $p->status,
                                    'catatan'               => $p->catatan ?? '',
                                    'penandatangan_nama'    => $p->penandatangan_nama ?: 'Lina Erviana, S.E.',
                                    'penandatangan_jabatan' => $p->penandatangan_jabatan ?: 'Biro Perencanaan dan Keuangan',
                                ];
                            @endphp
                            <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-900 text-sm leading-snug break-words">{{ $p->nama_karyawan }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $p->nip ?: 'NIP belum diisi' }} · {{ $p->unit_kerja ?: '-' }}</div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border shrink-0 {{ $p->isFinal() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                        {{ $p->status }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                                    <div>
                                        <div class="text-slate-400">Pendapatan</div>
                                        <div class="font-bold text-slate-800 tabular-nums">{{ $rp($p->total_pendapatan) }}</div>
                                    </div>
                                    <div>
                                        <div class="text-slate-400">Potongan</div>
                                        <div class="font-bold text-rose-600 tabular-nums">{{ $rp($p->total_potongan) }}</div>
                                    </div>
                                    <div class="col-span-2 pt-1.5 border-t border-slate-200/70 flex items-center justify-between">
                                        <span class="font-semibold text-slate-600">Take Home Pay</span>
                                        <span class="font-extrabold text-emerald-700 text-xs tabular-nums">{{ $rp($p->take_home_pay) }}</span>
                                    </div>
                                </div>

                                <div class="text-[11px] text-slate-500">
                                    Absensi: Hadir {{ $p->hari_hadir }}, Telat {{ $p->hari_terlambat }}, Alpa {{ $p->hari_alpa }}
                                </div>

                                <div class="flex flex-wrap items-center gap-1.5 pt-2 border-t border-slate-100">
                                    <a href="{{ route('payroll.slip', $p) }}" target="_blank" class="flex-1 text-center px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-xs font-semibold transition">
                                        Slip A4
                                    </a>
                                    <button type="button" data-payroll='@json($editPayload)' onclick="openEditPayrollModal(this)" class="flex-1 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold transition">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('payroll.destroy', $p) }}" onsubmit="return confirm('Hapus slip gaji {{ $p->nama_karyawan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 text-xs font-semibold transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Desktop Table --}}
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                                <tr>
                                    <th class="px-5 py-3 font-bold">Karyawan</th>
                                    <th class="px-4 py-3 font-bold">Kehadiran</th>
                                    <th class="px-4 py-3 font-bold text-right">Pendapatan</th>
                                    <th class="px-4 py-3 font-bold text-right">Potongan</th>
                                    <th class="px-4 py-3 font-bold text-right">Take Home Pay</th>
                                    <th class="px-4 py-3 font-bold text-center">Status</th>
                                    <th class="px-5 py-3 font-bold text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($payrolls as $p)
                                    @php
                                        $editPayload = [
                                            'action'                => route('payroll.update', $p),
                                            'nama'                  => $p->nama_karyawan,
                                            'periode_label'         => $p->periode_label,
                                            'absensi_info'          => "Hadir {$p->hari_hadir}, Terlambat {$p->hari_terlambat}, Alpa {$p->hari_alpa}, Izin {$p->hari_izin}, Sakit {$p->hari_sakit}",
                                            'gaji_pokok'            => $p->gaji_pokok,
                                            'tunj_makan'            => $p->tunj_makan,
                                            'tunj_jabatan'          => $p->tunj_jabatan,
                                            'tunj_fungsional'       => $p->tunj_fungsional,
                                            'tunj_khusus'           => $p->tunj_khusus,
                                            'transport_hari'        => $p->transport_hari,
                                            'transport_tarif'       => $p->transport_tarif,
                                            'pot_unsada'            => $p->pot_unsada,
                                            'pot_kopkar'            => $p->pot_kopkar,
                                            'pot_kehadiran'         => $p->pot_kehadiran,
                                            'pot_bpjs'              => $p->pot_bpjs,
                                            'pot_masjid'            => $p->pot_masjid,
                                            'pot_dana_sosial'       => $p->pot_dana_sosial,
                                            'pot_lain_lain'         => $p->pot_lain_lain,
                                            'status'                => $p->status,
                                            'catatan'               => $p->catatan ?? '',
                                            'penandatangan_nama'    => $p->penandatangan_nama ?: 'Lina Erviana, S.E.',
                                            'penandatangan_jabatan' => $p->penandatangan_jabatan ?: 'Biro Perencanaan dan Keuangan',
                                        ];
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-slate-900">{{ $p->nama_karyawan }}</div>
                                            <div class="text-[11px] text-slate-500">{{ $p->nip ?: '-' }} · {{ $p->unit_kerja ?: '-' }}</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-[11px] text-slate-600 tabular-nums">
                                            <div>Hadir: <span class="font-semibold text-slate-800">{{ $p->hari_hadir }}</span> · Telat: <span class="font-semibold text-amber-700">{{ $p->hari_terlambat }}</span></div>
                                            <div>Alpa: <span class="font-semibold text-rose-600">{{ $p->hari_alpa }}</span> · Transpor: {{ $p->transport_hari }} hari</div>
                                        </td>
                                        <td class="px-4 py-3.5 text-right font-semibold text-slate-800 tabular-nums">{{ $rp($p->total_pendapatan) }}</td>
                                        <td class="px-4 py-3.5 text-right font-semibold text-rose-600 tabular-nums">{{ $rp($p->total_potongan) }}</td>
                                        <td class="px-4 py-3.5 text-right font-extrabold text-emerald-700 tabular-nums">{{ $rp($p->take_home_pay) }}</td>
                                        <td class="px-4 py-3.5 text-center">
                                            <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border {{ $p->isFinal() ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                                {{ $p->status }}
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5 text-right">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('payroll.slip', $p) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] font-semibold transition">
                                                    Slip A4
                                                </a>
                                                <button type="button" data-payroll='@json($editPayload)' onclick="openEditPayrollModal(this)" class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-semibold transition">
                                                    Edit
                                                </button>
                                                <form method="POST" action="{{ route('payroll.destroy', $p) }}" onsubmit="return confirm('Hapus slip gaji {{ $p->nama_karyawan }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 font-semibold transition">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- TAB 2: MASTER KOMPONEN GAJI (ADMIN) --}}
    @if($isAdmin && $tab === 'master')
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-2">
                <div class="flex items-start justify-between gap-2.5">
                    <h3 class="text-sm sm:text-base font-bold text-slate-800 leading-snug">Master Komponen Gaji Karyawan</h3>
                    <span class="px-2.5 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">
                        {{ $employees->count() }} Karyawan
                    </span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Atur gaji pokok, tunjangan, tarif transpor harian, tarif potongan keterlambatan atau alpa, dan potongan rutin setiap karyawan.</p>
            </div>

            <form method="GET" action="{{ route('payroll.index') }}" class="px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50/50 grid grid-cols-1 sm:grid-cols-12 gap-2.5 text-xs">
                <input type="hidden" name="tab" value="master">
                <input type="hidden" name="periode" value="{{ $periode }}">
                <div class="sm:col-span-5">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama karyawan, NIP, atau jabatan..."
                           class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                </div>
                <div class="sm:col-span-4">
                    <select name="satker_id" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-medium outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                        <option value="">Semua Unit Kerja</option>
                        @foreach($satkers as $s)
                            <option value="{{ $s->id }}" @selected((string) $satkerFilter === (string) $s->id)>{{ $s->nama_satker }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-3 flex items-center gap-1.5">
                    <button type="submit" class="flex-1 px-3 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white font-semibold shadow-sm transition">
                        Cari
                    </button>
                    @if($search !== '' || $satkerFilter !== '')
                        <a href="{{ route('payroll.index', ['tab' => 'master', 'periode' => $periode]) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Mobile Cards Master --}}
            <div class="p-4 grid grid-cols-1 md:grid-cols-2 gap-3 lg:hidden">
                @foreach($employees as $emp)
                    @php
                        $tpl = $templates->get($emp->id);
                        $tplPayload = [
                            'action'              => route('payroll.template.save', $emp),
                            'nama'                => $emp->karyawan?->nama_lengkap_gelar ?: $emp->nama,
                            'nip'                 => $emp->karyawan?->nip ?: '-',
                            'gaji_pokok'          => $tpl->gaji_pokok ?? 0,
                            'tunj_makan'          => $tpl->tunj_makan ?? 0,
                            'tunj_jabatan'        => $tpl->tunj_jabatan ?? 0,
                            'tunj_fungsional'     => $tpl->tunj_fungsional ?? 0,
                            'tunj_khusus'         => $tpl->tunj_khusus ?? 0,
                            'tarif_transport'     => $tpl->tarif_transport ?? 0,
                            'pot_unsada'          => $tpl->pot_unsada ?? 0,
                            'pot_kopkar'          => $tpl->pot_kopkar ?? 0,
                            'tarif_pot_terlambat' => $tpl->tarif_pot_terlambat ?? 0,
                            'tarif_pot_alpa'      => $tpl->tarif_pot_alpa ?? 0,
                            'pot_bpjs'            => $tpl->pot_bpjs ?? 0,
                            'pot_masjid'          => $tpl->pot_masjid ?? 0,
                            'pot_dana_sosial'     => $tpl->pot_dana_sosial ?? 0,
                            'pot_lain_lain'       => $tpl->pot_lain_lain ?? 0,
                        ];
                    @endphp
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-900 text-sm leading-snug break-words">{{ $emp->karyawan?->nama_lengkap_gelar ?: $emp->nama }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $emp->karyawan?->nip ?: 'NIP belum diisi' }} · {{ $emp->satker_name }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border shrink-0 {{ $tpl ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                {{ $tpl ? 'Tersimpan' : 'Belum Diatur' }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 rounded-xl p-2.5 border border-slate-100">
                            <div>
                                <div class="text-slate-400">Pendapatan Tetap</div>
                                <div class="font-bold text-slate-800 tabular-nums">{{ $rp($tpl?->estimasi_pendapatan_tetap ?? 0) }}</div>
                            </div>
                            <div>
                                <div class="text-slate-400">Transpor per Hari</div>
                                <div class="font-bold text-[#1b3b6f] tabular-nums">{{ $rp($tpl?->tarif_transport ?? 0) }}</div>
                            </div>
                            <div class="col-span-2 pt-1 border-t border-slate-200/60 flex items-center justify-between">
                                <span class="text-slate-500">Potongan Tetap</span>
                                <span class="font-bold text-rose-600 tabular-nums">{{ $rp($tpl?->estimasi_potongan_tetap ?? 0) }}</span>
                            </div>
                        </div>
                        <button type="button" data-template='@json($tplPayload)' onclick="openTemplateModal(this)"
                                class="w-full px-3.5 py-2 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-xs font-semibold transition">
                            Atur Komponen Gaji
                        </button>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table Master --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3 font-bold">Karyawan</th>
                            <th class="px-4 py-3 font-bold text-right">Gaji Pokok</th>
                            <th class="px-4 py-3 font-bold text-right">Total Tunjangan</th>
                            <th class="px-4 py-3 font-bold text-right">Transpor / Hari</th>
                            <th class="px-4 py-3 font-bold text-right">Potongan Tetap</th>
                            <th class="px-4 py-3 font-bold text-center">Status</th>
                            <th class="px-5 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($employees as $emp)
                            @php
                                $tpl = $templates->get($emp->id);
                                $totalTunj = ($tpl?->tunj_makan ?? 0) + ($tpl?->tunj_jabatan ?? 0) + ($tpl?->tunj_fungsional ?? 0) + ($tpl?->tunj_khusus ?? 0);
                                $tplPayload = [
                                    'action'              => route('payroll.template.save', $emp),
                                    'nama'                => $emp->karyawan?->nama_lengkap_gelar ?: $emp->nama,
                                    'nip'                 => $emp->karyawan?->nip ?: '-',
                                    'gaji_pokok'          => $tpl->gaji_pokok ?? 0,
                                    'tunj_makan'          => $tpl->tunj_makan ?? 0,
                                    'tunj_jabatan'        => $tpl->tunj_jabatan ?? 0,
                                    'tunj_fungsional'     => $tpl->tunj_fungsional ?? 0,
                                    'tunj_khusus'         => $tpl->tunj_khusus ?? 0,
                                    'tarif_transport'     => $tpl->tarif_transport ?? 0,
                                    'pot_unsada'          => $tpl->pot_unsada ?? 0,
                                    'pot_kopkar'          => $tpl->pot_kopkar ?? 0,
                                    'tarif_pot_terlambat' => $tpl->tarif_pot_terlambat ?? 0,
                                    'tarif_pot_alpa'      => $tpl->tarif_pot_alpa ?? 0,
                                    'pot_bpjs'            => $tpl->pot_bpjs ?? 0,
                                    'pot_masjid'          => $tpl->pot_masjid ?? 0,
                                    'pot_dana_sosial'     => $tpl->pot_dana_sosial ?? 0,
                                    'pot_lain_lain'       => $tpl->pot_lain_lain ?? 0,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="px-5 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $emp->karyawan?->nama_lengkap_gelar ?: $emp->nama }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $emp->karyawan?->nip ?: '-' }} · {{ $emp->satker_name }}</div>
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-slate-800 tabular-nums">{{ $rp($tpl?->gaji_pokok ?? 0) }}</td>
                                <td class="px-4 py-3.5 text-right font-semibold text-slate-700 tabular-nums">{{ $rp($totalTunj) }}</td>
                                <td class="px-4 py-3.5 text-right font-semibold text-[#1b3b6f] tabular-nums">{{ $rp($tpl?->tarif_transport ?? 0) }}</td>
                                <td class="px-4 py-3.5 text-right font-semibold text-rose-600 tabular-nums">{{ $rp($tpl?->estimasi_potongan_tetap ?? 0) }}</td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-bold border {{ $tpl ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                        {{ $tpl ? 'Tersimpan' : 'Belum Diatur' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <button type="button" data-template='@json($tplPayload)' onclick="openTemplateModal(this)"
                                            class="px-3 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] font-semibold transition">
                                        Atur Komponen
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- TAB 3: SLIP GAJI SAYA (SEMUA KARYAWAN INTERNAL) --}}
    @if($tab === 'saya')
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">Daftar Slip Gaji Saya</h3>
                    <p class="text-[11px] text-slate-500 mt-0.5">Menampilkan slip gaji resmi yang telah difinalisasi per periode.</p>
                </div>
                <span class="px-2.5 py-1 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-bold tabular-nums">
                    {{ $myPayrolls->count() }} Slip Tersedia
                </span>
            </div>

            @if($myPayrolls->isEmpty())
                <div class="px-6 py-10 text-center space-y-1.5">
                    <div class="text-xs font-semibold text-slate-700">Belum ada slip gaji yang difinalisasi untuk akun Anda.</div>
                    <div class="text-[11px] text-slate-400">Slip gaji akan muncul otomatis setelah Biro Perencanaan dan Keuangan memfinalisasi payroll bulanan.</div>
                </div>
            @else
                <div class="p-4 sm:p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($myPayrolls as $mp)
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm hover:shadow-md transition flex flex-col justify-between gap-3.5">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="text-[11px] font-semibold uppercase tracking-wide text-[#1b3b6f]">Periode</div>
                                        <div class="font-display text-base font-extrabold text-slate-900">{{ $mp->periode_label }}</div>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10.5px] font-bold">
                                        Final
                                    </span>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-100 p-3 space-y-1.5 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Total Pendapatan</span>
                                        <span class="font-semibold text-slate-800 tabular-nums">{{ $rp($mp->total_pendapatan) }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-500">Total Potongan</span>
                                        <span class="font-semibold text-rose-600 tabular-nums">{{ $rp($mp->total_potongan) }}</span>
                                    </div>
                                    <div class="pt-2 border-t border-slate-200/80 flex items-center justify-between">
                                        <span class="font-bold text-slate-700">Take Home Pay</span>
                                        <span class="font-extrabold text-emerald-700 text-sm tabular-nums">{{ $rp($mp->take_home_pay) }}</span>
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('payroll.slip', $mp) }}" target="_blank"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                <span>Lihat dan Cetak Slip (A4)</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif
</div>

@if($isAdmin)
{{-- Modal Master Komponen Gaji --}}
<div id="templateModal" onclick="if(event.target === this) closeTemplateModal()" class="hidden fixed inset-0 z-[70] bg-slate-900/55 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[84dvh] sm:max-h-[90dvh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <h3 class="font-display font-bold text-slate-900 text-sm sm:text-base">Master Komponen Gaji</h3>
                <p id="tplModalSub" class="text-[11px] text-slate-500 mt-0.5 truncate">-</p>
            </div>
            <button type="button" onclick="closeTemplateModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition">&times;</button>
        </div>

        <form id="templateForm" method="POST" class="flex-1 overflow-y-auto custom-scroll p-5 space-y-5 text-xs">
            @csrf
            @method('PUT')
            <input type="hidden" name="periode" value="{{ $periode }}">

            <div class="space-y-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#1b3b6f]">Pendapatan (Income)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">1. Gaji Pokok (Basic)</label>
                        <input type="number" min="0" name="gaji_pokok" id="tpl_gaji_pokok" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">2. Tunj. Makan (Lunch)</label>
                        <input type="number" min="0" name="tunj_makan" id="tpl_tunj_makan" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">3. Tunj. Jabatan (Structural)</label>
                        <input type="number" min="0" name="tunj_jabatan" id="tpl_tunj_jabatan" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">4. Tunj. Fungsional (Functional)</label>
                        <input type="number" min="0" name="tunj_fungsional" id="tpl_tunj_fungsional" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">5. Tunj. Khusus (Others)</label>
                        <input type="number" min="0" name="tunj_khusus" id="tpl_tunj_khusus" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">6. Tarif Transpor per Hari</label>
                        <input type="number" min="0" name="tarif_transport" id="tpl_tarif_transport" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Potongan (Deductions)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">1. Unsada (Univ.)</label>
                        <input type="number" min="0" name="pot_unsada" id="tpl_pot_unsada" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">2. Kopkar MDP (Co-op)</label>
                        <input type="number" min="0" name="pot_kopkar" id="tpl_pot_kopkar" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">3a. Potongan per Terlambat</label>
                        <input type="number" min="0" name="tarif_pot_terlambat" id="tpl_tarif_pot_terlambat" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">3b. Potongan per Alpa</label>
                        <input type="number" min="0" name="tarif_pot_alpa" id="tpl_tarif_pot_alpa" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">4. BPJS (Social Security Agency)</label>
                        <input type="number" min="0" name="pot_bpjs" id="tpl_pot_bpjs" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">5. Masjid (Mosque)</label>
                        <input type="number" min="0" name="pot_masjid" id="tpl_pot_masjid" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">6. Dana Sosial (Charities)</label>
                        <input type="number" min="0" name="pot_dana_sosial" id="tpl_pot_dana_sosial" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">7. Lain-lain (Others)</label>
                        <input type="number" min="0" name="pot_lain_lain" id="tpl_pot_lain_lain" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15">
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeTemplateModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white font-semibold shadow-sm transition">Simpan Master Gaji</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Slip Gaji Bulanan --}}
<div id="editPayrollModal" onclick="if(event.target === this) closeEditPayrollModal()" class="hidden fixed inset-0 z-[70] bg-slate-900/55 backdrop-blur-sm flex items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-2xl max-h-[84dvh] sm:max-h-[90dvh] flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <h3 class="font-display font-bold text-slate-900 text-sm sm:text-base">Edit Slip Gaji Bulanan</h3>
                <p id="editPaySub" class="text-[11px] text-slate-500 mt-0.5 truncate">-</p>
            </div>
            <button type="button" onclick="closeEditPayrollModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center transition">&times;</button>
        </div>

        <form id="editPayrollForm" method="POST" class="flex-1 overflow-y-auto custom-scroll p-5 space-y-5 text-xs">
            @csrf
            @method('PUT')

            <div id="editPayAbsensiInfo" class="rounded-xl bg-[#eef3fa] border border-[#d6e2f2] px-3.5 py-2.5 text-[11px] font-medium text-[#1b3b6f]"></div>

            <div class="space-y-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#1b3b6f]">Pendapatan (Income)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">1. Gaji Pokok (Basic)</label>
                        <input type="number" min="0" name="gaji_pokok" id="ep_gaji_pokok" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">2. Tunj. Makan (Lunch)</label>
                        <input type="number" min="0" name="tunj_makan" id="ep_tunj_makan" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">3. Tunj. Jabatan (Structural)</label>
                        <input type="number" min="0" name="tunj_jabatan" id="ep_tunj_jabatan" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">4. Tunj. Fungsional (Functional)</label>
                        <input type="number" min="0" name="tunj_fungsional" id="ep_tunj_fungsional" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">5. Tunj. Khusus (Others)</label>
                        <input type="number" min="0" name="tunj_khusus" id="ep_tunj_khusus" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">6a. Hari Transpor</label>
                            <input type="number" min="0" max="31" name="transport_hari" id="ep_transport_hari" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">6b. Tarif Transpor</label>
                            <input type="number" min="0" name="transport_tarif" id="ep_transport_tarif" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="text-[11px] font-bold uppercase tracking-wider text-rose-700">Potongan (Deductions)</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">1. Unsada (Univ.)</label>
                        <input type="number" min="0" name="pot_unsada" id="ep_pot_unsada" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">2. Kopkar MDP (Co-op)</label>
                        <input type="number" min="0" name="pot_kopkar" id="ep_pot_kopkar" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">3. Kehadiran (Attendance)</label>
                        <input type="number" min="0" name="pot_kehadiran" id="ep_pot_kehadiran" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">4. BPJS</label>
                        <input type="number" min="0" name="pot_bpjs" id="ep_pot_bpjs" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">5. Masjid (Mosque)</label>
                        <input type="number" min="0" name="pot_masjid" id="ep_pot_masjid" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">6. Dana Sosial (Charities)</label>
                        <input type="number" min="0" name="pot_dana_sosial" id="ep_pot_dana_sosial" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">7. Lain-lain (Others)</label>
                        <input type="number" min="0" name="pot_lain_lain" id="ep_pot_lain_lain" oninput="recalcEditPayroll()" required class="w-full rounded-xl border border-slate-200 px-3 py-2 tabular-nums outline-none focus:border-[#1b3b6f]">
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Status Slip</label>
                        <select name="status" id="ep_status" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold outline-none focus:border-[#1b3b6f]">
                            <option value="Draft">Draft (Hanya Admin)</option>
                            <option value="Final">Final (Tampil di Karyawan)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Live Summary Preview --}}
            <div class="rounded-xl bg-slate-50 border border-slate-200 p-3.5 grid grid-cols-3 gap-2 text-center">
                <div>
                    <div class="text-[10.5px] text-slate-500">Total Pendapatan</div>
                    <div id="ep_prev_income" class="font-bold text-slate-900 tabular-nums mt-0.5">Rp 0</div>
                </div>
                <div>
                    <div class="text-[10.5px] text-slate-500">Total Potongan</div>
                    <div id="ep_prev_deduct" class="font-bold text-rose-600 tabular-nums mt-0.5">Rp 0</div>
                </div>
                <div>
                    <div class="text-[10.5px] text-slate-500">Take Home Pay</div>
                    <div id="ep_prev_thp" class="font-extrabold text-emerald-700 tabular-nums mt-0.5">Rp 0</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-slate-100">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Penandatangan Slip</label>
                    <input type="text" name="penandatangan_nama" id="ep_penandatangan_nama" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-[#1b3b6f]">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Unit Penandatangan</label>
                    <input type="text" name="penandatangan_jabatan" id="ep_penandatangan_jabatan" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-[#1b3b6f]">
                </div>
                <div class="sm:col-span-2">
                    <label class="block font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="catatan" id="ep_catatan" placeholder="Catatan tambahan pada slip gaji..." class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-[#1b3b6f]">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeEditPayrollModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const payHeaders = {
        pay_kpi: 'payKpiHeader',
        pay_list: 'payListHeader',
    };

    function setPaySection(key, collapsed, persist = true) {
        const body = document.getElementById('paySection_' + key);
        const label = document.querySelector('[data-pay-label="' + key + '"]');
        const icon = document.querySelector('[data-pay-icon="' + key + '"]');
        const header = document.getElementById(payHeaders[key] || '');
        if (!body) return;
        body.classList.toggle('hidden', collapsed);
        if (label) label.textContent = collapsed ? 'Tampilkan' : 'Sembunyikan';
        if (icon) icon.classList.toggle('rotate-180', collapsed);
        if (header) header.classList.toggle('border-b', !collapsed);
        if (persist) {
            try { localStorage.setItem('simontu_pay_sec_' + key, collapsed ? '1' : '0'); } catch (e) {}
        }
    }

    function togglePaySection(key) {
        const body = document.getElementById('paySection_' + key);
        if (!body) return;
        setPaySection(key, !body.classList.contains('hidden'), true);
    }

    function formatIdr(val) {
        return 'Rp ' + (Number(val) || 0).toLocaleString('id-ID');
    }

    function openTemplateModal(btn) {
        const data = JSON.parse(btn.dataset.template || '{}');
        const form = document.getElementById('templateForm');
        if (!form) return;
        form.action = data.action || '';
        document.getElementById('tplModalSub').textContent = (data.nama || '-') + ' · NIP ' + (data.nip || '-');
        const fields = [
            'gaji_pokok', 'tunj_makan', 'tunj_jabatan', 'tunj_fungsional', 'tunj_khusus', 'tarif_transport',
            'pot_unsada', 'pot_kopkar', 'tarif_pot_terlambat', 'tarif_pot_alpa',
            'pot_bpjs', 'pot_masjid', 'pot_dana_sosial', 'pot_lain_lain'
        ];
        fields.forEach((f) => {
            const el = document.getElementById('tpl_' + f);
            if (el) el.value = data[f] ?? 0;
        });
        document.getElementById('templateModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeTemplateModal() {
        document.getElementById('templateModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    function recalcEditPayroll() {
        const num = (id) => Math.max(0, parseInt(document.getElementById(id)?.value || '0', 10) || 0);
        const income = num('ep_gaji_pokok') + num('ep_tunj_makan') + num('ep_tunj_jabatan')
            + num('ep_tunj_fungsional') + num('ep_tunj_khusus')
            + (num('ep_transport_hari') * num('ep_transport_tarif'));
        const deduct = num('ep_pot_unsada') + num('ep_pot_kopkar') + num('ep_pot_kehadiran')
            + num('ep_pot_bpjs') + num('ep_pot_masjid') + num('ep_pot_dana_sosial') + num('ep_pot_lain_lain');
        const thp = income - deduct;
        const elInc = document.getElementById('ep_prev_income');
        const elDed = document.getElementById('ep_prev_deduct');
        const elThp = document.getElementById('ep_prev_thp');
        if (elInc) elInc.textContent = formatIdr(income);
        if (elDed) elDed.textContent = formatIdr(deduct);
        if (elThp) elThp.textContent = formatIdr(thp);
    }

    function openEditPayrollModal(btn) {
        const data = JSON.parse(btn.dataset.payroll || '{}');
        const form = document.getElementById('editPayrollForm');
        if (!form) return;
        form.action = data.action || '';
        document.getElementById('editPaySub').textContent = (data.nama || '-') + ' · ' + (data.periode_label || '');
        document.getElementById('editPayAbsensiInfo').textContent = 'Rekap Absensi Periode Ini: ' + (data.absensi_info || '-');
        const fields = [
            'gaji_pokok', 'tunj_makan', 'tunj_jabatan', 'tunj_fungsional', 'tunj_khusus',
            'transport_hari', 'transport_tarif',
            'pot_unsada', 'pot_kopkar', 'pot_kehadiran', 'pot_bpjs', 'pot_masjid', 'pot_dana_sosial', 'pot_lain_lain',
            'status', 'catatan', 'penandatangan_nama', 'penandatangan_jabatan'
        ];
        fields.forEach((f) => {
            const el = document.getElementById('ep_' + f);
            if (el) el.value = data[f] ?? '';
        });
        recalcEditPayroll();
        document.getElementById('editPayrollModal')?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeEditPayrollModal() {
        document.getElementById('editPayrollModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.addEventListener('DOMContentLoaded', () => {
        Object.keys(payHeaders).forEach((key) => {
            try {
                if (localStorage.getItem('simontu_pay_sec_' + key) === '1') {
                    setPaySection(key, true, false);
                }
            } catch (e) {}
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeTemplateModal();
            closeEditPayrollModal();
        }
    });
</script>
@endpush