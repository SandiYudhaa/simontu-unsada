{{-- Halaman Pemilihan Role Aktif bagi pengguna SIMONTU UNSADA --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role — SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
        body {
            overflow-x: clip;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .portal-shell {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            animation: portalEnter 0.42s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .portal-header-bg {
            background:
                radial-gradient(circle at 12% 18%, rgba(56, 189, 248, 0.18), transparent 46%),
                radial-gradient(circle at 88% 12%, rgba(99, 102, 241, 0.24), transparent 48%),
                linear-gradient(135deg, #091022 0%, #101d3b 52%, #172554 100%);
        }
        .btn-primary-grad {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 52%, #4f46e5 100%);
            box-shadow: 0 8px 20px -8px rgba(37, 99, 235, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.2);
            transition: transform 0.16s ease, box-shadow 0.2s ease, filter 0.18s ease;
        }
        .role-card {
            transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
            animation: cardStagger 0.36s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .role-card:hover:not(:disabled) {
            transform: translateY(-2px);
            border-color: #818cf8;
            box-shadow: 0 16px 32px -14px rgba(37, 99, 235, 0.26);
        }
        .role-card:hover:not(:disabled) .btn-primary-grad {
            filter: brightness(1.06);
            box-shadow: 0 12px 24px -8px rgba(37, 99, 235, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }
        .role-card:active:not(:disabled) {
            transform: scale(0.99);
        }
        .role-card:disabled {
            cursor: wait;
        }
        .role-list-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .role-list-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .role-list-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        @keyframes portalEnter {
            from {
                opacity: 0;
                transform: translateY(14px) scale(0.985);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes cardStagger {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .portal-shell, .role-card {
                animation: none;
            }
        }
    </style>
</head>
<body class="relative min-h-[100dvh] flex flex-col items-center justify-center p-4 sm:p-6 bg-[#070c18] overflow-x-hidden">
    {{-- Latar belakang Gedung Rektorat Universitas Darma Persada --}}
    <img
        src="{{ asset('images/bg-role.png') }}?v=6"
        onerror="this.onerror=null;this.src='{{ asset('image/bg-role.png') }}?v=6'"
        alt="Gedung Rektorat Universitas Darma Persada"
        class="fixed inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
    >
    <div class="fixed inset-0 bg-gradient-to-b from-slate-950/60 via-slate-950/40 to-slate-950/75 pointer-events-none"></div>

    @php
        $userName = trim((string) ($user->nama ?? 'Pengguna'));
        $nameParts = preg_split('/\s+/', $userName, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $initials = '';
        foreach (array_slice($nameParts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        if ($initials === '') {
            $initials = 'U';
        }
        $totalRoles = count($roleOptions);
        $hasPresensiRoute = \Illuminate\Support\Facades\Route::has('presensi.publik');
        $lastRoleStorageKey = 'simontu_last_role_' . ($user->id ?? 'user');
    @endphp

    <div class="relative z-10 w-full max-w-[620px]">
        <div class="portal-shell rounded-[28px] overflow-hidden shadow-[0_28px_70px_-18px_rgba(2,6,23,0.75)] border border-white/25">
            {{-- Header Portal --}}
            <div class="portal-header-bg px-5 py-5 sm:px-7 sm:py-6 text-white border-b border-white/10">
                {{-- Baris Identitas Kampus & Jam Langsung --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 sm:w-[52px] sm:h-[52px] rounded-2xl bg-white/10 border border-white/15 p-1.5 flex items-center justify-center shrink-0 shadow-inner">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}?v=2"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                                alt="Logo Universitas Darma Persada"
                                class="w-full h-full object-contain drop-shadow-[0_4px_10px_rgba(0,0,0,0.45)]"
                            >
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-[15px] sm:text-[17px] font-bold tracking-tight text-white leading-snug break-words">
                                Universitas Darma Persada
                            </div>
                            <div class="text-[11.5px] sm:text-xs text-slate-300 font-medium leading-snug mt-0.5 break-words">
                                Sistem Monitoring Kinerja dan Tugas (SIMONTU)
                            </div>
                        </div>
                    </div>

                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/10 border border-white/15 text-[11px] font-semibold text-sky-100 shrink-0">
                        <svg class="w-3.5 h-3.5 text-sky-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                        <span id="liveClockWib" class="tabular-nums">--:--:-- WIB</span>
                    </div>
                </div>

                {{-- Kartu Sapaan Pengguna & Aksi Akun --}}
                <div class="mt-4 pt-4 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-sky-400 via-blue-500 to-indigo-600 ring-2 ring-white/25 flex items-center justify-center font-display text-xs font-extrabold text-white shrink-0 shadow-md">
                            {{ $initials }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-[11px] font-medium text-sky-200/90 leading-snug">
                                <span id="greetingText">Selamat Datang</span>, <span id="liveDateText" class="text-slate-300"></span>
                            </div>
                            <div class="font-display text-sm sm:text-[15px] font-bold text-white leading-snug break-words">
                                {{ $userName }}
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            href="{{ route('profile.index') }}"
                            class="flex-1 sm:flex-none min-h-[38px] inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-100 text-xs font-semibold transition whitespace-nowrap"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <span>Profil</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <button
                                type="submit"
                                class="w-full min-h-[38px] inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-rose-500/85 border border-white/15 hover:border-rose-400/50 text-slate-100 text-xs font-semibold transition whitespace-nowrap"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Konten Utama Daftar Role --}}
            <div class="p-5 sm:p-6 bg-slate-50/90 space-y-4">
                {{-- Pesan Umpan Balik Sesi --}}
                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-2xl font-semibold flex items-start gap-2.5 leading-snug">
                        <svg class="w-4 h-4 shrink-0 text-rose-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if(session('success') || session('status'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-2xl font-semibold flex items-start gap-2.5 leading-snug">
                        <svg class="w-4 h-4 shrink-0 text-emerald-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                @endif

                {{-- Judul Bagian & Jumlah Akses --}}
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="space-y-0.5 min-w-0">
                        <h1 class="font-display text-base sm:text-[18px] font-bold text-slate-900 leading-tight tracking-tight">
                            Pilih Akses Role
                        </h1>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pilih peran kerja yang ingin Anda gunakan untuk memasuki dasbor SIMONTU.
                        </p>
                    </div>
                    <span class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200/80 text-[11px] font-bold text-indigo-700">
                        <svg class="w-3.5 h-3.5 text-indigo-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                        </svg>
                        <span>{{ $totalRoles }} Akses Aktif</span>
                    </span>
                </div>

                {{-- Pencarian Cepat (otomatis tampil bila akses lebih dari 3) --}}
                @if($totalRoles > 3)
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 105.64 5.64a7.5 7.5 0 0011.01 11.01z"/>
                        </svg>
                        <input
                            type="text"
                            id="roleSearchInput"
                            autocomplete="off"
                            placeholder="Cari nama role atau unit kerja..."
                            class="w-full h-10 pl-10 pr-9 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 transition"
                        >
                        <button
                            type="button"
                            id="clearRoleSearchBtn"
                            aria-label="Hapus pencarian"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif

                {{-- Daftar Kartu Role --}}
                <div id="roleListContainer" class="role-list-scroll space-y-2.5 max-h-[360px] sm:max-h-[400px] overflow-y-auto pr-0.5">
                    @forelse($roleOptions as $index => $opt)
                        @php
                            $roleLabel = trim((string) ($opt['label'] ?? 'Pengguna'));
                            $roleLower = mb_strtolower($roleLabel);
                            $rawUnit = trim((string) ($opt['unit'] ?? ''));
                            $cleanUnit = trim((string) preg_replace('/^\s*\d+\s*(?:—|–|-)\s*/u', '', $rawUnit));
                            $displayUnit = $cleanUnit !== '' ? $cleanUnit : ($rawUnit !== '' ? $rawUnit : 'Universitas Darma Persada');

                            if (str_contains($roleLower, 'admin')) {
                                $themeIconBg = 'bg-indigo-50 text-indigo-600 border-indigo-200/80';
                                $roleDesc = 'Pengelolaan sistem, manajemen pengguna, dan monitoring seluruh unit.';
                                $roleIcon = 'shield';
                            } elseif (str_contains($roleLower, 'kepala') || str_contains($roleLower, 'pimpinan') || str_contains($roleLower, 'kabag') || str_contains($roleLower, 'dekan') || str_contains($roleLower, 'rektor')) {
                                $themeIconBg = 'bg-emerald-50 text-emerald-600 border-emerald-200/80';
                                $roleDesc = 'Verifikasi laporan, pembagian tugas, dan evaluasi kinerja tim unit.';
                                $roleIcon = 'briefcase';
                            } elseif (str_contains($roleLower, 'pelapor')) {
                                $themeIconBg = 'bg-amber-50 text-amber-600 border-amber-200/80';
                                $roleDesc = 'Pengajuan tiket keluhan layanan dan pemantauan status penanganan.';
                                $roleIcon = 'ticket';
                            } else {
                                $themeIconBg = 'bg-sky-50 text-sky-600 border-sky-200/80';
                                $roleDesc = 'Pelaksanaan tugas harian, pelaporan progres, dan catatan kinerja.';
                                $roleIcon = 'clipboard';
                            }
                        @endphp

                        <form
                            action="{{ route('role.enter') }}"
                            method="POST"
                            class="role-item-form"
                            data-role-id="{{ $opt['role_user_id'] }}"
                            data-search-text="{{ mb_strtolower($roleLabel . ' ' . $displayUnit) }}"
                        >
                            @csrf
                            <input type="hidden" name="role_user_id" value="{{ $opt['role_user_id'] }}">
                            <button
                                type="submit"
                                style="animation-delay: {{ min($index * 55, 330) }}ms;"
                                class="role-card group w-full text-left bg-white rounded-2xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3.5 cursor-pointer shadow-sm shadow-slate-900/[0.03] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                            >
                                <div class="flex items-start gap-3.5 min-w-0 flex-1">
                                    {{-- Ikon Per-Role --}}
                                    <div class="w-11 h-11 rounded-xl border {{ $themeIconBg }} flex items-center justify-center shrink-0 mt-0.5 transition group-hover:scale-105">
                                        @if($roleIcon === 'shield')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                            </svg>
                                        @elseif($roleIcon === 'briefcase')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                            </svg>
                                        @elseif($roleIcon === 'ticket')
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                                            </svg>
                                        @else
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
                                            </svg>
                                        @endif
                                    </div>

                                    {{-- Informasi Role & Unit --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="font-display font-bold text-[14.5px] sm:text-[15.5px] text-slate-900 leading-snug break-words group-hover:text-indigo-700 transition">
                                                {{ $roleLabel }}
                                            </span>
                                            <span
                                                data-last-role-badge="{{ $opt['role_user_id'] }}"
                                                class="hidden inline-flex items-center px-2 py-0.5 rounded-md bg-amber-50 border border-amber-200/80 text-[10px] font-bold text-amber-700"
                                            >
                                                Terakhir Dipilih
                                            </span>
                                        </div>

                                        <div class="mt-1 inline-flex items-center gap-1.5 max-w-full text-xs font-semibold text-slate-600 leading-snug">
                                            <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                                            </svg>
                                            <span class="break-words">{{ $displayUnit }}</span>
                                        </div>

                                        <p class="mt-1 text-[11px] text-slate-500 leading-relaxed break-words">
                                            {{ $roleDesc }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Tombol Aksi Masuk --}}
                                <span class="role-enter-btn btn-primary-grad min-h-[38px] px-4 py-2 rounded-xl text-white text-xs font-semibold shrink-0 inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                    <span class="role-btn-label">Masuk</span>
                                    <svg class="role-btn-icon w-3.5 h-3.5 shrink-0 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                    <svg class="role-btn-spinner hidden w-3.5 h-3.5 shrink-0 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 px-5 py-8 text-center">
                            <div class="w-11 h-11 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-slate-800">Belum ada role aktif pada akun ini.</p>
                            <p class="text-[11.5px] text-slate-500 mt-1 leading-relaxed">
                                Silakan hubungi administrator SIMONTU untuk mengaktifkan akses peran kerja Anda.
                            </p>
                        </div>
                    @endforelse

                    {{-- Pesan Kosong Saat Pencarian Tidak Cocok --}}
                    <div id="roleSearchEmpty" class="hidden bg-white rounded-2xl border border-dashed border-slate-300 px-5 py-6 text-center">
                        <p class="text-xs font-semibold text-slate-700">Role atau unit kerja tidak ditemukan.</p>
                        <p class="text-[11px] text-slate-500 mt-1">Coba gunakan kata kunci pencarian lain.</p>
                    </div>
                </div>

                {{-- Footer Ringkas & Pintasan Presensi --}}
                <div class="pt-3 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2.5 text-[11px] text-slate-500">
                    <span>&copy; {{ date('Y') }} Universitas Darma Persada</span>

                    @if($hasPresensiRoute)
                        <a
                            href="{{ route('presensi.publik') }}"
                            class="inline-flex items-center gap-1.5 font-semibold text-indigo-600 hover:text-indigo-700 transition"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Buka Presensi Publik</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // 1. Jam WIB dan sapaan waktu dinamis
            const clockEl = document.getElementById('liveClockWib');
            const greetingEl = document.getElementById('greetingText');
            const dateEl = document.getElementById('liveDateText');

            function updateClockAndGreeting() {
                const now = new Date();
                try {
                    const timeStr = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).format(now).replace(/\./g, ':');

                    const dateStr = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'long',
                        day: 'numeric',
                        month: 'short',
                        year: 'numeric'
                    }).format(now);

                    const hourWib = parseInt(new Intl.DateTimeFormat('en-GB', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        hour12: false
                    }).format(now), 10);

                    let greeting = 'Selamat Malam';
                    if (hourWib >= 4 && hourWib < 11) greeting = 'Selamat Pagi';
                    else if (hourWib >= 11 && hourWib < 15) greeting = 'Selamat Siang';
                    else if (hourWib >= 15 && hourWib < 18) greeting = 'Selamat Sore';

                    if (clockEl) clockEl.textContent = timeStr + ' WIB';
                    if (greetingEl) greetingEl.textContent = greeting;
                    if (dateEl) dateEl.textContent = dateStr;
                } catch (e) {
                    if (clockEl) clockEl.textContent = now.toTimeString().slice(0, 8) + ' WIB';
                }
            }
            updateClockAndGreeting();
            setInterval(updateClockAndGreeting, 1000);

            // 2. Penanda "Terakhir Dipilih" via localStorage dan efek memuat saat submit
            const storageKey = @json($lastRoleStorageKey);
            const roleForms = Array.from(document.querySelectorAll('.role-item-form'));
            let isSubmittingRole = false;

            try {
                const savedRoleId = localStorage.getItem(storageKey);
                if (savedRoleId) {
                    const badge = document.querySelector('[data-last-role-badge="' + savedRoleId + '"]');
                    if (badge) {
                        badge.classList.remove('hidden');
                    }
                }
            } catch (e) {}

            roleForms.forEach((form) => {
                form.addEventListener('submit', function (e) {
                    if (isSubmittingRole) {
                        e.preventDefault();
                        return;
                    }
                    isSubmittingRole = true;

                    const roleId = form.getAttribute('data-role-id');
                    try {
                        if (roleId) localStorage.setItem(storageKey, roleId);
                    } catch (err) {}

                    const activeBtn = form.querySelector('button[type="submit"]');
                    roleForms.forEach((otherForm) => {
                        const btn = otherForm.querySelector('button[type="submit"]');
                        if (!btn) return;
                        btn.disabled = true;
                        if (otherForm !== form) {
                            btn.classList.add('opacity-50');
                        }
                    });

                    if (activeBtn) {
                        activeBtn.classList.add('border-indigo-400', 'ring-2', 'ring-indigo-200');
                        const label = activeBtn.querySelector('.role-btn-label');
                        const icon = activeBtn.querySelector('.role-btn-icon');
                        const spinner = activeBtn.querySelector('.role-btn-spinner');
                        if (label) label.textContent = 'Memuat...';
                        if (icon) icon.classList.add('hidden');
                        if (spinner) spinner.classList.remove('hidden');
                    }
                });
            });

            // 3. Pencarian cepat role (jika tersedia)
            const searchInput = document.getElementById('roleSearchInput');
            const clearBtn = document.getElementById('clearRoleSearchBtn');
            const emptyState = document.getElementById('roleSearchEmpty');

            function filterRoles() {
                if (!searchInput) return;
                const q = searchInput.value.trim().toLowerCase();
                if (clearBtn) clearBtn.classList.toggle('hidden', q === '');

                let visibleCount = 0;
                roleForms.forEach((form) => {
                    const haystack = form.getAttribute('data-search-text') || '';
                    const matched = q === '' || haystack.includes(q);
                    form.classList.toggle('hidden', !matched);
                    if (matched) visibleCount++;
                });

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0 || roleForms.length === 0);
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterRoles);
            }
            if (clearBtn && searchInput) {
                clearBtn.addEventListener('click', () => {
                    searchInput.value = '';
                    filterRoles();
                    searchInput.focus();
                });
            }

            // 4. Verifikasi sesi aktif berkala
            const checkUrl = @json(route('session.check'));
            const loginUrl = @json(route('login'));
            let stopped = false;

            async function verifyActiveSession() {
                if (stopped) return;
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
                        stopped = true;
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
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) verifyActiveSession();
            });
        })();
    </script>
</body>
</html>