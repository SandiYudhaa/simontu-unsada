{{-- Halaman Pendaftaran Akun baru SIMONTU UNSADA beserta validasi identitas dan verifikasi OTP --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — SIMONTU UNSADA</title>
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
                        Registrasi Akun
                    </span>

                    <h1 class="font-display text-[24px] sm:text-[28px] md:text-[30px] font-bold tracking-[-0.015em] leading-[1.22] text-white drop-shadow-sm">
                        Pendaftaran Akun<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            Pengguna Baru
                        </span>
                    </h1>

                    <p class="text-[13px] sm:text-sm text-slate-200/95 leading-relaxed max-w-md">
                        Daftar sebagai Pelapor layanan atau Staf Internal untuk pengelolaan tugas unit kerja.
                    </p>
                </div>

                <div class="hidden md:block space-y-3">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/50 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/25 border border-blue-400/35 text-blue-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-[14px] text-white leading-snug">Verifikasi OTP Email</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Kode OTP 6 digit dikirim ke email terdaftar (berlaku 10 menit).</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/50 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/25 border border-indigo-400/35 text-indigo-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-[14px] text-white leading-snug">Aktivasi Sesuai Role</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Akun Pelapor aktif setelah OTP; akun Staf menunggu verifikasi Admin.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hidden md:block mt-auto pt-4 text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    <div id="registerCardSection" class="flex-1 md:w-1/2 bg-[#f8fafc] md:bg-white flex flex-col items-center justify-start md:justify-center px-4 pt-5 pb-8 sm:px-8 sm:pt-6 md:p-7">
        <div class="w-full max-w-[450px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 md:rounded-none md:shadow-none md:border-0 md:p-2 p-5 sm:p-8 space-y-5">
            <div>
                <h2 class="font-display text-xl sm:text-2xl font-bold tracking-tight text-slate-900 leading-snug">Daftar Akun</h2>
                <p class="text-[13px] sm:text-sm text-slate-500 mt-1 leading-relaxed">Verifikasi email dengan kode OTP 6 digit.</p>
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
            <form id="registerForm" action="{{ route('register.post') }}" method="POST" class="space-y-3.5" autocomplete="off">
                @csrf

                <div>
                    <label for="regTipe" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Role Akun <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select id="regTipe" name="tipe_akun" onchange="toggleRegFields()" class="w-full appearance-none px-4 pr-10 py-3 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition cursor-pointer">
                            <option value="Pelapor" @selected(old('tipe_akun', 'Pelapor') === 'Pelapor')>Pelapor</option>
                            <option value="Staff" @selected(old('tipe_akun') === 'Staff')>Staf Internal</option>
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </span>
                    </div>
                </div>

                <div>
                    <label for="regNama" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input id="regNama" type="text" name="nama" value="{{ old('nama') }}" required autocomplete="name" placeholder="Masukkan Nama Lengkap" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="regUname" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Username <span class="text-rose-500">*</span></label>
                        <input id="regUname" type="text" name="uname" value="{{ old('uname') }}" required autocomplete="off" pattern="[A-Za-z0-9_-]+" title="Huruf, angka, garis bawah, atau tanda hubung tanpa spasi" placeholder="Masukkan Username" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                    <div>
                        <label for="regEmail" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Email Aktif <span class="text-rose-500">*</span></label>
                        <input id="regEmail" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Masukkan Email" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                </div>

                <div id="fieldPelapor">
                    <label for="regInstansi" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Asal Instansi</label>
                    <input id="regInstansi" type="text" name="instansi" value="{{ old('instansi') }}" placeholder="Universitas Darma Persada" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div id="fieldStaff" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="regJabatan" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Jabatan</label>
                        <input id="regJabatan" type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Staf Unit Kerja" class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                    <div>
                        <label for="regSatker" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Unit Kerja</label>
                        <div class="relative">
                            <select id="regSatker" name="satker_id" class="w-full appearance-none px-4 pr-10 py-3 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition cursor-pointer">
                                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                @foreach($satkers as $s)
                                    <option value="{{ $s->id }}" @selected(old('satker_id') == $s->id)>{{ $s->nama_satker ?: $s->kode_satker }}</option>
                                @endforeach
                            </select>
                            <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 gap-3.5">
                    <div>
                        <label for="regPassword" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Kata Sandi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input id="regPassword" type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Minimal 6 Karakter" class="w-full px-4 py-3 pr-10 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('regPassword')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label for="regPasswordConfirm" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Konfirmasi Sandi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <input id="regPasswordConfirm" type="password" name="password_confirmation" required minlength="6" autocomplete="new-password" placeholder="Ulangi Kata Sandi" class="w-full px-4 py-3 pr-10 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                            <button type="button" onclick="togglePassword('regPasswordConfirm')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 transition" aria-label="Tampilkan konfirmasi sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <p id="passwordMismatchMsg" class="hidden text-xs font-semibold text-rose-600">Konfirmasi kata sandi belum sesuai.</p>

                <button id="btnRegisterSubmit" type="submit" class="w-full min-h-[46px] py-3 px-4 rounded-xl btn-primary-grad text-slate-50 font-semibold text-sm tracking-[0.01em] flex items-center justify-center focus:outline-none focus:ring-2 focus:ring-[#2b4c7e]/40 focus:ring-offset-2">
                    <span id="btnRegisterSubmitLabel" class="relative z-10">Daftar Akun</span>
                </button>
            </form>

            <div class="pt-1.5 space-y-3">
                <div class="relative flex items-center">
                    <div class="flex-grow border-t border-slate-200/90"></div>
                    <span class="shrink-0 mx-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sudah Memiliki Akun?</span>
                    <div class="flex-grow border-t border-slate-200/90"></div>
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

        // Mengubah status tampil atau sembunyi pada komponen antarmuka
        function toggleRegFields() {
            const tipe = document.getElementById('regTipe').value;
            const isPelapor = tipe === 'Pelapor';
            const fieldPelapor = document.getElementById('fieldPelapor');
            const fieldStaff = document.getElementById('fieldStaff');

            fieldPelapor.classList.toggle('hidden', !isPelapor);
            fieldStaff.classList.toggle('hidden', isPelapor);

            document.getElementById('regInstansi').disabled = !isPelapor;
            document.getElementById('regJabatan').disabled = isPelapor;
            document.getElementById('regSatker').disabled = isPelapor;
        }

        const regForm = document.getElementById('registerForm');
        const passInput = document.getElementById('regPassword');
        const passConfirm = document.getElementById('regPasswordConfirm');
        const mismatchMsg = document.getElementById('passwordMismatchMsg');
        const submitBtn = document.getElementById('btnRegisterSubmit');

        // Menghitung dan memperbarui status progres checklist tugas
        function checkPasswordMatch() {
            const hasConfirm = passConfirm.value.length > 0;
            const mismatch = hasConfirm && passInput.value !== passConfirm.value;
            mismatchMsg.classList.toggle('hidden', !mismatch);
            return !mismatch;
        }

        passInput.addEventListener('input', checkPasswordMatch);
        passConfirm.addEventListener('input', checkPasswordMatch);

        regForm.addEventListener('submit', (e) => {
            if (!checkPasswordMatch()) {
                e.preventDefault();
                passConfirm.focus();
                return;
            }
            submitBtn.disabled = true;
            const lbl = document.getElementById('btnRegisterSubmitLabel'); if (lbl) { lbl.textContent = 'Mengirim OTP...'; } else { submitBtn.textContent = 'Mengirim OTP...'; }
        });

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
            toggleRegFields();
            const hasRegNotice = @json($errors->any() || session()->has('error') || session()->has('success') || session()->has('info'));
            if (hasRegNotice && window.innerWidth < 768) {
                document.getElementById('registerCardSection')?.scrollIntoView({ behavior: 'auto', block: 'start' });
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