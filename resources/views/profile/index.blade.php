@extends('layouts.app')

@section('page_title', 'Profil Saya')

@section('content')
@php
    $inisialNama = collect(explode(' ', trim($user->nama ?? 'U')))
        ->filter()
        ->take(2)
        ->map(fn ($kata) => mb_strtoupper(mb_substr($kata, 0, 1)))
        ->implode('');
    $satkerKode = trim((string) ($user->satker_kode ?? ''));
    $isEksternal = strcasecmp($satkerKode, 'EKSTERNAL') === 0 || strcasecmp($satkerKode, 'Eksternal') === 0;
    $unitLabel = $isEksternal
        ? 'Eksternal'
        : ($user->satker_id ? 'Unit ' . $satkerKode : $satkerKode);
    $jabatanLabel = trim((string) ($user->karyawan->jabatan ?? ''));
@endphp

<div class="space-y-5">
    @if(!session('role_selected'))
        <div class="bg-white rounded-2xl border border-blue-200/80 shadow-sm px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a
                href="{{ route('role.select') }}"
                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-semibold transition"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                <span>Kembali ke Daftar Role</span>
            </a>
            <span class="text-[11px] text-slate-500">Pilih role terlebih dahulu untuk masuk ke portal utama.</span>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
        <div class="hero-banner-grad px-4 sm:px-6 py-5 sm:py-6 text-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="relative shrink-0">
                        @if($user->foto_profil_url)
                            <button
                                type="button"
                                onclick="openProfilePhotoLightbox('{{ $user->foto_profil_url }}')"
                                class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl border-2 border-white/40 overflow-hidden shadow-md bg-white/15 block"
                                title="Perbesar foto profil"
                            >
                                <img id="heroAvatarImg" src="{{ $user->foto_profil_url }}" alt="Foto profil {{ $user->nama }}" class="w-full h-full object-cover">
                            </button>
                        @else
                            <div id="heroAvatarFallback" class="w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-2xl bg-white/15 backdrop-blur-sm border-2 border-white/25 flex items-center justify-center font-display font-extrabold text-xl tracking-wide shadow-md">
                                {{ $inisialNama }}
                            </div>
                        @endif
                        <button
                            type="button"
                            onclick="document.getElementById('profilePhotoInput').click()"
                            title="Ubah foto profil"
                            class="absolute -bottom-1.5 -right-1.5 w-7 h-7 rounded-xl bg-white text-blue-700 hover:bg-blue-50 shadow-md border border-blue-100 flex items-center justify-center transition"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </button>
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-display text-lg sm:text-xl font-extrabold leading-tight break-words">{{ $user->nama }}</h2>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-emerald-100 text-[11px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                                {{ $user->status ?? 'Aktif' }}
                            </span>
                        </div>

                        <p class="text-xs text-blue-100 mt-1.5 leading-relaxed break-words">
                            {{ $user->role_name }} &bull; {{ $unitLabel }}@if($jabatanLabel !== '') &bull; {{ $jabatanLabel }}@endif
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 shrink-0">
                    <button
                        type="button"
                        onclick="document.getElementById('profilePhotoInput').click()"
                        class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2.5 rounded-xl bg-white text-blue-700 hover:bg-blue-50 text-[11.5px] sm:text-xs font-bold shadow-sm transition whitespace-nowrap"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                        <span>{{ $user->foto_profil_url ? 'Ganti Foto' : 'Unggah Foto' }}</span>
                    </button>

                    <button
                        type="button"
                        onclick="salinUsername('{{ $user->uname }}', this)"
                        class="inline-flex items-center justify-center gap-1.5 px-3 sm:px-3.5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 border border-white/20 text-white text-[11.5px] sm:text-xs font-semibold transition whitespace-nowrap"
                    >
                        <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        <span>Salin Username</span>
                    </button>
                </div>
            </div>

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
                    <button type="button" onclick="openProfilePhotoLightbox(document.getElementById('profilePhotoPreviewImg').src)" class="w-16 h-16 rounded-xl border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                        <img id="profilePhotoPreviewImg" src="" alt="Pratinjau foto profil" class="w-full h-full object-cover">
                    </button>
                    <div class="flex-1 min-w-0 space-y-0.5">
                        <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Foto baru siap disimpan
                        </div>
                        <div id="profilePhotoName" class="font-semibold text-slate-800 text-xs truncate">-</div>
                        <div id="profilePhotoMeta" class="text-[10.5px] text-slate-500">-</div>
                    </div>
                    <div class="grid grid-cols-2 sm:flex items-center gap-2 shrink-0">
                        <button type="button" onclick="cancelProfilePhotoSelection()" class="px-3 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 font-semibold text-xs transition">Batal</button>
                        <button type="button" onclick="document.getElementById('profilePhotoForm').submit()" class="px-4 py-2 rounded-xl btn-primary-grad text-white font-semibold text-xs shadow-sm transition">Simpan Foto</button>
                    </div>
                </div>
            </div>

            <div id="profilePhotoError" class="hidden mt-3 rounded-xl bg-rose-500/90 text-white px-3.5 py-2 text-xs font-semibold"></div>
        </div>

        <div class="p-4 sm:p-5 space-y-3">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Lengkap</span>
                    <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->nama }}</div>
                </div>

                <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Username</span>
                    <div class="font-mono text-xs font-bold text-blue-700 mt-1 leading-snug break-all">{{ $user->uname }}</div>
                </div>

                <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Alamat Email</span>
                    <div class="text-[11px] lg:text-xs font-bold text-slate-800 mt-1 leading-snug break-words" title="{{ $user->email }}">{{ $user->email }}</div>
                </div>

                <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Role &amp; Unit</span>
                    <div class="text-xs font-bold text-slate-800 mt-1 leading-snug break-words">{{ $user->role_name }} &bull; {{ $isEksternal ? 'Eksternal' : $satkerKode }}</div>
                </div>
            </div>

            @if($user->foto_profil_url)
                <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-slate-100 text-[11px] text-slate-500">
                    <span>Foto profil aktif (JPG, PNG, WEBP maks. 2 MB).</span>
                    <form action="{{ route('profile.photo.delete') }}" method="POST" onsubmit="return confirm('Hapus foto profil saat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-rose-600 hover:text-rose-700 font-semibold hover:underline">Hapus Foto Profil</button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Perbarui Data Profil</h3>
                <p class="text-xs text-slate-400 mt-0.5">{{ $user->isPelapor() ? 'Perbarui nama lengkap dan alamat email.' : 'Perbarui nama, email, dan jabatan.' }}</p>
            </div>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="inputNama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input
                        id="inputNama"
                        type="text"
                        name="nama"
                        value="{{ old('nama', $user->nama) }}"
                        required
                        placeholder="Masukkan nama lengkap"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                <div>
                    <label for="inputEmail" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                    <input
                        id="inputEmail"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        placeholder="nama@unsada.ac.id"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>

                @if(!$user->isPelapor())
                <div>
                    <label for="inputJabatan" class="block text-xs font-semibold text-slate-700 mb-1.5">Jabatan</label>
                    <input
                        id="inputJabatan"
                        type="text"
                        name="jabatan"
                        value="{{ old('jabatan', $user->karyawan->jabatan ?? '') }}"
                        placeholder="Contoh: Staf Pengelola Sistem Informasi"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                    >
                </div>
                @endif

                <div class="grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="reset" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Reset
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl btn-primary-grad text-white text-xs font-semibold shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Keamanan &amp; Ganti Kata Sandi</h3>
                <p class="text-xs text-slate-400 mt-0.5">Minimal 6 karakter.</p>
            </div>

            <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="currentPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Saat Ini</label>
                    <div class="relative">
                        <input
                            id="currentPassword"
                            type="password"
                            name="current_password"
                            required
                            placeholder="Masukkan kata sandi lama"
                            class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        <button type="button" onclick="toggleProfilePassword('currentPassword')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600" aria-label="Tampilkan kata sandi saat ini">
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
                            class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        <button type="button" onclick="toggleProfilePassword('newPassword')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600" aria-label="Tampilkan kata sandi baru">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>

                    <div class="mt-2 space-y-1">
                        <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                            <div id="strengthBar" class="h-full w-0 rounded-full bg-slate-300 transition-all duration-200"></div>
                        </div>
                        <div id="strengthText" class="text-[11px] text-slate-400">Kekuatan kata sandi: belum diisi</div>
                    </div>
                </div>

                <div>
                    <label for="confirmPassword" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                    <div class="relative">
                        <input
                            id="confirmPassword"
                            type="password"
                            name="password_confirmation"
                            required
                            oninput="periksaKecocokanSandi()"
                            placeholder="Ulangi kata sandi baru"
                            class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-xs font-medium text-slate-800 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                        <button type="button" onclick="toggleProfilePassword('confirmPassword')" class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600" aria-label="Tampilkan konfirmasi kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <div id="matchText" class="text-[11px] text-slate-400 mt-1.5"></div>
                </div>

                <div class="flex items-center justify-end pt-3 border-t border-slate-100">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold shadow-sm transition">
                        Perbarui Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="profilePhotoLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-xs p-4" onclick="closeProfilePhotoLightbox()">
    <div class="relative max-w-md w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeProfilePhotoLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="profileLightboxImg" src="" alt="Foto profil penuh" class="max-h-[75vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

@push('scripts')
<script>
    const PROFILE_ALLOWED_IMG = ['image/jpeg', 'image/png', 'image/webp'];
    const PROFILE_MAX_BYTES = 2 * 1024 * 1024;

    function formatProfileBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function handleProfilePhotoChange(input) {
        const file = input.files?.[0];
        const bar  = document.getElementById('profilePhotoPreviewBar');
        const img  = document.getElementById('profilePhotoPreviewImg');
        const name = document.getElementById('profilePhotoName');
        const meta = document.getElementById('profilePhotoMeta');
        const err  = document.getElementById('profilePhotoError');
        err?.classList.add('hidden');

        if (!file) {
            bar?.classList.add('hidden');
            return;
        }
        if (!PROFILE_ALLOWED_IMG.includes(file.type)) {
            input.value = '';
            bar?.classList.add('hidden');
            if (err) { err.textContent = 'Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.'; err.classList.remove('hidden'); }
            return;
        }
        if (file.size > PROFILE_MAX_BYTES) {
            input.value = '';
            bar?.classList.add('hidden');
            if (err) { err.textContent = 'Ukuran foto melebihi 2 MB. Pilih gambar yang lebih kecil.'; err.classList.remove('hidden'); }
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            if (img) img.src = e.target.result;
            if (name) name.textContent = file.name;
            if (meta) meta.textContent = formatProfileBytes(file.size) + ' • ' + file.type.replace('image/', '').toUpperCase();
            bar?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function cancelProfilePhotoSelection() {
        const input = document.getElementById('profilePhotoInput');
        if (input) input.value = '';
        document.getElementById('profilePhotoPreviewBar')?.classList.add('hidden');
        document.getElementById('profilePhotoError')?.classList.add('hidden');
    }

    function openProfilePhotoLightbox(src) {
        if (!src) return;
        const modal = document.getElementById('profilePhotoLightbox');
        const img   = document.getElementById('profileLightboxImg');
        if (img) img.src = src;
        modal?.classList.remove('hidden');
        modal?.classList.add('flex');
    }

    function closeProfilePhotoLightbox() {
        const modal = document.getElementById('profilePhotoLightbox');
        modal?.classList.add('hidden');
        modal?.classList.remove('flex');
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProfilePhotoLightbox();
    });

    function salinUsername(username, tombol) {
        if (!navigator.clipboard) return;
        navigator.clipboard.writeText(username).then(() => {
            const label = tombol.querySelector('span');
            if (!label) return;
            const teksAwal = label.textContent;
            label.textContent = 'Tersalin!';
            setTimeout(() => { label.textContent = teksAwal; }, 1800);
        });
    }

    function toggleProfilePassword(idInput) {
        const elemen = document.getElementById(idInput);
        if (!elemen) return;
        elemen.type = elemen.type === 'password' ? 'text' : 'password';
    }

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
            teks.textContent = 'Kekuatan kata sandi: belum diisi';
            teks.className = 'text-[11px] text-slate-400';
        } else if (skor <= 1) {
            bar.style.width = '30%';
            bar.className = 'h-full rounded-full bg-rose-500 transition-all duration-200';
            teks.textContent = 'Kekuatan kata sandi: Lemah';
            teks.className = 'text-[11px] font-medium text-rose-600';
        } else if (skor <= 2) {
            bar.style.width = '65%';
            bar.className = 'h-full rounded-full bg-amber-500 transition-all duration-200';
            teks.textContent = 'Kekuatan kata sandi: Sedang';
            teks.className = 'text-[11px] font-medium text-amber-600';
        } else {
            bar.style.width = '100%';
            bar.className = 'h-full rounded-full bg-emerald-500 transition-all duration-200';
            teks.textContent = 'Kekuatan kata sandi: Kuat';
            teks.className = 'text-[11px] font-medium text-emerald-600';
        }

        periksaKecocokanSandi();
    }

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
            info.textContent = 'Konfirmasi kata sandi sudah sesuai.';
            info.className = 'text-[11px] font-medium text-emerald-600 mt-1.5';
        } else {
            info.textContent = 'Konfirmasi kata sandi belum sesuai.';
            info.className = 'text-[11px] font-medium text-rose-600 mt-1.5';
        }
    }
</script>
@endpush