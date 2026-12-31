{{-- Halaman ringkasan utama Dashboard untuk memantau statistik tugas, progres unit, dan daftar penugasan terbaru --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Dashboard')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Daftar nama hari dalam bahasa Indonesia untuk format tanggal
    $hariMap      = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    // Daftar nama bulan dalam bahasa Indonesia untuk tampilan periode
    $bulanMap     = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    // Menyiapkan variabel $wibNow untuk kebutuhan tampilan
    $wibNow       = now('Asia/Jakarta');
    // Menyiapkan variabel $tanggalIndo untuk kebutuhan tampilan
    $tanggalIndo  = $hariMap[(int) $wibNow->dayOfWeek] . ', ' . $wibNow->format('d') . ' ' . $bulanMap[(int) $wibNow->month] . ' ' . $wibNow->year;
    // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
    $incomingList = $incomingTasks ?? collect();
    // Menyiapkan variabel $myStatsData untuk kebutuhan tampilan
    $myStatsData  = $myStats ?? ['total' => 0, 'done' => 0, 'in_progress' => 0, 'overdue' => 0, 'on_time_pct' => 100, 'poin' => 0];
    // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
    $memberRows   = $unitMemberStats ?? [];
    // Menentukan kelas gaya atau label berdasarkan status data
    $dashFilterStatuses = collect(['Menunggu Penugasan', $defaultStatusAwal ?? 'Ditugaskan', 'In Progress', 'Terlambat', 'Selesai'])
        ->filter()
        ->unique()
        ->values();
@endphp

<div class="space-y-5 pb-20 sm:pb-8">
    <div class="bg-gradient-to-br from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] rounded-2xl p-4 sm:p-6 lg:p-7 text-white shadow-sm relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-4 sm:gap-5">
            <div class="space-y-1.5 min-w-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold tracking-wide text-blue-50">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                    {{ $tanggalIndo }}
                </span>
                <h2 class="font-display text-xl sm:text-[26px] font-extrabold tracking-tight leading-snug break-words">
                    Selamat datang, {{ $user->nama }}
                </h2>
                <p class="text-[13px] text-blue-100/90">
                    Ringkasan progres pekerjaan, poin kinerja, dan ketepatan waktu tim.
                </p>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 sm:gap-2.5 w-full lg:w-auto shrink-0">
                <a href="{{ route('tasks.index') }}" class="col-span-2 sm:col-span-1 h-10 inline-flex items-center justify-center gap-2 px-4 rounded-xl bg-white text-blue-700 hover:bg-blue-50 font-semibold text-xs whitespace-nowrap shadow-sm hover:shadow transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>{{ $user->isStaff() ? 'Lihat Tugas Saya' : 'Kelola Tugas' }}</span>
                </a>
                <a href="{{ route('monitoring.index') }}" class="h-10 inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold text-xs whitespace-nowrap backdrop-blur-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span class="sm:hidden">Monitoring</span>
                    <span class="hidden sm:inline">Monitoring Kinerja</span>
                </a>
                <a href="{{ route('tasks.export') }}" class="h-10 inline-flex items-center justify-center gap-1.5 sm:gap-2 px-3 sm:px-4 rounded-xl bg-emerald-500/25 hover:bg-emerald-500/40 text-white border border-emerald-300/35 font-semibold text-xs whitespace-nowrap backdrop-blur-sm transition">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Export CSV</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
    @if(!$user->isStaff() && $incomingList->count() > 0)
        <div class="bg-amber-50/95 border border-amber-200/90 rounded-2xl p-4 sm:p-5 shadow-sm space-y-3.5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 min-w-0">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">{{ $incomingList->count() }} Baru</span>
                    <h3 class="text-sm font-bold text-amber-950 leading-snug">Laporan Masuk Menunggu Penugasan</h3>
                </div>
                <a href="{{ route('tasks.index') }}#panel-laporan-masuk" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs shadow-sm transition shrink-0 whitespace-nowrap">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    <span>Tugaskan Sekarang</span>
                </a>
            </div>

            <div class="space-y-2 pt-2.5 border-t border-amber-200/70">
                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                @foreach($incomingList->take(3) as $inc)
                    <div class="rounded-xl bg-white/90 border border-amber-200/70 px-3 py-2 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5 sm:gap-3">
                        <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                            <span class="font-mono text-[11px] font-bold text-blue-600 shrink-0">{{ $inc->kode_tiket ?? 'TKT-' . $inc->id }}</span>
                            <span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 text-[10px] font-bold leading-snug break-words">{{ $inc->targetSatker->nama_satker ?? 'Unit' }}</span>
                            <span class="text-xs font-semibold text-slate-800 break-words">{{ $inc->judul }}</span>
                        </div>
                        <span class="text-[11px] text-slate-500 shrink-0">{{ $inc->lokasi }}</span>
                    </div>
                @endforeach
                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($incomingList->count() > 3)
                    <div class="text-[11px] font-semibold text-amber-800 px-1">
                        +{{ $incomingList->count() - 3 }} laporan masuk lainnya menunggu penugasan
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
    @if($user->isStaff())
        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 items-stretch">
            <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/70 hover:border-blue-300 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11.5px] sm:text-xs font-medium text-slate-500 leading-tight">Total Tugas Saya</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-slate-800 tabular-nums leading-none">{{ $myStatsData['total'] }}</div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Termasuk tugas tim</p>
                </div>
            </a>

            <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/70 hover:border-emerald-300 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11.5px] sm:text-xs font-medium text-slate-500 leading-tight">Tugas Selesai</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-emerald-600 tabular-nums leading-none">{{ $myStatsData['done'] }}</div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Tuntas 100%</p>
                </div>
            </a>

            <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/70 hover:border-[#2b4c7e]/40 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11.5px] sm:text-xs font-medium text-slate-500 leading-tight">Sedang Diproses</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-[#eef3fa] text-[#1b3b6f] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="font-display text-2xl sm:text-3xl font-extrabold text-[#1b3b6f] tabular-nums leading-none">{{ $myStatsData['in_progress'] }}</div>
                    <p class="text-[11px] {{ $myStatsData['overdue'] > 0 ? 'text-rose-600 font-semibold' : 'text-slate-400' }} mt-1.5">
                        {{ $myStatsData['overdue'] > 0 ? $myStatsData['overdue'] . ' terlambat' : 'Aktif dikerjakan' }}
                    </p>
                </div>
            </a>

            <a href="{{ route('monitoring.index') }}" class="group bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/70 hover:border-emerald-300/80 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 shadow-sm hover:shadow-md transition flex flex-col justify-between h-full">
                <div class="flex items-start justify-between gap-2">
                    <span class="text-[11.5px] sm:text-xs font-medium text-slate-500 leading-tight">Total Poin Saya</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <div class="flex items-baseline gap-1.5">
                        <span class="font-display text-2xl sm:text-3xl font-extrabold text-[#1b3b6f] tabular-nums leading-none">{{ $myStatsData['poin'] }}</span>
                        <span class="text-[11px] font-semibold text-slate-400">Pts</span>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-500 mt-2">
                        <span>Ketepatan waktu</span>
                        <span class="font-bold tabular-nums">{{ $myStatsData['on_time_pct'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-1.5 rounded-full mt-1 overflow-hidden">
                        <div class="bg-blue-600 h-full rounded-full" style="width: {{ $myStatsData['on_time_pct'] }}%"></div>
                    </div>
                </div>
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Statistik Tugas Saya</h3>
                    <p class="text-[11px] text-slate-400">Tugas yang ditugaskan langsung kepada Anda ({{ $user->nama }})</p>
                </div>
                <button
                    type="button"
                    data-dash-collapse="dashBlockMyStats"
                    data-storage-key="simontu_dash_my_stats"
                    onclick="toggleDashBlock(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition shrink-0"
                >
                    <span class="toggle-label">Sembunyikan</span>
                    <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div id="dashBlockMyStats" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3 items-stretch">
                <div class="rounded-xl bg-slate-50/90 border border-slate-200/70 p-3.5 flex flex-col justify-between">
                    <span class="text-[11px] font-medium text-slate-500">Tugas Saya</span>
                    <div class="mt-2">
                        <div class="font-display text-2xl font-extrabold text-slate-800 tabular-nums leading-none">{{ $myStatsData['total'] }}</div>
                        <p class="text-[10.5px] text-slate-400 mt-1">Ditugaskan ke Anda</p>
                    </div>
                </div>

                <div class="rounded-xl bg-emerald-50/60 border border-emerald-200/70 p-3.5 flex flex-col justify-between">
                    <span class="text-[11px] font-medium text-emerald-800">Selesai</span>
                    <div class="mt-2">
                        <div class="font-display text-2xl font-extrabold text-emerald-600 tabular-nums leading-none">{{ $myStatsData['done'] }}</div>
                        <p class="text-[10.5px] text-emerald-700/70 mt-1">Tuntas 100%</p>
                    </div>
                </div>

                <div class="rounded-xl bg-[#eef3fa]/80 border border-[#d6e2f2] p-3.5 flex flex-col justify-between">
                    <span class="text-[11px] font-medium text-[#0f2547]">Diproses dan Terlambat</span>
                    <div class="mt-2">
                        <div class="font-display text-2xl font-extrabold text-[#1b3b6f] tabular-nums leading-none">{{ $myStatsData['in_progress'] }}</div>
                        <p class="text-[10.5px] mt-1 {{ $myStatsData['overdue'] > 0 ? 'text-rose-600 font-semibold' : 'text-[#1b3b6f]/75' }}">
                            {{ $myStatsData['overdue'] }} terlambat aktif
                        </p>
                    </div>
                </div>

                <div class="rounded-xl bg-emerald-50/60 border border-emerald-200/70 p-3.5 flex flex-col justify-between">
                    <span class="text-[11px] font-medium text-emerald-900">Total Poin Saya</span>
                    <div class="mt-2">
                        <div class="flex items-baseline gap-1">
                            <span class="font-display text-2xl font-extrabold text-[#1b3b6f] tabular-nums leading-none">{{ $myStatsData['poin'] }}</span>
                            <span class="text-[11px] font-semibold text-emerald-600">Pts</span>
                        </div>
                        <p class="text-[10.5px] text-emerald-700/80 mt-1">Ketepatan {{ $myStatsData['on_time_pct'] }}%</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">
                        {{ $user->isKepala() ? 'Statistik Member Unit (' . $user->satker_name . ')' : 'Statistik Global & Member Staff' }}
                    </h3>
                    <p class="text-[11px] text-slate-400">
                        {{ $user->isKepala() ? 'Ringkasan beban kerja, ketepatan waktu, dan poin tiap staf di unit Anda' : 'Ringkasan seluruh tugas unit dan capaian poin staf aktif' }}
                    </p>
                </div>
                <button
                    type="button"
                    data-dash-collapse="dashBlockUnitStats"
                    data-storage-key="simontu_dash_unit_stats"
                    onclick="toggleDashBlock(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition shrink-0"
                >
                    <span class="toggle-label">Sembunyikan</span>
                    <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            <div id="dashBlockUnitStats" class="mt-4 space-y-4">
                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3 items-stretch">
                    <a href="{{ route('tasks.index') }}" class="group rounded-xl p-3.5 border border-slate-200/80 hover:border-blue-300 bg-slate-50/50 hover:bg-white transition flex flex-col justify-between">
                        <span class="text-[11px] font-medium text-slate-500">{{ $user->isKepala() ? 'Total Tugas Unit' : 'Total Tugas Global' }}</span>
                        <div class="mt-2">
                            <div class="font-display text-2xl font-extrabold text-slate-800 tabular-nums leading-none">{{ $totalTask }}</div>
                            <p class="text-[10.5px] text-slate-400 mt-1">Seluruh tugas tercatat</p>
                        </div>
                    </a>

                    <a href="{{ route('tasks.index') }}" class="group rounded-xl p-3.5 border border-slate-200/80 hover:border-emerald-300 bg-slate-50/50 hover:bg-white transition flex flex-col justify-between">
                        <span class="text-[11px] font-medium text-slate-500">Tugas Selesai</span>
                        <div class="mt-2">
                            <div class="font-display text-2xl font-extrabold text-emerald-600 tabular-nums leading-none">{{ $doneTask }}</div>
                            <p class="text-[10.5px] text-slate-400 mt-1">Sudah tuntas 100%</p>
                        </div>
                    </a>

                    <a href="{{ route('tasks.index') }}" class="group rounded-xl p-3.5 border border-slate-200/80 hover:border-[#2b4c7e]/40 hover:-translate-y-0.5 hover:shadow-md transition-all duration-200 bg-slate-50/50 hover:bg-white transition flex flex-col justify-between">
                        <span class="text-[11px] font-medium text-slate-500">Sedang Diproses</span>
                        <div class="mt-2">
                            <div class="font-display text-2xl font-extrabold text-[#1b3b6f] tabular-nums leading-none">{{ $progTask }}</div>
                            <p class="text-[10.5px] text-slate-400 mt-1">Aktif dikerjakan</p>
                        </div>
                    </a>

                    <a href="{{ route('monitoring.index') }}" class="group rounded-xl p-3.5 border border-slate-200/80 hover:border-amber-300 bg-slate-50/50 hover:bg-white transition flex flex-col justify-between">
                        <span class="text-[11px] font-medium text-slate-500">Ketepatan Waktu</span>
                        <div class="mt-2">
                            <div class="font-display text-2xl font-extrabold text-slate-800 tabular-nums leading-none">{{ $onTimePct }}%</div>
                            <div class="w-full bg-slate-200/70 h-1.5 rounded-full mt-2 overflow-hidden">
                                <div class="bg-blue-600 h-full rounded-full transition-all duration-300" style="width: {{ $onTimePct }}%"></div>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if(count($memberRows) > 0)
                    <div class="rounded-xl border border-slate-200/80 overflow-hidden">
                        <div class="px-4 py-2.5 bg-slate-50/90 border-b border-slate-100 flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-slate-700">Ringkasan Per Member Staff ({{ count($memberRows) }})</span>
                            <a href="{{ route('monitoring.index') }}" class="text-[11px] font-semibold text-blue-600 hover:underline">Lihat Monitoring Lengkap</a>
                        </div>

                        <div class="md:hidden divide-y divide-slate-100">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($user->isAdmin() ? array_slice($memberRows, 0, 8) : $memberRows as $m)
                                <div class="p-3.5 space-y-2 text-xs">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="min-w-0">
                                            <div class="font-bold text-slate-800 leading-snug break-words">{{ $m['nama'] }}</div>
                                            <div class="text-[11px] text-slate-400 leading-snug break-words">{{ $m['jabatan'] }} | {{ $m['satker_nama'] ?? $m['satker_kode'] }}</div>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-bold text-[11px] tabular-nums shrink-0">{{ $m['poin'] }} Pts</span>
                                    </div>
                                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                                    <div class="grid grid-cols-4 gap-1.5 text-center text-[10.5px]">
                                        <div class="rounded-lg bg-slate-50 py-1.5">
                                            <div class="font-bold text-slate-800 tabular-nums">{{ $m['total'] }}</div>
                                            <div class="text-slate-400">Total</div>
                                        </div>
                                        <div class="rounded-lg bg-emerald-50/70 py-1.5">
                                            <div class="font-bold text-emerald-700 tabular-nums">{{ $m['done'] }}</div>
                                            <div class="text-emerald-600">Selesai</div>
                                        </div>
                                        <div class="rounded-lg bg-blue-50/70 py-1.5">
                                            <div class="font-bold text-blue-700 tabular-nums">{{ $m['in_progress'] }}</div>
                                            <div class="text-blue-600">Proses</div>
                                        </div>
                                        <div class="rounded-lg bg-rose-50/70 py-1.5">
                                            <div class="font-bold text-rose-700 tabular-nums">{{ $m['overdue'] }}</div>
                                            <div class="text-rose-600">Telat</div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Pembungkus tabel responsif agar dapat digulir secara horizontal pada layar kecil --}}
                        <div class="hidden md:block overflow-x-auto">
                            {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                            <table class="w-full text-left border-collapse text-xs">
                                {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                                <thead>
                                    <tr class="bg-white text-[10.5px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                                        <th class="py-2.5 pl-4 pr-3">Nama Staff</th>
                                        <th class="py-2.5 px-3 text-center">Total</th>
                                        <th class="py-2.5 px-3 text-center">Selesai</th>
                                        <th class="py-2.5 px-3 text-center">Diproses</th>
                                        <th class="py-2.5 px-3 text-center">Terlambat</th>
                                        <th class="py-2.5 px-3 w-[150px]">Ketepatan Waktu</th>
                                        <th class="py-2.5 pl-3 pr-4 text-right">Poin Kinerja</th>
                                    </tr>
                                </thead>
                                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                                <tbody class="divide-y divide-slate-100">
                                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                    @foreach($user->isAdmin() ? array_slice($memberRows, 0, 8) : $memberRows as $m)
                                        <tr class="hover:bg-slate-50/70 transition">
                                            <td class="py-2.5 pl-4 pr-3">
                                                <div class="font-semibold text-slate-800">{{ $m['nama'] }}</div>
                                                <div class="text-[11px] text-slate-400 leading-snug break-words">{{ $m['jabatan'] }} | {{ $m['satker_nama'] ?? $m['satker_kode'] }}</div>
                                            </td>
                                            <td class="py-2.5 px-3 text-center font-bold text-slate-700 tabular-nums">{{ $m['total'] }}</td>
                                            <td class="py-2.5 px-3 text-center font-bold text-emerald-600 tabular-nums">{{ $m['done'] }}</td>
                                            <td class="py-2.5 px-3 text-center font-bold text-[#1b3b6f] tabular-nums">{{ $m['in_progress'] }}</td>
                                            <td class="py-2.5 px-3 text-center font-bold {{ $m['overdue'] > 0 ? 'text-rose-600' : 'text-slate-400' }} tabular-nums">{{ $m['overdue'] }}</td>
                                            <td class="py-2.5 px-3">
                                                <div class="flex items-center gap-2">
                                                    <div class="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                                        <div class="h-full rounded-full bg-blue-600" style="width: {{ $m['on_time_pct'] }}%"></div>
                                                    </div>
                                                    <span class="text-[11px] font-bold text-slate-600 tabular-nums w-8 text-right">{{ $m['on_time_pct'] }}%</span>
                                                </div>
                                            </td>
                                            <td class="py-2.5 pl-3 pr-4 text-right whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-bold text-[11px] tabular-nums">
                                                    {{ $m['poin'] }} Pts
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Panel Ringkasan Topik Keluhan Terbanyak (Admin & Kepala Unit) --}}
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Topik Keluhan Terbanyak</h3>
                    <p class="text-[11px] text-slate-400">
                        {{ $user->isKepala() && !$user->isAdmin()
                            ? 'Rekap topik keluhan yang paling sering masuk pada unit ' . ($user->satker_name ?: $user->satker_kode)
                            : 'Rekap topik keluhan yang paling sering dilaporkan di seluruh unit kerja' }}
                    </p>
                </div>
                <button
                    type="button"
                    data-dash-collapse="dashBlockTopTopics"
                    data-storage-key="simontu_dash_top_topics"
                    onclick="toggleDashBlock(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition shrink-0"
                >
                    <span class="toggle-label">Sembunyikan</span>
                    <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>

            <div id="dashBlockTopTopics" class="mt-4">
                @if(empty($topComplaintTopics))
                    <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50/60 px-4 py-6 text-center text-xs text-slate-400">
                        Belum ada data topik keluhan yang tercatat.
                    </div>
                @else
                    @php
                        $leaderTopic = $topComplaintTopics[0];
                        $maxTopicCount = max(1, (int) $leaderTopic['total']);
                        $barColors = [
                            'from-[#0f2547] to-[#2b4c7e]',
                            'from-[#1b3b6f] to-sky-600',
                            'from-sky-500 to-blue-500',
                            'from-emerald-500 to-teal-500',
                            'from-amber-500 to-orange-500',
                            'from-slate-500 to-slate-600',
                        ];
                    @endphp
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
                        <div class="lg:col-span-4 rounded-xl border border-blue-200/80 bg-gradient-to-br from-[#eef3fa]/90 via-slate-50/70 to-white p-4 flex flex-col justify-between gap-3">
                            <div class="space-y-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-blue-600 text-white text-[10px] font-bold tracking-wide uppercase">
                                    Paling Sering Dilaporkan
                                </span>
                                <div class="font-display text-lg sm:text-xl font-extrabold text-slate-900 leading-snug break-words">
                                    {{ $leaderTopic['topik'] }}
                                </div>
                                <p class="text-[11px] text-slate-500 leading-relaxed">
                                    Menjadi jenis keluhan tertinggi dari total <span class="font-semibold text-slate-700 tabular-nums">{{ $topComplaintTotal }}</span> tugas dan laporan tercatat.
                                </p>
                            </div>

                            <div class="pt-3 border-t border-blue-100 space-y-2.5">
                                <div class="flex items-baseline justify-between gap-2">
                                    <div class="text-2xl font-extrabold text-blue-700 tabular-nums">
                                        {{ $leaderTopic['total'] }} <span class="text-xs font-semibold text-slate-500">Laporan</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-lg bg-white border border-blue-200 text-blue-700 text-xs font-bold tabular-nums">
                                        {{ $leaderTopic['pct'] }}%
                                    </span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-semibold">
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/70 tabular-nums">
                                        Selesai: {{ $leaderTopic['done'] }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200/70 tabular-nums">
                                        Berjalan: {{ $leaderTopic['active'] }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-8 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4 flex flex-col justify-between gap-3">
                            <div class="space-y-3">
                                @foreach($topComplaintTopics as $idx => $tp)
                                    @php
                                        $barWidth = max(6, (int) round(($tp['total'] / $maxTopicCount) * 100));
                                        $barClass = $barColors[$idx] ?? 'from-slate-500 to-slate-600';
                                    @endphp
                                    <div class="space-y-1.5">
                                        <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                            <div class="flex items-center gap-2 min-w-0">
                                                <span class="w-5 h-5 rounded-md {{ $idx === 0 ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }} text-[10px] font-bold inline-flex items-center justify-center shrink-0 tabular-nums">
                                                    {{ $idx + 1 }}
                                                </span>
                                                <span class="font-semibold text-slate-800 break-words">{{ $tp['topik'] }}</span>
                                            </div>
                                            <div class="flex items-center gap-2 text-[11px] shrink-0 tabular-nums">
                                                <span class="font-bold text-slate-800">{{ $tp['total'] }} laporan</span>
                                                <span class="px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 font-semibold">{{ $tp['pct'] }}%</span>
                                            </div>
                                        </div>
                                        <div class="w-full h-2 rounded-full bg-slate-200/80 overflow-hidden">
                                            <div class="h-full rounded-full bg-gradient-to-r {{ $barClass }}" style="width: {{ $barWidth }}%"></div>
                                        </div>
                                        <div class="flex flex-wrap items-center justify-between gap-1 text-[10.5px] text-slate-400 tabular-nums">
                                            <span>Selesai: <strong class="text-emerald-600 font-semibold">{{ $tp['done'] }}</strong></span>
                                            <span>Belum Selesai: <strong class="text-amber-600 font-semibold">{{ $tp['active'] }}</strong></span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-2.5 border-t border-slate-200/70 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-400">
                                <span>Menampilkan {{ count($topComplaintTopics) }} dari {{ $totalDistinctTopics }} topik keluhan yang tercatat.</span>
                                <a href="{{ route('tasks.index') }}" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">Lihat Daftar Tugas</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="px-4 sm:px-6 py-4 space-y-3 border-b border-slate-100">
            <div class="flex items-start sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h3 class="text-[15px] font-bold text-slate-800 leading-snug">Daftar Penugasan Terkini</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Pilih baris untuk melihat detail, poin, dan bukti foto</p>
                </div>
                <a href="{{ route('tasks.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-[11px] sm:text-xs font-semibold transition shrink-0 whitespace-nowrap">
                    <svg class="w-3.5 h-3.5 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span class="sm:hidden">Lihat Semua</span>
                    <span class="hidden sm:inline">Buka Task Manager</span>
                </a>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-3 sm:inline-flex sm:flex-wrap items-center gap-1 rounded-xl bg-slate-100/90 p-1 text-[11px] font-semibold">
                <button type="button" onclick="filterRecentTasks('', this)" class="dash-filter-btn w-full sm:w-auto text-center px-2.5 py-1.5 rounded-lg bg-white text-blue-700 shadow-sm transition">Semua</button>
                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                @foreach($dashFilterStatuses as $stLabel)
                    <button type="button" onclick="filterRecentTasks('{{ $stLabel }}', this)" class="dash-filter-btn w-full sm:w-auto text-center px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-800 transition">
                        {{ $stLabel === 'Menunggu Penugasan' ? 'Masuk' : $stLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="recentTaskMobileList" class="md:hidden divide-y divide-slate-100">
            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
            @forelse($recentTasks as $t)
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menyiapkan variabel $unitKode untuk kebutuhan tampilan
                    $unitKode = $t->targetSatker->nama_satker ?? $t->pic?->satker_name ?? '-';
                    // Menyiapkan variabel $picNamesText untuk kebutuhan tampilan
                    $picNamesText = $t->pic_names;
                    // Menghitung total keseluruhan data untuk kartu ringkasan
                    $poinTotal = (int) ($t->poin ?? 10);
                    // Menentukan kelas warna tampilan sesuai kondisi item
                    $badgeClass = match($t->status) {
                        'Selesai'            => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70',
                        'Terlambat'          => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/70',
                        'In Progress'        => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
                        'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70',
                        default              => 'bg-[#eef3fa] text-[#1b3b6f] ring-1 ring-[#d6e2f2]',
                    };
                    // Menentukan kelas warna tampilan sesuai kondisi item
                    $barColor = match($t->status) {
                        'Selesai'            => 'bg-emerald-500',
                        'Terlambat'          => 'bg-rose-500',
                        'In Progress'        => 'bg-blue-600',
                        'Menunggu Penugasan' => 'bg-amber-400',
                        default              => 'bg-[#1b3b6f]',
                    };
                @endphp
                <div
                    class="recent-task-card p-4 space-y-3 active:bg-blue-50/50 cursor-pointer transition"
                    data-status="{{ $t->status }}"
                    data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                    data-judul="{{ $t->judul }}"
                    data-kategori="{{ ($t->jenis ?? '-') . ($t->sub_kategori ? ' | ' . $t->sub_kategori : '') }}"
                    data-unit="{{ $unitKode }}"
                    data-lokasi="{{ $t->lokasi }}"
                    data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                    data-pic="{{ $picNamesText }}"
                    data-poin="{{ $poinTotal }} Poin"
                    data-tanggal="{{ optional($t->tanggal)->format('d/m/Y') ?? '-' }}"
                    data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                    data-progres="{{ $t->progres }}"
                    data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                    data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                    data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                    data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                    onclick="openTaskDetailModal(this)"
                >
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span class="font-mono text-[11px] font-bold text-blue-600 whitespace-nowrap">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold whitespace-nowrap">{{ $unitKode }}</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] text-[10px] font-bold whitespace-nowrap tabular-nums">{{ $poinTotal }} Pts</span>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold whitespace-nowrap shrink-0 {{ $badgeClass }}">
                            {{ $t->status }}
                        </span>
                    </div>

                    <div class="space-y-0.5">
                        <div class="font-semibold text-sm text-slate-800 leading-snug break-words">{{ $t->judul }}</div>
                        <div class="text-[11px] text-slate-500 leading-snug break-words">
                            {{ $t->sub_kategori ?: ($t->jenis ?? '-') }} | <span class="text-slate-400 tabular-nums">{{ optional($t->tanggal)->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2.5 rounded-xl bg-slate-50/90 border border-slate-100 p-2.5 text-[11px]">
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Lokasi</div>
                            <div class="font-medium text-slate-700 mt-0.5 break-words">{{ $t->lokasi }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">PIC</div>
                            <div class="mt-0.5 break-words">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($picNamesText !== 'Belum ditugaskan')
                                    <span class="font-medium text-slate-700">{{ $picNamesText }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-0.5">
                        <div class="flex items-center gap-2 flex-1">
                            <div class="flex-1 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                <div class="{{ $barColor }} h-full rounded-full" style="width: {{ $t->progres }}%"></div>
                            </div>
                            <span class="text-[11px] font-bold text-slate-700 tabular-nums">{{ $t->progres }}%</span>
                        </div>
                        <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-semibold shrink-0">Lihat</span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400 text-xs">Belum ada penugasan tercatat.</div>
            @endforelse
            <div id="recentMobileEmptyFilter" class="hidden py-10 text-center text-slate-400 text-xs">Tidak ada tugas dengan status tersebut.</div>
        </div>

        {{-- Pembungkus tabel responsif agar dapat digulir secara horizontal pada layar kecil --}}
        <div class="hidden md:block overflow-x-auto">
            {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
            <table class="w-full text-left border-collapse">
                {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                <thead>
                    <tr class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                        <th class="py-3.5 pl-5 pr-3 whitespace-nowrap w-[100px]">Tanggal</th>
                        <th class="py-3.5 px-3">Tugas dan Unit</th>
                        <th class="py-3.5 px-3 w-[135px]">Lokasi</th>
                        <th class="py-3.5 px-3 w-[165px]">PIC</th>
                        <th class="py-3.5 px-3 w-[80px]">Poin</th>
                        <th class="py-3.5 px-3 w-[170px]">Progres dan Status</th>
                        <th class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap w-[76px]">Aksi</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody id="recentTaskBody" class="divide-y divide-slate-100 text-xs">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($recentTasks as $t)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menyiapkan variabel $unitKode untuk kebutuhan tampilan
                            $unitKode = $t->targetSatker->nama_satker ?? $t->pic?->satker_name ?? '-';
                            // Menyiapkan variabel $picNamesText untuk kebutuhan tampilan
                            $picNamesText = $t->pic_names;
                            // Menghitung total keseluruhan data untuk kartu ringkasan
                            $poinTotal = (int) ($t->poin ?? 10);
                            // Menentukan kelas warna tampilan sesuai kondisi item
                            $badgeClass = match($t->status) {
                                'Selesai'            => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70',
                                'Terlambat'          => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/70',
                                'In Progress'        => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
                                'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70',
                                default              => 'bg-[#eef3fa] text-[#1b3b6f] ring-1 ring-[#d6e2f2]',
                            };
                            // Menentukan kelas warna tampilan sesuai kondisi item
                            $barColor = match($t->status) {
                                'Selesai'            => 'bg-emerald-500',
                                'Terlambat'          => 'bg-rose-500',
                                'In Progress'        => 'bg-blue-600',
                                'Menunggu Penugasan' => 'bg-amber-400',
                                default              => 'bg-[#1b3b6f]',
                            };
                        @endphp
                        <tr
                            class="recent-task-row hover:bg-blue-50/40 cursor-pointer transition align-top"
                            data-status="{{ $t->status }}"
                            data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                            data-judul="{{ $t->judul }}"
                            data-kategori="{{ ($t->jenis ?? '-') . ($t->sub_kategori ? ' | ' . $t->sub_kategori : '') }}"
                            data-unit="{{ $unitKode }}"
                            data-lokasi="{{ $t->lokasi }}"
                            data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                            data-pic="{{ $picNamesText }}"
                            data-poin="{{ $poinTotal }} Poin"
                            data-tanggal="{{ optional($t->tanggal)->format('d/m/Y') ?? '-' }}"
                            data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                            data-progres="{{ $t->progres }}"
                            data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                            data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                            data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                            data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            onclick="openTaskDetailModal(this)"
                        >
                            <td class="py-3.5 pl-5 pr-3 text-slate-500 font-mono text-[11px] tabular-nums whitespace-nowrap">
                                {{ optional($t->tanggal)->format('d/m/Y') }}
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="font-mono text-[10px] font-bold text-blue-600">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold">{{ $unitKode }}</span>
                                </div>
                                <div class="font-semibold text-slate-800 leading-snug break-words">{{ $t->judul }}</div>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($t->sub_kategori)
                                    <div class="text-[11px] text-slate-500 mt-0.5 leading-snug break-words">{{ $t->sub_kategori }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-slate-600 leading-snug break-words">
                                {{ $t->lokasi }}
                            </td>
                            <td class="py-3.5 px-3 leading-snug break-words">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($picNamesText !== 'Belum ditugaskan')
                                    <span class="text-slate-700 font-medium">{{ $picNamesText }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] font-bold text-[11px] tabular-nums">{{ $poinTotal }} Pts</span>
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold whitespace-nowrap {{ $badgeClass }}">
                                            {{ $t->status }}
                                        </span>
                                        <span class="text-[11px] font-bold text-slate-700 tabular-nums shrink-0">{{ $t->progres }}%</span>
                                    </div>
                                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                        <div class="{{ $barColor }} h-full rounded-full" style="width: {{ $t->progres }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 pl-3 pr-5 text-right whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-100 text-slate-700 hover:text-blue-700 text-[11px] font-semibold transition">
                                    Lihat
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400 text-xs">Belum ada penugasan tercatat.</td>
                        </tr>
                    @endforelse
                    <tr id="recentTableEmptyFilter" class="hidden">
                        <td colspan="7" class="py-10 text-center text-slate-400 text-xs">Tidak ada tugas dengan status tersebut.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="dashTaskDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl max-h-[84dvh] sm:max-h-[90dvh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="dtKode" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm leading-tight">Detail Penugasan</div>
            </div>
            <button type="button" onclick="closeTaskDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2 transition" aria-label="Tutup">&times;</button>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto text-xs flex-1">
            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                <div id="dtJudul" class="font-bold text-slate-800 text-sm leading-snug break-words">-</div>
                <div id="dtKategori" class="text-[11px] text-slate-500 break-words">-</div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit dan Lokasi</div>
                    <div id="dtLokasi" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Pelapor</div>
                    <div id="dtPelapor" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Penanggung Jawab (PIC)</div>
                    <div id="dtPic" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status, Jadwal, dan Poin</div>
                    <div id="dtStatus" class="font-semibold text-blue-700 mt-1 break-words">-</div>
                    <div id="dtPoin" class="text-[11px] font-bold text-[#1b3b6f] mt-0.5">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Uraian Keluhan dan Instruksi</div>
                    <div id="dtDeskripsi" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Hasil Penanganan</div>
                    <div id="dtCatatan" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200/80 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-slate-500">Foto Kondisi Awal (Before)</div>
                    <div id="dtFotoKeluhanBox" class="text-slate-400 italic text-[11px]">Tidak ada foto kondisi awal.</div>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/30 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-emerald-700">Foto Bukti Penyelesaian</div>
                    <div id="dtFotoSelesaiBox" class="text-slate-400 italic text-[11px]">Belum ada foto bukti penyelesaian.</div>
                </div>
            </div>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2 text-xs shrink-0">
            <button type="button" onclick="closeTaskDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold transition">Tutup</button>
            <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">Kelola di Task Manager</a>
        </div>
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    // Menjalankan fungsi applyDashBlockState untuk mendukung interaksi antarmuka
    function applyDashBlockState(btn, collapsed) {
        const target = document.getElementById(btn.dataset.dashCollapse);
        if (!target) return;
        target.classList.toggle('hidden', collapsed);
        const label = btn.querySelector('.toggle-label');
        const chevron = btn.querySelector('.toggle-chevron');
        if (label) label.textContent = collapsed ? 'Tampilkan' : 'Sembunyikan';
        if (chevron) chevron.classList.toggle('rotate-180', collapsed);
    }

    // Menjalankan fungsi toggleDashBlock untuk mendukung interaksi antarmuka
    function toggleDashBlock(btn) {
        const target = document.getElementById(btn.dataset.dashCollapse);
        if (!target) return;
        const willCollapse = !target.classList.contains('hidden');
        applyDashBlockState(btn, willCollapse);
        if (btn.dataset.storageKey) {
            try {
                localStorage.setItem(btn.dataset.storageKey, willCollapse ? '1' : '0');
            } catch (e) {}
        }
    }

    // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-dash-collapse]').forEach((btn) => {
            const key = btn.dataset.storageKey;
            if (!key) return;
            try {
                if (localStorage.getItem(key) === '1') {
                    applyDashBlockState(btn, true);
                }
            } catch (e) {}
        });
    });

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function filterRecentTasks(status, tombolAktif) {
        document.querySelectorAll('.dash-filter-btn').forEach((btn) => {
            btn.className = 'dash-filter-btn w-full sm:w-auto text-center px-2.5 py-1.5 rounded-lg text-slate-600 hover:text-slate-800 transition';
        });
        if (tombolAktif) {
            tombolAktif.className = 'dash-filter-btn w-full sm:w-auto text-center px-2.5 py-1.5 rounded-lg bg-white text-blue-700 shadow-sm transition';
        }

        const tableRows = document.querySelectorAll('#recentTaskBody .recent-task-row');
        const mobileCards = document.querySelectorAll('#recentTaskMobileList .recent-task-card');
        let visibleCount = 0;

        tableRows.forEach((row) => {
            const match = status === '' || row.dataset.status === status;
            row.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });

        mobileCards.forEach((card) => {
            const match = status === '' || card.dataset.status === status;
            card.classList.toggle('hidden', !match);
        });

        const total = tableRows.length || mobileCards.length;
        const emptyTable = document.getElementById('recentTableEmptyFilter');
        const emptyMobile = document.getElementById('recentMobileEmptyFilter');
        if (emptyTable) emptyTable.classList.toggle('hidden', total === 0 || visibleCount > 0);
        if (emptyMobile) emptyMobile.classList.toggle('hidden', total === 0 || visibleCount > 0);
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function renderDashPhoto(containerId, url, emptyText) {
        const box = document.getElementById(containerId);
        if (!box) return;
        if (url) {
            box.innerHTML = `<a href="${url}" target="_blank" rel="noopener" class="block group">
                <img src="${url}" alt="Bukti foto" class="w-full h-40 object-cover rounded-lg border border-slate-200 group-hover:opacity-90 transition">
                <span class="block text-[10px] text-blue-600 font-semibold mt-1.5 group-hover:underline">Perbesar gambar</span>
            </a>`;
        } else {
            box.innerHTML = `<span class="text-slate-400 italic text-[11px]">${emptyText}</span>`;
        }
    }

    // Mengelola interaksi panel dan pengiriman pesan Asisten AI SIMONTU
    function openTaskDetailModal(row) {
        const modal = document.getElementById('dashTaskDetailModal');
        document.getElementById('dtKode').textContent      = row.dataset.tiket || '-';
        document.getElementById('dtJudul').textContent     = row.dataset.judul || '-';
        document.getElementById('dtKategori').textContent  = 'Kategori: ' + (row.dataset.kategori || '-');
        document.getElementById('dtLokasi').textContent    = (row.dataset.unit || '-') + ' — ' + (row.dataset.lokasi || '-');
        document.getElementById('dtPelapor').textContent   = row.dataset.pelapor || '-';
        document.getElementById('dtPic').textContent       = row.dataset.pic || '-';
        const tglMulai = row.dataset.tanggal || '-';
        const tglBatas = row.dataset.deadline || '-';
        const jadwalTeks = (tglBatas && tglBatas !== '-') ? (tglMulai + ' s.d. ' + tglBatas) : tglMulai;
        document.getElementById('dtStatus').textContent    = (row.dataset.status || '-') + ' (' + (row.dataset.progres || '0') + '%) | ' + jadwalTeks;
        document.getElementById('dtPoin').textContent      = row.dataset.poin || '-';
        document.getElementById('dtDeskripsi').textContent = row.dataset.deskripsi || '-';
        document.getElementById('dtCatatan').textContent   = row.dataset.catatan || '-';

        renderDashPhoto('dtFotoKeluhanBox', row.dataset.fotoKeluhan, 'Tidak ada foto kondisi awal.');
        renderDashPhoto('dtFotoSelesaiBox', row.dataset.fotoSelesai, 'Belum ada foto bukti penyelesaian.');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Mengelola interaksi panel dan pengiriman pesan Asisten AI SIMONTU
    function closeTaskDetailModal() {
        const modal = document.getElementById('dashTaskDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('dashTaskDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'dashTaskDetailModal') closeTaskDetailModal();
    });
    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeTaskDetailModal();
    });
</script>
@endpush