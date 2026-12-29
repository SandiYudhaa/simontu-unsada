{{-- Halaman Pemilihan Role Aktif SIMONTU UNSADA --}}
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
            background: rgba(244, 246, 250, 0.96);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            animation: portalEnter 0.35s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .portal-header-bg {
            background: linear-gradient(135deg, #162238 0%, #1d2e4c 58%, #24385c 100%);
        }
        .btn-calm-primary {
            background: #2b4c7e;
            box-shadow: 0 4px 12px -4px rgba(30, 58, 102, 0.35);
            transition: background-color 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
        }
        .role-card {
            background: #fbfcfe;
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
        }
        .role-card:hover:not(:disabled) {
            background: #ffffff;
            transform: translateY(-1px);
            border-color: #9bb1d0;
            box-shadow: 0 10px 24px -12px rgba(29, 46, 76, 0.2);
        }
        .role-card:hover:not(:disabled) .btn-calm-primary {
            background: #223d66;
            box-shadow: 0 6px 16px -4px rgba(30, 58, 102, 0.42);
        }
        .role-card:active:not(:disabled) {
            transform: scale(0.992);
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
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @media (prefers-reduced-motion: reduce) {
            .portal-shell { animation: none; }
        }
    </style>
</head>
<body class="relative min-h-[100dvh] flex flex-col items-center justify-center p-4 sm:p-6 bg-[#101827] overflow-x-hidden">
    {{-- Latar belakang Gedung Rektorat Universitas Darma Persada --}}
    <img
        src="{{ asset('images/bg-role.png') }}?v=6"
        onerror="this.onerror=null;this.src='{{ asset('image/bg-role.png') }}?v=6'"
        alt="Gedung Rektorat Universitas Darma Persada"
        class="fixed inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
    >
    <div class="fixed inset-0 bg-slate-950/50 pointer-events-none"></div>

    @php
        $userName = trim((string) ($user->nama ?? 'Pengguna'));
        $totalRoles = count($roleOptions);
        $hasPresensiRoute = \Illuminate\Support\Facades\Route::has('presensi.publik');
    @endphp

    <div class="relative z-10 w-full max-w-[580px]">
        <div class="portal-shell rounded-3xl overflow-hidden shadow-[0_24px_60px_-18px_rgba(15,23,42,0.58)] border border-white/20">
            {{-- Header Portal --}}
            <div class="portal-header-bg px-5 py-5 sm:px-6 sm:py-5 text-slate-100 border-b border-white/10">
                {{-- Baris Identitas Kampus & Waktu WIB --}}
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-white/10 border border-white/15 p-1.5 flex items-center justify-center shrink-0">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}?v=2"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                                alt="Logo Universitas Darma Persada"
                                class="w-full h-full object-contain"
                            >
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-[15px] sm:text-[16.5px] font-bold tracking-tight text-slate-50 leading-snug break-words">
                                Universitas Darma Persada
                            </div>
                            <div class="text-[11.5px] sm:text-xs text-slate-300 font-medium leading-snug mt-0.5 break-words">
                                Sistem Monitoring Kinerja dan Tugas (SIMONTU)
                            </div>
                        </div>
                    </div>

                    <div class="px-3 py-1.5 rounded-lg bg-white/10 border border-white/15 text-[11px] font-semibold text-slate-200 shrink-0">
                        <span id="liveClockWib" class="tabular-nums">--:--:-- WIB</span>
                    </div>
                </div>

                {{-- Baris Sapaan Pengguna & Aksi Akun --}}
                <div class="mt-4 pt-3.5 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-[11px] font-medium text-slate-300 leading-snug">
                            <span id="greetingText">Selamat Datang</span>, <span id="liveDateText"></span>
                        </div>
                        <div class="font-display text-sm sm:text-[15px] font-bold text-slate-50 leading-snug mt-0.5 break-words">
                            {{ $userName }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            href="{{ route('profile.index') }}"
                            class="flex-1 sm:flex-none min-h-[36px] inline-flex items-center justify-center px-4 py-1.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-100 text-xs font-semibold transition whitespace-nowrap"
                        >
                            Profil
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <button
                                type="submit"
                                class="w-full min-h-[36px] inline-flex items-center justify-center px-4 py-1.5 rounded-xl bg-white/10 hover:bg-rose-600/80 border border-white/15 hover:border-rose-400/50 text-slate-100 text-xs font-semibold transition whitespace-nowrap"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Konten Daftar Role --}}
            <div class="p-5 sm:p-6 bg-[#f4f6fa] space-y-4">
                {{-- Pesan Umpan Balik Sesi --}}
                @if(session('error'))
                    <div class="bg-[#fdf2f2] border border-[#f5c2c7] text-[#842029] text-xs px-4 py-3 rounded-xl font-medium leading-relaxed">
                        {{ session('error') }}
                    </div>
                @endif

                @if(session('success') || session('status'))
                    <div class="bg-[#eff8f3] border border-[#badbcc] text-[#195338] text-xs px-4 py-3 rounded-xl font-medium leading-relaxed">
                        {{ session('success') ?? session('status') }}
                    </div>
                @endif

                {{-- Judul Bagian & Badge Jumlah Akses --}}
                <div class="flex flex-wrap items-center justify-between gap-2.5">
                    <div class="space-y-0.5 min-w-0">
                        <h1 class="font-display text-base sm:text-[17.5px] font-bold text-slate-800 leading-tight tracking-tight">
                            Pilih Akses Role
                        </h1>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pilih peran kerja untuk masuk ke dasbor SIMONTU.
                        </p>
                    </div>
                    <span class="shrink-0 inline-flex items-center px-3 py-1 rounded-full bg-[#e6edf7] border border-[#cfdcf0] text-[11px] font-semibold text-[#2d4a77]">
                        {{ $totalRoles }} Akses Aktif
                    </span>
                </div>

                {{-- Pencarian Cepat (otomatis tampil bila akses lebih dari 3) --}}
                @if($totalRoles > 3)
                    <div class="relative">
                        <input
                            type="text"
                            id="roleSearchInput"
                            autocomplete="off"
                            placeholder="Cari nama role atau unit kerja..."
                            class="w-full h-10 px-3.5 pr-16 rounded-xl bg-[#fbfcfe] border border-slate-200/90 text-xs font-medium text-slate-700 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#7c99c2] focus:ring-2 focus:ring-[#dce6f4] transition"
                        >
                        <button
                            type="button"
                            id="clearRoleSearchBtn"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 px-2 py-1 rounded-lg text-[11px] font-semibold text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition"
                        >
                            Hapus
                        </button>
                    </div>
                @endif

                {{-- Daftar Kartu Role --}}
                <div id="roleListContainer" class="role-list-scroll space-y-2.5 max-h-[360px] sm:max-h-[400px] overflow-y-auto pr-0.5">
                    @forelse($roleOptions as $opt)
                        @php
                            $roleLabel = trim((string) ($opt['label'] ?? 'Pengguna'));
                            $roleLower = mb_strtolower($roleLabel);
                            $rawUnit = trim((string) ($opt['unit'] ?? ''));
                            $cleanUnit = trim((string) preg_replace('/^\s*\d+\s*(?:—|–|-)\s*/u', '', $rawUnit));
                            $displayUnit = $cleanUnit !== '' ? $cleanUnit : ($rawUnit !== '' ? $rawUnit : 'Universitas Darma Persada');

                            if (str_contains($roleLower, 'admin')) {
                                $unitBadgeClass = 'bg-[#e8eef7] text-[#2c4a75] border-[#d3dfef]';
                                $roleDesc = 'Pengelolaan sistem, manajemen pengguna, dan monitoring seluruh unit.';
                            } elseif (str_contains($roleLower, 'kepala') || str_contains($roleLower, 'pimpinan') || str_contains($roleLower, 'kabag') || str_contains($roleLower, 'dekan') || str_contains($roleLower, 'rektor')) {
                                $unitBadgeClass = 'bg-[#e7f3ee] text-[#255c47] border-[#cce4da]';
                                $roleDesc = 'Verifikasi laporan, pembagian tugas, dan evaluasi kinerja tim unit.';
                            } elseif (str_contains($roleLower, 'pelapor')) {
                                $unitBadgeClass = 'bg-[#f6efe4] text-[#735120] border-[#e8d9c0]';
                                $roleDesc = 'Pengajuan tiket keluhan layanan dan pemantauan status penanganan.';
                            } else {
                                $unitBadgeClass = 'bg-[#eaf2f8] text-[#2c526e] border-[#d2e2ee]';
                                $roleDesc = 'Pelaksanaan tugas harian, pelaporan progres, dan catatan kinerja.';
                            }
                        @endphp

                        <form
                            action="{{ route('role.enter') }}"
                            method="POST"
                            class="role-item-form"
                            data-search-text="{{ mb_strtolower($roleLabel . ' ' . $displayUnit) }}"
                        >
                            @csrf
                            <input type="hidden" name="role_user_id" value="{{ $opt['role_user_id'] }}">
                            <button
                                type="submit"
                                class="role-card group w-full text-left rounded-2xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-4 cursor-pointer shadow-sm shadow-slate-900/[0.03] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4a6fa5] focus-visible:ring-offset-2"
                            >
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-display font-bold text-[14.5px] sm:text-[15.5px] text-slate-800 leading-snug break-words group-hover:text-[#223d66] transition">
                                            {{ $roleLabel }}
                                        </span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg border text-[11px] font-semibold leading-snug {{ $unitBadgeClass }}">
                                            {{ $displayUnit }}
                                        </span>
                                    </div>

                                    <p class="mt-1.5 text-[11.5px] text-slate-500 leading-relaxed break-words">
                                        {{ $roleDesc }}
                                    </p>
                                </div>

                                <span class="role-enter-btn btn-calm-primary min-h-[38px] px-4 py-2 rounded-xl text-slate-50 text-xs font-semibold shrink-0 inline-flex items-center justify-center whitespace-nowrap">
                                    <span class="role-btn-label">Masuk</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="bg-[#fbfcfe] rounded-2xl border border-dashed border-slate-300 px-5 py-7 text-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada role aktif pada akun ini.</p>
                            <p class="text-[11.5px] text-slate-500 mt-1 leading-relaxed">
                                Silakan hubungi administrator SIMONTU untuk mengaktifkan akses peran kerja Anda.
                            </p>
                        </div>
                    @endforelse

                    {{-- Pesan Kosong Saat Pencarian Tidak Cocok --}}
                    <div id="roleSearchEmpty" class="hidden bg-[#fbfcfe] rounded-2xl border border-dashed border-slate-300 px-5 py-6 text-center">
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
                            class="font-semibold text-[#2b4c7e] hover:text-[#1e375c] transition"
                        >
                            Presensi Publik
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

            // 2. Efek memuat anti klik ganda saat memilih role
            const roleForms = Array.from(document.querySelectorAll('.role-item-form'));
            let isSubmittingRole = false;

            roleForms.forEach((form) => {
                form.addEventListener('submit', function (e) {
                    if (isSubmittingRole) {
                        e.preventDefault();
                        return;
                    }
                    isSubmittingRole = true;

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
                        activeBtn.classList.add('border-[#7c99c2]', 'ring-2', 'ring-[#dce6f4]');
                        const label = activeBtn.querySelector('.role-btn-label');
                        if (label) label.textContent = 'Memuat...';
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