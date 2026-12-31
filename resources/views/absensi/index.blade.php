{{-- Halaman Absensi Karyawan untuk presensi harian WFO/WFA, pengajuan izin, manajemen hari libur, pengaturan jadwal, dan rekap --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Absensi Karyawan')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Menyiapkan konfigurasi hari kerja aktif
    $workingDays = $setting->workingDaysArray();
    // Menyiapkan batas waktu atau format jam presensi
    $batasTepat  = $setting->batasTepatWaktuLabel();
    // Menyiapkan daftar bulan atau periode tampilan
    $bulanNames  = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April',
        '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus',
        '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
    ];
    [$bY, $bM] = explode('-', $bulan);
    // Menyiapkan daftar bulan atau periode tampilan
    $bulanLabel = ($bulanNames[$bM] ?? $bM) . ' ' . $bY;
    // Menyiapkan variabel $tanggalLabel untuk kebutuhan tampilan
    $tanggalLabel = \Carbon\Carbon::createFromFormat('Y-m-d', $tanggal)->translatedFormat('d F Y');
    // Menyiapkan variabel $userJabatan untuk kebutuhan tampilan
    $userJabatan = trim((string) ($user->karyawan?->jabatan ?: 'Staf Unit Kerja'));
    // Menyiapkan variabel $userSatker untuk kebutuhan tampilan
    $userSatker  = trim((string) ($user->roleUser?->satker?->nama_satker ?? ''));
    // Menyiapkan variabel $showSatkerSeparately untuk kebutuhan tampilan
    $showSatkerSeparately = $userSatker !== '' && !str_contains(mb_strtolower($userJabatan), mb_strtolower($userSatker));
@endphp

<div class="space-y-5 pb-20 md:pb-6">
    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
    @if($canViewRecap)
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-2.5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:inline-flex items-center gap-1.5">
                <a
                    href="{{ route('absensi.index', ['tab' => 'saya', 'bulan' => $bulan]) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition {{ $tab === 'saya' ? 'bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Absensi Saya</span>
                </a>

                <a
                    href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'tanggal' => $today]) }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold transition {{ $tab === 'rekap' ? 'bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100' }}"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>{{ $user->isAdmin() ? 'Rekap Karyawan' : 'Rekap Unit' }}</span>
                </a>
            </div>

            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($user->isAdmin())
                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="pt-2 border-t border-slate-100 sm:pt-0 sm:border-t-0 grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2">
                    <button
                        type="button"
                        id="btnCopyPresensiLink"
                        onclick="copyPresensiPublikLink('{{ $presensiPublikUrl }}')"
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                        <span id="copyPresensiLinkText">Salin Link Presensi</span>
                    </button>
                    <button
                        type="button"
                        onclick="openHariLiburModal()"
                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-xs font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Libur dan WFA ({{ $holidays->count() }})</span>
                    </button>
                    <button
                        type="button"
                        onclick="openSettingJadwalModal()"
                        class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 text-xs font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                        </svg>
                        <span>Atur Jadwal ({{ $setting->jam_masuk }} – {{ $setting->jam_pulang }} WIB)</span>
                    </button>
                </div>
            @endif
        </div>
    @endif

    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
    @if($tab === 'saya')
        <div class="bg-gradient-to-br from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] rounded-2xl p-4 sm:p-5 md:p-6 text-white shadow-lg">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="space-y-2.5 min-w-0">
                    <div class="grid grid-cols-2 sm:flex sm:flex-wrap sm:items-center gap-2">
                        <span class="inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-white/15 border border-white/15 text-[11px] font-semibold leading-snug text-center sm:text-left">
                            <span>Masuk {{ $setting->jam_masuk }} WIB</span>
                        </span>
                        <span class="inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-white/15 border border-white/15 text-[11px] font-semibold text-blue-50 leading-snug text-center sm:text-left">
                            <span>Pulang {{ $setting->jam_pulang }} WIB</span>
                        </span>
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($setting->toleransi_menit > 0)
                            <span class="inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-white/10 border border-white/15 text-[11px] font-medium text-blue-100 leading-snug text-center sm:text-left">
                                Toleransi {{ $setting->toleransi_menit }} menit
                            </span>
                        @endif
                        <span class="{{ $setting->toleransi_menit > 0 ? '' : 'col-span-2 sm:col-span-1' }} inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-white/10 border border-white/15 text-[11px] font-medium text-blue-100 leading-snug text-center sm:text-left">
                            {{ $setting->workingDaysLabel() }}
                        </span>
                        {{-- Status jaringan kampus tampil penuh 1 baris di mobile agar simetris --}}
                        @if($hasCampusIpConfig)
                            @if($isCampusNetwork)
                                <span class="col-span-2 sm:col-span-1 inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-emerald-400/20 border border-emerald-300/40 text-[11px] font-semibold text-emerald-100 leading-snug break-words text-center sm:text-left">
                                    Jaringan Kampus ({{ $clientIp ?: '-' }})
                                </span>
                            @else
                                <span class="col-span-2 sm:col-span-1 inline-flex items-center justify-center sm:justify-start px-3 py-1.5 sm:py-1 rounded-xl sm:rounded-full bg-amber-400/20 border border-amber-300/40 text-[11px] font-semibold text-amber-100 leading-snug break-words text-center sm:text-left">
                                    Di Luar Jaringan Kampus ({{ $clientIp ?: '-' }})
                                </span>
                            @endif
                        @endif
                    </div>

                    <div>
                        <h2 class="text-xl sm:text-2xl font-display font-extrabold tracking-tight leading-snug">{{ $user->nama }}</h2>
                        <div class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-blue-100">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-white/15 font-mono text-[11px] font-semibold text-white">
                                NIP {{ $user->karyawan?->nip ?: 'Belum diisi' }}
                            </span>
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if($showSatkerSeparately)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-md bg-white/20 text-[11px] font-semibold text-white">
                                    {{ $userSatker }}
                                </span>
                            @endif
                            <span class="text-white/90 font-medium">{{ $userJabatan }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/15 backdrop-blur-sm border border-white/20 rounded-2xl px-4 py-3 flex items-center justify-between md:block md:text-right shrink-0 md:min-w-[210px]">
                    <div id="absensiLiveDate" class="text-[11px] sm:text-xs text-blue-100 font-medium">Memuat...</div>
                    <div id="absensiLiveClock" class="text-lg sm:text-2xl font-display font-extrabold tabular-nums tracking-tight md:mt-0.5 whitespace-nowrap">--:--:-- WIB</div>
                </div>
            </div>

            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($todayHoliday)
                <div class="mt-3 rounded-xl bg-amber-400/20 border border-amber-300/40 px-3.5 py-2.5 text-xs text-amber-50 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2.5">
                    <span class="inline-flex items-center self-start sm:self-auto px-2.5 py-0.5 rounded-md bg-amber-300/25 border border-amber-200/40 font-bold text-amber-100 whitespace-nowrap shrink-0">Hari Libur</span>
                    <span class="leading-relaxed">{{ $todayHoliday->keterangan }} (tidak wajib absen dan tidak dihitung Alpa).</span>
                </div>
            @elseif(!empty($todaySpecialSchedule))
                <div class="mt-3 rounded-xl bg-sky-400/20 border border-sky-200/40 px-3.5 py-2.5 text-xs text-sky-50 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2.5">
                    <span class="inline-flex items-center self-start sm:self-auto px-2.5 py-0.5 rounded-md bg-white/20 border border-white/25 font-bold text-white whitespace-nowrap shrink-0">Jadwal WFA Admin</span>
                    <span class="leading-relaxed">{{ $todaySpecialSchedule->keterangan }} (presensi di luar jaringan kampus diizinkan sesuai jadwal hari ini).</span>
                </div>
            @endif

            <div class="mt-4 pt-4 border-t border-white/15">
                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if(!$todayAbsensi)
                    {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                    <form action="{{ route('absensi.checkin') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        @csrf
                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-semibold text-blue-100 mb-1">Mode Kerja</label>
                            <input type="hidden" name="mode_kerja" value="{{ !empty($todaySpecialSchedule) ? 'WFA' : 'WFO' }}">
                            <div class="w-full rounded-xl bg-white/15 border border-white/25 text-white px-3.5 py-2.5 text-xs font-semibold flex items-center justify-between gap-2 cursor-not-allowed select-none" title="Mode kerja ditentukan otomatis dari jadwal Admin">
                                <span class="whitespace-nowrap">{{ !empty($todaySpecialSchedule) ? 'WFA (Jadwal Admin)' : 'WFO (Kampus)' }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-white/15 text-[10px] font-medium text-blue-100 whitespace-nowrap shrink-0">Otomatis</span>
                            </div>
                        </div>
                        <div class="md:col-span-4">
                            <label class="block text-[11px] font-semibold text-blue-100 mb-1">Catatan Kehadiran</label>
                            <input
                                type="text"
                                name="keterangan"
                                placeholder="Opsional (mis. Dinas Luar)"
                                class="w-full rounded-xl bg-white/95 text-slate-800 placeholder-slate-400 px-3.5 py-2.5 text-xs outline-none focus:ring-2 focus:ring-white/60"
                            >
                        </div>
                        <div class="md:col-span-4">
                            <label for="checkinFotoInput" class="block text-[11px] font-semibold text-blue-100 mb-1">Foto Bukti (Opsional, maks. 20 MB)</label>
                            <input
                                id="checkinFotoInput"
                                type="file"
                                name="foto_bukti"
                                accept="image/jpeg,image/png,image/webp"
                                onchange="handleCheckinFotoChange(this)"
                                class="hidden"
                            >
                            <button
                                id="checkinFotoTrigger"
                                type="button"
                                onclick="document.getElementById('checkinFotoInput').click()"
                                class="w-full inline-flex items-center justify-between gap-2 rounded-xl bg-white/95 hover:bg-white text-slate-700 px-3 py-2.5 text-xs font-semibold transition"
                            >
                                <span class="inline-flex items-center gap-2 leading-snug break-words">
                                    <svg class="w-4 h-4 text-[#1b3b6f] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                    <span id="checkinFotoBtnText" class="leading-snug break-words">Pilih Foto Bukti</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] text-[10px] font-bold shrink-0">Unggah</span>
                            </button>
                        </div>
                        {{-- Baris tombol aksi proporsional di mobile maupun desktop --}}
                        <div class="md:col-span-12 grid grid-cols-2 md:flex md:items-center md:justify-end gap-2.5 pt-1">
                            <button
                                id="dashCheckinBtn"
                                type="submit"
                                class="md:min-w-[180px] inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition active:scale-[0.98] disabled:opacity-90 disabled:cursor-not-allowed whitespace-nowrap"
                            >
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span id="dashCheckinLabel">Kirim Presensi</span>
                            </button>
                            <button
                                type="button"
                                onclick="openIzinModal()"
                                class="md:min-w-[150px] inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold text-xs transition active:scale-[0.98] whitespace-nowrap"
                            >
                                <span>Izin atau Sakit</span>
                            </button>
                        </div>
                        <div id="checkinFotoPreviewWrap" class="hidden md:col-span-12 rounded-xl bg-white/95 text-slate-800 p-3 border border-white/60">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <button type="button" onclick="openAbsensiLightbox(document.getElementById('checkinFotoPreview').src)" class="relative w-full sm:w-20 h-32 sm:h-20 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                                    <img id="checkinFotoPreview" src="" alt="Pratinjau foto absen" class="w-full h-full object-contain p-1">
                                    <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/70 text-white text-[9px]">Perbesar</span>
                                </button>
                                <div class="flex-1 min-w-0 space-y-1">
                                    <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Foto siap dilampirkan
                                    </div>
                                    <div id="checkinFotoName" class="font-semibold text-slate-800 text-xs leading-snug break-all">-</div>
                                    <div id="checkinFotoMeta" class="text-[10.5px] text-slate-500">-</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <button type="button" onclick="document.getElementById('checkinFotoInput').click()" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 text-blue-700 font-semibold text-[11px]">Ganti</button>
                                    <button type="button" onclick="clearCheckinFoto()" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-rose-50 text-rose-600 font-semibold text-[11px]">Hapus</button>
                                </div>
                            </div>
                        </div>
                        <div id="checkinFotoError" class="hidden md:col-span-12 rounded-xl bg-rose-500/90 text-white px-3.5 py-2 text-[11px] font-semibold"></div>
                    </form>
                @elseif(in_array($todayAbsensi->status, ['Hadir', 'Terlambat']) && !$todayAbsensi->jam_pulang)
                    @php
                        $isTodayWfa = strtoupper((string) ($todayAbsensi->mode_kerja ?? 'WFO')) === 'WFA';
                    @endphp
                    {{-- Formulir pengiriman data pulang ke server (mendukung bukti hasil kerja untuk WFA) --}}
                    <form action="{{ route('absensi.checkout') }}" method="POST" enctype="multipart/form-data" class="space-y-3 bg-white/15 border border-white/20 rounded-xl p-3.5 sm:p-4">
                        @csrf
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2.5 text-xs">
                                <span class="px-3 py-1 rounded-full font-bold {{ $todayAbsensi->status === 'Hadir' ? 'bg-emerald-400/25 text-emerald-100 border border-emerald-300/40' : 'bg-amber-400/25 text-amber-100 border border-amber-300/40' }}">
                                    {{ $todayAbsensi->status }}
                                </span>
                                @if($todayAbsensi->label_lokasi_kerja !== '-')
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 border border-white/25 text-white text-[11px] font-semibold">
                                        {{ $todayAbsensi->label_lokasi_kerja }}
                                    </span>
                                @endif
                                <span>Masuk: <strong class="tabular-nums">{{ substr($todayAbsensi->jam_masuk, 0, 5) }} WIB</strong></span>
                                @if($todayAbsensi->keterangan)
                                    <span class="text-blue-100">Catatan: {{ $todayAbsensi->keterangan }}</span>
                                @endif
                            </div>

                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 shrink-0">
                                <input
                                    type="text"
                                    name="catatan_pulang"
                                    placeholder="{{ $isEarlyCheckout ? 'Alasan pulang awal (opsional)' : 'Catatan pulang (opsional)' }}"
                                    class="rounded-xl bg-white/95 text-slate-800 placeholder-slate-400 px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-white/60 sm:w-56"
                                >
                                <button
                                    id="dashCheckoutBtn"
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-white font-bold text-xs shadow-md transition active:scale-[0.98] disabled:opacity-90 disabled:cursor-not-allowed whitespace-nowrap"
                                >
                                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    <span id="dashCheckoutLabel">Kirim Presensi</span>
                                </button>
                            </div>
                        </div>

                        @if($isTodayWfa)
                            <div class="pt-3 border-t border-white/20 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-semibold text-blue-100 mb-1">Foto Hasil Pekerjaan WFA (JPG/PNG/WEBP)</label>
                                    <input type="file" name="foto_hasil_kerja" accept="image/jpeg,image/png,image/webp" class="w-full rounded-xl bg-white/95 text-slate-700 px-3 py-2 text-xs file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#eef3fa] file:text-[#1b3b6f] file:font-semibold">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-blue-100 mb-1">Atau Link Berkas Hasil Kerja WFA</label>
                                    <input type="url" name="link_hasil_kerja" value="{{ old('link_hasil_kerja') }}" placeholder="https://drive.google.com/..." class="w-full rounded-xl bg-white/95 text-slate-800 placeholder-slate-400 px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-white/60">
                                </div>
                            </div>
                        @endif
                    </form>
                @else
                    <div class="bg-white/15 border border-white/20 rounded-xl p-3.5 sm:p-4 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2 min-w-0">
                                <span class="px-3 py-1 rounded-full bg-white/20 border border-white/20 text-white font-bold text-xs">{{ $todayAbsensi->status }}</span>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($todayAbsensi->label_lokasi_kerja !== '-')
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/15 border border-white/20 text-blue-50 text-[11px] font-semibold">{{ $todayAbsensi->label_lokasi_kerja }}</span>
                                @endif
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-[11px] text-emerald-100 font-semibold shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                <span>Selesai</span>
                            </span>
                        </div>

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($todayAbsensi->jam_masuk || $todayAbsensi->jam_pulang)
                            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                            <div class="grid grid-cols-3 gap-2">
                                <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                                    <div class="text-[10px] text-blue-100 uppercase tracking-wide">Masuk</div>
                                    <div class="text-xs sm:text-sm font-bold text-white tabular-nums mt-0.5">{{ $todayAbsensi->jam_masuk ? substr($todayAbsensi->jam_masuk, 0, 5) . ' WIB' : '-' }}</div>
                                </div>
                                <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                                    <div class="text-[10px] text-blue-100 uppercase tracking-wide">Pulang</div>
                                    <div class="text-xs sm:text-sm font-bold text-white tabular-nums mt-0.5">{{ $todayAbsensi->jam_pulang ? substr($todayAbsensi->jam_pulang, 0, 5) . ' WIB' : '-' }}</div>
                                </div>
                                <div class="rounded-xl bg-white/10 border border-white/15 px-3 py-2">
                                    <div class="text-[10px] text-blue-100 uppercase tracking-wide">Durasi</div>
                                    <div class="text-xs sm:text-sm font-bold text-white tabular-nums mt-0.5">{{ ($todayAbsensi->jam_masuk && $todayAbsensi->jam_pulang) ? $todayAbsensi->durasi_kerja : '-' }}</div>
                                </div>
                            </div>
                        @elseif($todayAbsensi->keterangan)
                            <div class="text-xs text-blue-50 bg-white/10 rounded-xl px-3 py-2">{{ $todayAbsensi->keterangan }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="space-y-3">
            <div class="flex items-center justify-between gap-2 px-1">
                <span class="text-xs font-bold text-slate-700">Ringkasan Kehadiran</span>
                <button
                    type="button"
                    data-abs-collapse-btn="abs_my_kpi"
                    onclick="toggleAbsBlock('abs_my_kpi')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-abs-collapse-label>Sembunyikan</span>
                    <svg data-abs-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div data-abs-collapse-body="abs_my_kpi" class="grid grid-cols-6 md:grid-cols-5 gap-2.5 sm:gap-3">
            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
            @foreach([
                ['key' => 'Hadir',     'val' => $myRekap['hadir'],     'color' => 'text-emerald-600', 'ring' => 'border-emerald-400 ring-2 ring-emerald-100', 'span' => 'col-span-3 md:col-span-1'],
                ['key' => 'Terlambat', 'val' => $myRekap['terlambat'], 'color' => 'text-amber-600',   'ring' => 'border-amber-400 ring-2 ring-amber-100',     'span' => 'col-span-3 md:col-span-1'],
                ['key' => 'Izin',      'val' => $myRekap['izin'],      'color' => 'text-sky-600',     'ring' => 'border-sky-400 ring-2 ring-sky-100',         'span' => 'col-span-2 md:col-span-1'],
                ['key' => 'Sakit',     'val' => $myRekap['sakit'],     'color' => 'text-rose-600',    'ring' => 'border-rose-400 ring-2 ring-rose-100',       'span' => 'col-span-2 md:col-span-1'],
                ['key' => 'Alpa',      'val' => $myRekap['alpa'],      'color' => 'text-slate-700',   'ring' => 'border-slate-500 ring-2 ring-slate-200',     'span' => 'col-span-2 md:col-span-1'],
            ] as $kpi)
                <a href="{{ route('absensi.index', ['tab' => 'saya', 'bulan' => $bulan, 'status' => $statusFilter === $kpi['key'] ? '' : $kpi['key']]) }}"
                   class="{{ $kpi['span'] }} bg-white rounded-2xl border {{ $statusFilter === $kpi['key'] ? $kpi['ring'] : 'border-slate-200/70 hover:border-slate-300' }} shadow-sm p-3 sm:p-4 transition">
                    <div class="text-xs font-medium text-slate-500">{{ $kpi['key'] }}</div>
                    <div class="text-2xl font-extrabold {{ $kpi['color'] }} tabular-nums mt-1">{{ $kpi['val'] }}</div>
                </a>
            @endforeach
            </div>
        </div>

        <div data-abs-collapse-card="abs_my_history" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div data-abs-collapse-header="abs_my_history" class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3.5">
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Riwayat Absensi Saya</h3>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $bulanLabel }}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a
                        href="{{ route('absensi.export.pdf', ['tab' => 'saya', 'bulan' => $bulan, 'status' => $statusFilter]) }}"
                        target="_blank"
                        rel="noopener"
                        class="hidden sm:inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-[11px] font-semibold transition"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        <span>Export PDF</span>
                    </a>
                    <button
                        type="button"
                        data-abs-collapse-btn="abs_my_history"
                        onclick="toggleAbsBlock('abs_my_history')"
                        aria-expanded="true"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                    >
                        <span data-abs-collapse-label>Sembunyikan</span>
                        <svg data-abs-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div data-abs-collapse-body="abs_my_history" class="space-y-4">
                <a
                    href="{{ route('absensi.export.pdf', ['tab' => 'saya', 'bulan' => $bulan, 'status' => $statusFilter]) }}"
                    target="_blank"
                    rel="noopener"
                    class="sm:hidden w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition"
                >
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    <span>Export PDF</span>
                </a>

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form method="GET" action="{{ route('absensi.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2 text-xs bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                <input type="hidden" name="tab" value="saya">
                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:flex sm:items-center gap-2 w-full sm:w-auto">
                    <input type="month" name="bulan" value="{{ $bulan }}" class="w-full sm:w-44 rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500 min-w-0">
                    <select name="status" class="w-full sm:w-40 rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500 min-w-0">
                        <option value="">Semua Status</option>
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach(['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'] as $st)
                            <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="flex-1 sm:flex-none px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">Terapkan</button>
                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                    @if($statusFilter !== '')
                        <a href="{{ route('absensi.index', ['tab' => 'saya', 'bulan' => $bulan]) }}" class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 font-semibold">Reset</a>
                    @endif
                </div>
            </form>

            <div id="myMobileList" class="md:hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                @forelse($myAbsensis as $row)
                    {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                    @php
                        // Menentukan flag kondisi hak akses atau status tampilan
                        $isPresent = in_array($row->status, ['Hadir', 'Terlambat'], true);
                        // Menentukan kelas gaya tampilan sesuai kondisi item
                        $badgeClass = match($row->status) {
                            'Hadir'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Terlambat' => 'bg-amber-50 text-amber-700 border-amber-200',
                            'Izin'      => 'bg-sky-50 text-sky-700 border-sky-200',
                            'Sakit'     => 'bg-rose-50 text-rose-700 border-rose-200',
                            'Alpa'      => 'bg-slate-100 text-slate-700 border-slate-300',
                            default     => 'bg-slate-50 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="paginated-card rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-slate-800 text-xs tabular-nums">{{ $row->tanggal?->translatedFormat('d M Y') }}</span>
                            <div class="flex items-center gap-1.5 shrink-0">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($isPresent && $row->label_lokasi_kerja !== '-')
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ strtoupper((string) $row->mode_kerja) === 'WFH' ? 'bg-teal-50 text-teal-700 border border-teal-200' : ($row->dalam_jaringan_kampus === false ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">{{ $row->label_lokasi_kerja }}</span>
                                @endif
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $row->status }}</span>
                            </div>
                        </div>
                        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Masuk</div>
                                <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-' }}</div>
                            </div>
                            <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Pulang</div>
                                <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : ($isPresent ? 'Belum' : '-') }}</div>
                            </div>
                            <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Durasi</div>
                                <div class="text-xs font-bold text-slate-700 tabular-nums mt-0.5">{{ ($row->jam_masuk && $row->jam_pulang) ? $row->durasi_kerja : '-' }}</div>
                            </div>
                        </div>
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($row->keterangan || $row->foto_bukti_url)
                            <div class="flex items-start justify-between gap-2 pt-2 border-t border-slate-200/60 text-[11px] text-slate-600 leading-relaxed">
                                <span class="break-words">{{ $row->keterangan ?: 'Lampiran bukti' }}</span>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($row->foto_bukti_url)
                                    <button type="button" onclick="openAbsensiLightbox('{{ $row->foto_bukti_url }}')" class="text-blue-600 font-semibold shrink-0 hover:underline">Lihat Bukti</button>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400 text-xs">Belum ada data absensi pada periode ini.</div>
                @endforelse
            </div>

            {{-- Pembungkus tabel responsif agar dapat digulir horizontal pada layar kecil --}}
            <div class="hidden md:block overflow-x-auto">
                {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                <table class="w-full text-left border-collapse">
                    {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3 text-center">Masuk</th>
                            <th class="py-3 px-3 text-center">Pulang</th>
                            <th class="py-3 px-3 text-center">Durasi</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-3">Keterangan</th>
                        </tr>
                    </thead>
                    {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                    <tbody id="myTableBody" class="divide-y divide-slate-100 text-xs">
                        {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                        @forelse($myAbsensis as $row)
                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php
                                // Menentukan flag kondisi hak akses atau status tampilan
                                $isPresent = in_array($row->status, ['Hadir', 'Terlambat'], true);
                                // Menentukan kelas gaya tampilan sesuai kondisi item
                                $badgeClass = match($row->status) {
                                    'Hadir'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Terlambat' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'Izin'      => 'bg-sky-50 text-sky-700 border-sky-200',
                                    'Sakit'     => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'Alpa'      => 'bg-slate-100 text-slate-700 border-slate-300',
                                    default     => 'bg-slate-50 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="paginated-row hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3 font-semibold text-slate-700 whitespace-nowrap tabular-nums">{{ $row->tanggal?->translatedFormat('d M Y') }}</td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->jam_masuk)
                                        <span class="font-mono tabular-nums text-slate-700 font-semibold">{{ substr($row->jam_masuk, 0, 5) }}</span>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">{{ $isPresent ? 'Belum tercatat' : 'Tidak hadir' }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->jam_pulang)
                                        <span class="font-mono tabular-nums text-slate-700 font-semibold">{{ substr($row->jam_pulang, 0, 5) }}</span>
                                    @elseif($isPresent)
                                        <span class="text-[11px] text-amber-600 font-medium">Belum pulang</span>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Tidak hadir</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->jam_masuk && $row->jam_pulang)
                                        <span class="tabular-nums text-slate-700 font-medium">{{ $row->durasi_kerja }}</span>
                                    @elseif($isPresent)
                                        <span class="text-[11px] text-slate-400 italic">Menunggu pulang</span>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Tidak hadir</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $row->status }}</span>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($isPresent && $row->label_lokasi_kerja !== '-')
                                        <div class="mt-1 text-[10px] font-semibold {{ strtoupper((string) $row->mode_kerja) === 'WFH' ? 'text-teal-600' : ($row->dalam_jaringan_kampus === false ? 'text-amber-600' : 'text-blue-600') }}">{{ $row->label_lokasi_kerja }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-slate-600 max-w-md">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->keterangan)
                                        <div>{{ $row->keterangan }}</div>
                                    @else
                                        <span class="text-[11px] text-slate-400 italic">Tidak ada catatan</span>
                                    @endif
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->foto_bukti_url)
                                        <button type="button" onclick="openAbsensiLightbox('{{ $row->foto_bukti_url }}')" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-blue-600 hover:underline">Lihat Bukti</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-slate-400">Belum ada data absensi pada periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5 pt-3 border-t border-slate-100 text-xs text-slate-500">
                <div class="flex items-center justify-between sm:justify-start gap-2 flex-wrap">
                    <div id="myPaginationInfo" class="tabular-nums text-[11.5px] sm:text-xs whitespace-nowrap"></div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <label for="myPageSize" class="text-[11px] text-slate-400">Tampilkan</label>
                        <select id="myPageSize" onchange="renderPaginatedSection('my', 1)" class="rounded-lg border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] font-semibold text-slate-700 outline-none focus:border-blue-500">
                            <option value="10">10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">Semua</option>
                        </select>
                    </div>
                </div>
                <div id="myPagination" class="flex items-center justify-center sm:justify-end gap-1 flex-wrap"></div>
            </div>
            </div>
        </div>
    @endif

    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
    @if($canViewRecap && $tab === 'rekap')
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-800">
                        {{ $user->isAdmin() ? 'Rekap Absensi Karyawan' : 'Rekap Absensi Unit ' . ($user->roleUser?->satker?->nama_satker ?? '') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($mode === 'harian')
                            {{ $tanggalLabel }}
                        @elseif($mode === 'bulanan')
                            {{ $bulanLabel }}
                        @else
                            Tahun {{ $tahun }}
                        @endif
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-2 shrink-0">
                    <div class="grid grid-cols-3 sm:inline-flex items-center p-1 rounded-xl bg-slate-100 border border-slate-200/70 text-xs font-semibold">
                        <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'tanggal' => $tanggal, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                           class="text-center px-3.5 py-1.5 rounded-lg transition {{ $mode === 'harian' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                            Harian
                        </a>
                        <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'bulanan', 'bulan' => $bulan, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                           class="text-center px-3.5 py-1.5 rounded-lg transition {{ $mode === 'bulanan' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                            Bulanan
                        </a>
                        <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'tahunan', 'tahun' => $tahun, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                           class="text-center px-3.5 py-1.5 rounded-lg transition {{ $mode === 'tahunan' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-slate-800' }}">
                            Tahunan
                        </a>
                    </div>

                    <a
                        href="{{ route('absensi.export.pdf', request()->query()) }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-semibold transition"
                    >
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                        <span>Export PDF</span>
                    </a>
                </div>
            </div>

            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
            @if($selectedUser)
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menyiapkan variabel $backParams untuk kebutuhan tampilan
                    $backParams = ['tab' => 'rekap', 'mode' => $fromMode, 'satker_id' => $satkerFilter, 'q' => $search];
                    // Validasi kondisi sebelum memproses nilai tampilan
                    if ($fromMode === 'harian') $backParams['tanggal'] = $tanggal;
                    elseif ($fromMode === 'bulanan') $backParams['bulan'] = $bulan;
                    else $backParams['tahun'] = $tahun;
                @endphp

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 bg-blue-50/70 border border-blue-200/70 rounded-xl p-3.5 sm:p-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <a href="{{ route('absensi.index', $backParams) }}"
                           class="px-3 py-1.5 rounded-lg bg-white hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 text-xs font-semibold transition shrink-0">
                            Kembali
                        </a>
                        <div class="min-w-0">
                            <div class="font-bold text-slate-800 text-sm leading-snug break-words">{{ $selectedUser->nama }}</div>
                            <div class="text-[11px] text-slate-500">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-mono text-[10.5px] font-semibold mr-1.5">NIP {{ $selectedUser->karyawan?->nip ?: 'Belum diisi' }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-blue-50 text-blue-700 text-[10.5px] font-semibold mr-1.5">{{ $selectedUser->roleUser?->satker?->nama_satker ?: 'Unit belum diatur' }}</span>
                                {{ $mode === 'tahunan' ? 'Tahun ' . $tahun : $bulanLabel }}
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-1.5 text-[11px] font-semibold">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">Hadir: {{ $detailRekap['hadir'] }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200">Terlambat: {{ $detailRekap['terlambat'] }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200">Izin: {{ $detailRekap['izin'] }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200">Sakit: {{ $detailRekap['sakit'] }}</span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-300">Alpa: {{ $detailRekap['alpa'] }}</span>
                    </div>
                </div>

                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form method="GET" action="{{ route('absensi.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center justify-between gap-2 text-xs bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                    <input type="hidden" name="tab" value="rekap">
                    <input type="hidden" name="mode" value="{{ $mode }}">
                    <input type="hidden" name="from" value="{{ $fromMode }}">
                    <input type="hidden" name="detail_user_id" value="{{ $selectedUser->id }}">
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                    <input type="hidden" name="satker_id" value="{{ $satkerFilter }}">
                    <input type="hidden" name="q" value="{{ $search }}">

                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($mode === 'tahunan')
                            <input type="number" name="tahun" min="2000" max="2100" value="{{ $tahun }}" class="w-full sm:w-28 rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold outline-none focus:border-blue-500">
                            <select name="detail_bulan" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                                <option value="">Semua Bulan</option>
                                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                @foreach($bulanNames as $mNum => $mLabel)
                                    <option value="{{ $mNum }}" {{ $detailBulan === $mNum ? 'selected' : '' }}>{{ $mLabel }}</option>
                                @endforeach
                            </select>
                        @else
                            <input type="month" name="bulan" value="{{ $mode === 'harian' ? substr($tanggal, 0, 7) : $bulan }}" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                        @endif

                        <select name="status" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                            <option value="">Semua Status</option>
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach(['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'] as $st)
                                <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>

                        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">Terapkan</button>
                    </div>

                    <select id="detailPageSize" onchange="renderPaginatedSection('detail', 1)"
                            class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-slate-600 font-medium">
                        <option value="10">10 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="all">Semua ({{ $detailAbsensis->count() }})</option>
                    </select>
                </form>

                <div id="detailMobileList" class="md:hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($detailAbsensis as $row)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menentukan flag kondisi hak akses atau status tampilan
                            $isPresent = in_array($row->status, ['Hadir', 'Terlambat'], true);
                            // Menentukan kelas gaya tampilan sesuai kondisi item
                            $badgeClass = match($row->status) {
                                'Hadir'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Terlambat' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'Izin'      => 'bg-sky-50 text-sky-700 border-sky-200',
                                'Sakit'     => 'bg-rose-50 text-rose-700 border-rose-200',
                                'Alpa'      => 'bg-slate-100 text-slate-700 border-slate-300',
                                default     => 'bg-slate-50 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <div class="paginated-card rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-800 text-xs tabular-nums">{{ $row->tanggal?->translatedFormat('d M Y') }}</span>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $row->status }}</span>
                            </div>
                            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Masuk</div>
                                    <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '-' }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Pulang</div>
                                    <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : ($isPresent ? 'Belum' : '-') }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Durasi</div>
                                    <div class="text-xs font-bold text-slate-700 tabular-nums mt-0.5">{{ ($row->jam_masuk && $row->jam_pulang) ? $row->durasi_kerja : '-' }}</div>
                                </div>
                            </div>
                            <div class="flex items-start justify-between gap-2 pt-2 border-t border-slate-200/60 text-[11px]">
                                <div class="text-slate-600 leading-relaxed break-words">
                                    {{ $row->keterangan ?: 'Tidak ada catatan' }}
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($row->foto_bukti_url)
                                        <button type="button" onclick="openAbsensiLightbox('{{ $row->foto_bukti_url }}')" class="ml-1.5 text-blue-600 font-semibold hover:underline">Bukti</button>
                                    @endif
                                </div>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($user->isAdmin())
                                    <button
                                        type="button"
                                        onclick="openAdjustModal(this)"
                                        data-action="{{ route('absensi.adjust', $row) }}"
                                        data-nama="{{ $selectedUser->nama }}"
                                        data-tanggal="{{ $row->tanggal?->translatedFormat('d M Y') ?? '' }}"
                                        data-status="{{ $row->status }}"
                                        data-jam_masuk="{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '' }}"
                                        data-jam_pulang="{{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '' }}"
                                        data-keterangan="{{ $row->keterangan ?? '' }}"
                                        data-foto="{{ $row->foto_bukti_url ?? '' }}"
                                        class="px-2.5 py-1 rounded-lg bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold text-[11px] shrink-0"
                                    >
                                        Sesuaikan
                                    </button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Belum ada data absensi pada periode ini.</div>
                    @endforelse
                </div>

                {{-- Pembungkus tabel responsif agar dapat digulir horizontal pada layar kecil --}}
                <div class="hidden md:block overflow-x-auto">
                    {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                    <table class="w-full text-left border-collapse">
                        {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                                <th class="py-3 px-3">Tanggal</th>
                                <th class="py-3 px-3 text-center">Masuk</th>
                                <th class="py-3 px-3 text-center">Pulang</th>
                                <th class="py-3 px-3 text-center">Durasi</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3">Keterangan</th>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($user->isAdmin())
                                    <th class="py-3 px-3 text-right">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                        <tbody id="detailTableBody" class="divide-y divide-slate-100 text-xs">
                            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                            @forelse($detailAbsensis as $row)
                                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                                @php
                                    // Menentukan flag kondisi hak akses atau status tampilan
                                    $isPresent = in_array($row->status, ['Hadir', 'Terlambat'], true);
                                    // Menentukan kelas gaya tampilan sesuai kondisi item
                                    $badgeClass = match($row->status) {
                                        'Hadir'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Terlambat' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Izin'      => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Sakit'     => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'Alpa'      => 'bg-slate-100 text-slate-700 border-slate-300',
                                        default     => 'bg-slate-50 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <tr class="paginated-row hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-3 font-semibold text-slate-700 whitespace-nowrap tabular-nums">{{ $row->tanggal?->translatedFormat('d M Y') }}</td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($row->jam_masuk)
                                            <span class="font-mono tabular-nums text-slate-700 font-semibold">{{ substr($row->jam_masuk, 0, 5) }}</span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">{{ $isPresent ? 'Belum tercatat' : 'Tidak hadir' }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($row->jam_pulang)
                                            <span class="font-mono tabular-nums text-slate-700 font-semibold">{{ substr($row->jam_pulang, 0, 5) }}</span>
                                        @elseif($isPresent)
                                            <span class="text-[11px] text-amber-600 font-medium">Belum pulang</span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Tidak hadir</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($row->jam_masuk && $row->jam_pulang)
                                            <span class="tabular-nums text-slate-700 font-medium">{{ $row->durasi_kerja }}</span>
                                        @elseif($isPresent)
                                            <span class="text-[11px] text-slate-400 italic">Menunggu pulang</span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Tidak hadir</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $row->status }}</span>
                                    </td>
                                    <td class="py-3 px-3 text-slate-600 max-w-xs">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($row->keterangan)
                                            <div>{{ $row->keterangan }}</div>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Tidak ada catatan</span>
                                        @endif
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($row->foto_bukti_url)
                                            <button type="button" onclick="openAbsensiLightbox('{{ $row->foto_bukti_url }}')" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-blue-600 hover:underline">Lihat Bukti</button>
                                        @endif
                                    </td>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($user->isAdmin())
                                        <td class="py-3 px-3 text-right whitespace-nowrap">
                                            <button
                                                type="button"
                                                onclick="openAdjustModal(this)"
                                                data-action="{{ route('absensi.adjust', $row) }}"
                                                data-nama="{{ $selectedUser->nama }}"
                                                data-tanggal="{{ $row->tanggal?->translatedFormat('d M Y') ?? '' }}"
                                                data-status="{{ $row->status }}"
                                                data-jam_masuk="{{ $row->jam_masuk ? substr($row->jam_masuk, 0, 5) : '' }}"
                                                data-jam_pulang="{{ $row->jam_pulang ? substr($row->jam_pulang, 0, 5) : '' }}"
                                                data-keterangan="{{ $row->keterangan ?? '' }}"
                                        data-foto="{{ $row->foto_bukti_url ?? '' }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] hover:border-[#1b3b6f] font-semibold text-[11px] transition"
                                            >
                                                Sesuaikan
                                            </button>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $user->isAdmin() ? 7 : 6 }}" class="py-10 text-center text-slate-400">Belum ada data absensi pada periode ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="detailPagination" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3 border-t border-slate-100 text-xs text-slate-500"></div>

            @elseif($mode === 'harian')
                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($selectedHoliday)
                    <div class="mb-3 rounded-xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-800 flex items-center gap-2">
                        <span class="font-bold">Hari Libur:</span>
                        <span>{{ $selectedHoliday->keterangan }}</span>
                    </div>
                @endif
                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2.5 sm:gap-3">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach([
                        ['key' => 'Hadir',       'val' => $dailySummary['hadir'],       'cls' => 'text-emerald-600', 'act' => 'border-emerald-400 bg-emerald-50/40'],
                        ['key' => 'Terlambat',   'val' => $dailySummary['terlambat'],   'cls' => 'text-amber-600',   'act' => 'border-amber-400 bg-amber-50/40'],
                        ['key' => 'Izin',        'val' => $dailySummary['izin'],        'cls' => 'text-sky-600',     'act' => 'border-sky-400 bg-sky-50/40'],
                        ['key' => 'Sakit',       'val' => $dailySummary['sakit'],       'cls' => 'text-rose-600',    'act' => 'border-rose-400 bg-rose-50/40'],
                        ['key' => 'Alpa',        'val' => $dailySummary['alpa'],        'cls' => 'text-slate-700',   'act' => 'border-slate-500 bg-slate-100/70'],
                        ['key' => 'Belum Absen', 'val' => $dailySummary['belum_absen'], 'cls' => 'text-[#1b3b6f]',  'act' => 'border-[#1b3b6f] bg-[#eef3fa]/60'],
                    ] as $ds)
                        <a href="{{ route('absensi.index', array_merge(request()->query(), ['tab' => 'rekap', 'mode' => 'harian', 'status' => $statusFilter === $ds['key'] ? '' : $ds['key']])) }}"
                           class="rounded-xl border p-3 transition {{ $statusFilter === $ds['key'] ? $ds['act'] : 'border-slate-200/80 hover:border-slate-300 bg-white' }}">
                            <div class="text-[11px] font-medium text-slate-500 leading-snug break-words">{{ $ds['key'] }}</div>
                            <div class="text-xl font-extrabold {{ $ds['cls'] }} tabular-nums mt-0.5">{{ $ds['val'] }}</div>
                        </a>
                    @endforeach
                </div>

                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form method="GET" action="{{ route('absensi.index') }}" class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2.5 text-xs bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                    <input type="hidden" name="tab" value="rekap">
                    <input type="hidden" name="mode" value="harian">

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'tanggal' => $prevDate, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                           class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold">&lsaquo;</a>

                        <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()"
                               class="flex-1 sm:flex-none min-w-[152px] rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold text-slate-700 outline-none focus:border-blue-500">

                        <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'tanggal' => $nextDate, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                           class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold">&rsaquo;</a>

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($tanggal !== $today)
                            <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'tanggal' => $today]) }}"
                               class="px-3 py-2 rounded-xl bg-blue-50 text-blue-700 border border-blue-200 font-semibold">Hari Ini</a>
                        @endif
                    </div>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($user->isAdmin())
                            <select name="satker_id" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                                <option value="">Semua Unit</option>
                                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                @foreach($satkers as $s)
                                    <option value="{{ $s->id }}" {{ (string) $satkerFilter === (string) $s->id ? 'selected' : '' }}>{{ $s->nama_satker }}</option>
                                @endforeach
                            </select>
                        @endif

                        <select name="status" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                            <option value="">Semua Status</option>
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach(['Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa', 'Belum Absen'] as $st)
                                <option value="{{ $st }}" {{ $statusFilter === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>

                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIP..."
                               class="w-full sm:w-44 rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">

                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">Terapkan</button>
                            <select id="dailyPageSize" onchange="renderPaginatedSection('daily', 1)"
                                    class="rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-slate-600 font-medium">
                                <option value="10">10 / hal</option>
                                <option value="25">25 / hal</option>
                                <option value="50">50 / hal</option>
                                <option value="all">Semua ({{ $dailyRows->count() }})</option>
                            </select>
                        </div>
                    </div>
                </form>

                <div id="dailyMobileList" class="md:hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($dailyRows as $idx => $item)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menyiapkan variabel $emp untuk kebutuhan tampilan
                            $emp = $item->user;
                            // Menyiapkan variabel $rec untuk kebutuhan tampilan
                            $rec = $item->absensi;
                            // Menyiapkan variabel $st untuk kebutuhan tampilan
                            $st  = $item->effective_status;
                            // Menentukan flag kondisi hak akses atau status tampilan
                            $isPresent = in_array($st, ['Hadir', 'Terlambat'], true);
                            // Menentukan kelas gaya tampilan sesuai kondisi item
                            $badgeClass = match($st) {
                                'Hadir'          => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Terlambat'      => 'bg-amber-50 text-amber-700 border-amber-200',
                                'Izin'           => 'bg-sky-50 text-sky-700 border-sky-200',
                                'Sakit'          => 'bg-rose-50 text-rose-700 border-rose-200',
                                'Alpa'           => 'bg-slate-100 text-slate-700 border-slate-300',
                                'Belum Absen'    => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]',
                                'Belum Berjalan' => 'bg-slate-50 text-slate-500 border-slate-200',
                                'Hari Libur'     => 'bg-slate-50 text-slate-500 border-slate-200',
                                default          => 'bg-slate-50 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <div class="paginated-card rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 space-y-1">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-bold text-slate-800 text-xs leading-snug">{{ $emp->nama }}</span>
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($emp->roleUser?->role?->nama_role)
                                            <span class="px-1.5 py-0.5 rounded bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold text-[10px]">{{ $emp->roleUser->role->nama_role }}</span>
                                        @endif
                                        <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-700 font-semibold text-[10px]">{{ $emp->roleUser?->satker?->nama_satker ?: 'Unit belum diatur' }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 leading-snug">
                                        {{ $emp->karyawan?->jabatan ?: 'Staf Unit Kerja' }}
                                    </div>
                                </div>
                                <div class="flex flex-col items-end gap-1 shrink-0">
                                    <span class="px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $st }}</span>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($rec && $isPresent && $rec->label_lokasi_kerja !== '-')
                                        <span class="px-2 py-0.5 rounded-full text-[9.5px] font-semibold {{ strtoupper((string) $rec->mode_kerja) === 'WFH' ? 'bg-teal-50 text-teal-700 border border-teal-200' : ($rec->dalam_jaringan_kampus === false ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">{{ $rec->label_lokasi_kerja }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                            <div class="grid grid-cols-3 gap-2 text-center">
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Masuk</div>
                                    <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $rec?->jam_masuk ? substr($rec->jam_masuk, 0, 5) : '-' }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Pulang</div>
                                    <div class="text-xs font-bold text-slate-700 font-mono tabular-nums mt-0.5">{{ $rec?->jam_pulang ? substr($rec->jam_pulang, 0, 5) : ($isPresent ? 'Belum' : '-') }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5 px-2">
                                    <div class="text-[9.5px] text-slate-400 uppercase font-semibold">Durasi</div>
                                    <div class="text-xs font-bold text-slate-700 tabular-nums mt-0.5">{{ ($rec?->jam_masuk && $rec?->jam_pulang) ? $rec->durasi_kerja : '-' }}</div>
                                </div>
                            </div>

                            <div class="flex items-start justify-between gap-2 pt-2 border-t border-slate-200/60">
                                <div class="text-[11px] text-slate-600 leading-relaxed break-words space-y-1">
                                    <div>
                                        {{ $rec?->keterangan ?: ($st === 'Belum Absen' ? 'Belum absen' : 'Tidak ada catatan') }}
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec?->foto_bukti_url)
                                            <button type="button" onclick="openAbsensiLightbox('{{ $rec->foto_bukti_url }}')" class="ml-1.5 text-blue-600 font-semibold hover:underline">Bukti</button>
                                        @endif
                                    </div>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($rec?->ip_address)
                                        <div class="inline-flex items-center gap-1.5 text-[10px] font-mono text-slate-500 bg-white border border-slate-200 rounded-md px-1.5 py-0.5">
                                            <span>IP: {{ $rec->ip_address }}</span>
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($rec->sumber_absen === 'publik')
                                                <span class="font-sans font-semibold text-blue-600">(Link Presensi)</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($user->isAdmin() && $rec)
                                        <button
                                            type="button"
                                            onclick="openAdjustModal(this)"
                                            data-action="{{ route('absensi.adjust', $rec) }}"
                                            data-nama="{{ $emp->nama }}"
                                            data-tanggal="{{ $rec->tanggal?->translatedFormat('d M Y') ?? $tanggal }}"
                                            data-status="{{ $rec->status }}"
                                            data-jam_masuk="{{ $rec->jam_masuk ? substr($rec->jam_masuk, 0, 5) : '' }}"
                                            data-jam_pulang="{{ $rec->jam_pulang ? substr($rec->jam_pulang, 0, 5) : '' }}"
                                            data-keterangan="{{ $rec->keterangan ?? '' }}"
                                            data-foto="{{ $rec->foto_bukti_url ?? '' }}"
                                            class="px-2.5 py-1 rounded-lg bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold text-[11px]"
                                        >
                                            Sesuaikan
                                        </button>
                                    @endif
                                    <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'from' => 'harian', 'tanggal' => $tanggal, 'satker_id' => $satkerFilter, 'q' => $search, 'detail_user_id' => $emp->id]) }}"
                                       class="px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-[11px]">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Tidak ada data karyawan sesuai filter.</div>
                    @endforelse
                </div>

                {{-- Pembungkus tabel responsif agar dapat digulir horizontal pada layar kecil --}}
                <div class="hidden md:block overflow-x-auto">
                    {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                    <table class="w-full text-left border-collapse">
                        {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                                <th class="py-3 px-3 w-10 text-center">#</th>
                                <th class="py-3 px-3">Karyawan &amp; Unit</th>
                                <th class="py-3 px-3 text-center">Masuk / Pulang</th>
                                <th class="py-3 px-3 text-center">Status</th>
                                <th class="py-3 px-3">Keterangan</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                        <tbody id="dailyTableBody" class="divide-y divide-slate-100 text-xs">
                            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                            @forelse($dailyRows as $idx => $item)
                                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                                @php
                                    // Menyiapkan variabel $emp untuk kebutuhan tampilan
                                    $emp = $item->user;
                                    // Menyiapkan variabel $rec untuk kebutuhan tampilan
                                    $rec = $item->absensi;
                                    // Menyiapkan variabel $st untuk kebutuhan tampilan
                                    $st  = $item->effective_status;
                                    // Menentukan flag kondisi hak akses atau status tampilan
                                    $isPresent = in_array($st, ['Hadir', 'Terlambat'], true);
                                    // Menentukan kelas gaya tampilan sesuai kondisi item
                                    $badgeClass = match($st) {
                                        'Hadir'          => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Terlambat'      => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'Izin'           => 'bg-sky-50 text-sky-700 border-sky-200',
                                        'Sakit'          => 'bg-rose-50 text-rose-700 border-rose-200',
                                        'Alpa'           => 'bg-slate-100 text-slate-700 border-slate-300',
                                        'Belum Absen'    => 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]',
                                        'Belum Berjalan' => 'bg-slate-50 text-slate-500 border-slate-200',
                                        'Hari Libur'     => 'bg-slate-50 text-slate-500 border-slate-200',
                                        default          => 'bg-slate-50 text-slate-600 border-slate-200',
                                    };
                                @endphp
                                <tr class="paginated-row hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-400 tabular-nums">{{ $idx + 1 }}</td>
                                    <td class="py-3 px-3">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-800">{{ $emp->nama }}</span>
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($emp->roleUser?->role?->nama_role)
                                                <span class="px-1.5 py-0.5 rounded bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] font-semibold text-[10px]">{{ $emp->roleUser->role->nama_role }}</span>
                                            @endif
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($emp->roleUser?->satker?->nama_satker)
                                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold text-[10px]">{{ $emp->roleUser->satker->nama_satker }}</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $emp->karyawan?->jabatan ?: 'Staf Unit Kerja' }}</div>
                                        <div class="text-[10.5px] font-mono text-slate-400 mt-0.5">NIP: {{ $emp->karyawan?->nip ?: 'Belum diisi' }}</div>
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec?->jam_masuk)
                                            <div class="font-mono tabular-nums text-slate-700 font-semibold">
                                                {{ substr($rec->jam_masuk, 0, 5) }} &ndash; {{ $rec->jam_pulang ? substr($rec->jam_pulang, 0, 5) : 'Belum' }}
                                            </div>
                                            <div class="text-[10.5px] text-slate-400 mt-0.5 tabular-nums">
                                                {{ $rec->jam_pulang ? 'Durasi ' . $rec->durasi_kerja : 'Menunggu pulang' }}
                                            </div>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">{{ $isPresent ? 'Belum tercatat' : ($st === 'Belum Absen' ? 'Menunggu absen' : ($st === 'Belum Berjalan' ? 'Terjadwal' : 'Tidak hadir')) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10.5px] font-semibold {{ $badgeClass }}">{{ $st }}</span>
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec && $isPresent && $rec->label_lokasi_kerja !== '-')
                                            <div class="mt-1 text-[10px] font-semibold {{ strtoupper((string) $rec->mode_kerja) === 'WFH' ? 'text-teal-600' : ($rec->dalam_jaringan_kampus === false ? 'text-amber-600' : 'text-blue-600') }}">{{ $rec->label_lokasi_kerja }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-slate-600 max-w-xs">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec?->keterangan)
                                            <div>{{ $rec->keterangan }}</div>
                                        @elseif($st === 'Belum Absen')
                                            <span class="text-[11px] text-slate-400 italic">Belum absen</span>
                                        @elseif($st === 'Belum Berjalan')
                                            <span class="text-[11px] text-slate-400 italic">Jadwal mendatang</span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Tidak ada catatan</span>
                                        @endif
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec?->ip_address)
                                            <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[10px]">IP: {{ $rec->ip_address }}</span>
                                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                                @if($rec->sumber_absen === 'publik')
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[10px]">Link Presensi</span>
                                                @endif
                                            </div>
                                        @endif
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($rec?->foto_bukti_url)
                                            <button type="button" onclick="openAbsensiLightbox('{{ $rec->foto_bukti_url }}')" class="inline-flex items-center gap-1 mt-1 text-[11px] font-semibold text-blue-600 hover:underline">Lihat Bukti</button>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($user->isAdmin() && $rec)
                                                <button
                                                    type="button"
                                                    onclick="openAdjustModal(this)"
                                                    data-action="{{ route('absensi.adjust', $rec) }}"
                                                    data-nama="{{ $emp->nama }}"
                                                    data-tanggal="{{ $rec->tanggal?->translatedFormat('d M Y') ?? $tanggal }}"
                                                    data-status="{{ $rec->status }}"
                                                    data-jam_masuk="{{ $rec->jam_masuk ? substr($rec->jam_masuk, 0, 5) : '' }}"
                                                    data-jam_pulang="{{ $rec->jam_pulang ? substr($rec->jam_pulang, 0, 5) : '' }}"
                                                    data-keterangan="{{ $rec->keterangan ?? '' }}"
                                            data-foto="{{ $rec->foto_bukti_url ?? '' }}"
                                                    class="px-2.5 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] hover:border-[#1b3b6f] font-semibold text-[11px] transition"
                                                >
                                                    Sesuaikan
                                                </button>
                                            @endif
                                            <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'harian', 'from' => 'harian', 'tanggal' => $tanggal, 'satker_id' => $satkerFilter, 'q' => $search, 'detail_user_id' => $emp->id]) }}"
                                               class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 font-semibold text-[11px] transition">
                                                Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400">Tidak ada data karyawan sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="dailyPagination" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3 border-t border-slate-100 text-xs text-slate-500"></div>

            @else
                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form method="GET" action="{{ route('absensi.index') }}" class="flex flex-col md:flex-row md:items-center md:justify-between gap-2.5 text-xs bg-slate-50/80 border border-slate-100 rounded-xl p-3">
                    <input type="hidden" name="tab" value="rekap">
                    <input type="hidden" name="mode" value="{{ $mode }}">

                    <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($mode === 'bulanan')
                            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
                                   class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold text-slate-700 outline-none focus:border-blue-500">
                        @else
                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'tahunan', 'tahun' => $tahun - 1, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                                   class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold">&lsaquo;</a>
                                <input type="number" name="tahun" min="2000" max="2100" value="{{ $tahun }}" onchange="this.form.submit()"
                                       class="w-24 text-center rounded-xl border border-slate-200 bg-white px-3 py-2 font-bold text-slate-700 outline-none focus:border-blue-500">
                                <a href="{{ route('absensi.index', ['tab' => 'rekap', 'mode' => 'tahunan', 'tahun' => $tahun + 1, 'satker_id' => $satkerFilter, 'q' => $search]) }}"
                                   class="px-3 py-2 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold">&rsaquo;</a>
                            </div>
                        @endif

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($user->isAdmin())
                            <select name="satker_id" class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                                <option value="">Semua Unit</option>
                                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                @foreach($satkers as $s)
                                    <option value="{{ $s->id }}" {{ (string) $satkerFilter === (string) $s->id ? 'selected' : '' }}>{{ $s->nama_satker }}</option>
                                @endforeach
                            </select>
                        @endif

                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama / NIP / jabatan..."
                               class="w-full sm:w-52 rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">

                        <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">Terapkan</button>
                    </div>

                    <select id="empPageSize" onchange="renderPaginatedSection('emp', 1)"
                            class="w-full sm:w-auto rounded-xl border border-slate-200 bg-white px-2.5 py-2 text-slate-600 font-medium">
                        <option value="10">10 / hal</option>
                        <option value="25">25 / hal</option>
                        <option value="50">50 / hal</option>
                        <option value="all">Semua ({{ $employeeSummaries->count() }})</option>
                    </select>
                </form>

                <div id="empMobileList" class="md:hidden grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($employeeSummaries as $idx => $sum)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menyiapkan variabel $emp untuk kebutuhan tampilan
                            $emp = $sum->user;
                            // Menyiapkan tautan foto bukti atau gambar tampilan
                            $detailUrlParams = [
                                'tab'            => 'rekap',
                                'mode'           => $mode,
                                'from'           => $mode,
                                'satker_id'      => $satkerFilter,
                                'q'              => $search,
                                'detail_user_id' => $emp->id,
                            ];
                            // Validasi kondisi sebelum memproses nilai tampilan
                            if ($mode === 'bulanan') $detailUrlParams['bulan'] = $bulan;
                            else $detailUrlParams['tahun'] = $tahun;
                        @endphp
                        <div class="paginated-card rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 text-xs">{{ $emp->nama }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-200/70 text-slate-700 font-semibold text-[10px] mr-1">{{ $emp->roleUser?->satker?->nama_satker ?: 'Unit belum diatur' }}</span><span>{{ $emp->roleUser?->role?->nama_role ?: 'Staff' }}</span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums shrink-0 {{ $sum->persen >= 80 ? 'bg-emerald-50 text-emerald-700' : ($sum->persen >= 50 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                    {{ $sum->persen }}%
                                </span>
                            </div>

                            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                            <div class="grid grid-cols-5 gap-1.5 text-center">
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5">
                                    <div class="text-[9px] text-slate-400 font-semibold">Hadir</div>
                                    <div class="text-xs font-extrabold text-emerald-600 tabular-nums">{{ $sum->hadir }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5">
                                    <div class="text-[9px] text-slate-400 font-semibold">Telat</div>
                                    <div class="text-xs font-extrabold text-amber-600 tabular-nums">{{ $sum->terlambat }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5">
                                    <div class="text-[9px] text-slate-400 font-semibold">Izin</div>
                                    <div class="text-xs font-extrabold text-sky-600 tabular-nums">{{ $sum->izin }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5">
                                    <div class="text-[9px] text-slate-400 font-semibold">Sakit</div>
                                    <div class="text-xs font-extrabold text-rose-600 tabular-nums">{{ $sum->sakit }}</div>
                                </div>
                                <div class="rounded-lg bg-white border border-slate-200/70 py-1.5">
                                    <div class="text-[9px] text-slate-400 font-semibold">Alpa</div>
                                    <div class="text-xs font-extrabold text-slate-700 tabular-nums">{{ $sum->alpa }}</div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between pt-1.5 border-t border-slate-200/60">
                                <span class="text-[10.5px] font-mono text-slate-400">{{ $emp->karyawan?->nip ?: 'NIP belum diisi' }}</span>
                                <a href="{{ route('absensi.index', $detailUrlParams) }}"
                                   class="px-3 py-1 rounded-lg bg-blue-50 text-blue-700 border border-blue-200 font-semibold text-[11px]">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center text-slate-400 text-xs">Tidak ada data karyawan sesuai filter.</div>
                    @endforelse
                </div>

                {{-- Pembungkus tabel responsif agar dapat digulir horizontal pada layar kecil --}}
                <div class="hidden md:block overflow-x-auto">
                    {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                    <table class="w-full text-left border-collapse">
                        {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                        <thead>
                            <tr class="border-b border-slate-200 bg-slate-50/70 text-[10.5px] uppercase tracking-wider font-bold text-slate-500 whitespace-nowrap">
                                <th class="py-3 px-3 w-10 text-center">#</th>
                                <th class="py-3 px-3">Karyawan &amp; Unit</th>
                                <th class="py-3 px-2.5 text-center">Hadir</th>
                                <th class="py-3 px-2.5 text-center">Telat</th>
                                <th class="py-3 px-2.5 text-center">Izin</th>
                                <th class="py-3 px-2.5 text-center">Sakit</th>
                                <th class="py-3 px-2.5 text-center">Alpa</th>
                                <th class="py-3 px-3 text-center">Kehadiran</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                        <tbody id="empSummaryBody" class="divide-y divide-slate-100 text-xs">
                            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                            @forelse($employeeSummaries as $idx => $sum)
                                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                                @php
                                    // Menyiapkan variabel $emp untuk kebutuhan tampilan
                                    $emp = $sum->user;
                                    // Menyiapkan tautan foto bukti atau gambar tampilan
                                    $detailUrlParams = [
                                        'tab'            => 'rekap',
                                        'mode'           => $mode,
                                        'from'           => $mode,
                                        'satker_id'      => $satkerFilter,
                                        'q'              => $search,
                                        'detail_user_id' => $emp->id,
                                    ];
                                    // Validasi kondisi sebelum memproses nilai tampilan
                                    if ($mode === 'bulanan') $detailUrlParams['bulan'] = $bulan;
                                    else $detailUrlParams['tahun'] = $tahun;
                                @endphp
                                <tr class="paginated-row hover:bg-slate-50/80 transition">
                                    <td class="py-3 px-3 text-center font-semibold text-slate-400 tabular-nums">{{ $idx + 1 }}</td>
                                    <td class="py-3 px-3">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="font-semibold text-slate-800">{{ $emp->nama }}</span>
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($emp->roleUser?->satker?->nama_satker)
                                                <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold text-[10px]">{{ $emp->roleUser->satker->nama_satker }}</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            <span class="font-mono text-slate-400">{{ $emp->karyawan?->nip ?: 'NIP belum diisi' }}</span>
                                            <span class="ml-1.5 px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 font-semibold text-[10px]">{{ $emp->roleUser?->role?->nama_role ?: 'Staff' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-2.5 text-center font-bold text-emerald-600 tabular-nums">{{ $sum->hadir }}</td>
                                    <td class="py-3 px-2.5 text-center font-bold text-amber-600 tabular-nums">{{ $sum->terlambat }}</td>
                                    <td class="py-3 px-2.5 text-center font-bold text-sky-600 tabular-nums">{{ $sum->izin }}</td>
                                    <td class="py-3 px-2.5 text-center font-bold text-rose-600 tabular-nums">{{ $sum->sakit }}</td>
                                    <td class="py-3 px-2.5 text-center font-bold text-slate-700 tabular-nums">{{ $sum->alpa }}</td>
                                    <td class="py-3 px-3 text-center whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold tabular-nums {{ $sum->persen >= 80 ? 'bg-emerald-50 text-emerald-700' : ($sum->persen >= 50 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">
                                            {{ $sum->persen }}%
                                        </span>
                                    </td>
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <a href="{{ route('absensi.index', $detailUrlParams) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 font-semibold text-[11px] transition">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="py-10 text-center text-slate-400">Tidak ada data karyawan sesuai filter.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div id="empPagination" class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pt-3 border-t border-slate-100 text-xs text-slate-500"></div>
            @endif
        </div>
    @endif
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="izinModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-200 overflow-hidden max-h-[84dvh] sm:max-h-[90dvh] flex flex-col">
        <div class="bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-3.5 text-white flex items-center justify-between shrink-0">
            <div class="font-display font-bold text-sm">Pengajuan Izin dan Sakit</div>
            <button type="button" onclick="closeIzinModal()" class="text-white/80 hover:text-white text-xl leading-none px-1">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form action="{{ route('absensi.izin') }}" method="POST" enctype="multipart/form-data" class="p-4 sm:p-5 space-y-4 text-xs overflow-y-auto">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jenis *</label>
                <select name="status" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 bg-white outline-none focus:border-blue-500">
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Keterangan <span class="text-rose-500">*</span></label>
                <textarea name="keterangan" rows="3" required placeholder="Alasan izin atau keterangan sakit..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500"></textarea>
            </div>
            <div class="space-y-2">
                <label for="izinFotoInput" class="block font-semibold text-slate-700">Lampiran Bukti <span class="font-normal text-slate-400">(Opsional, JPG/PNG/WEBP maks. 20 MB)</span></label>
                <input
                    id="izinFotoInput"
                    type="file"
                    name="foto_bukti"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="handleIzinFotoChange(this)"
                    class="hidden"
                >
                <div
                    id="izinFotoDropzone"
                    onclick="document.getElementById('izinFotoInput').click()"
                    class="rounded-xl border-2 border-dashed border-slate-200 hover:border-blue-400 bg-slate-50/70 hover:bg-blue-50/30 p-3 transition cursor-pointer flex items-center justify-between gap-3"
                >
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-700 text-xs">Pilih foto surat / bukti izin</div>
                            <div class="text-[10.5px] text-slate-400">JPG, PNG, WEBP maks. 20 MB</div>
                        </div>
                    </div>
                    <span class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-blue-700 font-semibold text-[11px] shrink-0">Pilih Foto</span>
                </div>
                <div id="izinFotoPreviewWrap" class="hidden rounded-xl border border-slate-200 bg-slate-50/70 p-3">
                    <div class="flex items-center gap-3">
                        <button type="button" onclick="openAbsensiLightbox(document.getElementById('izinFotoPreview').src)" class="w-16 h-16 rounded-lg border border-slate-200 bg-white overflow-hidden shrink-0">
                            <img id="izinFotoPreview" src="" alt="Pratinjau bukti izin" class="w-full h-full object-contain p-0.5">
                        </button>
                        <div class="flex-1 min-w-0 space-y-0.5">
                            <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Siap dilampirkan
                            </div>
                            <div id="izinFotoName" class="font-semibold text-slate-800 text-xs leading-snug break-all">-</div>
                            <div id="izinFotoMeta" class="text-[10.5px] text-slate-500">-</div>
                        </div>
                        <div class="flex flex-col gap-1.5 shrink-0">
                            <button type="button" onclick="document.getElementById('izinFotoInput').click()" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-blue-700 font-semibold text-[10.5px]">Ganti</button>
                            <button type="button" onclick="clearIzinFoto()" class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-rose-600 font-semibold text-[10.5px]">Hapus</button>
                        </div>
                    </div>
                </div>
                <div id="izinFotoError" class="hidden rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-700"></div>
            </div>
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeIzinModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
@if($user->isAdmin())
{{-- Jendela modal interaktif untuk pengaturan jadwal kerja, batas jam presensi, hari kerja, dan IP kampus --}}
<div id="settingJadwalModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-3 sm:p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden max-h-[84dvh] sm:max-h-[90dvh] flex flex-col">
        <div class="bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-4 sm:px-5 py-3.5 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div class="font-display font-bold text-sm leading-snug">Pengaturan Jadwal Kerja</div>
                <div class="text-[11px] text-blue-100 leading-snug mt-0.5">Terhubung otomatis ke Presensi Publik dan Dashboard</div>
            </div>
            <button type="button" onclick="closeSettingJadwalModal()" aria-label="Tutup" class="w-8 h-8 rounded-lg hover:bg-white/15 text-white/90 hover:text-white flex items-center justify-center text-xl leading-none transition shrink-0">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server dengan body scrollable dan footer tombol tetap menempel --}}
        <form action="{{ route('absensi.settings.update') }}" method="POST" class="flex flex-col flex-1 min-h-0 overflow-hidden text-xs">
            @csrf
            @method('PUT')

            @php
                // Menyiapkan nilai rentang jam buka/tutup presensi untuk pengaturan mandiri oleh Admin.
                $setMasukWin  = $setting->windowConfig('masuk');
                $setPulangWin = $setting->windowConfig('pulang');
            @endphp

            <div class="flex-1 min-h-0 overflow-y-auto p-4 sm:p-5 space-y-4">
                {{-- Blok 1: Jam Kerja Utama & Toleransi --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3.5 space-y-3">
                    <div class="font-bold text-slate-800 leading-snug">Jam Kerja &amp; Toleransi</div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                        <div class="min-w-0">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1 leading-snug">Jam Masuk (WIB) <span class="text-rose-500">*</span></label>
                            <input type="time" name="jam_masuk" value="{{ $setting->jam_masuk }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                        </div>
                        <div class="min-w-0">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1 leading-snug">Jam Pulang (WIB) <span class="text-rose-500">*</span></label>
                            <input type="time" name="jam_pulang" value="{{ $setting->jam_pulang }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                        </div>
                        <div class="col-span-2 sm:col-span-1 min-w-0">
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1 leading-snug">Toleransi (Menit) <span class="text-rose-500">*</span></label>
                            <input type="number" name="toleransi_menit" min="0" max="180" value="{{ $setting->toleransi_menit }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 outline-none focus:border-blue-500">
                        </div>
                    </div>
                </div>

                {{-- Blok 2: Rentang Jam Buka dan Batas Akhir Presensi --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3.5 space-y-3">
                    <div class="font-bold text-slate-800 leading-snug">Batas Jam Presensi (WIB) <span class="text-rose-500">*</span></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="rounded-xl bg-white border border-slate-200/80 p-3 space-y-2">
                            <div class="text-[11px] font-bold text-emerald-700 leading-snug">Presensi Masuk</div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="min-w-0">
                                    <label class="block text-[10.5px] font-semibold text-slate-500 mb-1">Mulai</label>
                                    <input type="time" name="jam_masuk_mulai" value="{{ $setMasukWin['mulai'] }}" required class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-2.5 py-2 outline-none focus:bg-white focus:border-blue-500">
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-[10.5px] font-semibold text-slate-500 mb-1">Selesai</label>
                                    <input type="time" name="jam_masuk_selesai" value="{{ $setMasukWin['selesai'] }}" required class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-2.5 py-2 outline-none focus:bg-white focus:border-blue-500">
                                </div>
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-slate-200/80 p-3 space-y-2">
                            <div class="text-[11px] font-bold text-amber-700 leading-snug">Presensi Pulang</div>
                            <div class="grid grid-cols-2 gap-2">
                                <div class="min-w-0">
                                    <label class="block text-[10.5px] font-semibold text-slate-500 mb-1">Mulai</label>
                                    <input type="time" name="jam_pulang_mulai" value="{{ $setPulangWin['mulai'] }}" required class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-2.5 py-2 outline-none focus:bg-white focus:border-blue-500">
                                </div>
                                <div class="min-w-0">
                                    <label class="block text-[10.5px] font-semibold text-slate-500 mb-1">Selesai</label>
                                    <input type="time" name="jam_pulang_selesai" value="{{ $setPulangWin['selesai'] }}" required class="w-full rounded-lg border border-slate-200 bg-slate-50/60 px-2.5 py-2 outline-none focus:bg-white focus:border-blue-500">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Blok 3: Hari Kerja Aktif --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3.5 space-y-2.5">
                    <label class="block font-bold text-slate-800 leading-snug">Hari Kerja Aktif <span class="text-rose-500">*</span></label>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        @foreach([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'] as $dNum => $dName)
                            <label class="{{ $dNum === 7 ? 'col-span-2 sm:col-span-2' : '' }} flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-blue-50/50 hover:border-blue-200 text-slate-700 font-medium cursor-pointer transition select-none has-[:checked]:bg-blue-50 has-[:checked]:border-blue-400 has-[:checked]:text-blue-700">
                                <input type="checkbox" name="hari_kerja[]" value="{{ $dNum }}" {{ in_array($dNum, $workingDays, true) ? 'checked' : '' }} class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 shrink-0">
                                <span class="leading-snug break-words">{{ $dName }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Blok 4: IP Jaringan Kampus --}}
                <div class="rounded-xl border border-slate-200/90 bg-slate-50/70 p-3.5 space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label for="settingIpKampus" class="font-bold text-slate-800 leading-snug">IP Jaringan Kampus</label>
                        @if($clientIp)
                            <button
                                type="button"
                                onclick="appendMyIpToSetting('{{ $clientIp }}')"
                                title="Klik untuk menambahkan IP Anda"
                                class="inline-flex items-center px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-mono text-[10.5px] font-semibold transition"
                            >
                                <span>IP Anda: {{ $clientIp }}</span>
                            </button>
                        @endif
                    </div>
                    <textarea
                        id="settingIpKampus"
                        name="ip_kampus"
                        rows="2"
                        placeholder="192.168.0.0/24, 36.93.99.14"
                        class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 font-mono text-[11px] outline-none focus:border-blue-500"
                    >{{ $setting->ip_kampus }}</textarea>
                </div>
            </div>

            {{-- Footer tombol tetap menempel di bawah modal agar tidak terpotong di layar mobile --}}
            <div class="shrink-0 bg-slate-50 border-t border-slate-200/80 px-4 sm:px-5 py-3 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2">
                <button type="button" onclick="closeSettingJadwalModal()" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="adjustAbsensiModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl border border-slate-200 overflow-hidden max-h-[84dvh] sm:max-h-[90dvh] flex flex-col">
        <div class="bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-3.5 text-white flex items-center justify-between shrink-0">
            <div class="min-w-0 pr-2">
                <div class="font-display font-bold text-sm">Sesuaikan Absensi</div>
                <div id="adjSubtitle" class="text-[11px] text-blue-100 mt-0.5 leading-snug break-words"></div>
            </div>
            <button type="button" onclick="closeAdjustModal()" class="text-white/80 hover:text-white text-xl leading-none px-1 shrink-0">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="adjustAbsensiForm" method="POST" enctype="multipart/form-data" class="p-4 sm:p-5 space-y-4 text-xs overflow-y-auto">
            @csrf
            @method('PUT')

            <div>
                <label for="adjStatus" class="block font-semibold text-slate-700 mb-1">Status <span class="text-rose-500">*</span></label>
                <select id="adjStatus" name="status" onchange="toggleAdjustTimeFields()" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 bg-white outline-none focus:border-blue-500">
                    <option value="Hadir">Hadir</option>
                    <option value="Terlambat">Terlambat</option>
                    <option value="Izin">Izin</option>
                    <option value="Sakit">Sakit</option>
                    <option value="Alpa">Alpa</option>
                </select>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div id="adjTimeFields" class="grid grid-cols-2 gap-3">
                <div>
                    <label for="adjJamMasuk" class="block font-semibold text-slate-700 mb-1">Jam Masuk (WIB)</label>
                    <input id="adjJamMasuk" type="time" name="jam_masuk" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500">
                </div>
                <div>
                    <label for="adjJamPulang" class="block font-semibold text-slate-700 mb-1">Jam Pulang (WIB)</label>
                    <input id="adjJamPulang" type="time" name="jam_pulang" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500">
                </div>
            </div>

            <div>
                <label for="adjKeterangan" class="block font-semibold text-slate-700 mb-1">Keterangan</label>
                <textarea id="adjKeterangan" name="keterangan" rows="3" placeholder="Catatan penyesuaian..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500"></textarea>
            </div>

            <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-3 space-y-2.5">
                <div class="font-semibold text-slate-700">Foto Bukti Kehadiran</div>
                <div id="adjCurrentFotoWrap" class="hidden flex items-center gap-3 bg-white rounded-lg border border-slate-200 p-2">
                    <img id="adjCurrentFotoImg" src="" alt="Foto bukti saat ini" class="w-14 h-14 rounded-lg object-cover border border-slate-200 shrink-0 cursor-pointer" onclick="openAbsensiLightbox(this.src)">
                    <div class="flex-1 min-w-0 space-y-1">
                        <div class="text-[11px] text-slate-600 font-medium">Foto saat ini tersimpan</div>
                        <label class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-rose-600 cursor-pointer select-none">
                            <input id="adjHapusFoto" type="checkbox" name="hapus_foto" value="1" class="rounded border-rose-300 text-rose-600 focus:ring-rose-500">
                            <span>Hapus foto bukti ini</span>
                        </label>
                    </div>
                </div>
                <div id="adjNoFotoText" class="text-[11px] text-slate-400 italic">Belum ada foto bukti terlampir.</div>
                <div>
                    <label for="adjFotoInput" class="block text-[11px] font-semibold text-slate-600 mb-1">Ganti / Unggah Foto Baru (Opsional, maks. 20 MB)</label>
                    <input id="adjFotoInput" type="file" name="foto_bukti" accept="image/jpeg,image/png,image/webp" onchange="compressInputPhotoForNginx(this, 'adjFotoStatus')" class="w-full text-[11px] text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <div id="adjFotoStatus" class="hidden mt-1 text-[10.5px] font-medium text-emerald-700"></div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeAdjustModal()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="hariLiburModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-3 sm:p-4">
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-2xl border border-slate-200 overflow-hidden max-h-[84dvh] sm:max-h-[90dvh] flex flex-col">
        <div class="bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-4 text-white flex items-start justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div class="font-display font-bold text-sm sm:text-[15px] leading-snug">Kelola Hari Libur dan Jadwal WFA</div>
                <div class="text-[11px] sm:text-xs text-blue-100 mt-0.5 leading-relaxed">Atur tanggal merah (tidak dihitung Alpa) atau jadwal WFA khusus dari Admin.</div>
            </div>
            <button type="button" onclick="closeHariLiburModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg leading-none shrink-0 transition" aria-label="Tutup">&times;</button>
        </div>

        <div class="p-4 sm:p-5 space-y-4 text-xs overflow-y-auto">
            {{-- Formulir tambah / edit hari libur atau jadwal WFA --}}
            <form
                id="holidayForm"
                action="{{ route('absensi.holidays.store') }}"
                data-store-action="{{ route('absensi.holidays.store') }}"
                method="POST"
                class="space-y-3 bg-slate-50/90 p-3.5 sm:p-4 rounded-2xl border border-slate-200/80"
            >
                @csrf
                <input id="holidayFormMethod" type="hidden" name="_method" value="POST" disabled>

                <div id="holidayEditBanner" class="hidden rounded-xl bg-blue-50 border border-blue-200 px-3 py-2 flex items-center justify-between gap-2 text-blue-800">
                    <span class="font-semibold leading-snug">Mode Edit Jadwal Tanggal</span>
                    <button type="button" onclick="resetHolidayForm()" class="px-2.5 py-1 rounded-lg bg-white hover:bg-blue-100 border border-blue-200 text-blue-700 font-semibold text-[11px] shrink-0 transition">Batal Edit</button>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="min-w-0">
                        <label for="holidayTanggalInput" class="block font-semibold text-slate-700 mb-1.5">Tanggal <span class="text-rose-500">*</span></label>
                        <input id="holidayTanggalInput" type="date" name="tanggal" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs sm:text-[13px] outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    </div>
                    <div class="min-w-0">
                        <label for="holidayJenisInput" class="block font-semibold text-slate-700 mb-1.5">Jenis Jadwal <span class="text-rose-500">*</span></label>
                        <select id="holidayJenisInput" name="jenis" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs sm:text-[13px] outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100 font-semibold text-slate-700">
                            <option value="WFA">WFA</option>
                            <option value="Libur">Libur</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="holidayKeteranganInput" class="block font-semibold text-slate-700 mb-1.5">Keterangan <span class="text-rose-500">*</span></label>
                    <input id="holidayKeteranganInput" type="text" name="keterangan" required maxlength="150" placeholder="Contoh: Libur Nasional / WFA Kampus" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs sm:text-[13px] outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>

                <div class="flex items-center gap-2 pt-0.5">
                    <button id="holidaySubmitBtn" type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold text-xs sm:text-[13px] shadow-sm transition">
                        Simpan Jadwal Tanggal
                    </button>
                    <button id="holidayCancelBtn" type="button" onclick="resetHolidayForm()" class="hidden px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-semibold text-xs sm:text-[13px] transition shrink-0">
                        Batal
                    </button>
                </div>
            </form>

            <div class="space-y-2.5 max-h-72 overflow-y-auto pr-0.5">
                @forelse($holidays as $h)
                    @php
                        $jenisJadwal = ($h->jenis ?? 'Libur') === 'WFA' ? 'WFA' : 'Libur';
                        $jenisBadgeClass = $jenisJadwal === 'WFA'
                            ? 'bg-[#eef3fa] text-[#1b3b6f] border-[#d6e2f2]'
                            : 'bg-amber-50 text-amber-700 border-amber-200';
                        $tglIso = $h->tanggal ? $h->tanggal->format('Y-m-d') : '';
                    @endphp
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 rounded-xl border border-slate-200/80 px-3.5 py-3 bg-white hover:border-slate-300 transition">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-bold text-slate-800 text-xs sm:text-[13px] tabular-nums">{{ $h->tanggal?->translatedFormat('d F Y') }}</span>
                                <span class="px-2.5 py-0.5 rounded-full border text-[10.5px] font-bold {{ $jenisBadgeClass }}">{{ $jenisJadwal }}</span>
                            </div>
                            <div class="text-xs text-slate-600 leading-relaxed break-words mt-1">{{ $h->keterangan }}</div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0 pt-1 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            <button
                                type="button"
                                data-action="{{ route('absensi.holidays.update', $h) }}"
                                data-tanggal="{{ $tglIso }}"
                                data-jenis="{{ $jenisJadwal }}"
                                data-keterangan="{{ $h->keterangan }}"
                                onclick="editHolidayItem(this)"
                                class="flex-1 sm:flex-none px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 font-semibold text-[11px] transition"
                            >
                                Edit
                            </button>
                            <form action="{{ route('absensi.holidays.destroy', $h) }}" method="POST" onsubmit="return confirm('Hapus jadwal tanggal ini?')" class="flex-1 sm:flex-none">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-semibold text-[11px] transition">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-6 text-center text-slate-400">Belum ada tanggal libur atau jadwal WFA yang ditambahkan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endif

<div id="absensiImageLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4" onclick="closeAbsensiLightbox()">
    <div class="relative max-w-3xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeAbsensiLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="absensiLightboxImg" src="" alt="Pratinjau gambar penuh" class="max-h-[80vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    // Memperbarui tampilan waktu atau hitung mundur secara langsung
    function updateAbsensiClock() {
        const now = new Date();
        const dateEl = document.getElementById('absensiLiveDate');
        const clockEl = document.getElementById('absensiLiveClock');
        if (dateEl) {
            dateEl.textContent = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long', day: '2-digit', month: 'long', year: 'numeric', timeZone: 'Asia/Jakarta'
            }).format(now);
        }
        if (clockEl) {
            const t = new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false, timeZone: 'Asia/Jakarta'
            }).format(now).replace(/\./g, ':');
            clockEl.textContent = `${t} WIB`;
        }
        updateDashboardAttendanceButtons();
    }

    // Menyelaraskan status tombol presensi dashboard dengan rentang jam WIB yang diatur Admin
    const DASH_ATTENDANCE_WINDOWS = {
        masuk:  { mulai: '{{ $setting->windowConfig("masuk")["mulai"] }}',  selesai: '{{ $setting->windowConfig("masuk")["selesai"] }}' },
        pulang: { mulai: '{{ $setting->windowConfig("pulang")["mulai"] }}', selesai: '{{ $setting->windowConfig("pulang")["selesai"] }}' }
    };
    function updateDashboardAttendanceButtons() {
        const parts = new Intl.DateTimeFormat('en-GB', {
            hour: '2-digit', minute: '2-digit', hour12: false, timeZone: 'Asia/Jakarta'
        }).formatToParts(new Date());
        const nowHm = `${parts.find((p) => p.type === 'hour')?.value || '00'}:${parts.find((p) => p.type === 'minute')?.value || '00'}`;

        const syncBtn = (btnId, labelId, cfg, activeLabel, activeClasses) => {
            const btn = document.getElementById(btnId);
            const lbl = document.getElementById(labelId);
            if (!btn || !lbl) return;
            btn.classList.remove('bg-emerald-500', 'hover:bg-emerald-400', 'bg-amber-500', 'hover:bg-amber-400', 'bg-slate-400', 'bg-rose-600');
            if (nowHm < cfg.mulai) {
                btn.disabled = true;
                btn.classList.add('bg-slate-400');
                lbl.textContent = 'Belum Tersedia';
            } else if (nowHm > cfg.selesai) {
                btn.disabled = true;
                btn.classList.add('bg-rose-600');
                lbl.textContent = 'Absensi Terlewat';
            } else {
                btn.disabled = false;
                activeClasses.forEach((c) => btn.classList.add(c));
                lbl.textContent = activeLabel;
            }
        };

        syncBtn('dashCheckinBtn', 'dashCheckinLabel', DASH_ATTENDANCE_WINDOWS.masuk, 'Kirim Presensi', ['bg-emerald-500', 'hover:bg-emerald-400']);
        syncBtn('dashCheckoutBtn', 'dashCheckoutLabel', DASH_ATTENDANCE_WINDOWS.pulang, 'Kirim Presensi', ['bg-amber-500', 'hover:bg-amber-400']);
    }
    updateAbsensiClock();
    setInterval(updateAbsensiClock, 1000);

    const absensiPaginationConfig = {
        my:     { tbodyId: 'myTableBody',     mobileId: 'myMobileList',     pagerId: 'myPagination',     sizeId: 'myPageSize',     label: 'catatan' },
        daily:  { tbodyId: 'dailyTableBody',  mobileId: 'dailyMobileList',  pagerId: 'dailyPagination',  sizeId: 'dailyPageSize',  label: 'karyawan' },
        emp:    { tbodyId: 'empSummaryBody',  mobileId: 'empMobileList',    pagerId: 'empPagination',    sizeId: 'empPageSize',    label: 'karyawan' },
        detail: { tbodyId: 'detailTableBody', mobileId: 'detailMobileList', pagerId: 'detailPagination', sizeId: 'detailPageSize', label: 'catatan' },
    };

    // Menambahkan atau memformat alamat IP jaringan kampus
    function buildAbsensiPageList(current, total) {
        if (total <= 5) return Array.from({ length: total }, (_, idx) => idx + 1);
        const pages = [1];
        if (current > 3) pages.push('...');
        const start = Math.max(2, current - 1);
        const end = Math.min(total - 1, current + 1);
        for (let p = start; p <= end; p++) pages.push(p);
        if (current < total - 2) pages.push('...');
        pages.push(total);
        return pages;
    }

    // Menjalankan fungsi renderPaginatedSection untuk mendukung interaksi antarmuka
    function renderPaginatedSection(key, page = 1) {
        const cfg = absensiPaginationConfig[key];
        if (!cfg) return;
        const tbody = document.getElementById(cfg.tbodyId);
        const mobileWrap = document.getElementById(cfg.mobileId);
        const pager = document.getElementById(cfg.pagerId);
        if (!pager || (!tbody && !mobileWrap)) return;

        const rows = tbody ? Array.from(tbody.querySelectorAll('tr.paginated-row')) : [];
        const cards = mobileWrap ? Array.from(mobileWrap.querySelectorAll('.paginated-card')) : [];
        const total = Math.max(rows.length, cards.length);
        const rawSize = document.getElementById(cfg.sizeId)?.value || '10';
        const pageSize = rawSize === 'all' ? Math.max(1, total) : (parseInt(rawSize, 10) || 10);
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        const currentPage = Math.min(Math.max(1, page), totalPages);
        const startIdx = (currentPage - 1) * pageSize;
        const endIdx = startIdx + pageSize;

        for (let i = 0; i < total; i++) {
            const visible = i >= startIdx && i < endIdx;
            if (rows[i]) rows[i].classList.toggle('hidden', !visible);
            if (cards[i]) cards[i].classList.toggle('hidden', !visible);
        }

        const infoEl = document.getElementById(cfg.pagerId + 'Info');
        if (total === 0) {
            pager.innerHTML = '';
            if (infoEl) infoEl.innerHTML = '';
            return;
        }

        let btnsHtml = '';
        if (totalPages > 1) {
            const prevDis = currentPage <= 1;
            const nextDis = currentPage >= totalPages;
            btnsHtml += `<button type="button" ${prevDis ? 'disabled' : `onclick="renderPaginatedSection('${key}', ${currentPage - 1})"`} class="px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold transition ${prevDis ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:bg-slate-50'}">Sebelumnya</button>`;
            buildAbsensiPageList(currentPage, totalPages).forEach((item) => {
                if (item === '...') {
                    btnsHtml += `<span class="px-1.5 text-[11px] text-slate-400">...</span>`;
                } else {
                    const active = item === currentPage;
                    btnsHtml += `<button type="button" onclick="renderPaginatedSection('${key}', ${item})" class="min-w-[28px] px-2 py-1.5 rounded-lg border text-[11px] font-semibold tabular-nums transition ${active ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 text-slate-600 hover:bg-slate-50'}">${item}</button>`;
                }
            });
            btnsHtml += `<button type="button" ${nextDis ? 'disabled' : `onclick="renderPaginatedSection('${key}', ${currentPage + 1})"`} class="px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold transition ${nextDis ? 'border-slate-200 text-slate-300 cursor-not-allowed' : 'border-slate-200 text-slate-600 hover:bg-slate-50'}">Berikutnya</button>`;
        }

        const summaryHtml = `Menampilkan <strong>${startIdx + 1}–${Math.min(endIdx, total)}</strong> dari <strong>${total}</strong> ${cfg.label}`;
        if (infoEl) {
            infoEl.innerHTML = summaryHtml;
            pager.innerHTML = btnsHtml;
        } else {
            pager.innerHTML = `
                <div class="tabular-nums">${summaryHtml}</div>
                <div class="flex items-center justify-center sm:justify-end gap-1 flex-wrap">${btnsHtml}</div>
            `;
        }
    }

    ['my', 'daily', 'emp', 'detail'].forEach((k) => renderPaginatedSection(k, 1));

    // Membuka jendela modal dan memuat data terkait
    function openIzinModal() { const m = document.getElementById('izinModal'); m?.classList.remove('hidden'); m?.classList.add('flex'); }
    // Menutup jendela modal yang sedang aktif
    function closeIzinModal() { const m = document.getElementById('izinModal'); m?.classList.add('hidden'); m?.classList.remove('flex'); }

    // Membuka jendela modal dan memuat data terkait
    function openSettingJadwalModal() { const m = document.getElementById('settingJadwalModal'); m?.classList.remove('hidden'); m?.classList.add('flex'); }
    // Menambahkan atau memformat alamat IP jaringan kampus
    function appendMyIpToSetting(ip) {
        const ta = document.getElementById('settingIpKampus');
        if (!ta || !ip) return;
        const cur = ta.value.trim();
        if (cur.split(/[\r\n,;]+/).map(s => s.trim()).includes(ip)) return;
        ta.value = cur ? (cur + '\n' + ip) : ip;
    }
    // Menutup jendela modal yang sedang aktif
    function closeSettingJadwalModal() { const m = document.getElementById('settingJadwalModal'); m?.classList.add('hidden'); m?.classList.remove('flex'); }

    // Mengembalikan form hari libur & WFA ke mode tambah baru
    function resetHolidayForm() {
        const form = document.getElementById('holidayForm');
        const methodInput = document.getElementById('holidayFormMethod');
        const tglInput = document.getElementById('holidayTanggalInput');
        const jenisInput = document.getElementById('holidayJenisInput');
        const ketInput = document.getElementById('holidayKeteranganInput');
        const submitBtn = document.getElementById('holidaySubmitBtn');
        const cancelBtn = document.getElementById('holidayCancelBtn');
        const banner = document.getElementById('holidayEditBanner');
        if (form) form.action = form.dataset.storeAction || form.action;
        if (methodInput) { methodInput.value = 'POST'; methodInput.disabled = true; }
        if (tglInput) tglInput.value = '';
        if (jenisInput) jenisInput.value = 'WFA';
        if (ketInput) ketInput.value = '';
        if (submitBtn) submitBtn.textContent = 'Simpan Jadwal Tanggal';
        cancelBtn?.classList.add('hidden');
        banner?.classList.add('hidden');
    }

    // Memuat data jadwal tanggal terpilih ke form untuk diedit
    function editHolidayItem(btn) {
        const form = document.getElementById('holidayForm');
        const methodInput = document.getElementById('holidayFormMethod');
        const tglInput = document.getElementById('holidayTanggalInput');
        const jenisInput = document.getElementById('holidayJenisInput');
        const ketInput = document.getElementById('holidayKeteranganInput');
        const submitBtn = document.getElementById('holidaySubmitBtn');
        const cancelBtn = document.getElementById('holidayCancelBtn');
        const banner = document.getElementById('holidayEditBanner');
        if (!form) return;
        form.action = btn.dataset.action || form.action;
        if (methodInput) { methodInput.value = 'PUT'; methodInput.disabled = false; }
        if (tglInput) tglInput.value = btn.dataset.tanggal || '';
        if (jenisInput) jenisInput.value = btn.dataset.jenis || 'Libur';
        if (ketInput) ketInput.value = btn.dataset.keterangan || '';
        if (submitBtn) submitBtn.textContent = 'Perbarui Jadwal Tanggal';
        cancelBtn?.classList.remove('hidden');
        banner?.classList.remove('hidden');
        ketInput?.focus();
    }

    // Membuka jendela modal hari libur & WFA
    function openHariLiburModal() {
        resetHolidayForm();
        const m = document.getElementById('hariLiburModal');
        m?.classList.remove('hidden');
        m?.classList.add('flex');
    }
    // Menutup jendela modal hari libur & WFA
    function closeHariLiburModal() {
        resetHolidayForm();
        const m = document.getElementById('hariLiburModal');
        m?.classList.add('hidden');
        m?.classList.remove('flex');
    }

    // Menyalin tautan atau teks ke papan klip perangkat
    function copyPresensiPublikLink(url) {
        const label = document.getElementById('copyPresensiLinkText');
        const done = () => {
            if (!label) return;
            label.textContent = 'Link Tersalin!';
            setTimeout(() => { label.textContent = 'Salin Link Presensi'; }, 2000);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(done).catch(() => prompt('Salin link presensi:', url));
        } else {
            prompt('Salin link presensi:', url);
        }
    }

    // Memperbarui tampilan waktu atau hitung mundur secara langsung
    function toggleAdjustTimeFields() {
        const st = document.getElementById('adjStatus')?.value || '';
        const box = document.getElementById('adjTimeFields');
        if (box) box.classList.toggle('hidden', !(st === 'Hadir' || st === 'Terlambat'));
    }

    // Membuka jendela modal dan memuat data terkait
    function openAdjustModal(btn) {
        const m = document.getElementById('adjustAbsensiModal');
        document.getElementById('adjustAbsensiForm').action = btn.dataset.action;
        document.getElementById('adjSubtitle').textContent   = `${btn.dataset.nama} — ${btn.dataset.tanggal}`;
        document.getElementById('adjStatus').value           = btn.dataset.status || 'Hadir';
        document.getElementById('adjJamMasuk').value         = btn.dataset.jam_masuk || '';
        document.getElementById('adjJamPulang').value        = btn.dataset.jam_pulang || '';
        document.getElementById('adjKeterangan').value       = btn.dataset.keterangan || '';
        const fotoUrl = btn.dataset.foto || '';
        const fotoWrap = document.getElementById('adjCurrentFotoWrap');
        const noFotoText = document.getElementById('adjNoFotoText');
        const fotoImg = document.getElementById('adjCurrentFotoImg');
        const hapusCb = document.getElementById('adjHapusFoto');
        const fotoInp = document.getElementById('adjFotoInput');
        if (hapusCb) hapusCb.checked = false;
        if (fotoInp) fotoInp.value = '';
        const adjSt = document.getElementById('adjFotoStatus');
        if (adjSt) { adjSt.textContent = ''; adjSt.classList.add('hidden'); }
        if (fotoUrl) {
            if (fotoImg) fotoImg.src = fotoUrl;
            fotoWrap?.classList.remove('hidden');
            noFotoText?.classList.add('hidden');
        } else {
            fotoWrap?.classList.add('hidden');
            noFotoText?.classList.remove('hidden');
        }
        toggleAdjustTimeFields();
        m?.classList.remove('hidden'); m?.classList.add('flex');
    }
    // Menutup jendela modal yang sedang aktif
    function closeAdjustModal() { const m = document.getElementById('adjustAbsensiModal'); m?.classList.add('hidden'); m?.classList.remove('flex'); }

    ['izinModal', 'settingJadwalModal', 'hariLiburModal', 'adjustAbsensiModal'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', (e) => {
            if (e.target.id !== id) return;
            if (id === 'izinModal') closeIzinModal();
            if (id === 'settingJadwalModal') closeSettingJadwalModal();
            if (id === 'hariLiburModal') closeHariLiburModal();
            if (id === 'adjustAbsensiModal') closeAdjustModal();
        });
    });

    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAbsensiLightbox();
            closeIzinModal();
            closeSettingJadwalModal();
            closeHariLiburModal();
            closeAdjustModal();
        }
    });

    const ABS_ALLOWED_IMG = ['image/jpeg', 'image/png', 'image/webp'];
    const ABS_MAX_IMG_BYTES = 20 * 1024 * 1024;

    // Berpindah tampilan antar tab konten pada halaman
    function formatAbsBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function validateAbsImage(file) {
        if (!file) return null;
        if (!ABS_ALLOWED_IMG.includes(file.type)) return 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.';
        if (file.size > ABS_MAX_IMG_BYTES) return 'Ukuran foto melebihi 20 MB. Pilih file lebih kecil.';
        return null;
    }

    // Menjalankan fungsi openAbsensiLightbox untuk mendukung interaksi antarmuka
    function openAbsensiLightbox(src) {
        if (!src) return;
        const box = document.getElementById('absensiImageLightbox');
        const img = document.getElementById('absensiLightboxImg');
        if (img) img.src = src;
        box?.classList.remove('hidden');
        box?.classList.add('flex');
    }

    // Menjalankan fungsi closeAbsensiLightbox untuk mendukung interaksi antarmuka
    function closeAbsensiLightbox() {
        const box = document.getElementById('absensiImageLightbox');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function handleCheckinFotoChange(input) {
        const file = input.files?.[0];
        const wrap = document.getElementById('checkinFotoPreviewWrap');
        const img  = document.getElementById('checkinFotoPreview');
        const nameEl = document.getElementById('checkinFotoName');
        const metaEl = document.getElementById('checkinFotoMeta');
        const btnTxt = document.getElementById('checkinFotoBtnText');
        const errEl  = document.getElementById('checkinFotoError');
        errEl?.classList.add('hidden');
        if (!file) {
            wrap?.classList.add('hidden');
            if (btnTxt) btnTxt.textContent = 'Pilih Foto Bukti';
            return;
        }
        const err = validateAbsImage(file);
        if (err) {
            input.value = '';
            wrap?.classList.add('hidden');
            if (btnTxt) btnTxt.textContent = 'Pilih Foto Bukti';
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            if (img) img.src = e.target.result;
            if (nameEl) nameEl.textContent = file.name;
            if (metaEl) metaEl.textContent = formatAbsBytes(file.size) + ' (' + file.type.replace('image/', '').toUpperCase() + ')';
            if (btnTxt) btnTxt.textContent = file.name;
            wrap?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function clearCheckinFoto() {
        const input = document.getElementById('checkinFotoInput');
        if (input) input.value = '';
        document.getElementById('checkinFotoPreviewWrap')?.classList.add('hidden');
        document.getElementById('checkinFotoError')?.classList.add('hidden');
        const btnTxt = document.getElementById('checkinFotoBtnText');
        if (btnTxt) btnTxt.textContent = 'Pilih Foto Bukti';
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function handleIzinFotoChange(input) {
        const file = input.files?.[0];
        const dz   = document.getElementById('izinFotoDropzone');
        const wrap = document.getElementById('izinFotoPreviewWrap');
        const img  = document.getElementById('izinFotoPreview');
        const nameEl = document.getElementById('izinFotoName');
        const metaEl = document.getElementById('izinFotoMeta');
        const errEl  = document.getElementById('izinFotoError');
        errEl?.classList.add('hidden');
        if (!file) {
            wrap?.classList.add('hidden');
            dz?.classList.remove('hidden');
            return;
        }
        const err = validateAbsImage(file);
        if (err) {
            input.value = '';
            wrap?.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            if (img) img.src = e.target.result;
            if (nameEl) nameEl.textContent = file.name;
            if (metaEl) metaEl.textContent = formatAbsBytes(file.size) + ' (' + file.type.replace('image/', '').toUpperCase() + ')';
            dz?.classList.add('hidden');
            wrap?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function clearIzinFoto() {
        const input = document.getElementById('izinFotoInput');
        if (input) input.value = '';
        document.getElementById('izinFotoPreviewWrap')?.classList.add('hidden');
        document.getElementById('izinFotoDropzone')?.classList.remove('hidden');
        document.getElementById('izinFotoError')?.classList.add('hidden');
    }

    // Mengompresi berkas foto di sisi browser agar ukuran unggahan tetap ringan
    function compressAbsImageFile(file, targetBytes = 750 * 1024) {
        return new Promise((resolve) => {
            if (!file || file.size <= targetBytes) {
                resolve(file);
                return;
            }
            const img = new Image();
            const objUrl = URL.createObjectURL(file);
            img.onload = () => {
                URL.revokeObjectURL(objUrl);
                const baseName = (file.name || 'bukti').replace(/\.[^.]+$/, '');
                const attempts = [
                    { maxDim: 1400, q: 0.78 },
                    { maxDim: 1100, q: 0.68 },
                    { maxDim: 900,  q: 0.56 },
                    { maxDim: 720,  q: 0.45 },
                ];
                const tryStep = (idx) => {
                    const cfg = attempts[idx];
                    let w = img.naturalWidth || img.width;
                    let h = img.naturalHeight || img.height;
                    if (w > cfg.maxDim || h > cfg.maxDim) {
                        const ratio = Math.min(cfg.maxDim / w, cfg.maxDim / h);
                        w = Math.round(w * ratio);
                        h = Math.round(h * ratio);
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    canvas.toBlob((blob) => {
                        if (!blob) { resolve(file); return; }
                        if (blob.size <= targetBytes || idx === attempts.length - 1) {
                            resolve(new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                        } else {
                            tryStep(idx + 1);
                        }
                    }, 'image/jpeg', cfg.q);
                };
                tryStep(0);
            };
            img.onerror = () => {
                URL.revokeObjectURL(objUrl);
                resolve(file);
            };
            img.src = objUrl;
        });
    }

    // Mengompresi berkas foto di sisi browser agar ukuran unggahan tetap ringan
    async function compressInputPhotoForNginx(input, statusElId = null) {
        const file = input.files?.[0];
        const statusEl = statusElId ? document.getElementById(statusElId) : null;
        if (!file) {
            if (statusEl) statusEl.classList.add('hidden');
            return;
        }
        const err = validateAbsImage(file);
        if (err) {
            input.value = '';
            if (statusEl) {
                statusEl.textContent = err;
                statusEl.className = 'mt-1 text-[10.5px] font-semibold text-rose-600';
                statusEl.classList.remove('hidden');
            }
            return;
        }
        const form = input.closest('form');
        const submitBtn = form?.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        if (statusEl) {
            statusEl.textContent = 'Mengoptimalkan ukuran foto...';
            statusEl.className = 'mt-1 text-[10.5px] font-medium text-blue-600';
            statusEl.classList.remove('hidden');
        }
        const compressed = await compressAbsImageFile(file);
        const dt = new DataTransfer();
        dt.items.add(compressed);
        input.files = dt.files;
        if (statusEl) {
            statusEl.textContent = compressed.size < file.size
                ? `Siap unggah: ${formatAbsBytes(compressed.size)} (dioptimalkan dari ${formatAbsBytes(file.size)})`
                : `Siap unggah: ${formatAbsBytes(compressed.size)}`;
            statusEl.className = 'mt-1 text-[10.5px] font-medium text-emerald-700';
            statusEl.classList.remove('hidden');
        }
        if (submitBtn) submitBtn.disabled = false;
    }

    ['checkinFotoInput', 'izinFotoInput'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', () => {
                const file = el.files?.[0];
                if (!file || validateAbsImage(file) || file.size <= 750 * 1024) return;
                compressInputPhotoForNginx(el);
            });
        }
    });

    // Pengaturan blok sembunyikan dan tampilkan (hide/expand) halaman Absensi
    const ABS_COLLAPSE_KEY = 'simontu_collapse_absensi';

    function readAbsCollapseState() {
        try {
            return JSON.parse(localStorage.getItem(ABS_COLLAPSE_KEY) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function saveAbsCollapseState(state) {
        try {
            localStorage.setItem(ABS_COLLAPSE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    function setAbsBlockState(key, expanded, persist = true) {
        const body = document.querySelector(`[data-abs-collapse-body="${key}"]`);
        const btn = document.querySelector(`[data-abs-collapse-btn="${key}"]`);
        if (!body || !btn) return;

        body.classList.toggle('hidden', !expanded);
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');

        const label = btn.querySelector('[data-abs-collapse-label]');
        if (label) label.textContent = expanded ? 'Sembunyikan' : 'Tampilkan';

        const icon = btn.querySelector('[data-abs-collapse-icon]');
        if (icon) icon.classList.toggle('rotate-180', expanded);

        const header = document.querySelector(`[data-abs-collapse-header="${key}"]`);
        if (header) {
            header.classList.toggle('border-b', expanded);
            header.classList.toggle('border-slate-100', expanded);
            header.classList.toggle('pb-3.5', expanded);
        }

        const card = document.querySelector(`[data-abs-collapse-card="${key}"]`);
        if (card) {
            card.classList.toggle('space-y-4', expanded);
        }

        if (persist) {
            const state = readAbsCollapseState();
            state[key] = expanded;
            saveAbsCollapseState(state);
        }
    }

    function toggleAbsBlock(key) {
        const body = document.querySelector(`[data-abs-collapse-body="${key}"]`);
        if (!body) return;
        setAbsBlockState(key, body.classList.contains('hidden'), true);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const saved = readAbsCollapseState();
        ['abs_my_kpi', 'abs_my_history'].forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : true;
            setAbsBlockState(key, expanded, false);
        });
    });
</script>
@endpush