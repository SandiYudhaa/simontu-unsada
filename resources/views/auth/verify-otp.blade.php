{{-- Halaman Verifikasi Kode OTP untuk mengonfirmasi kepemilikan email saat pendaftaran atau pemulihan akun --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi OTP — SIMONTU UNSADA</title>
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
    {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
    @php
        // Menyiapkan variabel $pendingReg untuk kebutuhan tampilan
        $pendingReg = session('pending_registration', []);
        // Menyiapkan variabel $targetEmail untuk kebutuhan tampilan
        $targetEmail = $email ?? ($pendingReg['email'] ?? 'email Anda');
        // Menyiapkan variabel $nowTs untuk kebutuhan tampilan
        $nowTs = now()->timestamp;

        // Validasi kondisi sebelum memproses nilai tampilan
        if (isset($resendWait)) {
            // Menyiapkan variabel $computedResendWait untuk kebutuhan tampilan
            $computedResendWait = max(0, (int) $resendWait);
        } elseif (isset($resendAt)) {
            // Menyiapkan variabel $computedResendWait untuk kebutuhan tampilan
            $computedResendWait = max(0, (int) $resendAt - $nowTs);
        } else {
            // Menyiapkan variabel $computedResendWait untuk kebutuhan tampilan
            $computedResendWait = max(0, (int) ($pendingReg['resend_at'] ?? 0) - $nowTs);
        }

        // Menyiapkan variabel $computedExpiresWait untuk kebutuhan tampilan
        $computedExpiresWait = isset($expiresWait)
            ? max(0, (int) $expiresWait)
            : max(0, (int) ($pendingReg['expires_at'] ?? 0) - $nowTs);
    @endphp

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
                        Verifikasi Email
                    </span>

                    <h1 class="font-display text-[24px] sm:text-[28px] md:text-[30px] font-bold tracking-[-0.015em] leading-[1.24] text-white drop-shadow-sm">
                        Verifikasi Email<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            dengan Kode OTP
                        </span>
                    </h1>

                    <p class="text-[13px] sm:text-sm text-slate-200/95 leading-relaxed max-w-md">
                        Masukkan kode 6 digit dari email terdaftar untuk menyelesaikan aktivasi akun SIMONTU.
                    </p>
                </div>

                <div class="hidden md:block space-y-3 pt-1">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/25 border border-blue-400/35 text-blue-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Berlaku 10 Menit</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Periksa kotak masuk atau folder Spam jika email belum terlihat</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/25 border border-indigo-400/35 text-indigo-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Aktivasi Akun Aman</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Akun Pelapor aktif langsung setelah verifikasi berhasil</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden md:block mt-auto pt-4 text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    <div class="flex-1 md:w-1/2 bg-[#f8fafc] md:bg-white flex flex-col items-center justify-start md:justify-center px-4 pt-5 pb-8 sm:px-8 sm:pt-6 md:p-8">
        <div class="w-full max-w-[450px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 md:rounded-none md:shadow-none md:border-0 md:p-2 p-5 sm:p-8 space-y-5">
            <div class="space-y-1.5">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center mb-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="font-display text-xl sm:text-2xl font-bold tracking-tight text-slate-900 leading-snug">Masukkan Kode OTP</h2>
                <p class="text-[13px] sm:text-sm text-slate-500 leading-relaxed">
                    Kode 6 digit dikirim ke <span class="font-semibold text-slate-800 break-all">{{ $targetEmail }}</span>.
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
            {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ session('error') }}</span>
                </div>
            @endif
            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-[12.5px] leading-5 px-3.5 py-3 sm:px-4 rounded-xl font-semibold flex items-start gap-2.5">
                    <span class="h-5 w-4 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <span class="min-w-0 flex-1">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form id="otpForm" action="{{ route('otp.verify') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="otpInput" class="block text-[13px] font-semibold text-slate-700">Kode OTP (6 Angka)</label>
                        <span id="expiryBadge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 border border-blue-200/80 text-[11px] font-bold text-blue-700 tabular-nums">
                            <span>Berlaku</span>
                            <span id="expiryTimerText" class="font-mono">10:00</span>
                        </span>
                    </div>
                    <input
                        id="otpInput"
                        type="text"
                        name="otp"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        maxlength="6"
                        required
                        autofocus
                        autocomplete="one-time-code"
                        placeholder="000000"
                        class="w-full py-3 pl-[calc(1rem+0.4em)] pr-4 rounded-xl border border-slate-200 bg-white text-center font-mono text-xl font-bold tracking-[0.4em] text-slate-900 placeholder:text-slate-300 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition tabular-nums"
                    >
                </div>

                <button id="btnVerifyOtp" type="submit" class="w-full min-h-[46px] py-3 px-4 rounded-xl btn-primary-grad text-slate-50 font-semibold text-sm tracking-[0.01em] flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/40 focus:ring-offset-2">
                    <span id="btnVerifyLabel" class="relative z-10">Verifikasi Kode OTP</span>
                </button>
            </form>

            <div class="rounded-2xl bg-slate-50/90 border border-slate-200/80 p-4 space-y-3">
                <div class="flex items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-2 text-slate-600 font-medium">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span id="resendStatusText">Jeda kirim ulang</span>
                    </div>
                    <span id="resendCountdownBadge" class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-700 font-mono font-bold text-xs tabular-nums">
                        01:00
                    </span>
                </div>

                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form id="resendOtpForm" action="{{ route('otp.resend') }}" method="POST">
                    @csrf
                    <button
                        id="btnResendOtp"
                        type="submit"
                        disabled
                        class="w-full min-h-[42px] py-2.5 px-4 rounded-xl border text-xs font-semibold flex items-center justify-center transition
                               border-slate-200 bg-white text-slate-400 cursor-not-allowed
                               enabled:border-[#274a80] enabled:bg-[#274a80] enabled:text-slate-50 enabled:hover:bg-[#1e3a66] enabled:hover:border-[#1e3a66] enabled:shadow-sm enabled:cursor-pointer"
                    >
                        <span id="btnResendLabel">Kirim Ulang Kode OTP</span>
                    </button>
                </form>
            </div>

            <div class="pt-1 space-y-3">
                <div class="relative flex items-center">
                    <div class="flex-grow border-t border-slate-200"></div>
                    <span class="shrink-0 mx-3 text-xs font-medium text-slate-400">Perlu mengubah data pendaftaran?</span>
                    <div class="flex-grow border-t border-slate-200"></div>
                </div>
                <a href="{{ route('register') }}" class="btn-secondary-clean w-full min-h-[46px] py-2.5 px-4 rounded-xl flex items-center justify-center font-semibold text-[13px] text-slate-700 whitespace-nowrap focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/30">
                    <span class="relative z-10">Kembali ke Halaman Daftar</span>
                </a>
            </div>
        </div>

        <div class="md:hidden text-xs text-slate-400 mt-6 text-center">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    {{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
    <script>
        const otpInput = document.getElementById('otpInput');
        const otpForm = document.getElementById('otpForm');
        const btnVerify = document.getElementById('btnVerifyOtp');
        const btnVerifyLabel = document.getElementById('btnVerifyLabel');

        if (otpInput) {
            otpInput.addEventListener('input', () => {
                otpInput.value = otpInput.value.replace(/\D/g, '').slice(0, 6);
            });
        }

        if (otpForm && btnVerify) {
            otpForm.addEventListener('submit', () => {
                btnVerify.disabled = true;
                if (btnVerifyLabel) btnVerifyLabel.textContent = 'Memverifikasi...';
            });
        }

        // Menjalankan fungsi formatMMSS untuk mendukung interaksi antarmuka
        function formatMMSS(totalSeconds) {
            const s = Math.max(0, Number(totalSeconds) || 0);
            const m = Math.floor(s / 60);
            const rem = s % 60;
            return String(m).padStart(2, '0') + ':' + String(rem).padStart(2, '0');
        }

        const expiryTimerText = document.getElementById('expiryTimerText');
        const expiryBadge = document.getElementById('expiryBadge');
        let expiresSeconds = Number(@json($computedExpiresWait));

        // Memperbarui tampilan waktu atau hitung mundur secara langsung
        function tickExpiryTimer() {
            if (!expiryTimerText) return;
            if (expiresSeconds > 0) {
                expiryTimerText.textContent = formatMMSS(expiresSeconds);
                expiresSeconds--;
                setTimeout(tickExpiryTimer, 1000);
            } else {
                expiryTimerText.textContent = 'Kedaluwarsa';
                if (expiryBadge) {
                    expiryBadge.className = 'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 border border-rose-200 text-[11px] font-bold text-rose-600';
                }
            }
        }
        tickExpiryTimer();

        const btnResend = document.getElementById('btnResendOtp');
        const btnResendLabel = document.getElementById('btnResendLabel');
        const resendBadge = document.getElementById('resendCountdownBadge');
        const resendStatusText = document.getElementById('resendStatusText');
        const resendOtpForm = document.getElementById('resendOtpForm');
        let waitSeconds = Number(@json($computedResendWait));

        // Memperbarui tampilan waktu atau hitung mundur secara langsung
        function tickResendTimer() {
            if (!btnResend || !resendBadge || !resendStatusText) return;
            if (waitSeconds > 0) {
                const formatted = formatMMSS(waitSeconds);
                btnResend.disabled = true;
                if (btnResendLabel) btnResendLabel.textContent = `Kirim Ulang dalam ${formatted}`;
                resendBadge.textContent = formatted;
                resendBadge.className = 'px-2.5 py-1 rounded-lg bg-blue-100 text-blue-700 font-mono font-bold text-xs tabular-nums';
                resendStatusText.textContent = 'Jeda kirim ulang';
                waitSeconds--;
                setTimeout(tickResendTimer, 1000);
            } else {
                btnResend.disabled = false;
                if (btnResendLabel) btnResendLabel.textContent = 'Kirim Ulang Kode OTP';
                resendBadge.textContent = 'Siap';
                resendBadge.className = 'px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-700 font-bold text-xs';
                resendStatusText.textContent = 'Kirim ulang tersedia';
            }
        }
        tickResendTimer();

        if (resendOtpForm && btnResend) {
            resendOtpForm.addEventListener('submit', () => {
                btnResend.disabled = true;
                if (btnResendLabel) btnResendLabel.textContent = 'Mengirim Kode OTP...';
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