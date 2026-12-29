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
        .portal-header-calm {
            background:
                radial-gradient(ellipse 85% 95% at 10% 0%, rgba(125, 175, 226, 0.16) 0%, transparent 58%),
                radial-gradient(ellipse 75% 85% at 92% 100%, rgba(148, 163, 214, 0.14) 0%, transparent 60%),
                linear-gradient(140deg, #142038 0%, #1b2c4a 52%, #22375a 100%);
        }
        .portal-header-mesh {
            background-image: radial-gradient(rgba(226, 232, 240, 0.11) 1px, transparent 1px);
            background-size: 20px 20px;
            mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0.08) 100%);
            -webkit-mask-image: linear-gradient(180deg, rgba(0, 0, 0, 0.55) 0%, rgba(0, 0, 0, 0.08) 100%);
        }
        .portal-shell {
            background: rgba(244, 247, 251, 0.96);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow:
                0 28px 65px -18px rgba(8, 15, 32, 0.62),
                0 0 0 1px rgba(255, 255, 255, 0.22),
                0 0 40px -10px rgba(59, 130, 246, 0.22);
            animation: portalEnter 0.42s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .btn-calm-primary {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #274a80 0%, #2f5794 100%);
            box-shadow: 0 6px 16px -6px rgba(30, 58, 102, 0.45), inset 0 1px 0 rgba(255, 255, 255, 0.16);
            transition: transform 0.16s ease, box-shadow 0.2s ease, filter 0.18s ease;
        }
        .btn-calm-primary::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.18) 50%, transparent 75%);
            transform: translateX(-130%);
            transition: transform 0.55s ease;
        }
        .role-card {
            position: relative;
            overflow: hidden;
            background: #fbfcfe;
            transition: transform 0.22s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
            animation: roleCardIn 0.38s cubic-bezier(0.16, 1, 0.3, 1) both;
        }
        .role-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 12px;
            bottom: 12px;
            width: 3px;
            border-radius: 9999px;
            background: linear-gradient(180deg, #3b6cb5 0%, #6089c7 100%);
            opacity: 0;
            transform: scaleY(0.5);
            transition: opacity 0.22s ease, transform 0.22s ease;
        }
        .role-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, transparent 30%, rgba(191, 211, 240, 0.16) 50%, transparent 70%);
            transform: translateX(-120%);
            transition: transform 0.65s ease;
            pointer-events: none;
        }
        .role-card:hover:not(:disabled) {
            background: #ffffff;
            transform: translateY(-2px);
            border-color: #9bb3d6;
            box-shadow: 0 14px 28px -14px rgba(29, 49, 84, 0.24);
        }
        .role-card:hover:not(:disabled)::before {
            opacity: 1;
            transform: scaleY(1);
        }
        .role-card:hover:not(:disabled)::after {
            transform: translateX(120%);
        }
        .role-card:hover:not(:disabled) .btn-calm-primary {
            filter: brightness(1.06);
            box-shadow: 0 10px 20px -6px rgba(30, 58, 102, 0.52), inset 0 1px 0 rgba(255, 255, 255, 0.22);
        }
        .role-card:hover:not(:disabled) .btn-calm-primary::after {
            transform: translateX(130%);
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
        @keyframes roleCardIn {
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
            .portal-shell, .role-card { animation: none; }
            .role-card::after, .btn-calm-primary::after { display: none; }
        }
    </style>
</head>
<body class="relative min-h-[100dvh] flex flex-col items-center justify-center p-4 sm:p-6 bg-[#0d1524] overflow-x-hidden">
    {{-- Latar belakang halaman Gedung Rektorat Universitas Darma Persada --}}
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
    @endphp

    <div class="relative z-10 w-full max-w-[560px]">
        <div class="portal-shell rounded-[26px] overflow-hidden">
            {{-- Header Portal dengan Gradasi Biru Slate Lembut --}}
            <div class="portal-header-calm relative overflow-hidden px-5 py-5 sm:px-6 sm:py-5 text-slate-100 border-b border-white/10">
                <div class="portal-header-mesh absolute inset-0 pointer-events-none"></div>

                <div class="relative z-10">
                    {{-- Identitas Kampus & Aplikasi --}}
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 sm:w-[54px] sm:h-[54px] rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 p-1.5 flex items-center justify-center shrink-0 shadow-lg shadow-slate-950/30">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}?v=2"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                                alt="Logo Universitas Darma Persada"
                                class="w-full h-full object-contain drop-shadow-[0_3px_8px_rgba(0,0,0,0.4)]"
                            >
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-[15.5px] sm:text-[17.5px] font-bold tracking-tight text-white leading-snug break-words">
                                Universitas Darma Persada
                            </div>
                            <div class="text-[11.5px] sm:text-xs text-slate-200/90 font-medium leading-snug mt-0.5 break-words">
                                Sistem Monitoring Kinerja dan Tugas (SIMONTU)
                            </div>
                        </div>
                    </div>

                    {{-- Tanggal Lengkap, Nama Pengguna & Aksi Akun --}}
                    <div class="mt-4 pt-3.5 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div id="liveDateText" class="text-[11px] font-medium text-sky-100/85 leading-snug"></div>
                            <div class="font-display text-sm sm:text-[15.5px] font-bold text-white leading-snug mt-0.5 break-words">
                                {{ $userName }}
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a
                                href="{{ route('profile.index') }}"
                                class="flex-1 sm:flex-none min-h-[36px] inline-flex items-center justify-center px-4 py-1.5 rounded-xl bg-white/12 hover:bg-white/22 backdrop-blur-sm border border-white/20 text-slate-50 text-xs font-semibold transition whitespace-nowrap"
                            >
                                Profil
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="flex-1 sm:flex-none">
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full min-h-[36px] inline-flex items-center justify-center px-4 py-1.5 rounded-xl bg-white/12 hover:bg-rose-600/85 backdrop-blur-sm border border-white/20 hover:border-rose-400/50 text-slate-50 text-xs font-semibold transition whitespace-nowrap"
                                >
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Konten Daftar Role --}}
            <div class="p-5 sm:p-6 bg-[#f3f6fb] space-y-3.5">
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
                <div class="flex items-center justify-between gap-3">
                    <h1 class="font-display text-[15.5px] sm:text-[17px] font-bold text-slate-800 leading-tight tracking-tight">
                        Pilih Akses Role
                    </h1>
                    <span class="shrink-0 inline-flex items-center px-3 py-1 rounded-full bg-[#e6edf7] border border-[#cfdcf0] text-[11px] font-semibold text-[#2a4773]">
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
                    @forelse($roleOptions as $index => $opt)
                        @php
                            $roleLabel = trim((string) ($opt['label'] ?? 'Pengguna'));
                            $roleLower = mb_strtolower($roleLabel);
                            $rawUnit = trim((string) ($opt['unit'] ?? ''));
                            $cleanUnit = trim((string) preg_replace('/^\s*[A-Za-z0-9._-]+\s*(?:—|–|-)\s*/u', '', $rawUnit));
                            $displayUnit = $cleanUnit !== '' ? $cleanUnit : ($rawUnit !== '' ? $rawUnit : 'Universitas Darma Persada');

                            if (str_contains($roleLower, 'admin')) {
                                $unitBadgeClass = 'bg-[#e8eef7] text-[#2b4873] border-[#d3dfef]';
                            } elseif (str_contains($roleLower, 'kepala') || str_contains($roleLower, 'pimpinan') || str_contains($roleLower, 'kabag') || str_contains($roleLower, 'dekan') || str_contains($roleLower, 'rektor')) {
                                $unitBadgeClass = 'bg-[#e7f3ee] text-[#255c47] border-[#cce4da]';
                            } elseif (str_contains($roleLower, 'pelapor')) {
                                $unitBadgeClass = 'bg-[#f6efe4] text-[#735120] border-[#e8d9c0]';
                            } else {
                                $unitBadgeClass = 'bg-[#eaf2f8] text-[#2c526e] border-[#d2e2ee]';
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
                                style="animation-delay: {{ min($index * 60, 300) }}ms;"
                                class="role-card group w-full text-left rounded-2xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-3.5 flex items-center justify-between gap-3.5 cursor-pointer shadow-sm shadow-slate-900/[0.03] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4a6fa5] focus-visible:ring-offset-2"
                            >
                                <div class="min-w-0 flex-1 space-y-1">
                                    <div class="font-display font-bold text-[14.5px] sm:text-[15.5px] text-slate-800 leading-snug break-words group-hover:text-[#1f3b66] transition">
                                        {{ $roleLabel }}
                                    </div>
                                    <div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg border text-[11px] font-semibold leading-snug {{ $unitBadgeClass }}">
                                            {{ $displayUnit }}
                                        </span>
                                    </div>
                                </div>

                                <span class="role-enter-btn btn-calm-primary min-h-[38px] px-4 py-2 rounded-xl text-slate-50 text-xs font-semibold shrink-0 inline-flex items-center justify-center whitespace-nowrap">
                                    <span class="role-btn-label relative z-10">Masuk</span>
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="bg-[#fbfcfe] rounded-2xl border border-dashed border-slate-300 px-5 py-7 text-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada role aktif pada akun ini.</p>
                        </div>
                    @endforelse

                    {{-- Pesan Kosong Saat Pencarian Tidak Cocok --}}
                    <div id="roleSearchEmpty" class="hidden bg-[#fbfcfe] rounded-2xl border border-dashed border-slate-300 px-5 py-6 text-center">
                        <p class="text-xs font-semibold text-slate-700">Role atau unit kerja tidak ditemukan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            // 1. Hari dan tanggal lengkap zona Asia/Jakarta
            const dateEl = document.getElementById('liveDateText');
            function updateFullDate() {
                if (!dateEl) return;
                const now = new Date();
                try {
                    const dateStr = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    }).format(now);
                    dateEl.textContent = dateStr;
                } catch (e) {
                    dateEl.textContent = now.toLocaleDateString('id-ID');
                }
            }
            updateFullDate();
            setInterval(updateFullDate, 60000);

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