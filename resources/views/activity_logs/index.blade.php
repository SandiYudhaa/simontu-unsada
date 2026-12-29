@extends('layouts.app')

@section('title', 'Riwayat Aktivitas')
@section('page_title', 'Riwayat Aktivitas')
@section('page_subtitle', 'Pemantauan aktivitas pengguna secara kronologis pada Sistem Monitoring Kinerja dan Tugas (SIMONTU)')

@section('content')
@php
    $namaBulan = [
        1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
        5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
        9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
    ];

    $badgeClass = function (string $act): string {
        return match ($act) {
            'Login'       => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Gagal Login' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Logout'      => 'bg-slate-100 text-slate-700 border-slate-200',
            'Ganti Role'  => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'Daftar Akun' => 'bg-sky-50 text-sky-700 border-sky-200',
            'Reset Sandi' => 'bg-orange-50 text-orange-700 border-orange-200',
            'Presensi'       => 'bg-cyan-50 text-cyan-700 border-cyan-200',
            'Presensi Gagal' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Tambah'      => 'bg-blue-50 text-blue-700 border-blue-200',
            'Edit'        => 'bg-amber-50 text-amber-800 border-amber-200',
            'Hapus'       => 'bg-rose-50 text-rose-700 border-rose-200',
            'Pengaturan'  => 'bg-purple-50 text-purple-700 border-purple-200',
            'Export'      => 'bg-teal-50 text-teal-700 border-teal-200',
            default       => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    };

    $hasActiveFilter = $search !== '' || $modul !== '' || $aktivitas !== '' || $dari !== '' || $sampai !== '';
@endphp

<div class="space-y-5 pb-20 sm:pb-10">
    {{-- Ringkasan Statistik Audit --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
            <div class="text-[11px] font-bold uppercase tracking-wide text-slate-500">Total Aktivitas</div>
            <div class="mt-1.5 text-2xl font-display font-bold text-slate-900 tabular-nums">{{ number_format($summary['total']) }}</div>
            <div class="mt-1 text-[11px] text-slate-400">Seluruh catatan tersimpan</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
            <div class="text-[11px] font-bold uppercase tracking-wide text-blue-600">Aktivitas Hari Ini</div>
            <div class="mt-1.5 text-2xl font-display font-bold text-blue-700 tabular-nums">{{ number_format($summary['hari_ini']) }}</div>
            <div class="mt-1 text-[11px] text-slate-400">Tercatat 24 Jam</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4">
            <div class="text-[11px] font-bold uppercase tracking-wide text-indigo-600">Minggu Ini</div>
            <div class="mt-1.5 text-2xl font-display font-bold text-indigo-700 tabular-nums">{{ number_format($summary['minggu_ini']) }}</div>
            <div class="mt-1 text-[11px] text-slate-400">Tercatat setiap hari</div>
        </div>
        <div class="bg-white rounded-2xl border border-emerald-200/80 shadow-sm p-4">
            <div class="text-[11px] font-bold uppercase tracking-wide text-emerald-700">Pengguna Aktif</div>
            <div class="mt-1.5 text-2xl font-display font-bold text-emerald-700 tabular-nums">{{ number_format($summary['aktor_aktif']) }}</div>
            <div class="mt-1 text-[11px] text-slate-500">Sedang masuk dalam sesi saat ini</div>
        </div>
    </div>

    {{-- Panel Utama Riwayat Aktivitas (Read-Only) --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-sm sm:text-base font-display font-bold text-slate-900">Log Aktivitas Sistem</h2>
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 border border-slate-200 text-slate-600 text-[10.5px] font-semibold">Read-Only</span>
                </div>
                <p class="text-xs text-slate-500 mt-0.5">Seluruh catatan aktivitas bersifat hanya baca (read-only) untuk menjaga keaslian data audit sistem.</p>
            </div>
            <div class="text-xs font-medium text-slate-500 tabular-nums shrink-0">
                Menampilkan {{ $logs->firstItem() ?? 0 }} - {{ $logs->lastItem() ?? 0 }} dari {{ number_format($logs->total()) }} catatan
            </div>
        </div>

        {{-- Filter & Pencarian --}}
        <form method="GET" action="{{ route('activity.index') }}" class="p-4 sm:p-5 bg-slate-50/75 border-b border-slate-100 space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 text-xs">
                <div class="sm:col-span-2 lg:col-span-4 min-w-0">
                    <label for="logSearch" class="block text-[11px] font-semibold text-slate-600 mb-1">Pencarian</label>
                    <input
                        id="logSearch"
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari nama pengguna, aktivitas, rincian, atau alamat IP..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                    >
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <label for="logModul" class="block text-[11px] font-semibold text-slate-600 mb-1">Modul</label>
                    <select id="logModul" name="modul" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 outline-none focus:border-blue-500">
                        <option value="">Semua Modul</option>
                        @foreach($modulOptions as $mOpt)
                            <option value="{{ $mOpt }}" {{ $modul === $mOpt ? 'selected' : '' }}>{{ $mOpt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <label for="logAktivitas" class="block text-[11px] font-semibold text-slate-600 mb-1">Aktivitas</label>
                    <select id="logAktivitas" name="aktivitas" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 outline-none focus:border-blue-500">
                        <option value="">Semua Aktivitas</option>
                        @foreach($aktivitasOptions as $aOpt)
                            <option value="{{ $aOpt }}" {{ $aktivitas === $aOpt ? 'selected' : '' }}>{{ $aOpt }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <label for="logDari" class="block text-[11px] font-semibold text-slate-600 mb-1">Dari Tanggal</label>
                    <input id="logDari" type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 outline-none focus:border-blue-500">
                </div>

                <div class="lg:col-span-2 min-w-0">
                    <label for="logSampai" class="block text-[11px] font-semibold text-slate-600 mb-1">Sampai Tanggal</label>
                    <input id="logSampai" type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs text-slate-700 outline-none focus:border-blue-500">
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2.5 pt-1">
                <div class="flex items-center gap-2 text-xs text-slate-600">
                    <label for="logPerPage" class="font-medium">Tampilkan:</label>
                    <select id="logPerPage" name="per_page" onchange="this.form.submit()" class="rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 tabular-nums outline-none focus:border-blue-500">
                        @foreach([15, 25, 50, 100] as $pp)
                            <option value="{{ $pp }}" {{ $perPage === $pp ? 'selected' : '' }}>{{ $pp }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    @if($hasActiveFilter)
                        <a href="{{ route('activity.index') }}" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-600 text-xs font-semibold transition">
                            Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold shadow-sm transition">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        {{-- Tampilan Tabel Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3 w-36">Waktu</th>
                        <th class="px-4 py-3 w-32">Aktivitas</th>
                        <th class="px-4 py-3 w-48">Modul / Objek</th>
                        <th class="px-4 py-3">Rincian</th>
                        <th class="px-4 py-3 w-52">Oleh</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($logs as $log)
                        @php
                            $ts = $log->created_at ? $log->created_at->copy()->timezone('Asia/Jakarta') : null;
                            $tglFmt = $ts ? ($ts->day . ' ' . ($namaBulan[$ts->month] ?? $ts->format('M')) . ' ' . $ts->year) : '-';
                            $jamFmt = $ts ? $ts->format('H:i:s') . ' WIB' : '';
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                <div class="font-semibold text-slate-800 tabular-nums">{{ $tglFmt }}</div>
                                <div class="text-[11px] text-slate-400 tabular-nums mt-0.5">{{ $jamFmt }}</div>
                            </td>
                            <td class="px-4 py-3.5 align-top whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-[11px] font-semibold {{ $badgeClass($log->aktivitas) }}">
                                    {{ $log->aktivitas }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="font-semibold text-slate-800">{{ $log->modul }}</div>
                                @if($log->objek)
                                    <div class="text-[11px] text-slate-500 mt-0.5 break-words">{{ $log->objek }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 align-top text-slate-700 leading-relaxed break-words">
                                {{ $log->rincian }}
                            </td>
                            <td class="px-4 py-3.5 align-top">
                                <div class="font-semibold text-slate-800 break-words">{{ $log->actor_name }}</div>
                                <div class="mt-1 flex flex-wrap items-center gap-1.5 text-[11px] text-slate-400">
                                    @if($log->actor_role)
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">{{ $log->actor_role }}</span>
                                    @endif
                                    @if($log->ip_address)
                                        <span class="font-mono text-[10.5px]">{{ $log->ip_address }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-400">
                                <div class="text-sm font-semibold text-slate-600">Belum ada riwayat aktivitas</div>
                                <p class="text-xs mt-1">Catatan aktivitas akan muncul secara otomatis saat pengguna berinteraksi dengan sistem.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Kartu Mobile --}}
        <div class="md:hidden divide-y divide-slate-100">
            @forelse($logs as $log)
                @php
                    $ts = $log->created_at ? $log->created_at->copy()->timezone('Asia/Jakarta') : null;
                    $tglFmt = $ts ? ($ts->day . ' ' . ($namaBulan[$ts->month] ?? $ts->format('M')) . ' ' . $ts->year . ', ' . $ts->format('H:i') . ' WIB') : '-';
                @endphp
                <div class="p-4 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $badgeClass($log->aktivitas) }}">
                            {{ $log->aktivitas }}
                        </span>
                        <span class="text-[11px] font-medium text-slate-400 tabular-nums">{{ $tglFmt }}</span>
                    </div>
                    <div>
                        <div class="text-xs font-bold text-slate-800">
                            {{ $log->modul }}@if($log->objek) - <span class="font-semibold text-slate-600">{{ $log->objek }}</span>@endif
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed mt-1 break-words">{{ $log->rincian }}</p>
                    </div>
                    <div class="pt-1 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="font-semibold text-slate-700">{{ $log->actor_name }}</span>
                            @if($log->actor_role)
                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-medium">{{ $log->actor_role }}</span>
                            @endif
                        </div>
                        @if($log->ip_address)
                            <span class="font-mono text-[10.5px] text-slate-400">{{ $log->ip_address }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-slate-400">
                    <div class="text-sm font-semibold text-slate-600">Belum ada riwayat aktivitas</div>
                    <p class="text-xs mt-1">Catatan aktivitas akan muncul secara otomatis saat pengguna berinteraksi dengan sistem.</p>
                </div>
            @endforelse
        </div>

        {{-- Navigasi Halaman Bahasa Indonesia (Sebelumnya, Tombol Angka 1, 2, 3, ..., Berikutnya) --}}
        @if($logs->hasPages())
            @php
                $curPage  = $logs->currentPage();
                $lastPage = $logs->lastPage();
                $pageItems = [];
                if ($lastPage <= 7) {
                    $pageItems = range(1, $lastPage);
                } else {
                    $pageItems[] = 1;
                    $startWin = max(2, $curPage - 1);
                    $endWin   = min($lastPage - 1, $curPage + 1);
                    if ($startWin > 2) {
                        $pageItems[] = '...';
                    }
                    for ($p = $startWin; $p <= $endWin; $p++) {
                        $pageItems[] = $p;
                    }
                    if ($endWin < $lastPage - 1) {
                        $pageItems[] = '...';
                    }
                    $pageItems[] = $lastPage;
                }
            @endphp
            <div class="px-4 sm:px-5 py-3.5 border-t border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-xs text-slate-500 tabular-nums">
                    Halaman <span class="font-semibold text-slate-700">{{ $curPage }}</span> dari <span class="font-semibold text-slate-700">{{ $lastPage }}</span>
                    ({{ number_format($logs->total()) }} catatan)
                </div>

                <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5">
                    @if($logs->onFirstPage())
                        <span title="Halaman pertama" class="px-2.5 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed select-none">
                            &laquo;
                        </span>
                        <span class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed select-none">
                            Sebelumnya
                        </span>
                    @else
                        <a href="{{ $logs->url(1) }}" title="Halaman pertama" class="px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold shadow-xs transition">
                            &laquo;
                        </a>
                        <a href="{{ $logs->previousPageUrl() }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold shadow-xs transition">
                            Sebelumnya
                        </a>
                    @endif

                    @foreach($pageItems as $item)
                        @if($item === '...')
                            <span class="px-2 py-2 text-xs font-semibold text-slate-400 select-none">...</span>
                        @elseif($item === $curPage)
                            <span aria-current="page" class="min-w-[34px] text-center px-2.5 py-2 rounded-xl border border-blue-600 bg-blue-600 text-white text-xs font-bold tabular-nums shadow-xs">
                                {{ $item }}
                            </span>
                        @else
                            <a href="{{ $logs->url($item) }}" class="min-w-[34px] text-center px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700 text-slate-700 text-xs font-semibold tabular-nums transition">
                                {{ $item }}
                            </a>
                        @endif
                    @endforeach

                    @if($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold shadow-xs transition">
                            Berikutnya
                        </a>
                        <a href="{{ $logs->url($lastPage) }}" title="Halaman terakhir (terbaru)" class="px-2.5 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold shadow-xs transition">
                            &raquo;
                        </a>
                    @else
                        <span class="px-3 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-400 text-xs font-semibold cursor-not-allowed select-none">
                            Berikutnya
                        </span>
                        <span title="Halaman terakhir (terbaru)" class="px-2.5 py-2 rounded-xl border border-slate-200 bg-slate-100 text-slate-400 text-xs font-bold cursor-not-allowed select-none">
                            &raquo;
                        </span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection