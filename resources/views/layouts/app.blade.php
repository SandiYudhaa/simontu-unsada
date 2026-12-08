<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page_title', 'Dashboard') — SIMONTU UNSADA</title>

    {{-- Font Inter dan Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS dan pustaka jsPDF untuk ekspor laporan --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

    <style>
        /* Pengaturan font dan warna latar belakang halaman */
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, h3, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.015em;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }

        /* Gaya sidebar navigasi */
        .sidebar-dark {
            background: linear-gradient(180deg, #0b1120 0%, #0f172a 55%, #111c33 100%);
            border-right: 1px solid rgba(148, 163, 184, 0.12);
        }
        .sidebar-item {
            position: relative;
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.7rem 0.95rem; border-radius: 0.85rem;
            font-size: 0.84rem; font-weight: 500; color: #94a3b8;
            transition: all 0.2s ease; width: 100%;
            white-space: nowrap; overflow: hidden;
        }
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #f8fafc;
            transform: translateX(2px);
        }
        .sidebar-item.active {
            background: linear-gradient(90deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff; font-weight: 600;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
            transform: none;
        }
        .sidebar-item.active::before {
            content: '';
            position: absolute; left: 0; top: 22%; bottom: 22%;
            width: 3px; border-radius: 0 4px 4px 0;
            background: rgba(255, 255, 255, 0.9);
        }

        /* Pengaturan sidebar saat dilipat pada layar desktop */
        #appSidebar.is-collapsed { width: 5.25rem; }
        #appSidebar.is-collapsed .side-text { display: none; }
        #appSidebar.is-collapsed .side-heading { text-align: center; padding-left: 0; padding-right: 0; font-size: 9px; }
        #appSidebar.is-collapsed .sidebar-item { justify-content: center; padding-left: 0.5rem; padding-right: 0.5rem; }
        #appSidebar.is-collapsed .side-badge { position: absolute; top: 4px; right: 6px; padding: 1px 5px; font-size: 9px; }
        #appSidebar.is-collapsed #collapseIcon { transform: rotate(180deg); }

        /* Gradasi banner dan tombol utama */
        .hero-banner-grad { background: linear-gradient(115deg, #1d4ed8 0%, #4f46e5 55%, #6d28d9 100%); }
        .btn-primary-grad {
            background: linear-gradient(90deg, #2563eb 0%, #4f46e5 100%);
            transition: opacity 0.18s ease, transform 0.12s ease;
        }
        .btn-primary-grad:hover { opacity: 0.94; }
        .btn-primary-grad:active { transform: scale(0.99); }
    </style>
</head>
<body class="min-h-screen flex bg-[#f4f6fb]">
    @php
        // Data pengguna aktif dan jumlah laporan yang menunggu penugasan
        $authUser = Auth::user()->loadMissing('roleUser.role', 'roleUser.satker');
        $incomingCount = 0;

        if ($authUser->isAdmin()) {
            $incomingCount = \App\Models\Task::where('status', 'Menunggu Penugasan')->count();
        } elseif ($authUser->isKepala()) {
            $incomingCount = \App\Models\Task::where('status', 'Menunggu Penugasan')
                ->where('target_satker_id', $authUser->satker_id)
                ->count();
        }

        // Daftar rekomendasi pertanyaan awal berdasarkan peran pengguna
        if ($authUser->isPelapor()) {
            $initialAiSuggestions = [
                'Status tiket laporan saya saat ini',
                'Cara mengirim laporan kendala baru',
                'Berapa laporan saya yang sudah selesai?',
            ];
        } elseif ($authUser->isStaff()) {
            $initialAiSuggestions = [
                'Ringkasan tugas aktif dan tenggat saya',
                'Apakah ada tugas terlambat saat ini?',
                'Nilai kinerja dan cara update progres 4 tahap',
            ];
        } else {
            $initialAiSuggestions = [
                'Daftar laporan masuk yang belum ditugaskan',
                'Tugas terlambat beserta nama PIC-nya',
                'Rekomendasi Staff dengan beban paling ringan',
                'Ringkasan skor kinerja dan ketepatan waktu',
            ];
        }
    @endphp

    {{-- Overlay latar belakang saat menu dibuka pada layar kecil --}}
    <div id="mobileOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 hidden lg:hidden"></div>

    {{-- Sidebar navigasi --}}
    <aside id="appSidebar" class="fixed lg:static inset-y-0 left-0 z-50 w-64 sidebar-dark text-white flex flex-col justify-between shrink-0 select-none transform -translate-x-full lg:translate-x-0 transition-all duration-200">
        <div>
            {{-- Logo transparan instansi dan tombol lipat sidebar --}}
            <div class="h-[72px] px-4 flex items-center justify-between border-b border-slate-800/80 gap-2">
                <a href="{{ $authUser->isPelapor() ? route('pelapor.index') : route('dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 flex items-center justify-center shrink-0">
                        <img
                            id="sidebarLogoUnsada"
                            src="{{ asset('images/logo-unsada.png') }}"
                            onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                            alt="Logo UNSADA"
                            class="w-full h-full object-contain drop-shadow-[0_4px_10px_rgba(0,0,0,0.45)]"
                        >
                    </div>
                    <div class="side-text min-w-0">
                        <div class="font-display font-extrabold text-[16px] tracking-wide text-white leading-tight">SIMONTU</div>
                        <div class="text-[11.5px] text-slate-300 font-medium mt-0.5 truncate">Kinerja &amp; Tugas</div>
                    </div>
                </a>

                {{-- Tombol lipat sidebar desktop --}}
                <button type="button" onclick="toggleCollapseSidebar()" title="Lipat atau perluas sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-800/80 hover:bg-slate-700 text-slate-300 hover:text-white transition shrink-0">
                    <svg id="collapseIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                {{-- Tombol tutup sidebar mobile --}}
                <button type="button" onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Daftar menu utama --}}
            <div class="px-3 pt-5 pb-2">
                <div class="side-heading px-3 pb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">MENU UTAMA</div>
                <nav class="space-y-1.5">
                    @if($authUser->isPelapor())
                        <a href="{{ route('pelapor.index') }}" title="Laporan Saya" class="sidebar-item {{ request()->routeIs('pelapor.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span class="side-text">Laporan Saya</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" title="Dashboard" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            <span class="side-text">Dashboard</span>
                        </a>
                        <a href="{{ route('tasks.index') }}" title="{{ $authUser->isStaff() ? 'Tugas Saya' : 'Task Manager' }}" class="sidebar-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span class="side-text">{{ $authUser->isStaff() ? 'Tugas Saya' : 'Task Manager' }}</span>
                            @if($incomingCount > 0)
                                <span class="side-badge ml-auto bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full leading-none tabular-nums shadow-sm">{{ $incomingCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('monitoring.index') }}" title="Monitoring Kinerja" class="sidebar-item {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <span class="side-text">Monitoring Kinerja</span>
                        </a>
                    @endif
                    <a href="{{ route('profile.index') }}" title="Profil Saya" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span class="side-text">Profil Saya</span>
                    </a>
                </nav>
            </div>

            {{-- Menu master data khusus Admin --}}
            @if($authUser->isAdmin())
            <div class="px-3 pt-4 pb-2">
                <div class="side-heading px-3 pb-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">MASTER DATA</div>
                <nav class="space-y-1.5">
                    <a href="{{ route('mgmt.users') }}" title="Pengguna" class="sidebar-item {{ request()->routeIs('mgmt.users') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="side-text">Pengguna</span>
                    </a>
                    <a href="{{ route('mgmt.roles') }}" title="Hak Akses" class="sidebar-item {{ request()->routeIs('mgmt.roles') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <span class="side-text">Hak Akses</span>
                    </a>
                    <a href="{{ route('mgmt.satker') }}" title="Unit" class="sidebar-item {{ request()->routeIs('mgmt.satker') ? 'active' : '' }}">
                        <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span class="side-text">Unit</span>
                    </a>
                </nav>
            </div>
            @endif
        </div>

        {{-- Informasi sesi aktif dan tombol keluar --}}
        <div class="p-3.5 border-t border-slate-800/80 space-y-2.5">
            <div class="side-text rounded-xl bg-slate-800/55 border border-slate-700/50 px-3 py-2.5 flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20 shrink-0"></span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-slate-100 truncate">{{ $authUser->role_name }}</div>
                    <div class="text-[10px] text-slate-400 truncate">Unit {{ $authUser->satker_kode }}</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" title="Keluar dari sistem" class="sidebar-item !text-rose-400 hover:!text-rose-300 hover:!bg-rose-500/10">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="side-text font-semibold">Keluar</span>
                </button>
            </form>
            <div class="side-text text-[10px] text-slate-500 px-2">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </aside>

    {{-- Konten utama halaman --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Header halaman --}}
        <header class="h-[72px] bg-white/95 backdrop-blur border-b border-slate-200/80 px-5 lg:px-7 flex flex-nowrap items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-[17px] font-bold text-slate-800 leading-tight truncate">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-slate-400 truncate mt-0.5">Universitas Darma Persada</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                {{-- Jam WIB --}}
                <div class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100/90 text-slate-600 text-xs font-semibold tabular-nums">
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span id="liveClockWib">--:--:-- WIB</span>
                </div>

                {{-- Notifikasi laporan masuk --}}
                @if($authUser->isAdmin() || $authUser->isKepala())
                    <a href="{{ route('tasks.index') }}" title="Laporan masuk menunggu penugasan" class="relative p-2 rounded-xl bg-slate-100/90 hover:bg-blue-50 text-slate-600 hover:text-blue-600 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if($incomingCount > 0)
                            <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full leading-none tabular-nums">{{ $incomingCount }}</span>
                        @endif
                    </a>
                @endif

                {{-- Tombol layar penuh --}}
                <button type="button" onclick="toggleFullscreenMode()" title="Mode Layar Penuh" class="hidden sm:inline-flex p-2 rounded-xl bg-slate-100/90 hover:bg-blue-50 text-slate-600 hover:text-blue-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                </button>

                {{-- Profil pengguna --}}
                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 shrink-0 group rounded-xl pl-2 pr-1 py-1 hover:bg-slate-50 transition">
                    <div class="text-right">
                        <div class="text-[13px] font-semibold text-slate-800 leading-tight group-hover:text-blue-600 transition">{{ $authUser->nama }}</div>
                        <div class="text-[11px] text-slate-400 mt-0.5">{{ $authUser->role_name }} - {{ $authUser->satker_kode }}</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-sm shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                    </div>
                </a>
            </div>
        </header>

        {{-- Isi halaman dan pesan notifikasi --}}
        <main class="flex-1 p-5 lg:p-8 max-w-6xl w-full mx-auto space-y-6 text-[13.5px] leading-relaxed">
            @if(session('error'))
                <div class="flash-alert bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3">
                    <span>{{ session('error') }}</span>
                    <button type="button" onclick="this.closest('.flash-alert').remove()" class="text-rose-500 hover:text-rose-700 font-bold" aria-label="Tutup">&times;</button>
                </div>
            @endif
            @if(session('success'))
                <div class="flash-alert bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                    <button type="button" onclick="this.closest('.flash-alert').remove()" class="text-emerald-500 hover:text-emerald-700 font-bold" aria-label="Tutup">&times;</button>
                </div>
            @endif
            @if($errors->any())
                <div class="flash-alert bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3">
                    <span>{{ $errors->first() }}</span>
                    <button type="button" onclick="this.closest('.flash-alert').remove()" class="text-rose-500 hover:text-rose-700 font-bold" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Widget Asisten AI --}}
    <div id="aiWidgetWrapper" class="fixed bottom-4 right-5 z-50 flex flex-col items-end">
        <div id="aiChatPanel" class="hidden mb-2.5 w-[340px] sm:w-[380px] max-h-[calc(100vh-110px)] bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden flex flex-col">
            {{-- Header panel asisten --}}
            <div class="hero-banner-grad px-4 py-3 text-white flex items-center justify-between gap-2 shrink-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="font-display font-bold text-xs leading-tight truncate">Asisten AI SIMONTU</div>
                        <div id="aiModeBadge" class="text-[10px] text-blue-100 truncate">Siap membantu data &amp; panduan web</div>
                    </div>
                </div>
                <div class="flex items-center gap-1 shrink-0">
                    <button type="button" onclick="resetAiChat()" title="Mulai obrolan baru" class="p-1.5 rounded-lg text-white/80 hover:text-white hover:bg-white/15 transition" aria-label="Reset obrolan">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </button>
                    <button type="button" onclick="toggleAiPanel()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-1.5 transition" aria-label="Tutup asisten">&times;</button>
                </div>
            </div>

            {{-- Riwayat pesan obrolan --}}
            <div id="aiMessages" class="p-3.5 space-y-2.5 h-60 overflow-y-auto bg-slate-50/70 text-xs leading-relaxed flex-1">
                <div class="bg-white border border-slate-200/80 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-sm">
                    Halo, <strong>{{ $authUser->nama }}</strong>. Silakan ajukan pertanyaan mengenai data tugas, laporan masuk, nilai kinerja, atau penggunaan fitur SIMONTU UNSADA.
                </div>
            </div>

            {{-- Rekomendasi pertanyaan ringkas --}}
            <div class="px-3.5 py-2 bg-white border-t border-slate-100 shrink-0">
                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Rekomendasi Pertanyaan</div>
                <div id="aiSuggestions" class="flex flex-wrap gap-1.5 max-h-24 overflow-y-auto"></div>
            </div>

            {{-- Form kirim pesan --}}
            <form id="aiChatForm" onsubmit="submitAiMessage(event)" class="p-2.5 bg-white border-t border-slate-100 flex items-center gap-2 shrink-0">
                <input id="aiInput" type="text" required autocomplete="off" placeholder="Tulis pertanyaan Anda..." class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                <button id="aiSendBtn" type="submit" class="px-3.5 py-2 rounded-xl btn-primary-grad text-white font-semibold text-xs shadow-sm shrink-0 hover:opacity-95 transition">Kirim</button>
            </form>
        </div>

        {{-- Tombol buka panel asisten --}}
        <button type="button" onclick="toggleAiPanel()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full btn-primary-grad text-white font-semibold text-xs shadow-lg shadow-blue-600/30 hover:opacity-95 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <span>Asisten AI</span>
        </button>
    </div>

    <script>
        // Kontrol buka tutup sidebar pada layar kecil
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('mobileOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Kontrol lipat sidebar desktop dengan penyimpanan status di localStorage
        function toggleCollapseSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const isCollapsed = sidebar.classList.toggle('is-collapsed');
            localStorage.setItem('simontu_sidebar_collapsed', isCollapsed ? '1' : '0');
        }

        // Mode layar penuh pada browser
        function toggleFullscreenMode() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        }

        // Pembaruan tampilan jam WIB setiap detik
        function updateLiveClockWib() {
            const el = document.getElementById('liveClockWib');
            if (!el) return;
            const now = new Date();
            const jam = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replaceAll('.', ':');
            el.textContent = jam + ' WIB';
        }

        // Penghapusan latar belakang putih di tepi luar logo secara otomatis
        function makeLogoOuterTransparent(img) {
            if (!img || img.dataset.bgCleaned === '1' || !img.naturalWidth) return;
            try {
                const w = img.naturalWidth;
                const h = img.naturalHeight;
                const canvas = document.createElement('canvas');
                canvas.width = w;
                canvas.height = h;

                const ctx = canvas.getContext('2d', { willReadFrequently: true });
                ctx.drawImage(img, 0, 0);

                const imgData = ctx.getImageData(0, 0, w, h);
                const data = imgData.data;
                const visited = new Uint8Array(w * h);
                const queue = [];

                const isNearWhite = (idx) => {
                    const p = idx * 4;
                    return data[p + 3] > 0 && data[p] >= 225 && data[p + 1] >= 225 && data[p + 2] >= 225;
                };

                const pushEdge = (x, y) => {
                    const idx = y * w + x;
                    if (!visited[idx] && isNearWhite(idx)) {
                        visited[idx] = 1;
                        queue.push(idx);
                    }
                };

                for (let x = 0; x < w; x++) {
                    pushEdge(x, 0);
                    pushEdge(x, h - 1);
                }
                for (let y = 0; y < h; y++) {
                    pushEdge(0, y);
                    pushEdge(w - 1, y);
                }

                let head = 0;
                while (head < queue.length) {
                    const idx = queue[head++];
                    data[idx * 4 + 3] = 0;

                    const x = idx % w;
                    const y = (idx - x) / w;

                    if (x > 0) pushEdge(x - 1, y);
                    if (x < w - 1) pushEdge(x + 1, y);
                    if (y > 0) pushEdge(x, y - 1);
                    if (y < h - 1) pushEdge(x, y + 1);
                }

                ctx.putImageData(imgData, 0, 0);
                img.dataset.bgCleaned = '1';
                img.src = canvas.toDataURL('image/png');
            } catch (err) {
                // Gunakan gambar asli jika pembacaan kanvas dibatasi browser
            }
        }

        // Penyimpanan sementara riwayat obrolan Asisten AI
        let aiConversationHistory = [];
        const initialAiSuggestions = @json($initialAiSuggestions);

        function escapeAiHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function formatAiReply(text) {
            return escapeAiHtml(text)
                .replace(/\*\*(.+?)\*\*/g, '<strong class="font-semibold text-slate-900">$1</strong>')
                .replace(/\n/g, '<br>');
        }

        function renderAiSuggestions(list) {
            const container = document.getElementById('aiSuggestions');
            if (!container) return;
            container.innerHTML = '';

            (list || []).forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'text-left px-2.5 py-1 rounded-xl bg-slate-100 hover:bg-blue-50 hover:text-blue-700 border border-transparent hover:border-blue-200 text-[11px] font-medium text-slate-600 transition';
                btn.textContent = item;
                btn.onclick = () => sendQuickAi(item);
                container.appendChild(btn);
            });
        }

        function toggleAiPanel() {
            const panel = document.getElementById('aiChatPanel');
            panel.classList.toggle('hidden');
            if (!panel.classList.contains('hidden')) {
                setTimeout(() => document.getElementById('aiInput')?.focus(), 100);
            }
        }

        function appendAiBubble(text, isUser) {
            const box = document.getElementById('aiMessages');
            const wrapper = document.createElement('div');
            wrapper.className = isUser ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = isUser
                ? 'max-w-[85%] rounded-2xl rounded-tr-sm px-3.5 py-2.5 btn-primary-grad text-white shadow-sm whitespace-pre-line'
                : 'max-w-[90%] rounded-2xl rounded-tl-sm px-3.5 py-2.5 bg-white border border-slate-200/80 text-slate-700 shadow-sm';

            if (isUser) {
                bubble.textContent = text;
            } else {
                bubble.innerHTML = formatAiReply(text);
            }

            wrapper.appendChild(bubble);
            box.appendChild(wrapper);
            box.scrollTop = box.scrollHeight;
            return wrapper;
        }

        function resetAiChat() {
            aiConversationHistory = [];
            const box = document.getElementById('aiMessages');
            box.innerHTML = `
                <div class="bg-white border border-slate-200/80 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-sm">
                    Obrolan dimulai ulang. Silakan ajukan pertanyaan baru terkait data penugasan, kinerja, atau panduan SIMONTU UNSADA.
                </div>
            `;
            renderAiSuggestions(initialAiSuggestions);
        }

        function sendQuickAi(promptText) {
            const input = document.getElementById('aiInput');
            input.value = promptText;
            submitAiMessage(new Event('submit'));
        }

        async function submitAiMessage(e) {
            e.preventDefault();
            const input = document.getElementById('aiInput');
            const btn   = document.getElementById('aiSendBtn');
            const badge = document.getElementById('aiModeBadge');
            const msg   = input.value.trim();
            if (!msg) return;

            appendAiBubble(msg, true);
            input.value = '';
            input.disabled = true;
            btn.disabled = true;

            const loadingBubble = appendAiBubble('Sedang menganalisis data...', false);

            try {
                const res = await fetch('{{ route('ai.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        message: msg,
                        history: aiConversationHistory.slice(-8),
                    }),
                });

                const data = await res.json();
                loadingBubble.remove();

                const replyText = data.reply || 'Maaf, permintaan belum dapat diproses saat ini.';
                appendAiBubble(replyText, false);

                aiConversationHistory.push({ role: 'user', text: msg });
                aiConversationHistory.push({ role: 'assistant', text: replyText });
                if (aiConversationHistory.length > 10) {
                    aiConversationHistory = aiConversationHistory.slice(-10);
                }

                if (badge) {
                    badge.textContent = data.mode === 'gemini'
                        ? 'Aktif dengan Gemini AI'
                        : 'Mode Lokal Basis Data';
                }

                if (Array.isArray(data.suggestions) && data.suggestions.length > 0) {
                    renderAiSuggestions(data.suggestions);
                }
            } catch (err) {
                loadingBubble.remove();
                appendAiBubble('Koneksi ke layanan asisten terganggu. Silakan coba kembali beberapa saat lagi.', false);
            } finally {
                input.disabled = false;
                btn.disabled = false;
                input.focus();
            }
        }

        // Inisialisasi status sidebar, logo transparan, jam WIB, dan rekomendasi pertanyaan
        document.addEventListener('DOMContentLoaded', () => {
            if (localStorage.getItem('simontu_sidebar_collapsed') === '1' && window.innerWidth >= 1024) {
                document.getElementById('appSidebar')?.classList.add('is-collapsed');
            }

            const sidebarLogo = document.getElementById('sidebarLogoUnsada');
            if (sidebarLogo) {
                if (sidebarLogo.complete && sidebarLogo.naturalWidth > 0) {
                    makeLogoOuterTransparent(sidebarLogo);
                } else {
                    sidebarLogo.addEventListener('load', () => makeLogoOuterTransparent(sidebarLogo));
                }
            }

            updateLiveClockWib();
            setInterval(updateLiveClockWib, 1000);
            renderAiSuggestions(initialAiSuggestions);
        });
    </script>

    @stack('scripts')
</body>
</html>