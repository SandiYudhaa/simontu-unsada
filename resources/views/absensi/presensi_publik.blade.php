{{-- Halaman Presensi Karyawan Mandiri SIMONTU UNSADA berbasis tautan tanpa login, kamera langsung Depan/Belakang, dan watermark WIB --}}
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
    {{-- Skrip JavaScript untuk jam WIB, kamera Depan/Belakang, watermark, dan kompresi foto --}}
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
    {{-- Gaya CSS khusus halaman presensi karyawan --}}
    <style>
        /* Pengaturan skala teks lintas browser dan pencegahan gulir horizontal */
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
        body { overflow-x: clip; }
        .bg-unsada-page {
            background-color: #eef2f7;
            background-image: radial-gradient(circle at top center, #f8fafc 0%, #eef2f7 65%, #e2e8f0 100%);
        }
        .btn-unsada {
            background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
        }
        .btn-unsada:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1d4ed8 100%);
        }
    </style>
</head>
<body class="min-h-[100dvh] bg-unsada-page text-slate-800 antialiased flex flex-col justify-start sm:justify-center py-4 px-3 sm:py-8 sm:px-6">
    <div class="w-full max-w-2xl mx-auto">
        <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden">

            {{-- Header kartu presensi menggunakan latar foto gedung kampus Universitas Darma Persada --}}
            <header class="relative overflow-hidden bg-[#090d16] text-white p-4 sm:p-6">
                <img
                    src="{{ asset('images/unsada.png') }}"
                    onerror="this.onerror=null;this.src='{{ asset('image/unsada.png') }}'"
                    alt="Gedung Universitas Darma Persada"
                    class="absolute inset-0 w-full h-full object-cover object-center opacity-50 select-none pointer-events-none"
                >
                <div class="absolute inset-0 bg-gradient-to-br from-[#0b1224]/85 via-[#0f172a]/70 to-[#090d16]/85 pointer-events-none"></div>

                <div class="relative z-10 space-y-3.5 sm:space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-white/15">
                        <span class="text-[10.5px] sm:text-[11px] uppercase tracking-[0.16em] font-bold text-slate-200">SIMONTU UNSADA</span>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] sm:text-[10.5px] font-mono font-semibold backdrop-blur-sm {{ $hasCampusIpConfig ? ($isCampusNetwork ? 'bg-emerald-500/25 border border-emerald-300/40 text-emerald-100' : 'bg-amber-500/25 border border-amber-300/40 text-amber-100') : 'bg-white/15 border border-white/20 text-white' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $hasCampusIpConfig ? ($isCampusNetwork ? 'bg-emerald-300' : 'bg-amber-300') : 'bg-emerald-300' }}"></span>
                                <span>IP: {{ $clientIp ?: '-' }}</span>
                            </span>
                            {{-- Badge status jaringan kampus tampil konsisten di mobile dan desktop --}}
                            @if($hasCampusIpConfig)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold backdrop-blur-sm {{ $isCampusNetwork ? 'bg-emerald-500/20 border border-emerald-300/30 text-emerald-100' : 'bg-amber-500/20 border border-amber-300/30 text-amber-100' }}">
                                    {{ $isCampusNetwork ? 'Jaringan Kampus' : 'Di Luar Kampus' }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3.5 sm:gap-4">
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-white p-2 shadow-lg ring-4 ring-white/15 shrink-0 flex items-center justify-center">
                            <img
                                src="{{ asset('images/logo-unsada.png') }}"
                                onerror="this.onerror=null;this.src='{{ asset('image/logo-unsada.png') }}'"
                                alt="Logo UNSADA"
                                class="w-full h-full object-contain"
                            >
                        </div>
                        <div class="min-w-0">
                            <h1 class="font-display font-extrabold text-lg sm:text-2xl tracking-tight leading-snug text-white drop-shadow-sm">Presensi Karyawan</h1>
                            <p class="text-xs sm:text-sm font-medium text-slate-200 mt-0.5">Universitas Darma Persada</p>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-950/40 backdrop-blur-sm border border-white/15 px-3.5 py-2.5 sm:px-4 sm:py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-[9.5px] sm:text-[10.5px] uppercase tracking-wider text-slate-300 font-semibold">Waktu Saat Ini</div>
                            <div id="pubLiveDate" class="text-[11.5px] sm:text-sm text-white font-medium mt-0.5 leading-snug">Memuat tanggal...</div>
                        </div>
                        <div id="pubLiveClock" class="text-base sm:text-2xl font-display font-extrabold tabular-nums tracking-tight whitespace-nowrap shrink-0">--:--:-- WIB</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3 text-xs">
                        <div class="rounded-xl bg-slate-950/40 backdrop-blur-sm border border-white/15 px-3.5 py-2.5 sm:px-4">
                            <div class="text-[10.5px] text-slate-300 font-medium">Jam Masuk</div>
                            <div class="font-bold text-sm sm:text-base tabular-nums mt-0.5 text-white">{{ $setting->jam_masuk }} WIB</div>
                            {{-- Pengecekan kondisi tampilan sesuai status jadwal atau hari libur --}}
                            @if($setting->toleransi_menit > 0)
                                <div class="text-[10.5px] text-emerald-300 mt-0.5">Toleransi {{ $setting->toleransi_menit }} mnt</div>
                            @endif
                        </div>
                        <div class="rounded-xl bg-slate-950/40 backdrop-blur-sm border border-white/15 px-3.5 py-2.5 sm:px-4">
                            <div class="text-[10.5px] text-slate-300 font-medium">Jam Pulang</div>
                            <div class="font-bold text-sm sm:text-base tabular-nums mt-0.5 text-white">{{ $setting->jam_pulang }} WIB</div>
                            <div class="text-[10.5px] text-slate-200 mt-0.5 leading-snug break-words">{{ $setting->workingDaysLabel() }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="p-5 sm:p-6 space-y-4">
                {{-- Pengecekan kondisi tampilan sesuai status jadwal atau hari libur --}}
                @if($todayHoliday)
                    <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0 font-bold text-sm">!</div>
                        <div class="text-xs sm:text-sm text-amber-900">
                            <div class="font-bold">Hari Libur: {{ $todayHoliday->keterangan }}</div>
                            <p class="mt-0.5 text-xs text-amber-800">Hari ini tercatat sebagai tanggal merah / hari libur kerja. Karyawan yang tidak absen tidak akan dihitung Alpa.</p>
                        </div>
                    </div>
                @elseif(!empty($todaySpecialSchedule))
                    <div class="rounded-2xl bg-indigo-50 border border-indigo-200 p-4 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0 font-bold text-xs">{{ $todaySpecialSchedule->jenis }}</div>
                        <div class="text-xs sm:text-sm text-indigo-900">
                            <div class="font-bold">Jadwal {{ $todaySpecialSchedule->jenis }} dari Admin: {{ $todaySpecialSchedule->keterangan }}</div>
                            <p class="mt-0.5 text-xs text-indigo-800">Presensi hari ini mengikuti jadwal {{ $todaySpecialSchedule->jenis }} yang ditetapkan Admin. Alamat IP perangkat tetap dicatat untuk perbandingan jaringan kampus.</p>
                        </div>
                    </div>
                @endif

                {{-- Menampilkan pesan status umpan balik setelah pengiriman presensi --}}
                @if(session('success'))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-xs sm:text-sm text-emerald-800 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 font-bold">✓</div>
                        <div class="leading-relaxed font-semibold">{{ session('success') }}</div>
                    </div>
                @endif

                {{-- Menampilkan pesan status umpan balik setelah pengiriman presensi --}}
                @if(session('error'))
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs sm:text-sm text-rose-800 flex items-start gap-3">
                        <div class="w-7 h-7 rounded-full bg-rose-500 text-white flex items-center justify-center shrink-0 font-bold">!</div>
                        <div class="leading-relaxed font-semibold">{{ session('error') }}</div>
                    </div>
                @endif

                {{-- Pengecekan kondisi tampilan sesuai status jadwal atau hari libur --}}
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

                {{-- Formulir pengiriman presensi karyawan beserta token keamanan CSRF --}}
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
                        <div class="grid grid-cols-3 gap-2 sm:gap-2.5">
                            <label class="cursor-pointer">
                                <input type="radio" name="mode_kerja" value="WFO" class="peer sr-only" {{ old('mode_kerja', $defaultModeKerja ?? 'WFO') === 'WFO' ? 'checked' : '' }}>
                                <div class="h-full rounded-2xl border-2 border-slate-200 bg-slate-50/50 px-2.5 py-2.5 sm:px-3.5 sm:py-3 text-center sm:text-left peer-checked:border-blue-500 peer-checked:bg-blue-50/80 peer-checked:text-blue-800 transition">
                                    <div class="font-bold text-xs sm:text-sm leading-snug">WFO</div>
                                    <div class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-snug">Hadir di kampus</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="mode_kerja" value="WFH" class="peer sr-only" {{ old('mode_kerja', $defaultModeKerja ?? 'WFO') === 'WFH' ? 'checked' : '' }}>
                                <div class="h-full rounded-2xl border-2 border-slate-200 bg-slate-50/50 px-2.5 py-2.5 sm:px-3.5 sm:py-3 text-center sm:text-left peer-checked:border-teal-500 peer-checked:bg-teal-50/80 peer-checked:text-teal-800 transition">
                                    <div class="font-bold text-xs sm:text-sm leading-snug">WFH</div>
                                    <div class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-snug">Kerja dari rumah</div>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="mode_kerja" value="WFA" class="peer sr-only" {{ old('mode_kerja', $defaultModeKerja ?? 'WFO') === 'WFA' ? 'checked' : '' }}>
                                <div class="h-full rounded-2xl border-2 border-slate-200 bg-slate-50/50 px-2.5 py-2.5 sm:px-3.5 sm:py-3 text-center sm:text-left peer-checked:border-indigo-500 peer-checked:bg-indigo-50/80 peer-checked:text-indigo-800 transition">
                                    <div class="font-bold text-xs sm:text-sm leading-snug">WFA</div>
                                    <div class="text-[10px] sm:text-[11px] text-slate-500 mt-0.5 leading-snug">Dinas luar kampus</div>
                                </div>
                            </label>
                        </div>
                        {{-- Pengecekan kondisi tampilan sesuai status jadwal atau hari libur --}}
                        @if($hasCampusIpConfig)
                            @if($isCampusNetwork)
                                <div class="mt-2.5 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs text-emerald-800 leading-relaxed">
                                    IP perangkat Anda (<span class="font-mono font-semibold">{{ $clientIp ?: '-' }}</span>) terdeteksi berada di <strong>Jaringan Lokal Kampus</strong>.
                                </div>
                            @elseif(!empty($todaySpecialSchedule))
                                <div class="mt-2.5 rounded-xl bg-indigo-50 border border-indigo-200 px-3.5 py-2.5 text-xs text-indigo-800 leading-relaxed">
                                    IP perangkat Anda (<span class="font-mono font-semibold">{{ $clientIp ?: '-' }}</span>) berada di luar jaringan kampus dan diizinkan sesuai <strong>Jadwal {{ $todaySpecialSchedule->jenis }} Admin</strong>.
                                </div>
                            @else
                                <div class="mt-2.5 rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800 leading-relaxed">
                                    IP perangkat Anda (<span class="font-mono font-semibold">{{ $clientIp ?: '-' }}</span>) terdeteksi di luar jaringan kampus. Jika memilih WFO, presensi tetap diterima dan ditandai <strong>Di Luar Jaringan Kampus / WFA</strong>.
                                </div>
                            @endif
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">4. Foto Kehadiran <span class="text-rose-500">*</span></label>
                        <input id="pubFotoInput" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <input id="pubCamFallback" type="file" accept="image/*" capture="user" onchange="handleFallbackCamera(this)" class="hidden">

                        {{-- Tampilan awal kotak kamera sebelum pengambilan foto dimulai --}}
                        <div id="pubCamIdle" class="rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50/70 p-4 sm:p-5 text-center space-y-3">
                            <div class="mx-auto w-11 h-11 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="text-xs text-slate-600">Ambil foto kehadiran menggunakan kamera perangkat Anda.</div>
                            <button
                                type="button"
                                onclick="startLiveCamera()"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs sm:text-sm shadow-sm transition active:scale-[0.99]"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                <span>Ambil dari Kamera</span>
                            </button>
                        </div>

                        {{-- Tampilan pratinjau kamera langsung beserta tombol Depan, Belakang, Batal, dan Ambil Foto --}}
                        <div id="pubCamLiveWrap" class="hidden rounded-2xl border border-slate-200 bg-slate-900 overflow-hidden shadow-md">
                            <div class="relative aspect-[4/3] sm:aspect-video bg-black flex items-center justify-center overflow-hidden">
                                <video id="pubCamVideo" autoplay playsinline muted class="w-full h-full object-cover"></video>
                                {{-- Pilihan arah lensa Depan dan Belakang saat kamera aktif --}}
                                <div class="absolute top-2.5 right-2.5 inline-flex items-center p-1 rounded-full bg-slate-950/75 border border-white/15 backdrop-blur-md shadow-sm" role="group" aria-label="Pilih arah lensa">
                                    <button
                                        id="btnCamDepan"
                                        type="button"
                                        onclick="setLiveCameraFacing('user')"
                                        class="px-3 py-1 rounded-full text-[11px] font-bold transition bg-white text-slate-900 shadow-sm"
                                    >
                                        Depan
                                    </button>
                                    <button
                                        id="btnCamBelakang"
                                        type="button"
                                        onclick="setLiveCameraFacing('environment')"
                                        class="px-3 py-1 rounded-full text-[11px] font-semibold transition text-white/85 hover:text-white"
                                    >
                                        Belakang
                                    </button>
                                </div>
                            </div>
                            <div class="p-3 bg-slate-900 flex items-center justify-between gap-2.5">
                                <button type="button" onclick="stopLiveCamera(true)" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">
                                    Batal
                                </button>
                                <button type="button" onclick="captureLivePhoto()" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-xs sm:text-sm shadow transition active:scale-[0.98]">
                                    <span>Ambil Foto</span>
                                </button>
                            </div>
                        </div>

                        {{-- Tampilan pratinjau hasil foto presensi beserta tombol Foto Ulang dan Hapus Foto --}}
                        <div id="pubFotoPreviewWrap" class="hidden rounded-2xl border border-slate-200 bg-slate-50 p-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                                <div class="w-full sm:w-28 h-44 sm:h-24 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0">
                                    <img id="pubFotoPreview" src="" alt="Pratinjau foto presensi" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span id="pubFotoStatusText">Foto siap dikirim</span>
                                    </div>
                                    <div id="pubFotoName" class="font-bold text-slate-800 text-xs sm:text-sm leading-snug break-all">-</div>
                                    <div id="pubFotoMeta" class="text-xs text-slate-500">-</div>
                                </div>
                                <div class="flex sm:flex-col gap-2 shrink-0">
                                    <button type="button" onclick="startLiveCamera()" class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:border-blue-400 text-blue-700 font-semibold text-xs transition">Foto Ulang</button>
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

                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-xs text-slate-500 leading-relaxed text-center sm:text-left">
                        <span class="font-semibold text-slate-700">Khusus karyawan internal aktif</span>
                        <span class="text-[11px] text-slate-400 ml-1">(Admin, Kepala, Staff)</span>
                    </div>

                    @auth
                        <a
                            href="{{ route(Auth::user()->isPelapor() ? 'pelapor.index' : 'dashboard') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-xs font-bold transition shrink-0"
                        >
                            <span>Buka Dashboard SIMONTU</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-xs font-bold transition shrink-0"
                        >
                            <span>Masuk ke Dashboard SIMONTU</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endauth
                </div>
            </section>
        </div>
    </div>

    {{-- Skrip JavaScript untuk jam WIB, kamera Depan/Belakang, watermark, dan kompresi foto --}}
    <script>
        // Memperbarui tampilan tanggal dan jam WIB secara langsung setiap detik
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

        // Menampilkan atau menyembunyikan pilihan Mode Kerja sesuai jenis presensi
        function toggleModeKerjaBox() {
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            const box = document.getElementById('pubModeKerjaBox');
            if (box) box.classList.toggle('hidden', aksi !== 'masuk');
        }
        toggleModeKerjaBox();

        let activeStream = null;
        let currentFacingMode = 'user';
        let pubPreviewUrl = null;
        let isProcessingPhoto = false;

        // Mengonversi ukuran berkas foto dari byte ke satuan KB atau MB
        function formatPubSize(bytes) {
            if (bytes < 1024) return bytes + ' B';
            if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        // Membentuk teks watermark tanggal dan waktu WIB pada hasil foto
        function getWibStampText() {
            const now = new Date();
            const tgl = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric', timeZone: 'Asia/Jakarta'
            }).format(now);
            const jam = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta'
            }).format(now).replace(/\./g, ':');
            return `SIMONTU UNSADA | ${tgl} ${jam} WIB`;
        }

        // Menghentikan aliran kamera aktif dan mengembalikan tampilan kotak foto
        function stopLiveCamera(showIdle = false) {
            if (activeStream) {
                activeStream.getTracks().forEach((t) => t.stop());
                activeStream = null;
            }
            const video = document.getElementById('pubCamVideo');
            if (video) video.srcObject = null;
            document.getElementById('pubCamLiveWrap')?.classList.add('hidden');
            if (showIdle) {
                const hasFile = document.getElementById('pubFotoInput')?.files?.length > 0;
                if (hasFile) {
                    document.getElementById('pubFotoPreviewWrap')?.classList.remove('hidden');
                } else {
                    document.getElementById('pubCamIdle')?.classList.remove('hidden');
                }
            }
        }

        // Membuka kamera perangkat secara langsung sesuai arah lensa terpilih
        async function startLiveCamera() {
            const errEl = document.getElementById('pubFotoError');
            errEl.classList.add('hidden');
            errEl.textContent = '';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                document.getElementById('pubCamFallback')?.click();
                return;
            }

            stopLiveCamera(false);
            try {
                activeStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: { ideal: currentFacingMode }, width: { ideal: 1280 }, height: { ideal: 960 } },
                    audio: false
                });
                const video = document.getElementById('pubCamVideo');
                video.srcObject = activeStream;
                document.getElementById('pubCamIdle')?.classList.add('hidden');
                document.getElementById('pubFotoPreviewWrap')?.classList.add('hidden');
                document.getElementById('pubCamLiveWrap')?.classList.remove('hidden');
                syncCameraFacingUI();
            } catch (e) {
                document.getElementById('pubCamFallback')?.click();
            }
        }

        // Memperbarui tampilan tombol aktif Depan atau Belakang serta orientasi pratinjau video
        function syncCameraFacingUI() {
            const btnDepan = document.getElementById('btnCamDepan');
            const btnBelakang = document.getElementById('btnCamBelakang');
            const video = document.getElementById('pubCamVideo');
            const fallback = document.getElementById('pubCamFallback');
            const isDepan = currentFacingMode === 'user';

            if (btnDepan && btnBelakang) {
                btnDepan.className = isDepan
                    ? 'px-3 py-1 rounded-full text-[11px] font-bold transition bg-white text-slate-900 shadow-sm'
                    : 'px-3 py-1 rounded-full text-[11px] font-semibold transition text-white/85 hover:text-white';
                btnBelakang.className = !isDepan
                    ? 'px-3 py-1 rounded-full text-[11px] font-bold transition bg-white text-slate-900 shadow-sm'
                    : 'px-3 py-1 rounded-full text-[11px] font-semibold transition text-white/85 hover:text-white';
            }
            if (video) {
                video.classList.toggle('-scale-x-100', isDepan);
            }
            if (fallback) {
                fallback.setAttribute('capture', isDepan ? 'user' : 'environment');
            }
        }

        // Mengganti arah lensa secara langsung antara Depan dan Belakang
        async function setLiveCameraFacing(mode) {
            if (currentFacingMode === mode && activeStream) {
                syncCameraFacingUI();
                return;
            }
            currentFacingMode = mode === 'environment' ? 'environment' : 'user';
            syncCameraFacingUI();
            await startLiveCamera();
        }

        // Menyimpan berkas foto hasil tangkapan ke input formulir dan menampilkan pratinjau
        function setCapturedFile(file) {
            const mainInput = document.getElementById('pubFotoInput');
            const dt = new DataTransfer();
            dt.items.add(file);
            mainInput.files = dt.files;

            if (pubPreviewUrl) URL.revokeObjectURL(pubPreviewUrl);
            pubPreviewUrl = URL.createObjectURL(file);
            document.getElementById('pubFotoPreview').src = pubPreviewUrl;
            document.getElementById('pubFotoName').textContent = file.name;
            document.getElementById('pubFotoMeta').textContent = formatPubSize(file.size);
            document.getElementById('pubFotoStatusText').textContent = 'Foto siap dikirim';

            document.getElementById('pubCamIdle')?.classList.add('hidden');
            document.getElementById('pubCamLiveWrap')?.classList.add('hidden');
            document.getElementById('pubFotoPreviewWrap')?.classList.remove('hidden');
        }

        // Menggambar hasil foto ke kanvas beserta watermark WIB dan kompresi otomatis
        function renderCanvasWithWatermark(sourceEl, srcW, srcH, targetBytes = 700 * 1024) {
            return new Promise((resolve) => {
                const stamp = getWibStampText();
                const attempts = [
                    { maxDim: 1280, q: 0.80 },
                    { maxDim: 1024, q: 0.68 },
                    { maxDim: 860,  q: 0.56 },
                ];
                const tryStep = (idx) => {
                    const cfg = attempts[idx];
                    let w = srcW;
                    let h = srcH;
                    if (w > cfg.maxDim || h > cfg.maxDim) {
                        const ratio = Math.min(cfg.maxDim / w, cfg.maxDim / h);
                        w = Math.round(w * ratio);
                        h = Math.round(h * ratio);
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(sourceEl, 0, 0, w, h);

                    const fontSize = Math.max(14, Math.round(w * 0.024));
                    ctx.font = `600 ${fontSize}px Inter, sans-serif`;
                    const textW = ctx.measureText(stamp).width;
                    const padX = Math.round(fontSize * 0.7);
                    const padY = Math.round(fontSize * 0.45);
                    const boxW = textW + padX * 2;
                    const boxH = fontSize + padY * 2;
                    ctx.fillStyle = 'rgba(15, 23, 42, 0.72)';
                    ctx.fillRect(12, h - boxH - 12, boxW, boxH);
                    ctx.fillStyle = '#ffffff';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(stamp, 12 + padX, h - 12 - boxH / 2);

                    canvas.toBlob((blob) => {
                        if (!blob) { resolve(null); return; }
                        if (blob.size <= targetBytes || idx === attempts.length - 1) {
                            const ts = new Date().toISOString().replace(/[-:T.Z]/g, '').slice(0, 14);
                            resolve(new File([blob], `presensi_${ts}.jpg`, { type: 'image/jpeg', lastModified: Date.now() }));
                        } else {
                            tryStep(idx + 1);
                        }
                    }, 'image/jpeg', cfg.q);
                };
                tryStep(0);
            });
        }

        // Mengambil bingkai foto dari pratinjau kamera langsung
        async function captureLivePhoto() {
            const video = document.getElementById('pubCamVideo');
            if (!video || !video.videoWidth) return;
            isProcessingPhoto = true;
            const submitBtn = document.getElementById('pubSubmitBtn');
            if (submitBtn) submitBtn.disabled = true;

            const file = await renderCanvasWithWatermark(video, video.videoWidth, video.videoHeight);
            stopLiveCamera(false);
            if (file) {
                setCapturedFile(file);
            }
            isProcessingPhoto = false;
            if (submitBtn) submitBtn.disabled = false;
        }

        // Memproses hasil foto cadangan apabila browser menggunakan aplikasi kamera bawaan
        async function handleFallbackCamera(picker) {
            const rawFile = picker.files?.[0];
            if (!rawFile) return;
            const errEl = document.getElementById('pubFotoError');
            errEl.classList.add('hidden');

            if (rawFile.size > 20 * 1024 * 1024) {
                picker.value = '';
                errEl.textContent = 'Ukuran foto melebihi 20 MB.';
                errEl.classList.remove('hidden');
                return;
            }

            isProcessingPhoto = true;
            const submitBtn = document.getElementById('pubSubmitBtn');
            if (submitBtn) submitBtn.disabled = true;

            const img = new Image();
            const objUrl = URL.createObjectURL(rawFile);
            img.onload = async () => {
                URL.revokeObjectURL(objUrl);
                const file = await renderCanvasWithWatermark(img, img.naturalWidth || img.width, img.naturalHeight || img.height);
                setCapturedFile(file || rawFile);
                isProcessingPhoto = false;
                if (submitBtn) submitBtn.disabled = false;
            };
            img.onerror = () => {
                URL.revokeObjectURL(objUrl);
                setCapturedFile(rawFile);
                isProcessingPhoto = false;
                if (submitBtn) submitBtn.disabled = false;
            };
            img.src = objUrl;
        }

        // Menghapus foto yang sudah diambil agar pengguna dapat memotret ulang
        function resetPubPhoto() {
            stopLiveCamera(false);
            document.getElementById('pubFotoInput').value = '';
            document.getElementById('pubCamFallback').value = '';
            document.getElementById('pubFotoPreviewWrap').classList.add('hidden');
            document.getElementById('pubCamIdle').classList.remove('hidden');
            document.getElementById('pubFotoError').classList.add('hidden');
        }

        window.addEventListener('beforeunload', () => stopLiveCamera(false));

        document.getElementById('presensiPublikForm')?.addEventListener('submit', (e) => {
            const input = document.getElementById('pubFotoInput');
            const errEl = document.getElementById('pubFotoError');
            if (isProcessingPhoto) {
                e.preventDefault();
                return;
            }
            if (!input.files || !input.files.length) {
                e.preventDefault();
                errEl.textContent = 'Silakan ambil foto kehadiran menggunakan kamera terlebih dahulu.';
                errEl.classList.remove('hidden');
                document.getElementById('pubCamIdle')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>
</body>
</html>