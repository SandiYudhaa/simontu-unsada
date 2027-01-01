{{-- Halaman manajemen Pengguna dan Data Karyawan internal beserta filter, modal tambah, ubah, detail, dan hapus --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Pengguna')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php

    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalUsers    = $users->count();
    // Menyaring data yang berstatus aktif
    $aktifUsers    = $users->where('status', 'Aktif')->count();
    // Menyaring data yang berstatus aktif
    $nonaktifUsers = $users->where('status', 'Nonaktif')->count();
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalKaryawan = $karyawan->count();

    $homeBaseOptions = isset($satkers) ? $satkers : collect();
    $agamaOptions = ['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
    $statusPegawaiOptions = ['Aktif', 'Cuti', 'Tugas Belajar', 'Nonaktif'];
    $jenisPegawaiOptions = [
        'Dosen Tetap',
        'Dosen Tidak Tetap',
        'Karyawan Tetap (Tendik)',
        'Karyawan Kontrak',
        'Karyawan Pengawas Ujian',
        'Honorer / Magang',
    ];
    $golonganOptions = [
        'I/a', 'I/b', 'I/c', 'I/d',
        'II/a', 'II/b', 'II/c', 'II/d',
        'III/a', 'III/b', 'III/c', 'III/d',
        'IV/a', 'IV/b', 'IV/c', 'IV/d', 'IV/e',
        'Non-Golongan',
    ];
    $jabfungOptions = [
        'Tenaga Pengajar',
        'Asisten Ahli',
        'Lektor',
        'Lektor Kepala',
        'Guru Besar / Profesor',
        'Tenaga Kependidikan (Non-Fungsional)',
    ];
    $jabatanStrukturalOptions = [
        'Rektor',
        'Wakil Rektor',
        'Dekan',
        'Wakil Dekan',
        'Ketua Program Studi',
        'Sekretaris Program Studi',
        'Kepala Biro',
        'Kepala Lembaga',
        'Kepala UPT',
        'Kepala Bagian',
        'Kepala Subbagian',
        'Koordinator',
        'Staf Unit Kerja',
        'Non-Struktural',
    ];
@endphp

<div class="space-y-5 pb-20 sm:pb-8">

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 sm:p-6 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
        <div class="min-w-0">
            <h3 class="text-base sm:text-lg font-bold text-slate-800 leading-snug">Manajemen Pengguna dan Karyawan</h3>
            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                Kelola akun pengguna, aktivasi, dan data karyawan.
            </p>
        </div>

        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
        <div class="grid grid-cols-3 sm:flex sm:flex-wrap items-center gap-2 shrink-0">
            <button
                type="button"
                onclick="openAddUserModal()"
                class="col-span-3 sm:col-span-1 h-10 inline-flex items-center justify-center gap-1.5 px-4 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 active:scale-[0.98] whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                </svg>
                <span>Tambah Pengguna</span>
            </button>

            <a
                href="{{ route('mgmt.roles') }}"
                class="group h-10 inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-[11.5px] sm:text-xs font-semibold transition active:scale-[0.98] whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5 shrink-0 text-slate-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span>Role</span>
            </a>

            <a
                href="{{ route('mgmt.satker') }}"
                class="group h-10 inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 border border-slate-200 text-[11.5px] sm:text-xs font-semibold transition active:scale-[0.98] whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5 shrink-0 text-slate-500 group-hover:text-blue-600 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                </svg>
                <span>Unit Kerja</span>
            </a>

            <a
                href="{{ route('tasks.index') }}"
                class="group h-10 inline-flex items-center justify-center gap-1.5 px-2.5 sm:px-3.5 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 text-[11.5px] sm:text-xs font-semibold transition active:scale-[0.98] whitespace-nowrap"
            >
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2M9 5h6"/>
                </svg>
                <span>Tugas</span>
            </a>
        </div>
    </div>

    <div class="space-y-3">
        <div class="flex items-center justify-between gap-2 px-1">
            <span class="text-xs font-bold text-slate-700">Ringkasan Statistik</span>
            <button
                type="button"
                data-collapse-btn="users_kpi"
                onclick="toggleMasterBlock('users_kpi')"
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
        <div data-collapse-body="users_kpi" class="grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4">
        <button
            type="button"
            data-kpi-status=""
            onclick="setUserStatusFilter('')"
            class="user-kpi-card flex flex-col justify-between text-left bg-white rounded-2xl border border-blue-300 ring-2 ring-blue-500/15 hover:border-blue-400 shadow-sm hover:shadow-md p-4 sm:p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2 w-full">
                <span class="text-xs font-semibold text-slate-600 leading-snug break-words">Total Pengguna</span>
                <span class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                    </svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-extrabold text-slate-800 tabular-nums leading-none">{{ $totalUsers }}</div>
                <div class="text-[11px] text-slate-400 mt-1.5 leading-snug break-words">Semua akun terdaftar</div>
            </div>
        </button>

        <button
            type="button"
            data-kpi-status="Aktif"
            onclick="setUserStatusFilter('Aktif')"
            class="user-kpi-card flex flex-col justify-between text-left bg-white rounded-2xl border border-slate-200/70 hover:border-emerald-300 shadow-sm hover:shadow-md p-4 sm:p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2 w-full">
                <span class="text-xs font-semibold text-slate-600 leading-snug break-words">Akun Aktif</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-extrabold text-emerald-600 tabular-nums leading-none">{{ $aktifUsers }}</div>
                <div class="text-[11px] text-slate-400 mt-1.5 leading-snug break-words">Berstatus aktif</div>
            </div>
        </button>

        <button
            type="button"
            data-kpi-status="Nonaktif"
            onclick="setUserStatusFilter('Nonaktif')"
            class="user-kpi-card flex flex-col justify-between text-left {{ $nonaktifUsers > 0 ? 'bg-amber-50/40 border-amber-300' : 'bg-white border-slate-200/70' }} rounded-2xl border hover:border-amber-400 shadow-sm hover:shadow-md p-4 sm:p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2 w-full">
                <span class="text-xs font-semibold text-slate-600 leading-snug break-words">Akun Nonaktif</span>
                <span class="relative w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                    @if($nonaktifUsers > 0)
                        <span class="absolute -top-0.5 -right-0.5 flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-500"></span>
                        </span>
                    @endif
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01"/>
                    </svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-extrabold {{ $nonaktifUsers > 0 ? 'text-amber-600' : 'text-slate-400' }} tabular-nums leading-none">{{ $nonaktifUsers }}</div>
                <div class="text-[11px] text-slate-400 mt-1.5 leading-snug break-words">Menunggu aktivasi</div>
            </div>
        </button>

        <button
            type="button"
            onclick="scrollToKaryawanSection()"
            class="flex flex-col justify-between text-left bg-white rounded-2xl border border-slate-200/70 hover:border-blue-300 shadow-sm hover:shadow-md p-4 sm:p-5 transition active:scale-[0.99]"
        >
            <div class="flex items-center justify-between gap-2 w-full">
                <span class="text-xs font-semibold text-slate-600 leading-snug break-words">Data Karyawan</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </span>
            </div>
            <div class="mt-2.5">
                <div class="text-2xl font-extrabold text-blue-600 tabular-nums leading-none">{{ $totalKaryawan }}</div>
                <div class="text-[11px] text-slate-400 mt-1.5 leading-snug break-words">Karyawan internal</div>
            </div>
        </button>
        </div>
    </div>

    <div data-collapse-card="users_list" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
        <div data-collapse-header="users_list" class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <h3 class="text-sm font-bold text-slate-800">Daftar Pengguna</h3>
                    <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums whitespace-nowrap shrink-0">{{ $totalUsers }}</span>
                </div>
                <p id="userVisibleInfo" class="text-xs text-slate-400 mt-0.5">
                    Menampilkan {{ $totalUsers }} dari {{ $totalUsers }} akun terdaftar.
                </p>
            </div>
            <button
                type="button"
                data-collapse-btn="users_list"
                onclick="toggleMasterBlock('users_list')"
                aria-expanded="true"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
            >
                <span data-collapse-label>Sembunyikan</span>
                <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>

        <div data-collapse-body="users_list" class="space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                <div class="relative w-full sm:w-auto">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        id="userSearchInput"
                        type="text"
                        oninput="filterUserRows(1)"
                        placeholder="Cari nama, username, email..."
                        class="rounded-xl border border-slate-200 pl-8 pr-8 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full sm:w-64 transition"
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

                <button
                    type="button"
                    onclick="exportUsersCsv()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 hover:border-emerald-600 text-xs font-semibold transition active:scale-[0.98]"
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
                data-status-filter=""
                onclick="setUserStatusFilter('')"
                class="user-status-tab px-3 py-1.5 rounded-lg text-[11px] font-semibold bg-[#1b3b6f] text-white border border-[#1b3b6f] transition"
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

        {{-- Tampilan kartu responsif khusus mobile & tablet agar seluruh informasi dan tombol aksi terbaca penuh --}}
        <div id="userMobileList" class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($users as $u)
                @php
                    $inisial = collect(explode(' ', trim($u->nama ?? 'U')))
                        ->filter()
                        ->take(2)
                        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                        ->implode('');

                    $uRoles = $u->roleUsers
                        ->map(fn ($ru) => $ru->role?->nama_role)
                        ->filter()
                        ->unique()
                        ->values()
                        ->all();
                    if (empty($uRoles)) {
                        $fallbackRole = $u->roleUser?->role?->nama_role;
                        $uRoles = $fallbackRole ? [$fallbackRole] : ['Belum diatur'];
                    }
                    $isSelf = (int) $u->id === (int) Auth::id();
                @endphp
                <div class="user-mobile-card rounded-2xl border border-slate-200/85 bg-slate-50/50 p-3.5 space-y-3" data-user-idx="{{ $loop->index }}">
                    <div class="flex items-start justify-between gap-2.5">
                        <div class="flex items-start gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-[#eef3fa] border border-[#d6e2f2] text-[#1b3b6f] font-bold text-xs flex items-center justify-center shrink-0">
                                {{ $inisial }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="font-bold text-slate-800 text-[13px] leading-snug break-words">{{ $u->nama }}</span>
                                    @if($isSelf)
                                        <span class="px-1.5 py-0.5 rounded bg-indigo-50 border border-indigo-200/80 text-indigo-700 text-[9px] font-bold uppercase tracking-wide shrink-0">Anda</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 leading-snug break-words mt-0.5">{{ $u->email }}</div>
                            </div>
                        </div>
                        @if($u->status === 'Aktif')
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold whitespace-nowrap shrink-0">Aktif</span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold whitespace-nowrap shrink-0">Nonaktif</span>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-200/70">
                        <button
                            type="button"
                            onclick="copyUsername(this, '{{ e($u->uname) }}')"
                            title="Klik untuk menyalin username"
                            class="group inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-white hover:bg-[#eef3fa] border border-slate-200 hover:border-[#2b4c7e]/40 font-mono text-slate-700 hover:text-[#1b3b6f] text-[11px] transition max-w-full"
                        >
                            <span class="uname-label break-all text-left">{{ $u->uname }}</span>
                            <svg class="w-3 h-3 text-slate-400 group-hover:text-[#1b3b6f] shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
                            </svg>
                        </button>

                        <div class="flex flex-wrap items-center gap-1">
                            @foreach($uRoles as $roleItem)
                                @php
                                    $roleBadge = match($roleItem) {
                                        'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                        'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        default   => 'bg-slate-100 text-slate-600 border-slate-200',
                                    };
                                @endphp
                                <span class="inline-block px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $roleBadge }}">{{ $roleItem }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid {{ $isSelf ? 'grid-cols-1' : 'grid-cols-3' }} gap-1.5 pt-1">
                        @if(!$isSelf)
                            <form action="{{ route('mgmt.users.update', $u) }}" method="POST" class="contents">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="uname" value="{{ $u->uname }}">
                                <input type="hidden" name="nama" value="{{ $u->nama }}">
                                <input type="hidden" name="email" value="{{ $u->email }}">
                                <input type="hidden" name="jabatan" value="{{ $u->karyawan->jabatan ?? '' }}">
                                <input type="hidden" name="status" value="{{ $u->status === 'Aktif' ? 'Nonaktif' : 'Aktif' }}">
                                <button
                                    type="submit"
                                    class="inline-flex items-center justify-center gap-1 px-2 py-2 rounded-xl text-[11px] font-semibold border transition {{ $u->status === 'Aktif' ? 'bg-amber-50 hover:bg-amber-500 text-amber-700 hover:text-white border-amber-200' : 'bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border-emerald-200' }}"
                                >
                                    <span>{{ $u->status === 'Aktif' ? 'Nonaktif' : 'Aktifkan' }}</span>
                                </button>
                            </form>
                        @endif

                        <button
                            type="button"
                            onclick="openEditUserModal(this)"
                            data-action="{{ route('mgmt.users.update', $u) }}"
                            data-uname="{{ $u->uname }}"
                            data-nama="{{ $u->nama }}"
                            data-email="{{ $u->email }}"
                            data-jabatan="{{ $u->karyawan->jabatan ?? '' }}"
                            data-status="{{ $u->status }}"
                            class="inline-flex items-center justify-center gap-1 px-2 py-2 rounded-xl bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] font-semibold text-[11px] transition"
                        >
                            <span>Edit</span>
                        </button>

                        @if(!$isSelf)
                            <button
                                type="button"
                                onclick="openDeleteUserModal(this)"
                                data-action="{{ route('mgmt.users.destroy', $u) }}"
                                data-nama="{{ $u->nama }}"
                                data-uname="{{ $u->uname }}"
                                data-email="{{ $u->email }}"
                                class="inline-flex items-center justify-center gap-1 px-2 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-semibold text-[11px] transition"
                            >
                                <span>Hapus</span>
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">Belum ada data pengguna terdaftar.</div>
            @endforelse

            <div id="userMobileEmptyFilter" class="hidden md:col-span-2 py-8 text-center">
                <p class="text-xs text-slate-400">Tidak ada akun pengguna yang sesuai dengan pencarian atau filter status.</p>
                <button type="button" onclick="resetUserFilters()" class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#dce7f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition">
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
                        <th class="py-3 px-3">Pengguna</th>
                        <th class="py-3 px-3">Username</th>
                        <th class="py-3 px-3">Role</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody id="userTableBody" class="divide-y divide-slate-100 text-xs">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($users as $u)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Membentuk inisial nama pengguna sebagai avatar cadangan
                            $inisial = collect(explode(' ', trim($u->nama ?? 'U')))
                                ->filter()
                                ->take(2)
                                ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->implode('');

                            // Menyiapkan seluruh nama role milik pengguna untuk ditampilkan
                            $uRoles = $u->roleUsers
                                ->map(fn ($ru) => $ru->role?->nama_role)
                                ->filter()
                                ->unique()
                                ->values()
                                ->all();
                            if (empty($uRoles)) {
                                $fallbackRole = $u->roleUser?->role?->nama_role;
                                $uRoles = $fallbackRole ? [$fallbackRole] : ['Belum diatur'];
                            }

                            // Menyiapkan variabel $searchKey untuk kebutuhan tampilan
                            $searchKey = mb_strtolower($u->uname . ' ' . $u->nama . ' ' . $u->email . ' ' . implode(' ', $uRoles));
                            // Menyiapkan variabel $isSelf untuk kebutuhan tampilan
                            $isSelf = (int) $u->id === (int) Auth::id();
                        @endphp
                        <tr
                            class="user-row hover:bg-slate-50/80 transition"
                            data-user-idx="{{ $loop->index }}"
                            data-search="{{ $searchKey }}"
                            data-status="{{ $u->status }}"
                            data-uname="{{ $u->uname }}"
                            data-nama="{{ $u->nama }}"
                            data-email="{{ $u->email }}"
                            data-jabatan="{{ $u->karyawan->jabatan ?? '-' }}"
                        >
                            <td class="py-3 px-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 border border-blue-100 text-blue-700 font-bold text-[11px] flex items-center justify-center shrink-0">
                                        {{ $inisial }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-semibold text-slate-800 leading-snug break-words">{{ $u->nama }}</span>
                                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                            @if($isSelf)
                                                <span class="px-1.5 py-0.5 rounded bg-indigo-50 border border-indigo-100 text-indigo-600 text-[9px] font-bold uppercase tracking-wide shrink-0">Anda</span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400 leading-snug break-all">{{ $u->email }}</div>
                                    </div>
                                </div>
                            </td>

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

                            <td class="py-3 px-3">
                                <div class="flex flex-wrap items-center gap-1">
                                    @foreach($uRoles as $roleItem)
                                        @php
                                            $roleBadge = match($roleItem) {
                                                'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                                'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default   => 'bg-slate-100 text-slate-600 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $roleBadge }}">
                                            {{ $roleItem }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>

                            <td class="py-3 px-3 whitespace-nowrap">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($u->status === 'Aktif')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-semibold">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if(!$isSelf)
                                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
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
                                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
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

                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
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
                            <td colspan="5" class="py-10 text-center text-slate-400">Belum ada data pengguna terdaftar.</td>
                        </tr>
                    @endforelse

                    <tr id="userEmptyFilterRow" class="hidden">
                        <td colspan="5" class="py-10 text-center">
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

        <div id="userPaginationBar" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
            <div id="userPageRange" class="text-slate-500"></div>
            <div class="flex flex-wrap items-center gap-3">
                <label for="userPerPage" class="inline-flex items-center gap-1.5 text-slate-500">
                    <span>Baris</span>
                    <select id="userPerPage" onchange="filterUserRows(1)" class="rounded-lg border border-slate-200 px-2.5 py-1.5 bg-white font-semibold text-slate-700 tabular-nums outline-none focus:border-blue-500">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </label>
                <div id="userPageButtons" class="flex flex-wrap items-center gap-1"></div>
            </div>
        </div>
        </div>
    </div>

    <div id="karyawanSectionCard" data-collapse-card="users_karyawan" class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
        <div data-collapse-header="users_karyawan" class="flex items-start justify-between gap-3 border-b border-slate-100 pb-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                    <h3 class="text-sm font-bold text-slate-800">Daftar Karyawan Internal</h3>
                    <span id="karyawanCountBadge" class="px-2.5 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums whitespace-nowrap shrink-0">
                        {{ $totalKaryawan }} Orang
                    </span>
                </div>
                <p id="karyawanVisibleInfo" class="text-xs text-slate-400 mt-0.5">Data kepegawaian karyawan internal.</p>
            </div>
            <button
                type="button"
                data-collapse-btn="users_karyawan"
                onclick="toggleMasterBlock('users_karyawan')"
                aria-expanded="true"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
            >
                <span data-collapse-label>Sembunyikan</span>
                <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
        </div>

        <div data-collapse-body="users_karyawan" class="space-y-4">
            <div class="flex flex-wrap items-center gap-2 w-full">
                <div class="relative w-full sm:w-56">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        id="karyawanSearchInput"
                        type="text"
                        oninput="filterKaryawanRows(1)"
                        placeholder="Cari nama, NIP, atau unit..."
                        class="rounded-xl border border-slate-200 pl-8 pr-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full transition"
                    >
                </div>

                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                @php
                    // Mengumpulkan daftar unik unit kerja dari seluruh role karyawan internal
                    $karyawanUnitOptions = $karyawan
                        ->flatMap(fn ($item) => $item->user?->resolvedRoleUsers()?->map(fn ($ru) => $ru->satker) ?? collect())
                        ->filter()
                        ->unique('id')
                        ->sortBy('nama_satker')
                        ->values();
                @endphp
                <select id="karyawanUnitFilter" onchange="filterKaryawanRows(1)" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                    <option value="">Semua Unit</option>
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($karyawanUnitOptions as $s)
                        <option value="{{ $s->id }}">{{ $s->nama_satker ?: $s->kode_satker }}</option>
                    @endforeach
                </select>

                <select id="karyawanStatusFilter" onchange="filterKaryawanRows(1)" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                    <option value="">Semua Status</option>
                    <option value="Tetap">Tetap</option>
                    <option value="Kontrak">Kontrak</option>
                    <option value="Honorer">Honorer</option>
                    <option value="Magang">Magang</option>
                </select>
            </div>

        {{-- Tampilan kartu responsif khusus mobile & tablet untuk Daftar Karyawan Internal --}}
        <div id="karyawanMobileList" class="lg:hidden grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse($karyawan as $idx => $k)
                @php
                    $unitNama = $k->user
                        ? $k->user->resolvedRoleUsers()->map(fn ($ru) => $ru->satker?->nama_satker)->filter()->unique()->implode(', ')
                        : '';
                    $roleNama = $k->user?->role_names_label ?? 'Staff';
                @endphp
                <div class="karyawan-mobile-card rounded-2xl border border-slate-200/85 bg-slate-50/50 p-3.5 space-y-2.5" data-karyawan-idx="{{ $idx }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-slate-800 text-[13px] leading-snug break-words">{{ $k->nama }}</div>
                            <div class="text-[11px] font-mono text-slate-500 mt-0.5">NIP: {{ $k->nip ?: '-' }}</div>
                            <div class="text-[11px] font-mono text-slate-500">NIK Karyawan: {{ $k->nik_karyawan ?: '-' }}</div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-semibold whitespace-nowrap shrink-0">
                            {{ $k->status_kepegawaian ?: 'Tetap' }}
                        </span>
                    </div>

                    @php
                        $karyawanDetailPayload = [
                            'nip'                => $k->nip ?? '',
                            'nik_karyawan'       => $k->nik_karyawan ?? '',
                            'nidn'               => $k->nidn ?? '',
                            'nama'               => $k->nama ?? '',
                            'gelar_depan'        => $k->gelar_depan ?? '',
                            'gelar_belakang'     => $k->gelar_belakang ?? '',
                            'jenis_kelamin'      => $k->jenis_kelamin ?? '',
                            'email_kampus'       => $k->email_kampus ?? '',
                            'email_pribadi'      => $k->email_pribadi ?: ($k->user?->email ?? ''),
                            'home_base'          => $k->home_base ?? '',
                            'jabatan'            => $k->jabatan ?? '',
                            'jabatan_struktural' => $k->jabatan_struktural ?? '',
                            'jabatan_fungsional' => $k->jabatan_fungsional ?? '',
                            'tempat_lahir'       => $k->tempat_lahir ?? '',
                            'tanggal_lahir'      => $k->tanggal_lahir?->format('Y-m-d') ?? '',
                            'agama'              => $k->agama ?? '',
                            'alamat'             => $k->alamat ?? '',
                            'no_hp'              => $k->no_hp ?? '',
                            'status_pegawai'     => $k->status_pegawai ?: 'Aktif',
                            'status_kepegawaian' => $k->status_kepegawaian ?: 'Tetap',
                            'jenis_pegawai'      => $k->jenis_pegawai ?? '',
                            'golongan'           => $k->golongan ?? '',
                            'tanggal_masuk'      => $k->tanggal_masuk?->format('Y-m-d') ?? '',
                            'nik_ktp'            => $k->nik_ktp ?? '',
                            'npwp'               => $k->npwp ?? '',
                            'nama_bank'          => $k->nama_bank ?? '',
                            'nomor_rekening'     => $k->nomor_rekening ?? '',
                            'nama_rekening'      => $k->nama_rekening ?? '',
                        ];
                    @endphp
                    <div class="text-[11px] text-slate-600 space-y-1 pt-2 border-t border-slate-200/70">
                        <div class="font-medium text-slate-700 break-words">{{ $k->jabatan_struktural ?: ($k->jabatan ?: 'Staf Unit Kerja') }}</div>
                        <div class="text-slate-500 break-words">{{ $unitNama ? $unitNama . ', ' . $roleNama : 'Unit belum diatur, ' . $roleNama }}</div>
                        @if($k->golongan || $k->jenis_pegawai)
                            <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                                @if($k->golongan)
                                    <span class="px-2 py-0.5 rounded-md bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[10.5px] font-semibold">Gol. {{ $k->golongan }}</span>
                                @endif
                                @if($k->jenis_pegawai)
                                    <span class="px-2 py-0.5 rounded-md bg-white text-slate-600 border border-slate-200 text-[10.5px] font-medium">{{ $k->jenis_pegawai }}</span>
                                @endif
                            </div>
                        @endif
                        <div class="flex flex-wrap items-center justify-between gap-2 pt-1 text-slate-500">
                            <span class="font-mono">{{ $k->no_hp ?: 'No. HP belum diisi' }}</span>
                            <span class="tabular-nums">{{ $k->tanggal_masuk ? 'Masuk: ' . $k->tanggal_masuk->format('d M Y') : 'Tgl. masuk belum diisi' }}</span>
                        </div>
                    </div>

                    <button
                        type="button"
                        onclick="openEditKaryawanModal(this)"
                        data-action="{{ route('mgmt.karyawan.update', $k) }}"
                        data-detail="{{ json_encode($karyawanDetailPayload, JSON_UNESCAPED_UNICODE) }}"
                        class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] font-semibold text-xs transition"
                    >
                        <span>Detail Karyawan</span>
                    </button>
                </div>
            @empty
                <div class="py-8 text-center text-xs text-slate-400">Belum ada data karyawan tercatat.</div>
            @endforelse

            <div id="karyawanMobileEmptyFilter" class="hidden md:col-span-2 py-8 text-center">
                <div class="text-slate-500 font-semibold text-xs">Tidak ada karyawan yang sesuai filter.</div>
                <button type="button" onclick="resetKaryawanFilters()" class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#dce7f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition">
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
                        <th class="py-3 px-3">Karyawan, NIP dan NIK</th>
                        <th class="py-3 px-3">Unit dan Jabatan</th>
                        <th class="py-3 px-3">Kontak dan Status</th>
                        <th class="py-3 px-3">Tgl. Masuk</th>
                        <th class="py-3 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                <tbody id="karyawanTableBody" class="divide-y divide-slate-100 text-xs">
                    {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                    @forelse($karyawan as $idx => $k)
                        {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                        @php
                            // Menyiapkan daftar unit kerja dan gabungan role karyawan
                            $unitNama = $k->user
                                ? $k->user->resolvedRoleUsers()->map(fn ($ru) => $ru->satker?->nama_satker)->filter()->unique()->implode(', ')
                                : '';
                            $roleNama = $k->user?->role_names_label ?? 'Staff';
                            // Menyiapkan variabel $karyawanSearch untuk kebutuhan tampilan
                            $karyawanSearch = mb_strtolower(
                                ($k->nama ?? '') . ' ' .
                                ($k->nip ?? '') . ' ' .
                                ($k->nik_karyawan ?? '') . ' ' .
                                ($k->jabatan ?? '') . ' ' .
                                $unitNama . ' ' .
                                ($k->no_hp ?? '') . ' ' .
                                ($k->status_kepegawaian ?? '')
                            );
                        @endphp
                        <tr class="karyawan-row hover:bg-slate-50/80 transition" data-karyawan-idx="{{ $idx }}" data-search="{{ $karyawanSearch }}" data-unit-id="{{ $k->user?->roleUser?->satker_id ?? '' }}" data-emp-status="{{ $k->status_kepegawaian ?: 'Tetap' }}">
                            <td class="karyawan-row-number py-3 px-3 font-semibold text-slate-400 tabular-nums">{{ $idx + 1 }}</td>
                            <td class="py-3 px-3">
                                <div class="font-semibold text-slate-800">{{ $k->nama }}</div>
                                <div class="text-[11px] font-mono text-slate-400 mt-0.5">
                                    NIP: {{ $k->nip ?: '-' }}
                                </div>
                                <div class="text-[11px] font-mono text-slate-400">
                                    NIK Karyawan: {{ $k->nik_karyawan ?: '-' }}
                                </div>
                            </td>
                            <td class="py-3 px-3">
                                <div class="text-slate-700 font-medium">{{ $k->jabatan ?: 'Staf Unit Kerja' }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">{{ $unitNama ? $unitNama . ', ' . $roleNama : 'Unit belum diatur, ' . $roleNama }}</div>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($k->no_hp)
                                    <div class="text-slate-700 font-mono text-[11px]">{{ $k->no_hp }}</div>
                                @else
                                    <div class="text-[11px] text-slate-400 italic">No. HP belum diisi</div>
                                @endif
                                <span class="inline-flex items-center mt-1 px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-[10px] font-semibold">
                                    {{ $k->status_kepegawaian ?: 'Tetap' }}
                                </span>
                            </td>
                            <td class="py-3 px-3 whitespace-nowrap">
                                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                @if($k->tanggal_masuk)
                                    <span class="text-slate-600 tabular-nums">{{ $k->tanggal_masuk->format('d M Y') }}</span>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum diisi</span>
                                @endif
                            </td>
                            @php
                                $karyawanDetailPayloadDesktop = [
                                    'nip'                => $k->nip ?? '',
                                    'nik_karyawan'       => $k->nik_karyawan ?? '',
                                    'nidn'               => $k->nidn ?? '',
                                    'nama'               => $k->nama ?? '',
                                    'gelar_depan'        => $k->gelar_depan ?? '',
                                    'gelar_belakang'     => $k->gelar_belakang ?? '',
                                    'jenis_kelamin'      => $k->jenis_kelamin ?? '',
                                    'email_kampus'       => $k->email_kampus ?? '',
                                    'email_pribadi'      => $k->email_pribadi ?: ($k->user?->email ?? ''),
                                    'home_base'          => $k->home_base ?? '',
                                    'jabatan'            => $k->jabatan ?? '',
                                    'jabatan_struktural' => $k->jabatan_struktural ?? '',
                                    'jabatan_fungsional' => $k->jabatan_fungsional ?? '',
                                    'tempat_lahir'       => $k->tempat_lahir ?? '',
                                    'tanggal_lahir'      => $k->tanggal_lahir?->format('Y-m-d') ?? '',
                                    'agama'              => $k->agama ?? '',
                                    'alamat'             => $k->alamat ?? '',
                                    'no_hp'              => $k->no_hp ?? '',
                                    'status_pegawai'     => $k->status_pegawai ?: 'Aktif',
                                    'status_kepegawaian' => $k->status_kepegawaian ?: 'Tetap',
                                    'jenis_pegawai'      => $k->jenis_pegawai ?? '',
                                    'golongan'           => $k->golongan ?? '',
                                    'tanggal_masuk'      => $k->tanggal_masuk?->format('Y-m-d') ?? '',
                                    'nik_ktp'            => $k->nik_ktp ?? '',
                                    'npwp'               => $k->npwp ?? '',
                                    'nama_bank'          => $k->nama_bank ?? '',
                                    'nomor_rekening'     => $k->nomor_rekening ?? '',
                                    'nama_rekening'      => $k->nama_rekening ?? '',
                                ];
                            @endphp
                            <td class="py-3 px-3 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openEditKaryawanModal(this)"
                                    data-action="{{ route('mgmt.karyawan.update', $k) }}"
                                    data-detail="{{ json_encode($karyawanDetailPayloadDesktop, JSON_UNESCAPED_UNICODE) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] hover:border-[#1b3b6f] font-semibold text-[11px] transition active:scale-[0.97]"
                                >
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                    <span>Detail</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada data karyawan tercatat.</td>
                        </tr>
                    @endforelse
                    <tr id="karyawanEmptyFilterRow" class="hidden">
                        <td colspan="6" class="py-10 text-center">
                            <div class="text-slate-500 font-semibold text-xs">Tidak ada karyawan yang sesuai filter.</div>
                            <button
                                type="button"
                                onclick="resetKaryawanFilters()"
                                class="mt-2.5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-[11px] font-semibold transition"
                            >
                                Atur Ulang Filter
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="karyawanPaginationBar" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
            <div id="karyawanPageRange" class="text-slate-500"></div>
            <div class="flex flex-wrap items-center gap-3">
                <label for="karyawanPerPage" class="inline-flex items-center gap-1.5 text-slate-500">
                    <span>Baris</span>
                    <select id="karyawanPerPage" onchange="filterKaryawanRows(1)" class="rounded-lg border border-slate-200 px-2.5 py-1.5 bg-white font-semibold text-slate-700 tabular-nums outline-none focus:border-blue-500">
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="all">Semua</option>
                    </select>
                </label>
                <div id="karyawanPageButtons" class="flex flex-wrap items-center gap-1"></div>
            </div>
        </div>
        </div>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="addUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-xl max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 sm:px-6 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 8v6m-3-3h6"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-display font-bold text-sm sm:text-[15px] leading-snug break-words">Tambah Pengguna dan Karyawan</div>
                    <div class="text-[11px] text-blue-100/95 mt-0.5 leading-snug break-words">Akun baru otomatis terhubung dengan data karyawan internal</div>
                </div>
            </div>
            <button type="button" onclick="closeAddUserModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="addUserForm" action="{{ route('mgmt.users.store') }}" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf

            <div class="p-5 sm:p-6 space-y-4 text-xs overflow-y-auto custom-scroll flex-1">
                <div class="flex items-center justify-between gap-2 pb-1 border-b border-slate-100">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Akun</span>
                    <span class="text-[11px] text-slate-400"><span class="text-rose-500 font-bold">*</span> Wajib diisi</span>
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="addUname" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Username <span class="text-rose-500">*</span></label>
                        <input id="addUname" type="text" name="uname" value="{{ old('uname') }}" required placeholder="Contoh: sandi_yudhaa" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5">
                            <label for="addPassword" class="block text-[12.5px] font-semibold text-slate-700">Kata Sandi <span class="text-rose-500">*</span></label>
                            <button type="button" onclick="generateDefaultPassword()" class="px-2 py-0.5 rounded-md bg-blue-50 hover:bg-blue-100 text-[10.5px] font-semibold text-blue-600 transition">Buat Sandi</button>
                        </div>
                        <div class="relative">
                            <input id="addPassword" type="password" name="password" required value="123456" placeholder="Minimal 6 Karakter" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white pl-3.5 pr-10 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            <button type="button" onclick="togglePasswordVisibility('addPassword', this)" aria-label="Tampilkan sandi" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="addNama" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input id="addNama" type="text" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan Nama Lengkap" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                    </div>
                    <div>
                        <label for="addEmail" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                        <input id="addEmail" type="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan Email" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                    </div>
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="addJabatan" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Jabatan</label>
                        <input id="addJabatan" type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Masukkan Jabatan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                    </div>
                    <div>
                        <label for="addStatus" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Status Akun <span class="text-rose-500">*</span></label>
                        <select id="addStatus" name="status" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition cursor-pointer">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <details class="group rounded-2xl border border-slate-200/90 bg-slate-50/70 overflow-hidden">
                    <summary class="list-none cursor-pointer px-4 py-3 flex items-center justify-between gap-3 select-none hover:bg-slate-100/70 transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-7 h-7 rounded-lg bg-white border border-slate-200 text-blue-600 flex items-center justify-center shrink-0 shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="2" y="7" width="20" height="14" rx="2"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                                </svg>
                            </span>
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-700 leading-tight">Detail Karyawan</div>
                                <div class="text-[11px] text-slate-400 leading-snug break-words mt-0.5">NIP/NIK/NIM, WhatsApp, Status Pegawai, Alamat</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 text-[10px] font-semibold text-slate-500">Opsional</span>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                    </summary>

                    <div class="px-4 pb-4 pt-3 border-t border-slate-200/70 space-y-3.5">
                        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label for="addNip" class="block text-[12px] font-semibold text-slate-600 mb-1.5">NIP</label>
                                <input id="addNip" type="text" name="nip" value="{{ old('nip') }}" placeholder="Masukkan NIP" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            </div>
                            <div>
                                <label for="addNikKaryawan" class="block text-[12px] font-semibold text-slate-600 mb-1.5">NIK Karyawan</label>
                                <input id="addNikKaryawan" type="text" name="nik_karyawan" value="{{ old('nik_karyawan') }}" placeholder="Masukkan NIK Karyawan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            </div>
                            <div>
                                <label for="addNoHp" class="block text-[12px] font-semibold text-slate-600 mb-1.5">Nomor WhatsApp</label>
                                <input id="addNoHp" type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="Masukkan Nomor" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            </div>
                        </div>
                        {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <div>
                                <label for="addJk" class="block text-[12px] font-semibold text-slate-600 mb-1.5">Jenis Kelamin</label>
                                <select id="addJk" name="jenis_kelamin" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition cursor-pointer">
                                    <option value="">- Pilih -</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div>
                                <label for="addStatusPegawai" class="block text-[12px] font-semibold text-slate-600 mb-1.5">Status Pegawai</label>
                                <select id="addStatusPegawai" name="status_kepegawaian" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition cursor-pointer">
                                    <option value="Tetap" {{ old('status_kepegawaian', 'Tetap') === 'Tetap' ? 'selected' : '' }}>Tetap</option>
                                    <option value="Kontrak" {{ old('status_kepegawaian') === 'Kontrak' ? 'selected' : '' }}>Kontrak</option>
                                    <option value="Honorer" {{ old('status_kepegawaian') === 'Honorer' ? 'selected' : '' }}>Honorer</option>
                                    <option value="Magang" {{ old('status_kepegawaian') === 'Magang' ? 'selected' : '' }}>Magang</option>
                                </select>
                            </div>
                            <div>
                                <label for="addTglMasuk" class="block text-[12px] font-semibold text-slate-600 mb-1.5">Tanggal Masuk</label>
                                <input id="addTglMasuk" type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            </div>
                        </div>
                        <div>
                            <label for="addAlamat" class="block text-[12px] font-semibold text-slate-600 mb-1.5">Alamat Domisili</label>
                            <textarea id="addAlamat" name="alamat" rows="2" placeholder="Masukkan Alamat" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </details>
            </div>

            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-between gap-2 shrink-0">
                <button type="button" onclick="resetAddUserForm()" class="h-10 px-3.5 rounded-xl bg-white hover:bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold transition active:scale-[0.98]">
                    Reset
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeAddUserModal()" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold transition active:scale-[0.98]">
                        Batal
                    </button>
                    <button type="submit" class="h-10 inline-flex items-center gap-1.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm hover:shadow-md transition active:scale-[0.98]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/>
                        </svg>
                        <span>Simpan Pengguna</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="editUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 sm:px-6 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-display font-bold text-sm sm:text-[15px] leading-snug break-words">Edit Data Pengguna</div>
                    <div class="text-[11px] text-blue-100/95 mt-0.5 leading-snug break-words">Perbarui identitas, profesi, status, atau kata sandi</div>
                </div>
            </div>
            <button type="button" onclick="closeEditUserModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="editUserForm" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('PUT')

            <div class="p-5 sm:p-6 space-y-3.5 text-xs overflow-y-auto custom-scroll flex-1">
                <div>
                    <label for="euUname" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Username <span class="text-rose-500">*</span></label>
                    <input id="euUname" type="text" name="uname" required placeholder="Contoh: sandi_yudhaa" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                </div>

                <div>
                    <label for="euNama" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <input id="euNama" type="text" name="nama" required placeholder="Masukkan Nama Lengkap" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                </div>

                <div>
                    <label for="euEmail" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Alamat Email <span class="text-rose-500">*</span></label>
                    <input id="euEmail" type="email" name="email" required placeholder="Masukkan Email" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                </div>

                <div>
                    <label for="euJabatan" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Jabatan</label>
                    <input id="euJabatan" type="text" name="jabatan" placeholder="Masukkan Jabatan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="euStatus" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Status Akun <span class="text-rose-500">*</span></label>
                        <select id="euStatus" name="status" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition cursor-pointer">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label for="euPassword" class="block text-[12.5px] font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input id="euPassword" type="password" name="password" placeholder="Kosongkan jika tetap" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white pl-3.5 pr-9 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/15 transition">
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('euPassword', this)"
                                aria-label="Tampilkan atau sembunyikan kata sandi baru"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEditUserModal()" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold transition active:scale-[0.98]">
                    Batal
                </button>
                <button type="submit" class="h-10 inline-flex items-center gap-1.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]">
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
<div id="deleteUserModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-md max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="bg-rose-600 px-5 sm:px-6 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-display font-bold text-sm sm:text-[15px] leading-snug break-words">Konfirmasi Hapus Pengguna</div>
                    <div class="text-[11px] text-rose-100 mt-0.5 leading-snug break-words">Akun akan dihapus secara permanen dari sistem</div>
                </div>
            </div>
            <button type="button" onclick="closeDeleteUserModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="deleteUserForm" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('DELETE')

            <div class="p-5 sm:p-6 space-y-4 text-xs overflow-y-auto flex-1">
                <div class="rounded-2xl bg-rose-50/70 border border-rose-100 p-4 space-y-1.5">
                    <p class="text-slate-600 leading-relaxed">Apakah Anda yakin ingin menghapus akun pengguna berikut?</p>
                    <div class="pt-1">
                        <div id="duNama" class="font-bold text-slate-800 text-[13px]">-</div>
                        <div class="text-[11.5px] text-slate-500 mt-0.5">
                            <span id="duUname" class="font-mono text-rose-700 font-semibold">-</span>
                            <span class="mx-1 text-slate-300">|</span>
                            <span id="duEmail">-</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeDeleteUserModal()" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold transition active:scale-[0.98]">
                    Batal
                </button>
                <button type="submit" class="h-10 inline-flex items-center gap-1.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold shadow-sm transition active:scale-[0.98]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M8 6V4a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6h14z"/>
                    </svg>
                    <span>Ya, Hapus Akun</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Jendela modal interaktif untuk proses input, detail, atau konfirmasi data --}}
<div id="editKaryawanModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="bg-white w-full max-w-4xl max-h-[84dvh] sm:max-h-[90dvh] flex flex-col rounded-2xl sm:rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-5 sm:px-6 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <div class="font-display font-bold text-sm sm:text-[15px] leading-snug break-words">Detail Data Karyawan</div>
                    <div class="text-[11px] text-blue-100/95 mt-0.5 leading-snug break-words">Lengkapi identitas kepegawaian, golongan, jabatan, NPWP, dan rekening bank</div>
                </div>
            </div>
            <button type="button" onclick="closeEditKaryawanModal()" class="w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white/90 hover:text-white flex items-center justify-center transition shrink-0" aria-label="Tutup">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
        <form id="editKaryawanForm" method="POST" class="flex-1 flex flex-col min-h-0">
            @csrf
            @method('PUT')

            <div class="p-4 sm:p-6 space-y-5 text-xs overflow-y-auto custom-scroll flex-1">

                {{-- Bagian 1: Identitas & Kontak --}}
                <div class="space-y-3.5">
                    <div class="flex items-center justify-between gap-2 pb-1.5 border-b border-slate-200/80">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#1b3b6f]">Identitas dan Kontak</span>
                        <span class="text-[11px] text-slate-400"><span class="text-rose-500 font-bold">*</span> Wajib diisi</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="ekNip" class="block text-[12px] font-semibold text-slate-700 mb-1.5">NIP</label>
                            <input id="ekNip" type="text" name="nip" placeholder="Contoh: 2023230045" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekNikKaryawan" class="block text-[12px] font-semibold text-slate-700 mb-1.5">NIK Karyawan</label>
                            <input id="ekNikKaryawan" type="text" name="nik_karyawan" placeholder="Contoh: 6600321" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="ekNidn" class="block text-[12px] font-semibold text-slate-700 mb-1.5">NIDN</label>
                            <input id="ekNidn" type="text" name="nidn" placeholder="Masukkan NIDN (opsional)" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ekNama" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input id="ekNama" type="text" name="nama" required placeholder="Masukkan Nama Lengkap" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div>
                            <label for="ekGelarDepan" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Gelar Depan</label>
                            <input id="ekGelarDepan" type="text" name="gelar_depan" placeholder="Contoh: Dr., Ir., Prof." class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekGelarBelakang" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Gelar Belakang</label>
                            <input id="ekGelarBelakang" type="text" name="gelar_belakang" placeholder="Contoh: S.Kom., M.T." class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div>
                            <label for="ekJk" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Jenis Kelamin</label>
                            <select id="ekJk" name="jenis_kelamin" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label for="ekAgama" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Agama</label>
                            <select id="ekAgama" name="agama" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Agama</option>
                                @foreach($agamaOptions as $ag)
                                    <option value="{{ $ag }}">{{ $ag }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="ekTempatLahir" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Tempat Lahir</label>
                            <input id="ekTempatLahir" type="text" name="tempat_lahir" placeholder="Contoh: Jakarta" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekTanggalLahir" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Tanggal Lahir</label>
                            <input id="ekTanggalLahir" type="date" name="tanggal_lahir" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div>
                            <label for="ekEmailKampus" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Email Kampus</label>
                            <input id="ekEmailKampus" type="email" name="email_kampus" placeholder="nama@unsada.ac.id" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekEmailPribadi" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Email Pribadi <span class="text-rose-500">*</span></label>
                            <input id="ekEmailPribadi" type="email" name="email_pribadi" required placeholder="nama@gmail.com" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div>
                            <label for="ekNoHp" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nomor Handphone</label>
                            <input id="ekNoHp" type="text" name="no_hp" placeholder="Contoh: 085697011899" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekTglMasuk" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Tanggal Masuk</label>
                            <input id="ekTglMasuk" type="date" name="tanggal_masuk" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ekAlamat" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Alamat Rumah</label>
                            <textarea id="ekAlamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap tempat tinggal" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition"></textarea>
                        </div>
                    </div>
                </div>

                {{-- Bagian 2: Kepegawaian & Akademik --}}
                <div class="space-y-3.5">
                    <div class="pb-1.5 border-b border-slate-200/80">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#1b3b6f]">Kepegawaian dan Jabatan</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="ekHomeBase" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Home Base</label>
                            <select id="ekHomeBase" name="home_base" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Home Base</option>
                                @foreach($homeBaseOptions as $hb)
                                    <option value="{{ $hb->nama_satker }}">{{ $hb->nama_satker }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ekStatusAktifPegawai" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Status Pegawai</label>
                            <select id="ekStatusAktifPegawai" name="status_pegawai" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                @foreach($statusPegawaiOptions as $sp)
                                    <option value="{{ $sp }}">{{ $sp }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="ekJenisPegawai" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Jenis Pegawai</label>
                            <select id="ekJenisPegawai" name="jenis_pegawai" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Jenis Pegawai</option>
                                @foreach($jenisPegawaiOptions as $jp)
                                    <option value="{{ $jp }}">{{ $jp }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ekStatusPegawai" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Status Kepegawaian <span class="text-rose-500">*</span></label>
                            <select id="ekStatusPegawai" name="status_kepegawaian" required class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="Tetap">Tetap</option>
                                <option value="Kontrak">Kontrak</option>
                                <option value="Honorer">Honorer</option>
                                <option value="Magang">Magang</option>
                            </select>
                        </div>

                        <div>
                            <label for="ekGolongan" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Golongan dan Pangkat</label>
                            <select id="ekGolongan" name="golongan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Golongan dan Pangkat</option>
                                @foreach($golonganOptions as $gol)
                                    <option value="{{ $gol }}">{{ $gol }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ekJabatanFungsional" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Jabatan Fungsional</label>
                            <select id="ekJabatanFungsional" name="jabatan_fungsional" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Jabatan Fungsional</option>
                                @foreach($jabfungOptions as $jf)
                                    <option value="{{ $jf }}">{{ $jf }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="ekJabatanStruktural" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Jabatan Struktural</label>
                            <select id="ekJabatanStruktural" name="jabatan_struktural" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition cursor-pointer">
                                <option value="">Pilih Jabatan Struktural</option>
                                @foreach($jabatanStrukturalOptions as $js)
                                    <option value="{{ $js }}">{{ $js }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="ekJabatan" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Jabatan Unit</label>
                            <input id="ekJabatan" type="text" name="jabatan" placeholder="Contoh: Staf Pengembangan Sistem Informasi" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                    </div>
                </div>

                {{-- Bagian 3: Kependudukan, Pajak & Rekening Bank --}}
                <div class="space-y-3.5">
                    <div class="pb-1.5 border-b border-slate-200/80">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#1b3b6f]">Kependudukan, Pajak, dan Rekening Bank</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="ekNikKtp" class="block text-[12px] font-semibold text-slate-700 mb-1.5">NIK KTP</label>
                            <input id="ekNikKtp" type="text" name="nik_ktp" placeholder="16 digit Nomor Induk Kependudukan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekNpwp" class="block text-[12px] font-semibold text-slate-700 mb-1.5">NPWP</label>
                            <input id="ekNpwp" type="text" name="npwp" placeholder="Nomor Pokok Wajib Pajak" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div>
                            <label for="ekNamaBank" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nama Bank</label>
                            <input id="ekNamaBank" type="text" name="nama_bank" placeholder="Contoh: Bank Mandiri, BNI, atau BCA" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                        <div>
                            <label for="ekNomorRekening" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nomor Rekening</label>
                            <input id="ekNomorRekening" type="text" name="nomor_rekening" placeholder="Masukkan nomor rekening" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] font-mono text-slate-800 placeholder:text-slate-400 placeholder:font-sans outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="ekNamaRekening" class="block text-[12px] font-semibold text-slate-700 mb-1.5">Nama di Rekening</label>
                            <input id="ekNamaRekening" type="text" name="nama_rekening" placeholder="Nama pemilik sesuai buku tabungan" class="w-full rounded-xl border border-slate-200/90 hover:border-slate-300 bg-white px-3.5 py-2.5 text-[13px] text-slate-800 placeholder:text-slate-400 outline-none focus:border-[#1b3b6f] focus:ring-2 focus:ring-[#1b3b6f]/15 transition">
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-3.5 bg-slate-50/90 border-t border-slate-200/80 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeEditKaryawanModal()" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-slate-600 text-xs font-semibold transition active:scale-[0.98]">
                    Batal
                </button>
                <button type="submit" class="h-10 inline-flex items-center gap-1.5 px-5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-sm hover:shadow-md hover:brightness-105 transition active:scale-[0.98]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Detail Karyawan</span>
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
    let activeUserStatusFilter = '';
    let userCurrentPage = 1;
    let karyawanCurrentPage = 1;

    // Menjalankan fungsi renderPaginationButtons untuk mendukung interaksi antarmuka
    function renderPaginationButtons(containerEl, currentPage, totalPages, onPageClick) {
        if (!containerEl) return;
        containerEl.innerHTML = '';
        if (totalPages <= 1) return;

        const makeBtn = (label, targetPage, disabled, active) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = label;
            btn.disabled = disabled;
            btn.className = active
                ? 'px-2.5 py-1.5 rounded-lg bg-[#1b3b6f] text-white font-semibold tabular-nums'
                : disabled
                    ? 'px-2.5 py-1.5 rounded-lg border border-slate-200 text-slate-300 cursor-not-allowed'
                    : 'px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 font-medium tabular-nums transition';
            if (!disabled && !active) {
                btn.onclick = () => onPageClick(targetPage);
            }
            return btn;
        };

        containerEl.appendChild(makeBtn('‹', currentPage - 1, currentPage <= 1, false));

        const pages = [];
        for (let p = 1; p <= totalPages; p += 1) {
            if (p === 1 || p === totalPages || Math.abs(p - currentPage) <= 1) {
                pages.push(p);
            } else if (pages[pages.length - 1] !== '...') {
                pages.push('...');
            }
        }

        pages.forEach((p) => {
            if (p === '...') {
                const span = document.createElement('span');
                span.textContent = '…';
                span.className = 'px-1.5 text-slate-400';
                containerEl.appendChild(span);
            } else {
                containerEl.appendChild(makeBtn(String(p), p, false, p === currentPage));
            }
        });

        containerEl.appendChild(makeBtn('›', currentPage + 1, currentPage >= totalPages, false));
    }

    // Menjalankan fungsi togglePasswordVisibility untuk mendukung interaksi antarmuka
    function togglePasswordVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.classList.toggle('text-blue-600', isPassword);
        btn.classList.toggle('text-slate-400', !isPassword);
    }

    // Menjalankan fungsi generateDefaultPassword untuk mendukung interaksi antarmuka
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

    // Mengatur ulang isi formulir atau pratinjau ke kondisi awal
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

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openAddUserModal() {
        const modal = document.getElementById('addUserModal');
        modal?.classList.remove('hidden');
        modal?.classList.add('flex');
        setTimeout(() => document.getElementById('addUname')?.focus(), 50);
    }

    // Menutup jendela modal yang sedang aktif
    function closeAddUserModal() {
        const modal = document.getElementById('addUserModal');
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function setUserStatusFilter(status) {
        setMasterBlockState('users_list', true, false);
        activeUserStatusFilter = status;
        document.querySelectorAll('.user-kpi-card').forEach((card) => {
            const isActive = (card.dataset.kpiStatus || '') === status;
            card.classList.toggle('ring-2', isActive);
            card.classList.toggle('ring-blue-500/15', isActive);
            card.classList.toggle('border-blue-300', isActive);
        });
        document.querySelectorAll('.user-status-tab').forEach((btn) => {
            const isActive = (btn.dataset.statusFilter || '') === status;
            btn.classList.toggle('bg-[#1b3b6f]', isActive);
            btn.classList.toggle('text-white', isActive);
            btn.classList.toggle('border-[#1b3b6f]', isActive);
            btn.classList.toggle('bg-slate-50', !isActive);
            btn.classList.toggle('text-slate-600', !isActive);
            btn.classList.toggle('border-slate-200', !isActive);
        });
        filterUserRows(1);
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function filterUserRows(page = 1) {
        const searchInput = document.getElementById('userSearchInput');
        const clearBtn = document.getElementById('clearUserSearchBtn');
        const perPageVal = document.getElementById('userPerPage')?.value || '10';
        const keyword = (searchInput?.value || '').trim().toLowerCase();

        if (clearBtn) {
            clearBtn.classList.toggle('hidden', keyword === '');
        }

        const rows = Array.from(document.querySelectorAll('#userTableBody .user-row'));
        const matched = [];

        rows.forEach((row) => {
            const matchText = keyword === '' || (row.dataset.search || '').includes(keyword);
            const matchStatus = activeUserStatusFilter === '' || row.dataset.status === activeUserStatusFilter;
            const isMatched = matchText && matchStatus;
            row.dataset.matched = isMatched ? '1' : '0';
            if (isMatched) matched.push(row);
        });

        const totalMatched = matched.length;
        const perPage = perPageVal === 'all' ? Math.max(1, totalMatched) : parseInt(perPageVal, 10) || 10;
        const totalPages = Math.max(1, Math.ceil(totalMatched / perPage));
        userCurrentPage = Math.min(Math.max(1, page), totalPages);

        const startIdx = (userCurrentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        const mobileCards = Array.from(document.querySelectorAll('#userMobileList .user-mobile-card'));
        const mobileCardMap = new Map(mobileCards.map((c) => [c.dataset.userIdx, c]));

        rows.forEach((row) => row.classList.add('hidden'));
        mobileCards.forEach((card) => card.classList.add('hidden'));
        matched.forEach((row, idx) => {
            if (idx >= startIdx && idx < endIdx) {
                row.classList.remove('hidden');
                const mCard = mobileCardMap.get(row.dataset.userIdx);
                if (mCard) mCard.classList.remove('hidden');
            }
        });

        const isEmpty = rows.length > 0 && totalMatched === 0;
        const emptyRow = document.getElementById('userEmptyFilterRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', !isEmpty);
        }
        const mobileEmpty = document.getElementById('userMobileEmptyFilter');
        if (mobileEmpty) {
            mobileEmpty.classList.toggle('hidden', !isEmpty);
        }

        const infoEl = document.getElementById('userVisibleInfo');
        if (infoEl) {
            infoEl.textContent = `Menampilkan ${totalMatched} dari ${rows.length} akun terdaftar.`;
        }

        const rangeEl = document.getElementById('userPageRange');
        const barEl = document.getElementById('userPaginationBar');
        if (barEl) {
            barEl.classList.toggle('hidden', totalMatched === 0);
        }
        if (rangeEl && totalMatched > 0) {
            const from = startIdx + 1;
            const to = Math.min(endIdx, totalMatched);
            rangeEl.textContent = `Menampilkan ${from}–${to} dari ${totalMatched} akun`;
        }

        renderPaginationButtons(
            document.getElementById('userPageButtons'),
            userCurrentPage,
            totalPages,
            (nextPage) => filterUserRows(nextPage)
        );
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function clearUserSearch() {
        const input = document.getElementById('userSearchInput');
        if (input) {
            input.value = '';
            input.focus();
        }
        filterUserRows(1);
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function resetUserFilters() {
        const input = document.getElementById('userSearchInput');
        if (input) input.value = '';
        setUserStatusFilter('');
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function filterKaryawanRows(page = 1) {
        const keyword = (document.getElementById('karyawanSearchInput')?.value || '').trim().toLowerCase();
        const unitId = document.getElementById('karyawanUnitFilter')?.value || '';
        const empStatus = document.getElementById('karyawanStatusFilter')?.value || '';
        const perPageVal = document.getElementById('karyawanPerPage')?.value || '10';

        const rows = Array.from(document.querySelectorAll('#karyawanTableBody .karyawan-row'));
        const matched = [];

        rows.forEach((row) => {
            const matchText = keyword === '' || (row.dataset.search || '').includes(keyword);
            const matchUnit = unitId === '' || (row.dataset.unitId || '') === unitId;
            const matchStatus = empStatus === '' || (row.dataset.empStatus || '') === empStatus;
            if (matchText && matchUnit && matchStatus) {
                matched.push(row);
            }
        });

        const totalMatched = matched.length;
        const perPage = perPageVal === 'all' ? Math.max(1, totalMatched) : parseInt(perPageVal, 10) || 10;
        const totalPages = Math.max(1, Math.ceil(totalMatched / perPage));
        karyawanCurrentPage = Math.min(Math.max(1, page), totalPages);

        const startIdx = (karyawanCurrentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        const mobileCards = Array.from(document.querySelectorAll('#karyawanMobileList .karyawan-mobile-card'));
        const mobileCardMap = new Map(mobileCards.map((c) => [c.dataset.karyawanIdx, c]));

        rows.forEach((row) => row.classList.add('hidden'));
        mobileCards.forEach((card) => card.classList.add('hidden'));
        matched.forEach((row, idx) => {
            if (idx >= startIdx && idx < endIdx) {
                row.classList.remove('hidden');
                const numCell = row.querySelector('.karyawan-row-number');
                if (numCell) numCell.textContent = String(idx + 1);
                const mCard = mobileCardMap.get(row.dataset.karyawanIdx);
                if (mCard) mCard.classList.remove('hidden');
            }
        });

        const isEmpty = rows.length > 0 && totalMatched === 0;
        const emptyRow = document.getElementById('karyawanEmptyFilterRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', !isEmpty);
        }
        const mobileEmpty = document.getElementById('karyawanMobileEmptyFilter');
        if (mobileEmpty) {
            mobileEmpty.classList.toggle('hidden', !isEmpty);
        }

        const badge = document.getElementById('karyawanCountBadge');
        if (badge) {
            badge.textContent = (keyword || unitId || empStatus)
                ? `${totalMatched} / ${rows.length} Orang`
                : `${rows.length} Orang`;
        }

        const rangeEl = document.getElementById('karyawanPageRange');
        const barEl = document.getElementById('karyawanPaginationBar');
        if (barEl) {
            barEl.classList.toggle('hidden', totalMatched === 0);
        }
        if (rangeEl && totalMatched > 0) {
            const from = startIdx + 1;
            const to = Math.min(endIdx, totalMatched);
            rangeEl.textContent = `Menampilkan ${from}–${to} dari ${totalMatched} karyawan`;
        }

        renderPaginationButtons(
            document.getElementById('karyawanPageButtons'),
            karyawanCurrentPage,
            totalPages,
            (nextPage) => filterKaryawanRows(nextPage)
        );
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function resetKaryawanFilters() {
        const input = document.getElementById('karyawanSearchInput');
        const unit = document.getElementById('karyawanUnitFilter');
        const status = document.getElementById('karyawanStatusFilter');
        if (input) input.value = '';
        if (unit) unit.value = '';
        if (status) status.value = '';
        filterKaryawanRows(1);
    }

    // Menjalankan fungsi scrollToKaryawanSection untuk mendukung interaksi antarmuka
    function scrollToKaryawanSection() {
        setMasterBlockState('users_karyawan', true, false);
        document.getElementById('karyawanSectionCard')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    // Menyalin teks atau tautan ke papan klip perangkat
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

    // Menjalankan fungsi exportUsersCsv untuk mendukung interaksi antarmuka
    function exportUsersCsv() {
        const visibleRows = Array.from(document.querySelectorAll('#userTableBody .user-row'))
            .filter((row) => row.dataset.matched !== '0');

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

    // Membuka jendela modal dan mengisi data yang diperlukan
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

    // Menutup jendela modal yang sedang aktif
    function closeEditUserModal() {
        const modal = document.getElementById('editUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Membuka jendela modal dan mengisi data yang diperlukan
    function openDeleteUserModal(btn) {
        const modal = document.getElementById('deleteUserModal');
        document.getElementById('deleteUserForm').action = btn.dataset.action;
        document.getElementById('duNama').textContent    = btn.dataset.nama || '-';
        document.getElementById('duUname').textContent   = btn.dataset.uname || '-';
        document.getElementById('duEmail').textContent   = btn.dataset.email || '-';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeDeleteUserModal() {
        const modal = document.getElementById('deleteUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function setSelectValueSafely(selectId, value) {
        const el = document.getElementById(selectId);
        if (!el) return;
        const val = value || '';
        if (val && !Array.from(el.options).some((opt) => opt.value === val)) {
            const opt = document.createElement('option');
            opt.value = val;
            opt.textContent = val;
            el.appendChild(opt);
        }
        el.value = val;
    }

    // Membuka jendela modal dan mengisi data detail karyawan
    function openEditKaryawanModal(btn) {
        const modal = document.getElementById('editKaryawanModal');
        let detail = {};
        try {
            detail = JSON.parse(btn.dataset.detail || '{}') || {};
        } catch (e) {
            detail = {};
        }

        document.getElementById('editKaryawanForm').action = btn.dataset.action;
        document.getElementById('ekNip').value           = detail.nip || '';
        document.getElementById('ekNikKaryawan').value   = detail.nik_karyawan || '';
        document.getElementById('ekNidn').value          = detail.nidn || '';
        document.getElementById('ekNama').value          = detail.nama || '';
        document.getElementById('ekGelarDepan').value    = detail.gelar_depan || '';
        document.getElementById('ekGelarBelakang').value = detail.gelar_belakang || '';
        document.getElementById('ekEmailKampus').value   = detail.email_kampus || '';
        document.getElementById('ekEmailPribadi').value  = detail.email_pribadi || '';
        document.getElementById('ekTempatLahir').value   = detail.tempat_lahir || '';
        document.getElementById('ekTanggalLahir').value  = detail.tanggal_lahir || '';
        document.getElementById('ekNoHp').value          = detail.no_hp || '';
        document.getElementById('ekTglMasuk').value      = detail.tanggal_masuk || '';
        document.getElementById('ekAlamat').value        = detail.alamat || '';
        document.getElementById('ekJabatan').value       = detail.jabatan || '';
        document.getElementById('ekNikKtp').value        = detail.nik_ktp || '';
        document.getElementById('ekNpwp').value          = detail.npwp || '';
        document.getElementById('ekNamaBank').value      = detail.nama_bank || '';
        document.getElementById('ekNomorRekening').value = detail.nomor_rekening || '';
        document.getElementById('ekNamaRekening').value  = detail.nama_rekening || '';

        setSelectValueSafely('ekJk', detail.jenis_kelamin || '');
        setSelectValueSafely('ekAgama', detail.agama || '');
        setSelectValueSafely('ekHomeBase', detail.home_base || '');
        setSelectValueSafely('ekStatusAktifPegawai', detail.status_pegawai || 'Aktif');
        setSelectValueSafely('ekStatusPegawai', detail.status_kepegawaian || 'Tetap');
        setSelectValueSafely('ekJenisPegawai', detail.jenis_pegawai || '');
        setSelectValueSafely('ekGolongan', detail.golongan || '');
        setSelectValueSafely('ekJabatanFungsional', detail.jabatan_fungsional || '');
        setSelectValueSafely('ekJabatanStruktural', detail.jabatan_struktural || '');

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup jendela modal yang sedang aktif
    function closeEditKaryawanModal() {
        const modal = document.getElementById('editKaryawanModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    ['addUserModal', 'editUserModal', 'deleteUserModal', 'editKaryawanModal'].forEach((id) => {
        document.getElementById(id)?.addEventListener('click', (e) => {
            if (e.target.id !== id) return;
            if (id === 'addUserModal') closeAddUserModal();
            if (id === 'editUserModal') closeEditUserModal();
            if (id === 'deleteUserModal') closeDeleteUserModal();
            if (id === 'editKaryawanModal') closeEditKaryawanModal();
        });
    });

    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAddUserModal();
            closeEditUserModal();
            closeDeleteUserModal();
            closeEditKaryawanModal();
        }
    });

    @if(old('uname'))
        openAddUserModal();
    @endif


    // Pengaturan blok sembunyikan dan tampilkan (hide/expand) tersimpan per halaman
    const MASTER_COLLAPSE_KEY = 'simontu_collapse_users';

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

        const header = document.querySelector(`[data-collapse-header="${key}"]`);
        if (header) {
            header.classList.toggle('border-b', expanded);
            header.classList.toggle('border-slate-100', expanded);
            header.classList.toggle('pb-3', expanded);
        }
        const card = document.querySelector(`[data-collapse-card="${key}"]`);
        if (card) {
            card.classList.toggle('space-y-4', expanded);
        }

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
        const defaults = { users_kpi: true, users_list: true, users_karyawan: true };
        Object.keys(defaults).forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : defaults[key];
            setMasterBlockState(key, expanded, false);
        });
    }

    // Inisialisasi fungsi dan event listener saat dokumen selesai dimuat
    document.addEventListener('DOMContentLoaded', () => {
        initMasterBlocks();
        filterUserRows(1);
        filterKaryawanRows(1);
    });
</script>
@endpush