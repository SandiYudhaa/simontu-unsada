{{-- Halaman Atur Ulang Kata Sandi untuk pemulihan akses akun melalui verifikasi OTP email --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi — SIMONTU UNSADA</title>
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
        .tabular-nums { font-variant-numeric: tabular-nums; }
        .btn-primary-grad {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #1e3a66 0%, #274a80 55%, #2f5794 100%);
            box-shadow: 0 10px 22px -10px rgba(23, 46, 84, 0.58), inset 0 1px 0 rgba(255, 255, 255, 0.18);
            transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.22s ease, filter 0.18s ease;
        }
        .btn-primary-grad::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.18) 50%, transparent 75%);
            transform: translateX(-130%);
            transition: transform 0.6s ease;
            pointer-events: none;
        }
        .btn-primary-grad:hover:not(:disabled) {
            filter: brightness(1.06);
            transform: translateY(-1.5px);
            box-shadow: 0 14px 26px -10px rgba(23, 46, 84, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.24);
        }
        .btn-primary-grad:hover:not(:disabled)::after {
            transform: translateX(130%);
        }
        .btn-primary-grad:active:not(:disabled) {
            transform: translateY(0) scale(0.99);
            box-shadow: 0 6px 14px -6px rgba(23, 46, 84, 0.5);
        }
        .btn-primary-grad:disabled {
            opacity: 0.68;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .btn-secondary-clean {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid rgba(203, 213, 225, 0.9);
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
            transition: transform 0.18s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
        }
        .btn-secondary-clean::after {
            content: '';
            position: absolute;
            left: 20%;
            right: 20%;
            bottom: 0;
            height: 2px;
            border-radius: 9999px;
            background: linear-gradient(90deg, transparent, #2b4c7e, transparent);
            opacity: 0;
            transform: scaleX(0.4);
            transition: opacity 0.22s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }
        .btn-secondary-clean:hover {
            background: #f6f9fd;
            border-color: #9bb3d6;
            color: #1e3a66;
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -12px rgba(30, 58, 102, 0.26);
        }
        .btn-secondary-clean:hover::after {
            opacity: 1;
            transform: scaleX(1);
        }
        .btn-secondary-clean:active {
            transform: translateY(0) scale(0.99);
        }
    </style>
</head>
<body class="min-h-[100dvh] flex flex-col md:items-center md:justify-center md:p-6 bg-[#eef2f7] overflow-x-hidden">
    <div class="w-full flex-1 flex flex-col md:flex-none md:flex-row md:max-w-[940px] md:rounded-3xl md:overflow-hidden md:shadow-2xl md:shadow-slate-300/70 md:border md:border-slate-200/80 md:bg-white">
    <div class="relative md:w-1/2 bg-[#090d16] text-white px-5 py-6 sm:px-8 sm:py-7 md:p-9 flex flex-col justify-between overflow-hidden shrink-0">
        <img
            src="{{ asset('images/unsada.png') }}"
            onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
            alt="Gedung Universitas Darma Persada"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-40 select-none pointer-events-none"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b1224]/90 via-[#0f172a]/75 to-[#090d16]/90 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col justify-start gap-7 md:gap-8 h-full">
            <div class="flex items-center gap-3.5 sm:gap-4">
                <div class="w-11 h-11 sm:w-12 sm:h-12 md:w-14 md:h-14 flex items-center justify-center shrink-0">
                    <img
                        id="logoUnsadaImg"
                        src="{{ asset('images/logo-unsada.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                        alt="Logo Universitas Darma Persada"
                        class="w-full h-full object-contain drop-shadow-[0_6px_16px_rgba(0,0,0,0.55)]"
                    >
                </div>
                <div class="min-w-0">
                    <div class="font-display text-[16px] sm:text-lg md:text-[19px] font-bold tracking-tight text-white leading-snug drop-shadow-sm">
                        Universitas Darma Persada
                    </div>
                    <div class="text-[11px] sm:text-xs text-slate-200/95 font-medium mt-0.5 leading-snug">
                        Sistem Monitoring Kinerja dan Tugas (SIMONTU)
                    </div>
                </div>
            </div>

            <div class="space-y-4 md:space-y-5 max-w-lg">
                <div class="space-y-2.5">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 text-blue-200 text-[10.5px] font-semibold tracking-wider uppercase">
                        Pemulihan Akses Akun
                    </span>

                    <h1 class="font-display text-[24px] sm:text-[28px] md:text-[30px] font-bold tracking-[-0.015em] leading-[1.24] text-white drop-shadow-sm">
                        Atur Ulang<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            Kata Sandi Anda
                        </span>
                    </h1>

                    <p class="text-[13px] sm:text-sm text-slate-200/95 leading-relaxed max-w-md">
                        Verifikasi akun terdaftar dengan kode OTP 6 digit untuk memperbarui kata sandi SIMONTU.
                    </p>
                </div>

                <div class="hidden md:block space-y-3 pt-1">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/25 border border-blue-400/35 text-blue-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Verifikasi Kode OTP</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Kode verifikasi 6 digit dikirim ke email aktif dan berlaku 10 menit</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/25 border border-indigo-400/35 text-indigo-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Keamanan Akses Akun</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Kata sandi baru langsung aktif setelah proses verifikasi selesai</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden md:block mt-auto pt-4 text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    <div class="flex-1 md:w-1/2 bg-[#f8fafc] md:bg-white flex flex-col items-center justify-start md:justify-center px-4 pt-5 pb-8 sm:px-8 sm:pt-6 md:p-8">
        <div class="w-full max-w-[450px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 md:rounded-none md:shadow-none md:border-0 md:p-2 p-5 sm:p-8 space-y-5">
            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
            @php
                // Menyiapkan variabel $lockoutRemaining untuk kebutuhan tampilan
                $lockoutRemaining = max((int) ($lockoutSeconds ?? 0), (int) session('lockout_seconds', 0));
                // Menyiapkan variabel $lockedUname untuk kebutuhan tampilan
                $lockedUname      = (string) ($lockedUname ?? session('lockout_uname', old('uname', '')));
                // Menyiapkan variabel $lockedEmail untuk kebutuhan tampilan
                $lockedEmail      = (string) ($lockedEmail ?? old('email', ''));
                // Menentukan flag kondisi hak akses atau status tampilan
                $isStepTwo        = !empty($hasOtpSession);
                // Menyiapkan variabel $resendSec untuk kebutuhan tampilan
                $resendSec        = (int) ($resendWait ?? 0);
                // Menyiapkan variabel $expiresSec untuk kebutuhan tampilan
                $expiresSec       = (int) ($expiresWait ?? 0);
            @endphp

            <div class="space-y-1.5">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ $isStepTwo ? 'bg-[#e8eef7] text-[#274a80] border border-[#cfdcf0]' : 'bg-slate-100 text-slate-600 border border-slate-200/80' }}">
                    Langkah {{ $isStepTwo ? '2 dari 2' : '1 dari 2' }}
                </span>
                <h2 class="font-display text-xl sm:text-2xl font-bold tracking-tight text-slate-900 leading-snug">Atur Ulang Kata Sandi</h2>
                <p class="text-[13px] sm:text-sm text-slate-500 leading-relaxed">
                    {{ $isStepTwo ? 'Masukkan kode OTP dan buat kata sandi baru.' : 'Masukkan username dan email terdaftar untuk menerima kode OTP.' }}
                </p>
            </div>

            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ session('success') }}</span>
                </div>
            @endif

            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($lockoutRemaining > 0)
                <div id="forgotLockoutBox" class="bg-amber-50/95 border border-amber-200/90 text-amber-950 px-3.5 py-3 sm:px-4 sm:py-3.5 rounded-xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 border border-amber-200/80 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="text-xs font-bold text-amber-950 leading-snug">Percobaan gagal 3 kali</div>
                            <div class="text-[11px] font-medium text-amber-800/85 leading-snug mt-0.5">Coba lagi setelah waktu habis</div>
                        </div>
                    </div>
                    <span id="forgotLockoutTimer" class="font-mono font-extrabold text-[13px] sm:text-sm text-amber-900 bg-amber-100/90 border border-amber-300/70 px-2.5 py-1.5 rounded-lg tabular-nums shrink-0 leading-none">--:--</span>
                </div>
            @elseif($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if(!$isStepTwo)
                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form id="forgotRequestForm" action="{{ route('password.otp.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="forgotUname" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Username</label>
                        <input id="forgotUname" type="text" name="uname" value="{{ old('uname', $lockoutRemaining > 0 ? $lockedUname : '') }}" required autofocus autocomplete="username" placeholder="Masukkan Username" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>

                    <div>
                        <label for="forgotEmail" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email Terdaftar</label>
                        <input id="forgotEmail" type="email" name="email" value="{{ old('email', $lockoutRemaining > 0 ? $lockedEmail : '') }}" required autocomplete="email" placeholder="Masukkan Email" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>

                    <button id="btnForgotRequest" type="submit" class="w-full min-h-[46px] py-3 px-4 rounded-xl btn-primary-grad text-slate-50 font-semibold text-sm tracking-[0.01em] flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/40 focus:ring-offset-2">
                        <span class="relative z-10">Kirim Kode OTP</span>
                    </button>
                </form>
            @else
                <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 p-4 space-y-3.5 text-xs">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-[11px] font-medium text-slate-500">Kode OTP dikirim ke</div>
                            <div class="font-bold text-slate-800 leading-snug break-all mt-0.5 text-[13px]">{{ $maskedEmail }}</div>
                        </div>
                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                        <form action="{{ route('password.otp.cancel') }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="btn-secondary-clean inline-flex items-center justify-center px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-700 whitespace-nowrap focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/30">
                                <span class="relative z-10">Ganti Akun</span>
                            </button>
                        </form>
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-3 border-t border-slate-200/80">
                        <div class="flex items-center gap-1.5 text-slate-600 font-medium">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Masa berlaku OTP</span>
                        </div>
                        <strong id="forgotOtpExpiresTimer" class="px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200/80 text-blue-700 font-mono text-xs font-bold tabular-nums">10:00</strong>
                    </div>

                    {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                    <form id="forgotResendForm" action="{{ route('password.otp.resend') }}" method="POST" class="pt-0.5">
                        @csrf
                        <button
                            id="btnForgotResend"
                            type="submit"
                            class="w-full min-h-[42px] py-2.5 px-4 rounded-xl border text-xs font-semibold flex items-center justify-center transition
                                   border-slate-200 bg-white text-slate-400 cursor-not-allowed
                                   enabled:border-[#274a80] enabled:bg-[#274a80] enabled:text-slate-50 enabled:hover:bg-[#1e3a66] enabled:hover:border-[#1e3a66] enabled:shadow-sm enabled:cursor-pointer"
                        >
                            <span id="forgotResendLabel">Kirim Ulang Kode OTP</span>
                        </button>
                    </form>
                </div>

                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form id="forgotResetForm" action="{{ route('password.reset.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="forgotOtpInput" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kode OTP (6 Angka)</label>
                        <input
                            id="forgotOtpInput"
                            type="text"
                            name="otp"
                            inputmode="numeric"
                            pattern="[0-9]{6}"
                            maxlength="6"
                            required
                            autofocus
                            autocomplete="one-time-code"
                            placeholder="000000"
                            class="w-full py-2.5 pl-[calc(1rem+0.4em)] pr-4 rounded-xl border border-slate-200 bg-white text-center font-mono text-lg font-bold tracking-[0.4em] text-slate-900 placeholder:text-slate-300 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition tabular-nums"
                        >
                    </div>

                    <div>
                        <label for="forgotPassword" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="forgotPassword" type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 Karakter" class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('forgotPassword')" class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan kata sandi baru">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="forgotPasswordConfirm" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="forgotPasswordConfirm" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" placeholder="Ulangi Kata Sandi" class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('forgotPasswordConfirm')" class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan konfirmasi sandi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <p id="forgotMismatchMsg" class="hidden text-xs font-semibold text-rose-600">Konfirmasi kata sandi belum sesuai.</p>

                    <button id="btnForgotSubmit" type="submit" class="w-full min-h-[46px] py-3 px-4 rounded-xl btn-primary-grad text-slate-50 font-semibold text-sm tracking-[0.01em] flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/40 focus:ring-offset-2">
                        <span class="relative z-10">Simpan Kata Sandi Baru</span>
                    </button>
                </form>
            @endif

            <div class="pt-1 space-y-3">
                <div class="relative flex items-center">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="shrink-0 mx-3 text-xs font-medium text-slate-400">Sudah ingat kata sandi?</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>
                <a href="{{ route('login') }}" class="btn-secondary-clean w-full min-h-[46px] py-2.5 px-4 rounded-xl flex items-center justify-center font-semibold text-[13px] text-slate-700 whitespace-nowrap focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/30">
                    <span class="relative z-10">Masuk ke Akun</span>
                </a>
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

        // Memperbarui tampilan waktu atau hitung mundur secara langsung
        function formatCountdown(sec) {
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            return `${m}:${s}`;
        }

        let forgotLockoutSec = {{ $lockoutRemaining }};
        const lockedForgotUname = @json($lockedUname).trim().toLowerCase();
        const lockedForgotEmail = @json($lockedEmail).trim().toLowerCase();
        const forgotUnameInput = document.getElementById('forgotUname');
        const forgotEmailInput = document.getElementById('forgotEmail');
        const reqForm   = document.getElementById('forgotRequestForm');
        const reqBtn    = document.getElementById('btnForgotRequest');
        const resetForm = document.getElementById('forgotResetForm');
        const resetBtn  = document.getElementById('btnForgotSubmit');

        // Menjalankan fungsi isForgotLockedNow untuk mendukung interaksi antarmuka
        function isForgotLockedNow() {
            if (forgotLockoutSec <= 0) return false;
            if (forgotUnameInput && lockedForgotUname) {
                const sameUname = forgotUnameInput.value.trim().toLowerCase() === lockedForgotUname;
                const sameEmail = !forgotEmailInput || !lockedForgotEmail || forgotEmailInput.value.trim().toLowerCase() === lockedForgotEmail;
                return sameUname && sameEmail;
            }
            return true;
        }

        // Menjalankan fungsi applyForgotLockoutState untuk mendukung interaksi antarmuka
        function applyForgotLockoutState() {
            const box = document.getElementById('forgotLockoutBox');
            const timerEl = document.getElementById('forgotLockoutTimer');
            const activeBtn = reqBtn || resetBtn;
            const defaultLabel = reqBtn ? 'Kirim Kode OTP' : 'Simpan Kata Sandi Baru';

            if (isForgotLockedNow()) {
                const formatted = formatCountdown(forgotLockoutSec);
                if (box) box.classList.remove('hidden');
                if (timerEl) timerEl.textContent = formatted;
                if (activeBtn) {
                    activeBtn.disabled = true;
                    activeBtn.classList.add('opacity-60', 'cursor-not-allowed');
                    activeBtn.textContent = `Tunggu ${formatted}`;
                }
            } else {
                if (box) box.classList.add('hidden');
                if (activeBtn) {
                    activeBtn.disabled = false;
                    activeBtn.classList.remove('opacity-60', 'cursor-not-allowed');
                    activeBtn.textContent = defaultLabel;
                }
            }
        }

        if (forgotLockoutSec > 0) {
            applyForgotLockoutState();
            const lockoutInterval = setInterval(() => {
                forgotLockoutSec -= 1;
                applyForgotLockoutState();
                if (forgotLockoutSec <= 0) {
                    clearInterval(lockoutInterval);
                }
            }, 1000);
        }

        [forgotUnameInput, forgotEmailInput].forEach((el) => {
            if (!el) return;
            el.addEventListener('input', () => {
                if (forgotLockoutSec > 0) {
                    applyForgotLockoutState();
                }
            });
        });

        if (reqForm && reqBtn) {
            reqForm.addEventListener('submit', (e) => {
                if (isForgotLockedNow()) {
                    e.preventDefault();
                    return;
                }
                reqBtn.disabled = true;
                reqBtn.textContent = 'Mengirim OTP...';
            });
        }

        const otpInput = document.getElementById('forgotOtpInput');
        if (otpInput) {
            otpInput.addEventListener('input', () => {
                otpInput.value = otpInput.value.replace(/[^0-9]/g, '').slice(0, 6);
            });
        }

        let resendSec = {{ $resendSec }};
        const resendBtn = document.getElementById('btnForgotResend');
        const resendLabel = document.getElementById('forgotResendLabel');
        const resendForm = document.getElementById('forgotResendForm');

        // Menjalankan fungsi applyResendState untuk mendukung interaksi antarmuka
        function applyResendState() {
            if (!resendBtn) return;
            if (resendSec > 0) {
                resendBtn.disabled = true;
                if (resendLabel) resendLabel.textContent = `Kirim Ulang dalam ${formatCountdown(resendSec)}`;
            } else {
                resendBtn.disabled = false;
                if (resendLabel) resendLabel.textContent = 'Kirim Ulang Kode OTP';
            }
        }
        if (resendBtn) {
            applyResendState();
            if (resendSec > 0) {
                const resendInterval = setInterval(() => {
                    resendSec -= 1;
                    applyResendState();
                    if (resendSec <= 0) clearInterval(resendInterval);
                }, 1000);
            }
        }
        if (resendForm && resendBtn) {
            resendForm.addEventListener('submit', () => {
                resendBtn.disabled = true;
                if (resendLabel) resendLabel.textContent = 'Mengirim Kode OTP...';
            });
        }

        let expiresSec = {{ $expiresSec }};
        const expiresEl = document.getElementById('forgotOtpExpiresTimer');
        // Menjalankan fungsi applyExpiresState untuk mendukung interaksi antarmuka
        function applyExpiresState() {
            if (!expiresEl) return;
            if (expiresSec > 0) {
                expiresEl.textContent = formatCountdown(expiresSec);
                expiresEl.className = 'px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200/80 text-blue-700 font-mono text-xs font-bold tabular-nums';
            } else {
                expiresEl.textContent = 'Kedaluwarsa';
                expiresEl.className = 'px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-rose-600 font-mono text-xs font-bold';
            }
        }
        if (expiresEl) {
            applyExpiresState();
            if (expiresSec > 0) {
                const expInterval = setInterval(() => {
                    expiresSec -= 1;
                    applyExpiresState();
                    if (expiresSec <= 0) clearInterval(expInterval);
                }, 1000);
            }
        }

        const fp1 = document.getElementById('forgotPassword');
        const fp2 = document.getElementById('forgotPasswordConfirm');
        const fMismatch = document.getElementById('forgotMismatchMsg');

        // Menghitung dan memperbarui status progres checklist tugas
        function checkForgotMatch() {
            if (!fp1 || !fp2 || !fMismatch) return true;
            const mismatch = fp2.value.length > 0 && fp1.value !== fp2.value;
            fMismatch.classList.toggle('hidden', !mismatch);
            return !mismatch;
        }

        if (fp1 && fp2) {
            fp1.addEventListener('input', checkForgotMatch);
            fp2.addEventListener('input', checkForgotMatch);
        }

        if (resetForm && resetBtn) {
            resetForm.addEventListener('submit', (e) => {
                if (isForgotLockedNow()) {
                    e.preventDefault();
                    return;
                }
                if (!checkForgotMatch()) {
                    e.preventDefault();
                    fp2?.focus();
                    return;
                }
                resetBtn.disabled = true;
                resetBtn.textContent = 'Menyimpan...';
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

        // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
        document.addEventListener('DOMContentLoaded', () => {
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