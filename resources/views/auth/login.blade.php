<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SIMONTU UNSADA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Pengaturan font utama dan gaya tombol */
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
    </style>
</head>
<body class="min-h-screen flex flex-col lg:flex-row">
    {{-- Panel kiri: latar belakang gedung UNSADA dengan overlay gelap transparan --}}
    <div class="relative lg:w-1/2 bg-[#090d16] text-white p-8 sm:p-12 lg:p-16 flex flex-col justify-between overflow-hidden">
        {{-- Lapisan gambar latar belakang gedung kampus (khusus panel kiri) --}}
        <img
            src="{{ asset('images/unsada.png') }}"
            onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
            alt="Gedung Universitas Darma Persada"
            class="absolute inset-0 w-full h-full object-cover object-center opacity-40 select-none pointer-events-none"
        >

        {{-- Lapisan gradasi gelap transparan agar teks tetap kontras dan mudah dibaca --}}
        <div class="absolute inset-0 bg-gradient-to-br from-[#0b1224]/90 via-[#0f172a]/75 to-[#090d16]/90 pointer-events-none"></div>

        {{-- Konten utama panel kiri --}}
        <div class="relative z-10 flex flex-col justify-between h-full">
            {{-- Logo transparan dan nama instansi --}}
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 lg:w-[74px] lg:h-[74px] flex items-center justify-center shrink-0">
                    <img
                        id="logoUnsadaImg"
                        src="{{ asset('images/logo-unsada.png') }}"
                        onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                        alt="Logo Universitas Darma Persada"
                        class="w-full h-full object-contain drop-shadow-[0_6px_16px_rgba(0,0,0,0.55)]"
                    >
                </div>
                <div>
                    <div class="font-display text-xl lg:text-2xl font-bold tracking-tight text-white leading-snug drop-shadow-sm">
                        Universitas Darma Persada
                    </div>
                    <div class="text-sm text-slate-200 font-medium mt-0.5">
                        Sistem Monitoring Tugas &amp; Kinerja (SIMONTU)
                    </div>
                </div>
            </div>

            {{-- Judul utama dan daftar fitur unggulan --}}
            <div class="my-10 space-y-6 max-w-lg">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 text-blue-200 text-[11px] font-semibold tracking-wider uppercase">
                        Portal Monitoring Kinerja
                    </span>

                    <h1 class="font-display text-3xl sm:text-[34px] lg:text-[38px] font-bold tracking-[-0.015em] leading-[1.28] text-white drop-shadow-sm">
                        Kelola Tugas dengan<br>
                        <span class="bg-gradient-to-r from-sky-300 via-blue-300 to-indigo-300 bg-clip-text text-transparent">
                            Lebih Efisien
                        </span>
                    </h1>

                    <p class="text-[14.5px] text-slate-200/95 leading-7 max-w-md">
                        Sistem terintegrasi untuk mengelola penugasan, memantau progres kerja, dan menyusun laporan kinerja karyawan.
                    </p>
                </div>

                {{-- Daftar fitur utama dengan efek kaca transparan --}}
                <div class="space-y-3 pt-1">
                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/25 border border-blue-400/35 text-blue-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Task Management</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Mengelola penugasan dan progres kerja dengan mudah dan terstruktur</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-3.5 rounded-2xl bg-slate-950/45 backdrop-blur-sm border border-white/10">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/25 border border-indigo-400/35 text-indigo-300 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div>
                            <div class="font-semibold text-[14.5px] text-white leading-snug">Performance Monitoring</div>
                            <div class="text-xs text-slate-200/90 mt-1 leading-relaxed">Pantau ketepatan waktu dan laporan kinerja yang terintegrasi</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Keterangan hak cipta --}}
            <div class="text-xs text-slate-300/80">&copy; {{ date('Y') }} Universitas Darma Persada</div>
        </div>
    </div>

    {{-- Panel kanan: formulir login (tetap putih bersih) --}}
    <div class="lg:w-1/2 bg-[#f8fafc] flex items-center justify-center p-6 sm:p-10 lg:p-14">
        <div class="w-full max-w-[440px] bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-8 sm:p-10 space-y-6">
            <div>
                <h2 class="font-display text-2xl sm:text-[26px] font-bold tracking-tight text-slate-900">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-1">Silahkan masuk untuk mengakses sistem SIMONTU</p>
            </div>

            {{-- Notifikasi status login & pendaftaran --}}
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs px-4 py-3 rounded-xl font-semibold">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 text-xs px-4 py-3 rounded-xl font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- Formulir autentikasi akun --}}
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="loginUname" class="block text-[13px] font-semibold text-slate-700 mb-1.5">Username</label>
                    <input
                        id="loginUname"
                        type="text"
                        name="uname"
                        value="{{ old('uname', 'admin') }}"
                        required
                        autofocus
                        placeholder="Masukkan username"
                        class="w-full px-4 py-3.5 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="loginPassword" class="block text-[13px] font-semibold text-slate-700">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lupa Kata Sandi?</a>
                    </div>
                    <div class="relative">
                        <input
                            id="loginPassword"
                            type="password"
                            name="password"
                            value="123456"
                            required
                            placeholder="Masukkan kata sandi"
                            class="w-full px-4 py-3.5 pr-11 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        <button
                            type="button"
                            onclick="togglePassword('loginPassword')"
                            class="absolute inset-y-0 right-3.5 flex items-center text-slate-400 hover:text-slate-600 transition"
                            aria-label="Tampilkan kata sandi"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3.5 rounded-xl btn-primary-grad text-white font-semibold text-sm shadow-lg shadow-blue-600/20">
                    Masuk ke Dashboard
                </button>
            </form>

            {{-- Tautan pendaftaran akun baru --}}
            <div class="text-center text-[13px] text-slate-500 pt-1">
                Belum memiliki akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar Akun</a>
            </div>
        </div>
    </div>

    <script>
        // Fungsi tampil atau sembunyikan kata sandi
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input) {
                input.type = input.type === 'password' ? 'text' : 'password';
            }
        }

        // Penghapusan latar belakang putih di tepi luar logo secara otomatis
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

                for (let x = 0; x < w; x++) {
                    pushEdge(x, 0);
                    pushEdge(x, h - 1);
                }
                for (let y = 0; y < h; y++) {
                    pushEdge(0, y);
                    pushEdge(w - 1, y);
                }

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
                // Gunakan gambar asli jika pembacaan kanvas dibatasi browser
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