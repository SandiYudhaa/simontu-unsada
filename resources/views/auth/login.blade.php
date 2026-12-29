{{-- Halaman Masuk (Login) SIMONTU UNSADA untuk autentikasi pengguna berbasis email atau username dan kata sandi --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-unsada.png') }}?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Gaya CSS khusus untuk penyesuaian tampilan dan responsivitas --}}
    <style>
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; scroll-behavior: smooth; }
        body { overflow-x: clip; }
        @media (max-width: 767px) {
            html { scroll-snap-type: y proximity; }
            .mobile-snap-section {
                scroll-snap-align: start;
                min-height: 100vh;
                min-height: 100svh;
            }
            #loginCardSection {
                min-height: 100vh;
                min-height: 100dvh;
            }
        }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .btn-primary-grad {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 52%, #4f46e5 100%);
            box-shadow: 0 10px 24px -8px rgba(37, 99, 235, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.18);
            transition: transform 0.16s ease, box-shadow 0.2s ease, filter 0.18s ease;
        }
        .btn-primary-grad:hover:not(:disabled) {
            filter: brightness(1.04);
            transform: translateY(-1px);
            box-shadow: 0 14px 28px -8px rgba(37, 99, 235, 0.62), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .btn-primary-grad:active:not(:disabled) {
            transform: translateY(0) scale(0.99);
            box-shadow: 0 6px 14px -6px rgba(37, 99, 235, 0.5);
        }
        .btn-primary-grad:disabled {
            opacity: 0.68;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
    </style>
</head>
<body class="min-h-[100dvh] flex flex-col md:items-center md:justify-center md:p-6 lg:p-0 lg:items-stretch lg:justify-start bg-[#eef2f7] lg:bg-[#f8fafc] overflow-x-hidden">
    <div class="w-full flex-1 flex flex-col md:flex-none md:flex-row md:max-w-[940px] md:rounded-3xl md:overflow-hidden md:shadow-2xl md:shadow-slate-300/70 md:border md:border-slate-200/80 md:bg-white lg:flex-1 lg:max-w-none lg:min-h-[100dvh] lg:rounded-none lg:shadow-none lg:border-0 lg:bg-[#f8fafc]">
    <div id="loginHeroSection" class="mobile-snap-section relative md:w-1/2 bg-[#090d16] text-white px-5 py-7 sm:px-8 sm:py-8 md:p-9 lg:p-14 flex flex-col justify-between overflow-hidden shrink-0">
        <img
            src="{{ asset('images/unsada.png') }}"
            onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
            alt="Gedung Universitas Darma Persada"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-40 select-none pointer-events-none"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b1224]/90 via-[#0f172a]/75 to-[#090d16]/90 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col justify-between flex-1 h-full gap-6">
            <div class="flex items-center gap-3.5 sm:gap-4">
                <div class="w-11 h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 lg:w-[68px] lg:h-[68px] flex items-center justify-center shrink-0">
                    <img
                        id="logoUnsadaImg"
                        src="{{ asset('images/logo-unsada.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                        alt="Logo Universitas Darma Persada"
                        class="w-full h-full object-contain drop-shadow-[0_6px_16px_rgba(0,0,0,0.55)]"
                    >
                </div>
                <div class="min-w-0">
                    <div class="font-display text-[16px] sm:text-lg md:text-xl lg:text-2xl font-bold tracking-tight text-white leading-snug drop-shadow-sm">
                        Universitas Darma Persada
                    </div>
                    <div class="text-[11.5px] sm:text-sm text-slate-200 font-medium mt-0.5 leading-snug">
                        Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)
                    </div>
                </div>
            </div>

            <div class="my-auto md:my-7 lg:my-10 space-y-4 md:space-y-5 lg:space-y-6 max-w-lg">
                <div class="space-y-2.5 lg:space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 text-blue-200 text-[10.5px] lg:text-[11px] font-semibold tracking-wider uppercase">
                        Portal Monitoring Kinerja
                    </span>

                    <h1 class="font-display text-[24px] sm:text-[28px] md:text-[30px] lg:text-[38px] font-bold tracking-[-0.015em] leading-[1.24] lg:leading-[1.28] text-white drop-shadow-sm">
                        Kelola Tugas dengan<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            Lebih Efisien
                        </span>
                    </h1>

                    <p class="text-[13px] sm:text-sm lg:text-[14.5px] text-slate-200/95 leading-relaxed lg:leading-7 max-w-md">
                        Sistem terintegrasi untuk penugasan, absensi, dan evaluasi kinerja karyawan.
                    </p>
                </div>

                <div class="space-y-2.5 md:space-y-3 pt-1">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/25 border border-blue-400/35 text-blue-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Task Management</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Penugasan dan pemantauan progres kerja secara terstruktur</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/25 border border-indigo-400/35 text-indigo-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Absensi &amp; Kinerja</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Rekap kehadiran dan laporan kinerja terintegrasi per unit kerja</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:hidden pt-2 flex justify-center">
                <a href="#loginCardSection" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/15 border border-white/20 backdrop-blur-sm text-xs font-semibold text-white/95 transition">
                    <span>Masuk Akun</span>
                    <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </a>
            </div>
            <div class="hidden md:block text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    <div id="loginCardSection" class="mobile-snap-section flex-1 md:w-1/2 bg-[#f8fafc] md:bg-white lg:bg-[#f8fafc] flex flex-col items-center justify-center px-4 py-8 sm:px-8 md:p-8 lg:p-14">
        <div class="w-full max-w-[450px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 md:rounded-none md:shadow-none md:border-0 md:p-2 lg:rounded-3xl lg:shadow-xl lg:shadow-slate-200/70 lg:border lg:border-slate-100 lg:p-9 p-5 sm:p-8 space-y-5">
            <div>
                <h2 class="font-display text-xl sm:text-2xl font-bold tracking-tight text-slate-900 leading-snug">Masuk Akun</h2>
                <p class="text-[13px] sm:text-sm text-slate-500 mt-1 leading-relaxed">Masuk untuk mengakses portal SIMONTU.</p>
            </div>

            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('security_alert'))
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menyiapkan variabel $secAlert untuk kebutuhan tampilan
                    $secAlert = session('security_alert');
                @endphp
                <div id="securityAlertBox" class="bg-rose-50/95 border border-rose-200/90 text-rose-950 rounded-2xl p-3.5 sm:p-4 shadow-sm shadow-rose-950/[0.03] transition-all duration-500 ease-out">
                    <div class="flex items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-7 h-7 rounded-lg bg-rose-100 border border-rose-200/80 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                            </div>
                            <div class="text-[13px] font-bold text-rose-900 leading-snug leading-snug break-words">
                                {{ $secAlert['title'] ?? 'Sesi Berakhir Otomatis' }}
                            </div>
                        </div>
                        <button type="button" id="closeSecurityAlert" aria-label="Tutup peringatan" class="w-7 h-7 rounded-lg text-rose-400 hover:text-rose-700 hover:bg-rose-100/80 flex items-center justify-center shrink-0 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <p class="text-[12px] text-rose-800/90 leading-relaxed text-justify mt-2">
                        {{ $secAlert['message'] ?? 'Akun ini baru saja masuk dari perangkat atau browser lain. Jika ini bukan Anda, segera masuk kembali dan ganti kata sandi.' }}
                    </p>
                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                    @if(!empty($secAlert['time']) || !empty($secAlert['ip']))
                        <div class="mt-2.5 pt-2.5 border-t border-rose-200/75 flex flex-wrap items-center justify-between gap-x-4 gap-y-1 text-[11px] leading-snug">
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if(!empty($secAlert['time']))
                                <div class="text-rose-700/85">
                                    <span class="font-medium">Waktu:</span>
                                    <span class="font-semibold text-rose-900 tabular-nums">{{ $secAlert['time'] }}</span>
                                </div>
                            @endif
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if(!empty($secAlert['ip']))
                                <div class="text-rose-700/85">
                                    <span class="font-medium">IP:</span>
                                    <span class="font-semibold text-rose-900 tabular-nums">{{ $secAlert['ip'] }}</span>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endif
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ session('success') }}</span>
                </div>
            @endif
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ session('info') }}</span>
                </div>
            @endif
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ session('error') }}</span>
                </div>
            @endif
            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
            @php
                // Menyiapkan variabel $lockoutRemaining untuk kebutuhan tampilan
                $lockoutRemaining = max((int) ($lockoutSeconds ?? 0), (int) session('lockout_seconds', 0));
                // Menyiapkan variabel $lockedUname untuk kebutuhan tampilan
                $lockedUname = (string) ($lockedUname ?? session('lockout_uname', old('uname', '')));
            @endphp
            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($lockoutRemaining > 0)
                <div id="loginLockoutBox" class="bg-amber-50/95 border border-amber-200/90 text-amber-950 px-3.5 py-3 sm:px-4 sm:py-3.5 rounded-xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 border border-amber-200/80 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-amber-950 leading-snug">Percobaan masuk gagal 3 kali</div>
                            <div class="text-[11px] font-medium text-amber-800/85 leading-snug mt-0.5">Coba lagi setelah waktu habis</div>
                        </div>
                    </div>
                    <span id="loginLockoutTimer" class="font-mono font-extrabold text-[13px] sm:text-sm text-amber-900 bg-amber-100/90 border border-amber-300/70 px-2.5 py-1.5 rounded-lg tabular-nums shrink-0 leading-none">--:--</span>
                </div>
            @elseif($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form id="loginForm" action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="loginUname" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Username</label>
                    <input
                        id="loginUname"
                        type="text"
                        name="uname"
                        value="{{ old('uname', $lockoutRemaining > 0 ? $lockedUname : '') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Masukkan Username"
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="loginPassword" class="block text-[13px] font-semibold text-slate-700">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700 hover:underline">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative">
                        <input
                            id="loginPassword"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan Kata Sandi"
                            class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('loginPassword')"
                            class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                            aria-label="Tampilkan kata sandi"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <button id="btnLoginSubmit" type="submit" class="w-full py-3.5 px-4 rounded-xl btn-primary-grad text-white font-semibold text-sm flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-blue-500/40 focus:ring-offset-2">
                    <svg class="w-4 h-4 shrink-0 opacity-95" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                    <span id="btnLoginSubmitLabel">Masuk</span>
                </button>
            </form>

            <div class="pt-1.5 space-y-3">
                <div class="relative flex items-center">
                    <div class="flex-grow border-t border-slate-200/90"></div>
                    <span class="shrink-0 mx-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Layanan Lainnya</span>
                    <div class="flex-grow border-t border-slate-200/90"></div>
                </div>
                <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                    <a href="{{ route('presensi.publik') }}" class="group flex items-center justify-center gap-2.5 py-2.5 px-3 sm:py-3 sm:px-3.5 rounded-xl bg-white border border-slate-200/90 hover:border-blue-300 hover:bg-blue-50/40 shadow-[0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_8px_18px_-8px_rgba(37,99,235,0.28)] hover:-translate-y-[1px] active:translate-y-0 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-blue-500/30">
                        <span class="w-8 h-8 rounded-lg bg-blue-50 border border-blue-100 text-blue-600 group-hover:bg-blue-600 group-hover:border-blue-600 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </span>
                        <span class="font-semibold text-[13px] text-slate-800 group-hover:text-blue-700 transition-colors">Presensi</span>
                    </a>
                    <a href="{{ route('register') }}" class="group flex items-center justify-center gap-2.5 py-2.5 px-3 sm:py-3 sm:px-3.5 rounded-xl bg-white border border-slate-200/90 hover:border-slate-300 hover:bg-slate-50/90 shadow-[0_1px_2px_rgba(15,23,42,0.04)] hover:shadow-[0_8px_18px_-8px_rgba(15,23,42,0.16)] hover:-translate-y-[1px] active:translate-y-0 transition-all duration-150 focus:outline-none focus:ring-2 focus:ring-slate-400/30">
                        <span class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200/80 text-slate-600 group-hover:bg-slate-800 group-hover:border-slate-800 group-hover:text-white flex items-center justify-center shrink-0 transition-colors duration-150">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                        </span>
                        <span class="font-semibold text-[13px] text-slate-800 group-hover:text-slate-950 transition-colors">Daftar Akun</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="md:hidden text-xs text-slate-400 mt-6 text-center">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    {{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
    <script>
        // Mengatur visibilitas atau validasi input kata sandi
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }

        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('btnLoginSubmit');
        const loginBtnLabel = document.getElementById('btnLoginSubmitLabel');
        const loginUname = document.getElementById('loginUname');
        const lockedUname = @json($lockedUname).trim().toLowerCase();
        let loginLockoutSec = {{ $lockoutRemaining }};
        let loginTimerInterval = null;

        // Memperbarui tampilan waktu atau hitung mundur secara langsung
        function formatCountdown(sec) {
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            return `${m}:${s}`;
        }

        // Menjalankan fungsi isCurrentUnameLocked untuk mendukung interaksi antarmuka
        function isCurrentUnameLocked() {
            if (loginLockoutSec <= 0) return false;
            if (!lockedUname || !loginUname) return true;
            return loginUname.value.trim().toLowerCase() === lockedUname;
        }

        // Menjalankan fungsi applyLoginLockoutState untuk mendukung interaksi antarmuka
        function applyLoginLockoutState() {
            const box = document.getElementById('loginLockoutBox');
            const timerEl = document.getElementById('loginLockoutTimer');
            const lockedNow = isCurrentUnameLocked();
            if (lockedNow) {
                const formatted = formatCountdown(loginLockoutSec);
                if (box) box.classList.remove('hidden');
                if (timerEl) timerEl.textContent = formatted;
                if (loginBtn) {
                    loginBtn.disabled = true;
                    loginBtn.classList.add('opacity-60', 'cursor-not-allowed');
                    if (loginBtnLabel) { loginBtnLabel.textContent = `Tunggu ${formatted}`; } else { loginBtn.textContent = `Tunggu ${formatted}`; }
                }
            } else {
                if (box) box.classList.add('hidden');
                if (loginBtn) {
                    loginBtn.disabled = false;
                    loginBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                    if (loginBtnLabel) { loginBtnLabel.textContent = 'Masuk'; } else { loginBtn.textContent = 'Masuk'; }
                }
            }
        }

        if (loginLockoutSec > 0) {
            applyLoginLockoutState();
            loginTimerInterval = setInterval(() => {
                loginLockoutSec -= 1;
                applyLoginLockoutState();
                if (loginLockoutSec <= 0) {
                    clearInterval(loginTimerInterval);
                }
            }, 1000);
        }

        if (loginUname) {
            loginUname.addEventListener('input', () => {
                if (loginLockoutSec > 0) {
                    applyLoginLockoutState();
                }
            });
        }

        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', (e) => {
                if (isCurrentUnameLocked()) {
                    e.preventDefault();
                    return;
                }
                loginBtn.disabled = true;
                if (loginBtnLabel) { loginBtnLabel.textContent = 'Memproses...'; } else { loginBtn.textContent = 'Memproses...'; }
            });
        }

        // Menjalankan fungsi makeLogoOuterTransparent untuk mendukung interaksi antarmuka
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
                for (let x = 0; x < w; x++) { pushEdge(x, 0); pushEdge(x, h - 1); }
                for (let y = 0; y < h; y++) { pushEdge(0, y); pushEdge(w - 1, y); }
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

        (function initSecurityAlertDismiss() {
            const alertBox = document.getElementById('securityAlertBox');
            if (!alertBox) return;

            let dismissed = false;
            // Menjalankan fungsi hideAlert untuk mendukung interaksi antarmuka
            function hideAlert() {
                if (dismissed) return;
                dismissed = true;
                alertBox.classList.add('opacity-0', '-translate-y-1', 'pointer-events-none');
                setTimeout(() => {
                    alertBox.classList.add('hidden');
                }, 450);
            }

            const closeBtn = document.getElementById('closeSecurityAlert');
            if (closeBtn) {
                closeBtn.addEventListener('click', hideAlert);
            }

            setTimeout(hideAlert, 10000);
        })();

        // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
            const hasLoginNotice = @json($errors->any() || session()->has('error') || session()->has('security_alert') || session()->has('success') || session()->has('info') || $lockoutRemaining > 0);
            if (hasLoginNotice && window.innerWidth < 768) {
                document.getElementById('loginCardSection')?.scrollIntoView({ behavior: 'auto', block: 'start' });
            }
            const logo = document.getElementById('logoUnsadaImg');
            if (!logo) return;
            if (logo.complete && logo.naturalWidth > 0) {
                makeLogoOuterTransparent(logo);
            } else {
                logo.addEventListener('load', () => makeLogoOuterTransparent(logo));
            }
        });
    </script>
</body>
</html>