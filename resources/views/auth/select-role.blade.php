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
            background: linear-gradient(135deg, #0b1936 0%, #0e3a75 55%, #1d4ed8 100%);
        }
        .role-card {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease, background-color 0.16s ease;
        }
        .role-card:hover {
            transform: translateY(-1px);
            border-color: #93c5fd;
            box-shadow: 0 12px 26px -10px rgba(37, 99, 235, 0.22);
        }
        .role-card:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body class="relative min-h-[100dvh] flex flex-col items-center justify-center p-4 sm:p-6 bg-[#090d16] overflow-x-hidden">
    <img
        src="{{ asset('images/unsada.png') }}"
        onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
        alt="Gedung Universitas Darma Persada"
        class="fixed inset-0 w-full h-full object-cover object-center select-none pointer-events-none"
    >
    <div class="fixed inset-0 bg-gradient-to-br from-[#0b1224]/75 via-slate-900/60 to-[#090d16]/80 backdrop-blur-[2px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[600px] space-y-4">
        <div class="rounded-3xl overflow-hidden shadow-2xl shadow-slate-950/50 border border-white/20 bg-white/95 backdrop-blur-md">
            <div class="portal-header-bg px-5 py-5 sm:px-6 sm:py-6 text-white">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 flex items-center justify-center shrink-0">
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
                            <div class="text-[11.5px] sm:text-xs text-blue-100/90 font-medium leading-snug mt-0.5">
                                Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a
                            href="{{ route('profile.index') }}"
                            class="flex-1 sm:flex-none h-9 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-xs font-semibold transition"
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
                                class="w-full h-9 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-white/15 hover:bg-rose-500/85 border border-white/20 text-white text-xs font-semibold transition"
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

            <div class="p-5 sm:p-6 bg-[#f8fafc] space-y-4">
                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold flex items-start gap-2.5 leading-snug">
                        <svg class="w-4 h-4 shrink-0 text-rose-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h1 class="font-display text-base sm:text-lg font-bold text-slate-900 leading-tight">Daftar Role</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Pilih role untuk masuk sebagai <span class="font-semibold text-slate-700">{{ $user->nama }}</span></p>
                    </div>
                </div>

                <div class="space-y-2.5">
                    @foreach($roleOptions as $opt)
                        <form action="{{ route('role.enter') }}" method="POST">
                            @csrf
                            <input type="hidden" name="role_user_id" value="{{ $opt['role_user_id'] }}">
                            <button
                                type="submit"
                                class="role-card group w-full text-left bg-white rounded-2xl border border-slate-200/90 px-4 py-3.5 sm:px-5 sm:py-4 flex items-center justify-between gap-3 cursor-pointer"
                            >
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="font-display font-bold text-sm sm:text-[15px] text-slate-900 group-hover:text-blue-700 transition leading-snug">
                                            {{ $opt['label'] }}
                                        </div>
                                        <div class="text-xs text-slate-500 truncate">
                                            <span class="font-semibold text-slate-700">{{ $user->uname }}</span>
                                            <span class="mx-1.5 text-slate-300">&bull;</span>
                                            <span>{{ $opt['unit'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <span class="px-3.5 py-1.5 rounded-xl bg-blue-50 text-blue-700 border border-blue-200/80 text-xs font-semibold shrink-0 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition">
                                    Masuk
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="text-center text-xs text-slate-200/80 drop-shadow-sm">
            &copy; {{ date('Y') }} Universitas Darma Persada
        </div>
    </div>
</body>
</html>