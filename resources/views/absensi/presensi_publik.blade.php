<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi Kehadiran — SIMONTU UNSADA</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-unsada.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        };
    </script>
    <style>
        .hero-unsada {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
        }
        .btn-unsada {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        }
        .btn-unsada:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased flex flex-col">
    <div class="hero-unsada text-white pb-16 pt-6 px-4 shadow-md">
        <div class="max-w-xl mx-auto">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-white p-1.5 shadow-sm shrink-0 flex items-center justify-center">
                        <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0">
                        <div class="font-display font-extrabold text-base sm:text-lg tracking-tight leading-tight">Presensi Karyawan</div>
                        <div class="text-[11px] sm:text-xs text-blue-200 truncate">SIMONTU &bull; Universitas Darma Persada</div>
                    </div>
                </div>
                <div class="text-right shrink-0 bg-white/10 border border-white/20 rounded-xl px-3 py-1.5">
                    <div id="pubLiveDate" class="text-[10px] text-blue-100 font-medium">Memuat...</div>
                    <div id="pubLiveClock" class="text-sm sm:text-base font-display font-extrabold tabular-nums tracking-tight whitespace-nowrap">--:--:-- WIB</div>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px]">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/15 border border-white/15 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-300"></span>
                    <span>Masuk {{ $setting->jam_masuk }} WIB</span>
                    @if($setting->toleransi_menit > 0)
                        <span class="text-blue-200 font-normal">&bull; Toleransi {{ $setting->toleransi_menit }} mnt</span>
                    @endif
                </span>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-white/15 border border-white/15 text-blue-50">
                    Pulang {{ $setting->jam_pulang }} WIB
                </span>
                @if($hasCampusIpConfig)
                    @if($isCampusNetwork)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-400/20 border border-emerald-300/40 text-emerald-100 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                            Jaringan Kampus Terdeteksi
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-400/20 border border-amber-300/40 text-amber-100 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-300"></span>
                            Di Luar Jaringan Kampus
                        </span>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <main class="flex-1 px-4 -mt-10 pb-10">
        <div class="max-w-xl mx-auto space-y-4">
            @if($todayHoliday)
                <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 shadow-sm flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-sm">!</div>
                    <div class="text-xs text-amber-900">
                        <div class="font-bold text-sm">Hari Libur: {{ $todayHoliday->keterangan }}</div>
                        <p class="mt-0.5 text-amber-800">Hari ini tercatat sebagai tanggal merah / hari libur kerja. Karyawan yang tidak absen tidak akan dihitung Alpa.</p>
                    </div>
                </div>
            @endif

            @if(session('success'))
                <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 shadow-sm text-xs text-emerald-800 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold">✓</div>
                    <div class="leading-relaxed font-medium">{{ session('success') }}</div>
                </div>
            @endif

            @if(session('error'))
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 shadow-sm text-xs text-rose-800 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold">!</div>
                    <div class="leading-relaxed font-medium">{{ session('error') }}</div>
                </div>
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 shadow-sm text-xs text-rose-800">
                    <div class="font-bold mb-1">Periksa kembali data Anda:</div>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-lg overflow-hidden">
                <form id="presensiPublikForm" action="{{ route('presensi.publik.submit') }}" method="POST" enctype="multipart/form-data" class="p-5 sm:p-6 space-y-4 text-xs">
                    @csrf

                    <div>
                        <label class="block font-semibold text-slate-700 mb-1.5">Jenis Presensi *</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="aksi" value="masuk" class="peer sr-only" {{ old('aksi', 'masuk') === 'masuk' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                <div class="rounded-xl border-2 border-slate-200 px-3 py-2.5 text-center font-bold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                                    Absen Masuk
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="aksi" value="pulang" class="peer sr-only" {{ old('aksi') === 'pulang' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                <div class="rounded-xl border-2 border-slate-200 px-3 py-2.5 text-center font-bold text-slate-600 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700 transition">
                                    Absen Pulang
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="pubNama" class="block font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                            <input
                                id="pubNama"
                                type="text"
                                name="nama"
                                value="{{ old('nama') }}"
                                required
                                autocomplete="name"
                                placeholder="Sesuai data akun SIMONTU"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-slate-800 outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>
                        <div>
                            <label for="pubNidn" class="block font-semibold text-slate-700 mb-1">NIDN / NIP *</label>
                            <input
                                id="pubNidn"
                                type="text"
                                name="nidn"
                                value="{{ old('nidn') }}"
                                required
                                placeholder="Masukkan NIDN atau NIP"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-slate-800 font-mono outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                            >
                        </div>
                    </div>

                    <div id="pubModeKerjaBox">
                        <label class="block font-semibold text-slate-700 mb-1.5">Mode Kerja *</label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="mode_kerja" value="WFO" class="peer sr-only" {{ old('mode_kerja', 'WFO') === 'WFO' ? 'checked' : '' }}>
                                <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-700 transition">
                                    <div class="font-bold">WFO (Kampus)</div>
                                    <div class="text-[10.5px] text-slate-500 mt-0.5">Hadir di lingkungan UNSADA</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="mode_kerja" value="WFA" class="peer sr-only" {{ old('mode_kerja') === 'WFA' ? 'checked' : '' }}>
                                <div class="rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 peer-checked:border-indigo-500 peer-checked:bg-indigo-50 peer-checked:text-indigo-700 transition">
                                    <div class="font-bold">WFA / Dinas Luar</div>
                                    <div class="text-[10.5px] text-slate-500 mt-0.5">Tugas di luar area kampus</div>
                                </div>
                            </label>
                        </div>
                        @if($hasCampusIpConfig && !$isCampusNetwork)
                            <div class="mt-2 rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-[11px] text-amber-800 leading-relaxed">
                                Perangkat Anda terdeteksi di luar jaringan kampus (IP: <span class="font-mono font-semibold">{{ $clientIp }}</span>). Jika memilih WFO, presensi tetap diterima dan ditandai <strong>Di Luar Jaringan Kampus / WFA</strong>.
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="pubFotoInput" class="block font-semibold text-slate-700 mb-1">Foto Kehadiran (Wajib, maks. 2 MB) *</label>
                        <input
                            id="pubFotoInput"
                            type="file"
                            name="foto_bukti"
                            accept="image/jpeg,image/png,image/webp"
                            capture="user"
                            required
                            onchange="handlePubFotoChange(this)"
                            class="hidden"
                        >
                        <button
                            id="pubFotoTrigger"
                            type="button"
                            onclick="document.getElementById('pubFotoInput').click()"
                            class="w-full rounded-xl border-2 border-dashed border-slate-300 hover:border-blue-400 bg-slate-50 hover:bg-blue-50/40 px-4 py-5 text-center transition"
                        >
                            <div class="mx-auto w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="font-bold text-slate-700">Ambil Foto / Pilih Gambar Bukti</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">JPG, PNG, atau WEBP (maksimal 2 MB)</div>
                        </button>

                        <div id="pubFotoPreviewWrap" class="hidden mt-2.5 rounded-xl border border-slate-200 bg-slate-50 p-3">
                            <div class="flex items-center gap-3">
                                <div class="w-20 h-20 rounded-lg border border-slate-200 bg-white overflow-hidden shrink-0">
                                    <img id="pubFotoPreview" src="" alt="Pratinjau foto presensi" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                        Foto siap dikirim
                                    </div>
                                    <div id="pubFotoName" class="font-semibold text-slate-800 text-xs truncate mt-1">-</div>
                                    <div id="pubFotoMeta" class="text-[10.5px] text-slate-500">-</div>
                                </div>
                                <button type="button" onclick="document.getElementById('pubFotoInput').click()" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:border-blue-300 text-blue-700 font-semibold text-[11px] shrink-0">Ganti</button>
                            </div>
                        </div>
                        <div id="pubFotoError" class="hidden mt-2 rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-semibold text-rose-700"></div>
                    </div>

                    <div>
                        <label for="pubKeterangan" class="block font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                        <input
                            id="pubKeterangan"
                            type="text"
                            name="keterangan"
                            value="{{ old('keterangan') }}"
                            placeholder="Contoh: Rapat unit / tugas luar kampus"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50/70 px-3.5 py-2.5 text-slate-800 outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full py-3 rounded-xl btn-unsada text-white font-bold text-sm shadow-md transition active:scale-[0.99]"
                    >
                        Kirim Presensi Sekarang
                    </button>
                </form>

                <div class="px-5 sm:px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-[11px] text-slate-500">
                    <span>Khusus karyawan internal aktif (Admin, Kepala, Staff).</span>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">Masuk ke Dashboard SIMONTU</a>
                </div>
            </div>
        </div>
    </main>

    <script>
        function updatePubClock() {
            const now = new Date();
            const dEl = document.getElementById('pubLiveDate');
            const cEl = document.getElementById('pubLiveClock');
            if (dEl) {
                dEl.textContent = new Intl.DateTimeFormat('id-ID', {
                    weekday: 'short', day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta'
                }).format(now);
            }
            if (cEl) {
                const t = new Intl.DateTimeFormat('id-ID', {
                    hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta'
                }).format(now).replace(/\./g, ':');
                cEl.textContent = `${t} WIB`;
            }
        }
        updatePubClock();
        setInterval(updatePubClock, 1000);

        function toggleModeKerjaBox() {
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            const box = document.getElementById('pubModeKerjaBox');
            if (box) box.classList.toggle('hidden', aksi !== 'masuk');
        }
        toggleModeKerjaBox();

        const PUB_ALLOWED = ['image/jpeg', 'image/png', 'image/webp'];
        const PUB_MAX = 2 * 1024 * 1024;
        let pubPreviewUrl = null;

        function handlePubFotoChange(input) {
            const errEl = document.getElementById('pubFotoError');
            const wrapEl = document.getElementById('pubFotoPreviewWrap');
            const imgEl = document.getElementById('pubFotoPreview');
            const nameEl = document.getElementById('pubFotoName');
            const metaEl = document.getElementById('pubFotoMeta');
            const triggerEl = document.getElementById('pubFotoTrigger');

            errEl.classList.add('hidden');
            errEl.textContent = '';

            const file = input.files?.[0];
            if (!file) {
                wrapEl.classList.add('hidden');
                triggerEl.classList.remove('hidden');
                return;
            }

            if (!PUB_ALLOWED.includes(file.type)) {
                input.value = '';
                errEl.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
                errEl.classList.remove('hidden');
                wrapEl.classList.add('hidden');
                triggerEl.classList.remove('hidden');
                return;
            }

            if (file.size > PUB_MAX) {
                input.value = '';
                errEl.textContent = 'Ukuran foto melebihi 2 MB. Pilih gambar lebih kecil.';
                errEl.classList.remove('hidden');
                wrapEl.classList.add('hidden');
                triggerEl.classList.remove('hidden');
                return;
            }

            if (pubPreviewUrl) URL.revokeObjectURL(pubPreviewUrl);
            pubPreviewUrl = URL.createObjectURL(file);
            imgEl.src = pubPreviewUrl;
            nameEl.textContent = file.name;
            metaEl.textContent = (file.size / 1024 < 1024)
                ? (file.size / 1024).toFixed(1) + ' KB'
                : (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            triggerEl.classList.add('hidden');
            wrapEl.classList.remove('hidden');
        }

        document.getElementById('presensiPublikForm')?.addEventListener('submit', (e) => {
            const input = document.getElementById('pubFotoInput');
            const errEl = document.getElementById('pubFotoError');
            if (!input.files || !input.files.length) {
                e.preventDefault();
                errEl.textContent = 'Foto kehadiran wajib dilampirkan sebelum mengirim presensi.';
                errEl.classList.remove('hidden');
                document.getElementById('pubFotoTrigger')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
</body>
</html>