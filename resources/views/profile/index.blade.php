{{-- Halaman Profil Saya untuk memperbarui biodata pengguna, foto profil, serta keamanan kata sandi akun --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Profil Saya')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Membentuk inisial nama pengguna sebagai avatar cadangan
    $inisialNama = collect(explode(' ', trim($user->nama ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
@endphp

<div class="space-y-5 pb-20 sm:pb-8">
    {{-- Menampilkan pesan umpan balik (flash message) dari sesi server --}}
    @if(!session('role_selected'))
        <div class="bg-white rounded-2xl border border-blue-200/80 shadow-sm px-4 py-3 flex items-center justify-between gap-3">
            <a
                href="{{ route('role.select') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Kembali ke Daftar Role</span>
            </a>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="relative overflow-hidden bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] px-4 sm:px-6 py-5 text-white">
            <div class="pointer-events-none absolute -top-14 -right-12 w-48 h-48 rounded-full bg-sky-300/15 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-14 left-12 w-40 h-40 rounded-full bg-indigo-300/10 blur-2xl"></div>
            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3.5 sm:gap-4 min-w-0">
                    <div class="relative shrink-0">
                        {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                        @if($user->foto_profil_url)
                            <button
                                type="button"
                                onclick="openProfilePhotoLightbox('{{ $user->foto_profil_url }}')"
                                class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl border-2 border-white/35 overflow-hidden shadow-md bg-white/10 block hover:scale-[1.02] transition"
                                title="Perbesar foto"
                            >
                                <img id="heroAvatarImg" src="{{ $user->foto_profil_url }}" alt="{{ $user->nama }}" class="w-full h-full object-cover">
                            </button>
                        @else
                            <div id="heroAvatarFallback" class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl bg-white/15 backdrop-blur-sm border-2 border-white/25 flex items-center justify-center font-display font-extrabold text-xl tracking-wide shadow-md">
                                {{ $inisialNama }}
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0">
                        <h2 class="font-display text-lg sm:text-xl font-extrabold leading-tight break-words">{{ $user->nama }}</h2>
                        <div class="flex flex-wrap items-center gap-2 mt-1.5">
                            <span class="px-2.5 py-0.5 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold text-white">
                                {{ $user->role_name }}
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-300/35 text-emerald-100 text-[11px] font-semibold">
                                {{ $user->status ?? 'Aktif' }}
                            </span>
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="salinUsername('{{ $user->uname }}', this)"
                    class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2.5 sm:py-2 rounded-xl bg-white/15 hover:bg-white/25 border border-white/25 backdrop-blur-sm text-white text-xs font-semibold transition whitespace-nowrap shrink-0"
                >
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span>Salin Username</span>
                </button>
            </div>

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form id="profilePhotoForm" action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="hidden">
                @csrf
                <input
                    id="profilePhotoInput"
                    type="file"
                    name="foto_profil"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="handleProfilePhotoChange(this)"
                >
            </form>

            <div id="profilePhotoPreviewBar" class="hidden mt-4 pt-4 border-t border-white/15">
                <div class="rounded-xl bg-white/95 text-slate-800 p-3 flex flex-col sm:flex-row sm:items-center gap-3">
                    <button type="button" onclick="openProfilePhotoLightbox(document.getElementById('profilePhotoPreviewImg').src)" class="w-14 h-14 rounded-xl border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                        <img id="profilePhotoPreviewImg" src="" alt="Pratinjau foto" class="w-full h-full object-cover">
                    </button>
                    <div class="flex-1 min-w-0">
                        <div id="profilePhotoName" class="font-semibold text-slate-800 text-xs break-all">-</div>
                        <div id="profilePhotoMeta" class="text-[11px] text-slate-500 mt-0.5">-</div>
                    </div>
                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 sm:flex items-center gap-2 shrink-0">
                        <button type="button" onclick="cancelProfilePhotoSelection()" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition">Batal</button>
                        <button type="button" onclick="document.getElementById('profilePhotoForm').submit()" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#0f2547] to-[#2b4c7e] hover:from-[#0b1c36] hover:to-[#1b3b6f] text-white font-semibold text-xs shadow-sm transition">Simpan Foto</button>
                    </div>
                </div>
            </div>

            <div id="profilePhotoError" class="hidden mt-3 rounded-xl bg-rose-500/90 text-white px-3.5 py-2 text-xs font-semibold"></div>
        </div>

        <div class="p-4 sm:p-5 space-y-4">
            {{-- Tata letak grid responsif simetris untuk semua role di Mobile, Situs Desktop, dan Desktop --}}
            @if($user->isPelapor())
                <div class="grid grid-cols-2 md:grid-cols-12 gap-2.5 sm:gap-3">
                    <div class="col-span-2 md:col-span-3 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->nama }}</div>
                    </div>

                    <div class="col-span-1 md:col-span-3 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</span>
                        <div class="font-mono text-xs font-bold text-[#1b3b6f] mt-1 leading-snug break-words">{{ $user->uname }}</div>
                    </div>

                    <div class="col-span-1 md:col-span-2 md:order-4 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Role</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->role_name }}</div>
                    </div>

                    <div class="col-span-2 md:col-span-4 md:order-3 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->email }}</div>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 md:grid-cols-6 xl:grid-cols-12 gap-2.5 sm:gap-3">
                    <div class="col-span-2 md:col-span-2 xl:col-span-3 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->nama }}</div>
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-2 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</span>
                        <div class="font-mono text-xs font-bold text-[#1b3b6f] mt-1 leading-snug break-words">{{ $user->uname }}</div>
                    </div>

                    <div class="col-span-1 md:col-span-2 xl:col-span-2 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">NIP</span>
                        <div class="font-mono text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->karyawan?->nip ?: '-' }}</div>
                    </div>

                    <div class="col-span-2 md:col-span-4 xl:col-span-3 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->email }}</div>
                    </div>

                    <div class="col-span-2 md:col-span-2 xl:col-span-2 rounded-xl bg-slate-50/90 border border-slate-200/70 p-3 min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Role</span>
                        <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->role_name }}</div>
                    </div>
                </div>
            @endif

            <div class="pt-3.5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-slate-700 leading-tight">Foto Profil</div>
                        <div class="text-[11px] text-slate-400 mt-0.5 leading-snug">Format JPG, PNG, atau WEBP maks. 20 MB</div>
                    </div>
                </div>

                {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                @if($user->foto_profil_url)
                    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                    <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto shrink-0">
                        <button
                            type="button"
                            onclick="document.getElementById('profilePhotoInput').click()"
                            class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/80 text-slate-700 border border-slate-200/80 text-xs font-semibold transition whitespace-nowrap"
                        >
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Ganti Foto</span>
                        </button>
                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                        <form action="{{ route('profile.photo.delete') }}" method="POST" onsubmit="return confirm('Hapus foto profil saat ini?')" class="w-full sm:w-auto">
                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200/80 text-xs font-semibold transition whitespace-nowrap"
                            >
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus Foto</span>
                            </button>
                        </form>
                    </div>
                @else
                    <button
                        type="button"
                        onclick="document.getElementById('profilePhotoInput').click()"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200/80 text-xs font-semibold transition whitespace-nowrap shrink-0"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        <span>Unggah Foto</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 flex flex-col gap-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Data Profil</h3>
            </div>

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form action="{{ route('profile.update') }}" method="POST" class="flex-1 flex flex-col justify-between gap-4">
                @csrf
                @method('PUT')

                <div class="space-y-3.5">
                    <div>
                        <label for="inputNama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input
                            id="inputNama"
                            type="text"
                            name="nama"
                            value="{{ old('nama', $user->nama) }}"
                            required
                            placeholder="Masukkan nama lengkap"
                            class="w-full appearance-none px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>

                    @if(!$user->isPelapor())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="inputNip" class="block text-xs font-semibold text-slate-700 mb-1.5">NIP</label>
                            <input
                                id="inputNip"
                                type="text"
                                name="nip"
                                value="{{ old('nip', $user->karyawan->nip ?? '') }}"
                                maxlength="40"
                                placeholder="Masukkan NIP"
                                class="w-full appearance-none px-3.5 py-2.5 rounded-xl border {{ $errors->has('nip') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/20' }} bg-white text-xs font-mono font-medium text-slate-800 placeholder:font-sans outline-none focus:ring-2 transition"
                            >
                            @error('nip')
                                <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="inputNikKaryawan" class="block text-xs font-semibold text-slate-700 mb-1.5">NIK Karyawan</label>
                            <input
                                id="inputNikKaryawan"
                                type="text"
                                name="nik_karyawan"
                                value="{{ old('nik_karyawan', $user->karyawan->nik_karyawan ?? '') }}"
                                maxlength="40"
                                placeholder="Masukkan NIK Karyawan"
                                class="w-full appearance-none px-3.5 py-2.5 rounded-xl border {{ $errors->has('nik_karyawan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-200 focus:border-blue-500 focus:ring-blue-500/20' }} bg-white text-xs font-mono font-medium text-slate-800 placeholder:font-sans outline-none focus:ring-2 transition"
                            >
                            @error('nik_karyawan')
                                <p class="text-[11px] font-medium text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @endif

                    <div>
                        <label for="inputEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                        <input
                            id="inputEmail"
                            type="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            placeholder="nama@unsada.ac.id"
                            class="w-full appearance-none px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>

                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                    @if(!$user->isPelapor())
                    <div>
                        <label for="inputJabatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Jabatan</label>
                        <input
                            id="inputJabatan"
                            type="text"
                            name="jabatan"
                            value="{{ old('jabatan', $user->karyawan->jabatan ?? '') }}"
                            placeholder="Jabatan"
                            class="w-full appearance-none px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>
                    @endif
                </div>

                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2 pt-3.5 border-t border-slate-100">
                    <button type="reset" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Reset
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white text-xs font-semibold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 flex flex-col gap-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Ganti Kata Sandi</h3>
            </div>

            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form action="{{ route('profile.password') }}" method="POST" class="flex-1 flex flex-col justify-between gap-4">
                @csrf
                @method('PUT')

                <div class="space-y-3.5">
                    <div>
                        <label for="currentPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                        <div class="relative">
                            <input
                                id="currentPassword"
                                type="password"
                                name="current_password"
                                required
                                placeholder="Masukkan kata sandi lama"
                                class="w-full appearance-none px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('currentPassword')" class="absolute inset-y-0 right-1.5 w-8 flex items-center justify-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Tampilkan kata sandi saat ini">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="newPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                        <div class="relative">
                            <input
                                id="newPassword"
                                type="password"
                                name="password"
                                required
                                oninput="periksaKekuatanSandi()"
                                placeholder="Minimal 6 karakter"
                                class="w-full appearance-none px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('newPassword')" class="absolute inset-y-0 right-1.5 w-8 flex items-center justify-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Tampilkan kata sandi baru">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>

                        <div class="mt-2 space-y-1">
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div id="strengthBar" class="h-full w-0 rounded-full bg-slate-300 transition-all duration-200"></div>
                            </div>
                            <div id="strengthText" class="text-[11px] text-slate-400">Belum diisi</div>
                        </div>
                    </div>

                    <div>
                        <label for="confirmPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                        <div class="relative">
                            <input
                                id="confirmPassword"
                                type="password"
                                name="password_confirmation"
                                required
                                oninput="periksaKecocokanSandi()"
                                placeholder="Ulangi kata sandi baru"
                                class="w-full appearance-none px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                            <button type="button" onclick="toggleProfilePassword('confirmPassword')" class="absolute inset-y-0 right-1.5 w-8 flex items-center justify-center text-slate-400 hover:text-slate-600 focus:outline-none" aria-label="Tampilkan konfirmasi kata sandi">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </button>
                        </div>
                        <div id="matchText" class="text-[11px] text-slate-400 mt-1.5"></div>
                    </div>
                </div>

                <div class="flex items-center justify-end pt-3.5 border-t border-slate-100">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition">
                        Perbarui Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    @php
        $profileIsPelapor = $user->isPelapor();
        $profileKaryawan  = $user->karyawan;
    @endphp
    @if(!$profileIsPelapor && $profileKaryawan)
        @php
            $detailItems = [
                'NIP'                  => $profileKaryawan->nip ?: '-',
                'NIK Karyawan'         => $profileKaryawan->nik_karyawan ?: '-',
                'NIDN'                 => $profileKaryawan->nidn ?: '-',
                'Nama dan Gelar'       => $profileKaryawan->nama_lengkap_gelar ?: ($profileKaryawan->nama ?: $user->nama),
                'Jenis Kelamin'        => $profileKaryawan->jenis_kelamin ?: '-',
                'Tempat, Tgl. Lahir'   => trim(($profileKaryawan->tempat_lahir ?: '') . ($profileKaryawan->tanggal_lahir ? (($profileKaryawan->tempat_lahir ? ', ' : '') . $profileKaryawan->tanggal_lahir->format('d M Y')) : '')) ?: '-',
                'Agama'                => $profileKaryawan->agama ?: '-',
                'Email Kampus'         => $profileKaryawan->email_kampus ?: '-',
                'Email Pribadi'        => $profileKaryawan->email_pribadi ?: ($user->email ?: '-'),
                'Nomor Handphone'      => $profileKaryawan->no_hp ?: '-',
                'Home Base'            => $profileKaryawan->home_base ?: ($user->satker_name ?: '-'),
                'Status Pegawai'       => ($profileKaryawan->status_pegawai ?: 'Aktif') . ($profileKaryawan->status_kepegawaian ? ' (' . $profileKaryawan->status_kepegawaian . ')' : ''),
                'Jenis Pegawai'        => $profileKaryawan->jenis_pegawai ?: '-',
                'Golongan dan Pangkat' => $profileKaryawan->golongan ?: '-',
                'Jabatan Fungsional'   => $profileKaryawan->jabatan_fungsional ?: '-',
                'Jabatan Struktural'   => $profileKaryawan->jabatan_struktural ?: ($profileKaryawan->jabatan ?: '-'),
                'NIK KTP'              => $profileKaryawan->nik_ktp ?: '-',
                'NPWP'                 => $profileKaryawan->npwp ?: '-',
                'Rekening Bank'        => trim(($profileKaryawan->nama_bank ? $profileKaryawan->nama_bank . ' - ' : '') . ($profileKaryawan->nomor_rekening ?: '')) ?: '-',
                'Nama di Rekening'     => $profileKaryawan->nama_rekening ?: '-',
                'Alamat Rumah'         => $profileKaryawan->alamat ?: '-',
            ];
        @endphp
        <div id="profileKaryawanDetailCard" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6">
            <div id="profileKaryawanDetailHeader" class="space-y-1.5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-display text-sm sm:text-base font-bold text-slate-900 leading-snug">Detail Karyawan</h3>
                    <button
                        type="button"
                        id="toggleProfileDetailBtn"
                        onclick="toggleProfileKaryawanDetail()"
                        aria-expanded="false"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                    >
                        <span id="toggleProfileDetailLabel">Tampilkan</span>
                        <svg id="toggleProfileDetailIcon" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Data lengkap identitas, jabatan, dan kepegawaian yang tercatat di sistem.</p>
            </div>

            <div id="profileKaryawanDetailBody" class="hidden mt-4 pt-4 border-t border-slate-100">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach($detailItems as $label => $value)
                        <div class="rounded-xl border border-slate-200/70 bg-slate-50/70 px-3.5 py-2.5 {{ $label === 'Alamat Rumah' ? 'sm:col-span-2 lg:col-span-3' : '' }}">
                            <div class="text-[10.5px] font-semibold uppercase tracking-wide text-slate-400">{{ $label }}</div>
                            <div class="text-xs font-semibold text-slate-800 mt-0.5 break-words">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
                <p class="text-[11px] text-slate-400 mt-3">Jika terdapat pembaruan data kepegawaian atau rekening bank, silakan hubungi Admin Pengelola Pengguna.</p>
            </div>
        </div>
    @endif
</div>

<div id="profilePhotoLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4" onclick="closeProfilePhotoLightbox()">
    <div class="relative max-w-md w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeProfilePhotoLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="profileLightboxImg" src="" alt="Foto profil penuh" class="max-h-[75vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>
    const PROFILE_ALLOWED_IMG = ['image/jpeg', 'image/png', 'image/webp'];
    const PROFILE_MAX_BYTES = 20 * 1024 * 1024;
    const PROFILE_TARGET_BYTES = 700 * 1024;

    // Mengonversi ukuran berkas dalam byte ke satuan KB atau MB agar mudah dibaca
    function formatProfileBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    // Mengompresi foto profil berukuran besar di sisi browser agar proses unggah cepat dan bebas galat batas ukuran server
    function compressProfilePhoto(file) {
        return new Promise((resolve) => {
            if (file.size <= PROFILE_TARGET_BYTES) {
                resolve(file);
                return;
            }
            const reader = new FileReader();
            reader.onload = (ev) => {
                const image = new Image();
                image.onload = () => {
                    const maxDim = 1200;
                    let w = image.naturalWidth || image.width;
                    let h = image.naturalHeight || image.height;
                    if (w > maxDim || h > maxDim) {
                        const ratio = Math.min(maxDim / w, maxDim / h);
                        w = Math.max(1, Math.round(w * ratio));
                        h = Math.max(1, Math.round(h * ratio));
                    }
                    const canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    const ctx = canvas.getContext('2d');
                    ctx.drawImage(image, 0, 0, w, h);

                    const baseName = file.name.replace(/\.[^.]+$/, '') || 'foto-profil';
                    const tryExport = (quality) => {
                        canvas.toBlob((blob) => {
                            if (!blob) {
                                resolve(file);
                                return;
                            }
                            if (blob.size > PROFILE_TARGET_BYTES && quality > 0.45) {
                                tryExport(Number((quality - 0.12).toFixed(2)));
                                return;
                            }
                            resolve(new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }));
                        }, 'image/jpeg', quality);
                    };
                    tryExport(0.86);
                };
                image.onerror = () => resolve(file);
                image.src = ev.target.result;
            };
            reader.onerror = () => resolve(file);
            reader.readAsDataURL(file);
        });
    }

    // Memvalidasi, mengompresi bila perlu, dan menampilkan pratinjau berkas foto profil terpilih
    async function handleProfilePhotoChange(input) {
        const rawFile = input.files?.[0];
        const bar  = document.getElementById('profilePhotoPreviewBar');
        const img  = document.getElementById('profilePhotoPreviewImg');
        const name = document.getElementById('profilePhotoName');
        const meta = document.getElementById('profilePhotoMeta');
        const err  = document.getElementById('profilePhotoError');
        err?.classList.add('hidden');

        if (!rawFile) {
            bar?.classList.add('hidden');
            return;
        }
        if (!PROFILE_ALLOWED_IMG.includes(rawFile.type)) {
            input.value = '';
            bar?.classList.add('hidden');
            if (err) { err.textContent = 'Format foto harus JPG, PNG, atau WEBP.'; err.classList.remove('hidden'); }
            return;
        }
        if (rawFile.size > PROFILE_MAX_BYTES) {
            input.value = '';
            bar?.classList.add('hidden');
            if (err) { err.textContent = 'Ukuran foto maksimal 20 MB.'; err.classList.remove('hidden'); }
            return;
        }

        const finalFile = await compressProfilePhoto(rawFile);
        if (finalFile !== rawFile && typeof DataTransfer !== 'undefined') {
            const dt = new DataTransfer();
            dt.items.add(finalFile);
            input.files = dt.files;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            if (img) img.src = e.target.result;
            if (name) name.textContent = finalFile.name;
            if (meta) meta.textContent = formatProfileBytes(finalFile.size) + ' | ' + finalFile.type.replace('image/', '').toUpperCase();
            bar?.classList.remove('hidden');
        };
        reader.readAsDataURL(finalFile);
    }

    // Membatalkan pilihan foto profil yang belum disimpan
    function cancelProfilePhotoSelection() {
        const input = document.getElementById('profilePhotoInput');
        if (input) input.value = '';
        document.getElementById('profilePhotoPreviewBar')?.classList.add('hidden');
        document.getElementById('profilePhotoError')?.classList.add('hidden');
    }

    // Membuka pratinjau foto profil ukuran penuh pada modal lightbox
    function openProfilePhotoLightbox(src) {
        if (!src) return;
        const modal = document.getElementById('profilePhotoLightbox');
        const img   = document.getElementById('profileLightboxImg');
        if (img) img.src = src;
        modal?.classList.remove('hidden');
        modal?.classList.add('flex');
    }

    // Menutup modal lightbox pratinjau foto profil
    function closeProfilePhotoLightbox() {
        const modal = document.getElementById('profilePhotoLightbox');
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    }

    // Menangani event global pada dokumen untuk interaksi pengguna
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProfilePhotoLightbox();
    });

    // Menyalin teks atau tautan ke papan klip perangkat
    function salinUsername(username, tombol) {
        const ubahLabel = () => {
            const label = tombol.querySelector('span');
            if (!label) return;
            const teksAwal = label.textContent;
            label.textContent = 'Tersalin!';
            setTimeout(() => { label.textContent = teksAwal; }, 1800);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(username).then(ubahLabel);
            return;
        }

        const temp = document.createElement('textarea');
        temp.value = username;
        temp.setAttribute('readonly', '');
        temp.style.position = 'fixed';
        temp.style.opacity = '0';
        document.body.appendChild(temp);
        temp.select();
        try {
            document.execCommand('copy');
            ubahLabel();
        } finally {
            document.body.removeChild(temp);
        }
    }

    // Membuka atau menutup menu dropdown profil pengguna
    function toggleProfilePassword(idInput) {
        const elemen = document.getElementById(idInput);
        if (!elemen) return;
        elemen.type = elemen.type === 'password' ? 'text' : 'password';
    }

    // Menjalankan fungsi periksaKekuatanSandi untuk mendukung interaksi antarmuka
    function periksaKekuatanSandi() {
        const nilai = document.getElementById('newPassword')?.value || '';
        const bar   = document.getElementById('strengthBar');
        const teks  = document.getElementById('strengthText');
        if (!bar || !teks) return;

        let skor = 0;
        if (nilai.length >= 6) skor++;
        if (nilai.length >= 10) skor++;
        if (/[A-Z]/.test(nilai) && /[a-z]/.test(nilai)) skor++;
        if (/[0-9]/.test(nilai) || /[^A-Za-z0-9]/.test(nilai)) skor++;

        if (nilai.length === 0) {
            bar.style.width = '0%';
            bar.className = 'h-full rounded-full bg-slate-300 transition-all duration-200';
            teks.textContent = 'Belum diisi';
            teks.className = 'text-[11px] text-slate-400';
        } else if (skor <= 1) {
            bar.style.width = '30%';
            bar.className = 'h-full rounded-full bg-rose-500 transition-all duration-200';
            teks.textContent = 'Lemah';
            teks.className = 'text-[11px] font-medium text-rose-600';
        } else if (skor <= 2) {
            bar.style.width = '65%';
            bar.className = 'h-full rounded-full bg-amber-500 transition-all duration-200';
            teks.textContent = 'Sedang';
            teks.className = 'text-[11px] font-medium text-amber-600';
        } else {
            bar.style.width = '100%';
            bar.className = 'h-full rounded-full bg-emerald-500 transition-all duration-200';
            teks.textContent = 'Kuat';
            teks.className = 'text-[11px] font-medium text-emerald-600';
        }

        periksaKecocokanSandi();
    }

    // Menjalankan fungsi periksaKecocokanSandi untuk mendukung interaksi antarmuka
    function periksaKecocokanSandi() {
        const sandiBaru  = document.getElementById('newPassword')?.value || '';
        const konfirmasi = document.getElementById('confirmPassword')?.value || '';
        const info       = document.getElementById('matchText');
        if (!info) return;

        if (!konfirmasi) {
            info.textContent = '';
            return;
        }

        if (sandiBaru === konfirmasi) {
            info.textContent = 'Kata sandi cocok.';
            info.className = 'text-[11px] font-medium text-emerald-600 mt-1.5';
        } else {
            info.textContent = 'Kata sandi belum cocok.';
            info.className = 'text-[11px] font-medium text-rose-600 mt-1.5';
        }
    }

    function toggleProfileKaryawanDetail() {
        const body = document.getElementById('profileKaryawanDetailBody');
        const btn = document.getElementById('toggleProfileDetailBtn');
        const label = document.getElementById('toggleProfileDetailLabel');
        const icon = document.getElementById('toggleProfileDetailIcon');
        if (!body || !btn) return;

        const willExpand = body.classList.contains('hidden');
        body.classList.toggle('hidden', !willExpand);
        btn.setAttribute('aria-expanded', willExpand ? 'true' : 'false');
        if (label) label.textContent = willExpand ? 'Sembunyikan' : 'Tampilkan';
        if (icon) icon.classList.toggle('rotate-180', willExpand);
    }
</script>
@endpush