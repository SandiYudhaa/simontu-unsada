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
        html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; -webkit-tap-highlight-color: transparent; }
        body { overflow-x: clip; }
        *, *::before, *::after { box-sizing: border-box; }
        .bg-unsada-page {
            background-color: #eef2f7;
            background-image: radial-gradient(circle at top center, #f8fafc 0%, #eef2f7 65%, #e2e8f0 100%);
        }
        .btn-unsada {
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #6d28d9 100%);
            transition: transform 0.16s ease, box-shadow 0.2s ease, filter 0.18s ease;
        }
        .btn-unsada:hover:not(:disabled) {
            filter: brightness(1.05);
            transform: translateY(-1px);
        }
        .btn-unsada:active:not(:disabled) {
            transform: translateY(0) scale(0.99);
        }
        .btn-camera-clean {
            transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.16s ease, box-shadow 0.2s ease;
        }
        .btn-camera-clean:hover {
            transform: translateY(-1px);
        }
        .btn-camera-clean:active {
            transform: translateY(0) scale(0.99);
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
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] sm:text-[10.5px] font-mono font-semibold backdrop-blur-sm {{ $hasCampusIpConfig ? ($isCampusNetwork ? 'bg-emerald-500/25 border border-emerald-300/40 text-emerald-100' : 'bg-amber-500/25 border border-amber-300/40 text-amber-100') : 'bg-white/15 border border-white/20 text-white' }}">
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

                    @php
                        // Menyiapkan rentang jam buka dan batas akhir presensi dari pengaturan Admin.
                        $masukWin  = $setting->windowConfig('masuk');
                        $pulangWin = $setting->windowConfig('pulang');
                    @endphp
                    <div class="grid grid-cols-2 gap-2.5 sm:gap-3 text-xs">
                        <div class="min-w-0 rounded-xl bg-slate-950/40 backdrop-blur-sm border border-white/15 px-3 py-2.5 sm:px-4">
                            <div class="text-[10.5px] sm:text-[11px] text-slate-300 font-medium leading-snug">Absen Masuk</div>
                            <div class="font-bold text-[12.5px] sm:text-base tabular-nums mt-1 text-white whitespace-nowrap">{{ $masukWin['mulai'] }} – {{ $masukWin['selesai'] }} WIB</div>
                            {{-- Menampilkan informasi toleransi keterlambatan dalam bahasa baku --}}
                            @if($setting->toleransi_menit > 0)
                                <div class="text-[10.5px] sm:text-[11px] text-emerald-300 mt-1 leading-snug">Toleransi {{ $setting->toleransi_menit }} menit</div>
                            @endif
                        </div>
                        <div class="min-w-0 rounded-xl bg-slate-950/40 backdrop-blur-sm border border-white/15 px-3 py-2.5 sm:px-4">
                            <div class="text-[10.5px] sm:text-[11px] text-slate-300 font-medium leading-snug">Absen Pulang</div>
                            <div class="font-bold text-[12.5px] sm:text-base tabular-nums mt-1 text-white whitespace-nowrap">{{ $pulangWin['mulai'] }} – {{ $pulangWin['selesai'] }} WIB</div>
                            <div class="text-[10.5px] sm:text-[11px] text-slate-300 mt-1 leading-snug break-words">{{ $setting->workingDaysLabel() }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <section class="p-5 sm:p-6 space-y-4">
                {{-- Pengecekan kondisi tampilan sesuai status jadwal atau hari libur --}}
                @if($todayHoliday)
                    <div class="rounded-2xl bg-amber-50/95 border border-amber-200/90 border-l-4 border-l-amber-500 p-3.5 sm:p-4 flex items-start gap-3 shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-amber-100 border border-amber-200/80 text-amber-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-amber-200/75 text-amber-900 text-[10.5px] font-bold uppercase tracking-wide">Hari Libur</span>
                                <span class="text-xs sm:text-sm font-bold text-amber-950 leading-snug">{{ $todayHoliday->keterangan }}</span>
                            </div>
                            <p class="mt-1 text-xs text-amber-800/95 leading-relaxed">Hari ini tercatat sebagai tanggal merah / hari libur kerja. Pegawai yang tidak presensi tidak dihitung Alpa.</p>
                        </div>
                    </div>
                @elseif(!empty($todaySpecialSchedule))
                    <div class="rounded-2xl bg-indigo-50/95 border border-indigo-200/90 border-l-4 border-l-indigo-500 p-3.5 sm:p-4 flex items-start gap-3 shadow-xs">
                        <div class="w-9 h-9 rounded-xl bg-indigo-100 border border-indigo-200/80 text-indigo-700 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582"/></svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-indigo-200/75 text-indigo-900 text-[10.5px] font-bold uppercase tracking-wide">Jadwal WFA</span>
                                <span class="text-xs sm:text-sm font-bold text-indigo-950 leading-snug">{{ $todaySpecialSchedule->keterangan }}</span>
                            </div>
                            <p class="mt-1 text-xs text-indigo-800/95 leading-relaxed">Presensi hari ini mengikuti jadwal WFA yang ditetapkan Admin.</p>
                        </div>
                    </div>
                @endif

                {{-- Menampilkan pesan status umpan balik setelah pengiriman presensi --}}
                @if(session('success'))
                    <div class="rounded-2xl bg-emerald-50 border border-emerald-200 border-l-4 border-l-emerald-500 p-3.5 sm:p-4 text-xs sm:text-sm text-emerald-900 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="leading-relaxed font-semibold pt-0.5">{{ session('success') }}</div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 p-3.5 sm:p-4 text-xs sm:text-sm text-rose-900 flex items-start gap-3">
                        <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        </div>
                        <div class="leading-relaxed font-semibold pt-0.5">{{ session('error') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="rounded-2xl bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 p-3.5 sm:p-4 text-xs sm:text-sm text-rose-900">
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
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                            <label class="cursor-pointer select-none">
                                <input type="radio" name="aksi" value="masuk" class="peer sr-only" {{ old('aksi', 'masuk') === 'masuk' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                <div class="rounded-2xl border-2 border-slate-200 bg-white hover:border-emerald-300 hover:bg-emerald-50/30 px-3 py-3 flex items-center justify-center gap-2 text-xs sm:text-sm font-bold text-slate-600 peer-checked:border-emerald-500 peer-checked:bg-emerald-50/90 peer-checked:text-emerald-700 peer-checked:shadow-sm transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                                    <span>Absen Masuk</span>
                                </div>
                            </label>
                            <label class="cursor-pointer select-none">
                                <input type="radio" name="aksi" value="pulang" class="peer sr-only" {{ old('aksi') === 'pulang' ? 'checked' : '' }} onchange="toggleModeKerjaBox()">
                                <div class="rounded-2xl border-2 border-slate-200 bg-white hover:border-amber-300 hover:bg-amber-50/30 px-3 py-3 flex items-center justify-center gap-2 text-xs sm:text-sm font-bold text-slate-600 peer-checked:border-amber-500 peer-checked:bg-amber-50/90 peer-checked:text-amber-700 peer-checked:shadow-sm transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span>Absen Pulang</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="pubNidn" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">2. NIDN / NIP <span class="text-rose-500">*</span></label>
                            <div class="flex items-stretch gap-2">
                                <input
                                    id="pubNidn"
                                    type="text"
                                    name="nidn"
                                    value="{{ old('nidn') }}"
                                    required
                                    autocomplete="off"
                                    placeholder="Masukkan NIDN/NIP"
                                    class="flex-1 min-w-0 rounded-xl border border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-800 font-mono outline-none focus:bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-100 transition"
                                >
                                <button
                                    id="pubLookupBtn"
                                    type="button"
                                    onclick="lookupPegawaiByNidn()"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-3 rounded-xl bg-slate-900 hover:bg-blue-700 active:scale-[0.99] text-white text-xs sm:text-sm font-semibold shadow-sm transition shrink-0"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                                    <span id="pubLookupBtnLabel">Cari</span>
                                </button>
                            </div>
                            <div id="pubLookupStatus" class="hidden mt-1.5 text-xs font-medium leading-snug"></div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label for="pubNama" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                                <input
                                    id="pubNama"
                                    type="text"
                                    name="nama"
                                    value="{{ old('nama') }}"
                                    required
                                    readonly
                                    placeholder="Nama Lengkap (Otomatis)"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-4 py-3 text-sm font-medium text-slate-700 outline-none cursor-not-allowed"
                                >
                            </div>
                            <div>
                                <label for="pubUnitKerja" class="block text-xs sm:text-sm font-bold text-slate-700 mb-1.5">Unit Kerja</label>
                                <input
                                    id="pubUnitKerja"
                                    type="text"
                                    name="unit_kerja"
                                    value="{{ old('unit_kerja') }}"
                                    readonly
                                    placeholder="Unit Kerja (Otomatis)"
                                    class="w-full rounded-xl border border-slate-200 bg-slate-100/80 px-4 py-3 text-sm font-medium text-slate-700 outline-none cursor-not-allowed"
                                >
                            </div>
                        </div>
                    </div>

                    <div id="pubModeKerjaBox">
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2">3. Mode Kerja <span class="text-rose-500">*</span></label>
                        <div class="grid grid-cols-2 gap-2.5 sm:gap-3">
                            <label class="cursor-pointer select-none">
                                <input type="radio" name="mode_kerja" value="WFO" class="peer sr-only" {{ old('mode_kerja', $defaultModeKerja ?? 'WFO') === 'WFO' ? 'checked' : '' }} onchange="handleModeKerjaChange()">
                                <div class="rounded-2xl border-2 border-slate-200 bg-white hover:border-blue-300 hover:bg-blue-50/30 px-3 py-3 flex items-center justify-center gap-2 font-bold text-xs sm:text-sm tracking-wide text-slate-600 peer-checked:border-blue-600 peer-checked:bg-blue-50/90 peer-checked:text-blue-700 peer-checked:shadow-sm transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/></svg>
                                    <span>WFO</span>
                                </div>
                            </label>
                            <label class="cursor-pointer select-none">
                                <input type="radio" name="mode_kerja" value="WFA" class="peer sr-only" {{ old('mode_kerja', $defaultModeKerja ?? 'WFO') === 'WFA' ? 'checked' : '' }} onchange="handleModeKerjaChange()">
                                <div class="rounded-2xl border-2 border-slate-200 bg-white hover:border-indigo-300 hover:bg-indigo-50/30 px-3 py-3 flex items-center justify-center gap-2 font-bold text-xs sm:text-sm tracking-wide text-slate-600 peer-checked:border-indigo-600 peer-checked:bg-indigo-50/90 peer-checked:text-indigo-700 peer-checked:shadow-sm transition">
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582"/></svg>
                                    <span>WFA</span>
                                </div>
                            </label>
                        </div>
                        <div id="pubWfoBlockedHint" class="hidden mt-2.5 rounded-2xl bg-rose-50 border border-rose-200 border-l-4 border-l-rose-500 p-3 sm:p-3.5 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <div class="text-xs font-semibold text-rose-800 leading-relaxed">
                                Mode WFO hanya dapat digunakan dari jaringan internet kampus. Hubungkan ke jaringan kampus atau pilih mode WFA.
                            </div>
                        </div>
                    </div>

                    <div id="pubCamSection">
                        <label class="block text-xs sm:text-sm font-bold text-slate-700 mb-2"><span id="pubCamStepTitle">4. Foto Kesiapan untuk Kerja</span> <span class="text-rose-500">*</span></label>
                        <input id="pubFotoInput" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <input id="pubCamFallback" type="file" accept="image/*" capture="user" onchange="handleFallbackCamera(this)" class="hidden">

                        {{-- Tampilan awal kotak kamera sebelum pengambilan foto dimulai --}}
                        <div id="pubCamIdle" class="rounded-2xl border-2 border-dashed border-slate-300/90 hover:border-blue-300 bg-gradient-to-b from-slate-50/80 to-white p-4 sm:p-5 text-center space-y-3 transition">
                            <div class="mx-auto w-12 h-12 rounded-2xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                                </svg>
                            </div>
                            <div id="pubCamHelperText" class="text-xs sm:text-[13px] font-medium text-slate-600 leading-relaxed">Ambil foto kesiapan untuk kerja menggunakan kamera perangkat Anda.</div>
                            <button
                                type="button"
                                onclick="startLiveCamera()"
                                class="group btn-camera-clean w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-white hover:bg-slate-900 text-slate-800 hover:text-white border border-slate-300 hover:border-slate-900 font-semibold text-xs sm:text-sm shadow-sm hover:shadow-md focus:outline-none focus:ring-2 focus:ring-slate-400 focus:ring-offset-2"
                            >
                                <svg class="w-4 h-4 text-slate-600 group-hover:text-white transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/>
                                </svg>
                                <span>Buka Kamera</span>
                            </button>
                        </div>

                        {{-- Tampilan pratinjau kamera langsung beserta tombol Depan, Belakang, Batal, dan Ambil Foto --}}
                        <div id="pubCamLiveWrap" class="hidden rounded-2xl border border-slate-200 bg-slate-900 overflow-hidden shadow-md">
                            <div class="relative aspect-[4/3] sm:aspect-video bg-black flex items-center justify-center overflow-hidden">
                                <video id="pubCamVideo" autoplay playsinline muted class="w-full h-full object-cover"></video>
                                <div class="absolute top-2.5 right-2.5 inline-flex items-center p-1 rounded-full bg-slate-950/75 border border-white/15 backdrop-blur-md shadow-sm" role="group" aria-label="Pilih arah lensa">
                                    <button id="btnCamDepan" type="button" onclick="setLiveCameraFacing('user')" class="px-3 py-1 rounded-full text-[11px] font-bold transition bg-white text-slate-900 shadow-sm">Depan</button>
                                    <button id="btnCamBelakang" type="button" onclick="setLiveCameraFacing('environment')" class="px-3 py-1 rounded-full text-[11px] font-semibold transition text-white/85 hover:text-white">Belakang</button>
                                </div>
                            </div>
                            <div class="p-3 bg-slate-900 flex items-center justify-between gap-2.5">
                                <button type="button" onclick="stopLiveCamera(true)" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition">Batal</button>
                                <button type="button" onclick="captureLivePhoto()" class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-white font-bold text-xs sm:text-sm shadow transition active:scale-[0.98]"><span>Ambil Foto</span></button>
                            </div>
                        </div>

                        {{-- Tampilan pratinjau hasil foto kesiapan kerja --}}
                        <div id="pubFotoPreviewWrap" class="hidden rounded-2xl border border-slate-200 bg-slate-50 p-3.5">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                                <div class="w-full sm:w-28 h-44 sm:h-24 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0">
                                    <img id="pubFotoPreview" src="" alt="Pratinjau foto presensi" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-semibold">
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

                    {{-- Bagian khusus Absen Pulang mode WFA: upload foto hasil pekerjaan atau link berkas hasil kerja --}}
                    <div id="pubWfaCheckoutSection" class="hidden space-y-3 rounded-2xl border border-indigo-200/90 bg-indigo-50/40 p-4">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs sm:text-sm font-bold text-slate-800"><span id="pubWfaStepTitle">3. Bukti Hasil Pekerjaan WFA</span> <span class="text-rose-500">*</span></label>
                            <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-700 border border-indigo-200 text-[10.5px] font-bold">Pulang WFA</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">Lampirkan <strong>foto hasil pekerjaan</strong> atau cantumkan <strong>link berkas hasil kerja</strong> (boleh salah satu atau keduanya).</p>

                        <div>
                            <label for="pubWfaFotoInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Upload Foto Hasil Pekerjaan <span class="font-normal text-slate-400">(JPG, PNG, WEBP maks. 20 MB)</span></label>
                            <input id="pubWfaFotoInput" type="file" name="foto_hasil_kerja" accept="image/jpeg,image/png,image/webp" onchange="handleWfaWorkPhotoChange(this)" class="hidden">
                            <div id="pubWfaFotoDropzone" onclick="document.getElementById('pubWfaFotoInput').click()" class="rounded-xl border-2 border-dashed border-indigo-200 hover:border-indigo-400 bg-white p-3.5 sm:px-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 cursor-pointer transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs sm:text-[13px] font-semibold text-slate-800 leading-snug">Pilih foto hasil pekerjaan</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">Otomatis dikompresi agar pengiriman cepat</div>
                                    </div>
                                </div>
                                <span class="w-full sm:w-auto text-center px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-xs transition shrink-0">Pilih Foto</span>
                            </div>

                            <div id="pubWfaFotoPreviewWrap" class="hidden rounded-xl border border-slate-200 bg-white p-3">
                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <div class="w-full sm:w-20 h-32 sm:h-20 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                                        <img id="pubWfaFotoPreview" src="" alt="Pratinjau hasil pekerjaan" class="w-full h-full object-contain p-1">
                                    </div>
                                    <div class="flex-1 min-w-0 space-y-1">
                                        <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">Siap dikirim</div>
                                        <div id="pubWfaFotoName" class="font-semibold text-slate-800 text-xs leading-snug break-all">-</div>
                                        <div id="pubWfaFotoMeta" class="text-[11px] text-slate-500">-</div>
                                    </div>
                                    <div class="flex sm:flex-col gap-2 shrink-0">
                                        <button type="button" onclick="document.getElementById('pubWfaFotoInput').click()" class="flex-1 px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-indigo-700 border border-slate-200 text-xs font-semibold">Ganti</button>
                                        <button type="button" onclick="resetWfaWorkPhoto()" class="flex-1 px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 text-xs font-semibold">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="pubWfaLinkInput" class="block text-xs font-semibold text-slate-700 mb-1.5">Link Berkas Hasil Kerja <span class="font-normal text-slate-400">(Google Drive / Dokumen / Repository)</span></label>
                            <input
                                id="pubWfaLinkInput"
                                type="url"
                                name="link_hasil_kerja"
                                value="{{ old('link_hasil_kerja') }}"
                                placeholder="https://drive.google.com/..."
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"
                            >
                        </div>

                        <div id="pubWfaError" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs font-semibold text-rose-700"></div>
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

                    <div class="space-y-2">
                        <button
                            id="pubSubmitBtn"
                            type="submit"
                            class="group w-full inline-flex items-center justify-center gap-2.5 py-3.5 px-6 rounded-2xl btn-unsada text-white font-bold text-sm sm:text-base shadow-lg shadow-indigo-600/25 hover:shadow-xl hover:shadow-indigo-600/35 ring-1 ring-inset ring-white/20 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-90 disabled:cursor-not-allowed"
                        >
                            <svg id="pubSubmitIcon" class="w-5 h-5 shrink-0 transition-transform duration-200 group-hover:scale-105" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                            </svg>
                            <svg id="pubSubmitLockIcon" class="hidden w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <svg id="pubSubmitSpinner" class="hidden w-5 h-5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-85" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span id="pubSubmitLabel">Kirim Presensi</span>
                        </button>
                        <div id="pubWindowHint" class="text-center text-[11px] sm:text-xs font-medium text-slate-500 leading-snug px-2"></div>
                    </div>
                </form>

                <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="text-xs text-slate-500 leading-relaxed text-center sm:text-left">
                        <span class="font-semibold text-slate-700">Khusus karyawan internal aktif</span>
                        <span class="text-[11px] text-slate-400 ml-1">(Admin, Kepala, Staff)</span>
                    </div>

                    @auth
                        <a
                            href="{{ route(Auth::user()->isPelapor() ? 'pelapor.index' : 'dashboard') }}"
                            class="group w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-900 text-slate-800 hover:text-white border border-slate-200 hover:border-slate-900 text-xs font-bold shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 shrink-0"
                        >
                            <svg class="w-4 h-4 text-blue-600 group-hover:text-blue-300 transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                            </svg>
                            <span>Buka Dashboard SIMONTU</span>
                            <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="group w-full sm:w-auto inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-900 text-slate-800 hover:text-white border border-slate-200 hover:border-slate-900 text-xs font-bold shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-0.5 active:translate-y-0 shrink-0"
                        >
                            <svg class="w-4 h-4 text-blue-600 group-hover:text-blue-300 transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                            <span>Masuk ke Dashboard SIMONTU</span>
                            <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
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
        const ATTENDANCE_WINDOWS = {
            masuk:  { mulai: '{{ $masukWin["mulai"] }}',  selesai: '{{ $masukWin["selesai"] }}' },
            pulang: { mulai: '{{ $pulangWin["mulai"] }}', selesai: '{{ $pulangWin["selesai"] }}' }
        };
        const LOOKUP_PEGAWAI_URL = @json(route('presensi.publik.lookup'));
        const HAS_CAMPUS_IP_CONFIG = @json((bool) $hasCampusIpConfig);
        const IS_CAMPUS_NETWORK = @json((bool) $isCampusNetwork);
        const HAS_SPECIAL_WFA_SCHEDULE = @json(!empty($todaySpecialSchedule));
        let isSubmittingForm = false;
        let currentWindowAllowed = true;
        let isProcessingPhoto = false;
        let lookedUpTodayMode = null;

        // Mengambil waktu WIB saat ini dalam format HH:MM untuk memvalidasi jendela presensi
        function getCurrentWibHm() {
            const parts = new Intl.DateTimeFormat('en-GB', {
                hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Jakarta'
            }).formatToParts(new Date());
            const hh = parts.find((p) => p.type === 'hour')?.value || '00';
            const mm = parts.find((p) => p.type === 'minute')?.value || '00';
            return `${hh}:${mm}`;
        }

        // Memperbarui status dan label tombol presensi (Belum Tersedia, Kirim Presensi, atau Absensi Terlewat)
        function updateAttendanceWindowState() {
            if (isSubmittingForm) return;
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            const cfg = ATTENDANCE_WINDOWS[aksi] || ATTENDANCE_WINDOWS.masuk;
            const nowHm = getCurrentWibHm();
            const btn = document.getElementById('pubSubmitBtn');
            const icon = document.getElementById('pubSubmitIcon');
            const lockIcon = document.getElementById('pubSubmitLockIcon');
            const label = document.getElementById('pubSubmitLabel');
            const hint = document.getElementById('pubWindowHint');
            if (!btn || !label) return;

            const jenisTeks = aksi === 'pulang' ? 'Absen Pulang' : 'Absen Masuk';
            btn.classList.remove(
                'btn-unsada', 'bg-slate-400', 'bg-rose-600',
                'shadow-indigo-600/25', 'hover:shadow-indigo-600/35',
                'shadow-slate-400/20', 'shadow-rose-600/20'
            );

            if (nowHm < cfg.mulai) {
                currentWindowAllowed = false;
                btn.disabled = true;
                btn.classList.add('bg-slate-400', 'shadow-slate-400/20');
                if (icon) icon.classList.add('hidden');
                if (lockIcon) lockIcon.classList.remove('hidden');
                label.textContent = 'Belum Tersedia';
                if (hint) {
                    hint.textContent = `${jenisTeks} dibuka pukul ${cfg.mulai} – ${cfg.selesai} WIB`;
                    hint.className = 'text-center text-[11px] sm:text-xs font-medium text-slate-500 leading-snug px-2';
                }
            } else if (nowHm > cfg.selesai) {
                currentWindowAllowed = false;
                btn.disabled = true;
                btn.classList.add('bg-rose-600', 'shadow-rose-600/20');
                if (icon) icon.classList.add('hidden');
                if (lockIcon) lockIcon.classList.remove('hidden');
                label.textContent = 'Absensi Terlewat';
                if (hint) {
                    hint.textContent = `Batas waktu ${jenisTeks} telah berakhir pukul ${cfg.selesai} WIB`;
                    hint.className = 'text-center text-[11px] sm:text-xs font-semibold text-rose-600 leading-snug px-2';
                }
            } else {
                currentWindowAllowed = true;
                btn.disabled = isProcessingPhoto;
                btn.classList.add('btn-unsada', 'shadow-indigo-600/25', 'hover:shadow-indigo-600/35');
                if (icon) icon.classList.remove('hidden');
                if (lockIcon) lockIcon.classList.add('hidden');
                label.textContent = 'Kirim Presensi';
                if (hint) {
                    hint.textContent = `${jenisTeks} aktif hingga pukul ${cfg.selesai} WIB`;
                    hint.className = 'text-center text-[11px] sm:text-xs font-medium text-emerald-700 leading-snug px-2';
                }
            }
        }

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
            updateAttendanceWindowState();
        }
        updatePubClock();
        setInterval(updatePubClock, 1000);

        // Menentukan apakah form sedang berada dalam mode Absen Pulang WFA
        function isWfaCheckoutActive() {
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            if (aksi !== 'pulang') return false;
            if (lookedUpTodayMode) return lookedUpTodayMode === 'WFA';
            const selectedMode = document.querySelector('input[name="mode_kerja"]:checked')?.value || 'WFO';
            return selectedMode === 'WFA';
        }

        // Memeriksa apakah pilihan WFO saat ini diblokir karena berada di luar jaringan kampus
        function isWfoBlockedNow() {
            if (!HAS_CAMPUS_IP_CONFIG || IS_CAMPUS_NETWORK || HAS_SPECIAL_WFA_SCHEDULE) return false;
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            if (aksi === 'masuk') {
                const selectedMode = document.querySelector('input[name="mode_kerja"]:checked')?.value || 'WFO';
                return selectedMode === 'WFO';
            }
            return lookedUpTodayMode === 'WFO';
        }

        // Memperbarui penomoran langkah (1-4 saat Masuk, 1-3 saat Pulang), label foto, dan peringatan blokir WFO
        function syncPresensiModeSections() {
            const aksi = document.querySelector('input[name="aksi"]:checked')?.value || 'masuk';
            const modeBox = document.getElementById('pubModeKerjaBox');
            const camSec = document.getElementById('pubCamSection');
            const wfaSec = document.getElementById('pubWfaCheckoutSection');
            const wfoHint = document.getElementById('pubWfoBlockedHint');
            const camTitle = document.getElementById('pubCamStepTitle');
            const camHelper = document.getElementById('pubCamHelperText');
            const wfaTitle = document.getElementById('pubWfaStepTitle');

            const isPulang = aksi === 'pulang';
            if (modeBox) modeBox.classList.toggle('hidden', isPulang);

            if (camTitle) {
                camTitle.textContent = isPulang
                    ? '3. Foto Kesiapan Absen Pulang'
                    : '4. Foto Kesiapan untuk Kerja';
            }
            if (camHelper) {
                camHelper.textContent = isPulang
                    ? 'Ambil foto kesiapan absen pulang menggunakan kamera perangkat Anda.'
                    : 'Ambil foto kesiapan untuk kerja menggunakan kamera perangkat Anda.';
            }
            if (wfaTitle) {
                wfaTitle.textContent = '3. Bukti Hasil Pekerjaan WFA';
            }

            const useWfaProof = isWfaCheckoutActive();
            if (camSec) camSec.classList.toggle('hidden', useWfaProof);
            if (wfaSec) wfaSec.classList.toggle('hidden', !useWfaProof);
            if (useWfaProof) stopLiveCamera(false);

            const blocked = isWfoBlockedNow();
            if (wfoHint) wfoHint.classList.toggle('hidden', !(!isPulang && blocked));

            updateAttendanceWindowState();
        }

        function handleModeKerjaChange() {
            syncPresensiModeSections();
        }

        function toggleModeKerjaBox() {
            syncPresensiModeSections();
        }

        // Mengambil data Nama Lengkap dan Unit Kerja otomatis berdasarkan NIDN/NIP saat Enter atau klik Cari
        async function lookupPegawaiByNidn() {
            const nidnInput = document.getElementById('pubNidn');
            const namaInput = document.getElementById('pubNama');
            const unitInput = document.getElementById('pubUnitKerja');
            const statusEl  = document.getElementById('pubLookupStatus');
            const btn       = document.getElementById('pubLookupBtn');
            const nidn      = (nidnInput?.value || '').trim();

            if (!nidn) {
                if (namaInput) namaInput.value = '';
                if (unitInput) unitInput.value = '';
                lookedUpTodayMode = null;
                if (statusEl) {
                    statusEl.textContent = 'Masukkan NIDN atau NIP terlebih dahulu lalu tekan Enter.';
                    statusEl.className = 'mt-1.5 text-xs font-medium text-amber-700 leading-snug';
                }
                syncPresensiModeSections();
                return;
            }

            const btnLbl = document.getElementById('pubLookupBtnLabel'); if (btn) btn.disabled = true; if (btnLbl) btnLbl.textContent = 'Mencari...';
            if (statusEl) {
                statusEl.textContent = 'Mencari data pegawai...';
                statusEl.className = 'mt-1.5 text-xs font-medium text-slate-500 leading-snug';
            }

            try {
                const res = await fetch(`${LOOKUP_PEGAWAI_URL}?nidn=${encodeURIComponent(nidn)}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const json = await res.json();
                if (!res.ok || !json.found) {
                    if (namaInput) namaInput.value = '';
                    if (unitInput) unitInput.value = '';
                    lookedUpTodayMode = null;
                    if (statusEl) {
                        statusEl.textContent = json.message || 'NIDN/NIP tidak ditemukan.';
                        statusEl.className = 'mt-1.5 text-xs font-semibold text-rose-600 leading-snug';
                    }
                } else {
                    if (namaInput) namaInput.value = json.nama || '';
                    if (unitInput) unitInput.value = json.unit_kerja || '';
                    lookedUpTodayMode = json.today?.mode_kerja || null;
                    let note = `Data ditemukan: ${json.nama}`;
                    if (json.today?.has_checkin && !json.today?.has_checkout) {
                        note += ` (Masuk ${json.today.jam_masuk} WIB, Mode ${json.today.mode_kerja})`;
                    } else if (json.today?.has_checkout) {
                        note += ` (Sudah absen pulang ${json.today.jam_pulang} WIB)`;
                    }
                    if (statusEl) {
                        statusEl.textContent = note;
                        statusEl.className = 'mt-1.5 text-xs font-semibold text-emerald-700 leading-snug';
                    }
                }
            } catch (err) {
                if (statusEl) {
                    statusEl.textContent = 'Gagal memeriksa data pegawai. Periksa koneksi internet Anda.';
                    statusEl.className = 'mt-1.5 text-xs font-semibold text-rose-600 leading-snug';
                }
            } finally {
                const btnLblEnd = document.getElementById('pubLookupBtnLabel'); if (btn) btn.disabled = false; if (btnLblEnd) btnLblEnd.textContent = 'Cari';
                syncPresensiModeSections();
            }
        }

        document.getElementById('pubNidn')?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                lookupPegawaiByNidn();
            }
        });
        document.getElementById('pubNidn')?.addEventListener('input', () => {
            const namaInput = document.getElementById('pubNama');
            const unitInput = document.getElementById('pubUnitKerja');
            if (namaInput) namaInput.value = '';
            if (unitInput) unitInput.value = '';
            lookedUpTodayMode = null;
            document.getElementById('pubLookupStatus')?.classList.add('hidden');
            syncPresensiModeSections();
        });

        // Mengompresi foto hasil pekerjaan WFA agar aman dari batas upload server
        async function handleWfaWorkPhotoChange(input) {
            const rawFile = input.files?.[0];
            const dz = document.getElementById('pubWfaFotoDropzone');
            const wrap = document.getElementById('pubWfaFotoPreviewWrap');
            const imgEl = document.getElementById('pubWfaFotoPreview');
            const nameEl = document.getElementById('pubWfaFotoName');
            const metaEl = document.getElementById('pubWfaFotoMeta');
            const errEl = document.getElementById('pubWfaError');
            errEl?.classList.add('hidden');

            if (!rawFile) {
                wrap?.classList.add('hidden');
                dz?.classList.remove('hidden');
                return;
            }
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(rawFile.type)) {
                input.value = '';
                errEl.textContent = 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.';
                errEl.classList.remove('hidden');
                return;
            }
            if (rawFile.size > 20 * 1024 * 1024) {
                input.value = '';
                errEl.textContent = 'Ukuran foto hasil pekerjaan melebihi 20 MB.';
                errEl.classList.remove('hidden');
                return;
            }

            isProcessingPhoto = true;
            updateAttendanceWindowState();
            if (nameEl) nameEl.textContent = rawFile.name;
            if (metaEl) metaEl.textContent = 'Mengoptimalkan ukuran foto...';
            dz?.classList.add('hidden');
            wrap?.classList.remove('hidden');

            try {
                let finalFile = rawFile;
                if (rawFile.size > 700 * 1024) {
                    const objUrl = URL.createObjectURL(rawFile);
                    const loaded = await new Promise((resolve, reject) => {
                        const im = new Image();
                        im.onload = () => resolve(im);
                        im.onerror = () => reject(new Error('Gagal memuat gambar'));
                        im.src = objUrl;
                    });
                    URL.revokeObjectURL(objUrl);

                    const dimSteps = [1600, 1280, 960, 720];
                    const qSteps = [0.82, 0.68, 0.54, 0.42];
                    let bestBlob = null;
                    for (const maxDim of dimSteps) {
                        const ratio = Math.min(1, maxDim / Math.max(loaded.naturalWidth || 1, loaded.naturalHeight || 1));
                        const w = Math.max(1, Math.round((loaded.naturalWidth || 1) * ratio));
                        const h = Math.max(1, Math.round((loaded.naturalHeight || 1) * ratio));
                        const c = document.createElement('canvas');
                        c.width = w;
                        c.height = h;
                        const ctx = c.getContext('2d');
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, w, h);
                        ctx.drawImage(loaded, 0, 0, w, h);
                        for (const q of qSteps) {
                            const blob = await new Promise((r) => c.toBlob(r, 'image/jpeg', q));
                            if (!blob) continue;
                            if (!bestBlob || blob.size < bestBlob.size) bestBlob = blob;
                            if (blob.size <= 700 * 1024) break;
                        }
                        if (bestBlob && bestBlob.size <= 700 * 1024) break;
                    }
                    if (bestBlob && bestBlob.size < rawFile.size) {
                        const baseName = rawFile.name.replace(/\.[^.]+$/, '') || 'hasil-kerja';
                        finalFile = new File([bestBlob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
                        const dt = new DataTransfer();
                        dt.items.add(finalFile);
                        input.files = dt.files;
                    }
                }

                const reader = new FileReader();
                reader.onload = (ev) => {
                    if (imgEl) imgEl.src = ev.target.result;
                    if (nameEl) nameEl.textContent = finalFile.name;
                    if (metaEl) {
                        metaEl.textContent = finalFile.size < rawFile.size
                            ? `${formatPubSize(finalFile.size)} (dikompresi dari ${formatPubSize(rawFile.size)})`
                            : formatPubSize(finalFile.size);
                    }
                };
                reader.readAsDataURL(finalFile);
            } catch (e) {
                input.value = '';
                wrap?.classList.add('hidden');
                dz?.classList.remove('hidden');
                errEl.textContent = 'Gagal memproses foto. Coba pilih file lain.';
                errEl.classList.remove('hidden');
            } finally {
                isProcessingPhoto = false;
                updateAttendanceWindowState();
            }
        }

        function resetWfaWorkPhoto() {
            const input = document.getElementById('pubWfaFotoInput');
            if (input) input.value = '';
            document.getElementById('pubWfaFotoPreviewWrap')?.classList.add('hidden');
            document.getElementById('pubWfaFotoDropzone')?.classList.remove('hidden');
            document.getElementById('pubWfaError')?.classList.add('hidden');
        }

        syncPresensiModeSections();

        let activeStream = null;
        let currentFacingMode = 'user';
        let pubPreviewUrl = null;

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
            updateAttendanceWindowState();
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
                updateAttendanceWindowState();
            };
            img.onerror = () => {
                URL.revokeObjectURL(objUrl);
                setCapturedFile(rawFile);
                isProcessingPhoto = false;
                updateAttendanceWindowState();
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
            const namaInput = document.getElementById('pubNama');
            const statusEl  = document.getElementById('pubLookupStatus');
            const input     = document.getElementById('pubFotoInput');
            const errEl     = document.getElementById('pubFotoError');
            const wfaFoto   = document.getElementById('pubWfaFotoInput');
            const wfaLink   = document.getElementById('pubWfaLinkInput');
            const wfaErrEl  = document.getElementById('pubWfaError');

            if (isProcessingPhoto || !currentWindowAllowed) {
                e.preventDefault();
                return;
            }
            if (!(namaInput?.value || '').trim()) {
                e.preventDefault();
                if (statusEl) {
                    statusEl.textContent = 'Ketik NIDN/NIP lalu tekan Enter atau tombol Cari agar Nama Lengkap & Unit Kerja terisi otomatis.';
                    statusEl.className = 'mt-1.5 text-xs font-semibold text-rose-600 leading-snug';
                }
                document.getElementById('pubNidn')?.focus();
                return;
            }
            if (isWfoBlockedNow()) {
                e.preventDefault();
                const hint = document.getElementById('pubWfoBlockedHint');
                if (hint) {
                    hint.classList.remove('hidden');
                    hint.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                return;
            }
            if (isWfaCheckoutActive()) {
                const hasFoto = wfaFoto?.files && wfaFoto.files.length > 0;
                const hasLink = (wfaLink?.value || '').trim() !== '';
                if (!hasFoto && !hasLink) {
                    e.preventDefault();
                    if (wfaErrEl) {
                        wfaErrEl.textContent = 'Lampirkan foto hasil pekerjaan atau isi link berkas hasil kerja terlebih dahulu.';
                        wfaErrEl.classList.remove('hidden');
                        wfaErrEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
            } else if (!input.files || !input.files.length) {
                e.preventDefault();
                errEl.textContent = 'Silakan ambil Foto Kesiapan untuk Kerja menggunakan kamera terlebih dahulu.';
                errEl.classList.remove('hidden');
                document.getElementById('pubCamIdle')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            const btn = document.getElementById('pubSubmitBtn');
            const icon = document.getElementById('pubSubmitIcon');
            const spinner = document.getElementById('pubSubmitSpinner');
            const label = document.getElementById('pubSubmitLabel');
            isSubmittingForm = true;
            if (btn) btn.disabled = true;
            if (icon) icon.classList.add('hidden');
            if (spinner) spinner.classList.remove('hidden');
            if (label) label.textContent = 'Mengirim Presensi...';
        });
    </script>
</body>
</html>