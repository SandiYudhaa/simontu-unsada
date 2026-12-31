{{-- Halaman pengelolaan daftar Satuan Kerja (Unit Kerja) beserta modal tambah, ubah, dan hapus data --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Unit Kerja')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php

    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalUnit = $satkers->count();

    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalEksternal = $satkers->filter(function ($item) {
        $teks = mb_strtolower($item->kode_satker . ' ' . $item->nama_satker);
        return str_contains($teks, 'eksternal');
    })->count();

    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalInternal = max(0, $totalUnit - $totalEksternal);
@endphp

<div class="space-y-5 pb-20 sm:pb-8">

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 sm:p-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

        <div class="flex items-start gap-3.5">

            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9h.01M9 13h.01M9 17h.01"/>
                </svg>
            </div>
            <div>

                <h3 class="text-base font-bold text-slate-800">Pengelolaan Unit Kerja</h3>

                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                    Kelola data unit dan satuan kerja.
                </p>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5">
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-3 sm:flex items-center gap-2">
                <div class="px-3 py-2 rounded-xl bg-blue-50 border border-blue-100 flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600">Total</span>
                    <span class="text-sm sm:text-base font-extrabold text-blue-700 tabular-nums leading-none">{{ $totalUnit }}</span>
                </div>

                <div class="px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-100 flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Internal</span>
                    <span class="text-sm sm:text-base font-extrabold text-emerald-700 tabular-nums leading-none">{{ $totalInternal }}</span>
                </div>

                <div class="px-3 py-2 rounded-xl bg-amber-50 border border-amber-100 flex flex-col sm:flex-row items-center justify-center gap-0.5 sm:gap-2">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-600">Eksternal</span>
                    <span class="text-sm sm:text-base font-extrabold text-amber-700 tabular-nums leading-none">{{ $totalEksternal }}</span>
                </div>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:flex items-center gap-2">
                <a
                    href="{{ route('mgmt.users') }}"
                    class="group h-10 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition active:scale-[0.98]"
                >
                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Pengguna</span>
                </a>

                <a
                    href="{{ route('tasks.index') }}"
                    class="group h-10 inline-flex items-center justify-center gap-1.5 px-3.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-xs font-semibold transition active:scale-[0.98]"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2M9 5h6"/>
                    </svg>
                    <span>Task Manager</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-5">

            <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div class="flex items-center gap-3 min-w-0">

                    <div class="w-9 h-9 rounded-xl bg-[#eef3fa] border border-[#d6e2f2] text-[#1b3b6f] flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-slate-800">Tambah Unit Baru</h3>
                    </div>
                </div>
                <button
                    type="button"
                    data-collapse-btn="satker_add_form"
                    onclick="toggleMasterBlock('satker_add_form')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-collapse-label>Sembunyikan</span>
                    <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form id="addSatkerForm" data-collapse-body="satker_add_form" action="{{ route('mgmt.satker.store') }}" method="POST" class="space-y-4 text-xs">

                @csrf

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="addKodeSatker" class="block font-semibold text-slate-700">Kode Unit *</label>

                        <span id="addKodePreview" class="px-2 py-0.5 rounded-md bg-blue-50 border border-blue-100 font-mono font-bold text-[10px] text-blue-700 uppercase">
                            {{ old('kode_satker') ?: 'PRATINJAU' }}
                        </span>
                    </div>
                    <input
                        id="addKodeSatker"
                        type="text"
                        name="kode_satker"
                        value="{{ old('kode_satker') }}"
                        maxlength="20"
                        required
                        oninput="updateAddKodePreview(this)"
                        placeholder="Contoh: UPT IJK atau FT"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono uppercase outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                <div>
                    <label for="addNamaSatker" class="block font-semibold text-slate-700 mb-1.5">Nama Unit Kerja *</label>
                    <input
                        id="addNamaSatker"
                        type="text"
                        name="nama_satker"
                        value="{{ old('nama_satker') }}"
                        required
                        placeholder="Contoh: Fakultas Teknik"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                <div class="flex items-center gap-2 pt-1">

                    <button
                        type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                        <span>Simpan Unit</span>
                    </button>

                    <button
                        type="button"
                        onclick="resetAddSatkerForm()"
                        title="Kosongkan formulir"
                        class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 font-semibold transition active:scale-[0.98]"
                    >
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">

            <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-bold text-slate-800">Daftar Unit Kerja</h3>
                        <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums">{{ $totalUnit }}</span>
                    </div>

                    <p id="satkerVisibleInfo" class="text-xs text-slate-400 mt-0.5">
                        Menampilkan {{ $totalUnit }} dari {{ $totalUnit }} unit kerja terdaftar.
                    </p>
                </div>
                <button
                    type="button"
                    data-collapse-btn="satker_list"
                    onclick="toggleMasterBlock('satker_list')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-collapse-label>Sembunyikan</span>
                    <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            <div data-collapse-body="satker_list" class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">

                    <div class="relative">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                        </svg>
                        <input
                            id="satkerSearchInput"
                            type="text"
                            oninput="applySatkerFilters()"
                            placeholder="Cari kode atau nama unit..."
                            class="rounded-xl border border-slate-200 pl-8 pr-8 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full sm:w-56 transition"
                        >

                        <button
                            id="clearSatkerSearchBtn"
                            type="button"
                            onclick="clearSatkerSearch()"
                            aria-label="Hapus pencarian"
                            class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-sm leading-none"
                        >
                            &times;
                        </button>
                    </div>

                    <button
                        id="sortSatkerBtn"
                        type="button"
                        onclick="toggleSatkerSort()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition active:scale-[0.98]"
                    >
                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h13M3 12h9M3 18h5m11-9v12m0 0-3-3m3 3 3-3"/>
                        </svg>
                        <span id="sortSatkerLabel">Urut A–Z</span>
                    </button>

                    <button
                        type="button"
                        onclick="exportSatkerCsv()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 text-xs font-semibold transition active:scale-[0.98]"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                        </svg>
                        <span>Export CSV</span>
                    </button>
                </div>

            <div class="flex flex-wrap items-center gap-2 pt-1">

                <button
                    type="button"
                    data-filter="all"
                    onclick="setSatkerCategoryFilter('all')"
                    class="satker-filter-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-[#1b3b6f] text-white border border-[#1b3b6f] transition"
                >
                    Semua ({{ $totalUnit }})
                </button>

                <button
                    type="button"
                    data-filter="internal"
                    onclick="setSatkerCategoryFilter('internal')"
                    class="satker-filter-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition"
                >
                    Internal ({{ $totalInternal }})
                </button>

                <button
                    type="button"
                    data-filter="eksternal"
                    onclick="setSatkerCategoryFilter('eksternal')"
                    class="satker-filter-btn px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition"
                >
                    Eksternal ({{ $totalEksternal }})
                </button>
            </div>

            {{-- Tampilan kartu responsif khusus mobile & tablet untuk Daftar Unit Kerja --}}
            <div id="satkerMobileList" class="lg:hidden space-y-2.5">
                @forelse($satkers as $idx => $s)
                    @php
                        $searchKey = mb_strtolower($s->kode_satker . ' ' . $s->nama_satker);
                        $isExternal = str_contains($searchKey, 'eksternal');
                    @endphp
                    <div class="satker-mobile-card rounded-2xl border border-slate-200/85 bg-slate-50/50 p-3.5 space-y-2.5 text-xs" data-satker-idx="{{ $idx }}" data-nama="{{ $s->nama_satker }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 text-[13px] leading-snug break-words">{{ $s->nama_satker }}</div>
                                <button
                                    type="button"
                                    onclick="copySatkerCode(this, '{{ e($s->kode_satker) }}')"
                                    title="Klik untuk menyalin kode unit"
                                    class="mt-1.5 inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-[#eef3fa] hover:bg-[#dce7f7] border border-[#d6e2f2] font-mono font-bold text-[#1b3b6f] text-[11px] transition"
                                >
                                    <span class="kode-label">{{ $s->kode_satker }}</span>
                                    <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                    </svg>
                                </button>
                            </div>
                            @if($isExternal)
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[10px] font-semibold whitespace-nowrap shrink-0">Eksternal</span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[10px] font-semibold whitespace-nowrap shrink-0">Internal</span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-200/70">
                            <button
                                type="button"
                                onclick="openEditSatkerModal(this)"
                                data-action="{{ route('mgmt.satker.update', $s) }}"
                                data-kode="{{ $s->kode_satker }}"
                                data-nama="{{ $s->nama_satker }}"
                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] font-semibold text-[11px] transition"
                            >
                                <span>Edit</span>
                            </button>
                            <button
                                type="button"
                                onclick="openDeleteSatkerModal(this)"
                                data-action="{{ route('mgmt.satker.destroy', $s) }}"
                                data-kode="{{ $s->kode_satker }}"
                                data-nama="{{ $s->nama_satker }}"
                                class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-semibold text-[11px] transition"
                            >
                                <span>Hapus</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Belum ada data unit kerja terdaftar.</div>
                @endforelse
                <div id="satkerMobileEmptyFilter" class="hidden py-8 text-center">
                    <p class="text-xs text-slate-400">Tidak ada unit kerja yang sesuai dengan pencarian atau filter aktif.</p>
                    <button type="button" onclick="resetSatkerFilters()" class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#dce7f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition">
                        Atur Ulang Filter
                    </button>
                </div>
            </div>

            {{-- Pembungkus tabel desktop --}}
            <div class="hidden lg:block overflow-x-auto">
                {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                <table class="w-full text-left border-collapse">

                    {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 px-3 w-12">No</th>
                            <th class="py-3 px-3">Kode Unit</th>
                            <th class="py-3 px-3">Nama Unit Kerja</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                    <tbody id="satkerTableBody" class="divide-y divide-slate-100 text-xs">
                        {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                        @forelse($satkers as $idx => $s)
                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php

                                // Menyiapkan variabel $searchKey untuk kebutuhan tampilan
                                $searchKey = mb_strtolower($s->kode_satker . ' ' . $s->nama_satker);

                                // Menyiapkan variabel $isExternal untuk kebutuhan tampilan
                                $isExternal = str_contains($searchKey, 'eksternal');
                                // Menyiapkan variabel $categoryKey untuk kebutuhan tampilan
                                $categoryKey = $isExternal ? 'eksternal' : 'internal';
                            @endphp

                            <tr
                                class="satker-row hover:bg-slate-50/80 transition"
                                data-satker-idx="{{ $idx }}"
                                data-search="{{ $searchKey }}"
                                data-category="{{ $categoryKey }}"
                                data-kode="{{ $s->kode_satker }}"
                                data-nama="{{ $s->nama_satker }}"
                            >

                                <td class="satker-row-number py-3.5 px-3 font-semibold text-slate-400 tabular-nums">{{ $idx + 1 }}</td>

                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    <button
                                        type="button"
                                        onclick="copySatkerCode(this, '{{ e($s->kode_satker) }}')"
                                        title="Klik untuk menyalin kode unit"
                                        class="group inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 border border-blue-100 hover:border-blue-200 font-mono font-bold text-blue-700 text-[11px] transition active:scale-[0.97]"
                                    >
                                        <span class="kode-label">{{ $s->kode_satker }}</span>
                                        <svg class="w-3 h-3 text-blue-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                        </svg>
                                    </button>
                                </td>

                                <td class="py-3.5 px-3 font-semibold text-slate-800">{{ $s->nama_satker }}</td>

                                <td class="py-3.5 px-3 whitespace-nowrap">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($isExternal)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 border border-amber-200/80 text-amber-700 text-[11px] font-semibold">
                                            Eksternal
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-700 text-[11px] font-semibold">
                                            Internal
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">

                                        <button
                                            type="button"
                                            onclick="openEditSatkerModal(this)"
                                            data-action="{{ route('mgmt.satker.update', $s) }}"
                                            data-kode="{{ $s->kode_satker }}"
                                            data-nama="{{ $s->nama_satker }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 font-semibold text-[11px] transition active:scale-[0.97]"
                                        >
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                            <span>Edit</span>
                                        </button>

                                        <button
                                            type="button"
                                            onclick="openDeleteSatkerModal(this)"
                                            data-action="{{ route('mgmt.satker.destroy', $s) }}"
                                            data-kode="{{ $s->kode_satker }}"
                                            data-nama="{{ $s->nama_satker }}"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 font-semibold text-[11px] transition active:scale-[0.97]"
                                        >
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty

                            <tr>
                                <td colspan="5" class="py-10 text-center text-slate-400">
                                    Belum ada data unit kerja terdaftar.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="satkerEmptyFilterRow" class="hidden">
                            <td colspan="5" class="py-10 text-center">
                                <p class="text-xs text-slate-400">Tidak ada unit kerja yang sesuai dengan pencarian atau filter aktif.</p>
                                <button
                                    type="button"
                                    onclick="resetSatkerFilters()"
                                    class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold transition"
                                >
                                    Atur Ulang Filter
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            </div>
        </div>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="editSatkerModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display font-bold text-sm">Edit Unit Kerja</div>
                    <div class="text-[11px] text-blue-100 mt-0.5">Perbarui kode atau nama satuan kerja</div>
                </div>
            </div>
            <button type="button" onclick="closeEditSatkerModal()" class="text-white/80 hover:text-white text-xl leading-none px-1" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="editSatkerForm" method="POST" class="p-6 space-y-4 text-xs overflow-y-auto">

            @csrf
            @method('PUT')

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="esKode" class="block font-semibold text-slate-700">Kode Unit *</label>
                    <span id="editKodePreview" class="px-2 py-0.5 rounded-md bg-blue-50 border border-blue-100 font-mono font-bold text-[10px] text-blue-700 uppercase">KODE</span>
                </div>
                <input
                    id="esKode"
                    type="text"
                    name="kode_satker"
                    maxlength="20"
                    required
                    oninput="updateEditKodePreview(this)"
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono uppercase outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                >
            </div>

            <div>
                <label for="esNama" class="block font-semibold text-slate-700 mb-1.5">Nama Unit Kerja *</label>
                <input
                    id="esNama"
                    type="text"
                    name="nama_satker"
                    required
                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                >
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button
                    type="button"
                    onclick="closeEditSatkerModal()"
                    class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition active:scale-[0.98]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="deleteSatkerModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">

        <div class="bg-rose-600 px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display font-bold text-sm">Konfirmasi Hapus Unit</div>
                    <div class="text-[11px] text-rose-100 mt-0.5">Tindakan ini akan menghapus unit dari daftar master</div>
                </div>
            </div>
            <button type="button" onclick="closeDeleteSatkerModal()" class="text-white/80 hover:text-white text-xl leading-none px-1" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="deleteSatkerForm" method="POST" class="p-6 space-y-4 text-xs overflow-y-auto">

            @csrf
            @method('DELETE')

            <div class="rounded-xl bg-rose-50/70 border border-rose-100 p-4 space-y-1">
                <p class="text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus unit kerja berikut?
                </p>
                <div class="pt-1 flex items-center gap-2">
                    <span id="dsKode" class="px-2 py-0.5 rounded-md bg-white border border-rose-200 font-mono font-bold text-rose-700 text-[11px]">-</span>
                    <span id="dsNama" class="font-bold text-slate-800 text-xs">-</span>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button
                    type="button"
                    onclick="closeDeleteSatkerModal()"
                    class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition active:scale-[0.98]"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold shadow-sm transition active:scale-[0.98]"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                    </svg>
                    <span>Ya, Hapus Unit</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>

    let activeSatkerCategory = 'all';
    let isSatkerSortAscending = true;

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function updateAddKodePreview(inputEl) {
        const preview = document.getElementById('addKodePreview');
        if (!preview) return;
        const formatted = (inputEl.value || '').trim().toUpperCase();
        preview.textContent = formatted !== '' ? formatted : 'PRATINJAU';
    }

    // Menampilkan pratinjau dan memvalidasi berkas foto yang dipilih pengguna
    function updateEditKodePreview(inputEl) {
        const preview = document.getElementById('editKodePreview');
        if (!preview) return;
        const formatted = (inputEl.value || '').trim().toUpperCase();
        preview.textContent = formatted !== '' ? formatted : 'KODE';
    }

    // Mengatur ulang isi formulir atau pratinjau ke kondisi awal
    function resetAddSatkerForm() {
        const form = document.getElementById('addSatkerForm');
        if (!form) return;
        form.reset();
        const preview = document.getElementById('addKodePreview');
        if (preview) preview.textContent = 'PRATINJAU';
        document.getElementById('addKodeSatker')?.focus();
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function setSatkerCategoryFilter(category) {
        activeSatkerCategory = category;
        document.querySelectorAll('.satker-filter-btn').forEach((btn) => {
            const isActive = btn.dataset.filter === category;
            btn.classList.toggle('bg-[#1b3b6f]', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-[#1b3b6f]', isActive);
            btn.classList.toggle('bg-slate-50', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200', !isActive);
        });
        applySatkerFilters();
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function applySatkerFilters() {
        const searchInput = document.getElementById('satkerSearchInput');
        const clearBtn = document.getElementById('clearSatkerSearchBtn');
        const keyword = (searchInput?.value || '').trim().toLowerCase();

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', keyword === '');
        }

        const rows = Array.from(document.querySelectorAll('#satkerTableBody .satker-row'));
        const mobileCards = Array.from(document.querySelectorAll('#satkerMobileList .satker-mobile-card'));
        const mobileMap = new Map(mobileCards.map((c) => [c.dataset.satkerIdx, c]));
        let visibleCount = 0;

        rows.forEach((row) => {
            const matchKeyword = keyword === '' || (row.dataset.search || '').includes(keyword);
            const matchCategory = activeSatkerCategory === 'all' || row.dataset.category === activeSatkerCategory;
            const isVisible = matchKeyword && matchCategory;

            row.classList.toggle('hidden', !isVisible);
            const mCard = mobileMap.get(row.dataset.satkerIdx);
            if (mCard) mCard.classList.toggle('hidden', !isVisible);

            if (isVisible) {
                visibleCount += 1;
                const numCell = row.querySelector('.satker-row-number');
                if (numCell) numCell.textContent = String(visibleCount);
            }
        });

        const isEmpty = rows.length > 0 && visibleCount === 0;
        const emptyFilterRow = document.getElementById('satkerEmptyFilterRow');
        if (emptyFilterRow) {
            emptyFilterRow.classList.toggle('hidden', !isEmpty);
        }
        const mobileEmpty = document.getElementById('satkerMobileEmptyFilter');
        if (mobileEmpty) {
            mobileEmpty.classList.toggle('hidden', !isEmpty);
        }

        const infoEl = document.getElementById('satkerVisibleInfo');
        if (infoEl) {
            infoEl.textContent = `Menampilkan ${visibleCount} dari ${rows.length} unit kerja terdaftar.`;
        }
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function clearSatkerSearch() {
        const input = document.getElementById('satkerSearchInput');
        if (input) {
            input.value = '';
            input.focus();
        }
        applySatkerFilters();
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function resetSatkerFilters() {
        const input = document.getElementById('satkerSearchInput');
        if (input) input.value = '';
        setSatkerCategoryFilter('all');
    }

    // Menjalankan fungsi toggleSatkerSort untuk mendukung interaksi antarmuka
    function toggleSatkerSort() {
        const tbody = document.getElementById('satkerTableBody');
        const emptyRow = document.getElementById('satkerEmptyFilterRow');
        const label = document.getElementById('sortSatkerLabel');
        if (!tbody) return;

        const rows = Array.from(tbody.querySelectorAll('.satker-row'));
        rows.sort((a, b) => {
            const namaA = (a.dataset.nama || '').toLowerCase();
            const namaB = (b.dataset.nama || '').toLowerCase();
            return isSatkerSortAscending ? namaA.localeCompare(namaB) : namaB.localeCompare(namaA);
        });

        rows.forEach((row) => tbody.insertBefore(row, emptyRow || null));
        const mobileList = document.getElementById('satkerMobileList');
        const mobileEmptyEl = document.getElementById('satkerMobileEmptyFilter');
        if (mobileList) {
            const mMap = new Map(Array.from(mobileList.querySelectorAll('.satker-mobile-card')).map((c) => [c.dataset.satkerIdx, c]));
            rows.forEach((row) => {
                const mc = mMap.get(row.dataset.satkerIdx);
                if (mc) mobileList.insertBefore(mc, mobileEmptyEl || null);
            });
        }
        isSatkerSortAscending = !isSatkerSortAscending;

        if (label) {
            label.textContent = isSatkerSortAscending ? 'Urut A–Z' : 'Urut Z–A';
        }
        applySatkerFilters();
    }

    // Menyalin teks atau tautan ke papan klip perangkat
    function copySatkerCode(btn, kode) {
        const labelEl = btn.querySelector('.kode-label');
        if (!navigator.clipboard || !labelEl) return;

        navigator.clipboard.writeText(kode).then(() => {
            const originalText = labelEl.textContent;
            labelEl.textContent = 'Tersalin';
            setTimeout(() => {
                labelEl.textContent = originalText;
            }, 1200);
        }).catch(() => {});
    }

    // Menjalankan fungsi exportSatkerCsv untuk mendukung interaksi antarmuka
    function exportSatkerCsv() {
        const visibleRows = Array.from(document.querySelectorAll('#satkerTableBody .satker-row'))
            .filter((row) => !row.classList.contains('hidden'));

        if (visibleRows.length === 0) return;

        const csvLines = ['No,Kode Unit,Nama Unit Kerja,Kategori'];
        visibleRows.forEach((row, index) => {
            const kode = (row.dataset.kode || '').replace(/"/g, '""');
            const nama = (row.dataset.nama || '').replace(/"/g, '""');
            const kategori = row.dataset.category === 'eksternal' ? 'Eksternal' : 'Internal';
            csvLines.push(`${index + 1},"${kode}","${nama}","${kategori}"`);
        });

        const blob = new Blob(['\uFEFF' + csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'daftar_unit_kerja_simontu.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openEditSatkerModal(btn) {
        const modal = document.getElementById('editSatkerModal');
        const kodeInput = document.getElementById('esKode');
        const namaInput = document.getElementById('esNama');

        document.getElementById('editSatkerForm').action = btn.dataset.action;
        kodeInput.value = btn.dataset.kode || '';
        namaInput.value = btn.dataset.nama || '';
        updateEditKodePreview(kodeInput);

        modal.classList.remove('hidden');
        modal.classList.add('flex');
        kodeInput.focus();
    }

    // Menutup jendela modal yang sedang aktif
    function closeEditSatkerModal() {
        const modal = document.getElementById('editSatkerModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openDeleteSatkerModal(btn) {
        const modal = document.getElementById('deleteSatkerModal');
        document.getElementById('deleteSatkerForm').action = btn.dataset.action;
        document.getElementById('dsKode').textContent = btn.dataset.kode || '-';
        document.getElementById('dsNama').textContent = btn.dataset.nama || '-';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeDeleteSatkerModal() {
        const modal = document.getElementById('deleteSatkerModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('editSatkerModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'editSatkerModal') closeEditSatkerModal();
    });

    document.getElementById('deleteSatkerModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'deleteSatkerModal') closeDeleteSatkerModal();
    });

    // Menangani event global pada dokumen untuk interaksi pengguna

    // Pengaturan blok sembunyikan dan tampilkan (hide/expand) tersimpan per halaman
    const MASTER_COLLAPSE_KEY = 'simontu_collapse_satker';

    function readMasterCollapseState() {
        try {
            return JSON.parse(localStorage.getItem(MASTER_COLLAPSE_KEY) || '{}') || {};
        } catch (e) {
            return {};
        }
    }

    function saveMasterCollapseState(state) {
        try {
            localStorage.setItem(MASTER_COLLAPSE_KEY, JSON.stringify(state));
        } catch (e) {}
    }

    function setMasterBlockState(key, expanded, persist = true) {
        const body = document.querySelector(`[data-collapse-body="${key}"]`);
        const btn = document.querySelector(`[data-collapse-btn="${key}"]`);
        if (!body || !btn) return;

        body.classList.toggle('hidden', !expanded);
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');

        const label = btn.querySelector('[data-collapse-label]');
        if (label) label.textContent = expanded ? 'Sembunyikan' : 'Tampilkan';

        const icon = btn.querySelector('[data-collapse-icon]');
        if (icon) icon.classList.toggle('rotate-180', expanded);

        if (persist) {
            const state = readMasterCollapseState();
            state[key] = expanded;
            saveMasterCollapseState(state);
        }
    }

    function toggleMasterBlock(key) {
        const body = document.querySelector(`[data-collapse-body="${key}"]`);
        if (!body) return;
        const currentlyExpanded = !body.classList.contains('hidden');
        setMasterBlockState(key, !currentlyExpanded, true);
    }

    function initMasterBlocks() {
        const saved = readMasterCollapseState();
        const defaults = { satker_add_form: window.innerWidth >= 1024, satker_list: true };
        Object.keys(defaults).forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : defaults[key];
            setMasterBlockState(key, expanded, false);
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditSatkerModal();
            closeDeleteSatkerModal();
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        initMasterBlocks();
    });
</script>
@endpush