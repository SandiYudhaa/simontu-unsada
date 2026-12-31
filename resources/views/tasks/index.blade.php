{{-- Halaman Task Manager untuk mengelola laporan masuk, penugasan multi-PIC, pembaruan progres 4 tahap, dan ekspor CSV --}}
@extends('layouts.app')
{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', ($user->isStaff() && !$user->isAdmin() && !$user->isKepala()) ? 'Tugas Saya' : 'Task Manager')
{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Menentukan apakah pengguna hanya berperan sebagai Staff tanpa hak Admin atau Kepala Unit
    $isStaffOnly = $user->isStaff() && !$user->isAdmin() && !$user->isKepala();
    // Menyiapkan daftar atau kelas warna berdasarkan status data
    $statusFilterOptions = collect(['Menunggu Penugasan', $defaultStatusAwal ?? 'Ditugaskan', 'Pending', 'In Progress', 'Selesai', 'Terlambat'])
        ->filter()
        ->unique()
        ->values();
@endphp

<div class="space-y-5 pb-20 sm:pb-8">
{{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
@if(!$isStaffOnly && $incomingTasks->count() > 0)
    <div id="panel-laporan-masuk" class="bg-amber-50 border border-amber-200/90 rounded-2xl p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5">
            <div class="flex flex-wrap items-center gap-2 min-w-0">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">{{ $incomingTasks->count() }} Masuk</span>
                <h3 class="text-sm font-bold text-amber-950 leading-snug">Laporan Masuk Menunggu Penugasan</h3>
            </div>
            <div class="flex items-center justify-between sm:justify-end gap-2.5">
                <span class="text-xs font-medium text-amber-800 hidden md:inline">Tugaskan ke 1+ PIC atau teruskan ke unit terkait</span>
                <button
                    type="button"
                    data-collapse-toggle="panelLaporanMasukBody"
                    data-storage-key="simontu_task_panel_laporan"
                    onclick="toggleTaskPanel(this)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/90 hover:bg-white text-amber-900 border border-amber-200 text-[11px] font-semibold transition shrink-0"
                >
                    <span class="toggle-label">Sembunyikan</span>
                    <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                </button>
            </div>
        </div>

        <div id="panelLaporanMasukBody" class="space-y-3.5 mt-4 pt-4 border-t border-amber-200">
            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
            @foreach($incomingTasks as $inc)
                {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                <form data-incoming-assign-form action="{{ route('tasks.assign', $inc) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-amber-200/80 p-3.5 sm:p-5 space-y-3 sm:space-y-4 shadow-sm">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-mono text-[11px] font-bold text-blue-600">{{ $inc->kode_tiket ?? 'TKT-' . $inc->id }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $inc->targetSatker?->nama_satker ?: ($inc->targetSatker?->kode_satker ?? 'Unit') }}</span>
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($inc->sub_kategori)
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-semibold">{{ $inc->sub_kategori }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $inc->dibaca_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $inc->dibaca_at ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                </span>
                            </div>

                            <div class="font-bold text-slate-800 text-sm leading-snug break-words">{{ $inc->judul }}</div>

                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if($inc->deskripsi)
                                <div class="text-xs text-slate-600 leading-relaxed break-words">{{ $inc->deskripsi }}</div>
                            @endif

                            <div class="text-[11px] text-slate-500 break-words">
                                Lokasi: <span class="font-medium text-slate-700">{{ $inc->lokasi }}</span>
                                | Pelapor: <span class="font-medium text-slate-700">{{ $inc->pelapor->nama ?? 'Pelapor' }}</span> ({{ $inc->instansi_pelapor ?? 'Eksternal' }})
                            </div>
                        </div>

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($inc->foto_keluhan_url || $inc->berkas_pendukung_url)
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if($inc->foto_keluhan_url)
                                    <a href="{{ $inc->foto_keluhan_url }}" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl sm:rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-semibold transition">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>Lihat Foto</span>
                                    </a>
                                @endif
                                @if($inc->berkas_pendukung_url)
                                    <a href="{{ $inc->berkas_pendukung_url }}" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl sm:rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold transition">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        <span>Lihat Berkas</span>
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-3">
                        {{-- Tata letak grid responsif: ringkas 2 kolom pada mobile, penuh 12 kolom pada desktop --}}
                        <div class="grid grid-cols-2 lg:grid-cols-12 gap-2.5 sm:gap-3">
                            <div class="col-span-2 sm:col-span-1 lg:col-span-2 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit Tujuan</label>
                                <select
                                    name="target_satker_id"
                                    data-incoming-satker
                                    onchange="filterIncomingPics(this, true)"
                                    class="w-full rounded-xl border border-slate-200 px-3 py-2 sm:py-2.5 bg-white text-xs font-medium outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition"
                                >
                                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                    @foreach($satkers as $s)
                                        <option value="{{ $s->id }}" {{ (int)$inc->target_satker_id === (int)$s->id ? 'selected' : '' }}>{{ $s->nama_satker ?: $s->kode_satker }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-2 lg:col-span-4 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                    Tugaskan PIC <span class="font-normal text-slate-400">(kosongkan untuk teruskan ke unit)</span>
                                </label>
                                <div data-incoming-pic-list class="max-h-28 sm:max-h-32 overflow-y-auto overscroll-contain rounded-xl border border-slate-200 bg-slate-50/50 p-1.5 sm:p-2 space-y-1">
                                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                    @foreach($picList as $p)
                                        @php
                                            $pSatkerIds = $p->roleUsers->pluck('satker_id')->push($p->satker_id)->filter()->map(fn ($id) => (int) $id)->unique()->values()->implode(',');
                                        @endphp
                                        <label data-incoming-pic-item data-satker-ids="{{ $pSatkerIds }}" class="flex items-start gap-2 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer text-[11px] transition">
                                            <input type="checkbox" name="pic_user_ids[]" value="{{ $p->id }}" onchange="updateIncomingProcessBtn(this.closest('form'))" class="mt-0.5 w-3.5 h-3.5 rounded border-slate-300 text-[#1b3b6f] focus:ring-[#2b4c7e] shrink-0">
                                            <div class="min-w-0 flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-0.5 sm:gap-2">
                                                <span class="font-medium text-slate-700 leading-snug break-words">
                                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                                    {{ $p->nama }}@if((int)$p->id === (int)$user->id) <span class="text-[#1b3b6f] font-bold">(Saya)</span>@endif
                                                </span>
                                                <span class="inline-block self-start sm:self-auto px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 text-[10px] font-medium leading-snug break-words sm:text-right sm:max-w-[55%]">{{ $p->satker_name }}</span>
                                            </div>
                                        </label>
                                    @endforeach
                                    <div data-incoming-pic-empty class="hidden px-2 py-2 text-[11px] text-slate-400 italic text-center">
                                        Belum ada PIC aktif pada unit tujuan ini. Kosongkan PIC untuk meneruskan laporan ke unit tujuan.
                                    </div>
                                </div>
                            </div>

                            <div class="col-span-2 sm:col-span-1 lg:col-span-2 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deadline</label>
                                <input type="date" name="deadline" value="{{ now('Asia/Jakarta')->addDays(2)->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3 py-2 sm:py-2.5 text-xs outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                            </div>

                            <div class="col-span-1 lg:col-span-2 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Prioritas</label>
                                <select name="prioritas" class="w-full rounded-xl border border-slate-200 px-2.5 sm:px-3 py-2 sm:py-2.5 bg-white text-xs font-medium outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                    @foreach($prioritasList as $pr)
                                        <option value="{{ $pr }}" {{ $inc->prioritas === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-span-1 lg:col-span-2 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Poin Tugas</label>
                                <input type="number" name="poin" min="1" max="1000" value="{{ (int) ($inc->poin ?? 10) }}" class="w-full rounded-xl border border-slate-200 px-2.5 sm:px-3 py-2 sm:py-2.5 text-xs font-semibold tabular-nums outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                            </div>

                            <div class="col-span-2 lg:col-span-12 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                    Upload Berkas / Surat <span class="font-normal text-slate-400">(Opsional, maks. 20 MB)</span>
                                </label>
                                <input
                                    type="file"
                                    name="berkas_pendukung"
                                    accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-2.5 sm:px-3 py-1.5 sm:py-2 text-xs text-slate-600 file:mr-2.5 sm:file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#eef3fa] file:text-[#1b3b6f] hover:file:bg-[#dce7f7] outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition"
                                >
                                @if($inc->berkas_pendukung_url)
                                    <p class="text-[10.5px] text-slate-500 mt-1 break-all">
                                        Berkas saat ini: <a href="{{ $inc->berkas_pendukung_url }}" target="_blank" rel="noopener" class="text-[#1b3b6f] font-semibold hover:underline">{{ $inc->berkas_pendukung_nama ?: 'Berkas Pendukung' }}</a> (unggah file baru jika ingin mengganti).
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-2.5 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400 text-center sm:text-left leading-snug">Jika memilih lebih dari 1 PIC, poin tugas dibagi rata secara otomatis.</p>
                            <button type="submit" data-process-btn class="pm-btn-sheen group relative overflow-hidden w-full sm:w-auto sm:min-w-[165px] py-2.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold text-xs shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 inline-flex items-center justify-center gap-2 shrink-0">
                                <svg data-process-icon class="w-3.5 h-3.5 text-sky-200 group-hover:translate-x-0.5 transition-transform duration-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                                <span data-process-label>Proses</span>
                            </button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
@endif

{{-- Panel Tambah Tugas Baru tersedia untuk Admin, Kepala Unit, maupun Staf (penugasan mandiri) --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6">
        <div class="flex items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2 min-w-0">
                <h3 class="text-sm font-bold text-slate-800">Tambah Tugas Baru</h3>
                <span class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200/70 text-[10px] font-semibold whitespace-nowrap shrink-0">
                    Status awal: {{ $defaultStatusAwal ?? 'Ditugaskan' }}
                </span>
            </div>
            <button
                type="button"
                data-collapse-toggle="panelTambahTugasBody"
                data-storage-key="simontu_task_panel_tambah"
                onclick="toggleTaskPanel(this)"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition shrink-0"
            >
                <span class="toggle-label">Sembunyikan</span>
                <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
        </div>

        <div id="panelTambahTugasBody" class="mt-4 pt-4 border-t border-slate-100">
            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs">
                @csrf
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Tanggal <span class="text-rose-500">*</span></label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Kategori <span class="text-rose-500">*</span></label>
                    <select name="jenis" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ old('jenis') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Topik / Jenis Keluhan</label>
                    <select name="sub_kategori" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="">-- Pilih Topik --</option>
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($subKategoriList as $sk)
                            <option value="{{ $sk }}" {{ old('sub_kategori') === $sk ? 'selected' : '' }}>{{ $sk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Lokasi <span class="text-rose-500">*</span></label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: R. Dosen FT Lt. 2" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>

                <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Judul Tugas <span class="text-rose-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Perbaikan jaringan ruang dosen" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Deadline <span class="text-rose-500">*</span></label>
                    <input type="date" name="deadline" value="{{ old('deadline', now('Asia/Jakarta')->addDays(2)->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Prioritas &amp; Poin Tugas <span class="text-rose-500">*</span></label>
                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2">
                        <select name="prioritas" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($prioritasList as $pr)
                                <option value="{{ $pr }}" {{ old('prioritas', 'Sedang') === $pr ? 'selected' : '' }}>{{ $pr }}</option>
                            @endforeach
                        </select>
                        <div class="relative">
                            <input type="number" name="poin" min="1" max="1000" value="{{ old('poin', 10) }}" required placeholder="10" class="w-full rounded-xl border border-slate-200 pl-3 pr-10 py-2.5 font-semibold tabular-nums outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-semibold text-slate-400 pointer-events-none">Pts</span>
                        </div>
                    </div>
                </div>

                <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                        <label class="font-semibold text-slate-700 leading-snug">
                            PIC Penanggung Jawab <span class="text-rose-500">*</span>
                            <span class="font-normal text-slate-400">{{ $isStaffOnly ? '(Penugasan mandiri)' : '(Bisa pilih lebih dari 1)' }}</span>
                        </label>
                        <span id="createPicCountBadge" class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold tabular-nums shrink-0">{{ $isStaffOnly ? '1 dipilih' : '0 dipilih' }}</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-2 space-y-2">
                        @if(!$isStaffOnly)
                            <input
                                type="text"
                                placeholder="Cari nama PIC..."
                                oninput="filterPicChecklist(this, 'createPicList')"
                                class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] outline-none focus:border-blue-500"
                            >
                        @endif
                        <div id="createPicList" class="max-h-36 overflow-y-auto space-y-1 pr-1">
                            {{-- Blok logika PHP untuk menyiapkan daftar PIC yang terpilih --}}
                            @php
                                $defaultOldPics = $isStaffOnly ? [(int) $user->id] : [];
                                $oldPicIds = collect(old('pic_user_ids', $defaultOldPics))->map(fn ($id) => (int) $id)->all();
                            @endphp
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($picList as $p)
                                <label class="pic-check-item flex items-start sm:items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-white cursor-pointer transition" data-name="{{ mb_strtolower($p->nama . ' ' . $p->satker_name) }}">
                                    <input
                                        type="checkbox"
                                        name="pic_user_ids[]"
                                        value="{{ $p->id }}"
                                        onchange="updatePicCount('createPicList', 'createPicCountBadge')"
                                        {{ in_array((int) $p->id, $oldPicIds, true) ? 'checked' : '' }}
                                        class="mt-0.5 sm:mt-0 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 shrink-0"
                                    >
                                    <div class="min-w-0 flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-2.5">
                                        <span class="font-medium text-slate-700 leading-snug break-words">
                                            {{ $p->nama }}
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if((int)$p->id === (int)$user->id)
                                                <span class="ml-1 px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px] font-bold">Saya</span>
                                            @endif
                                        </span>
                                        <span class="inline-block self-start sm:self-auto px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[10px] font-medium leading-snug break-words sm:text-right sm:max-w-[52%]">{{ $p->satker_name }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <p class="text-[10.5px] text-slate-400 mt-1 leading-relaxed">
                        {{ $isStaffOnly
                            ? 'Tugas mandiri akan masuk ke daftar penugasan unit dan dapat ditinjau atau dihapus oleh Kepala Unit jika tidak disetujui.'
                            : 'Poin tugas dibagi rata untuk setiap PIC yang dipilih.' }}
                    </p>
                </div>

                <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1.5">Uraian Detail Tugas / Instruksi</label>
                    <textarea name="deskripsi" rows="6" placeholder="Jelaskan detail kendala atau instruksi pengerjaan..." class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 space-y-2">
                    <label for="taskFotoAwalInput" class="block font-semibold text-slate-700">Foto Kondisi Awal <span class="font-normal text-slate-400">(Opsional | JPG, PNG, WEBP maks. 20 MB, kompresi otomatis)</span></label>
                    <input
                        id="taskFotoAwalInput"
                        type="file"
                        name="foto_keluhan"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="handleTaskFotoAwalChange(this)"
                        class="hidden"
                    >
                    <div
                        id="taskFotoAwalDropzone"
                        onclick="document.getElementById('taskFotoAwalInput').click()"
                        ondragover="handleTaskDzOver(event, 'taskFotoAwalDropzone')"
                        ondragleave="handleTaskDzLeave(event, 'taskFotoAwalDropzone')"
                        ondrop="handleTaskDzDrop(event, 'taskFotoAwalDropzone', 'taskFotoAwalInput', handleTaskFotoAwalChange)"
                        class="group rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 bg-slate-50/60 hover:bg-blue-50/30 p-3.5 sm:p-4 transition cursor-pointer"
                    >
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                                </div>
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-700 text-xs">Pilih foto kondisi awal atau tarik file ke sini</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">Foto tersimpan otomatis saat tugas disimpan.</div>
                                </div>
                            </div>
                            <span class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-blue-700 font-semibold text-xs group-hover:border-blue-300 group-hover:bg-blue-50 transition shrink-0">Pilih Foto</span>
                        </div>
                    </div>
                    <div id="taskFotoAwalPreviewCard" class="hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                            <button type="button" onclick="openTaskLightbox(document.getElementById('taskFotoAwalPreview').src)" class="relative w-full sm:w-24 h-40 sm:h-24 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0">
                                <img id="taskFotoAwalPreview" src="" alt="Pratinjau foto awal" class="w-full h-full object-contain p-1">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/70 text-white text-[10px] font-medium">Perbesar</span>
                            </button>
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                    Foto siap dilampirkan
                                </div>
                                <div id="taskFotoAwalName" class="font-semibold text-slate-800 text-xs leading-snug break-all">-</div>
                                <div id="taskFotoAwalMeta" class="text-[11px] text-slate-500">-</div>
                            </div>
                            <div class="flex items-center gap-2 sm:flex-col sm:items-stretch sm:w-28 shrink-0">
                                <button type="button" onclick="document.getElementById('taskFotoAwalInput').click()" class="flex-1 sm:flex-none px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-700 border border-slate-200 hover:border-blue-300 font-semibold text-[11px] transition text-center">Ganti Foto</button>
                                <button type="button" onclick="clearTaskFotoAwal()" class="flex-1 sm:flex-none px-3 py-1.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold text-[11px] transition text-center">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <div id="taskFotoAwalError" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-700"></div>
                </div>

                <div class="sm:col-span-2 lg:col-span-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-slate-100 pt-4 mt-1">
                    <p class="text-[11px] text-slate-400 text-center sm:text-left leading-relaxed">Status awal diatur otomatis ke <span class="font-semibold text-slate-600">{{ $defaultStatusAwal ?? 'Ditugaskan' }}</span> saat disimpan.</p>
                    <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl btn-primary-grad text-white font-semibold shadow-sm shrink-0">+ Simpan Tugas</button>
                </div>
            </form>
        </div>
    </div>

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center justify-between lg:justify-start gap-2">
            <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 min-w-0">
                <h3 class="text-sm font-bold text-slate-800 leading-snug whitespace-nowrap">Daftar Penugasan</h3>
                <span id="taskCountBadge" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-semibold tabular-nums whitespace-nowrap shrink-0">{{ $tasks->count() }} Tugas</span>
            </div>
            <button
                type="button"
                data-collapse-toggle="panelDaftarTugasBody"
                data-storage-key="simontu_task_panel_daftar"
                onclick="toggleTaskPanel(this)"
                class="inline-flex items-center gap-1 px-2.5 sm:px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-semibold transition whitespace-nowrap shrink-0"
            >
                <span class="toggle-label">Sembunyikan</span>
                <svg class="toggle-chevron w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
            </button>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <div class="relative w-full sm:w-56">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    id="taskSearchInput"
                    type="text"
                    oninput="filterTaskRows()"
                    placeholder="Cari tugas, tiket, atau PIC..."
                    class="rounded-xl border border-slate-200 pl-8 pr-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full transition"
                >
            </div>
            {{-- Filter daftar tugas berdasarkan PIC penanggung jawab --}}
            @if(!$isStaffOnly)
                <select id="taskPicFilter" onchange="filterTaskRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto sm:max-w-[190px]">
                    <option value="">Semua PIC</option>
                    @foreach($picList as $picOpt)
                        <option value="{{ $picOpt->id }}">{{ $picOpt->nama }}@if((int) $picOpt->id === (int) $user->id) (Saya)@endif</option>
                    @endforeach
                </select>
            @endif
            <select id="taskStatusFilter" onchange="filterTaskRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                <option value="">Semua Status</option>
                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                @foreach($statusFilterOptions as $stOpt)
                    <option value="{{ $stOpt }}">{{ $stOpt }}</option>
                @endforeach
            </select>
            <a id="taskExportCsvBtn" data-base-url="{{ route('tasks.export') }}" href="{{ route('tasks.export') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition w-full sm:w-auto shrink-0">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <div id="panelDaftarTugasBody" class="mt-5">
        <div id="taskMobileList" class="md:hidden space-y-3">
            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
            @forelse($tasks as $t)
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menyiapkan variabel $barColor untuk kebutuhan tampilan
                    $barColor = match($t->status) {
                        'Selesai'            => 'bg-emerald-500',
                        'Terlambat'          => 'bg-rose-500',
                        'In Progress'        => 'bg-blue-600',
                        'Menunggu Penugasan' => 'bg-amber-400',
                        default              => 'bg-indigo-400',
                    };
                    // Menentukan kelas gaya tampilan sesuai kondisi item
                    $badgeClass = match($t->status) {
                        'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                        'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                        'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                        default              => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    };
                    // Menyiapkan daftar PIC penanggung jawab tugas
                    $picCollection = $t->allPics();
                    // Menyiapkan daftar PIC penanggung jawab tugas
                    $picNamesText = $t->pic_names;
                    // Menyiapkan daftar PIC penanggung jawab tugas
                    $picIdsJson = json_encode($t->picIds());
                    // Menghitung jumlah data untuk ringkasan indikator
                    $poinTotal = (int) ($t->poin ?? 10);
                    // Menyiapkan variabel $poinPerOrg untuk kebutuhan tampilan
                    $poinPerOrg = $t->poin_per_pic;
                    // Menyiapkan variabel $searchBlob untuk kebutuhan tampilan
                    $searchBlob = mb_strtolower(
                        ($t->kode_tiket ?? ('TKT-' . $t->id)) . ' ' . $t->judul . ' ' . ($t->sub_kategori ?? '') . ' ' . $t->lokasi . ' ' . $picNamesText . ' ' . ($t->targetSatker?->nama_satker ?? '') . ' ' . ($t->targetSatker?->kode_satker ?? '')
                    );
                    // Menyiapkan variabel $ringkasanTugas untuk kebutuhan tampilan
                    $ringkasanTugas = $t->deskripsi ?: $t->catatan;
                @endphp
                <div class="task-card rounded-2xl border border-slate-200/80 bg-white p-3.5 space-y-3 shadow-sm" data-search="{{ $searchBlob }}" data-status="{{ $t->status }}" data-pic-ids="{{ implode(',', $t->picIds()) }}">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                            <span class="font-mono text-[11px] font-bold text-blue-600">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                            <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $t->targetSatker?->nama_satker ?: ($t->targetSatker?->kode_satker ?? '-') }}</span>
                            <span class="px-1.5 py-0.5 rounded bg-violet-50 text-violet-700 border border-violet-200/70 font-bold text-[10px] tabular-nums">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                {{ $poinTotal }} Pts @if($picCollection->count() > 1) ({{ $poinPerOrg }}/org) @endif
                            </span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $badgeClass }}">{{ $t->status }}</span>
                    </div>

                    <div class="space-y-1">
                        <div class="font-bold text-slate-800 text-[13px] leading-snug break-words">{{ $t->judul }}</div>
                        <div class="text-[11px] font-medium text-slate-500 leading-snug whitespace-normal break-words">
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            {{ $t->jenis }}@if($t->sub_kategori) | {{ $t->sub_kategori }}@endif
                        </div>
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($ringkasanTugas)
                            <div class="text-[11px] text-slate-400 leading-relaxed line-clamp-2 break-words">{{ $ringkasanTugas }}</div>
                        @endif
                    </div>

                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2.5 rounded-xl bg-slate-50/90 border border-slate-100 p-2.5 text-[11px]">
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Lokasi</div>
                            <div class="font-medium text-slate-700 mt-0.5 break-words">{{ $t->lokasi }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">PIC ({{ $picCollection->count() }})</div>
                            <div class="mt-0.5 break-words">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($picCollection->isNotEmpty())
                                    <span class="font-medium text-slate-700">{{ $picNamesText }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </div>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Tanggal</div>
                            <div class="font-mono text-slate-600 tabular-nums mt-0.5">{{ optional($t->tanggal)->format('d/m/Y') }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Batas Waktu</div>
                            <div class="font-mono tabular-nums mt-0.5 {{ $t->status === 'Terlambat' ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                                {{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-medium text-slate-500">Progres Pengerjaan</span>
                            <span class="font-bold text-slate-700 tabular-nums">{{ $t->progres }}%</span>
                        </div>
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $t->progres }}%"></div>
                        </div>
                    </div>

                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2 pt-2.5 border-t border-slate-100">
                        <button
                            type="button"
                            onclick="openTaskDetailModal(this)"
                            data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                            data-judul="{{ $t->judul }}"
                            data-kategori="{{ $t->jenis }}{{ $t->sub_kategori ? ' | ' . $t->sub_kategori : '' }}"
                            data-unit="{{ $t->targetSatker?->nama_satker ?: ($t->targetSatker?->kode_satker ?? '-') }}"
                            data-lokasi="{{ $t->lokasi }}"
                            data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                            data-pic="{{ $picNamesText }}"
                            data-poin="{{ $poinTotal }} Poin{{ $picCollection->count() > 1 ? ' (' . $poinPerOrg . ' / orang)' : '' }}"
                            data-status="{{ $t->status }} ({{ $t->progres }}%)"
                            data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                            data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                            data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                            data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            data-berkas-url="{{ $t->berkas_pendukung_url ?? '' }}"
                            data-berkas-nama="{{ $t->berkas_pendukung_nama ?? '' }}"
                            class="py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs text-center transition"
                        >
                            Detail
                        </button>

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($t->status !== 'Menunggu Penugasan')
                            <button
                                type="button"
                                onclick="openProgressModal(this)"
                                data-action="{{ route('tasks.progress', $t) }}"
                                data-judul="{{ $t->judul }}"
                                data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                data-pic="{{ $picNamesText }}"
                                data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                                data-progres="{{ $t->progres }}"
                                data-deskripsi="{{ $t->deskripsi ?: '' }}"
                                data-catatan="{{ $t->catatan ?? '' }}"
                                data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                                data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            data-berkas-url="{{ $t->berkas_pendukung_url ?? '' }}"
                            data-berkas-nama="{{ $t->berkas_pendukung_nama ?? '' }}"
                                class="py-2 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs text-center transition"
                            >
                                Progres
                            </button>
                        @endif

                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if(!$isStaffOnly)
                            <button
                                type="button"
                                onclick="openEditTaskModal(this)"
                                data-action="{{ route('tasks.update', $t) }}"
                                data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                data-tanggal="{{ optional($t->tanggal)->format('Y-m-d') ?? '' }}"
                                data-jenis="{{ $t->jenis }}"
                                data-sub-kategori="{{ $t->sub_kategori ?? '' }}"
                                data-judul="{{ $t->judul }}"
                                data-lokasi="{{ $t->lokasi }}"
                                data-target-satker="{{ $t->target_satker_id ?? '' }}"
                                data-pic-ids="{{ $picIdsJson }}"
                                data-deadline="{{ $t->deadline ? $t->deadline->format('Y-m-d') : '' }}"
                                data-prioritas="{{ $t->prioritas }}"
                                data-poin="{{ $poinTotal }}"
                                data-status="{{ $t->status }}"
                                data-deskripsi="{{ $t->deskripsi ?? '' }}"
                                data-catatan="{{ $t->catatan ?? '' }}"
                                class="py-2 px-3 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-semibold text-xs text-center transition"
                            >
                                Edit
                            </button>

                            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                            <form action="{{ route('tasks.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini secara permanen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-xs text-center transition">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400 text-xs">Belum ada data penugasan tercatat.</div>
            @endforelse
            <div id="taskFilterEmptyMobile" class="hidden py-10 text-center text-slate-400 text-xs">Tidak ada tugas yang sesuai pencarian atau filter.</div>
        </div>

        {{-- Pembungkus tabel responsif agar dapat digulir horizontal pada layar kecil --}}
        <div class="hidden md:block overflow-x-auto">
            <div class="inline-block min-w-full align-middle">
                {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                <table class="w-full text-left border-collapse">
                    {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 pr-3 min-w-[250px]">Tugas &amp; Keluhan</th>
                            <th class="py-3 px-3">Lokasi</th>
                            <th class="py-3 px-3 min-w-[150px]">PIC</th>
                            <th class="py-3 px-3 whitespace-nowrap">Poin</th>
                            <th class="py-3 px-3 whitespace-nowrap">Jadwal</th>
                            <th class="py-3 px-3 w-[180px]">Progres &amp; Status</th>
                            <th class="py-3 pl-3 text-right whitespace-nowrap w-[1%]">Aksi</th>
                        </tr>
                    </thead>
                    {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                    <tbody id="taskTableBody" class="divide-y divide-slate-100 text-xs">
                        {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                        @forelse($tasks as $t)
                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php
                                // Menyiapkan variabel $barColor untuk kebutuhan tampilan
                                $barColor = match($t->status) {
                                    'Selesai'            => 'bg-emerald-500',
                                    'Terlambat'          => 'bg-rose-500',
                                    'In Progress'        => 'bg-blue-600',
                                    'Menunggu Penugasan' => 'bg-amber-400',
                                    default              => 'bg-indigo-400',
                                };
                                // Menentukan kelas gaya tampilan sesuai kondisi item
                                $badgeClass = match($t->status) {
                                    'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                                    'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default              => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                };
                                // Menyiapkan daftar PIC penanggung jawab tugas
                                $picCollection = $t->allPics();
                                // Menyiapkan daftar PIC penanggung jawab tugas
                                $picNamesText = $t->pic_names;
                                // Menyiapkan daftar PIC penanggung jawab tugas
                                $picIdsJson = json_encode($t->picIds());
                                // Menghitung jumlah data untuk ringkasan indikator
                                $poinTotal = (int) ($t->poin ?? 10);
                                // Menyiapkan variabel $poinPerOrg untuk kebutuhan tampilan
                                $poinPerOrg = $t->poin_per_pic;
                                // Menyiapkan variabel $searchBlob untuk kebutuhan tampilan
                                $searchBlob = mb_strtolower(
                                    ($t->kode_tiket ?? ('TKT-' . $t->id)) . ' ' . $t->judul . ' ' . ($t->sub_kategori ?? '') . ' ' . $t->lokasi . ' ' . $picNamesText . ' ' . ($t->targetSatker?->nama_satker ?? '') . ' ' . ($t->targetSatker?->kode_satker ?? '')
                                );
                                // Menyiapkan variabel $ringkasanTugas untuk kebutuhan tampilan
                                $ringkasanTugas = $t->deskripsi ?: $t->catatan;
                            @endphp
                            <tr class="task-row hover:bg-slate-50/80 transition align-top" data-search="{{ $searchBlob }}" data-status="{{ $t->status }}" data-pic-ids="{{ implode(',', $t->picIds()) }}">
                                <td class="py-3.5 pr-3">
                                    <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                        <span class="font-mono text-[10px] font-bold text-blue-600">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $t->targetSatker?->nama_satker ?: ($t->targetSatker?->kode_satker ?? '-') }}</span>
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($t->foto_keluhan_url)
                                            <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-semibold">Foto Awal</span>
                                        @endif
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($t->foto_selesai_url)
                                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Bukti Foto</span>
                                        @endif
                                    </div>
                                    <div class="font-semibold text-slate-800 leading-snug break-words">{{ $t->judul }}</div>
                                    <div class="text-[11px] font-medium text-slate-500 mt-1 leading-snug whitespace-normal break-words">
                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        {{ $t->jenis }}@if($t->sub_kategori) | {{ $t->sub_kategori }}@endif
                                    </div>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($ringkasanTugas)
                                        <div class="text-[11px] text-slate-400 mt-0.5 leading-relaxed line-clamp-2 break-words" title="{{ $ringkasanTugas }}">
                                            {{ $ringkasanTugas }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 text-slate-600 max-w-[160px]">
                                    <div class="whitespace-normal break-words leading-snug">{{ $t->lokasi }}</div>
                                </td>
                                <td class="py-3.5 px-3 max-w-[190px]">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($picCollection->isNotEmpty())
                                        <div class="flex flex-wrap gap-1">
                                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                            @foreach($picCollection as $picItem)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium text-[11px] leading-tight">
                                                    {{ $picItem->nama }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-slate-400 italic">Belum ditugaskan</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-violet-50 text-violet-700 border border-violet-200/70 font-bold text-[11px] tabular-nums">
                                        {{ $poinTotal }} Pts
                                    </span>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($picCollection->count() > 1)
                                        <div class="text-[10px] text-slate-400 mt-0.5 tabular-nums">{{ $poinPerOrg }} / org</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <div class="font-mono text-[11px] text-slate-600 tabular-nums">{{ optional($t->tanggal)->format('d/m/Y') }}</div>
                                    <div class="font-mono text-[11px] tabular-nums mt-0.5 {{ $t->status === 'Terlambat' ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">
                                        Batas: {{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}
                                    </div>
                                </td>
                                <td class="py-3.5 px-3">
                                    <div class="space-y-1.5 min-w-[165px]">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $badgeClass }}">{{ $t->status }}</span>
                                            <span class="font-bold text-slate-700 tabular-nums text-[11px] shrink-0">{{ $t->progres }}%</span>
                                        </div>
                                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $t->progres }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button
                                            type="button"
                                            onclick="openTaskDetailModal(this)"
                                            data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                            data-judul="{{ $t->judul }}"
                                            data-kategori="{{ $t->jenis }}{{ $t->sub_kategori ? ' | ' . $t->sub_kategori : '' }}"
                                            data-unit="{{ $t->targetSatker?->nama_satker ?: ($t->targetSatker?->kode_satker ?? '-') }}"
                                            data-lokasi="{{ $t->lokasi }}"
                                            data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                                            data-pic="{{ $picNamesText }}"
                                            data-poin="{{ $poinTotal }} Poin{{ $picCollection->count() > 1 ? ' (' . $poinPerOrg . ' / orang)' : '' }}"
                                            data-status="{{ $t->status }} ({{ $t->progres }}%)"
                                            data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                                            data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                                            data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                                            data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            data-berkas-url="{{ $t->berkas_pendukung_url ?? '' }}"
                            data-berkas-nama="{{ $t->berkas_pendukung_nama ?? '' }}"
                                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition"
                                        >
                                            Detail
                                        </button>

                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if($t->status !== 'Menunggu Penugasan')
                                            <button
                                                type="button"
                                                onclick="openProgressModal(this)"
                                                data-action="{{ route('tasks.progress', $t) }}"
                                                data-judul="{{ $t->judul }}"
                                                data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                                data-pic="{{ $picNamesText }}"
                                                data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                                                data-progres="{{ $t->progres }}"
                                                data-deskripsi="{{ $t->deskripsi ?: '' }}"
                                                data-catatan="{{ $t->catatan ?? '' }}"
                                                data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                                                data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            data-berkas-url="{{ $t->berkas_pendukung_url ?? '' }}"
                            data-berkas-nama="{{ $t->berkas_pendukung_nama ?? '' }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition"
                                            >
                                                Progres
                                            </button>
                                        @endif

                                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                        @if(!$isStaffOnly)
                                            <button
                                                type="button"
                                                onclick="openEditTaskModal(this)"
                                                data-action="{{ route('tasks.update', $t) }}"
                                                data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                                data-tanggal="{{ optional($t->tanggal)->format('Y-m-d') ?? '' }}"
                                                data-jenis="{{ $t->jenis }}"
                                                data-sub-kategori="{{ $t->sub_kategori ?? '' }}"
                                                data-judul="{{ $t->judul }}"
                                                data-lokasi="{{ $t->lokasi }}"
                                                data-target-satker="{{ $t->target_satker_id ?? '' }}"
                                                data-pic-ids="{{ $picIdsJson }}"
                                                data-deadline="{{ $t->deadline ? $t->deadline->format('Y-m-d') : '' }}"
                                                data-prioritas="{{ $t->prioritas }}"
                                                data-poin="{{ $poinTotal }}"
                                                data-status="{{ $t->status }}"
                                                data-deskripsi="{{ $t->deskripsi ?? '' }}"
                                                data-catatan="{{ $t->catatan ?? '' }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-semibold text-[11px] transition"
                                            >
                                                Edit
                                            </button>

                                            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                                            <form action="{{ route('tasks.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini secara permanen?')" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-slate-400 text-xs">Belum ada data penugasan tercatat.</td>
                            </tr>
                        @endforelse
                        <tr id="taskFilterEmptyRow" class="hidden">
                            <td colspan="7" class="py-10 text-center text-slate-400 text-xs">Tidak ada tugas yang sesuai pencarian atau filter.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="taskDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-5 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="tdTiket" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm leading-snug break-words">Detail Penugasan &amp; Bukti Foto</div>
            </div>
            <button type="button" onclick="closeTaskDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2">&times;</button>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto text-xs flex-1">
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-1">
                <div id="tdJudul" class="font-bold text-slate-800 text-sm break-words">-</div>
                <div id="tdKategori" class="text-[11px] text-slate-500 break-words">-</div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit &amp; Lokasi</div>
                    <div id="tdLokasi" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Pelapor / Sumber</div>
                    <div id="tdPelapor" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Penanggung Jawab (PIC)</div>
                    <div id="tdPic" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status, Progres &amp; Poin</div>
                    <div id="tdStatus" class="font-semibold text-blue-700 mt-1">-</div>
                    <div id="tdPoin" class="text-[11px] font-bold text-violet-700 mt-0.5">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Uraian Keluhan / Instruksi Awal</div>
                    <div id="tdDeskripsi" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Hasil Penanganan</div>
                    <div id="tdCatatan" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200/80 bg-slate-50/40 p-3 space-y-2 flex flex-col">
                    <div class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Foto Kondisi Awal (Before)</div>
                    <div id="tdFotoKeluhanBox" class="flex-1 flex flex-col justify-center"></div>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/30 p-3 space-y-2 flex flex-col">
                    <div class="text-[10px] font-bold uppercase tracking-wide text-emerald-700">Foto Bukti Progres / Selesai</div>
                    <div id="tdFotoSelesaiBox" class="flex-1 flex flex-col justify-center"></div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3 space-y-2">
                <div class="text-[10px] font-bold uppercase tracking-wide text-slate-500">Berkas / Surat Pendukung</div>
                <div id="tdBerkasBox" class="text-slate-400 italic text-[11px]">Tidak ada berkas pendukung yang dilampirkan.</div>
            </div>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
            <button type="button" onclick="closeTaskDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold text-xs">Tutup</button>
        </div>
    </div>
</div>

{{-- Modal Pratinjau Foto Layar Penuh (Lightbox) --}}
<div id="taskPhotoLightbox" onclick="if(event.target === this) closeTaskPhotoLightbox()" class="fixed inset-0 z-[80] hidden items-center justify-center bg-slate-950/85 backdrop-blur-sm p-4 sm:p-6">
    <div class="w-full max-w-4xl max-h-[92vh] flex flex-col items-center gap-3">
        <div class="w-full flex items-center justify-between gap-3 text-white">
            <div id="taskPhotoLightboxTitle" class="text-xs sm:text-sm font-semibold text-slate-100">Pratinjau Foto</div>
            <div class="flex items-center gap-2 shrink-0">
                <a id="taskPhotoLightboxOpen" href="#" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Buka Tab Baru</a>
                <button type="button" onclick="closeTaskPhotoLightbox()" class="px-3 py-1.5 rounded-lg bg-white/15 hover:bg-rose-500/80 text-white text-xs font-semibold transition">Tutup</button>
            </div>
        </div>
        <div class="w-full flex-1 min-h-0 flex items-center justify-center bg-slate-900/70 rounded-2xl border border-white/10 p-2 sm:p-3 overflow-hidden">
            <img id="taskPhotoLightboxImg" src="" alt="Pratinjau foto penuh" class="max-w-full max-h-[78vh] object-contain rounded-xl">
        </div>
    </div>
</div>

{{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
@if(!$isStaffOnly)
{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="editTaskModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl max-h-[92vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-5 py-3.5 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="etSubtitle" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm leading-tight">Edit Penugasan</div>
            </div>
            <button type="button" onclick="closeEditTaskModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2 transition" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="editTaskForm" method="POST" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf
            @method('PUT')

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="p-5 overflow-y-auto flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Tanggal *</label>
                    <input id="etTanggal" type="date" name="tanggal" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Deadline *</label>
                    <input id="etDeadline" type="date" name="deadline" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Kategori *</label>
                    <select id="etJenis" name="jenis" required class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white outline-none focus:border-blue-500">
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}">{{ $kat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Topik / Jenis Keluhan</label>
                    <select id="etSubKategori" name="sub_kategori" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white outline-none focus:border-blue-500">
                        <option value="">-- Pilih Topik --</option>
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($subKategoriList as $sk)
                            <option value="{{ $sk }}">{{ $sk }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Judul Tugas *</label>
                    <input id="etJudul" type="text" name="judul" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Lokasi *</label>
                    <input id="etLokasi" type="text" name="lokasi" required class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500">
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Unit Tujuan</label>
                    <select id="etSatker" name="target_satker_id" onchange="filterEditModalPics(true)" class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white outline-none focus:border-blue-500">
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($satkers as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_satker ?: $s->kode_satker }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Prioritas *</label>
                    <select id="etPrioritas" name="prioritas" required class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white outline-none focus:border-blue-500">
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($prioritasList as $pr)
                            <option value="{{ $pr }}">{{ $pr }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Poin Tugas &amp; Status *</label>
                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 gap-2">
                        <input id="etPoin" type="number" name="poin" min="1" max="1000" required class="w-full rounded-xl border border-slate-200 px-3 py-2 font-semibold tabular-nums outline-none focus:border-blue-500">
                        <select id="etStatus" name="status" required class="w-full rounded-xl border border-slate-200 px-3 py-2 bg-white outline-none focus:border-blue-500">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($statusFilterOptions as $stOpt)
                                <option value="{{ $stOpt }}">{{ $stOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="sm:col-span-2 min-w-0">
                    <div class="flex items-center justify-between gap-2 mb-1">
                        <label class="font-semibold text-slate-700">PIC Penanggung Jawab * <span class="font-normal text-slate-400">(Multi-PIC)</span></label>
                        <span id="editPicCountBadge" class="px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[10px] font-bold tabular-nums">0 dipilih</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50/60 p-2 space-y-2">
                        <input
                            id="editPicSearchInput"
                            type="text"
                            placeholder="Cari nama PIC pada unit terpilih..."
                            oninput="filterEditModalPics(false)"
                            class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] outline-none focus:border-blue-500"
                        >
                        <div id="editPicList" class="max-h-36 overflow-y-auto space-y-1 pr-1">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($picList as $p)
                                @php
                                    $epSatkerIds = $p->roleUsers->pluck('satker_id')->push($p->satker_id)->filter()->map(fn ($id) => (int) $id)->unique()->values()->implode(',');
                                @endphp
                                <label class="pic-check-item flex items-start sm:items-center gap-2.5 px-2.5 py-2 rounded-lg hover:bg-white cursor-pointer transition" data-satker-ids="{{ $epSatkerIds }}" data-name="{{ mb_strtolower($p->nama . ' ' . $p->satker_name) }}">
                                    <input
                                        type="checkbox"
                                        name="pic_user_ids[]"
                                        value="{{ $p->id }}"
                                        onchange="updatePicCount('editPicList', 'editPicCountBadge')"
                                        class="et-pic-checkbox mt-0.5 sm:mt-0 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 shrink-0"
                                    >
                                    <div class="min-w-0 flex-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 sm:gap-2.5">
                                        <span class="font-medium text-slate-700 leading-snug break-words">
                                            {{ $p->nama }}
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if((int)$p->id === (int)$user->id)
                                                <span class="ml-1 px-1.5 py-0.5 rounded bg-blue-100 text-blue-700 text-[10px] font-bold">Saya</span>
                                            @endif
                                        </span>
                                        <span class="inline-block self-start sm:self-auto px-2 py-0.5 rounded-md bg-slate-100 text-slate-500 text-[10px] font-medium leading-snug break-words sm:text-right sm:max-w-[52%]">{{ $p->satker_name }}</span>
                                    </div>
                                </label>
                            @endforeach
                            <div id="editPicEmptyState" class="hidden px-2 py-2 text-[11px] text-slate-400 italic text-center">
                                Belum ada PIC aktif yang sesuai dengan unit tujuan terpilih.
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:col-span-2 min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Uraian Detail Tugas</label>
                    <textarea id="etDeskripsi" name="deskripsi" rows="2" class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500"></textarea>
                </div>
                <div class="sm:col-span-2 min-w-0">
                    <label class="block font-semibold text-slate-700 mb-1">Catatan Penanganan</label>
                    <textarea id="etCatatan" name="catatan" rows="2" class="w-full rounded-xl border border-slate-200 px-3 py-2 outline-none focus:border-blue-500"></textarea>
                </div>
            </div>

            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEditTaskModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endif

<style>
    @keyframes pmModalIn {
        0% { opacity: 0; transform: translateY(10px) scale(0.98); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes pmBarShimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(220%); }
    }
    @keyframes pmGentleShake {
        0%, 100% { transform: translateX(0); }
        20% { transform: translateX(-5px); }
        40% { transform: translateX(5px); }
        60% { transform: translateX(-3px); }
        80% { transform: translateX(3px); }
    }
    .pm-modal-card {
        animation: pmModalIn 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        max-height: 78vh;
        max-height: calc(100svh - 2.5rem);
        max-height: calc(100dvh - 2.5rem);
    }
    @media (min-width: 640px) {
        .pm-modal-card {
            max-height: 90vh;
            max-height: calc(100dvh - 3rem);
        }
    }
    .pm-btn-sheen::after {
        content: "";
        position: absolute;
        top: 0;
        left: -75%;
        width: 50%;
        height: 100%;
        background: linear-gradient(110deg, transparent, rgba(255, 255, 255, 0.22), transparent);
        transform: skewX(-20deg);
        transition: left 0.55s ease;
        pointer-events: none;
    }
    .pm-btn-sheen:hover::after {
        left: 130%;
    }
    .pm-bar-sheen::after {
        content: "";
        position: absolute;
        inset: 0;
        width: 45%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.38), transparent);
        animation: pmBarShimmer 2.1s infinite ease-in-out;
    }
    .pm-shake {
        animation: pmGentleShake 0.38s ease-in-out;
    }
</style>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="progressModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="pm-modal-card my-auto bg-white w-full max-w-xl rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden flex flex-col">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-4 py-3 sm:px-5 sm:py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="pointer-events-none absolute -top-12 -right-10 w-40 h-40 rounded-full bg-sky-300/15 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-10 left-12 w-32 h-32 rounded-full bg-indigo-400/15 blur-2xl"></div>
            <div class="relative flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-white/10 border border-white/15 backdrop-blur-sm flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4 text-sky-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="min-w-0">
                    <div class="font-display font-bold text-sm sm:text-[15px] leading-tight tracking-tight">Perbarui Progres Tugas</div>
                    <div id="pmSubtitle" class="text-[11px] text-sky-100/90 leading-snug break-words mt-0.5">-</div>
                </div>
            </div>
            <button type="button" onclick="closeProgressModal()" class="relative w-8 h-8 rounded-xl text-white/80 hover:text-white hover:bg-white/15 flex items-center justify-center text-lg leading-none transition shrink-0" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="progressModalForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf
            @method('PATCH')
            <input type="hidden" name="checklist_submitted" value="1">

            <div class="p-3 sm:p-5 space-y-2.5 sm:space-y-4 overflow-y-auto overscroll-contain flex-1">
                <div id="pmSubmitAlert" class="hidden rounded-xl bg-rose-50/90 border border-rose-200 px-3.5 py-2.5 text-rose-700 font-medium text-xs leading-relaxed"></div>

                <div class="rounded-xl bg-slate-50/90 border border-slate-200/80 border-l-4 border-l-[#1b3b6f] px-3.5 py-2.5 sm:px-4 sm:py-3 space-y-1">
                    <div id="pmJudul" class="font-bold text-slate-800 text-[13px] leading-snug break-words">-</div>
                    <div id="pmMeta" class="text-[11px] text-slate-500 break-words">-</div>
                    <div id="pmDeskripsiBox" class="hidden pt-1.5 mt-1.5 border-t border-slate-200/70 text-[11px] text-slate-600 leading-relaxed break-words"></div>
                    <div id="pmFotoAwalLink" class="hidden pt-1"></div>
                </div>

                <div class="rounded-xl bg-white border border-slate-200/80 px-3.5 py-3 space-y-2 shadow-2xs">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="font-semibold text-slate-700">Estimasi Progres Otomatis</span>
                        <div class="flex items-center gap-2">
                            <span id="pmStatusBadge" class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">{{ $defaultStatusAwal ?? 'Ditugaskan' }}</span>
                            <span id="pmPercentText" class="font-bold text-[#1b3b6f] tabular-nums text-sm">0%</span>
                        </div>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 ring-1 ring-inset ring-slate-200/70 overflow-hidden">
                        <div id="pmBarFill" class="relative h-full rounded-full bg-gradient-to-r from-[#1b3b6f] to-sky-500 transition-all duration-300 ease-out overflow-hidden" style="width: 0%"></div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex flex-wrap items-center justify-between gap-1">
                        <span class="font-semibold text-slate-700">Centang Tahapan Selesai</span>
                        <span class="text-[11px] text-slate-400">25% per tahap</span>
                    </div>
                    {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                    @php
                        // Menyiapkan variabel $stageLabels untuk kebutuhan tampilan
                        $stageLabels = [
                            1 => ['Tahap 1', 'Identifikasi dan analisis kendala'],
                            2 => ['Tahap 2', 'Penanganan dan pengerjaan teknis'],
                            3 => ['Tahap 3', 'Pengujian dan verifikasi hasil'],
                            4 => ['Tahap 4', 'Finalisasi dan penyelesaian tugas'],
                        ];
                    @endphp
                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-2.5">
                        {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                        @foreach($stageLabels as $idx => [$kode, $ket])
                            <label data-stage="{{ $idx }}" class="pm-stage-card group flex items-start gap-2.5 p-2.5 sm:p-3 rounded-xl border border-slate-200 bg-white hover:border-[#2b4c7e]/50 hover:bg-slate-50/70 hover:-translate-y-0.5 hover:shadow-sm cursor-pointer transition-all duration-200">
                                <input
                                    type="checkbox"
                                    name="steps[]"
                                    value="{{ $idx }}"
                                    onchange="recalcProgressPreview()"
                                    class="pm-step-checkbox mt-0.5 w-4 h-4 rounded border-slate-300 text-[#1b3b6f] focus:ring-[#2b4c7e] shrink-0"
                                >
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-1.5">
                                        <span class="font-semibold text-slate-800">{{ $kode }}</span>
                                        <span class="pm-stage-pill px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-500 transition-colors">+25%</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 leading-snug mt-0.5 break-words">{{ $ket }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div id="pmEvidenceWrap" class="rounded-xl border border-slate-200/90 p-3.5 space-y-2.5 bg-slate-50/75 transition-all duration-200">
                    <div class="flex flex-wrap items-center justify-between gap-1.5">
                        <label for="pmFotoSelesai" class="font-semibold text-slate-700 leading-snug">
                            Foto Bukti Progres / Penyelesaian
                        </label>
                        <span id="pmFotoReqBadge" class="text-[10px] font-medium text-slate-500">Opsional untuk Tahap 1-3 (wajib saat Tahap 4)</span>
                    </div>
                    <input
                        id="pmFotoSelesai"
                        type="file"
                        name="foto_selesai"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="previewProgressPhoto(this)"
                        class="hidden"
                    >
                    <div id="pmExistingFotoInfo" class="hidden rounded-lg bg-emerald-50/80 border border-emerald-200/80 px-3 py-2 text-[11px] text-emerald-800 font-medium leading-snug break-words"></div>
                    <div
                        id="pmFotoDropzone"
                        onclick="document.getElementById('pmFotoSelesai').click()"
                        class="group rounded-xl border border-dashed border-slate-300 hover:border-[#2b4c7e] bg-white hover:bg-[#f4f7fc] p-3 transition-all duration-200 cursor-pointer flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                    >
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] group-hover:bg-[#1b3b6f] group-hover:text-white group-hover:border-[#1b3b6f] flex items-center justify-center transition-colors duration-200 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-700 text-xs leading-snug">Pilih foto bukti progres atau penyelesaian</div>
                                <div class="text-[10px] text-slate-400 leading-snug mt-0.5">JPG, PNG, WEBP maks. 20 MB (kompresi otomatis)</div>
                            </div>
                        </div>
                        <span class="px-3.5 py-1.5 rounded-lg bg-[#1b3b6f] group-hover:bg-[#0f2547] text-white font-semibold text-[11px] text-center transition-colors duration-200 shrink-0">Pilih Foto</span>
                    </div>
                    <div id="pmNewFotoPreviewWrap" class="hidden rounded-xl border border-slate-200 bg-white p-3">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <button type="button" onclick="openTaskLightbox(document.getElementById('pmNewFotoPreview').src)" class="relative w-full sm:w-20 h-32 sm:h-20 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                                <img id="pmNewFotoPreview" src="" alt="Pratinjau foto selesai" class="w-full h-full object-contain p-1">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/75 text-white text-[9px]">Perbesar</span>
                            </button>
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                    Siap disimpan
                                </div>
                                <div id="pmNewFotoName" class="font-semibold text-slate-800 text-xs leading-snug break-all">-</div>
                                <div id="pmNewFotoMeta" class="text-[10px] text-slate-500">-</div>
                            </div>
                            <div class="flex items-center gap-2 sm:flex-col sm:items-stretch sm:w-24 shrink-0">
                                <button type="button" onclick="document.getElementById('pmFotoSelesai').click()" class="flex-1 sm:flex-none px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-[#1b3b6f] border border-slate-200 font-semibold text-[11px] text-center transition">Ganti</button>
                                <button type="button" onclick="clearProgressPhoto()" class="flex-1 sm:flex-none px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-rose-50 text-rose-600 border border-slate-200 font-semibold text-[11px] text-center transition">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <div id="pmFotoError" class="hidden rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-700"></div>
                </div>

                <div>
                    <label for="pmCatatan" class="block font-semibold text-slate-700 mb-1.5">
                        Catatan Hasil Penanganan <span id="pmCatatanReqBadge" class="text-[10px] font-normal text-slate-400">(Wajib saat 100% Selesai)</span>
                    </label>
                    <textarea id="pmCatatan" name="catatan" rows="2" placeholder="Jelaskan tindakan perbaikan yang sudah dilakukan..." class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-xs outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition resize-none"></textarea>
                </div>
            </div>

            <div class="px-4 py-3 sm:px-5 sm:py-3.5 bg-slate-50/95 border-t border-slate-200/80 flex items-center justify-end gap-2.5 shrink-0">
                <button type="button" onclick="closeProgressModal()" class="flex-1 sm:flex-none px-4 py-2.5 sm:py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 hover:text-slate-800 font-semibold text-center transition">Batal</button>
                <button id="pmSubmitBtn" type="submit" class="flex-1 sm:flex-none px-5 py-2.5 sm:py-2 rounded-xl bg-gradient-to-r from-[#0f2547] to-[#2b4c7e] hover:from-[#0b1c36] hover:to-[#1b3b6f] text-white font-semibold text-center shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">Simpan Progres</button>
            </div>
        </form>
    </div>
</div>

<div id="taskImageLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4" onclick="closeTaskLightbox()">
    <div class="relative max-w-3xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeTaskLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="taskLightboxImg" src="" alt="Pratinjau gambar penuh" class="max-h-[80vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    let currentHasExistingFinishPhoto = false;
    const DEFAULT_STATUS_AWAL = @json($defaultStatusAwal ?? 'Ditugaskan');

    // Menjalankan fungsi applyPanelState untuk mendukung interaksi antarmuka
    function applyPanelState(btn, collapsed) {
        const targetId = btn.dataset.collapseToggle;
        const body = document.getElementById(targetId);
        if (!body) return;
        body.classList.toggle('hidden', collapsed);
        const label = btn.querySelector('.toggle-label');
        const chevron = btn.querySelector('.toggle-chevron');
        if (label) label.textContent = collapsed ? 'Tampilkan' : 'Sembunyikan';
        if (chevron) chevron.classList.toggle('rotate-180', collapsed);
    }

    // Mengubah status tampil atau sembunyi pada komponen antarmuka
    function toggleTaskPanel(btn) {
        const targetId = btn.dataset.collapseToggle;
        const body = document.getElementById(targetId);
        if (!body) return;
        const willCollapse = !body.classList.contains('hidden');
        applyPanelState(btn, willCollapse);
        if (btn.dataset.storageKey) {
            try {
                localStorage.setItem(btn.dataset.storageKey, willCollapse ? '1' : '0');
            } catch (e) {}
        }
    }

    // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-collapse-toggle]').forEach((btn) => {
            const key = btn.dataset.storageKey;
            if (!key) return;
            try {
                if (localStorage.getItem(key) === '1') {
                    applyPanelState(btn, true);
                }
            } catch (e) {}
        });
        updatePicCount('createPicList', 'createPicCountBadge');
        document.querySelectorAll('select[data-incoming-satker]').forEach((sel) => {
            filterIncomingPics(sel, false);
        });
    });


    // Menyaring daftar PIC pada panel Laporan Masuk berdasarkan Unit Tujuan yang dipilih
    function filterIncomingPics(selectEl, uncheckHidden = true) {
        if (!selectEl) return;
        const form = selectEl.closest('form');
        const list = form ? form.querySelector('[data-incoming-pic-list]') : null;
        if (!list) return;

        const selectedSatkerId = String(selectEl.value || '').trim();
        let visibleCount = 0;

        list.querySelectorAll('[data-incoming-pic-item]').forEach((item) => {
            const satkerIds = (item.dataset.satkerIds || '')
                .split(',')
                .map((id) => id.trim())
                .filter(Boolean);
            const match = !selectedSatkerId || satkerIds.includes(selectedSatkerId);
            item.classList.toggle('hidden', !match);
            if (!match && uncheckHidden) {
                const cb = item.querySelector('input[type="checkbox"]');
                if (cb) cb.checked = false;
            }
            if (match) visibleCount++;
        });

        const emptyEl = list.querySelector('[data-incoming-pic-empty]');
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
        updateIncomingProcessBtn(form);
    }

    // Memperbarui teks dan aksen warna tombol Proses sesuai jumlah PIC terpilih pada laporan masuk
    function updateIncomingProcessBtn(form) {
        if (!form) return;
        const btn = form.querySelector('[data-process-btn]');
        const label = form.querySelector('[data-process-label]');
        if (!btn || !label) return;
        const checkedCount = form.querySelectorAll('input[name="pic_user_ids[]"]:checked').length;

        if (checkedCount > 0) {
            label.textContent = 'Proses (' + checkedCount + ' PIC)';
            btn.className = 'pm-btn-sheen group relative overflow-hidden w-full sm:w-auto sm:min-w-[165px] py-2.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#144c5e] to-emerald-600 hover:from-[#0b1c36] hover:via-[#0f3f4f] hover:to-emerald-700 text-white font-semibold text-xs shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 inline-flex items-center justify-center gap-2 shrink-0';
        } else {
            label.textContent = 'Proses';
            btn.className = 'pm-btn-sheen group relative overflow-hidden w-full sm:w-auto sm:min-w-[165px] py-2.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold text-xs shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 inline-flex items-center justify-center gap-2 shrink-0';
        }
    }

    document.querySelectorAll('form[data-incoming-assign-form]').forEach((form) => {
        updateIncomingProcessBtn(form);
        form.addEventListener('submit', () => {
            const btn = form.querySelector('[data-process-btn]');
            const label = form.querySelector('[data-process-label]');
            const icon = form.querySelector('[data-process-icon]');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-wait');
            }
            if (icon) {
                icon.outerHTML = '<svg class="w-3.5 h-3.5 animate-spin text-sky-200 shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';
            }
            if (label) label.textContent = 'Memproses...';
        });
    });

    // Menyaring daftar PIC pada modal Edit Tugas berdasarkan Unit Tujuan dan pencarian nama
    function filterEditModalPics(uncheckHidden = false) {
        const satkerSelect = document.getElementById('etSatker');
        const searchInput = document.getElementById('editPicSearchInput');
        const list = document.getElementById('editPicList');
        if (!list) return;

        const selectedSatkerId = String(satkerSelect?.value || '').trim();
        const keyword = (searchInput?.value || '').toLowerCase().trim();
        let visibleCount = 0;

        list.querySelectorAll('.pic-check-item').forEach((item) => {
            const satkerIds = (item.dataset.satkerIds || '')
                .split(',')
                .map((id) => id.trim())
                .filter(Boolean);
            const name = item.dataset.name || '';
            const matchSatker = !selectedSatkerId || satkerIds.includes(selectedSatkerId);
            const matchName = !keyword || name.includes(keyword);
            const cb = item.querySelector('input[type="checkbox"]');

            if (!matchSatker && uncheckHidden && cb) {
                cb.checked = false;
            }

            const show = (matchSatker || (cb && cb.checked && !uncheckHidden)) && matchName;
            item.classList.toggle('hidden', !show);
            if (show) visibleCount++;
        });

        const emptyEl = document.getElementById('editPicEmptyState');
        if (emptyEl) {
            emptyEl.classList.toggle('hidden', visibleCount > 0);
        }
        updatePicCount('editPicList', 'editPicCountBadge');
    }

    // Menyaring daftar data secara langsung berdasarkan pencarian atau filter
    function filterPicChecklist(input, listId) {
        const q = (input.value || '').toLowerCase().trim();
        document.querySelectorAll(`#${listId} .pic-check-item`).forEach((item) => {
            const name = item.dataset.name || '';
            item.classList.toggle('hidden', Boolean(q) && !name.includes(q));
        });
    }

    // Mengelola pilihan dan penghitungan daftar centang PIC
    function updatePicCount(listId, badgeId) {
        const list = document.getElementById(listId);
        const badge = document.getElementById(badgeId);
        if (!list || !badge) return;
        const count = list.querySelectorAll('input[type="checkbox"]:checked').length;
        badge.textContent = `${count} dipilih`;
    }

    // Menyaring daftar tugas secara langsung berdasarkan kata kunci, PIC, dan status
    function filterTaskRows() {
        const keyword = (document.getElementById('taskSearchInput')?.value || '').toLowerCase().trim();
        const status  = document.getElementById('taskStatusFilter')?.value || '';
        const picId   = document.getElementById('taskPicFilter')?.value || '';
        const rows    = document.querySelectorAll('#taskTableBody .task-row');
        const cards   = document.querySelectorAll('#taskMobileList .task-card');
        let visible   = 0;

        const matchesPic = (el) => {
            if (!picId) return true;
            const ids = (el.dataset.picIds || '').split(',').map((s) => s.trim()).filter(Boolean);
            return ids.includes(picId);
        };

        rows.forEach((row) => {
            const matchText   = !keyword || (row.dataset.search || '').includes(keyword);
            const matchStatus = !status || (row.dataset.status || '') === status;
            const show        = matchText && matchStatus && matchesPic(row);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        cards.forEach((card) => {
            const matchText   = !keyword || (card.dataset.search || '').includes(keyword);
            const matchStatus = !status || (card.dataset.status || '') === status;
            card.style.display = (matchText && matchStatus && matchesPic(card)) ? '' : 'none';
        });

        const totalCount = rows.length || cards.length;
        const badge = document.getElementById('taskCountBadge');
        if (badge) {
            badge.textContent = (keyword || status || picId)
                ? `${visible} dari ${totalCount} Tugas`
                : `${totalCount} Tugas`;
        }

        const emptyRow = document.getElementById('taskFilterEmptyRow');
        if (emptyRow) emptyRow.classList.toggle('hidden', totalCount === 0 || visible > 0);

        const emptyMobile = document.getElementById('taskFilterEmptyMobile');
        if (emptyMobile) emptyMobile.classList.toggle('hidden', totalCount === 0 || visible > 0);

        const exportBtn = document.getElementById('taskExportCsvBtn');
        if (exportBtn) {
            const baseUrl = exportBtn.dataset.baseUrl || exportBtn.getAttribute('href');
            const params = new URLSearchParams();
            if (keyword) params.set('q', keyword);
            if (status) params.set('status', status);
            if (picId) params.set('pic_user_id', picId);
            const qs = params.toString();
            exportBtn.href = qs ? `${baseUrl}?${qs}` : baseUrl;
        }
    }

    function openTaskPhotoLightbox(url, title) {
        const lb = document.getElementById('taskPhotoLightbox');
        const img = document.getElementById('taskPhotoLightboxImg');
        const label = document.getElementById('taskPhotoLightboxTitle');
        const openLink = document.getElementById('taskPhotoLightboxOpen');
        if (!lb || !img) return;
        img.src = url;
        if (label) label.textContent = title || 'Pratinjau Foto';
        if (openLink) openLink.href = url;
        lb.classList.remove('hidden');
        lb.classList.add('flex');
    }

    function closeTaskPhotoLightbox() {
        const lb = document.getElementById('taskPhotoLightbox');
        if (!lb) return;
        lb.classList.add('hidden');
        lb.classList.remove('flex');
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeTaskPhotoLightbox();
        }
    });

    // Menampilkan pratinjau foto utuh (object-contain) beserta tombol pratinjau penuh
    function renderDetailPhoto(containerId, url, emptyText, labelTitle) {
        const box = document.getElementById(containerId);
        if (!box) return;
        if (url) {
            const safeUrl = url.replace(/"/g, '&quot;');
            const safeTitle = (labelTitle || 'Pratinjau Foto').replace(/'/g, "\'");
            box.innerHTML = `
                <div class="space-y-2">
                    <button type="button" onclick="openTaskPhotoLightbox('${safeUrl.replace(/'/g, "\'")}', '${safeTitle}')" class="w-full h-44 sm:h-48 rounded-xl bg-white border border-slate-200/90 p-2 flex items-center justify-center overflow-hidden hover:border-blue-400 transition group cursor-zoom-in">
                        <img src="${safeUrl}" alt="${safeTitle}" class="max-w-full max-h-full object-contain rounded-lg group-hover:scale-[1.02] transition">
                    </button>
                    <div class="flex items-center justify-between gap-2">
                        <button type="button" onclick="openTaskPhotoLightbox('${safeUrl.replace(/'/g, "\'")}', '${safeTitle}')" class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-[11px] font-semibold transition">
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/></svg>
                            <span>Perbesar Foto</span>
                        </button>
                        <a href="${safeUrl}" target="_blank" rel="noopener" class="text-[11px] font-semibold text-slate-500 hover:text-blue-600 transition">Buka Tab Baru</a>
                    </div>
                </div>`;
        } else {
            box.innerHTML = `<div class="h-28 sm:h-44 rounded-xl border border-dashed border-slate-200 bg-white/70 flex items-center justify-center p-4 text-center text-slate-400 text-[11px]">${emptyText}</div>`;
        }
    }

    // Membuka jendela modal dan memuat data terkait
    function openTaskDetailModal(btn) {
        document.getElementById('tdTiket').textContent     = btn.dataset.tiket || '-';
        document.getElementById('tdJudul').textContent     = btn.dataset.judul || '-';
        document.getElementById('tdKategori').textContent  = btn.dataset.kategori || '-';
        document.getElementById('tdLokasi').textContent    = (btn.dataset.unit || '-') + ' — ' + (btn.dataset.lokasi || '-');
        document.getElementById('tdPelapor').textContent   = btn.dataset.pelapor || '-';
        document.getElementById('tdPic').textContent       = btn.dataset.pic || '-';
        document.getElementById('tdStatus').textContent    = btn.dataset.status || '-';
        document.getElementById('tdPoin').textContent      = btn.dataset.poin || '-';
        document.getElementById('tdDeskripsi').textContent = btn.dataset.deskripsi || '-';
        document.getElementById('tdCatatan').textContent   = btn.dataset.catatan || '-';

        renderDetailPhoto('tdFotoKeluhanBox', btn.dataset.fotoKeluhan, 'Tidak ada foto kondisi awal.', 'Foto Kondisi Awal (Before)');
        renderDetailPhoto('tdFotoSelesaiBox', btn.dataset.fotoSelesai, 'Belum ada foto bukti penyelesaian.', 'Foto Bukti Progres / Selesai');

        const berkasBox = document.getElementById('tdBerkasBox');
        if (berkasBox) {
            const bUrl = btn.dataset.berkasUrl || '';
            const bName = btn.dataset.berkasNama || 'Berkas Pendukung';
            if (bUrl) {
                const safeUrl = bUrl.replace(/"/g, '&quot;');
                const safeName = bName.replace(/</g, '&lt;').replace(/>/g, '&gt;');
                berkasBox.innerHTML = `<div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-xl border border-slate-200 px-3 py-2.5"><div class="min-w-0 flex-1"><div class="text-xs font-semibold text-slate-700 break-all">${safeName}</div></div><a href="${safeUrl}" target="_blank" rel="noopener" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition shrink-0">Buka / Unduh</a></div>`;
            } else {
                berkasBox.innerHTML = '<span class="text-slate-400 italic text-[11px]">Tidak ada berkas pendukung yang dilampirkan.</span>';
            }
        }

        const modal = document.getElementById('taskDetailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeTaskDetailModal() {
        const modal = document.getElementById('taskDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Menjalankan fungsi ensureSelectValue untuk mendukung interaksi antarmuka
    function ensureSelectValue(selectEl, val) {
        if (!selectEl || !val) return;
        const exists = Array.from(selectEl.options).some((opt) => opt.value === val);
        if (!exists) {
            const opt = document.createElement('option');
            opt.value = val;
            opt.textContent = val;
            selectEl.appendChild(opt);
        }
        selectEl.value = val;
    }

    // Membuka jendela modal dan memuat data terkait
    function openEditTaskModal(btn) {
        const modal = document.getElementById('editTaskModal');
        const form = document.getElementById('editTaskForm');
        if (!modal || !form) return;

        form.action = btn.dataset.action || '';
        document.getElementById('etSubtitle').textContent  = btn.dataset.tiket || '-';
        document.getElementById('etTanggal').value         = btn.dataset.tanggal || '';
        document.getElementById('etDeadline').value        = btn.dataset.deadline || '';
        document.getElementById('etJudul').value           = btn.dataset.judul || '';
        document.getElementById('etLokasi').value          = btn.dataset.lokasi || '';
        document.getElementById('etPoin').value            = btn.dataset.poin || '10';
        document.getElementById('etDeskripsi').value       = btn.dataset.deskripsi || '';
        document.getElementById('etCatatan').value         = btn.dataset.catatan || '';

        ensureSelectValue(document.getElementById('etJenis'), btn.dataset.jenis || '');
        ensureSelectValue(document.getElementById('etSubKategori'), btn.dataset.subKategori || '');
        ensureSelectValue(document.getElementById('etPrioritas'), btn.dataset.prioritas || 'Sedang');
        ensureSelectValue(document.getElementById('etStatus'), btn.dataset.status || DEFAULT_STATUS_AWAL);
        if (btn.dataset.targetSatker) {
            document.getElementById('etSatker').value = btn.dataset.targetSatker;
        }

        let selectedIds = [];
        try {
            selectedIds = JSON.parse(btn.dataset.picIds || '[]').map((id) => String(id));
        } catch (e) {
            selectedIds = [];
        }

        const editSearch = document.getElementById('editPicSearchInput');
        if (editSearch) editSearch.value = '';
        document.querySelectorAll('#editPicList .et-pic-checkbox').forEach((cb) => {
            cb.checked = selectedIds.includes(String(cb.value));
        });
        filterEditModalPics(false);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeEditTaskModal() {
        const modal = document.getElementById('editTaskModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    const TASK_ALLOWED_IMG = ['image/jpeg', 'image/png', 'image/webp'];
    const TASK_MAX_IMG_BYTES = 20 * 1024 * 1024;
    const TASK_TARGET_UPLOAD_BYTES = 700 * 1024;

    // Mengonversi ukuran berkas dari byte ke satuan KB atau MB
    function formatTaskBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    // Memvalidasi format dan batas ukuran foto maksimal 20 MB
    function validateTaskImage(file) {
        if (!file) return null;
        if (!TASK_ALLOWED_IMG.includes(file.type)) return 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.';
        if (file.size > TASK_MAX_IMG_BYTES) return 'Ukuran foto melebihi 20 MB. Pilih file lebih kecil.';
        return null;
    }

    // Mengubah canvas menjadi Blob JPEG secara asynchronous
    function canvasToJpegBlob(canvas, quality) {
        return new Promise((resolve) => canvas.toBlob((blob) => resolve(blob), 'image/jpeg', quality));
    }

    // Mengompresi foto di sisi browser agar ukuran upload aman di bawah batas server
    async function compressTaskImageFile(file, maxBytes = TASK_TARGET_UPLOAD_BYTES) {
        const originalSize = file.size;
        if (originalSize <= maxBytes) {
            return { file, compressed: false, originalSize };
        }

        const objectUrl = URL.createObjectURL(file);
        try {
            const imgEl = await new Promise((resolve, reject) => {
                const im = new Image();
                im.onload = () => resolve(im);
                im.onerror = () => reject(new Error('Gagal membaca gambar.'));
                im.src = objectUrl;
            });

            const dimSteps = [1600, 1280, 960, 720];
            const qualitySteps = [0.82, 0.68, 0.54, 0.42];
            let bestBlob = null;

            for (const maxDim of dimSteps) {
                const ratio = Math.min(1, maxDim / Math.max(imgEl.naturalWidth || 1, imgEl.naturalHeight || 1));
                const targetW = Math.max(1, Math.round((imgEl.naturalWidth || 1) * ratio));
                const targetH = Math.max(1, Math.round((imgEl.naturalHeight || 1) * ratio));

                const canvas = document.createElement('canvas');
                canvas.width = targetW;
                canvas.height = targetH;
                const ctx = canvas.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, targetW, targetH);
                ctx.drawImage(imgEl, 0, 0, targetW, targetH);

                for (const q of qualitySteps) {
                    const blob = await canvasToJpegBlob(canvas, q);
                    if (!blob) continue;
                    if (!bestBlob || blob.size < bestBlob.size) {
                        bestBlob = blob;
                    }
                    if (blob.size <= maxBytes) {
                        const baseName = file.name.replace(/\.[^.]+$/, '') || 'foto-tugas';
                        const compressedFile = new File([blob], baseName + '.jpg', {
                            type: 'image/jpeg',
                            lastModified: Date.now(),
                        });
                        return { file: compressedFile, compressed: true, originalSize };
                    }
                }
            }

            if (bestBlob && bestBlob.size < originalSize) {
                const baseName = file.name.replace(/\.[^.]+$/, '') || 'foto-tugas';
                const compressedFile = new File([bestBlob], baseName + '.jpg', {
                    type: 'image/jpeg',
                    lastModified: Date.now(),
                });
                return { file: compressedFile, compressed: true, originalSize };
            }

            return { file, compressed: false, originalSize };
        } finally {
            URL.revokeObjectURL(objectUrl);
        }
    }

    // Menjalankan fungsi openTaskLightbox untuk mendukung interaksi antarmuka
    function openTaskLightbox(src) {
        if (!src) return;
        const box = document.getElementById('taskImageLightbox');
        const img = document.getElementById('taskLightboxImg');
        if (img) img.src = src;
        box?.classList.remove('hidden');
        box?.classList.add('flex');
    }

    // Menjalankan fungsi closeTaskLightbox untuk mendukung interaksi antarmuka
    function closeTaskLightbox() {
        const box = document.getElementById('taskImageLightbox');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    }

    // Menjalankan fungsi handleTaskDzOver untuk mendukung interaksi antarmuka
    function handleTaskDzOver(e, dzId) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.add('border-blue-500', 'bg-blue-50/60');
    }

    // Menjalankan fungsi handleTaskDzLeave untuk mendukung interaksi antarmuka
    function handleTaskDzLeave(e, dzId) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.remove('border-blue-500', 'bg-blue-50/60');
    }

    // Menjalankan fungsi handleTaskDzDrop untuk mendukung interaksi antarmuka
    function handleTaskDzDrop(e, dzId, inputId, handler) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.remove('border-blue-500', 'bg-blue-50/60');
        const files = e.dataTransfer?.files;
        const input = document.getElementById(inputId);
        if (files && files.length > 0 && input) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            input.files = dt.files;
            handler(input);
        }
    }

    // Menampilkan pratinjau, memvalidasi, dan mengompresi foto kondisi awal secara otomatis
    async function handleTaskFotoAwalChange(input) {
        const file = input.files?.[0];
        const dz = document.getElementById('taskFotoAwalDropzone');
        const card = document.getElementById('taskFotoAwalPreviewCard');
        const img = document.getElementById('taskFotoAwalPreview');
        const nameEl = document.getElementById('taskFotoAwalName');
        const metaEl = document.getElementById('taskFotoAwalMeta');
        const errEl = document.getElementById('taskFotoAwalError');
        const submitBtn = input.closest('form')?.querySelector('button[type="submit"]');
        errEl?.classList.add('hidden');
        if (!file) {
            card?.classList.add('hidden');
            dz?.classList.remove('hidden');
            return;
        }
        const err = validateTaskImage(file);
        if (err) {
            input.value = '';
            card?.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        if (nameEl) nameEl.textContent = file.name;
        if (metaEl) metaEl.textContent = 'Mengoptimalkan ukuran foto...';
        dz?.classList.add('hidden');
        card?.classList.remove('hidden');

        try {
            const result = await compressTaskImageFile(file);
            const finalFile = result.file;
            if (result.compressed && typeof DataTransfer !== 'undefined') {
                const dt = new DataTransfer();
                dt.items.add(finalFile);
                input.files = dt.files;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                if (img) img.src = e.target.result;
                if (nameEl) nameEl.textContent = finalFile.name;
                const extLabel = finalFile.type.replace('image/', '').toUpperCase().replace('JPEG', 'JPG');
                if (metaEl) {
                    metaEl.textContent = result.compressed
                        ? formatTaskBytes(finalFile.size) + ' | ' + extLabel + ' (dikompresi dari ' + formatTaskBytes(result.originalSize) + ')'
                        : formatTaskBytes(finalFile.size) + ' | ' + extLabel;
                }
            };
            reader.readAsDataURL(finalFile);
        } catch (e) {
            input.value = '';
            card?.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) {
                errEl.textContent = 'Gagal memproses gambar. Coba pilih file foto lain.';
                errEl.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
        }
    }

    // Menghapus foto kondisi awal yang sedang dipilih
    function clearTaskFotoAwal() {
        const input = document.getElementById('taskFotoAwalInput');
        if (input) input.value = '';
        document.getElementById('taskFotoAwalPreviewCard')?.classList.add('hidden');
        document.getElementById('taskFotoAwalDropzone')?.classList.remove('hidden');
        document.getElementById('taskFotoAwalError')?.classList.add('hidden');
    }

    // Menampilkan pratinjau, memvalidasi, dan mengompresi foto bukti progres secara otomatis
    async function previewProgressPhoto(input) {
        const file = input.files?.[0];
        const dz   = document.getElementById('pmFotoDropzone');
        const wrap = document.getElementById('pmNewFotoPreviewWrap');
        const img  = document.getElementById('pmNewFotoPreview');
        const nameEl = document.getElementById('pmNewFotoName');
        const metaEl = document.getElementById('pmNewFotoMeta');
        const errEl  = document.getElementById('pmFotoError');
        const submitAlert = document.getElementById('pmSubmitAlert');
        const submitBtn = input.closest('form')?.querySelector('button[type="submit"]');
        errEl?.classList.add('hidden');
        submitAlert?.classList.add('hidden');
        dz?.classList.remove('border-[#1b3b6f]', 'ring-2', 'ring-[#2b4c7e]/20');
        if (!file || !wrap || !img) {
            wrap?.classList.add('hidden');
            dz?.classList.remove('hidden');
            return;
        }
        const err = validateTaskImage(file);
        if (err) {
            input.value = '';
            wrap.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }

        if (submitBtn) submitBtn.disabled = true;
        if (nameEl) nameEl.textContent = file.name;
        if (metaEl) metaEl.textContent = 'Mengoptimalkan ukuran foto...';
        dz?.classList.add('hidden');
        wrap.classList.remove('hidden');

        try {
            const result = await compressTaskImageFile(file);
            const finalFile = result.file;
            if (result.compressed && typeof DataTransfer !== 'undefined') {
                const dt = new DataTransfer();
                dt.items.add(finalFile);
                input.files = dt.files;
            }
            const reader = new FileReader();
            reader.onload = (e) => {
                img.src = e.target.result;
                if (nameEl) nameEl.textContent = finalFile.name;
                const extLabel = finalFile.type.replace('image/', '').toUpperCase().replace('JPEG', 'JPG');
                if (metaEl) {
                    metaEl.textContent = result.compressed
                        ? formatTaskBytes(finalFile.size) + ' | ' + extLabel + ' (dikompresi dari ' + formatTaskBytes(result.originalSize) + ')'
                        : formatTaskBytes(finalFile.size) + ' | ' + extLabel;
                }
            };
            reader.readAsDataURL(finalFile);
        } catch (e) {
            input.value = '';
            wrap.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) {
                errEl.textContent = 'Gagal memproses gambar. Coba pilih file foto lain.';
                errEl.classList.remove('hidden');
            }
        } finally {
            if (submitBtn) submitBtn.disabled = false;
            recalcProgressPreview();
        }
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih
    function clearProgressPhoto() {
        const input = document.getElementById('pmFotoSelesai');
        if (input) input.value = '';
        document.getElementById('pmNewFotoPreviewWrap')?.classList.add('hidden');
        document.getElementById('pmFotoDropzone')?.classList.remove('hidden');
        document.getElementById('pmFotoError')?.classList.add('hidden');
        recalcProgressPreview();
    }

    // Membuka jendela modal dan memuat data terkait
    function openProgressModal(btn) {
        const modal = document.getElementById('progressModal');
        const form  = document.getElementById('progressModalForm');
        const progres = parseInt(btn.dataset.progres || '0', 10);
        const doneSteps = Math.floor(progres / 25);

        form.action = btn.dataset.action;
        document.getElementById('pmSubmitAlert')?.classList.add('hidden');
        document.getElementById('pmFotoDropzone')?.classList.remove('border-[#1b3b6f]', 'ring-2', 'ring-[#2b4c7e]/20');
        document.getElementById('pmSubtitle').textContent = btn.dataset.tiket + ' — PIC: ' + btn.dataset.pic;
        document.getElementById('pmJudul').textContent    = btn.dataset.judul;
        document.getElementById('pmMeta').textContent     = 'PIC: ' + btn.dataset.pic + ' | Deadline: ' + btn.dataset.deadline;
        document.getElementById('pmCatatan').value        = btn.dataset.catatan || '';

        const deskBox = document.getElementById('pmDeskripsiBox');
        if (btn.dataset.deskripsi) {
            deskBox.textContent = 'Keluhan/Instruksi: ' + btn.dataset.deskripsi;
            deskBox.classList.remove('hidden');
        } else {
            deskBox.classList.add('hidden');
        }

        const fotoAwalLink = document.getElementById('pmFotoAwalLink');
        if (btn.dataset.fotoKeluhan) {
            fotoAwalLink.innerHTML = `<a href="${btn.dataset.fotoKeluhan}" target="_blank" rel="noopener" class="text-[11px] font-semibold text-blue-600 hover:underline">Lihat Foto Kondisi Awal</a>`;
            fotoAwalLink.classList.remove('hidden');
        } else {
            fotoAwalLink.classList.add('hidden');
        }

        const existingInfo = document.getElementById('pmExistingFotoInfo');
        currentHasExistingFinishPhoto = Boolean(btn.dataset.fotoSelesai);
        if (currentHasExistingFinishPhoto) {
            existingInfo.innerHTML = `Foto bukti sudah tersimpan (<a href="${btn.dataset.fotoSelesai}" target="_blank" rel="noopener" class="underline">lihat foto</a>). Upload lagi jika ingin mengganti.`;
            existingInfo.classList.remove('hidden');
        } else {
            existingInfo.classList.add('hidden');
        }

        clearProgressPhoto();

        document.querySelectorAll('.pm-step-checkbox').forEach((cb) => {
            cb.checked = parseInt(cb.value, 10) <= doneSteps;
        });

        recalcProgressPreview();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    // Menutup jendela modal yang sedang aktif
    function closeProgressModal() {
        const modal = document.getElementById('progressModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // Memperbarui pratinjau progres 4 tahap, status wajib foto Tahap 4, serta gaya kartu aktif
    function recalcProgressPreview() {
        const checkboxes = document.querySelectorAll('.pm-step-checkbox');
        let checked = 0;
        let isStage4Checked = false;

        checkboxes.forEach((cb) => {
            const stageNum = parseInt(cb.value, 10);
            const card = cb.closest('.pm-stage-card');
            const pill = card?.querySelector('.pm-stage-pill');
            if (cb.checked) {
                checked += 1;
                if (stageNum === 4) isStage4Checked = true;
                if (card) {
                    card.className = stageNum === 4
                        ? 'pm-stage-card group flex items-start gap-2.5 p-2.5 sm:p-3 rounded-xl border border-emerald-400 bg-emerald-50/60 ring-1 ring-emerald-200/70 shadow-sm cursor-pointer transition-all duration-200'
                        : 'pm-stage-card group flex items-start gap-2.5 p-2.5 sm:p-3 rounded-xl border border-[#2b4c7e]/60 bg-[#f4f7fc] ring-1 ring-[#2b4c7e]/15 shadow-sm cursor-pointer transition-all duration-200';
                }
                if (pill) {
                    pill.className = stageNum === 4
                        ? 'pm-stage-pill px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-emerald-100 text-emerald-700 transition-colors'
                        : 'pm-stage-pill px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-[#dce7f7] text-[#1b3b6f] transition-colors';
                }
            } else {
                if (card) {
                    card.className = 'pm-stage-card group flex items-start gap-2.5 p-2.5 sm:p-3 rounded-xl border border-slate-200 bg-white hover:border-[#2b4c7e]/50 hover:bg-slate-50/70 hover:-translate-y-0.5 hover:shadow-sm cursor-pointer transition-all duration-200';
                }
                if (pill) {
                    pill.className = 'pm-stage-pill px-1.5 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-500 transition-colors';
                }
            }
        });

        const pct = Math.min(4, checked) * 25;
        const badge       = document.getElementById('pmStatusBadge');
        const pctText     = document.getElementById('pmPercentText');
        const fill        = document.getElementById('pmBarFill');
        const fotoBadge   = document.getElementById('pmFotoReqBadge');
        const catInput    = document.getElementById('pmCatatan');
        const catBadge    = document.getElementById('pmCatatanReqBadge');
        const wrap        = document.getElementById('pmEvidenceWrap');
        const submitBtn   = document.getElementById('pmSubmitBtn');
        const fotoInput   = document.getElementById('pmFotoSelesai');
        const submitAlert = document.getElementById('pmSubmitAlert');
        const hasNewPhoto = Boolean(fotoInput && fotoInput.files && fotoInput.files.length > 0);
        const photoRequiredNow = (isStage4Checked || pct === 100) && !currentHasExistingFinishPhoto;

        if (pctText) pctText.textContent = pct + '%';
        if (fill) fill.style.width = pct + '%';

        if (!photoRequiredNow && submitAlert) {
            submitAlert.classList.add('hidden');
        }

        if (hasNewPhoto || currentHasExistingFinishPhoto) {
            fotoBadge.textContent = currentHasExistingFinishPhoto && !hasNewPhoto
                ? 'Foto tersimpan (opsional ganti)'
                : 'Foto baru siap disimpan';
            fotoBadge.className = 'text-[10px] font-semibold text-emerald-700';
            wrap.className = 'rounded-xl border border-emerald-300/80 p-3.5 space-y-2.5 bg-emerald-50/40 transition-all duration-200';
        } else if (photoRequiredNow) {
            fotoBadge.innerHTML = '<span class="text-rose-500 font-bold">*</span> Wajib diunggah untuk Tahap 4';
            fotoBadge.className = 'text-[10px] font-semibold text-[#1b3b6f]';
            wrap.className = 'rounded-xl border border-[#2b4c7e]/50 p-3.5 space-y-2.5 bg-[#f4f7fc] shadow-sm transition-all duration-200';
        } else {
            fotoBadge.textContent = 'Opsional untuk Tahap 1-3 (wajib saat Tahap 4)';
            fotoBadge.className = 'text-[10px] font-medium text-slate-500';
            wrap.className = 'rounded-xl border border-slate-200/90 p-3.5 space-y-2.5 bg-slate-50/75 transition-all duration-200';
        }

        if (pct === 100) {
            badge.textContent = 'Selesai';
            badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70';
            if (pctText) pctText.className = 'font-bold text-emerald-600 tabular-nums text-sm';
            fill.className = 'relative pm-bar-sheen h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500 transition-all duration-300 ease-out overflow-hidden';
            catInput.required = true;
            catBadge.innerHTML = '<span class="text-rose-500 font-bold">*</span> Wajib diisi saat 100% Selesai';
            catBadge.className = 'text-[10px] font-semibold text-emerald-700';
            if (submitBtn) {
                submitBtn.className = 'flex-1 sm:flex-none px-5 py-2.5 sm:py-2 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-semibold text-center shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200';
            }
        } else {
            catInput.required = false;
            catBadge.textContent = '(Wajib saat 100% Selesai)';
            catBadge.className = 'text-[10px] font-normal text-slate-400';
            if (submitBtn) {
                submitBtn.className = 'flex-1 sm:flex-none px-5 py-2.5 sm:py-2 rounded-xl bg-gradient-to-r from-[#0f2547] to-[#2b4c7e] hover:from-[#0b1c36] hover:to-[#1b3b6f] text-white font-semibold text-center shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200';
            }

            if (pct > 0) {
                badge.textContent = 'In Progress';
                badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2]';
                if (pctText) pctText.className = 'font-bold text-[#1b3b6f] tabular-nums text-sm';
                fill.className = 'relative pm-bar-sheen h-full rounded-full bg-gradient-to-r from-[#1b3b6f] to-sky-500 transition-all duration-300 ease-out overflow-hidden';
            } else {
                badge.textContent = DEFAULT_STATUS_AWAL;
                badge.className = 'px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600 border border-slate-200/80';
                if (pctText) pctText.className = 'font-bold text-slate-600 tabular-nums text-sm';
                fill.className = 'relative h-full rounded-full bg-slate-300 transition-all duration-300 ease-out overflow-hidden';
            }
        }
    }

    document.getElementById('progressModalForm')?.addEventListener('submit', (e) => {
        const fotoInput   = document.getElementById('pmFotoSelesai');
        const submitAlert = document.getElementById('pmSubmitAlert');
        const dz          = document.getElementById('pmFotoDropzone');
        const wrap        = document.getElementById('pmEvidenceWrap');
        const checked     = document.querySelectorAll('.pm-step-checkbox:checked').length;
        const isStage4Checked = Boolean(document.querySelector('.pm-step-checkbox[value="4"]:checked')) || checked >= 4;
        const hasNewPhoto = Boolean(fotoInput && fotoInput.files && fotoInput.files.length > 0);

        if (isStage4Checked && !currentHasExistingFinishPhoto && !hasNewPhoto) {
            e.preventDefault();
            if (submitAlert) {
                submitAlert.textContent = 'Foto bukti penyelesaian wajib diunggah saat Tahap 4 dicentang.';
                submitAlert.classList.remove('hidden');
            }
            if (wrap) {
                wrap.classList.remove('pm-shake');
                void wrap.offsetWidth;
                wrap.classList.add('pm-shake');
            }
            if (dz) {
                dz.classList.add('border-[#1b3b6f]', 'ring-2', 'ring-[#2b4c7e]/20');
                dz.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return false;
        }
    });

    document.getElementById('progressModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'progressModal') closeProgressModal();
    });
    document.getElementById('taskDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'taskDetailModal') closeTaskDetailModal();
    });
    document.getElementById('editTaskModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'editTaskModal') closeEditTaskModal();
    });
    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProgressModal();
            closeTaskDetailModal();
            closeEditTaskModal();
            closeTaskLightbox();
        }
    });
</script>
@endpush