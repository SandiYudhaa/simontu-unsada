<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Role — SIMONTU UNSADA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        h1, h2, .font-display {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
        .portal-header-bg {
            background: linear-gradient(135deg, #003b73 0%, #0a4d94 55%, #1d4ed8 100%);
        }
        .role-card {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
        }
        .role-card:hover {
            transform: translateY(-1px);
            border-color: #93c5fd;
            box-shadow: 0 10px 25px -8px rgba(37, 99, 235, 0.2);
        }
        .role-card:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body class="relative min-h-[100dvh] flex items-center justify-center p-4 sm:p-6 bg-slate-900 overflow-x-hidden">
    <img
        src="{{ asset('images/unsada.png') }}"
        onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
        alt="Gedung Universitas Darma Persada"
        class="fixed inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
    >
    <div class="fixed inset-0 bg-slate-900/35 backdrop-blur-[1.5px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[640px] rounded-2xl overflow-hidden shadow-2xl shadow-slate-950/40 border border-white/60 bg-[#f3f6fb]/95 backdrop-blur-md">
        <div class="portal-header-bg px-4 py-4 sm:px-6 sm:py-5 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white p-1.5 shadow-md flex items-center justify-center shrink-0">
                        <img
                            src="{{ asset('images/logo-unsada.png') }}"
                            onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                            alt="Logo Universitas Darma Persada"
                            class="w-full h-full object-contain"
                        >
                    </div>
                    <div class="min-w-0">
                        <div class="text-[11px] sm:text-xs text-blue-100 font-medium leading-tight">
                            Sistem Monitoring Tugas &amp; Kinerja
                        </div>
                        <div class="font-display text-sm sm:text-base font-extrabold tracking-tight text-white uppercase leading-snug mt-0.5">
                            Universitas Darma Persada
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a
                        href="{{ route('profile.index') }}"
                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                        <span>Halaman Profil</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="flex-1 sm:flex-none">
                        @csrf
                        <button
                            type="submit"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-white/15 hover:bg-rose-500/80 border border-white/20 text-white text-xs font-semibold transition"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="p-4 sm:p-6 space-y-4">
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="font-display text-base sm:text-lg font-bold text-slate-800 leading-tight">Daftar Role</h1>
                    <p class="text-xs text-slate-500 mt-0.5">SIMONTU UNSADA &bull; {{ $user->nama }}</p>
                </div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white border border-slate-200 text-[11px] font-semibold text-slate-600">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Terdeteksi Otomatis
                </span>
            </div>

            <div class="space-y-2.5">
                @foreach($roleOptions as $opt)
                    <form action="{{ route('role.enter') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role_user_id" value="{{ $opt['role_user_id'] }}">
                        <button
                            type="submit"
                            class="role-card w-full text-left bg-white rounded-xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3 cursor-pointer"
                        >
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-display font-bold text-sm sm:text-[15px] text-[#0a4d94]">
                                        {{ $opt['label'] }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold {{ $opt['badge_class'] }}">
                                        {{ $opt['kategori'] }}
                                    </span>
                                </div>
                                <div class="text-xs text-slate-500 truncate">
                                    <span class="font-semibold text-slate-700">{{ $user->uname }}</span>
                                    <span class="mx-1 text-slate-300">:</span>
                                    <span>{{ $opt['unit'] }}</span>
                                </div>
                            </div>

                            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </div>
                        </button>
                    </form>
                @endforeach
            </div>

            <div class="pt-1 flex items-center justify-between text-[11px] text-slate-400">
                <span>Klik role di atas untuk masuk ke portal.</span>
                <span>&copy; {{ date('Y') }} UNSADA</span>
            </div>
        </div>
    </div>
</body>
</html>