<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi — SIMONTU UNSADA</title>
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
        .btn-primary-grad {
            background: linear-gradient(90deg, #2563eb 0%, #6d28d9 100%);
            transition: opacity 0.18s ease, transform 0.12s ease;
        }
        .btn-primary-grad:hover { opacity: 0.94; }
        .btn-primary-grad:active { transform: scale(0.99); }
        .btn-primary-grad:disabled { opacity: 0.7; cursor: not-allowed; }
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row bg-[#f8fafc]">
    <div class="relative lg:w-1/2 bg-[#090d16] text-white px-6 py-6 sm:px-10 sm:py-8 lg:p-16 flex flex-col justify-between overflow-hidden shrink-0">
        <img
            src="{{ asset('images/unsada.png') }}"
            onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
            alt="Gedung Universitas Darma Persada"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-40 select-none pointer-events-none"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b1224]/90 via-[#0f172a]/75 to-[#090d16]/90 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col justify-between h-full">
            <div class="flex items-center gap-3.5 sm:gap-4">
                <div class="w-12 h-12 sm:w-14 sm:h-14 lg:w-[74px] lg:h-[74px] flex items-center justify-center shrink-0">
                    <img
                        id="logoUnsadaImg"
                        src="{{ asset('images/logo-unsada.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                        alt="Logo Universitas Darma Persada"
                        class="w-full h-full object-contain drop-shadow-[0_6px_16px_rgba(0,0,0,0.55)]"
                    >
                </div>
                <div class="min-w-0">
                    <div class="font-display text-lg sm:text-xl lg:text-2xl font-bold tracking-tight text-white leading-snug drop-shadow-sm truncate">
                        Universitas Darma Persada
                    </div>
                    <div class="text-xs sm:text-sm text-slate-200 font-medium mt-0.5 truncate">
                        Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)
                    </div>
                </div>
            </div>

            <div class="hidden lg:block my-10 space-y-6 max-w-lg">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 text-blue-200 text-[11px] font-semibold tracking-wider uppercase">
                        Pemulihan Akses Akun
                    </span>

                    <h1 class="font-display text-[38px] font-bold tracking-[-0.015em] leading-[1.28] text-white drop-shadow-sm">
                        Atur Ulang<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            Kata Sandi Anda
                        </span>
                    </h1>

                    <p class="text-[14.5px] text-slate-200/95 leading-7 max-w-md">
                        Verifikasi username dan email terdaftar untuk mengganti kata sandi akun SIMONTU.
                    </p>
                </div>
            </div>

            <div class="hidden lg:block text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    <div class="flex-1 lg:w-1/2 bg-[#f8fafc] flex flex-col items-center justify-center p-5 sm:p-10 lg:p-14">
        <div class="w-full max-w-[440px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-6 sm:p-9 space-y-5">
            @php
                $lockoutRemaining = max((int) ($lockoutSeconds ?? 0), (int) session('lockout_seconds', 0));
                $isStepTwo        = !empty($hasOtpSession);
                $resendSec        = (int) ($resendWait ?? 0);
                $expiresSec       = (int) ($expiresWait ?? 0);
            @endphp

            <div class="space-y-1">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-display text-2xl sm:text-[26px] font-bold tracking-tight text-slate-900">Atur Ulang Kata Sandi</h2>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 {{ $isStepTwo ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-600' }}">
                        Langkah {{ $isStepTwo ? '2/2' : '1/2' }}
                    </span>
                </div>
                <p class="text-[13px] text-slate-500">
                    {{ $isStepTwo ? 'Masukkan kode OTP dari email dan buat kata sandi baru.' : 'Verifikasi username dan email untuk menerima kode OTP.' }}
                </p>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($lockoutRemaining > 0)
                <div id="forgotLockoutBox" class="bg-amber-50 border border-amber-200 text-amber-900 text-xs px-4 py-3.5 rounded-xl flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <svg class="w-4 h-4 shrink-0 text-amber-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/></svg>
                        <span class="font-semibold leading-snug">Percobaan gagal 3 kali. Coba lagi dalam</span>
                    </div>
                    <span id="forgotLockoutTimer" class="font-mono font-extrabold text-sm text-amber-800 bg-amber-100 border border-amber-200 px-2.5 py-1 rounded-lg tabular-nums shrink-0">--:--</span>
                </div>
            @elseif($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if(!$isStepTwo)
                <form id="forgotRequestForm" action="{{ route('password.otp.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="forgotUname" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Username</label>
                        <input id="forgotUname" type="text" name="uname" value="{{ old('uname') }}" required autofocus autocomplete="username" placeholder="Masukkan username" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>

                    <div>
                        <label for="forgotEmail" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email Terdaftar</label>
                        <input id="forgotEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com" class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>

                    <button id="btnForgotRequest" type="submit" class="w-full py-3.5 rounded-xl btn-primary-grad text-white font-semibold text-sm shadow-lg shadow-blue-600/20">
                        Kirim Kode OTP
                    </button>
                </form>
            @else
                <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-3.5 space-y-2 text-xs">
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="text-slate-500">OTP dikirim ke</span>
                            <div class="font-bold text-slate-800 truncate">{{ $maskedEmail }}</div>
                        </div>
                        <form action="{{ route('password.otp.cancel') }}" method="POST" class="shrink-0">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-blue-600 hover:underline">Ganti Akun</button>
                        </form>
                    </div>
                    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200/70">
                        <span class="text-slate-500">Berlaku: <strong id="forgotOtpExpiresTimer" class="font-mono text-slate-800 tabular-nums">--:--</strong></span>
                        <form id="forgotResendForm" action="{{ route('password.otp.resend') }}" method="POST" class="inline">
                            @csrf
                            <button id="btnForgotResend" type="submit" class="font-semibold text-blue-600 hover:underline disabled:text-slate-400 disabled:no-underline disabled:cursor-not-allowed">
                                Kirim Ulang OTP
                            </button>
                        </form>
                    </div>
                </div>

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
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 text-center font-mono text-lg font-bold tracking-[0.45em] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>

                    <div>
                        <label for="forgotPassword" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="forgotPassword" type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Min. 6 karakter" class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('forgotPassword')" class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan kata sandi baru">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="forgotPasswordConfirm" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="forgotPasswordConfirm" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="w-full px-4 py-3 pr-11 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('forgotPasswordConfirm')" class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan konfirmasi sandi">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <p id="forgotMismatchMsg" class="hidden text-xs font-semibold text-rose-600">Konfirmasi kata sandi belum sesuai.</p>

                    <button id="btnForgotSubmit" type="submit" class="w-full py-3.5 rounded-xl btn-primary-grad text-white font-semibold text-sm shadow-lg shadow-blue-600/20">
                        Simpan Kata Sandi
                    </button>
                </form>
            @endif

            <div class="text-center text-[13px] text-slate-500 pt-1">
                Kembali ke <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Halaman Masuk</a>
            </div>
        </div>

        <div class="lg:hidden text-xs text-slate-400 mt-6">&copy; {{ date('Y') }} Universitas Darma Persada</div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }

        function formatCountdown(sec) {
            const m = String(Math.floor(sec / 60)).padStart(2, '0');
            const s = String(sec % 60).padStart(2, '0');
            return `${m}:${s}`;
        }

        let forgotLockoutSec = {{ $lockoutRemaining }};
        const reqForm   = document.getElementById('forgotRequestForm');
        const reqBtn    = document.getElementById('btnForgotRequest');
        const resetForm = document.getElementById('forgotResetForm');
        const resetBtn  = document.getElementById('btnForgotSubmit');

        function applyForgotLockoutState() {
            const box = document.getElementById('forgotLockoutBox');
            const timerEl = document.getElementById('forgotLockoutTimer');
            const activeBtn = reqBtn || resetBtn;
            const defaultLabel = reqBtn ? 'Kirim Kode OTP' : 'Simpan Kata Sandi';

            if (forgotLockoutSec > 0) {
                const formatted = formatCountdown(forgotLockoutSec);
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

        if (reqForm && reqBtn) {
            reqForm.addEventListener('submit', (e) => {
                if (forgotLockoutSec > 0) {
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
        function applyResendState() {
            if (!resendBtn) return;
            if (resendSec > 0) {
                resendBtn.disabled = true;
                resendBtn.textContent = `Kirim ulang (${formatCountdown(resendSec)})`;
            } else {
                resendBtn.disabled = false;
                resendBtn.textContent = 'Kirim Ulang OTP';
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

        let expiresSec = {{ $expiresSec }};
        const expiresEl = document.getElementById('forgotOtpExpiresTimer');
        function applyExpiresState() {
            if (!expiresEl) return;
            if (expiresSec > 0) {
                expiresEl.textContent = formatCountdown(expiresSec);
                expiresEl.classList.remove('text-rose-600');
            } else {
                expiresEl.textContent = 'Kedaluwarsa';
                expiresEl.classList.add('text-rose-600');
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
                if (forgotLockoutSec > 0) {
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