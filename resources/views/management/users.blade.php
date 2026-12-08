{{-- Menggunakan kerangka tata letak utama aplikasi --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman pada bilah atas dan tab peramban --}}
@section('page_title', 'Master Data — Pengguna & Karyawan')

{{-- Memulai bagian konten utama halaman pengelolaan pengguna dan karyawan --}}
@section('content')
@php
    // Menghitung ringkasan jumlah pengguna berdasarkan status akun dan data karyawan
    $totalUsers    = $users->count();
    $aktifUsers    = $users->where('status', 'Aktif')->count();
    $nonaktifUsers = $users->where('status', 'Nonaktif')->count();
    $totalKaryawan = $karyawan->count();
@endphp

{{-- Wadah utama halaman dengan jarak vertikal antarkomponen --}}
<div class="space-y-6">
    {{-- Kartu kepala halaman beserta tombol pintasan navigasi modul terkait --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 sm:p-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        {{-- Identitas dan keterangan singkat modul pengguna --}}
        <div class="flex items-start gap-3.5">
            <div class="w-11 h-11 rounded-xl bg-blue-50 border border-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-slate-800">Pengelolaan Pengguna &amp; Karyawan</h3>
                <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                    Kelola akun akses sistem, aktivasi pendaftar baru, serta pemetaan data karyawan internal.
                </p>
            </div>
        </div>

        {{-- Kelompok tombol pintasan menuju halaman hak akses, unit kerja, dan Task Manager --}}
        <div class="flex flex-wrap items-center gap-2">
            {{-- Tombol pintasan menuju halaman pengaturan hak akses --}}
            <a
                href="{{ route('mgmt.roles') }}"
                class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition active:scale-[0.98]"
            >
                <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span>Hak Akses</span>
            </a>

            {{-- Tombol pintasan menuju halaman master unit kerja --}}
            <a
                href="{{ route('mgmt.satker') }}"
                class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition active:scale-[0.98]"
            >
                <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                </svg>
                <span>Unit Kerja</span>
            </a>

            {{-- Tombol pintasan menuju halaman Task Manager dengan animasi panah --}}
            <a
                href="{{ route('tasks.index') }}"
                class="group inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-xs font-semibold transition active:scale-[0.98]"
            >
                <span>Buka Task Manager</span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Baris empat kartu ringkasan indikator yang dapat diklik untuk menyaring data --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Kartu indikator total seluruh pengguna --}}
        <button
            type="button"
            onclick="setUserStatusFilter('')"
            class="text-left bg-white rounded-2xl border border-slate-200/70 hover:border-blue-300 shadow-sm hover:shadow-md p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Total Pengguna</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-slate-800 tabular-nums mt-2">{{ $totalUsers }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Klik untuk tampilkan semua akun</div>
        </button>

        {{-- Kartu indikator akun berstatus aktif --}}
        <button
            type="button"
            onclick="setUserStatusFilter('Aktif')"
            class="text-left bg-white rounded-2xl border border-slate-200/70 hover:border-emerald-300 shadow-sm hover:shadow-md p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Akun Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-emerald-600 tabular-nums mt-2">{{ $aktifUsers }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Klik untuk saring akun aktif</div>
        </button>

        {{-- Kartu indikator akun berstatus nonaktif --}}
        <button
            type="button"
            onclick="setUserStatusFilter('Nonaktif')"
            class="text-left bg-white rounded-2xl border border-slate-200/70 hover:border-amber-300 shadow-sm hover:shadow-md p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Akun Nonaktif</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold {{ $nonaktifUsers > 0 ? 'text-amber-600' : 'text-slate-400' }} tabular-nums mt-2">{{ $nonaktifUsers }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Menunggu aktivasi administrator</div>
        </button>

        {{-- Kartu indikator jumlah data karyawan internal --}}
        <button
            type="button"
            onclick="scrollToKaryawanSection()"
            class="text-left bg-white rounded-2xl border border-slate-200/70 hover:border-blue-300 shadow-sm hover:shadow-md p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs font-medium text-slate-500">Data Karyawan</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </span>
            </div>
            <div class="text-2xl font-extrabold text-blue-600 tabular-nums mt-2">{{ $totalKaryawan }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Klik untuk menuju tabel karyawan</div>
        </button>
    </div>

    {{-- Tata letak dua kolom: formulir penambahan di kiri dan daftar tabel di kanan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kartu formulir penambahan pengguna dan karyawan baru --}}
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-5">
            {{-- Kepala kartu formulir tambah pengguna --}}
            <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m-3-3h6"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-800">Tambah Pengguna &amp; Karyawan</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">Akun baru otomatis terhubung dengan data karyawan.</p>
                </div>
            </div>

            {{-- Formulir pengiriman data pengguna baru ke server --}}
            <form id="addUserForm" action="{{ route('mgmt.users.store') }}" method="POST" class="space-y-3.5 text-xs">
                {{-- Token keamanan CSRF untuk perlindungan pengiriman formulir --}}
                @csrf

                {{-- Kolom masukan username akun --}}
                <div>
                    <label for="addUname" class="block font-semibold text-slate-700 mb-1">Username *</label>
                    <input
                        id="addUname"
                        type="text"
                        name="uname"
                        value="{{ old('uname') }}"
                        required
                        placeholder="Contoh: budi_staf"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                {{-- Kolom masukan kata sandi awal dengan tombol tampilkan sandi --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="addPassword" class="block font-semibold text-slate-700">Kata Sandi *</label>
                        <button
                            type="button"
                            onclick="generateDefaultPassword()"
                            class="text-[10px] font-semibold text-blue-600 hover:text-blue-700 transition"
                        >
                            Buat Sandi
                        </button>
                    </div>
                    <div class="relative">
                        <input
                            id="addPassword"
                            type="password"
                            name="password"
                            required
                            value="123456"
                            placeholder="Minimal 4 karakter"
                            class="w-full rounded-xl border border-slate-200 pl-3.5 pr-10 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        {{-- Tombol ubah visibilitas karakter kata sandi --}}
                        <button
                            type="button"
                            onclick="togglePasswordVisibility('addPassword', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- Kolom masukan nama lengkap pengguna --}}
                <div>
                    <label for="addNama" class="block font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input
                        id="addNama"
                        type="text"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                        placeholder="Contoh: Budi Santoso"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                {{-- Kolom masukan jabatan atau bidang kerja --}}
                <div>
                    <label for="addJabatan" class="block font-semibold text-slate-700 mb-1">Jabatan / Bidang</label>
                    <input
                        id="addJabatan"
                        type="text"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Contoh: Staf Infrastruktur Jaringan"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                {{-- Kolom masukan alamat surel --}}
                <div>
                    <label for="addEmail" class="block font-semibold text-slate-700 mb-1">Alamat Email *</label>
                    <input
                        id="addEmail"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="nama@unsada.ac.id"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                {{-- Pilihan status aktivasi akun --}}
                <div>
                    <label for="addStatus" class="block font-semibold text-slate-700 mb-1">Status Akun *</label>
                    <select id="addStatus" name="status" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                {{-- Baris tombol simpan dan atur ulang formulir --}}
                <div class="flex items-center gap-2 pt-1">
                    <button
                        type="submit"
                        class="flex-1 inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl btn-primary-grad text-white font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                        <span>Simpan Pengguna</span>
                    </button>

                    <button
                        type="button"
                        onclick="resetAddUserForm()"
                        class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 font-semibold transition active:scale-[0.98]"
                    >
                        Reset
                    </button>
                </div>
            </form>
        </div>

        {{-- Kolom kanan: tabel daftar pengguna dan tabel karyawan internal --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Kartu tabel daftar akun pengguna --}}
            <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
                {{-- Bilah judul tabel pengguna beserta kotak pencarian dan tombol ekspor --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Daftar Pengguna</h3>
                        <p id="userVisibleInfo" class="text-xs text-slate-400 mt-0.5">
                            Menampilkan {{ $totalUsers }} dari {{ $totalUsers }} akun terdaftar.
                        </p>
                    </div>

                    {{-- Kelompok kontrol pencarian dan ekspor data pengguna --}}
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative">
                            <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                            </svg>
                            <input
                                id="userSearchInput"
                                type="text"
                                oninput="filterUserRows()"
                                placeholder="Cari nama, username, email..."
                                class="rounded-xl border border-slate-200 pl-8 pr-8 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-52 sm:w-56 transition"
                            >
                            <button
                                id="clearUserSearchBtn"
                                type="button"
                                onclick="clearUserSearch()"
                                aria-label="Hapus pencarian pengguna"
                                class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-sm leading-none"
                            >
                                &times;
                            </button>
                        </div>

                        {{-- Tombol ekspor daftar pengguna yang sedang tampil ke berkas CSV --}}
                        <button
                            type="button"
                            onclick="exportUsersCsv()"
                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 text-xs font-semibold transition active:scale-[0.98]"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                            </svg>
                            <span>Export CSV</span>
                        </button>
                    </div>
                </div>

                {{-- Bilah tombol penyaringan cepat berdasarkan status akun --}}
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <button
                        type="button"
                        data-status-filter=""
                        onclick="setUserStatusFilter('')"
                        class="user-status-tab px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-blue-600 text-white border border-blue-600 transition"
                    >
                        Semua ({{ $totalUsers }})
                    </button>
                    <button
                        type="button"
                        data-status-filter="Aktif"
                        onclick="setUserStatusFilter('Aktif')"
                        class="user-status-tab px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition"
                    >
                        Aktif ({{ $aktifUsers }})
                    </button>
                    <button
                        type="button"
                        data-status-filter="Nonaktif"
                        onclick="setUserStatusFilter('Nonaktif')"
                        class="user-status-tab px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-slate-50 text-slate-600 hover:bg-slate-100 border border-slate-200 transition"
                    >
                        Nonaktif ({{ $nonaktifUsers }})
                    </button>
                </div>

                {{-- Pembungkus tabel pengguna agar responsif --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                                <th class="py-3 px-3">Pengguna</th>
                                <th class="py-3 px-3">Username</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="userTableBody" class="divide-y divide-slate-100 text-xs">
                            @forelse($users as $u)
                                @php
                                    // Membentuk inisial dua huruf dari nama lengkap pengguna
                                    $inisial = collect(explode(' ', trim($u->nama ?? 'U')))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                        ->implode('');

                                    // Menyiapkan kata kunci pencarian gabungan username, nama, dan email
                                    $searchKey = mb_strtolower($u->uname . ' ' . $u->nama . ' ' . $u->email);

                                    // Menandai apakah baris merupakan akun yang sedang masuk saat ini
                                    $isSelf = (int) $u->id === (int) Auth::id();
                                @endphp
                                <tr
                                    class="user-row hover:bg-slate-50/80 transition"
                                    data-search="{{ $searchKey }}"
                                    data-status="{{ $u->status }}"
                                    data-uname="{{ $u->uname }}"
                                    data-nama="{{ $u->nama }}"
                                    data-email="{{ $u->email }}"
                                    data-jabatan="{{ $u->karyawan->jabatan ?? '-' }}"
                                >
                                    {{-- Identitas nama, email, dan avatar inisial pengguna --}}
                                    <td class="py-3 px-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                                                {{ $inisial }}
                                            </div>
                                            <div class="min-w-0">
                                                <div class="flex items-center gap-1.5">
                                                    <span class="font-semibold text-slate-800 truncate">{{ $u->nama }}</span>
                                                    @if($isSelf)
                                                        <span class="px-1.5 py-0.5 rounded bg-indigo-50 border border-indigo-100 text-indigo-600 text-[9px] font-bold uppercase tracking-wide shrink-0">Anda</span>
                                                    @endif
                                                </div>
                                                <div class="text-[11px] text-slate-400 truncate">{{ $u->email }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Tombol lencana username yang dapat diklik untuk menyalin teks --}}
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        <button
                                            type="button"
                                            onclick="copyUsername(this, '{{ e($u->uname) }}')"
                                            title="Klik untuk menyalin username"
                                            class="group inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-50 hover:bg-blue-50 border border-slate-200/80 hover:border-blue-200 font-mono text-slate-700 hover:text-blue-700 text-[11px] transition active:scale-[0.97]"
                                        >
                                            <span class="uname-label">{{ $u->uname }}</span>
                                            <svg class="w-3 h-3 text-slate-400 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                                            </svg>
                                        </button>
                                    </td>

                                    {{-- Lencana indikator status akun aktif atau nonaktif --}}
                                    <td class="py-3 px-3 whitespace-nowrap">
                                        @if($u->status === 'Aktif')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kelompok tombol aksi status, ubah data, dan hapus akun --}}
                                    <td class="py-3 px-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center justify-end gap-1.5">
                                            {{-- Tombol ubah status aktivasi cepat untuk akun selain diri sendiri --}}
                                            @if(!$isSelf)
                                                <form action="{{ route('mgmt.users.update', $u) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="uname" value="{{ $u->uname }}">
                                                    <input type="hidden" name="nama" value="{{ $u->nama }}">
                                                    <input type="hidden" name="email" value="{{ $u->email }}">
                                                    <input type="hidden" name="jabatan" value="{{ $u->karyawan->jabatan ?? '' }}">
                                                    <input type="hidden" name="status" value="{{ $u->status === 'Aktif' ? 'Nonaktif' : 'Aktif' }}">
                                                    <button
                                                        type="submit"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-semibold border transition active:scale-[0.97] {{ $u->status === 'Aktif' ? 'bg-amber-50 hover:bg-amber-500 text-amber-700 hover:text-white border-amber-200 hover:border-amber-500' : 'bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border-emerald-200 hover:border-emerald-600' }}"
                                                    >
                                                        @if($u->status === 'Aktif')
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <circle cx="12" cy="12" r="9"/>
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6"/>
                                                            </svg>
                                                            <span>Nonaktifkan</span>
                                                        @else
                                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            <span>Aktifkan</span>
                                                        @endif
                                                    </button>
                                                </form>
                                            @endif

                                            {{-- Tombol membuka modal pembaruan data pengguna --}}
                                            <button
                                                type="button"
                                                onclick="openEditUserModal(this)"
                                                data-action="{{ route('mgmt.users.update', $u) }}"
                                                data-uname="{{ $u->uname }}"
                                                data-nama="{{ $u->nama }}"
                                                data-email="{{ $u->email }}"
                                                data-jabatan="{{ $u->karyawan->jabatan ?? '' }}"
                                                data-status="{{ $u->status }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 font-semibold text-[11px] transition active:scale-[0.97]"
                                            >
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                                </svg>
                                                <span>Edit</span>
                                            </button>

                                            {{-- Tombol membuka modal konfirmasi penghapusan akun --}}
                                            @if(!$isSelf)
                                                <button
                                                    type="button"
                                                    onclick="openDeleteUserModal(this)"
                                                    data-action="{{ route('mgmt.users.destroy', $u) }}"
                                                    data-nama="{{ $u->nama }}"
                                                    data-uname="{{ $u->uname }}"
                                                    data-email="{{ $u->email }}"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 font-semibold text-[11px] transition active:scale-[0.97]"
                                                >
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-10 text-center text-slate-400">Belum ada data pengguna terdaftar.</td>
                                </tr>
                            @endforelse

                            {{-- Baris pemberitahuan dinamis apabila hasil penyaringan pengguna kosong --}}
                            <tr id="userEmptyFilterRow" class="hidden">
                                <td colspan="4" class="py-10 text-center">
                                    <p class="text-xs text-slate-400">Tidak ada akun pengguna yang sesuai dengan pencarian atau filter status.</p>
                                    <button
                                        type="button"
                                        onclick="resetUserFilters()"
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

            {{-- Kartu tabel daftar karyawan internal --}}
            <div id="karyawanSectionCard" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
                {{-- Kepala kartu tabel karyawan beserta pencarian singkat --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-slate-800">Daftar Karyawan Internal</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-[11px] font-semibold tabular-nums">
                                {{ $totalKaryawan }} Orang
                            </span>
                        </div>
                        <p class="text-xs text-slate-400 mt-0.5">Data jabatan karyawan yang terhubung dengan akun pengguna internal.</p>
                    </div>

                    {{-- Kotak pencarian nama atau jabatan karyawan --}}
                    <div class="relative">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                        </svg>
                        <input
                            id="karyawanSearchInput"
                            type="text"
                            oninput="filterKaryawanRows()"
                            placeholder="Cari nama atau jabatan..."
                            class="rounded-xl border border-slate-200 pl-8 pr-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-52 transition"
                        >
                    </div>
                </div>

                {{-- Pembungkus tabel karyawan agar responsif --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                                <th class="py-3 px-3 w-12">No</th>
                                <th class="py-3 px-3">Nama Karyawan</th>
                                <th class="py-3 px-3">Jabatan / Bidang</th>
                            </tr>
                        </thead>
                        <tbody id="karyawanTableBody" class="divide-y divide-slate-100 text-xs">
                            @forelse($karyawan as $idx => $k)
                                @php
                                    // Membentuk kata kunci pencarian nama dan jabatan karyawan
                                    $karyawanSearch = mb_strtolower(($k->nama ?? '') . ' ' . ($k->jabatan ?? ''));
                                @endphp
                                <tr class="karyawan-row hover:bg-slate-50/80 transition" data-search="{{ $karyawanSearch }}">
                                    <td class="karyawan-row-number py-3 px-3 font-semibold text-slate-400 tabular-nums">{{ $idx + 1 }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-800">{{ $k->nama }}</td>
                                    <td class="py-3 px-3 text-slate-600">{{ $k->jabatan ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-slate-400">Belum ada data karyawan tercatat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal pembaruan data pengguna --}}
<div id="editUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md max-h-[90vh] flex flex-col rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        {{-- Kepala modal ubah data pengguna --}}
        <div class="hero-banner-grad px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display font-bold text-sm">Edit Data Pengguna</div>
                    <div class="text-[11px] text-blue-100 mt-0.5">Perbarui identitas, jabatan, status, atau kata sandi akun</div>
                </div>
            </div>
            <button type="button" onclick="closeEditUserModal()" class="text-white/80 hover:text-white text-xl leading-none px-1" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pembaruan data pengguna terpilih --}}
        <form id="editUserForm" method="POST" class="p-6 space-y-3.5 text-xs overflow-y-auto">
            {{-- Token keamanan CSRF dan metode HTTP PUT --}}
            @csrf
            @method('PUT')

            <div>
                <label for="euUname" class="block font-semibold text-slate-700 mb-1">Username *</label>
                <input id="euUname" type="text" name="uname" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 font-mono outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>

            <div>
                <label for="euNama" class="block font-semibold text-slate-700 mb-1">Nama Lengkap *</label>
                <input id="euNama" type="text" name="nama" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>

            <div>
                <label for="euEmail" class="block font-semibold text-slate-700 mb-1">Alamat Email *</label>
                <input id="euEmail" type="email" name="email" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>

            <div>
                <label for="euJabatan" class="block font-semibold text-slate-700 mb-1">Jabatan / Bidang</label>
                <input id="euJabatan" type="text" name="jabatan" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="euStatus" class="block font-semibold text-slate-700 mb-1">Status Akun</label>
                    <select id="euStatus" name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                        <option value="Aktif">Aktif</option>
                        <option value="Nonaktif">Nonaktif</option>
                    </select>
                </div>

                <div>
                    <label for="euPassword" class="block font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <div class="relative">
                        <input id="euPassword" type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full rounded-xl border border-slate-200 pl-3 pr-9 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                        <button
                            type="button"
                            onclick="togglePasswordVisibility('euPassword', this)"
                            aria-label="Tampilkan atau sembunyikan kata sandi baru"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Baris tombol pembatalan dan penyimpanan perubahan --}}
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeEditUserModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition active:scale-[0.98]">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal konfirmasi penghapusan akun pengguna --}}
<div id="deleteUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/50 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-md max-h-[90vh] flex flex-col rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        {{-- Kepala modal konfirmasi hapus pengguna --}}
        <div class="bg-rose-600 px-6 py-4 text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-white/15 flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    </svg>
                </div>
                <div>
                    <div class="font-display font-bold text-sm">Konfirmasi Hapus Pengguna</div>
                    <div class="text-[11px] text-rose-100 mt-0.5">Akun akan dihapus secara permanen dari sistem</div>
                </div>
            </div>
            <button type="button" onclick="closeDeleteUserModal()" class="text-white/80 hover:text-white text-xl leading-none px-1" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir pengiriman permintaan hapus pengguna --}}
        <form id="deleteUserForm" method="POST" class="p-6 space-y-4 text-xs overflow-y-auto">
            {{-- Token keamanan CSRF dan metode HTTP DELETE --}}
            @csrf
            @method('DELETE')

            <div class="rounded-xl bg-rose-50/70 border border-rose-100 p-4 space-y-1.5">
                <p class="text-slate-600 leading-relaxed">Apakah Anda yakin ingin menghapus akun pengguna berikut?</p>
                <div class="pt-1">
                    <div id="duNama" class="font-bold text-slate-800 text-xs">-</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">
                        <span id="duUname" class="font-mono text-rose-700 font-semibold">-</span>
                        <span class="mx-1 text-slate-300">|</span>
                        <span id="duEmail">-</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" onclick="closeDeleteUserModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold transition active:scale-[0.98]">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold shadow-sm transition active:scale-[0.98]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                    </svg>
                    <span>Ya, Hapus Akun</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

{{-- Skrip penyaringan pengguna, pencarian karyawan, ekspor CSV, dan kontrol modal --}}
@push('scripts')
<script>
    // Menyimpan status penyaringan akun yang sedang aktif
    let activeUserStatusFilter = '';

    // Mengubah visibilitas karakter kata sandi pada kolom masukan yang dituju
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.classList.toggle('text-blue-600', isPassword);
        btn.classList.toggle('text-slate-400', !isPassword);
    }

    // Menghasilkan kata sandi acak delapan karakter untuk formulir pengguna baru
    function generateDefaultPassword() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789';
        let result = '';
        for (let i = 0; i < 8; i += 1) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        const input = document.getElementById('addPassword');
        if (input) {
            input.value = result;
            input.type = 'text';
        }
    }

    // Mengatur ulang formulir tambah pengguna ke nilai bawaan
    function resetAddUserForm() {
        const form = document.getElementById('addUserForm');
        if (!form) return;
        form.reset();
        const passInput = document.getElementById('addPassword');
        if (passInput) {
            passInput.value = '123456';
            passInput.type = 'password';
        }
        document.getElementById('addUname')?.focus();
    }

    // Menetapkan filter status akun dan memperbarui tampilan tombol tab aktif
    function setUserStatusFilter(status) {
        activeUserStatusFilter = status;
        document.querySelectorAll('.user-status-tab').forEach((btn) => {
            const isActive = (btn.dataset.statusFilter || '') === status;
            btn.classList.toggle('bg-blue-600', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-blue-600', isActive);
            btn.classList.toggle('bg-slate-50', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200', !isActive);
        });
        filterUserRows();
    }

    // Menyaring baris tabel pengguna berdasarkan kata kunci dan status aktif
    function filterUserRows() {
        const searchInput = document.getElementById('userSearchInput');
        const clearBtn = document.getElementById('clearUserSearchBtn');
        const keyword = (searchInput?.value || '').trim().toLowerCase();

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', keyword === '');
        }

        const rows = Array.from(document.querySelectorAll('#userTableBody .user-row'));
        let visibleCount = 0;

        rows.forEach((row) => {
            const matchText = keyword === '' || (row.dataset.search || '').includes(keyword);
            const matchStatus = activeUserStatusFilter === '' || row.dataset.status === activeUserStatusFilter;
            const isVisible = matchText && matchStatus;
            row.classList.toggle('hidden', !isVisible);
            if (isVisible) visibleCount += 1;
        });

        const emptyRow = document.getElementById('userEmptyFilterRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', !(rows.length > 0 && visibleCount === 0));
        }

        const infoEl = document.getElementById('userVisibleInfo');
        if (infoEl) {
            infoEl.textContent = `Menampilkan ${visibleCount} dari ${rows.length} akun terdaftar.`;
        }
    }

    // Menghapus kata kunci pencarian pengguna dan memperbarui daftar
    function clearUserSearch() {
        const input = document.getElementById('userSearchInput');
        if (input) {
            input.value = '';
            input.focus();
        }
        filterUserRows();
    }

    // Mengatur ulang pencarian dan filter status pengguna ke kondisi awal
    function resetUserFilters() {
        const input = document.getElementById('userSearchInput');
        if (input) input.value = '';
        setUserStatusFilter('');
    }

    // Menyaring baris tabel karyawan internal berdasarkan nama atau jabatan
    function filterKaryawanRows() {
        const keyword = (document.getElementById('karyawanSearchInput')?.value || '').trim().toLowerCase();
        let visibleIndex = 0;
        document.querySelectorAll('#karyawanTableBody .karyawan-row').forEach((row) => {
            const isVisible = keyword === '' || (row.dataset.search || '').includes(keyword);
            row.classList.toggle('hidden', !isVisible);
            if (isVisible) {
                visibleIndex += 1;
                const numCell = row.querySelector('.karyawan-row-number');
                if (numCell) numCell.textContent = String(visibleIndex);
            }
        });
    }

    // Menggulir tampilan halaman secara halus menuju kartu daftar karyawan
    function scrollToKaryawanSection() {
        document.getElementById('karyawanSectionCard')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Menyalin username ke papan klip dengan umpan balik teks singkat
    function copyUsername(btn, username) {
        const labelEl = btn.querySelector('.uname-label');
        if (!navigator.clipboard || !labelEl) return;

        navigator.clipboard.writeText(username).then(() => {
            const originalText = labelEl.textContent;
            labelEl.textContent = 'Tersalin';
            setTimeout(() => {
                labelEl.textContent = originalText;
            }, 1200);
        }).catch(() => {});
    }

    // Mengekspor data pengguna yang sedang ditampilkan ke berkas CSV
    function exportUsersCsv() {
        const visibleRows = Array.from(document.querySelectorAll('#userTableBody .user-row'))
            .filter((row) => !row.classList.contains('hidden'));

        if (visibleRows.length === 0) return;

        const csvLines = ['No,Username,Nama Lengkap,Email,Jabatan,Status'];
        visibleRows.forEach((row, index) => {
            const uname   = (row.dataset.uname || '').replace(/"/g, '""');
            const nama    = (row.dataset.nama || '').replace(/"/g, '""');
            const email   = (row.dataset.email || '').replace(/"/g, '""');
            const jabatan = (row.dataset.jabatan || '').replace(/"/g, '""');
            const status  = (row.dataset.status || '').replace(/"/g, '""');
            csvLines.push(`${index + 1},"${uname}","${nama}","${email}","${jabatan}","${status}"`);
        });

        const blob = new Blob(['\uFEFF' + csvLines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = 'daftar_pengguna_simontu.csv';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }

    // Membuka modal pembaruan pengguna dengan mengisi data baris terpilih
    function openEditUserModal(btn) {
        const modal = document.getElementById('editUserModal');
        document.getElementById('editUserForm').action = btn.dataset.action;
        document.getElementById('euUname').value       = btn.dataset.uname || '';
        document.getElementById('euNama').value        = btn.dataset.nama || '';
        document.getElementById('euEmail').value       = btn.dataset.email || '';
        document.getElementById('euJabatan').value     = btn.dataset.jabatan || '';
        document.getElementById('euStatus').value      = btn.dataset.status || 'Aktif';

        const passInput = document.getElementById('euPassword');
        if (passInput) {
            passInput.value = '';
            passInput.type = 'password';
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup modal pembaruan pengguna
    function closeEditUserModal() {
        const modal = document.getElementById('editUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Membuka modal konfirmasi penghapusan akun pengguna
    function openDeleteUserModal(btn) {
        const modal = document.getElementById('deleteUserModal');
        document.getElementById('deleteUserForm').action = btn.dataset.action;
        document.getElementById('duNama').textContent    = btn.dataset.nama || '-';
        document.getElementById('duUname').textContent   = btn.dataset.uname || '-';
        document.getElementById('duEmail').textContent   = btn.dataset.email || '-';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup modal konfirmasi penghapusan akun pengguna
    function closeDeleteUserModal() {
        const modal = document.getElementById('deleteUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Menutup modal ubah pengguna ketika area latar belakang diklik
    document.getElementById('editUserModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'editUserModal') closeEditUserModal();
    });

    // Menutup modal hapus pengguna ketika area latar belakang diklik
    document.getElementById('deleteUserModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'deleteUserModal') closeDeleteUserModal();
    });

    // Menutup seluruh modal aktif ketika tombol Escape ditekan
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditUserModal();
            closeDeleteUserModal();
        }
    });
</script>
@endpush