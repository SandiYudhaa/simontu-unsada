{{-- Tata letak utama aplikasi SIMONTU UNSADA mencakup sidebar navigasi, header atas, notifikasi, profil pengguna, dan asisten AI --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('page_title', 'Dashboard') - SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-unsada.png') }}?v=2">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

    {{-- Gaya CSS khusus untuk penyesuaian tampilan dan responsivitas --}}
    <style>
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
        body { overflow-x: clip; }
        /* Tipografi, latar pola halus untuk seluruh menu, dan tampilan dasar */
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #f4f6fb;
            background-image:
                linear-gradient(rgba(244, 246, 251, 0.52), rgba(244, 246, 251, 0.62)),
                url("{{ asset('images/bg-menu.png') }}");
            background-repeat: repeat;
            background-size: auto, 460px auto;
            background-position: top left;
            background-attachment: fixed;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        @media (max-width: 768px) {
            body {
                background-attachment: scroll;
                background-size: auto, 320px auto;
            }
        }
        h1, h2, h3, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            letter-spacing: -0.015em;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        /* Penyesuaian ikon dropdown dan input tanggal */
        select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.85rem center;
            background-size: 0.95rem 0.95rem;
            padding-right: 2.35rem !important;
        }
        input[type="date"],
        input[type="month"] {
            position: relative;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.85rem center;
            background-size: 1rem 1rem;
            padding-right: 2.35rem !important;
        }
        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="month"]::-webkit-calendar-picker-indicator {
            position: absolute;
            right: 0;
            top: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            opacity: 0;
            cursor: pointer;
        }

        .custom-scroll::-webkit-scrollbar { width: 5px; height: 5px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.35); border-radius: 9999px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 0.55); }

        /* Gaya menu navigasi sidebar */
        .sidebar-dark {
            background: linear-gradient(180deg, #0b182e 0%, #0f2240 55%, #132a4e 100%);
            border-right: 1px solid rgba(148, 163, 184, 0.14);
        }
        .sidebar-item {
            position: relative;
            display: flex; align-items: center; gap: 0.7rem;
            padding: 0.56rem 0.85rem; border-radius: 0.75rem;
            border: 1px solid transparent;
            font-size: 0.82rem; font-weight: 500; color: #94a3b8;
            transition: background-color 0.16s ease, color 0.16s ease, border-color 0.16s ease;
            width: 100%; white-space: nowrap; overflow: hidden;
        }
        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.06);
            color: #f8fafc;
        }
        .sidebar-item.active {
            background: rgba(43, 76, 126, 0.36);
            border-color: rgba(147, 197, 253, 0.30);
            color: #ffffff; font-weight: 600;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .sidebar-item.active svg {
            color: #93c5fd;
        }

        /* Mode sidebar ringkas pada layar desktop */
        #appSidebar.is-collapsed { width: 5.25rem; }
        #appSidebar.is-collapsed .side-text { display: none; }
        #appSidebar.is-collapsed .side-heading { text-align: center; padding-left: 0; padding-right: 0; font-size: 9px; }
        #appSidebar.is-collapsed .sidebar-item { justify-content: center; padding-left: 0.5rem; padding-right: 0.5rem; }
        #appSidebar.is-collapsed .side-badge { position: absolute; top: 4px; right: 6px; padding: 1px 5px; font-size: 9px; }
        #appSidebar.is-collapsed #collapseIcon { transform: rotate(180deg); }

        .hero-banner-grad { background: linear-gradient(135deg, #0f2547 0%, #1b3b6f 55%, #2b4c7e 100%); }
        .btn-primary-grad {
            background: linear-gradient(135deg, #0f2547 0%, #1b3b6f 55%, #2b4c7e 100%);
            transition: opacity 0.18s ease, transform 0.12s ease, box-shadow 0.18s ease;
        }
        .btn-primary-grad:hover { opacity: 0.94; }
        .btn-primary-grad:active { transform: scale(0.99); }
        #aiFloatingBtn.is-dragging {
            transition: none !important;
            transform: scale(1.04);
            box-shadow: 0 18px 34px -8px rgba(15, 37, 71, 0.45);
        }

        /* Animasi notifikasi dan indikator ketik */
        @keyframes bellRing {
            0%, 82%, 100% { transform: rotate(0deg); }
            85% { transform: rotate(12deg); }
            89% { transform: rotate(-10deg); }
            93% { transform: rotate(7deg); }
            97% { transform: rotate(-4deg); }
        }
        .bell-has-unread { animation: bellRing 3.6s ease-in-out infinite; transform-origin: top center; }

        .flash-alert {
            transition: opacity 0.35s ease, transform 0.35s ease;
        }
        .flash-alert.is-hiding {
            opacity: 0;
            transform: translateY(-6px);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        /* Definisi animasi antarmuka untuk transisi visual */
        @keyframes aiBounce {
            0%, 80%, 100% { transform: translateY(0); opacity: 0.45; }
            40% { transform: translateY(-4px); opacity: 1; }
        }
        .ai-dot { animation: aiBounce 1.2s infinite ease-in-out; }
        .ai-dot:nth-child(2) { animation-delay: 0.16s; }
        .ai-dot:nth-child(3) { animation-delay: 0.32s; }
    </style>

    @stack('styles')
</head>
<body class="min-h-screen flex bg-[#f4f6fb] text-slate-800 overflow-x-hidden">
    {{-- Inisialisasi data pengguna aktif dan notifikasi --}}
    @php
        // Menyiapkan informasi akun pengguna beserta seluruh role dan unit yang dimiliki
        $authUser = Auth::user()->loadMissing('roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker');
        // Menghitung jumlah penugasan role milik akun untuk menampilkan tombol Ganti Role
        $hasMultipleRoles = $authUser->resolvedRoleUsers()->count() > 1;
        // Menyiapkan variabel $roleSelected untuk kebutuhan tampilan
        $roleSelected = (bool) session('role_selected');
        // Menyiapkan informasi akun pengguna yang sedang masuk
        $userInitials = collect(explode(' ', trim($authUser->nama ?? 'U')))
            ->filter()
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'U';

        // Menghitung jumlah data berdasarkan kategori terkait
        $incomingCount = 0;
        // Menghitung jumlah notifikasi yang sudah ditandai terbaca
        $unreadNotifCount = 0;
        // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
        $notifItems = collect();

        // Validasi kondisi sebelum memproses nilai tampilan
        if ($authUser->isAdmin() || $authUser->isKepala()) {
            // Menyiapkan variabel $baseNotifQuery untuk kebutuhan tampilan
            $baseNotifQuery = \App\Models\Task::where('status', 'Menunggu Penugasan');
            // Validasi kondisi sebelum memproses nilai tampilan
            if ($authUser->isKepala() && !$authUser->isAdmin()) {
                $satkerIds = $authUser->all_satker_ids;
                if (!empty($satkerIds)) {
                    $baseNotifQuery->whereIn('target_satker_id', $satkerIds);
                } else {
                    $baseNotifQuery->where('target_satker_id', $authUser->satker_id);
                }
            }
            // Menghitung jumlah data berdasarkan kategori terkait
            $incomingCount    = (clone $baseNotifQuery)->count();
            // Menghitung jumlah notifikasi yang sudah ditandai terbaca
            $unreadNotifCount = (clone $baseNotifQuery)->whereNull('dibaca_at')->count();
            // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
            $notifItems       = (clone $baseNotifQuery)->with(['targetSatker', 'pelapor'])->latest('id')->take(10)->get();
        }

        // Validasi kondisi sebelum memproses nilai tampilan
        if ($authUser->isPelapor()) {
            // Menyiapkan variabel $initialAiSuggestions untuk kebutuhan tampilan
            $initialAiSuggestions = [
                'Status tiket laporan saya',
                'Jumlah laporan selesai',
                'Laporan yang sedang diproses',
            ];
        } elseif ($authUser->isStaff() && !$authUser->isAdmin() && !$authUser->isKepala()) {
            // Menyiapkan variabel $initialAiSuggestions untuk kebutuhan tampilan
            $initialAiSuggestions = [
                'Ringkasan tugas aktif saya',
                'Tugas terlambat saya',
                'Skor dan predikat kinerja saya',
            ];
        } else {
            // Menyiapkan variabel $initialAiSuggestions untuk kebutuhan tampilan
            $initialAiSuggestions = [
                'Laporan masuk belum ditugaskan',
                'Tugas terlambat dan PIC-nya',
                'Staff dengan beban paling ringan',
                'Ringkasan skor kinerja',
            ];
        }
    @endphp

    <div id="mobileOverlay" onclick="toggleSidebar(false)" class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px] z-40 hidden lg:hidden"></div>

    {{-- Sidebar navigasi utama --}}
    <aside id="appSidebar" class="fixed lg:sticky lg:top-0 inset-y-0 left-0 z-50 h-[100dvh] max-h-[100dvh] lg:h-screen w-[272px] lg:w-64 sidebar-dark text-white flex flex-col justify-between shrink-0 overflow-hidden select-none transform -translate-x-full lg:translate-x-0 transition-all duration-200">
        <div class="flex-1 flex flex-col min-h-0">
            <div class="h-[64px] lg:h-[68px] px-4 flex items-center justify-between border-b border-slate-800/80 gap-2 shrink-0">
                <a href="{{ !$roleSelected ? route('role.select') : ($authUser->isPelapor() ? route('pelapor.index') : route('dashboard')) }}" class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 lg:w-10 lg:h-10 flex items-center justify-center shrink-0">
                        <img
                            id="sidebarLogoUnsada"
                            src="{{ asset('images/logo-unsada.png') }}?v=2"
                            onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                            alt="Logo UNSADA"
                            class="w-full h-full object-contain drop-shadow-[0_4px_10px_rgba(0,0,0,0.45)]"
                        >
                    </div>
                    <div class="side-text min-w-0">
                        <div class="font-display font-extrabold text-[15px] tracking-wide text-white leading-tight">SIMONTU</div>
                        <div class="text-[10.5px] text-slate-300/85 font-medium mt-0.5 leading-tight truncate">Universitas Darma Persada</div>
                    </div>
                </a>

                <button type="button" onclick="toggleCollapseSidebar()" title="Lipat sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white transition shrink-0">
                    <svg id="collapseIcon" class="w-4 h-4 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <button type="button" onclick="toggleSidebar(false)" class="lg:hidden w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white flex items-center justify-center transition shrink-0" aria-label="Tutup menu">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto custom-scroll py-2">
                <div class="px-3 pt-2 pb-1">
                    <div class="side-heading px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">MENU UTAMA</div>
                    {{-- Daftar tautan navigasi menu aplikasi --}}
                    <nav class="space-y-0.5">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if(!$roleSelected)
                            <a href="{{ route('role.select') }}" title="Daftar Role" class="sidebar-item">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                                <span class="side-text">Daftar Role</span>
                            </a>
                        @elseif($authUser->isPelapor())
                            <a href="{{ route('pelapor.index') }}" title="Tiket Laporan" class="sidebar-item {{ request()->routeIs('pelapor.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="side-text">Tiket Laporan</span>
                            </a>
                        @else
                            @php
                                $isStaffOnly = $authUser->isStaff() && !$authUser->isAdmin() && !$authUser->isKepala();
                            @endphp
                            <a href="{{ route('dashboard') }}" title="Dashboard" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                <span class="side-text">Dashboard</span>
                            </a>
                            <a href="{{ route('tasks.index') }}" title="{{ $isStaffOnly ? 'Tugas Saya' : 'Task Manager' }}" class="sidebar-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                                <span class="side-text">{{ $isStaffOnly ? 'Tugas Saya' : 'Task Manager' }}</span>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($incomingCount > 0)
                                    <span class="side-badge ml-auto bg-rose-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full leading-none tabular-nums shadow-sm">{{ $incomingCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('monitoring.index') }}" title="Monitoring Kinerja" class="sidebar-item {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                <span class="side-text">Monitoring Kinerja</span>
                            </a>
                            <a href="{{ route('absensi.index') }}" title="Absensi" class="sidebar-item {{ request()->routeIs('absensi.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span class="side-text">Absensi</span>
                            </a>
                            <a href="{{ route('payroll.index') }}" title="{{ $authUser->isAdmin() ? 'Payroll Karyawan' : 'Slip Gaji' }}" class="sidebar-item {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span class="side-text">{{ $authUser->isAdmin() ? 'Payroll' : 'Slip Gaji' }}</span>
                            </a>
                            <a href="{{ route('pelapor.index') }}" title="Tiket Laporan" class="sidebar-item {{ request()->routeIs('pelapor.*') ? 'active' : '' }}">
                                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <span class="side-text">Tiket Laporan</span>
                            </a>
                        @endif
                        <a href="{{ route('profile.index') }}" title="Profil Saya" class="sidebar-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="side-text">Profil Saya</span>
                        </a>
                    </nav>
                </div>

                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($roleSelected && $authUser->isAdmin())
                <div class="px-3 pt-3 pb-1">
                    <div class="side-heading px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">MASTER DATA</div>
                    {{-- Daftar tautan navigasi menu aplikasi --}}
                    <nav class="space-y-0.5">
                        <a href="{{ route('mgmt.users') }}" title="Pengguna" class="sidebar-item {{ request()->routeIs('mgmt.users') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="side-text">Pengguna</span>
                        </a>
                        <a href="{{ route('mgmt.roles') }}" title="Role" class="sidebar-item {{ request()->routeIs('mgmt.roles') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <span class="side-text">Role</span>
                        </a>
                        <a href="{{ route('mgmt.satker') }}" title="Unit Kerja" class="sidebar-item {{ request()->routeIs('mgmt.satker') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span class="side-text">Unit Kerja</span>
                        </a>
                        <a href="{{ route('mgmt.referensi') }}" title="Data Master" class="sidebar-item {{ request()->routeIs('mgmt.referensi') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                            <span class="side-text">Data Master</span>
                        </a>
                    </nav>
                </div>

                <div class="px-3 pt-3 pb-1">
                    <div class="side-heading px-3 pb-1.5 text-[10px] font-bold uppercase tracking-widest text-slate-500">SISTEM</div>
                    <nav class="space-y-0.5">
                        <a href="{{ route('activity.index') }}" title="Riwayat Aktivitas" class="sidebar-item {{ request()->routeIs('activity.*') ? 'active' : '' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span class="side-text">Riwayat Aktivitas</span>
                        </a>
                    </nav>
                </div>
                @endif
            </div>
        </div>

        <div class="p-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] border-t border-slate-800/80 space-y-2 shrink-0">
            <div class="side-text rounded-xl bg-slate-800/50 border border-slate-700/50 px-3.5 py-2 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-slate-100 leading-tight break-words">{{ $authUser->role_name }}</div>
                    <div class="text-[10px] text-slate-400 leading-snug mt-0.5 break-words">{{ $authUser->satker_name }}</div>
                </div>
                <span id="mobileClockWib" class="lg:hidden text-[10.5px] font-semibold text-blue-300 tabular-nums shrink-0">--:--:-- WIB</span>
            </div>

            <button type="button" onclick="openLogoutModal()" title="Keluar" class="sidebar-item !bg-rose-500/10 !border-rose-500/20 !text-rose-300 hover:!bg-rose-500/20 hover:!text-rose-200">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/></svg>
                <span class="side-text font-semibold">Keluar</span>
            </button>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        {{-- Header halaman dan bilah kontrol --}}
        <header class="relative min-h-[64px] lg:min-h-[70px] py-2 bg-white/95 backdrop-blur border-b border-slate-200/80 px-3.5 sm:px-5 lg:px-7 flex flex-nowrap items-center justify-between gap-2.5 sticky top-0 z-30">
            <div class="flex items-center shrink-0 lg:hidden">
                <button type="button" onclick="toggleSidebar()" class="w-10 h-10 rounded-xl bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-300/90 text-slate-700 shadow-sm flex items-center justify-center transition shrink-0" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
            </div>

            {{-- Blok logika PHP untuk menentukan ikon dan aksen warna sesuai judul menu aktif --}}
            @php
                // Mengambil dan mendekode judul halaman aktif agar karakter simbol seperti '&' terbaca akurat
                $decodedPageTitle = html_entity_decode(trim($__env->yieldContent('page_title', 'Dashboard')), ENT_QUOTES, 'UTF-8');
                // Pemetaan ikon vektor dan gaya aksen untuk setiap menu agar judul tunggal terlihat rapi dan menarik
                $pageBadgeMap = [
                    'Dashboard'            => ['bg' => 'bg-blue-50 text-blue-600 border-blue-200/80',       'path' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                    'Task Manager'         => ['bg' => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]', 'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    'Tugas Saya'           => ['bg' => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]', 'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                    'Absensi Karyawan'     => ['bg' => 'bg-emerald-50 text-emerald-600 border-emerald-200/80', 'path' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    'Payroll Karyawan'     => ['bg' => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]',       'path' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                    'Slip Gaji Saya'       => ['bg' => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]',       'path' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                    'Tiket Laporan'        => ['bg' => 'bg-amber-50 text-amber-600 border-amber-200/80',    'path' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
                    'Monitoring Kinerja'   => ['bg' => 'bg-sky-50 text-sky-700 border-sky-200/80', 'path' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                    'Pengguna & Karyawan'  => ['bg' => 'bg-blue-50 text-blue-600 border-blue-200/80',       'path' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    'Role & Unit Pengguna' => ['bg' => 'bg-cyan-50 text-cyan-600 border-cyan-200/80',       'path' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    'Unit Kerja'           => ['bg' => 'bg-teal-50 text-teal-600 border-teal-200/80',       'path' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                    'Data Master'          => ['bg' => 'bg-sky-50 text-sky-600 border-sky-200/80',          'path' => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4'],
                    'Profil Saya'          => ['bg' => 'bg-slate-100 text-slate-700 border-slate-200',      'path' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                ];
                // Menentukan ikon dan warna badge menu yang sedang aktif
                $activeBadge = $pageBadgeMap[$decodedPageTitle] ?? ['bg' => 'bg-blue-50 text-blue-600 border-blue-200/80', 'path' => 'M4 6h16M4 12h16M4 18h16'];
            @endphp
            {{-- Judul tunggal halaman aktif di posisi tengah dengan pil ikon dinamis sesuai menu --}}
            <div class="flex-1 min-w-0 flex items-center justify-center px-1.5 sm:px-3">
                <div class="inline-flex items-center justify-center gap-2 sm:gap-2.5 max-w-full px-2.5 sm:px-3.5 py-1.5 rounded-2xl bg-slate-50/90 border border-slate-200/80 shadow-sm">
                    <span class="w-6 h-6 sm:w-7 sm:h-7 rounded-xl border {{ $activeBadge['bg'] }} flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $activeBadge['path'] }}"/>
                        </svg>
                    </span>
                    <h1 class="font-display text-[13.5px] sm:text-[15.5px] lg:text-[16.5px] font-bold text-slate-900 leading-tight tracking-tight text-center break-words">@yield('page_title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <div class="hidden lg:flex h-10 items-center gap-2 px-3 rounded-xl bg-white border border-slate-300/80 shadow-sm">
                    <span class="relative flex h-2 w-2 shrink-0">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <div class="flex items-center gap-1.5 text-xs tabular-nums">
                        <span id="liveDateShort" class="hidden xl:inline font-medium text-slate-500">--</span>
                        <span class="hidden xl:inline text-slate-300">|</span>
                        <span id="liveClockWib" class="font-semibold text-slate-700">--:--:-- WIB</span>
                    </div>
                </div>

                {{-- Pengaturan skala tampilan dan mode layar penuh --}}
                <div class="hidden md:flex h-10 items-center gap-0.5 px-1 rounded-xl bg-white border border-slate-300/80 shadow-sm">
                    <div id="displayMenuWrapper" class="relative">
                        <button
                            type="button"
                            onclick="toggleDisplayMenu(event)"
                            title="Ukuran Tampilan"
                            class="h-8 inline-flex items-center gap-1.5 px-2.5 rounded-lg text-slate-600 hover:bg-white hover:text-blue-600 hover:shadow-sm text-[11px] font-semibold transition"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                            <span id="displayScaleLabel" class="tabular-nums">100%</span>
                        </button>

                        <div id="displayMenuPanel" class="hidden absolute right-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-slate-200/90 p-3 space-y-2.5 z-50 text-xs">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400 px-1">Ukuran Tampilan</div>
                            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                            <div class="grid grid-cols-3 gap-1.5">
                                <button type="button" onclick="setDisplayScale('90')" data-scale="90" class="scale-opt-btn py-1.5 rounded-lg border border-slate-200 text-[11px] font-semibold text-slate-600 hover:border-blue-300 transition">90%</button>
                                <button type="button" onclick="setDisplayScale('100')" data-scale="100" class="scale-opt-btn py-1.5 rounded-lg border border-blue-500 bg-blue-50 text-blue-700 text-[11px] font-semibold transition">100%</button>
                                <button type="button" onclick="setDisplayScale('110')" data-scale="110" class="scale-opt-btn py-1.5 rounded-lg border border-slate-200 text-[11px] font-semibold text-slate-600 hover:border-blue-300 transition">110%</button>
                            </div>
                            <div class="pt-2 border-t border-slate-100 hidden lg:block">
                                <button type="button" onclick="toggleCollapseSidebar(); closeAllHeaderMenus();" class="w-full flex items-center justify-between px-2.5 py-1.5 rounded-lg hover:bg-slate-50 text-slate-700 font-medium text-[11px] transition">
                                    <span>Lipat Sidebar</span>
                                    <span class="text-[10px] text-blue-600 font-semibold">Toggle</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <span class="w-px h-4 bg-slate-200/90 mx-0.5"></span>

                    <button
                        id="fullscreenToggleBtn"
                        type="button"
                        onclick="toggleFullscreenMode()"
                        title="Layar Penuh"
                        class="w-8 h-8 inline-flex items-center justify-center rounded-lg text-slate-600 hover:bg-white hover:text-blue-600 hover:shadow-sm transition"
                    >
                        <svg id="fsEnterIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                        <svg id="fsExitIcon" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4H4m0 0l5 5m6-5h5v5m0-5l-5 5M9 15v5H4m0 0l5-5m6 5h5v-5m0 5l-5-5"/></svg>
                    </button>
                </div>

                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($roleSelected && ($authUser->isAdmin() || $authUser->isKepala()))
                    {{-- Dropdown notifikasi --}}
                <div id="notifDropdownWrapper" class="relative">
                        <button
                            id="notifBellBtn"
                            type="button"
                            onclick="toggleNotifDropdown(event)"
                            title="Notifikasi"
                            class="relative w-10 h-10 rounded-xl bg-white hover:bg-slate-50 active:bg-slate-100 border border-slate-300/90 hover:border-blue-400 text-slate-700 hover:text-blue-600 shadow-sm flex items-center justify-center transition"
                            aria-label="Notifikasi"
                        >
                                <svg id="notifBellIcon" class="w-5 h-5 {{ $unreadNotifCount > 0 ? 'bell-has-unread text-blue-600' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.676 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                <span
                                    id="notifUnreadBadge"
                                    class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 flex items-center justify-center min-w-[18px] h-[18px] px-1 bg-rose-500 text-white text-[10px] font-bold rounded-full leading-none tabular-nums shadow-sm ring-2 ring-white"
                                >{{ $unreadNotifCount }}</span>
                            </button>

                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php
                                // Menghitung jumlah notifikasi yang sudah ditandai terbaca
                                $readNotifCount = max(0, $notifItems->count() - $unreadNotifCount);
                            @endphp
                            <div id="notifDropdownPanel" class="hidden fixed sm:absolute left-3 right-3 sm:left-auto sm:right-0 top-[74px] sm:top-auto sm:mt-3 w-auto sm:w-[400px] bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden z-50">
                                <div class="hero-banner-grad px-4 py-3.5 text-white flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="font-display text-xs sm:text-[13px] font-bold">Notifikasi Laporan Masuk</div>
                                        <div id="notifHeaderUnread" class="text-[11px] text-blue-100 mt-0.5 tabular-nums">{{ $unreadNotifCount }} belum dibaca</div>
                                    </div>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button
                                            id="notifMarkAllBtn"
                                            type="button"
                                            onclick="markAllNotifRead()"
                                            class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} px-2.5 py-1 rounded-lg bg-white/15 hover:bg-white/25 border border-white/15 text-[10.5px] font-semibold text-white transition"
                                        >
                                            Tandai Semua
                                        </button>
                                        <button
                                            type="button"
                                            onclick="closeAllHeaderMenus()"
                                            aria-label="Tutup notifikasi"
                                            class="w-7 h-7 rounded-lg bg-white/10 hover:bg-white/20 text-white/90 flex items-center justify-center text-base leading-none transition"
                                        >&times;</button>
                                    </div>
                                </div>

                                <div class="px-3 py-2.5 border-b border-slate-100 bg-white space-y-2">
                                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                                    <div class="grid grid-cols-3 gap-1 p-1 rounded-xl bg-slate-100/80 text-[11px] font-semibold">
                                        <button type="button" data-filter="all" onclick="filterNotifItems('all', this)" class="notif-tab-btn px-2 py-1.5 rounded-lg bg-white text-blue-700 shadow-sm transition">
                                            Semua (<span id="notifCountAll">{{ $notifItems->count() }}</span>)
                                        </button>
                                        <button type="button" data-filter="unread" onclick="filterNotifItems('unread', this)" class="notif-tab-btn px-2 py-1.5 rounded-lg text-slate-500 hover:text-slate-700 transition">
                                            Belum (<span id="notifCountUnread">{{ $unreadNotifCount }}</span>)
                                        </button>
                                        <button type="button" data-filter="read" onclick="filterNotifItems('read', this)" class="notif-tab-btn px-2 py-1.5 rounded-lg text-slate-500 hover:text-slate-700 transition">
                                            Dibaca (<span id="notifCountRead">{{ $readNotifCount }}</span>)
                                        </button>
                                    </div>

                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($notifItems->count() > 0)
                                        <div class="relative">
                                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                                            <input
                                                id="notifSearchInput"
                                                type="text"
                                                oninput="applyNotifFilter()"
                                                placeholder="Cari tiket, judul, pelapor, atau lokasi..."
                                                class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-[11px] text-slate-700 placeholder-slate-400 outline-none focus:border-blue-400 transition"
                                            >
                                        </div>
                                    @endif
                                </div>

                                <div id="notifListBody" class="max-h-[52vh] sm:max-h-80 overflow-y-auto custom-scroll divide-y divide-slate-100">
                                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                                    @forelse($notifItems as $nf)
                                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                                        @php
                                            // Status keterbacaan notifikasi saat ini
                                            $isRead = !is_null($nf->dibaca_at);
                                            // Kata kunci gabungan untuk mendukung pencarian cepat pada daftar notifikasi
                                            $notifSearch = mb_strtolower(($nf->kode_tiket ?? 'TKT-' . $nf->id) . ' ' . ($nf->judul ?? '') . ' ' . ($nf->pelapor->nama ?? '') . ' ' . ($nf->lokasi ?? '') . ' ' . ($nf->targetSatker->nama_satker ?? $nf->targetSatker->kode_satker ?? ''));
                                            // Menentukan gaya warna badge berdasarkan tingkat prioritas
                                            $prioClass = match($nf->prioritas ?? '') {
                                                'Tinggi' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                'Sedang' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default  => 'bg-slate-100 text-slate-600 border-slate-200',
                                            };
                                            // Format waktu relatif sejak laporan masuk atau tanggal pembuatan
                                            $waktuRelatif = $nf->created_at ? $nf->created_at->locale('id')->diffForHumans() : optional($nf->tanggal)->format('d/m/Y');
                                        @endphp
                                        <div
                                            class="notif-item p-3.5 transition {{ $isRead ? 'bg-white' : 'bg-blue-50/55' }}"
                                            data-read="{{ $isRead ? '1' : '0' }}"
                                            data-search="{{ $notifSearch }}"
                                            data-toggle-url="{{ route('notifications.toggle', $nf) }}"
                                        >
                                            <div class="flex items-start justify-between gap-2">
                                                <div class="flex items-center gap-1.5 flex-wrap">
                                                    <span class="notif-dot w-2 h-2 rounded-full bg-blue-600 shrink-0 {{ $isRead ? 'hidden' : '' }}"></span>
                                                    <span class="font-mono text-[10.5px] font-bold text-blue-600">{{ $nf->kode_tiket ?? 'TKT-' . $nf->id }}</span>
                                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 text-[10px] font-semibold leading-snug break-words">{{ $nf->targetSatker->nama_satker ?? 'Unit' }}</span>
                                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                                    @if(!empty($nf->prioritas))
                                                        <span class="px-1.5 py-0.5 rounded border text-[9.5px] font-semibold {{ $prioClass }}">{{ $nf->prioritas }}</span>
                                                    @endif
                                                    <span class="notif-status-pill px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold {{ $isRead ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700' }}">
                                                        {{ $isRead ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                                    </span>
                                                </div>
                                                <span class="text-[10px] text-slate-400 whitespace-nowrap shrink-0" title="{{ optional($nf->tanggal)->format('d/m/Y') }}">{{ $waktuRelatif }}</span>
                                            </div>

                                            <div class="font-semibold text-slate-800 text-xs mt-1.5 leading-snug">{{ $nf->judul }}</div>
                                            <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                                {{ $nf->sub_kategori ?: $nf->jenis }} | {{ $nf->pelapor->nama ?? 'Pelapor' }} ({{ $nf->lokasi }})
                                            </div>

                                            <div class="flex items-center justify-between gap-2 mt-2.5 pt-2 border-t border-slate-100/80">
                                                <button
                                                    type="button"
                                                    onclick="toggleNotifItemRead(this)"
                                                    class="notif-toggle-btn text-[11px] font-semibold {{ $isRead ? 'text-slate-500 hover:text-blue-600' : 'text-blue-600 hover:text-blue-800' }} transition"
                                                >
                                                    {{ $isRead ? 'Tandai Belum Dibaca' : 'Tandai Dibaca' }}
                                                </button>
                                                <a
                                                    href="{{ route('tasks.index') }}#panel-laporan-masuk"
                                                    onclick="markItemReadOnNavigate(this)"
                                                    class="inline-flex items-center justify-center px-3 py-1 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white text-[10.5px] font-semibold transition"
                                                >
                                                    Proses
                                                </a>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="px-5 py-8 text-center space-y-1.5">
                                            <div class="w-10 h-10 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.676 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                            </div>
                                            <div class="text-xs font-semibold text-slate-600">Semua laporan sudah tertangani</div>
                                            <div class="text-[11px] text-slate-400">Tidak ada laporan baru menunggu penugasan.</div>
                                        </div>
                                    @endforelse

                                    <div id="notifFilterEmpty" class="hidden px-5 py-7 text-center text-xs text-slate-400">
                                        Tidak ada notifikasi yang sesuai filter.
                                    </div>
                                </div>

                                <div class="p-2.5 bg-slate-50 border-t border-slate-100">
                                    <a href="{{ route('tasks.index') }}#panel-laporan-masuk" class="block w-full text-center py-2 rounded-xl bg-white hover:bg-blue-50 border border-slate-200 hover:border-blue-200 text-xs font-semibold text-blue-700 transition">
                                        Lihat Task Manager
                                    </a>
                                </div>
                            </div>
                        </div>
                @endif

                {{-- Menu profil pengguna --}}
                <div id="profileMenuWrapper" class="relative">
                    <button
                        type="button"
                        onclick="toggleProfileMenu(event)"
                        class="group w-10 h-10 xl:w-auto xl:min-h-[40px] xl:h-auto p-0 xl:pl-3 xl:pr-2 xl:py-1 flex items-center justify-center xl:gap-2.5 rounded-xl bg-white hover:bg-slate-50 border border-slate-300/90 hover:border-blue-400 shadow-sm overflow-hidden xl:overflow-visible transition"
                        aria-label="Menu profil"
                    >
                        <div class="hidden xl:flex xl:flex-col xl:items-end text-right leading-tight max-w-[230px] min-w-0">
                            <div class="text-[12px] font-bold text-slate-800 group-hover:text-blue-700 transition leading-snug break-words">{{ $authUser->nama }}</div>
                            <div class="flex flex-wrap items-center justify-end gap-x-1.5 gap-y-0.5 mt-0.5 max-w-full">
                                <span class="px-1.5 py-[1px] rounded bg-blue-50 text-blue-700 text-[9.5px] font-semibold shrink-0">{{ $authUser->role_name }}</span>
                                <span class="text-[10px] font-medium text-slate-500 leading-tight break-words text-right">{{ $authUser->satker_name }}</span>
                            </div>
                        </div>
                        <div class="relative w-full h-full xl:w-8 xl:h-8 shrink-0">
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if($authUser->foto_profil_url)
                                <img src="{{ $authUser->foto_profil_url }}" alt="{{ $authUser->nama }}" class="w-full h-full rounded-none xl:rounded-lg object-cover bg-slate-100 block">
                            @else
                                <div class="w-full h-full rounded-none xl:rounded-lg btn-primary-grad text-white font-display font-bold text-xs flex items-center justify-center">
                                    {{ $userInitials }}
                                </div>
                            @endif
                        </div>
                        <svg id="profileChevron" class="hidden xl:block w-3.5 h-3.5 text-slate-500 group-hover:text-blue-600 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div id="profileMenuPanel" class="hidden absolute right-0 mt-2.5 w-[calc(100vw-1.5rem)] max-w-[19rem] sm:w-72 bg-white rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden z-50 text-xs">
                        <div class="hero-banner-grad p-4 text-white">
                            <div class="flex items-start gap-3">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($authUser->foto_profil_url)
                                    <img src="{{ $authUser->foto_profil_url }}" alt="{{ $authUser->nama }}" class="w-10 h-10 rounded-xl object-cover border border-white/40 shrink-0 bg-white/15 mt-0.5">
                                @else
                                    <div class="w-10 h-10 rounded-xl bg-white/20 border border-white/30 font-display font-extrabold text-sm flex items-center justify-center shrink-0 mt-0.5">
                                        {{ $userInitials }}
                                    </div>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <div class="font-display font-bold text-xs leading-snug break-words">{{ $authUser->nama }}</div>
                                    <div class="text-[10.5px] text-blue-100 leading-snug break-all mt-0.5">{{ $authUser->email ?? $authUser->uname }}</div>
                                    <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-white/20 border border-white/25 text-[10px] font-bold text-white shrink-0">
                                            {{ $authUser->role_name }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-950/20 border border-white/15 text-[10px] font-medium text-blue-50 leading-snug break-words">
                                            {{ $authUser->satker_name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="p-2 space-y-1">
                            <a href="{{ route('profile.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <span>Profil dan Kata Sandi</span>
                            </a>
                            @if($hasMultipleRoles)
                                <a href="{{ route('role.select', ['ganti' => 1]) }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-blue-700 bg-blue-50/70 hover:bg-blue-100/80 font-semibold transition">
                                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                                    <span>Ganti Role</span>
                                </a>
                            @endif
                            <a href="{{ $authUser->isPelapor() ? route('pelapor.index') : route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-700 hover:bg-blue-50 hover:text-blue-700 font-medium transition">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                <span>{{ $authUser->isPelapor() ? 'Tiket Laporan' : 'Dashboard' }}</span>
                            </a>
                        </div>

                        <div class="p-2 border-t border-slate-100 bg-slate-50/70">
                            <button type="button" onclick="closeAllHeaderMenus(); openLogoutModal();" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-600 hover:bg-rose-50 font-semibold transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                <span>Keluar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Konten utama dan pesan status --}}
        <main class="flex-1 px-3.5 sm:px-6 lg:px-8 pt-4 sm:pt-6 pb-24 max-w-[1380px] w-full mx-auto space-y-5 sm:space-y-6 text-[13.5px] leading-relaxed">
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('error'))
                <div class="flash-alert bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="dismissFlash(this)" class="text-rose-500 hover:text-rose-700 font-bold text-base leading-none shrink-0" aria-label="Tutup">&times;</button>
                </div>
            @endif
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('success'))
                <div class="flash-alert flash-auto bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="dismissFlash(this)" class="text-emerald-500 hover:text-emerald-700 font-bold text-base leading-none shrink-0" aria-label="Tutup">&times;</button>
                </div>
            @endif
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('info'))
                <div class="flash-alert flash-auto bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="dismissFlash(this)" class="text-blue-500 hover:text-blue-700 font-bold text-base leading-none shrink-0" aria-label="Tutup">&times;</button>
                </div>
            @endif
            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($errors->any())
                <div class="flash-alert bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl font-medium text-xs flex items-center justify-between gap-3 shadow-sm">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                    <button type="button" onclick="dismissFlash(this)" class="text-rose-500 hover:text-rose-700 font-bold text-base leading-none shrink-0" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Modal konfirmasi keluar --}}
    <div id="logoutModal" class="hidden fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-900/55 backdrop-blur-[2px]">
        <div class="bg-white rounded-2xl shadow-2xl border border-slate-200/90 w-full max-w-sm overflow-hidden">
            <div class="p-5">
                <div class="flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-rose-50 border border-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="font-display font-bold text-slate-800 text-sm">Keluar dari SIMONTU?</h3>
                        <p class="text-xs text-slate-500 mt-1">Sesi aktif <span class="font-semibold text-slate-700">{{ $authUser->nama }}</span> ({{ $authUser->role_name }}) akan diakhiri.</p>
                    </div>
                </div>
            </div>
            <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeLogoutModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold transition">
                    Batal
                </button>
                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form id="logoutConfirmForm" action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Latar redup khusus layar mobile saat panel Asisten AI terbuka --}}
    <div id="aiChatBackdrop" onclick="toggleAiPanel(false)" class="hidden fixed inset-0 z-[55] bg-slate-900/40 backdrop-blur-sm sm:hidden"></div>

    {{-- Panel obrolan Asisten AI (bersih, responsif, dan selaras Deep Navy UNSADA) --}}
    <div id="aiChatPanel" class="hidden fixed inset-x-3 bottom-3 sm:inset-auto sm:bottom-20 sm:right-5 z-[60] sm:w-[404px] h-[80dvh] max-h-[640px] sm:h-[560px] sm:max-h-[calc(100vh-110px)] bg-white rounded-3xl shadow-2xl shadow-[#0f2547]/20 border border-slate-200/90 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-4 py-3.5 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div class="font-display font-bold text-[14px] tracking-tight leading-tight">Asisten SIMONTU</div>
                <div class="flex items-center gap-1.5 mt-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                    <span id="aiModeBadge" class="text-[11px] text-slate-200/90 leading-none truncate">Siap membantu</span>
                </div>
            </div>
            <div class="flex items-center gap-1.5 shrink-0">
                <button type="button" onclick="resetAiChat()" title="Mulai obrolan baru" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition" aria-label="Mulai obrolan baru">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </button>
                <button type="button" onclick="toggleAiPanel(false)" title="Tutup panel" class="w-8 h-8 rounded-xl bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition" aria-label="Tutup asisten">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <div id="aiMessages" class="px-4 py-4 space-y-3.5 overflow-y-auto custom-scroll bg-[#f8fafc] text-[12.5px] leading-relaxed flex-1"></div>

        <div id="aiSuggestionsBar" class="hidden px-3.5 py-2.5 bg-white border-t border-slate-100 shrink-0">
            <div id="aiSuggestions" class="flex flex-wrap gap-1.5"></div>
        </div>

        {{-- Formulir pengiriman pesan Asisten AI --}}
        <form id="aiChatForm" onsubmit="submitAiMessage(event)" class="px-3.5 py-3 bg-white border-t border-slate-200/80 shrink-0">
            <div class="flex items-center gap-2 rounded-2xl border border-slate-200 bg-slate-50/80 pl-3.5 pr-1.5 py-1.5 focus-within:bg-white focus-within:border-[#1b3b6f] focus-within:ring-2 focus-within:ring-[#1b3b6f]/15 transition">
                <input id="aiInput" type="text" required autocomplete="off" placeholder="Tulis pertanyaan Anda di sini..." class="flex-1 min-w-0 bg-transparent py-1 text-[13px] text-slate-800 placeholder-slate-400 outline-none">
                <button id="aiSendBtn" type="submit" aria-label="Kirim pesan" class="w-9 h-9 rounded-xl btn-primary-grad text-white flex items-center justify-center shadow-sm shrink-0 hover:opacity-95 active:scale-95 transition disabled:opacity-50">
                    <svg class="w-4 h-4 translate-x-[0.5px]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                </button>
            </div>
        </form>
    </div>

    {{-- Tombol Asisten AI mengambang yang dapat digeser bebas ke seluruh layar --}}
    <button
        id="aiFloatingBtn"
        type="button"
        title="Asisten AI (geser untuk memindahkan posisi)"
        aria-label="Buka Asisten AI"
        class="fixed bottom-4 right-3.5 sm:right-5 z-50 inline-flex items-center gap-2 px-3.5 sm:px-4 py-2.5 rounded-full btn-primary-grad text-white font-semibold text-xs shadow-xl shadow-[#0f2547]/35 ring-1 ring-white/20 hover:opacity-95 touch-none select-none cursor-grab active:cursor-grabbing"
    >
        <svg class="w-4 h-4 pointer-events-none shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        <span class="hidden sm:inline pointer-events-none">Asisten AI</span>
    </button>

    {{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
    <script>
        let currentNotifFilter = 'all';

        // Pengelolaan menu dropdown pada header
        function closeAllHeaderMenus(exceptId = null) {
            ['notifDropdownPanel', 'displayMenuPanel', 'profileMenuPanel'].forEach((id) => {
                if (id !== exceptId) {
                    document.getElementById(id)?.classList.add('hidden');
                }
            });
            const chevron = document.getElementById('profileChevron');
            if (chevron && exceptId !== 'profileMenuPanel') {
                chevron.classList.remove('rotate-180');
            }
        }

        // Membuka atau menutup panel dropdown notifikasi laporan masuk
        function toggleNotifDropdown(e) {
            e?.stopPropagation();
            closeAllHeaderMenus('notifDropdownPanel');
            document.getElementById('notifDropdownPanel')?.classList.toggle('hidden');
        }

        // Membuka atau menutup panel pengaturan skala tampilan
        function toggleDisplayMenu(e) {
            e?.stopPropagation();
            closeAllHeaderMenus('displayMenuPanel');
            document.getElementById('displayMenuPanel')?.classList.toggle('hidden');
        }

        // Membuka atau menutup menu dropdown profil pengguna
        function toggleProfileMenu(e) {
            e?.stopPropagation();
            closeAllHeaderMenus('profileMenuPanel');
            const panel = document.getElementById('profileMenuPanel');
            const isHidden = panel?.classList.toggle('hidden');
            document.getElementById('profileChevron')?.classList.toggle('rotate-180', !isHidden);
        }

        // Kontrol modal keluar dan penutupan pesan flash
        function openLogoutModal() {
            toggleSidebar(false);
            const modal = document.getElementById('logoutModal');
            modal?.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        // Mengatur tampilan modal konfirmasi keluar dari aplikasi
        function closeLogoutModal() {
            const modal = document.getElementById('logoutModal');
            modal?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        // Menutup kotak pesan notifikasi status (flash alert)
        function dismissFlash(btn) {
            const el = btn?.closest ? btn.closest('.flash-alert') : btn;
            if (!el) return;
            el.classList.add('is-hiding');
            setTimeout(() => el.remove(), 350);
        }

        // Pengaturan skala tampilan dan mode layar penuh
        function setDisplayScale(scale) {
            const val = ['90', '100', '110'].includes(String(scale)) ? String(scale) : '100';
            document.documentElement.style.fontSize = val + '%';
            localStorage.setItem('simontu_ui_scale', val);

            const label = document.getElementById('displayScaleLabel');
            if (label) label.textContent = val + '%';

            document.querySelectorAll('.scale-opt-btn').forEach((btn) => {
                const active = btn.dataset.scale === val;
                btn.className = active
                    ? 'scale-opt-btn py-1.5 rounded-lg border border-blue-500 bg-blue-50 text-blue-700 text-[11px] font-semibold transition'
                    : 'scale-opt-btn py-1.5 rounded-lg border border-slate-200 text-[11px] font-semibold text-slate-600 hover:border-blue-300 transition';
            });
        }

        // Mengaktifkan atau menonaktifkan mode layar penuh browser
        function updateFullscreenButtonState() {
            const isFs = Boolean(document.fullscreenElement);
            const btn = document.getElementById('fullscreenToggleBtn');
            document.getElementById('fsEnterIcon')?.classList.toggle('hidden', isFs);
            document.getElementById('fsExitIcon')?.classList.toggle('hidden', !isFs);
            if (btn) {
                btn.title = isFs ? 'Keluar Layar Penuh' : 'Layar Penuh';
                btn.classList.toggle('bg-blue-600', isFs);
                btn.classList.toggle('text-white', isFs);
            }
        }

        // Mengaktifkan atau menonaktifkan mode layar penuh browser
        function toggleFullscreenMode() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen?.();
            } else {
                document.exitFullscreen?.();
            }
        }

        // Filter, penghitungan, dan sinkronisasi status baca notifikasi
        function refreshNotifCounters() {
            const items = Array.from(document.querySelectorAll('#notifListBody .notif-item'));
            const total = items.length;
            const unread = items.filter((el) => el.dataset.read === '0').length;
            const read = Math.max(0, total - unread);
            const badge = document.getElementById('notifUnreadBadge');
            const headerUnread = document.getElementById('notifHeaderUnread');
            const markAllBtn = document.getElementById('notifMarkAllBtn');
            const bellIcon = document.getElementById('notifBellIcon');
            const cAll = document.getElementById('notifCountAll');
            const cUnread = document.getElementById('notifCountUnread');
            const cRead = document.getElementById('notifCountRead');

            if (badge) {
                badge.textContent = unread;
                badge.classList.toggle('hidden', unread === 0);
            }
            if (headerUnread) {
                headerUnread.textContent = unread + ' belum dibaca';
            }
            if (markAllBtn) {
                markAllBtn.classList.toggle('hidden', unread === 0);
            }
            if (bellIcon) {
                bellIcon.classList.toggle('bell-has-unread', unread > 0);
                bellIcon.classList.toggle('text-blue-600', unread > 0);
            }
            if (cAll) cAll.textContent = total;
            if (cUnread) cUnread.textContent = unread;
            if (cRead) cRead.textContent = read;
            applyNotifFilter();
        }

        // Menyaring daftar notifikasi berdasarkan tab status dan kata kunci pencarian
        function applyNotifFilter() {
            const items = Array.from(document.querySelectorAll('#notifListBody .notif-item'));
            const q = (document.getElementById('notifSearchInput')?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            items.forEach((item) => {
                const isRead = item.dataset.read === '1';
                const matchTab = (currentNotifFilter === 'all')
                    || (currentNotifFilter === 'unread' && !isRead)
                    || (currentNotifFilter === 'read' && isRead);
                const matchQuery = !q || (item.dataset.search || '').includes(q);
                const hide = !(matchTab && matchQuery);
                item.classList.toggle('hidden', hide);
                if (!hide) visibleCount++;
            });

            const emptyEl = document.getElementById('notifFilterEmpty');
            if (emptyEl) {
                emptyEl.classList.toggle('hidden', items.length === 0 || visibleCount > 0);
            }
        }

        // Menyaring daftar notifikasi berdasarkan tab status dan kata kunci pencarian
        function filterNotifItems(mode, btn) {
            currentNotifFilter = mode;
            document.querySelectorAll('.notif-tab-btn').forEach((b) => {
                b.className = 'notif-tab-btn px-2 py-1.5 rounded-lg text-slate-500 hover:text-slate-700 transition';
            });
            if (btn) {
                btn.className = 'notif-tab-btn px-2 py-1.5 rounded-lg bg-white text-blue-700 shadow-sm transition';
            }
            applyNotifFilter();
        }

        // Memperbarui status keterbacaan item notifikasi ke server
        function updateNotifItemDom(item, isRead) {
            item.dataset.read = isRead ? '1' : '0';
            item.classList.toggle('bg-white', isRead);
            item.classList.toggle('bg-blue-50/55', !isRead);

            const dot = item.querySelector('.notif-dot');
            const pill = item.querySelector('.notif-status-pill');
            const toggleBtn = item.querySelector('.notif-toggle-btn');

            if (dot) dot.classList.toggle('hidden', isRead);
            if (pill) {
                pill.textContent = isRead ? 'Sudah Dibaca' : 'Belum Dibaca';
                pill.className = 'notif-status-pill px-1.5 py-0.5 rounded-full text-[9.5px] font-semibold ' +
                    (isRead ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700');
            }
            if (toggleBtn) {
                toggleBtn.textContent = isRead ? 'Tandai Belum Dibaca' : 'Tandai Dibaca';
                toggleBtn.className = 'notif-toggle-btn text-[11px] font-semibold transition ' +
                    (isRead ? 'text-slate-500 hover:text-blue-600' : 'text-blue-600 hover:text-blue-800');
            }
        }

        // Membuka atau menutup panel dropdown notifikasi laporan masuk
        async function toggleNotifItemRead(btn) {
            const item = btn.closest('.notif-item');
            if (!item) return;
            const url = item.dataset.toggleUrl;
            btn.disabled = true;

            try {
                const res = await fetch(url, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                });
                if (res.ok) {
                    const data = await res.json();
                    updateNotifItemDom(item, Boolean(data.is_read));
                    refreshNotifCounters();
                }
            } finally {
                btn.disabled = false;
            }
        }

        // Menjalankan fungsi markItemReadOnNavigate untuk mendukung interaksi antarmuka
        function markItemReadOnNavigate(linkEl) {
            const item = linkEl.closest('.notif-item');
            if (!item || item.dataset.read === '1') return;
            fetch(item.dataset.toggleUrl, {
                method: 'PATCH',
                keepalive: true,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ mode: 'read' }),
            });
        }

        // Menandai seluruh notifikasi laporan masuk sebagai sudah dibaca
        async function markAllNotifRead() {
            const btn = document.getElementById('notifMarkAllBtn');
            if (btn) btn.disabled = true;
            try {
                const res = await fetch('{{ route('notifications.readAll') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({}),
                });
                if (res.ok) {
                    document.querySelectorAll('#notifListBody .notif-item').forEach((item) => updateNotifItemDom(item, true));
                    refreshNotifCounters();
                }
            } finally {
                if (btn) btn.disabled = false;
            }
        }

        // Kontrol sidebar responsif dan pembaruan jam WIB
        function toggleSidebar(forceOpen = null) {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('mobileOverlay');
            if (!sidebar || !overlay) return;

            const shouldOpen = forceOpen !== null ? forceOpen : sidebar.classList.contains('-translate-x-full');
            sidebar.classList.toggle('-translate-x-full', !shouldOpen);
            overlay.classList.toggle('hidden', !shouldOpen);
            const aiBtn = document.getElementById('aiFloatingBtn');
            if (window.innerWidth < 1024) {
                document.body.classList.toggle('overflow-hidden', shouldOpen);
                if (aiBtn) aiBtn.classList.toggle('hidden', shouldOpen);
            }
        }

        // Membuka atau menutup panel navigasi sidebar pada tampilan mobile
        function toggleCollapseSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const isCollapsed = sidebar.classList.toggle('is-collapsed');
            localStorage.setItem('simontu_sidebar_collapsed', isCollapsed ? '1' : '0');
        }

        // Memperbarui tampilan jam dan tanggal WIB secara langsung
        function updateLiveClockWib() {
            const now = new Date();
            const jam = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now).replaceAll('.', ':') + ' WIB';

            const tanggal = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                weekday: 'short',
                day: '2-digit',
                month: 'short',
            }).format(now);

            ['liveClockWib', 'mobileClockWib'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.textContent = jam;
            });
            ['liveDateShort', 'mobileDateShort'].forEach((id) => {
                const el = document.getElementById(id);
                if (el) el.textContent = tanggal;
            });
        }

        // Pembersihan latar putih pada logo instansi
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
            }
        }

        let aiConversationHistory = [];
        const initialAiSuggestions = @json($initialAiSuggestions);
        const aiUserDisplayName = @json($authUser->nama ?? 'Pengguna');
        const aiUserRoleLabel = @json($authUser->role_name ?? 'Pengguna');

        // Utilitas tampilan dan interaksi widget asisten percakapan
        function escapeAiHtml(text) {
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Mengelola label waktu WIB untuk setiap pesan Asisten AI
        function getAiTimeLabel() {
            return new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false,
            }).format(new Date()).replaceAll('.', ':');
        }

        // Memformat balasan teks Asisten AI dengan tipografi rapi
        function formatAiReply(text) {
            const lines = escapeAiHtml(text).split('\n');
            return lines.map((line) => {
                const formatted = line
                    .replace(/\*\*(.+?)\*\*/g, '<strong class="font-semibold text-slate-900">$1</strong>')
                    .replace(/`([^`]+)`/g, '<code class="px-1.5 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] text-[11px] font-mono">$1</code>');
                if (/^[-*]\s+/.test(line.trim())) {
                    const itemText = formatted.replace(/^\s*[-*]\s+/, '');
                    return '<div class="flex items-start gap-2 mt-1.5"><span class="w-1.5 h-1.5 rounded-full bg-[#1b3b6f] mt-[7px] shrink-0"></span><span class="min-w-0">' + itemText + '</span></div>';
                }
                return formatted === '' ? '<div class="h-1.5"></div>' : '<div>' + formatted + '</div>';
            }).join('');
        }

        // Menampilkan kartu sambutan awal beserta daftar pertanyaan cepat yang utuh dan tidak terpotong
        function renderAiWelcomeState(isReset = false) {
            const box = document.getElementById('aiMessages');
            const bar = document.getElementById('aiSuggestionsBar');
            const badge = document.getElementById('aiModeBadge');
            if (!box) return;

            if (bar) bar.classList.add('hidden');
            if (badge) badge.textContent = 'Siap membantu';

            box.innerHTML = '';

            const welcomeWrap = document.createElement('div');
            welcomeWrap.id = 'aiWelcomeBlock';
            welcomeWrap.className = 'space-y-3';

            const greetingText = isReset
                ? 'Obrolan baru dimulai. Pilih pertanyaan cepat di bawah atau ketik langsung kebutuhan Anda.'
                : 'Tanyakan status tugas, laporan masuk, jadwal, atau ringkasan kinerja kapan saja.';

            const card = document.createElement('div');
            card.className = 'bg-white border border-slate-200/80 rounded-2xl p-4 shadow-sm space-y-1.5';
            card.innerHTML = `
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-semibold text-[#1b3b6f]">Halo, ${escapeAiHtml(aiUserDisplayName)}</span>
                    <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] text-[10px] font-semibold shrink-0">${escapeAiHtml(aiUserRoleLabel)}</span>
                </div>
                <p class="text-[12.5px] text-slate-600 leading-relaxed">${greetingText}</p>
            `;
            welcomeWrap.appendChild(card);

            if (Array.isArray(initialAiSuggestions) && initialAiSuggestions.length > 0) {
                const promptSection = document.createElement('div');
                promptSection.className = 'space-y-2';

                const label = document.createElement('div');
                label.className = 'text-[10.5px] font-semibold uppercase tracking-wider text-slate-400 px-1';
                label.textContent = 'Pertanyaan Cepat';
                promptSection.appendChild(label);

                const listEl = document.createElement('div');
                listEl.className = 'space-y-1.5';

                initialAiSuggestions.forEach((item) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'w-full text-left px-3.5 py-2.5 rounded-xl bg-white hover:bg-[#eef3fa] border border-slate-200/80 hover:border-[#c8d8ee] text-[12px] font-medium text-slate-700 hover:text-[#0f2547] shadow-sm flex items-center justify-between gap-2.5 transition';
                    btn.innerHTML = `
                        <span class="leading-snug">${escapeAiHtml(item)}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    `;
                    btn.onclick = () => sendQuickAi(item);
                    listEl.appendChild(btn);
                });

                promptSection.appendChild(listEl);
                welcomeWrap.appendChild(promptSection);
            }

            box.appendChild(welcomeWrap);
            box.scrollTop = 0;
        }

        // Menampilkan saran lanjutan secara rapi tanpa terpotong ke samping
        function renderAiSuggestions(list) {
            const bar = document.getElementById('aiSuggestionsBar');
            const container = document.getElementById('aiSuggestions');
            if (!container || !bar) return;
            container.innerHTML = '';

            const items = (list || []).filter(Boolean);
            if (items.length === 0) {
                bar.classList.add('hidden');
                return;
            }

            items.slice(0, 3).forEach((item) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'text-left px-3 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] border border-[#d6e2f2] text-[11px] font-medium text-[#1b3b6f] leading-snug transition';
                btn.textContent = item;
                btn.onclick = () => sendQuickAi(item);
                container.appendChild(btn);
            });
            bar.classList.remove('hidden');
        }

        // Membuka atau menutup panel Asisten AI beserta latar redup di mobile
        function toggleAiPanel(forceOpen = null) {
            const panel = document.getElementById('aiChatPanel');
            const backdrop = document.getElementById('aiChatBackdrop');
            const floatBtn = document.getElementById('aiFloatingBtn');
            if (!panel) return;
            const shouldOpen = forceOpen !== null ? forceOpen : panel.classList.contains('hidden');
            panel.classList.toggle('hidden', !shouldOpen);
            if (backdrop) {
                backdrop.classList.toggle('hidden', !shouldOpen);
            }
            if (floatBtn) {
                floatBtn.classList.toggle('max-sm:hidden', shouldOpen);
            }
            if (window.innerWidth < 640) {
                document.body.classList.toggle('overflow-hidden', shouldOpen);
            }
            if (shouldOpen) {
                const box = document.getElementById('aiMessages');
                if (box) box.scrollTop = box.scrollHeight;
                if (window.innerWidth >= 640) {
                    setTimeout(() => document.getElementById('aiInput')?.focus(), 100);
                }
            } else {
                document.getElementById('aiInput')?.blur();
                if (aiButtonPos) {
                    requestAnimationFrame(() => applyAiButtonPosition(aiButtonPos.left, aiButtonPos.top, false));
                }
            }
        }

        // Menambahkan gelembung percakapan pengguna atau Asisten AI
        function appendAiBubble(text, isUser) {
            const box = document.getElementById('aiMessages');
            const welcome = document.getElementById('aiWelcomeBlock');
            if (welcome) welcome.remove();

            const timeLabel = getAiTimeLabel();
            const wrapper = document.createElement('div');
            wrapper.className = isUser ? 'flex flex-col items-end gap-1' : 'flex flex-col items-start gap-1';

            if (isUser) {
                const bubble = document.createElement('div');
                bubble.className = 'max-w-[85%] rounded-2xl rounded-tr-md px-3.5 py-2.5 btn-primary-grad text-white shadow-sm whitespace-pre-line break-words leading-relaxed';
                bubble.textContent = text;
                const ts = document.createElement('span');
                ts.className = 'text-[10px] text-slate-400 pr-1 tabular-nums';
                ts.textContent = timeLabel;
                wrapper.appendChild(bubble);
                wrapper.appendChild(ts);
            } else {
                const sender = document.createElement('span');
                sender.className = 'text-[10.5px] font-semibold text-[#1b3b6f] pl-1';
                sender.textContent = 'Asisten SIMONTU';

                const bubble = document.createElement('div');
                bubble.className = 'max-w-[92%] rounded-2xl rounded-tl-md px-3.5 py-2.5 bg-white border border-slate-200/80 text-slate-700 shadow-sm break-words leading-relaxed';
                bubble.innerHTML = formatAiReply(text);

                const ts = document.createElement('span');
                ts.className = 'text-[10px] text-slate-400 pl-1 tabular-nums';
                ts.textContent = timeLabel;

                wrapper.appendChild(sender);
                wrapper.appendChild(bubble);
                wrapper.appendChild(ts);
            }

            box.appendChild(wrapper);
            box.scrollTop = box.scrollHeight;
            return wrapper;
        }

        // Menampilkan indikator mengetik Asisten AI
        function appendAiTyping() {
            const box = document.getElementById('aiMessages');
            const wrapper = document.createElement('div');
            wrapper.className = 'flex flex-col items-start gap-1';
            wrapper.innerHTML = `
                <span class="text-[10.5px] font-semibold text-[#1b3b6f] pl-1">Asisten SIMONTU</span>
                <div class="rounded-2xl rounded-tl-md px-4 py-3 bg-white border border-slate-200/80 shadow-sm inline-flex items-center gap-1.5">
                    <span class="ai-dot w-1.5 h-1.5 rounded-full bg-[#1b3b6f]"></span>
                    <span class="ai-dot w-1.5 h-1.5 rounded-full bg-[#1b3b6f]"></span>
                    <span class="ai-dot w-1.5 h-1.5 rounded-full bg-[#1b3b6f]"></span>
                </div>
            `;
            box.appendChild(wrapper);
            box.scrollTop = box.scrollHeight;
            return wrapper;
        }

        // Mengatur ulang obrolan Asisten AI ke tampilan awal
        function resetAiChat() {
            aiConversationHistory = [];
            renderAiWelcomeState(true);
        }

        // Mengirim pertanyaan cepat langsung dari tombol saran
        function sendQuickAi(promptText) {
            const input = document.getElementById('aiInput');
            input.value = promptText;
            submitAiMessage(new Event('submit'));
        }

        // Mengirim pesan ke endpoint Asisten AI SIMONTU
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

            const loadingBubble = appendAiTyping();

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
                        history: aiConversationHistory.slice(-10),
                    }),
                });

                const data = await res.json();
                loadingBubble.remove();

                const replyText = data.reply || 'Permintaan belum dapat diproses.';
                appendAiBubble(replyText, false);

                aiConversationHistory.push({ role: 'user', text: msg });
                aiConversationHistory.push({ role: 'assistant', text: replyText });
                if (aiConversationHistory.length > 12) {
                    aiConversationHistory = aiConversationHistory.slice(-12);
                }

                if (badge) {
                    badge.textContent = data.mode === 'gemini' ? 'Aktif · Gemini AI' : 'Aktif · Mode Cepat';
                }

                if (Array.isArray(data.suggestions) && data.suggestions.length > 0) {
                    renderAiSuggestions(data.suggestions);
                }
            } catch (err) {
                loadingBubble.remove();
                appendAiBubble('Koneksi terganggu. Silakan coba lagi.', false);
            } finally {
                input.disabled = false;
                btn.disabled = false;
                input.focus();
            }
        }

        // Menangani event global pada dokumen untuk interaksi pengguna
        document.addEventListener('fullscreenchange', updateFullscreenButtonState);
        // Menangani event global pada dokumen untuk interaksi pengguna
        document.addEventListener('click', (e) => {
            const insideHeaderMenu = ['notifDropdownWrapper', 'displayMenuWrapper', 'profileMenuWrapper']
                .some((id) => document.getElementById(id)?.contains(e.target));
            if (!insideHeaderMenu) closeAllHeaderMenus();

            const logoutModal = document.getElementById('logoutModal');
            if (logoutModal && !logoutModal.classList.contains('hidden') && e.target === logoutModal) {
                closeLogoutModal();
            }
        });
        // Menangani event global pada dokumen untuk interaksi pengguna
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeAllHeaderMenus();
                closeLogoutModal();
                toggleSidebar(false);
                toggleAiPanel(false);
            }
        });
        // Pengelolaan tombol Asisten AI mengambang agar dapat digeser bebas dan posisinya tetap terkunci
        let aiButtonPos = null;
        let aiSuppressClickUntil = 0;

        function clampAiButtonPosition(left, top) {
            const btn = document.getElementById('aiFloatingBtn');
            if (!btn) return { left, top };
            const margin = 12;
            const rect = btn.getBoundingClientRect();
            const width = rect.width > 0 ? rect.width : (window.innerWidth < 640 ? 46 : 124);
            const height = rect.height > 0 ? rect.height : 44;
            const maxLeft = Math.max(margin, window.innerWidth - width - margin);
            const maxTop = Math.max(margin, window.innerHeight - height - margin);
            return {
                left: Math.round(Math.min(Math.max(margin, left), maxLeft)),
                top: Math.round(Math.min(Math.max(margin, top), maxTop)),
            };
        }

        function applyAiButtonPosition(left, top, persist = false) {
            const btn = document.getElementById('aiFloatingBtn');
            if (!btn) return;
            const clamped = clampAiButtonPosition(left, top);
            btn.style.left = clamped.left + 'px';
            btn.style.top = clamped.top + 'px';
            btn.style.right = 'auto';
            btn.style.bottom = 'auto';
            if (persist) {
                aiButtonPos = clamped;
                try {
                    localStorage.setItem('simontu_ai_btn_pos', JSON.stringify(clamped));
                } catch (e) {}
            } else if (!aiButtonPos) {
                aiButtonPos = clamped;
            }
        }

        function initDraggableAiButton() {
            const btn = document.getElementById('aiFloatingBtn');
            if (!btn) return;

            try {
                const saved = JSON.parse(localStorage.getItem('simontu_ai_btn_pos') || 'null');
                if (saved && typeof saved.left === 'number' && typeof saved.top === 'number') {
                    aiButtonPos = { left: saved.left, top: saved.top };
                    applyAiButtonPosition(saved.left, saved.top, false);
                }
            } catch (e) {}

            let pointerId = null;
            let startX = 0;
            let startY = 0;
            let origLeft = 0;
            let origTop = 0;
            let moved = false;

            btn.addEventListener('pointerdown', (e) => {
                if (e.button !== undefined && e.button !== 0) return;
                pointerId = e.pointerId;
                const rect = btn.getBoundingClientRect();
                startX = e.clientX;
                startY = e.clientY;
                origLeft = rect.left;
                origTop = rect.top;
                moved = false;
                try {
                    btn.setPointerCapture(pointerId);
                } catch (err) {}
            });

            btn.addEventListener('pointermove', (e) => {
                if (pointerId === null || e.pointerId !== pointerId) return;
                const dx = e.clientX - startX;
                const dy = e.clientY - startY;
                if (!moved && Math.hypot(dx, dy) > 6) {
                    moved = true;
                    btn.classList.add('is-dragging');
                }
                if (moved) {
                    applyAiButtonPosition(origLeft + dx, origTop + dy, false);
                }
            });

            function finishDrag(e) {
                if (pointerId === null || e.pointerId !== pointerId) return;
                try {
                    btn.releasePointerCapture(pointerId);
                } catch (err) {}
                btn.classList.remove('is-dragging');
                if (moved) {
                    const rect = btn.getBoundingClientRect();
                    if (rect.width > 0 && rect.height > 0) {
                        applyAiButtonPosition(rect.left, rect.top, true);
                    }
                    aiSuppressClickUntil = Date.now() + 260;
                }
                pointerId = null;
                moved = false;
            }

            btn.addEventListener('pointerup', finishDrag);
            btn.addEventListener('pointercancel', finishDrag);

            btn.addEventListener('click', (e) => {
                if (Date.now() < aiSuppressClickUntil) {
                    e.preventDefault();
                    e.stopPropagation();
                    return;
                }
                toggleAiPanel();
            });
        }

        // Menangani event perubahan pada jendela browser tanpa menggeser posisi tombol AI saat panel terbuka
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                document.getElementById('mobileOverlay')?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
            const panel = document.getElementById('aiChatPanel');
            const btn = document.getElementById('aiFloatingBtn');
            const panelOpen = panel && !panel.classList.contains('hidden');
            if (aiButtonPos && btn && !panelOpen && btn.offsetParent !== null) {
                applyAiButtonPosition(aiButtonPos.left, aiButtonPos.top, false);
            }
        });

        // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
            initDraggableAiButton();
            if (localStorage.getItem('simontu_sidebar_collapsed') === '1' && window.innerWidth >= 1024) {
                document.getElementById('appSidebar')?.classList.add('is-collapsed');
            }

            setDisplayScale(localStorage.getItem('simontu_ui_scale') || '100');
            updateFullscreenButtonState();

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
            renderAiWelcomeState(false);

            document.querySelectorAll('.flash-auto').forEach((el) => {
                setTimeout(() => dismissFlash(el), 5000);
            });
        });

        // Pengecekan sesi aktif berkala agar akun otomatis keluar jika login di perangkat lain
        (function initSingleSessionWatcher() {
            const checkUrl = @json(route('session.check'));
            const loginUrl = @json(route('login'));
            let sessionWatcherStopped = false;

            // Menjalankan fungsi verifyActiveSession untuk mendukung interaksi antarmuka
            async function verifyActiveSession() {
                if (sessionWatcherStopped) return;
                try {
                    const res = await fetch(checkUrl, {
                        method: 'GET',
                        credentials: 'same-origin',
                        cache: 'no-store',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (res.status === 401) {
                        sessionWatcherStopped = true;
                        let target = loginUrl;
                        try {
                            const data = await res.json();
                            if (data && data.redirect) target = data.redirect;
                        } catch (e) {}
                        window.location.replace(target);
                    }
                } catch (e) {}
            }

            setInterval(verifyActiveSession, 10000);
            // Menangani event global pada dokumen untuk interaksi pengguna
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) verifyActiveSession();
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>