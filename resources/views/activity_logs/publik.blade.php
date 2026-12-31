<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Sesi dan Aktivitas - SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-unsada.png') }}?v=2">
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
            background-color: #f8fafc;
            background-image:
                linear-gradient(to bottom, rgba(248, 250, 252, 0.92), rgba(241, 245, 249, 0.95)),
                url("{{ asset('images/bg-menu.png') }}");
            background-attachment: fixed;
            background-size: auto;
        }
        .font-display { font-family: 'Plus Jakarta Sans', sans-serif; }
        .btn-primary-grad {
            background: linear-gradient(135deg, #0f2547 0%, #1b3b6f 55%, #2b4c7e 100%);
        }
        .btn-primary-grad:hover {
            background: linear-gradient(135deg, #0b1c36 0%, #16315c 55%, #233f6b 100%);
        }
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.8rem center;
            background-size: 0.9rem 0.9rem;
            padding-right: 2.2rem !important;
        }
    </style>
</head>
<body class="min-h-screen text-slate-800 antialiased">
    <div class="max-w-6xl mx-auto px-3.5 sm:px-6 py-4 sm:py-7 space-y-4 sm:space-y-5">

        {{-- Hero Header dengan Background Kampus UNSADA --}}
        <header class="relative overflow-hidden rounded-3xl bg-[#090d16] text-white shadow-xl shadow-slate-900/15 border border-slate-800/40">
            <img
                src="{{ asset('images/unsada.png') }}"
                onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
                alt="Kampus UNSADA"
                class="absolute inset-0 w-full h-full object-cover object-center opacity-50 scale-105 pointer-events-none select-none"
            >
            <div class="absolute inset-0 bg-gradient-to-br from-[#090d16]/85 via-[#0f172a]/72 to-[#090d16]/88 pointer-events-none"></div>

            <div class="relative p-4 sm:p-6 lg:p-7">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white p-1.5 shadow-lg ring-4 ring-white/15 shrink-0 flex items-center justify-center">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                                alt="Logo UNSADA"
                                class="w-full h-full object-contain"
                            >
                        </div>
                        <div class="min-w-0 space-y-1">
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-950/45 backdrop-blur-sm border border-white/15 text-[10px] sm:text-[11px] font-semibold tracking-wide text-slate-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                                <span>SIMONTU UNSADA</span>
                            </div>
                            <h1 class="font-display text-lg sm:text-2xl font-extrabold tracking-tight leading-tight drop-shadow-sm">
                                Monitor Sesi dan Aktivitas
                            </h1>
                            <p class="text-[11px] sm:text-xs text-slate-100/90 leading-snug drop-shadow-sm">
                                Sistem Monitoring Kinerja dan Tugas (SIMONTU)
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 shrink-0">
                        <div class="h-10 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-slate-950/60 backdrop-blur-md border border-white/15 text-[11px] sm:text-xs font-semibold text-white tabular-nums">
                            <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                            </svg>
                            <span id="liveWibClock">--:--:-- WIB</span>
                        </div>

                        <button
                            id="autoRefreshToggleBtn"
                            type="button"
                            onclick="toggleAutoRefresh()"
                            class="h-10 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-slate-950/55 hover:bg-slate-950/75 backdrop-blur-md border border-white/20 text-[11px] sm:text-xs font-semibold text-white transition"
                        >
                            <svg class="w-3.5 h-3.5 text-emerald-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            <span id="autoRefreshLabel" class="tabular-nums">Auto 30d</span>
                        </button>

                        <button
                            type="button"
                            onclick="window.location.reload()"
                            class="h-10 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-slate-950/55 hover:bg-slate-950/75 backdrop-blur-md border border-white/20 text-[11px] sm:text-xs font-semibold text-white transition"
                        >
                            <span>Muat Ulang</span>
                        </button>

                        <a
                            href="{{ route('login') }}"
                            class="h-10 inline-flex items-center justify-center px-4 rounded-xl bg-white text-[#0f2547] hover:bg-[#eef3fa] text-[11px] sm:text-xs font-bold shadow-sm transition"
                        >
                            Masuk SIMONTU
                        </a>
                    </div>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800 flex items-center gap-2.5 shadow-sm">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs font-semibold text-rose-800 flex items-center gap-2.5 shadow-sm">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- 3 Kartu Statistik (Bento Ringkas dan Bersih) --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            <div class="col-span-2 sm:col-span-1 bg-white/95 backdrop-blur-sm rounded-2xl border border-emerald-200/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 p-4 sm:p-5">
                <div class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-wide text-emerald-700">Pengguna Online</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['aktor_aktif'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Sesi login aktif saat ini</div>
            </div>

            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-[#d6e2f2] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 p-4 sm:p-5">
                <div class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-wide text-[#1b3b6f]">Hari Ini</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['hari_ini'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Tercatat 24 jam terakhir</div>
            </div>

            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 p-4 sm:p-5">
                <div class="text-[10.5px] sm:text-[11px] font-bold uppercase tracking-wide text-slate-600">Minggu Ini</div>
                <div class="mt-1.5 text-2xl sm:text-3xl font-extrabold text-slate-900 tabular-nums">{{ $summary['minggu_ini'] }}</div>
                <div class="mt-1 text-[11px] text-slate-500">Aktivitas 7 hari terakhir</div>
            </div>
        </div>

        {{-- Panel Daftar Pengguna Sedang Online --}}
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div id="pubOnlineHeader" class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <h2 class="text-sm sm:text-base font-bold text-slate-800">Daftar Pengguna Sedang Online</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">
                            {{ $onlineRows->count() }} Online
                        </span>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        @if($onlineRows->isNotEmpty())
                            <button
                                type="button"
                                onclick="openLogoutAllModal()"
                                class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-[11px] font-semibold transition"
                            >
                                Logout Semua
                            </button>
                        @endif
                        <button
                            type="button"
                            data-pub-toggle="pub_online"
                            onclick="togglePubSection('pub_online')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                        >
                            <span data-pub-label="pub_online">Sembunyikan</span>
                            <svg data-pub-icon="pub_online" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                        </button>
                    </div>
                </div>
                <p class="text-[11px] text-slate-500">Kelola sesi login aktif secara langsung tanpa perlu masuk ke dashboard.</p>
            </div>

            <div id="pubSection_pub_online">
            @if($onlineRows->isEmpty())
                <div class="px-6 py-8 text-center space-y-1.5">
                    <div class="w-10 h-10 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                    </div>
                    <div class="text-xs font-semibold text-slate-600">Belum ada pengguna yang sedang online</div>
                    <div class="text-[11px] text-slate-400">Daftar akan muncul otomatis ketika ada pegawai yang masuk ke SIMONTU.</div>
                </div>
            @else
                {{-- Mobile Cards --}}
                <div class="divide-y divide-slate-100 md:hidden">
                    @foreach($onlineRows as $row)
                        @php
                            $initial = mb_strtoupper(mb_substr(trim((string) $row['nama']), 0, 1)) ?: 'U';
                        @endphp
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2.5">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0f2547] to-[#2b4c7e] text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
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
                                <span class="px-2.5 py-0.5 rounded-lg bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold">{{ $row['role'] }}</span>
                            </div>

                            <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-100">
                                <span class="text-[11px] text-slate-500 tabular-nums">Login: {{ $row['last_active'] }}</span>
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
                                <th class="px-5 py-3 font-bold">Waktu Login</th>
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
                                            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#0f2547] to-[#2b4c7e] text-white font-bold text-xs flex items-center justify-center shrink-0 shadow-sm">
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
                                        <span class="px-2.5 py-1 rounded-lg bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold text-[11px]">{{ $row['role'] }}</span>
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
        </div>

        {{-- Panel Terpisah: Aktivitas Sesi Login dan Sesi Logout --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            {{-- Panel Sesi Login --}}
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                <div id="pubLoginLogsHeader" class="px-4 sm:px-5 py-3.5 border-b border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <h2 class="text-sm font-bold text-slate-800">Aktivitas Sesi Login</h2>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10.5px] font-bold tabular-nums whitespace-nowrap shrink-0">
                                {{ $recentLogins->count() }} Terbaru
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('activity.publik', ['aktivitas' => 'Login']) }}#riwayat-aktivitas" class="px-2.5 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-[11px] font-semibold text-slate-600 transition">
                                Semua
                            </a>
                            <button
                                type="button"
                                data-pub-toggle="pub_login_logs"
                                onclick="togglePubSection('pub_login_logs')"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition"
                            >
                                <span data-pub-label="pub_login_logs">Sembunyikan</span>
                                <svg data-pub-icon="pub_login_logs" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500">Riwayat pengguna yang berhasil masuk ke sistem SIMONTU.</p>
                </div>

                <div id="pubSection_pub_login_logs" class="divide-y divide-slate-100">
                    @forelse($recentLogins as $item)
                        @php $init = mb_strtoupper(mb_substr(trim((string) $item->actor_name), 0, 1)) ?: 'U'; @endphp
                        <div class="px-4 sm:px-5 py-3 hover:bg-slate-50/70 transition flex items-start justify-between gap-3 text-xs">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-emerald-50 border border-emerald-200/80 text-emerald-700 font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $init }}
                                </div>
                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-slate-800 break-words">{{ $item->actor_name }}</span>
                                        @if($item->actor_role)
                                            <span class="px-2 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] text-[10px] font-semibold">{{ $item->actor_role }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 leading-snug break-words">{{ $item->rincian }}</div>
                                </div>
                            </div>
                            <div class="text-[10.5px] text-slate-400 tabular-nums shrink-0 text-right">
                                {{ optional($item->created_at)->timezone('Asia/Jakarta')->format('d/m/Y') }}<br>
                                <span class="font-semibold text-slate-600">{{ optional($item->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-7 text-center text-xs text-slate-400">Belum ada riwayat sesi login.</div>
                    @endforelse
                </div>
            </div>

            {{-- Panel Sesi Logout --}}
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
                <div id="pubLogoutLogsHeader" class="px-4 sm:px-5 py-3.5 border-b border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 min-w-0">
                            <h2 class="text-sm font-bold text-slate-800">Aktivitas Sesi Logout</h2>
                            <span class="px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10.5px] font-bold tabular-nums whitespace-nowrap shrink-0">
                                {{ $recentLogouts->count() }} Terbaru
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <a href="{{ route('activity.publik', ['aktivitas' => 'Logout']) }}#riwayat-aktivitas" class="px-2.5 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 text-[11px] font-semibold text-slate-600 transition">
                                Semua
                            </a>
                            <button
                                type="button"
                                data-pub-toggle="pub_logout_logs"
                                onclick="togglePubSection('pub_logout_logs')"
                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition"
                            >
                                <span data-pub-label="pub_logout_logs">Sembunyikan</span>
                                <svg data-pub-icon="pub_logout_logs" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <p class="text-[11px] text-slate-500">Riwayat pengguna yang keluar atau sesi yang diakhiri.</p>
                </div>

                <div id="pubSection_pub_logout_logs" class="divide-y divide-slate-100">
                    @forelse($recentLogouts as $item)
                        @php $init = mb_strtoupper(mb_substr(trim((string) $item->actor_name), 0, 1)) ?: 'U'; @endphp
                        <div class="px-4 sm:px-5 py-3 hover:bg-slate-50/70 transition flex items-start justify-between gap-3 text-xs">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-700 font-bold text-[11px] flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $init }}
                                </div>
                                <div class="min-w-0 space-y-0.5">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-slate-800 break-words">{{ $item->actor_name }}</span>
                                        @if($item->actor_role)
                                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $item->actor_role }}</span>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 leading-snug break-words">{{ $item->rincian }}</div>
                                </div>
                            </div>
                            <div class="text-[10.5px] text-slate-400 tabular-nums shrink-0 text-right">
                                {{ optional($item->created_at)->timezone('Asia/Jakarta')->format('d/m/Y') }}<br>
                                <span class="font-semibold text-slate-600">{{ optional($item->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-5 py-7 text-center text-xs text-slate-400">Belum ada riwayat sesi logout.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Distribusi Aktivitas 24 Jam Terakhir Per Modul --}}
        @if($moduleBreakdown->isNotEmpty())
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div id="pubModulesHeader" class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-1.5">
                    <div class="flex items-center justify-between gap-2.5">
                        <h2 class="text-sm font-bold text-slate-800">Aktivitas Terbanyak (24 Jam Terakhir)</h2>
                        <button
                            type="button"
                            data-pub-toggle="pub_modules"
                            onclick="togglePubSection('pub_modules')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                        >
                            <span data-pub-label="pub_modules">Sembunyikan</span>
                            <svg data-pub-icon="pub_modules" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                        </button>
                    </div>
                    <p class="text-[11px] text-slate-500">Ketuk modul untuk langsung menyaring riwayat di bawah.</p>
                </div>
                <div id="pubSection_pub_modules" class="p-4 sm:p-5">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                    @foreach($moduleBreakdown as $mb)
                        @php $isActiveMod = $modul === $mb['modul']; @endphp
                        <a
                            href="{{ route('activity.publik', array_filter(['modul' => $isActiveMod ? '' : $mb['modul'], 'q' => $search, 'aktivitas' => $aktivitas, 'per_page' => $perPage])) }}"
                            class="rounded-xl border p-3 transition space-y-2 {{ $isActiveMod ? 'border-[#1b3b6f] bg-[#eef3fa]' : 'border-slate-200/80 bg-slate-50/50 hover:bg-white hover:border-[#c8d8ee]' }}"
                        >
                            <div class="flex items-center justify-between gap-1.5 text-xs">
                                <span class="font-bold text-slate-800 break-words leading-snug">{{ $mb['modul'] }}</span>
                                <span class="text-[11px] font-bold text-[#1b3b6f] tabular-nums shrink-0">{{ $mb['total'] }}</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#0f2547] to-[#2b4c7e]" style="width: {{ max(8, (int) round($mb['pct'])) }}%"></div>
                            </div>
                            <div class="text-[10px] text-slate-500 tabular-nums">{{ $mb['pct'] }}% dari total 24 jam</div>
                        </a>
                    @endforeach
                </div>
                </div>
            </div>
        @endif

        {{-- Panel Riwayat Aktivitas dengan Quick Filter dan Pagination --}}
        <div id="riwayat-aktivitas" class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div id="pubLogsHeader" class="px-4 sm:px-6 py-4 border-b border-slate-100 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2 min-w-0">
                        <h2 class="text-sm sm:text-base font-bold text-slate-800">Riwayat Aktivitas Sistem</h2>
                        <span class="px-2.5 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums whitespace-nowrap shrink-0">
                            {{ number_format($logs->total(), 0, ',', '.') }} Catatan
                        </span>
                    </div>
                    <button
                        type="button"
                        data-pub-toggle="pub_logs"
                        onclick="togglePubSection('pub_logs')"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                    >
                        <span data-pub-label="pub_logs">Sembunyikan</span>
                        <svg data-pub-icon="pub_logs" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/></svg>
                    </button>
                </div>
                <p class="text-[11px] text-slate-500">Catatan aktivitas kronologis dengan penyaringan cepat dan navigasi halaman.</p>
            </div>

            <div id="pubSection_pub_logs">
            <div class="px-4 sm:px-6 py-3.5 border-b border-slate-100 bg-slate-50/40 space-y-3">

                {{-- Quick Filter Chips --}}
                @php
                    $quickChips = ['', 'Login', 'Logout', 'Gagal Login', 'Tambah', 'Edit', 'Hapus'];
                @endphp
                <div class="flex flex-wrap items-center gap-1.5">
                    @foreach($quickChips as $chip)
                        @php $chipActive = $aktivitas === $chip; @endphp
                        <a
                            href="{{ route('activity.publik', array_filter(['aktivitas' => $chip, 'modul' => $modul, 'q' => $search, 'per_page' => $perPage])) }}"
                            class="px-3 py-1 rounded-full text-[11px] font-semibold border transition {{ $chipActive ? 'btn-primary-grad text-white border-transparent shadow-sm' : 'bg-slate-50 hover:bg-white text-slate-600 border-slate-200' }}"
                        >
                            {{ $chip === '' ? 'Semua' : $chip }}
                        </a>
                    @endforeach
                </div>

                {{-- Filter Bar --}}
                <form method="GET" action="{{ route('activity.publik') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-2.5 text-xs">
                    @if($aktivitas !== '')
                        <input type="hidden" name="aktivitas" value="{{ $aktivitas }}">
                    @endif
                    <div class="sm:col-span-5">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama pengguna, modul, atau rincian..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white px-3.5 py-2 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15"
                        >
                    </div>
                    <div class="sm:col-span-3">
                        <select
                            name="modul"
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-medium outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15"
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
                            class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold tabular-nums outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15"
                        >
                            @foreach([15, 25, 50, 100] as $opt)
                                <option value="{{ $opt }}" @selected($perPage === $opt)>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2 flex items-center gap-1.5">
                        <button type="submit" class="flex-1 px-3 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm transition">
                            Terapkan
                        </button>
                        @if($search !== '' || $modul !== '' || $aktivitas !== '')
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
                                default => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]',
                            };
                            $actorInit = mb_strtoupper(mb_substr(trim((string) $log->actor_name), 0, 1)) ?: 'S';
                        @endphp
                        <div class="px-4 sm:px-6 py-3.5 hover:bg-slate-50/70 transition flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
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
                                <span class="px-3 py-1.5 rounded-lg btn-primary-grad text-white font-bold shadow-sm">{{ $p }}</span>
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
    </div>

    {{-- Modal Konfirmasi Logout Satuan --}}
    <div id="logoutConfirmModal" onclick="if(event.target === this) closeLogoutConfirmModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
        <div class="w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] bg-white rounded-2xl border border-slate-200 shadow-xl overflow-y-auto">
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

    {{-- Modal Konfirmasi Logout Semua --}}
    <div id="logoutAllModal" onclick="if(event.target === this) closeLogoutAllModal()" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
        <div class="w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] bg-white rounded-2xl border border-slate-200 shadow-xl overflow-y-auto">
            <div class="px-5 py-4 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Akhiri Semua Sesi Aktif</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Seluruh <span class="font-bold text-slate-800">{{ $onlineRows->count() }} pengguna</span> yang sedang login aktif akan dikeluarkan secara bersamaan. Lanjutkan?
                </p>
            </div>
            <form action="{{ route('activity.publik.logoutAll') }}" method="POST" class="px-5 py-4 bg-slate-50 flex items-center justify-end gap-2">
                @csrf
                <button type="button" onclick="closeLogoutAllModal()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-semibold transition">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                    Ya, Logout Semua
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

        let autoRefreshOn = localStorage.getItem('simontu_monitor_autorefresh') !== '0';
        let secondsLeft = 30;

        function renderAutoRefreshLabel() {
            const label = document.getElementById('autoRefreshLabel');
            if (!label) return;
            label.textContent = autoRefreshOn ? `Auto ${Math.max(0, secondsLeft)}d` : 'Auto Dijeda';
        }
        renderAutoRefreshLabel();

        function toggleAutoRefresh() {
            autoRefreshOn = !autoRefreshOn;
            localStorage.setItem('simontu_monitor_autorefresh', autoRefreshOn ? '1' : '0');
            if (autoRefreshOn && secondsLeft <= 0) secondsLeft = 30;
            renderAutoRefreshLabel();
        }

        setInterval(() => {
            if (!autoRefreshOn) return;
            const m1 = document.getElementById('logoutConfirmModal');
            const m2 = document.getElementById('logoutAllModal');
            const activeTag = document.activeElement ? document.activeElement.tagName : '';
            if ((m1 && !m1.classList.contains('hidden')) || (m2 && !m2.classList.contains('hidden')) || activeTag === 'INPUT' || activeTag === 'SELECT') return;
            secondsLeft--;
            renderAutoRefreshLabel();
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

        function openLogoutAllModal() {
            const modal = document.getElementById('logoutAllModal');
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeLogoutAllModal() {
            const modal = document.getElementById('logoutAllModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        const pubSectionHeaders = {
            pub_online: 'pubOnlineHeader',
            pub_login_logs: 'pubLoginLogsHeader',
            pub_logout_logs: 'pubLogoutLogsHeader',
            pub_modules: 'pubModulesHeader',
            pub_logs: 'pubLogsHeader',
        };

        function setPubSectionState(key, collapsed, persist = true) {
            const body = document.getElementById('pubSection_' + key);
            const label = document.querySelector('[data-pub-label="' + key + '"]');
            const icon = document.querySelector('[data-pub-icon="' + key + '"]');
            const header = document.getElementById(pubSectionHeaders[key] || '');
            if (!body) return;

            body.classList.toggle('hidden', collapsed);
            if (label) label.textContent = collapsed ? 'Tampilkan' : 'Sembunyikan';
            if (icon) icon.classList.toggle('rotate-180', collapsed);
            if (header) header.classList.toggle('border-b', !collapsed);

            if (persist) {
                try {
                    localStorage.setItem('simontu_pub_sec_' + key, collapsed ? '1' : '0');
                } catch (e) {}
            }
        }

        function togglePubSection(key) {
            const body = document.getElementById('pubSection_' + key);
            if (!body) return;
            setPubSectionState(key, !body.classList.contains('hidden'), true);
        }

        document.addEventListener('DOMContentLoaded', () => {
            Object.keys(pubSectionHeaders).forEach((key) => {
                try {
                    if (localStorage.getItem('simontu_pub_sec_' + key) === '1') {
                        setPubSectionState(key, true, false);
                    }
                } catch (e) {}
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeLogoutConfirmModal();
                closeLogoutAllModal();
            }
        });
    </script>
</body>
</html>