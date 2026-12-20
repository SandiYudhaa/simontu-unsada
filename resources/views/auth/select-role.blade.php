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
            background: linear-gradient(135deg, #0b1224 0%, #111c36 55%, #1e293b 100%);
        }
        .role-card {
            transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease, background-color 0.16s ease;
        }
        .role-card:hover {
            transform: translateY(-1px);
            border-color: #94a3b8;
            box-shadow: 0 12px 24px -10px rgba(15, 23, 42, 0.16);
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
    <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-[2px] pointer-events-none"></div>

    <div class="relative z-10 w-full max-w-[600px] space-y-4">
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

            <div class="p-5 sm:p-6 bg-[#f8fafc] space-y-4">
                @if(session('error'))
                    <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold flex items-start gap-2.5 leading-snug">
                        <svg class="w-4 h-4 shrink-0 text-rose-500 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div>
                    <h1 class="font-display text-base sm:text-lg font-bold text-slate-900 leading-tight">Daftar Role</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih role untuk masuk sebagai <span class="font-semibold text-slate-700">{{ $user->nama }}</span></p>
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
                                    <div class="hidden sm:flex w-10 h-10 rounded-xl bg-slate-100 border border-slate-200/80 text-slate-700 items-center justify-center shrink-0 group-hover:bg-slate-900 group-hover:text-white group-hover:border-slate-900 transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0 space-y-0.5">
                                        <div class="font-display font-bold text-sm sm:text-[15px] text-slate-900 leading-snug">
                                            {{ $opt['label'] }}
                                        </div>
                                        <div class="flex flex-wrap items-center gap-x-1.5 gap-y-0.5 text-xs text-slate-500">
                                            <span class="font-semibold text-slate-700">{{ $user->uname }}</span>
                                            <span class="text-slate-300">&bull;</span>
                                            <span>{{ $opt['unit'] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <span class="px-3.5 py-1.5 rounded-xl bg-slate-100 text-slate-700 border border-slate-200/90 text-xs font-semibold shrink-0 group-hover:bg-[#0f172a] group-hover:text-white group-hover:border-[#0f172a] transition">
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