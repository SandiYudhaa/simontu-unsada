<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Pengguna Online &amp; Aktivitas — SIMONTU UNSADA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 36%),
                        radial-gradient(circle at bottom left, rgba(99, 102, 241, 0.07), transparent 40%),
                        #f8fafc;
        }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hero-grad {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #3730a3 100%);
        }
        .btn-primary-grad {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        }
        .btn-primary-grad:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #4338ca 100%);
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <div class="max-w-6xl mx-auto px-3.5 sm:px-6 py-4 sm:py-8 space-y-5">

        {{-- Hero Header --}}
        <div class="hero-grad relative overflow-hidden rounded-3xl shadow-lg shadow-blue-950/10 p-5 sm:p-7 text-white">
            <div class="pointer-events-none absolute -top-20 -right-16 w-64 h-64 rounded-full bg-blue-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-16 w-64 h-64 rounded-full bg-indigo-400/15 blur-3xl"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-2 min-w-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold tracking-wide text-blue-100">
                        <span>SIMONTU UNSADA</span>
                        <span class="text-white/30">|</span>
                        <span>Monitor Sesi &amp; Aktivitas</span>
                    </div>
                    <h1 class="font-display text-xl sm:text-2xl lg:text-[26px] font-extrabold tracking-tight leading-snug">
                        Monitor Pengguna Online &amp; Aktivitas
                    </h1>
                    <p class="text-xs sm:text-[13px] text-blue-100/80 leading-relaxed max-w-2xl">
                        Pantau sesi login aktif dan catatan aktivitas pada Sistem Monitoring Kinerja dan Tugas (SIMONTU) Universitas Darma Persada secara langsung.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 text-xs font-semibold text-white tabular-nums">
                        <svg class="w-4 h-4 text-blue-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                        <span id="liveWibClock">--:--:-- WIB</span>
                    </div>
                    <button
                        type="button"
                        onclick="window.location.reload()"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Muat Ulang (<span id="refreshCountdown" class="tabular-nums">30</span>d)</span>
                    </button>
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white text-blue-900 hover:bg-blue-50 text-xs font-bold shadow-sm transition"
                    >
                        <span>Masuk SIMONTU</span>
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800 flex items-center gap-2.5 shadow-xs">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- 3 Kartu Statistik --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-emerald-200/80 shadow-sm p-4 sm:p-5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-emerald-700">Pengguna Online</div>
                    <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['aktor_aktif'] }}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500">Sesi login aktif saat ini</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-blue-200/70 shadow-sm p-4 sm:p-5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-blue-700">Aktivitas Hari Ini</div>
                    <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['hari_ini'] }}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500">Tercatat 24 Jam</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-violet-200/70 shadow-sm p-4 sm:p-5 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="text-[11px] font-bold uppercase tracking-wide text-violet-700">Aktivitas Minggu Ini</div>
                    <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['minggu_ini'] }}</div>
                    <div class="mt-0.5 text-[11px] text-slate-500">Tercatat setiap hari</div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-violet-50 border border-violet-100 text-violet-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Panel Daftar Pengguna Sedang Online --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-slate-800">Daftar Pengguna Sedang Online</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan akun dengan sesi aktif beserta tombol untuk mengakhiri sesi.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold tabular-nums">
                    {{ $onlineRows->count() }} Online
                </span>
            </div>

            @if($onlineRows->isEmpty())
                <div class="px-6 py-10 text-center text-xs text-slate-400">
                    Saat ini tidak ada pengguna yang sedang login aktif.
                </div>
            @else
                {{-- Mobile Cards --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @foreach($onlineRows as $row)
                        @php
                            $initial = mb_strtoupper(mb_substr(trim((string) $row['nama']), 0, 1)) ?: 'U';
                        @endphp
                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                        {{ $initial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-slate-800 text-sm leading-snug break-words">{{ $row['nama'] }}</div>
                                        <div class="text-[11px] text-slate-500 break-all">{{ $row['nidn_nip'] }}</div>
                                    </div>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold shrink-0">
                                    Online
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-1.5 text-[11px]">
                                <span class="px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 font-semibold">{{ $row['unit'] }}</span>
                                <span class="px-2.5 py-0.5 rounded-lg bg-blue-50 text-blue-700 font-semibold">{{ $row['role'] }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-slate-100">
                                <span class="text-[11px] text-slate-400 tabular-nums">{{ $row['last_active'] }}</span>
                                <button
                                    type="button"
                                    data-action="{{ route('activity.publik.logout', $row['id']) }}"
                                    data-nama="{{ $row['nama'] }}"
                                    onclick="openLogoutConfirmModal(this)"
                                    class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition shrink-0"
                                >
                                    Logout
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Desktop Table --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50/90 text-[11px] uppercase tracking-wide text-slate-500 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-3 font-bold">Pengguna</th>
                                <th class="px-5 py-3 font-bold">Unit Kerja</th>
                                <th class="px-5 py-3 font-bold">Role</th>
                                <th class="px-5 py-3 font-bold">Aktivitas Sesi</th>
                                <th class="px-5 py-3 font-bold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($onlineRows as $row)
                                @php
                                    $initial = mb_strtoupper(mb_substr(trim((string) $row['nama']), 0, 1)) ?: 'U';
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-xs">
                                                {{ $initial }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="font-bold text-slate-800 break-words">{{ $row['nama'] }}</div>
                                                <div class="text-[11px] text-slate-400 break-all">{{ $row['nidn_nip'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 font-semibold text-[11px]">{{ $row['unit'] }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 font-semibold text-[11px]">{{ $row['role'] }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-600 tabular-nums">
                                        {{ $row['last_active'] }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <button
                                            type="button"
                                            data-action="{{ route('activity.publik.logout', $row['id']) }}"
                                            data-nama="{{ $row['nama'] }}"
                                            onclick="openLogoutConfirmModal(this)"
                                            class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition"
                                        >
                                            Logout
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Panel Riwayat Aktivitas dengan Filter & Pagination --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm sm:text-base font-bold text-slate-800">Riwayat Aktivitas Sistem</h2>
                        <p class="text-[11px] text-slate-400 mt-0.5">Menampilkan catatan aktivitas terbaru secara kronologis dengan navigasi halaman.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold tabular-nums">
                        Total {{ number_format($logs->total(), 0, ',', '.') }} Catatan
                    </span>
                </div>

                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('activity.publik') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 text-xs">
                    <div class="sm:col-span-5">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama pengguna, modul, atau rincian aktivitas..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <select
                            name="modul"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        >
                            <option value="">Semua Modul</option>
                            @foreach($modulOptions as $mOpt)
                                <option value="{{ $mOpt }}" @selected($modul === $mOpt)>{{ $mOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <select
                            name="per_page"
                            onchange="this.form.submit()"
                            aria-label="Jumlah baris per halaman"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold tabular-nums outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                        >
                            @foreach([15, 25, 50, 100] as $opt)
                                <option value="{{ $opt }}" @selected($perPage === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-1.5">
                        <button type="submit" class="flex-1 px-3 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-xs transition">
                            Terapkan
                        </button>
                        @if($search !== '' || $modul !== '')
                            <a href="{{ route('activity.publik') }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            @if($logs->isEmpty())
                <div class="px-6 py-10 text-center text-xs text-slate-400">
                    Tidak ada catatan aktivitas yang sesuai dengan filter.
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                        @php
                            $act = (string) $log->aktivitas;
                            $badgeClass = match (true) {
                                str_contains($act, 'Gagal') || str_contains($act, 'Hapus') => 'bg-rose-50 text-rose-700 border-rose-200',
                                str_contains($act, 'Login') || str_contains($act, 'Tambah') => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                str_contains($act, 'Logout') => 'bg-amber-50 text-amber-700 border-amber-200',
                                default => 'bg-blue-50 text-blue-700 border-blue-200',
                            };
                            $actorInit = mb_strtoupper(mb_substr(trim((string) $log->actor_name), 0, 1)) ?: 'S';
                        @endphp
                        <div class="px-4 sm:px-6 py-3.5 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 text-xs">
                            <div class="flex items-start gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-600 font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $actorInit }}
                                </div>
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-slate-800">{{ $log->actor_name }}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $log->modul }}</span>
                                        <span class="px-2 py-0.5 rounded-md border text-[10px] font-semibold {{ $badgeClass }}">{{ $log->aktivitas }}</span>
                                    </div>
                                    <div class="text-slate-600 leading-relaxed break-words">{{ $log->rincian }}</div>
                                </div>
                            </div>
                            <div class="pl-11 sm:pl-0 text-[11px] text-slate-400 tabular-nums shrink-0">
                                {{ optional($log->created_at)->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Footer Pagination --}}
                @php
                    $curPage  = $logs->currentPage();
                    $lastPage = $logs->lastPage();
                    $startWin = max(1, $curPage - 2);
                    $endWin   = min($lastPage, $curPage + 2);
                @endphp
                <div class="px-4 sm:px-6 py-3.5 bg-slate-50/80 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="text-[11px] text-slate-500 text-center sm:text-left tabular-nums">
                        Menampilkan <span class="font-semibold text-slate-700">{{ $logs->firstItem() }}</span> sampai <span class="font-semibold text-slate-700">{{ $logs->lastItem() }}</span> dari <span class="font-semibold text-slate-700">{{ number_format($logs->total(), 0, ',', '.') }}</span> aktivitas (Halaman {{ $curPage }} dari {{ $lastPage }})
                    </div>

                    <div class="flex flex-wrap items-center justify-center sm:justify-end gap-1.5 tabular-nums">
                        @if($curPage > 1)
                            <a href="{{ $logs->url(1) }}" title="Halaman Pertama" class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold transition">&laquo;</a>
                            <a href="{{ $logs->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold transition">Sebelumnya</a>
                        @else
                            <span class="px-2.5 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">&laquo;</span>
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">Sebelumnya</span>
                        @endif

                        @for($p = $startWin; $p <= $endWin; $p++)
                            @if($p === $curPage)
                                <span class="px-3 py-1.5 rounded-lg btn-primary-grad text-white font-bold shadow-xs">{{ $p }}</span>
                            @else
                                <a href="{{ $logs->url($p) }}" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold transition">{{ $p }}</a>
                            @endif
                        @endfor

                        @if($curPage < $lastPage)
                            <a href="{{ $logs->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold transition">Berikutnya</a>
                            <a href="{{ $logs->url($lastPage) }}" title="Halaman Terakhir" class="px-2.5 py-1.5 rounded-lg bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold transition">&raquo;</a>
                        @else
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">Berikutnya</span>
                            <span class="px-2.5 py-1.5 rounded-lg bg-slate-100 border border-slate-200 text-slate-400 font-semibold cursor-not-allowed">&raquo;</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    <div id="logoutConfirmModal" onclick="if(event.target === this) closeLogoutConfirmModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-xs p-4">
        <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Akhiri Sesi Pengguna</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Apakah Anda yakin ingin mengeluarkan sesi aktif <span id="logoutTargetName" class="font-bold text-slate-800">-</span>?
                </p>
            </div>
            <form id="logoutConfirmForm" method="POST" class="px-5 py-4 bg-slate-50 flex items-center justify-end gap-2">
                @csrf
                <button type="button" onclick="closeLogoutConfirmModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-semibold transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                    Ya, Logout Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        function updateClock() {
            const el = document.getElementById('liveWibClock');
            if (!el) return;
            const now = new Date();
            const fmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            });
            el.textContent = fmt.format(now).replace(/\./g, ':') + ' WIB';
        }
        updateClock();
        setInterval(updateClock, 1000);

        let secondsLeft = 30;
        setInterval(() => {
            const modal = document.getElementById('logoutConfirmModal');
            const activeTag = document.activeElement ? document.activeElement.tagName : '';
            if ((modal && !modal.classList.contains('hidden')) || activeTag === 'INPUT' || activeTag === 'SELECT') return;
            secondsLeft--;
            const el = document.getElementById('refreshCountdown');
            if (el) el.textContent = String(Math.max(0, secondsLeft));
            if (secondsLeft <= 0) {
                window.location.reload();
            }
        }, 1000);

        function openLogoutConfirmModal(btn) {
            const modal = document.getElementById('logoutConfirmModal');
            const form  = document.getElementById('logoutConfirmForm');
            const name  = document.getElementById('logoutTargetName');
            if (!modal || !form) return;
            form.action = btn.dataset.action || '';
            if (name) name.textContent = btn.dataset.nama || 'pengguna ini';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutConfirmModal() {
            const modal = document.getElementById('logoutConfirmModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLogoutConfirmModal();
        });
    </script>
</body>
</html>