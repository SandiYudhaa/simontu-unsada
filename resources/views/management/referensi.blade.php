{{-- Halaman pengelolaan Data Master untuk mengatur referensi kategori tugas, topik keluhan, prioritas, dan status awal --}}
@extends('layouts.app')
{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Data Master')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Daftar label grup referensi yang dikelola pada Data Master
    $grupLabels = \App\Models\MasterReferensi::GRUP_LABELS;
    // Menentukan tab grup referensi yang sedang aktif ditampilkan
    $activeGrup = request('grup', 'kategori_tugas');
    // Validasi kondisi sebelum memproses nilai tampilan
    if (!array_key_exists($activeGrup, $grupLabels)) {
        // Menentukan tab grup referensi yang sedang aktif ditampilkan
        $activeGrup = 'kategori_tugas';
    }
    // Menghitung jumlah data berdasarkan kategori terkait
    $countsByGrup = [];
    // Melakukan iterasi data untuk membentuk ringkasan tampilan
    foreach ($grupLabels as $key => $label) {
        $countsByGrup[$key] = $items->where('grup', $key)->count();
    }
@endphp

<div class="space-y-5">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5 min-w-0">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h2 class="font-display text-base sm:text-lg font-bold text-slate-900 leading-snug">Pengelolaan Data Master</h2>
                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">Atur daftar Kategori Tugas, Topik / Jenis Keluhan, Prioritas, dan Status Awal untuk form tugas dan tiket laporan.</p>
                </div>
            </div>
            <button
                type="button"
                onclick="openAddRefModal()"
                class="w-full sm:w-auto px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold inline-flex items-center justify-center gap-1.5 shadow-sm shrink-0"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Data Master</span>
            </button>
        </div>

        <div class="flex items-center justify-between gap-2 mt-5 pt-4 border-t border-slate-100">
            <span class="text-xs font-bold text-slate-700">Pilihan Grup Data Master</span>
            <button
                type="button"
                data-collapse-btn="ref_grup"
                onclick="toggleMasterBlock('ref_grup')"
                aria-expanded="true"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
            >
                <span data-collapse-label>Sembunyikan</span>
                <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>

        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
        <div data-collapse-body="ref_grup" class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-3 mt-3">
            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
            @foreach($grupLabels as $gKey => $gLabel)
                <button
                    type="button"
                    data-grup-tab="{{ $gKey }}"
                    onclick="selectGrupTab('{{ $gKey }}')"
                    class="grup-tab-card text-left rounded-2xl border p-3.5 transition flex flex-col justify-between gap-2 {{ $activeGrup === $gKey ? 'bg-indigo-50/70 border-indigo-300 ring-2 ring-indigo-500/15' : 'bg-slate-50/60 border-slate-200/80 hover:border-slate-300 hover:bg-white' }}"
                >
                    <span class="text-[11px] font-semibold text-slate-600 leading-snug break-words">{{ $gLabel }}</span>
                    <div class="flex items-baseline justify-between gap-2">
                        <span class="font-display text-xl sm:text-2xl font-extrabold text-slate-900 tabular-nums">{{ $countsByGrup[$gKey] }}</span>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full {{ $activeGrup === $gKey ? 'bg-indigo-100 text-indigo-700' : 'bg-white border border-slate-200 text-slate-500' }}">Item</span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6 space-y-4">
        <div class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="min-w-0">
                <h3 id="activeGrupHeading" class="font-display text-sm sm:text-base font-bold text-slate-900">{{ $grupLabels[$activeGrup] }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">Item berstatus aktif langsung tampil pada pilihan dropdown aplikasi.</p>
            </div>
            <button
                type="button"
                data-collapse-btn="ref_list"
                onclick="toggleMasterBlock('ref_list')"
                aria-expanded="true"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
            >
                <span data-collapse-label>Sembunyikan</span>
                <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>

        <div data-collapse-body="ref_list" class="space-y-4">
            <div class="relative w-full sm:w-72">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input
                    id="refSearchInput"
                    type="text"
                    oninput="filterRefRows()"
                    placeholder="Cari nama atau keterangan..."
                    class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                >
            </div>

        <div class="md:hidden space-y-2.5" id="refMobileList">
            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
            @foreach($items as $item)
                <div
                    class="ref-row rounded-2xl border border-slate-200/80 bg-slate-50/40 p-3.5 space-y-2.5"
                    data-grup="{{ $item->grup }}"
                    data-search="{{ mb_strtolower($item->nama . ' ' . ($item->keterangan ?? '')) }}"
                >
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-semibold text-slate-900 text-xs leading-snug">{{ $item->nama }}</div>
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if($item->keterangan)
                                <div class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">{{ $item->keterangan }}</div>
                            @endif
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border shrink-0 {{ $item->aktif ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                            {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between pt-2 border-t border-slate-200/70">
                        <span class="text-[11px] text-slate-500 font-medium">Urutan: <strong class="text-slate-700 tabular-nums">{{ $item->urutan }}</strong></span>
                        <div class="flex items-center gap-1.5">
                            <button
                                type="button"
                                onclick="openEditRefModal(this)"
                                data-action="{{ route('mgmt.referensi.update', $item) }}"
                                data-grup="{{ $item->grup }}"
                                data-nama="{{ $item->nama }}"
                                data-keterangan="{{ $item->keterangan ?? '' }}"
                                data-urutan="{{ $item->urutan }}"
                                data-aktif="{{ $item->aktif ? '1' : '0' }}"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold transition"
                            >
                                Edit
                            </button>
                            <button
                                type="button"
                                onclick="openDeleteRefModal(this)"
                                data-action="{{ route('mgmt.referensi.destroy', $item) }}"
                                data-nama="{{ $item->nama }}"
                                class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[11px] font-semibold transition"
                            >
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
            <div id="refMobileEmpty" class="hidden py-8 text-center text-xs text-slate-400">Belum ada data pada kategori ini.</div>
        </div>

        {{-- Pembungkus tabel responsif agar dapat digulir secara horizontal pada layar kecil --}}
        <div class="hidden md:block overflow-x-auto">
            {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
            <table class="w-full text-left text-xs border-collapse">
                {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-200 whitespace-nowrap">
                        <th class="py-3 px-3 w-16">Urutan</th>
                        <th class="py-3 px-3">Nama Item</th>
                        <th class="py-3 px-3">Keterangan</th>
                        <th class="py-3 px-3 w-28">Status</th>
                        <th class="py-3 px-3 text-right w-40">Aksi</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody class="divide-y divide-slate-100" id="refDesktopBody">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($items as $item)
                        <tr
                            class="ref-row hover:bg-slate-50/70 transition"
                            data-grup="{{ $item->grup }}"
                            data-search="{{ mb_strtolower($item->nama . ' ' . ($item->keterangan ?? '')) }}"
                        >
                            <td class="py-3 px-3 font-semibold text-slate-600 tabular-nums">{{ $item->urutan }}</td>
                            <td class="py-3 px-3 font-semibold text-slate-900">{{ $item->nama }}</td>
                            <td class="py-3 px-3 text-slate-500">{{ $item->keterangan ?: '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[10.5px] font-semibold border {{ $item->aktif ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-500 border-slate-200' }}">
                                    {{ $item->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        onclick="openEditRefModal(this)"
                                        data-action="{{ route('mgmt.referensi.update', $item) }}"
                                        data-grup="{{ $item->grup }}"
                                        data-nama="{{ $item->nama }}"
                                        data-keterangan="{{ $item->keterangan ?? '' }}"
                                        data-urutan="{{ $item->urutan }}"
                                        data-aktif="{{ $item->aktif ? '1' : '0' }}"
                                        class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold transition"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        onclick="openDeleteRefModal(this)"
                                        data-action="{{ route('mgmt.referensi.destroy', $item) }}"
                                        data-nama="{{ $item->nama }}"
                                        class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-[11px] font-semibold transition"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="refDesktopEmpty" class="hidden">
                        <td colspan="5" class="py-10 text-center text-slate-400">Belum ada data pada kategori ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
        </div>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="addRefModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/55 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-4 text-white flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h3 class="font-display font-bold text-sm sm:text-base leading-snug">Tambah Data Master</h3>
                <p class="text-[11px] text-blue-100 mt-0.5">Tambahkan opsi baru untuk dropdown sistem.</p>
            </div>
            <button type="button" onclick="closeRefModal('addRefModal')" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0 transition">&times;</button>
        </div>
        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form action="{{ route('mgmt.referensi.store') }}" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Kelompok Master <span class="text-rose-500">*</span></label>
                <select id="addRefGrup" name="grup" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($grupLabels as $gKey => $gLabel)
                        <option value="{{ $gKey }}">{{ $gLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Nama Item <span class="text-rose-500">*</span></label>
                <input type="text" name="nama" required maxlength="120" placeholder="Masukkan Nama Item" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Keterangan</label>
                <input type="text" name="keterangan" maxlength="255" placeholder="Masukkan Keterangan Singkat" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Urutan <span class="text-rose-500">*</span></label>
                    <input type="number" name="urutan" value="1" min="1" max="999" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select name="aktif" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeRefModal('addRefModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="editRefModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/55 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 py-4 text-white flex items-center justify-between gap-3">
            <div class="min-w-0">
                <h3 class="font-display font-bold text-sm sm:text-base leading-snug">Edit Data Master</h3>
                <p class="text-[11px] text-blue-100 mt-0.5">Perbarui nama, keterangan, urutan, atau status item.</p>
            </div>
            <button type="button" onclick="closeRefModal('editRefModal')" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center shrink-0 transition">&times;</button>
        </div>
        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="editRefForm" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Kelompok Master <span class="text-rose-500">*</span></label>
                <select id="editRefGrup" name="grup" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($grupLabels as $gKey => $gLabel)
                        <option value="{{ $gKey }}">{{ $gLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Nama Item <span class="text-rose-500">*</span></label>
                <input id="editRefNama" type="text" name="nama" required maxlength="120" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Keterangan</label>
                <input id="editRefKet" type="text" name="keterangan" maxlength="255" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Urutan <span class="text-rose-500">*</span></label>
                    <input id="editRefUrutan" type="number" name="urutan" min="1" max="999" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Status <span class="text-rose-500">*</span></label>
                    <select id="editRefAktif" name="aktif" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeRefModal('editRefModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="deleteRefModal" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-950/55 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-md rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="px-5 py-4 bg-rose-50 border-b border-rose-100 flex items-center justify-between gap-3">
            <h3 class="font-display font-bold text-sm text-rose-900">Hapus Data Master</h3>
            <button type="button" onclick="closeRefModal('deleteRefModal')" class="w-8 h-8 rounded-full hover:bg-rose-100 text-rose-500 flex items-center justify-center transition">&times;</button>
        </div>
        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="deleteRefForm" method="POST" class="p-5 space-y-4 text-xs">
            @csrf
            @method('DELETE')
            <p class="text-slate-600 leading-relaxed">
                Yakin ingin menghapus item <strong id="deleteRefNama" class="text-slate-900">-</strong> dari data master? Data tugas lama yang sudah memakai nama ini tetap aman.
            </p>
            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeRefModal('deleteRefModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold shadow-sm transition">Hapus</button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    const grupLabels = @json($grupLabels);
    let currentGrup = @json($activeGrup);

    // Berpindah tampilan antar tab konten pada halaman
    function selectGrupTab(grup) {
        currentGrup = grup;
        const heading = document.getElementById('activeGrupHeading');
        if (heading) heading.textContent = grupLabels[grup] || grup;

        document.querySelectorAll('.grup-tab-card').forEach((btn) => {
            const active = btn.dataset.grupTab === grup;
            btn.className = 'grup-tab-card text-left rounded-2xl border p-3.5 transition flex flex-col justify-between gap-2 ' + (
                active
                    ? 'bg-indigo-50/70 border-indigo-300 ring-2 ring-indigo-500/15'
                    : 'bg-slate-50/60 border-slate-200/80 hover:border-slate-300 hover:bg-white'
            );
        });

        filterRefRows();
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function filterRefRows() {
        const q = (document.getElementById('refSearchInput')?.value || '').trim().toLowerCase();
        let mobileVisible = 0;
        let desktopVisible = 0;

        document.querySelectorAll('#refMobileList .ref-row').forEach((el) => {
            const match = el.dataset.grup === currentGrup && (!q || (el.dataset.search || '').includes(q));
            el.classList.toggle('hidden', !match);
            if (match) mobileVisible++;
        });
        document.getElementById('refMobileEmpty')?.classList.toggle('hidden', mobileVisible > 0);

        document.querySelectorAll('#refDesktopBody .ref-row').forEach((el) => {
            const match = el.dataset.grup === currentGrup && (!q || (el.dataset.search || '').includes(q));
            el.classList.toggle('hidden', !match);
            if (match) desktopVisible++;
        });
        document.getElementById('refDesktopEmpty')?.classList.toggle('hidden', desktopVisible > 0);
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openRefModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeRefModal(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openAddRefModal() {
        const sel = document.getElementById('addRefGrup');
        if (sel) sel.value = currentGrup;
        openRefModal('addRefModal');
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openEditRefModal(btn) {
        document.getElementById('editRefForm').action = btn.dataset.action;
        document.getElementById('editRefGrup').value = btn.dataset.grup;
        document.getElementById('editRefNama').value = btn.dataset.nama;
        document.getElementById('editRefKet').value = btn.dataset.keterangan || '';
        document.getElementById('editRefUrutan').value = btn.dataset.urutan || '1';
        document.getElementById('editRefAktif').value = btn.dataset.aktif || '1';
        openRefModal('editRefModal');
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openDeleteRefModal(btn) {
        document.getElementById('deleteRefForm').action = btn.dataset.action;
        document.getElementById('deleteRefNama').textContent = btn.dataset.nama || '-';
        openRefModal('deleteRefModal');
    }


    // Pengaturan blok sembunyikan dan tampilkan (hide/expand) tersimpan per halaman
    const MASTER_COLLAPSE_KEY = 'simontu_collapse_referensi';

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
        const defaults = { ref_grup: true, ref_list: true };
        Object.keys(defaults).forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : defaults[key];
            setMasterBlockState(key, expanded, false);
        });
    }

    // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
    document.addEventListener('DOMContentLoaded', () => {
        initMasterBlocks();
        selectGrupTab(currentGrup);
    });
</script>
@endpush