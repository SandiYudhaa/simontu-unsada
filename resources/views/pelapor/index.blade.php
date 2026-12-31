{{-- Halaman Tiket Laporan untuk mengajukan keluhan baru, mengunggah bukti foto, dan memantau riwayat penanganan --}}
@extends('layouts.app')
{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Tiket Laporan')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
<div class="space-y-5 sm:space-y-6 pb-20 sm:pb-8">

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-3 gap-2.5 sm:gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3 sm:p-5 flex flex-col justify-between min-w-0">
            <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider leading-snug break-words">Total Tiket Laporan</span>
            <div class="font-display text-2xl sm:text-[28px] font-extrabold text-slate-800 mt-1.5 tabular-nums">{{ $reports->count() }}</div>
            <div class="hidden sm:block text-[11px] text-slate-400 mt-1">Seluruh tiket laporan yang dikirim</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3 sm:p-5 flex flex-col justify-between min-w-0">
            <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider leading-snug break-words">Diproses</span>
            <div class="font-display text-2xl sm:text-[28px] font-extrabold text-blue-600 mt-1.5 tabular-nums">{{ $reports->where('status', '!=', 'Selesai')->count() }}</div>
            <div class="hidden sm:block text-[11px] text-slate-400 mt-1">Menunggu penugasan atau dalam pengerjaan</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3 sm:p-5 flex flex-col justify-between min-w-0">
            <span class="text-[10px] sm:text-[11px] font-bold text-slate-400 uppercase tracking-wider leading-snug break-words">Selesai</span>
            <div class="font-display text-2xl sm:text-[28px] font-extrabold text-emerald-600 mt-1.5 tabular-nums">{{ $reports->where('status', 'Selesai')->count() }}</div>
            <div class="hidden sm:block text-[11px] text-slate-400 mt-1">Tuntas beserta foto bukti penanganan</div>
        </div>
    </div>

    <div data-pel-collapse-card="pel_form" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
        <div data-pel-collapse-header="pel_form" class="space-y-1.5 border-b border-slate-100 pb-3">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-slate-800 leading-snug">Buat Tiket Laporan Baru</h3>
                <button
                    type="button"
                    data-pel-collapse-btn="pel_form"
                    onclick="togglePelBlock('pel_form')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-pel-collapse-label>Sembunyikan</span>
                    <svg data-pel-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">Isi rincian kendala atau permintaan dan lampirkan foto kondisi awal.</p>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="pelaporCreateForm" data-pel-collapse-body="pel_form" action="{{ route('pelapor.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-3 sm:gap-4 text-xs">
            @csrf
            <div class="col-span-2 md:col-span-1 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Unit Kerja Tujuan <span class="text-rose-500">*</span></label>
                <select name="target_satker_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($satkers as $s)
                        <option value="{{ $s->id }}" @selected(old('target_satker_id') == $s->id)>{{ $s->nama_satker ?: $s->kode_satker }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2 sm:col-span-1 md:col-span-1 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Kategori Tugas <span class="text-rose-500">*</span></label>
                <select name="jenis" required class="w-full px-3 sm:px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat }}" @selected(old('jenis') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2 sm:col-span-1 md:col-span-1 md:order-6 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Prioritas <span class="text-rose-500">*</span></label>
                <select name="prioritas" required class="w-full px-3 sm:px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($prioritasList as $pr)
                        <option value="{{ $pr }}" @selected(old('prioritas', 'Sedang') === $pr)>{{ $pr }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2 md:col-span-1 md:order-3 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Topik Keluhan <span class="text-rose-500">*</span></label>
                <select name="sub_kategori" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
                    <option value="">Pilih Topik Keluhan</option>
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($subKategoriList as $sk)
                        <option value="{{ $sk }}" @selected(old('sub_kategori') === $sk)>{{ $sk }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2 md:col-span-1 md:order-4 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Lokasi Spesifik (Gedung, Lantai, Ruang) <span class="text-rose-500">*</span></label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Gedung FT Lt. 2 Ruang Lab Jaringan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
            </div>

            <div class="col-span-2 md:col-span-1 md:order-5 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Judul Singkat Tiket Laporan <span class="text-rose-500">*</span></label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Wi-Fi Lab Jaringan tidak terhubung" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-[#2b4c7e] focus:ring-2 focus:ring-[#2b4c7e]/15 transition">
            </div>

            <div class="col-span-2 md:order-7 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Asal Instansi atau Unit Kerja</label>
                <input type="text" name="instansi_pelapor" value="{{ old('instansi_pelapor', !$user->isOnlyPelapor() ? $user->satker_name : '') }}" placeholder="Contoh: Fakultas Teknik, Prodi Teknologi Informasi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div class="col-span-2 md:order-8 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Uraian Detail Keluhan <span class="text-rose-500">*</span></label>
                <textarea name="deskripsi" rows="3" required placeholder="Jelaskan kronologi kendala, perangkat/fasilitas yang bermasalah, atau kondisi di lokasi..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="col-span-2 md:order-9 space-y-2.5 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-1">
                    <label for="pelaporFotoInput" class="block font-semibold text-slate-700">Foto Bukti Kendala <span class="font-normal text-slate-400">(Opsional, JPG, PNG, WEBP maks. 20 MB)</span></label>
                </div>

                <input
                    id="pelaporFotoInput"
                    type="file"
                    name="foto_keluhan"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="handlePelaporFotoChange(this)"
                    class="hidden"
                >

                <div
                    id="pelaporFotoDropzone"
                    onclick="document.getElementById('pelaporFotoInput').click()"
                    ondragover="handleDropzoneDragOver(event)"
                    ondragleave="handleDropzoneDragLeave(event)"
                    ondrop="handleDropzoneDrop(event)"
                    class="group rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 bg-slate-50/60 hover:bg-blue-50/30 p-4 sm:p-5 transition cursor-pointer"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-700 text-xs sm:text-[13px]">Pilih foto kondisi awal atau tarik file ke sini</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Foto otomatis tersimpan saat tiket laporan dikirim.</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-slate-200 text-blue-700 font-semibold text-xs shadow-sm group-hover:border-blue-300 group-hover:bg-blue-50 transition shrink-0">
                            Pilih Foto
                        </span>
                    </div>
                </div>

                <div id="pelaporFotoPreviewCard" class="hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5 sm:p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3.5 sm:gap-4">
                        <button
                            type="button"
                            onclick="openImageLightbox(document.getElementById('pelaporFotoPreview').src)"
                            class="relative w-full sm:w-28 h-44 sm:h-28 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0 group focus:outline-none focus:ring-2 focus:ring-blue-500/30"
                        >
                            <img id="pelaporFotoPreview" src="" alt="Pratinjau foto keluhan" class="w-full h-full object-contain p-1">
                            <span class="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded-md bg-slate-900/70 text-white text-[10px] font-medium">Perbesar</span>
                        </button>

                        <div class="flex-1 min-w-0 space-y-1.5">
                            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                Foto siap dilampirkan
                            </div>
                            <div id="pelaporFotoName" class="font-semibold text-slate-800 text-xs break-all">-</div>
                            <div id="pelaporFotoMeta" class="text-[11px] text-slate-500">-</div>
                            <p class="text-[11px] text-slate-400">Foto akan tersimpan otomatis ketika Anda menekan tombol <span class="font-semibold text-slate-600">Kirim Tiket Laporan</span>.</p>
                        </div>

                        <div class="flex items-center gap-2 sm:flex-col sm:items-stretch sm:w-28 shrink-0">
                            <button
                                type="button"
                                onclick="document.getElementById('pelaporFotoInput').click()"
                                class="flex-1 sm:flex-none px-3 py-2 rounded-xl bg-white hover:bg-blue-50 text-blue-700 border border-slate-200 hover:border-blue-300 font-semibold text-[11px] transition text-center"
                            >
                                Ganti Foto
                            </button>
                            <button
                                type="button"
                                onclick="clearPelaporFoto()"
                                class="flex-1 sm:flex-none px-3 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold text-[11px] transition text-center"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>

                <div id="pelaporFotoError" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-[11px] font-medium text-rose-700"></div>
            </div>

            <div class="col-span-2 md:order-10 space-y-2.5 min-w-0">
                <div class="flex flex-wrap items-center justify-between gap-1">
                    <label for="pelaporBerkasInput" class="block font-semibold text-slate-700">Berkas Pendukung <span class="block sm:inline font-normal text-slate-400 text-[11px] mt-0.5 sm:mt-0">(Opsional | PDF, DOC, DOCX, JPG, PNG, WEBP maks. 20 MB)</span></label>
                </div>

                <input
                    id="pelaporBerkasInput"
                    type="file"
                    name="berkas_pendukung"
                    accept=".pdf,.doc,.docx,image/jpeg,image/png,image/webp"
                    onchange="handlePelaporBerkasChange(this)"
                    class="hidden"
                >

                <label
                    id="pelaporBerkasDropzone"
                    for="pelaporBerkasInput"
                    class="group block rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 bg-slate-50/60 hover:bg-blue-50/30 p-4 sm:p-5 transition cursor-pointer"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start sm:items-center gap-3.5 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-700 text-xs sm:text-[13px] leading-snug">Pilih berkas atau surat pendukung</div>
                                <div class="text-[11px] text-slate-400 mt-0.5 leading-snug">Berkas otomatis tersimpan saat tiket laporan dikirim.</div>
                            </div>
                        </div>
                        <span class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2 rounded-xl bg-white border border-slate-200 text-blue-700 font-semibold text-xs shadow-sm group-hover:border-blue-300 group-hover:bg-blue-50 transition shrink-0">
                            Pilih Berkas
                        </span>
                    </div>
                </label>

                <div id="pelaporBerkasPreviewCard" class="hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5 sm:p-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start sm:items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 flex items-center justify-center text-blue-600 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold mb-1">Berkas siap dilampirkan</div>
                                <div id="pelaporBerkasName" class="font-semibold text-slate-800 text-xs break-all">-</div>
                                <div id="pelaporBerkasMeta" class="text-[11px] text-slate-500">-</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" onclick="document.getElementById('pelaporBerkasInput').click()" class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl bg-white hover:bg-blue-50 text-blue-700 border border-slate-200 hover:border-blue-300 font-semibold text-[11px] transition text-center">Ganti</button>
                            <button type="button" onclick="clearPelaporBerkas()" class="flex-1 sm:flex-none px-3.5 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold text-[11px] transition text-center">Hapus</button>
                        </div>
                    </div>
                </div>

                <div id="pelaporBerkasError" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-[11px] font-medium text-rose-700"></div>
            </div>

            <div class="col-span-2 md:order-11 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-slate-100 pt-4 mt-1">
                <p class="text-[11px] text-slate-400 text-center sm:text-left">Pastikan lokasi dan detail kendala sudah sesuai sebelum mengirim tiket laporan.</p>
                <button id="pelaporSubmitBtn" type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold text-xs shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 inline-flex items-center justify-center gap-2 shrink-0">
                    <svg id="pelaporSubmitIcon" class="w-3.5 h-3.5 text-sky-200 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                    <span id="pelaporSubmitLabel">Kirim Tiket Laporan</span>
                </button>
            </div>
        </form>
    </div>

    <div data-pel-collapse-card="pel_list" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
        <div data-pel-collapse-header="pel_list" class="space-y-1.5 border-b border-slate-100 pb-3">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-slate-800 leading-snug">Status Tiket Laporan</h3>
                <button
                    type="button"
                    data-pel-collapse-btn="pel_list"
                    onclick="togglePelBlock('pel_list')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-pel-collapse-label>Sembunyikan</span>
                    <svg data-pel-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
            <p class="text-xs text-slate-500 leading-relaxed">Riwayat tiket laporan, progres pengerjaan, dan lampiran foto bukti.</p>
        </div>

        <div data-pel-collapse-body="pel_list" class="space-y-4">
        <div class="md:hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
            {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
            @forelse($reports as $r)
                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Menentukan kelas warna tampilan sesuai kondisi item
                    $badgeClass = match($r->status) {
                        'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                        'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                        'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                        'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                        default              => 'bg-slate-100 text-slate-600 border-slate-200',
                    };
                @endphp
                <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 p-3.5 space-y-2.5">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <span class="font-mono font-bold text-blue-600 text-xs">{{ $r->kode_tiket ?? 'TKT-' . $r->id }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $r->targetSatker?->nama_satker ?: ($r->targetSatker?->kode_satker ?? '-') }}</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap shrink-0 {{ $badgeClass }}">{{ $r->status }}</span>
                    </div>

                    <div class="min-w-0">
                        <div class="font-semibold text-slate-800 text-xs leading-snug break-words">{{ $r->judul }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5 leading-snug break-words">{{ $r->sub_kategori ?: $r->jenis }} | {{ $r->lokasi }}</div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 pt-1 border-t border-slate-200/70">
                        <div class="min-w-0 break-words">
                            <span class="text-slate-400">PIC:</span>
                            <span class="font-medium text-slate-700">{{ $r->pic_names && $r->pic_names !== '-' ? $r->pic_names : ($r->pic->nama ?? 'Menunggu') }}</span>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="tabular-nums text-slate-400">{{ optional($r->tanggal)->format('d/m/Y') }}</span>
                            <span class="font-bold text-blue-600 tabular-nums">{{ $r->progres }}%</span>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="openPelaporDetailModal(this)"
                        data-id="{{ $r->id }}"
                        data-foto-action="{{ route('pelapor.foto.update', $r) }}"
                        data-can-upload="{{ $r->status !== 'Selesai' ? '1' : '0' }}"
                        data-tiket="{{ $r->kode_tiket ?? 'TKT-' . $r->id }}"
                        data-judul="{{ $r->judul }}"
                        data-kategori="{{ $r->jenis }}{{ $r->sub_kategori ? ' | ' . $r->sub_kategori : '' }}"
                        data-unit="{{ $r->targetSatker?->nama_satker ?: ($r->targetSatker?->kode_satker ?? '-') }}"
                        data-lokasi="{{ $r->lokasi }}"
                        data-pic="{{ $r->pic_names && $r->pic_names !== '-' ? $r->pic_names : ($r->pic->nama ?? 'Menunggu penugasan') }}"
                        data-status="{{ $r->status }} ({{ $r->progres }}%)"
                        data-deskripsi="{{ $r->deskripsi ?: ($r->catatan ?: '-') }}"
                        data-catatan="{{ $r->catatan ?: 'Belum ada catatan penanganan dari petugas.' }}"
                        data-foto-keluhan="{{ $r->foto_keluhan_url ?? '' }}"
                        data-berkas-url="{{ $r->berkas_pendukung_url ?? '' }}"
                        data-berkas-nama="{{ $r->berkas_pendukung_nama ?? '' }}"
                        data-foto-selesai="{{ $r->foto_selesai_url ?? '' }}"
                        class="w-full py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs transition"
                    >
                        Detail dan Foto Bukti
                    </button>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">Belum ada tiket laporan dikirim.</div>
            @endforelse
        </div>

        {{-- Pembungkus tabel responsif agar dapat digulir secara horizontal pada layar kecil --}}
        <div class="hidden md:block overflow-x-auto">
            {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
            <table class="w-full text-left text-xs border-collapse">
                {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-200 whitespace-nowrap">
                        <th class="py-3 px-3">Kode Tiket</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Unit Tujuan</th>
                        <th class="py-3 px-3">Tiket Laporan dan Lokasi</th>
                        <th class="py-3 px-3">PIC Ditugaskan</th>
                        <th class="py-3 px-3">Progres</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Bukti dan Detail</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody class="divide-y divide-slate-100">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($reports as $r)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menentukan kelas warna tampilan sesuai kondisi item
                            $badgeClass = match($r->status) {
                                'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                                'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default              => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-3 font-mono font-bold text-blue-600 whitespace-nowrap">{{ $r->kode_tiket ?? 'TKT-' . $r->id }}</td>
                            <td class="py-3.5 px-3 tabular-nums whitespace-nowrap text-slate-600">{{ optional($r->tanggal)->format('d/m/Y') }}</td>
                            <td class="py-3.5 px-3 max-w-[180px] whitespace-normal break-words">
                                <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px] leading-snug break-words">{{ $r->targetSatker?->nama_satker ?: ($r->targetSatker?->kode_satker ?? '-') }}</span>
                            </td>
                            <td class="py-3.5 px-3 max-w-xs whitespace-normal break-words">
                                <div class="font-semibold text-slate-800 leading-snug break-words">{{ $r->judul }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5 leading-snug break-words">
                                    {{ $r->sub_kategori ?: $r->jenis }} — {{ $r->lokasi }}
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-slate-700 whitespace-normal break-words">{{ $r->pic_names && $r->pic_names !== '-' ? $r->pic_names : ($r->pic->nama ?? 'Menunggu penugasan') }}</td>
                            <td class="py-3.5 px-3 font-bold text-blue-600 tabular-nums whitespace-nowrap">{{ $r->progres }}%</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold {{ $badgeClass }}">{{ $r->status }}</span>
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openPelaporDetailModal(this)"
                                    data-id="{{ $r->id }}"
                                    data-foto-action="{{ route('pelapor.foto.update', $r) }}"
                                    data-can-upload="{{ $r->status !== 'Selesai' ? '1' : '0' }}"
                                    data-tiket="{{ $r->kode_tiket ?? 'TKT-' . $r->id }}"
                                    data-judul="{{ $r->judul }}"
                                    data-kategori="{{ $r->jenis }}{{ $r->sub_kategori ? ' | ' . $r->sub_kategori : '' }}"
                                    data-unit="{{ $r->targetSatker?->nama_satker ?: ($r->targetSatker?->kode_satker ?? '-') }}"
                                    data-lokasi="{{ $r->lokasi }}"
                                    data-pic="{{ $r->pic_names && $r->pic_names !== '-' ? $r->pic_names : ($r->pic->nama ?? 'Menunggu penugasan') }}"
                                    data-status="{{ $r->status }} ({{ $r->progres }}%)"
                                    data-deskripsi="{{ $r->deskripsi ?: ($r->catatan ?: '-') }}"
                                    data-catatan="{{ $r->catatan ?: 'Belum ada catatan penanganan dari petugas.' }}"
                                    data-foto-keluhan="{{ $r->foto_keluhan_url ?? '' }}"
                        data-berkas-url="{{ $r->berkas_pendukung_url ?? '' }}"
                        data-berkas-nama="{{ $r->berkas_pendukung_nama ?? '' }}"
                                    data-foto-selesai="{{ $r->foto_selesai_url ?? '' }}"
                                    class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition"
                                >
                                    Detail dan Bukti
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">Belum ada tiket laporan dikirim.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="pelaporDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4 overflow-y-auto">
    <div class="my-auto bg-white w-full max-w-2xl max-h-[82dvh] sm:max-h-[90dvh] rounded-2xl shadow-2xl border border-slate-200/90 overflow-hidden flex flex-col">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-4 sm:px-5 py-3.5 sm:py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="pdTiket" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm leading-snug">Detail Tiket Laporan dan Bukti Penanganan</div>
            </div>
            <button type="button" onclick="closePelaporDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2">&times;</button>
        </div>

        <div class="p-3.5 sm:p-5 space-y-3.5 sm:space-y-4 overflow-y-auto overscroll-contain text-xs flex-1">
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 sm:p-4 space-y-1 min-w-0">
                <div id="pdJudul" class="font-bold text-slate-800 text-sm leading-snug break-words">-</div>
                <div id="pdKategori" class="text-[11px] text-slate-500 leading-snug break-words">-</div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-100 p-3 min-w-0">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit dan Lokasi</div>
                    <div id="pdLokasi" class="font-semibold text-slate-700 mt-1 leading-snug break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3 min-w-0">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Petugas (PIC)</div>
                    <div id="pdPic" class="font-semibold text-slate-700 mt-1 leading-snug break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3 min-w-0">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status dan Progres</div>
                    <div id="pdStatus" class="font-semibold text-blue-700 mt-1 leading-snug break-words">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3 min-w-0">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Uraian Keluhan Awal</div>
                    <div id="pdDeskripsi" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3 min-w-0">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Hasil Penanganan</div>
                    <div id="pdCatatan" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200/80 p-3 space-y-2.5 flex flex-col justify-between">
                    <div class="space-y-2">
                        <div class="text-[10px] font-bold uppercase text-slate-500">Foto Kondisi Awal (Before)</div>
                        <div id="pdFotoKeluhanBox" class="text-slate-400 italic text-[11px]">Tidak ada lampiran foto awal.</div>
                    </div>

                    {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                    <form id="pdUploadFotoForm" method="POST" enctype="multipart/form-data" class="hidden pt-2.5 border-t border-slate-100 space-y-2">
                        @csrf
                        <input
                            id="pdUploadFotoInput"
                            type="file"
                            name="foto_keluhan"
                            accept="image/jpeg,image/png,image/webp"
                            onchange="handleModalFotoChange(this)"
                            class="hidden"
                        >
                        <div id="pdUploadFotoPreviewWrap" class="hidden rounded-xl border border-slate-200 bg-slate-50 p-2 flex items-center gap-2.5">
                            <img id="pdUploadFotoPreview" src="" alt="Pratinjau foto baru" class="w-12 h-12 rounded-lg object-contain bg-white border border-slate-200 shrink-0">
                            <div class="min-w-0 flex-1">
                                <div id="pdUploadFotoName" class="text-[11px] font-semibold text-slate-700 break-all">-</div>
                                <div id="pdUploadFotoSize" class="text-[10px] text-slate-400">-</div>
                            </div>
                            <button type="button" onclick="clearModalFoto()" class="text-[11px] font-semibold text-rose-600 hover:underline shrink-0">Batal</button>
                        </div>
                        <div id="pdUploadFotoError" class="hidden text-[11px] text-rose-600 font-medium"></div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button
                                id="pdChooseFotoBtn"
                                type="button"
                                onclick="document.getElementById('pdUploadFotoInput').click()"
                                class="flex-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition text-center"
                            >
                                Upload Foto Bukti
                            </button>
                            <button
                                id="pdSubmitFotoBtn"
                                type="submit"
                                class="hidden flex-1 px-3 py-1.5 rounded-lg bg-gradient-to-r from-[#0f2547] to-[#2b4c7e] hover:from-[#0b1c36] hover:to-[#1b3b6f] text-white font-semibold text-[11px] shadow-sm text-center transition"
                            >
                                Simpan Foto
                            </button>
                        </div>
                    </form>
                </div>

                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/30 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-emerald-700">Foto Bukti Selesai (After)</div>
                    <div id="pdFotoSelesaiBox" class="text-slate-400 italic text-[11px]">Belum ada foto bukti penyelesaian.</div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3 space-y-2">
                <div class="text-[10px] font-bold uppercase text-slate-500">Berkas Pendukung</div>
                <div id="pdBerkasBox" class="text-slate-400 italic text-[11px]">Tidak ada berkas pendukung yang dilampirkan.</div>
            </div>
        </div>

        <div class="px-4 sm:px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
            <button type="button" onclick="closePelaporDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold text-xs">Tutup</button>
        </div>
    </div>
</div>

<div id="pelaporImageLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4" onclick="closeImageLightbox()">
    <div class="relative max-w-3xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeImageLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="pelaporLightboxImg" src="" alt="Pratinjau gambar penuh" class="max-h-[80vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    const ALLOWED_IMAGE_TYPES = ['image/jpeg', 'image/png', 'image/webp'];
    const MAX_IMAGE_BYTES = 20 * 1024 * 1024;

    // Mengonversi ukuran berkas dalam byte ke satuan KB atau MB agar mudah dibaca
    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function validateImageFile(file) {
        if (!file) return null;
        if (!ALLOWED_IMAGE_TYPES.includes(file.type)) {
            return 'Format file tidak didukung. Gunakan foto JPG, PNG, atau WEBP.';
        }
        if (file.size > MAX_IMAGE_BYTES) {
            return 'Ukuran foto melebihi 20 MB. Pilih file dengan ukuran lebih kecil.';
        }
        return null;
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function handlePelaporFotoChange(input) {
        const file = input.files?.[0];
        const dropzone = document.getElementById('pelaporFotoDropzone');
        const previewCard = document.getElementById('pelaporFotoPreviewCard');
        const previewImg = document.getElementById('pelaporFotoPreview');
        const nameEl = document.getElementById('pelaporFotoName');
        const metaEl = document.getElementById('pelaporFotoMeta');
        const errEl = document.getElementById('pelaporFotoError');

        errEl.classList.add('hidden');
        errEl.textContent = '';

        if (!file) {
            previewCard.classList.add('hidden');
            dropzone.classList.remove('hidden');
            return;
        }

        const errorMsg = validateImageFile(file);
        if (errorMsg) {
            input.value = '';
            previewCard.classList.add('hidden');
            dropzone.classList.remove('hidden');
            errEl.textContent = errorMsg;
            errEl.classList.remove('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            nameEl.textContent = file.name;
            metaEl.textContent = formatBytes(file.size) + ' | ' + file.type.replace('image/', '').toUpperCase();
            dropzone.classList.add('hidden');
            previewCard.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function clearPelaporFoto() {
        const input = document.getElementById('pelaporFotoInput');
        const dropzone = document.getElementById('pelaporFotoDropzone');
        const previewCard = document.getElementById('pelaporFotoPreviewCard');
        const previewImg = document.getElementById('pelaporFotoPreview');
        const errEl = document.getElementById('pelaporFotoError');

        if (input) input.value = '';
        if (previewImg) previewImg.src = '';
        previewCard?.classList.add('hidden');
        dropzone?.classList.remove('hidden');
        errEl?.classList.add('hidden');
    }

    // Menjalankan fungsi handleDropzoneDragOver untuk mendukung interaksi antarmuka
    function handleDropzoneDragOver(event) {
        event.preventDefault();
        const dz = document.getElementById('pelaporFotoDropzone');
        dz?.classList.add('border-blue-500', 'bg-blue-50/60');
    }

    // Menjalankan fungsi handleDropzoneDragLeave untuk mendukung interaksi antarmuka
    function handleDropzoneDragLeave(event) {
        event.preventDefault();
        const dz = document.getElementById('pelaporFotoDropzone');
        dz?.classList.remove('border-blue-500', 'bg-blue-50/60');
    }

    // Menjalankan fungsi handleDropzoneDrop untuk mendukung interaksi antarmuka
    function handleDropzoneDrop(event) {
        event.preventDefault();
        const dz = document.getElementById('pelaporFotoDropzone');
        dz?.classList.remove('border-blue-500', 'bg-blue-50/60');

        const files = event.dataTransfer?.files;
        const input = document.getElementById('pelaporFotoInput');
        if (files && files.length > 0 && input) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            input.files = dt.files;
            handlePelaporFotoChange(input);
        }
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function handleModalFotoChange(input) {
        const file = input.files?.[0];
        const wrap = document.getElementById('pdUploadFotoPreviewWrap');
        const img = document.getElementById('pdUploadFotoPreview');
        const nameEl = document.getElementById('pdUploadFotoName');
        const sizeEl = document.getElementById('pdUploadFotoSize');
        const submitBtn = document.getElementById('pdSubmitFotoBtn');
        const errEl = document.getElementById('pdUploadFotoError');

        errEl.classList.add('hidden');
        errEl.textContent = '';

        if (!file) {
            wrap.classList.add('hidden');
            submitBtn.classList.add('hidden');
            return;
        }

        const errorMsg = validateImageFile(file);
        if (errorMsg) {
            input.value = '';
            wrap.classList.add('hidden');
            submitBtn.classList.add('hidden');
            errEl.textContent = errorMsg;
            errEl.classList.remove('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            img.src = e.target.result;
            nameEl.textContent = file.name;
            sizeEl.textContent = formatBytes(file.size);
            wrap.classList.remove('hidden');
            submitBtn.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function clearModalFoto() {
        const input = document.getElementById('pdUploadFotoInput');
        const wrap = document.getElementById('pdUploadFotoPreviewWrap');
        const submitBtn = document.getElementById('pdSubmitFotoBtn');
        const errEl = document.getElementById('pdUploadFotoError');
        if (input) input.value = '';
        wrap?.classList.add('hidden');
        submitBtn?.classList.add('hidden');
        errEl?.classList.add('hidden');
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function openImageLightbox(src) {
        if (!src) return;
        const box = document.getElementById('pelaporImageLightbox');
        const img = document.getElementById('pelaporLightboxImg');
        img.src = src;
        box.classList.remove('hidden');
        box.classList.add('flex');
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function closeImageLightbox() {
        const box = document.getElementById('pelaporImageLightbox');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function renderEvidencePhoto(containerId, url, emptyText) {
        const box = document.getElementById(containerId);
        if (!box) return;
        if (url) {
            box.innerHTML = `<button type="button" onclick="openImageLightbox('${url}')" class="block w-full text-left group">
                <img src="${url}" alt="Bukti foto" class="w-full h-40 object-contain bg-white rounded-lg border border-slate-200 p-1 group-hover:opacity-90 transition">
                <span class="block text-[10px] text-blue-600 font-semibold mt-1.5 group-hover:underline">Perbesar gambar</span>
            </button>`;
        } else {
            box.innerHTML = `<span class="text-slate-400 italic text-[11px]">${emptyText}</span>`;
        }
    }

    // Mengelola interaksi panel dan pengiriman pesan Asisten AI SIMONTU

    const MAX_BERKAS_BYTES = 20 * 1024 * 1024;
    const ALLOWED_BERKAS_EXT = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png', 'webp'];

    function handlePelaporBerkasChange(input) {
        const errorEl = document.getElementById('pelaporBerkasError');
        const dropzone = document.getElementById('pelaporBerkasDropzone');
        const previewCard = document.getElementById('pelaporBerkasPreviewCard');
        const nameEl = document.getElementById('pelaporBerkasName');
        const metaEl = document.getElementById('pelaporBerkasMeta');
        const file = input.files && input.files[0];

        errorEl.classList.add('hidden');
        errorEl.textContent = '';

        if (!file) {
            clearPelaporBerkas();
            return;
        }

        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!ALLOWED_BERKAS_EXT.includes(ext)) {
            input.value = '';
            errorEl.textContent = 'Format berkas tidak didukung. Gunakan berkas PDF, DOC, DOCX, JPG, PNG, atau WEBP.';
            errorEl.classList.remove('hidden');
            clearPelaporBerkas(false);
            return;
        }

        if (file.size > MAX_BERKAS_BYTES) {
            input.value = '';
            errorEl.textContent = 'Ukuran berkas melebihi batas maksimal 20 MB. Silakan pilih berkas yang lebih kecil.';
            errorEl.classList.remove('hidden');
            clearPelaporBerkas(false);
            return;
        }

        nameEl.textContent = file.name;
        metaEl.textContent = `${ext.toUpperCase()} | ${formatBytes(file.size)}`;
        dropzone.classList.add('hidden');
        previewCard.classList.remove('hidden');
    }

    function clearPelaporBerkas(clearError = true) {
        const input = document.getElementById('pelaporBerkasInput');
        const dropzone = document.getElementById('pelaporBerkasDropzone');
        const previewCard = document.getElementById('pelaporBerkasPreviewCard');
        const errorEl = document.getElementById('pelaporBerkasError');

        if (input) input.value = '';
        if (previewCard) previewCard.classList.add('hidden');
        if (dropzone) dropzone.classList.remove('hidden');
        if (clearError && errorEl) {
            errorEl.classList.add('hidden');
            errorEl.textContent = '';
        }
    }

    function openPelaporDetailModal(btn) {
        document.getElementById('pdTiket').textContent     = btn.dataset.tiket || '-';
        document.getElementById('pdJudul').textContent     = btn.dataset.judul || '-';
        document.getElementById('pdKategori').textContent  = btn.dataset.kategori || '-';
        document.getElementById('pdLokasi').textContent    = (btn.dataset.unit || '-') + ' — ' + (btn.dataset.lokasi || '-');
        document.getElementById('pdPic').textContent       = btn.dataset.pic || '-';
        document.getElementById('pdStatus').textContent    = btn.dataset.status || '-';
        document.getElementById('pdDeskripsi').textContent = btn.dataset.deskripsi || '-';
        document.getElementById('pdCatatan').textContent   = btn.dataset.catatan || '-';

        const hasKeluhanFoto = Boolean(btn.dataset.fotoKeluhan);
        renderEvidencePhoto('pdFotoKeluhanBox', btn.dataset.fotoKeluhan, 'Tidak ada lampiran foto awal.');
        renderEvidencePhoto('pdFotoSelesaiBox', btn.dataset.fotoSelesai, 'Belum ada foto bukti penyelesaian.');

        const berkasBox = document.getElementById('pdBerkasBox');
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

        const uploadForm = document.getElementById('pdUploadFotoForm');
        const chooseBtn = document.getElementById('pdChooseFotoBtn');
        clearModalFoto();

        if (btn.dataset.canUpload === '1' && btn.dataset.fotoAction) {
            uploadForm.action = btn.dataset.fotoAction;
            chooseBtn.textContent = hasKeluhanFoto ? 'Ganti Foto Bukti' : 'Upload Foto Bukti';
            uploadForm.classList.remove('hidden');
        } else {
            uploadForm.classList.add('hidden');
        }

        const modal = document.getElementById('pelaporDetailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Mengelola interaksi panel dan pengiriman pesan Asisten AI SIMONTU
    function closePelaporDetailModal() {
        const modal = document.getElementById('pelaporDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('pelaporDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'pelaporDetailModal') closePelaporDetailModal();
    });
    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeImageLightbox();
            closePelaporDetailModal();
        }
    });
    document.getElementById('pelaporCreateForm')?.addEventListener('submit', () => {
        const btn = document.getElementById('pelaporSubmitBtn');
        const label = document.getElementById('pelaporSubmitLabel');
        const icon = document.getElementById('pelaporSubmitIcon');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-80', 'cursor-wait');
        }
        if (icon) {
            icon.outerHTML = '<svg class="w-3.5 h-3.5 animate-spin text-sky-200 shrink-0" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>';
        }
        if (label) label.textContent = 'Mengirim...';
    });

    const PEL_COLLAPSE_KEY = 'simontu_collapse_pelapor';
    function readPelCollapseState() {
        try { return JSON.parse(localStorage.getItem(PEL_COLLAPSE_KEY) || '{}') || {}; } catch (e) { return {}; }
    }
    function savePelCollapseState(state) {
        try { localStorage.setItem(PEL_COLLAPSE_KEY, JSON.stringify(state)); } catch (e) {}
    }
    function setPelBlockState(key, expanded, persist = true) {
        const body = document.querySelector(`[data-pel-collapse-body="${key}"]`);
        const btn = document.querySelector(`[data-pel-collapse-btn="${key}"]`);
        if (!body || !btn) return;
        body.classList.toggle('hidden', !expanded);
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        const label = btn.querySelector('[data-pel-collapse-label]');
        if (label) label.textContent = expanded ? 'Sembunyikan' : 'Tampilkan';
        const icon = btn.querySelector('[data-pel-collapse-icon]');
        if (icon) icon.classList.toggle('rotate-180', expanded);
        const header = document.querySelector(`[data-pel-collapse-header="${key}"]`);
        if (header) {
            header.classList.toggle('border-b', expanded);
            header.classList.toggle('border-slate-100', expanded);
            header.classList.toggle('pb-3', expanded);
        }
        const card = document.querySelector(`[data-pel-collapse-card="${key}"]`);
        if (card) card.classList.toggle('space-y-4', expanded);
        if (persist) {
            const st = readPelCollapseState();
            st[key] = expanded;
            savePelCollapseState(st);
        }
    }
    function togglePelBlock(key) {
        const body = document.querySelector(`[data-pel-collapse-body="${key}"]`);
        if (!body) return;
        setPelBlockState(key, body.classList.contains('hidden'), true);
    }
    document.addEventListener('DOMContentLoaded', () => {
        const saved = readPelCollapseState();
        ['pel_form', 'pel_list'].forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : true;
            setPelBlockState(key, expanded, false);
        });
    });
</script>
@endpush