{{-- Halaman Pemilihan Role Aktif bagi pengguna yang memiliki lebih dari satu peran di SIMONTU UNSADA --}}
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
    {{-- Gaya CSS khusus untuk penyesuaian tampilan dan responsivitas --}}
    <style>
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
        body { overflow-x: clip; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .portal-header-bg {
            background: linear-gradient(135deg, #0b1224 0%, #111c36 55%, #1e293b 100%);
        }
        .role-card {
            transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease, background-color 0.18s ease;
        }
        .role-card:hover {
            transform: translateY(-1px);
            border-color: #a5b4fc;
            box-shadow: 0 14px 28px -12px rgba(37, 99, 235, 0.22);
        }
        .role-card:active {
            transform: scale(0.99);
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
    </style>
</head>
<body class="relative min-h-[100dvh] flex flex-col items-center justify-center p-4 sm:p-6 bg-[#090d16] overflow-x-hidden">
    <img
        src="{{ asset('images/bg-role.png') }}?v=6"
        onerror="this.onerror=null;this.src='{{ asset('image/bg-role.png') }}?v=6'"
        alt="Gedung Rektorat Universitas Darma Persada"
        class="fixed inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
    >
    <div class="fixed inset-0 bg-slate-950/35 pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[580px]">
        <div class="rounded-3xl overflow-hidden shadow-2xl shadow-slate-950/50 border border-white/15 bg-white">
            <div class="portal-header-bg px-5 py-5 sm:px-6 sm:py-6 text-white border-b border-white/10">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 sm:w-14 sm:h-14 flex items-center justify-center shrink-0">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}?v=2"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}?v=2'"
                                alt="Logo Universitas Darma Persada"
                                class="w-full h-full object-contain drop-shadow-[0_4px_12px_rgba(0,0,0,0.45)]"
                            >
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-[15px] sm:text-[17px] font-bold tracking-tight text-white leading-snug">
                                Universitas Darma Persada
                            </div>
                            <div class="text-[11.5px] sm:text-xs text-slate-300 font-medium leading-snug mt-0.5">
                                Sistem Monitoring Tugas &amp; Kinerja
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            href="{{ route('profile.index') }}"
                            class="flex-1 sm:flex-none h-9 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-100 text-xs font-semibold transition"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <span>Profil</span>
                        </a>

                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                        <form action="{{ route('logout') }}" method="POST" class="flex-1 sm:flex-none">
                            @csrf
                            <button
                                type="submit"
                                class="w-full h-9 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-white/10 hover:bg-rose-500/80 border border-white/15 text-slate-100 text-xs font-semibold transition"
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

            <div class="p-5 sm:p-6 bg-slate-50/95 space-y-4">
                {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold flex items-start gap-2.5 leading-snug">
                        <svg class="w-4 h-4 shrink-0 text-rose-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div class="space-y-1">
                    <div class="flex items-center justify-between gap-3">
                        <h1 class="font-display text-base sm:text-[18px] font-bold text-slate-900 leading-tight tracking-tight">
                            Daftar Role
                        </h1>
                        <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full bg-indigo-50 border border-indigo-100 text-[11px] font-semibold text-indigo-700">
                            {{ count($roleOptions) }} Akses
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pilih role untuk masuk sebagai <span class="font-semibold text-slate-800">{{ $user->nama }}</span>
                    </p>
                </div>

                <div class="role-list-scroll space-y-2.5 max-h-[340px] sm:max-h-[380px] overflow-y-auto">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($roleOptions as $opt)
                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                        <form action="{{ route('role.enter') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role_user_id" value="{{ $opt['role_user_id'] }}">
                            <button
                                type="submit"
                                class="role-card group w-full text-left bg-white rounded-2xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3 cursor-pointer shadow-sm shadow-slate-900/[0.03] focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2"
                            >
                                <div class="min-w-0">
                                    <div class="font-display font-bold text-[14px] sm:text-[15px] text-slate-900 leading-snug leading-snug break-words group-hover:text-indigo-700 transition">
                                        {{ $opt['label'] }}
                                    </div>
                                    <div class="mt-1 inline-flex items-center gap-1.5 max-w-full text-[11.5px] sm:text-xs font-medium text-slate-500 leading-none">
                                        <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                                        </svg>
                                        <span class="leading-snug break-words">{{ $opt['unit'] }}</span>
                                    </div>
                                </div>

                                <span class="px-4 py-2 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-xs font-semibold shrink-0 shadow-sm shadow-indigo-500/25 group-hover:from-blue-700 group-hover:to-indigo-700 group-hover:shadow-md group-hover:shadow-indigo-500/30 transition">
                                    Masuk
                                </span>
                            </button>
                        </form>
                    @empty
                        <div class="bg-white rounded-2xl border border-dashed border-slate-300 px-4 py-6 text-center">
                            <p class="text-xs font-semibold text-slate-700">Belum ada role aktif pada akun ini.</p>
                            <p class="text-[11.5px] text-slate-500 mt-1">Hubungi administrator untuk menambahkan akses role.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    {{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
    <script>
        (function () {
            const checkUrl = @json(route('session.check'));
            const loginUrl = @json(route('login'));
            let stopped = false;

            // Menjalankan fungsi verifyActiveSession untuk mendukung interaksi antarmuka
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
            // Menangani event global pada dokumen untuk interaksi pengguna
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) verifyActiveSession();
            });
        })();
    </script>
</body>
</html>