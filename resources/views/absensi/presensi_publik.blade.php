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
        .bg-unsada-page {
            background: radial-gradient(circle at top right, #dbeafe 0%, #f1f5f9 45%, #e2e8f0 100%);
        }
        .hero-unsada {
            background: linear-gradient(145deg, #0b1a3a 0%, #17337a 52%, #1d4ed8 100%);
        }
        .btn-unsada {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        }
        .btn-unsada:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-unsada-page text-slate-800 antialiased flex flex-col justify-center py-4 px-3 sm:py-8 sm:px-6 lg:py-10">
    <div class="w-full max-w-5xl mx-auto">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <aside class="hero-unsada text-white p-5 sm:p-7 lg:p-8 lg:col-span-5 flex flex-col justify-between gap-6">
                <div class="space-y-5">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-white p-2 shadow-md shrink-0 flex items-center justify-center">
                            <img src="{{ asset('images/logo-unsada.png') }}" alt="Logo UNSADA" class="w-full h-full object-contain">
                        </div>
                        <div class="min-w-0">
                            <div class="text-[11px] uppercase tracking-wider font-semibold text-blue-200">SIMONTU UNSADA</div>
                            <h1 class="font-display font-extrabold text-xl sm:text-2xl tracking-tight leading-tight">Presensi Karyawan</h1>
                            <p class="text-xs text-blue-100/90 mt-0.5 truncate">Universitas Darma Persada</p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-4 flex items-center justify-between lg:block">
                        <div>
                            <div class="text-[11px] uppercase tracking-wider text-blue-200 font-semibold">Waktu Saat Ini</div>
                            <div id="pubLiveDate" class="text-xs sm:text-sm text-blue-50 font-medium mt-0.5">Memuat tanggal...</div>
                        </div>
                        <div id="pubLiveClock" class="text-xl sm:text-2xl lg:text-3xl font-display font-extrabold tabular-nums tracking-tight lg:mt-2 whitespace-nowrap">--:--:-- WIB</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 text-xs">
                        <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5">
                            <div class="text-[10.5px] text-blue-200 font-medium">Jam Masuk</div>
                            <div class="font-bold text-sm tabular-nums mt-0.5">{{ $setting->jam_masuk }} WIB</div>
                            @if($setting->toleransi_menit > 0)
                                <div class="text-[10.5px] text-emerald-200 mt-0.5">Toleransi {{ $setting->toleransi_menit }} mnt</div>
                            @endif
                        </div>
                        <div class="rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5">
                            <div class="text-[10.5px] text-blue-200 font-medium">Jam Pulang</div>
                            <div class="font-bold text-sm tabular-nums mt-0.5">{{ $setting->jam_pulang }} WIB</div>
                            <div class="text-[10.5px] text-blue-200 mt-0.5 truncate">{{ $setting->workingDaysLabel() }}</div>
                        </div>
                    </div>

                    @if($hasCampusIpConfig)
                        <div class="rounded-xl px-3.5 py-2.5 text-xs flex items-center gap-2.5 {{ $isCampusNetwork ? 'bg-emerald-400/20 border border-emerald-300/40 text-emerald-50' : 'bg-amber-400/20 border border-amber-300/40 text-amber-50' }}">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0 {{ $isCampusNetwork ? 'bg-emerald-300' : 'bg-amber-300' }}"></span>
                            <div class="leading-snug">
                                <div class="font-bold">{{ $isCampusNetwork ? 'Terhubung Jaringan Kampus' : 'Di Luar Jaringan Kampus' }}</div>
                                <div class="text-[11px] opacity-90 font-mono">IP: {{ $clientIp ?: '-' }}</div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="hidden lg:block pt-5 border-t border-white/15 space-y-2.5 text-xs text-blue-100">
                    <div class="font-bold text-white text-xs uppercase tracking-wider">Panduan Cepat</div>
                    <ol class="space-y-1.5 list-decimal list-inside text-blue-100/90 leading-relaxed">
                        <li>Pilih <strong>Absen Masuk</strong> atau <strong>Absen Pulang</strong>.</li>
                        <li>Isi <strong>Nama Lengkap</strong> dan <strong>NIDN / NIP</strong> sesuai akun SIMONTU.</li>
                        <li>Ambil foto kehadiran lewat kamera atau pilih dari galeri (maks. 20 MB).</li>
                    </ol>
                </div>
            </aside>

            <section class="p-5 sm:p-7 lg:p-8 lg:col-span-7 flex flex-col justify-between">
                <div class="space-y-4">
                    @if($todayHoliday)
                        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-sm">!</div>
                            <div class="text-xs sm:text-sm text-amber-900">
                                <div class="font-bold">Hari Libur: {{ $todayHoliday->keterangan }}</div>
                                <p class="mt-0.5 text-xs text-amber-800">Hari ini tercatat sebagai tanggal merah / hari libur kerja. Karyawan yang tidak absen tidak akan dihitung Alpa.</p>
                            </div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-800 flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold">✓</div>
                            <div class="leading-relaxed font-semibold">{{ session('success') }}</div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-800 flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold">!</div>
                            <div class="leading-relaxed font-semibold">{{ session('error') }}</div>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-800">
                            <div class="font-bold mb-1">Periksa kembali data Anda:</div>
                            <ul class="list-disc pl-5 space-y-0.5 text-xs">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="presensiPublikForm" action="{{ route('presensi.publik.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">1. Jenis Presensi <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="aksi" value="masuk" class="peer sr-only" {{ old('aksi', 'masuk') === 'masuk' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                    <div class="rounded-2xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-bold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 peer-checked:text-emerald-700 transition">
                                        Absen Masuk
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="aksi" value="pulang" class="peer sr-only" {{ old('aksi') === 'pulang' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                    <div class="rounded-2xl border-2 border-slate-200 px-4 py-3 text-center text-sm font-bold text-slate-600 peer-checked:border-amber-500 peer-checked:bg-amber-50 peer-checked:text-amber-700 transition">
                                        Absen Pulang
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="pubNama" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">2. Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input
                                    id="pubNama"
                                    type="text"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    required
                                    autocomplete="name"
                                    placeholder="Sesuai data akun SIMONTU"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                                >
                            </div>
                            <div>
                                <label for="pubNidn" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">NIDN / NIP <span class="text-rose-500">*</span></label>
                                <input
                                    id="pubNidn"
                                    type="text"
                                    name="nidn"
                                    value="{{ old('nidn') }}"
                                    required
                                    placeholder="Masukkan NIDN atau NIP"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 font-mono outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                                >
                            </div>
                        </div>

                        <div id="pubModeKerjaBox">
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">3. Mode Kerja <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="cursor-pointer">
                                    <input type="radio" name="mode_kerja" value="WFO" class="peer sr-only" {{ old('mode_kerja', 'WFO') === 'WFO' ? 'checked' : '' }}>
                                    <div class="rounded-2xl border-2 border-slate-200 bg-slate-50/50 px-4 py-3 peer-checked:border-blue-500 peer-checked:bg-blue-50/80 peer-checked:text-blue-800 transition">
                                        <div class="font-bold text-sm">WFO (Kampus)</div>
                                        <div class="text-xs text-slate-500 mt-0.5">Hadir di lingkungan UNSADA</div>
                                    </div>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio" name="mode_kerja" value="WFA" class="peer sr-only" {{ old('mode_kerja') === 'WFA' ? 'checked' : '' }}>
                                    <div class="rounded-2xl border-2 border-slate-200 bg-slate-50/50 px-4 py-3 peer-checked:border-indigo-500 peer-checked:bg-indigo-50/80 peer-checked:text-indigo-800 transition">
                                        <div class="font-bold text-sm">WFA / Dinas Luar</div>
                                        <div class="text-xs text-slate-500 mt-0.5">Tugas di luar area kampus</div>
                                    </div>
                                </label>
                            </div>
                            @if($hasCampusIpConfig && !$isCampusNetwork)
                                <div class="mt-2.5 rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800 leading-relaxed">
                                    Perangkat terdeteksi di luar jaringan kampus. Jika memilih WFO, presensi tetap diterima dan ditandai <strong>Di Luar Jaringan Kampus / WFA</strong>.
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">4. Foto Kehadiran <span class="text-rose-500">*</span> <span class="font-normal text-slate-500">(Wajib, maks. 20 MB)</span></label>
                            <input id="pubFotoInput" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" class="hidden">
                            <input id="pubCamPicker" type="file" accept="image/*" capture="user" onchange="handleSourcePhoto(this)" class="hidden">
                            <input id="pubGalleryPicker" type="file" accept="image/jpeg,image/png,image/webp" onchange="handleSourcePhoto(this)" class="hidden">

                            <div id="pubFotoTrigger" class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 text-center space-y-3">
                                <div class="text-xs text-slate-600">Pilih cara unggah foto bukti kehadiran (otomatis dikompres agar cepat):</div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <button
                                        type="button"
                                        onclick="document.getElementById('pubCamPicker').click()"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-sm transition active:scale-[0.99]"
                                    >
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <span>Ambil dari Kamera</span>
                                    </button>
                                    <button
                                        type="button"
                                        onclick="document.getElementById('pubGalleryPicker').click()"
                                        class="inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 font-bold text-xs sm:text-sm transition active:scale-[0.99]"
                                    >
                                        <svg class="w-4 h-4 shrink-0 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>Pilih dari Galeri</span>
                                    </button>
                                </div>
                                <div class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP &bull; Maksimal 20 MB</div>
                            </div>

                            <div id="pubFotoPreviewWrap" class="hidden rounded-2xl border border-slate-200 bg-slate-50 p-3.5">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                                    <div class="w-full sm:w-24 h-40 sm:h-24 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0">
                                        <img id="pubFotoPreview" src="" alt="Pratinjau foto presensi" class="w-full h-full object-cover">
                                    </div>
                                    <div class="flex-1 min-w-0 space-y-1">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            <span id="pubFotoStatusText">Foto siap dikirim</span>
                                        </div>
                                        <div id="pubFotoName" class="font-bold text-slate-800 text-xs sm:text-sm truncate">-</div>
                                        <div id="pubFotoMeta" class="text-xs text-slate-500">-</div>
                                    </div>
                                    <div class="flex sm:flex-col gap-2 shrink-0">
                                        <button type="button" onclick="document.getElementById('pubCamPicker').click()" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:border-blue-400 text-blue-700 font-semibold text-xs transition">Foto Ulang</button>
                                        <button type="button" onclick="resetPubPhoto()" class="flex-1 px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 hover:bg-rose-600 hover:text-white text-rose-600 font-semibold text-xs transition">Hapus Foto</button>
                                    </div>
                                </div>
                            </div>
                            <div id="pubFotoError" class="hidden mt-2 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-700"></div>
                        </div>

                        <div>
                            <label for="pubKeterangan" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Catatan Tambahan <span class="font-normal text-slate-400">(Opsional)</span></label>
                            <input
                                id="pubKeterangan"
                                type="text"
                                name="keterangan"
                                value="{{ old('keterangan') }}"
                                placeholder="Contoh: Rapat unit / tugas luar kampus"
                                class="w-full rounded-xl border border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                            >
                        </div>

                        <button
                            id="pubSubmitBtn"
                            type="submit"
                            class="w-full py-3.5 rounded-2xl btn-unsada text-white font-bold text-sm sm:text-base shadow-md transition active:scale-[0.99] disabled:opacity-60"
                        >
                            Kirim Presensi Sekarang
                        </button>
                    </form>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-xs text-slate-500">
                    <span>Khusus karyawan internal aktif (Admin, Kepala, Staff).</span>
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-bold hover:underline">Masuk ke Dashboard SIMONTU</a>
                </div>
            </section>
        </div>
    </div>

    <script>
        function updatePubClock() {
            const now = new Date();
            const dEl = document.getElementById('pubLiveDate');
            const cEl = document.getElementById('pubLiveClock');
            if (dEl) {
                dEl.textContent = new Intl.DateTimeFormat('id-ID', {
                    weekday: 'long', day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta'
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
        const PUB_MAX = 20 * 1024 * 1024;
        const PUB_COMPRESS_THRESHOLD = 1.5 * 1024 * 1024;
        let pubPreviewUrl = null;
        let isCompressingPhoto = false;

        function formatPubSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        function resetPubPhoto() {
            document.getElementById('pubFotoInput').value = '';
            document.getElementById('pubCamPicker').value = '';
            document.getElementById('pubGalleryPicker').value = '';
            document.getElementById('pubFotoPreviewWrap').classList.add('hidden');
            document.getElementById('pubFotoTrigger').classList.remove('hidden');
            document.getElementById('pubFotoError').classList.add('hidden');
        }

        function compressImageFile(file) {
            return new Promise((resolve) => {
                const img = new Image();
                const objUrl = URL.createObjectURL(file);
                img.onload = () => {
                    URL.revokeObjectURL(objUrl);
                    const maxDim = 1600;
                    let w = img.naturalWidth || img.width;
                    let h = img.naturalHeight || img.height;
                    if (w > maxDim || h > maxDim) {
                        const ratio = Math.min(maxDim / w, maxDim / h);
                        w = Math.round(w * ratio);
                        h = Math.round(h * ratio);
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(img, 0, 0, w, h);
                    canvas.toBlob((blob) => {
                        if (!blob || blob.size >= file.size) {
                            resolve(file);
                            return;
                        }
                        const baseName = (file.name || 'presensi').replace(/\.[^.]+$/, '');
                        resolve(new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                    }, 'image/jpeg', 0.82);
                };
                img.onerror = () => {
                    URL.revokeObjectURL(objUrl);
                    resolve(file);
                };
                img.src = objUrl;
            });
        }

        async function handleSourcePhoto(picker) {
            const errEl = document.getElementById('pubFotoError');
            const wrapEl = document.getElementById('pubFotoPreviewWrap');
            const imgEl = document.getElementById('pubFotoPreview');
            const nameEl = document.getElementById('pubFotoName');
            const metaEl = document.getElementById('pubFotoMeta');
            const statusEl = document.getElementById('pubFotoStatusText');
            const triggerEl = document.getElementById('pubFotoTrigger');
            const mainInput = document.getElementById('pubFotoInput');
            const submitBtn = document.getElementById('pubSubmitBtn');

            errEl.classList.add('hidden');
            errEl.textContent = '';

            const rawFile = picker.files?.[0];
            if (!rawFile) return;

            if (rawFile.type && !PUB_ALLOWED.includes(rawFile.type)) {
                picker.value = '';
                errEl.textContent = 'Format foto harus JPG, PNG, atau WEBP.';
                errEl.classList.remove('hidden');
                return;
            }

            if (rawFile.size > PUB_MAX) {
                picker.value = '';
                errEl.textContent = 'Ukuran foto melebihi 20 MB. Pilih gambar lebih kecil.';
                errEl.classList.remove('hidden');
                return;
            }

            isCompressingPhoto = true;
            if (submitBtn) submitBtn.disabled = true;

            let finalFile = rawFile;
            let compressedNote = '';
            if (rawFile.size > PUB_COMPRESS_THRESHOLD) {
                finalFile = await compressImageFile(rawFile);
                if (finalFile.size < rawFile.size) {
                    compressedNote = ` (dioptimalkan dari ${formatPubSize(rawFile.size)})`;
                }
            }

            const dt = new DataTransfer();
            dt.items.add(finalFile);
            mainInput.files = dt.files;

            if (pubPreviewUrl) URL.revokeObjectURL(pubPreviewUrl);
            pubPreviewUrl = URL.createObjectURL(finalFile);
            imgEl.src = pubPreviewUrl;
            nameEl.textContent = finalFile.name;
            metaEl.textContent = formatPubSize(finalFile.size) + compressedNote;
            statusEl.textContent = 'Foto siap dikirim';

            triggerEl.classList.add('hidden');
            wrapEl.classList.remove('hidden');

            isCompressingPhoto = false;
            if (submitBtn) submitBtn.disabled = false;
        }

        document.getElementById('presensiPublikForm')?.addEventListener('submit', (e) => {
            const input = document.getElementById('pubFotoInput');
            const errEl = document.getElementById('pubFotoError');
            if (isCompressingPhoto) {
                e.preventDefault();
                return;
            }
            if (!input.files || !input.files.length) {
                e.preventDefault();
                errEl.textContent = 'Foto kehadiran wajib diambil atau dipilih sebelum mengirim presensi.';
                errEl.classList.remove('hidden');
                document.getElementById('pubFotoTrigger')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
</body>
</html>