{{-- Halaman pengelolaan Role dan penempatan Unit Kerja untuk setiap pengguna SIMONTU UNSADA --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman yang tampil pada tab browser dan header atas --}}
@section('page_title', 'Role & Unit Pengguna')

{{-- Memulai bagian konten utama halaman --}}
@section('content')
{{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
@php
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalRoles      = $roles->count();
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalAssigned   = $roleUsers->count();
    // Menghitung total keseluruhan data untuk kartu ringkasan
    $totalSatker     = $satkers->count();
    // Menyiapkan daftar unik ID pengguna yang sudah memiliki minimal satu role
    $mappedUserIds      = $roleUsers->pluck('user_id')->unique()->values()->all();
    // Menghitung jumlah akun unik yang sudah memiliki role
    $totalAssignedUsers = count($mappedUserIds);
    // Menyiapkan informasi akun pengguna yang sedang masuk
    $unmappedUsers   = $users->reject(fn ($u) => in_array($u->id, $mappedUserIds, true))->values();
    // Menyiapkan koleksi data untuk ditampilkan pada tabel dan kartu
    $mappedUsersList = $users->filter(fn ($u) => in_array($u->id, $mappedUserIds, true))->values();
    // Menghitung jumlah data berdasarkan kategori terkait
    $unmappedCount   = $unmappedUsers->count();
@endphp

<div class="space-y-5 pb-20 sm:pb-8">

    <div class="space-y-3">
        <div class="flex items-center justify-between gap-2 px-1">
            <span class="text-xs font-bold text-slate-700">Ringkasan Statistik</span>
            <button
                type="button"
                data-collapse-btn="roles_kpi"
                onclick="toggleMasterBlock('roles_kpi')"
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
        <div data-collapse-body="roles_kpi" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 items-stretch">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-5 flex flex-col justify-between gap-1">
            <div class="text-xs font-medium text-slate-500">Total Role</div>
            <div class="text-2xl font-extrabold text-slate-800 tabular-nums">{{ $totalRoles }}</div>
            <div class="text-[11px] text-slate-400">Jenis role terdaftar di sistem</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-5 flex flex-col justify-between gap-1">
            <div class="text-xs font-medium text-slate-500">Akun Memiliki Role</div>
            <div class="text-2xl font-extrabold text-blue-600 tabular-nums">{{ $totalAssignedUsers }}</div>
            <div class="text-[11px] text-slate-400">{{ $totalAssigned }} total penetapan role &amp; unit</div>
        </div>
        <button
            type="button"
            onclick="focusUnmappedUser()"
            class="text-left bg-white rounded-2xl border {{ $unmappedCount > 0 ? 'border-amber-300 hover:border-amber-400' : 'border-slate-200/70' }} shadow-sm p-3.5 sm:p-5 flex flex-col justify-between gap-1 transition"
        >
            <div class="text-xs font-medium text-slate-500">Belum Diatur</div>
            <div class="text-2xl font-extrabold {{ $unmappedCount > 0 ? 'text-amber-600' : 'text-slate-400' }} tabular-nums">{{ $unmappedCount }}</div>
            <div class="text-[11px] text-slate-400">
                {{ $unmappedCount > 0 ? 'Belum memiliki role' : 'Semua akun sudah memiliki role' }}
            </div>
        </button>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-3.5 sm:p-5 flex flex-col justify-between gap-1">
            <div class="text-xs font-medium text-slate-500">Unit Kerja Tersedia</div>
            <div class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $totalSatker }}</div>
            <div class="text-[11px] text-slate-400">Satuan kerja aktif untuk penugasan</div>
        </div>
        </div>
    </div>

    {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2 min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Daftar Role</h3>
                    <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums">{{ $totalRoles }}</span>
                </div>
                <button
                    type="button"
                    data-collapse-btn="roles_list"
                    onclick="toggleMasterBlock('roles_list')"
                    aria-expanded="true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                >
                    <span data-collapse-label>Sembunyikan</span>
                    <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>

            <div data-collapse-body="roles_list" class="space-y-4">
            {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
            <form action="{{ route('mgmt.roles.store') }}" method="POST" class="flex items-center gap-2 text-xs">
                @csrf
                <input
                    type="text"
                    name="nama_role"
                    required
                    placeholder="Masukkan nama role baru..."
                    class="flex-1 min-w-0 rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm shrink-0">
                    + Tambah
                </button>
            </form>

            {{-- Tampilan kartu ringkas Daftar Role untuk mobile --}}
            <div class="sm:hidden space-y-2">
                @forelse($roles as $r)
                    @php
                        $jumlahPengguna = $roleUsers->where('role_id', $r->id)->count();
                        $roleBadge = match($r->nama_role) {
                            'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                            'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default   => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="flex items-center justify-between gap-2 rounded-xl border border-slate-200/80 bg-slate-50/60 px-3 py-2.5 text-xs">
                        <div class="flex items-center gap-2 min-w-0">
                            <span class="inline-block px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $roleBadge }}">{{ $r->nama_role }}</span>
                            <span class="text-[11px] text-slate-500 tabular-nums">{{ $jumlahPengguna }} pengguna</span>
                        </div>
                        @if($jumlahPengguna > 0)
                            <span class="px-2.5 py-1 rounded-lg bg-white text-slate-400 border border-slate-200 text-[10.5px] font-medium shrink-0">Dipakai</span>
                        @else
                            <form action="{{ route('mgmt.roles.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus role {{ $r->nama_role }}?')" class="inline shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">Hapus</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="py-6 text-center text-xs text-slate-400">Belum ada data role.</div>
                @endforelse
            </div>

            {{-- Pembungkus tabel desktop --}}
            <div class="hidden sm:block overflow-x-auto">
                {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                <table class="w-full text-left border-collapse">
                    {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 px-3">Role</th>
                            <th class="py-3 px-3 text-center">Pengguna</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                    <tbody class="divide-y divide-slate-100 text-xs">
                        {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                        @forelse($roles as $r)
                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php
                                // Menghitung jumlah data berdasarkan kategori terkait
                                $jumlahPengguna = $roleUsers->where('role_id', $r->id)->count();
                                // Menentukan kelas warna tampilan sesuai kondisi item
                                $roleBadge = match($r->nama_role) {
                                    'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default   => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $roleBadge }}">
                                        {{ $r->nama_role }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center font-semibold text-slate-600 tabular-nums">{{ $jumlahPengguna }}</td>
                                <td class="py-3 px-3 text-right">
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($jumlahPengguna > 0)
                                        <span title="Role sedang dipakai pengguna" class="inline-block px-2.5 py-1 rounded-lg bg-slate-50 text-slate-400 border border-slate-200 text-[10.5px] font-medium">
                                            Dipakai
                                        </span>
                                    @else
                                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                                        <form action="{{ route('mgmt.roles.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus role {{ $r->nama_role }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-400">Belum ada data role.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            </div>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4 sm:space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2 min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Penetapan Role &amp; Unit Pengguna</h3>
                    <span class="px-2 py-0.5 rounded-full bg-[#eef3fa] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold tabular-nums">{{ $totalAssigned }}</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <div id="editingRoleBar" class="hidden inline-flex items-center gap-1.5">
                        <span id="editingUserBadge" class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 border border-blue-200 text-[11px] font-semibold"></span>
                        <button
                            type="button"
                            onclick="cancelEditRoleMapping()"
                            class="px-2.5 py-1 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 border border-slate-200 text-[11px] font-semibold transition"
                        >
                            Batal Ubah
                        </button>
                    </div>
                    <button
                        type="button"
                        data-collapse-btn="roles_mapping"
                        onclick="toggleMasterBlock('roles_mapping')"
                        aria-expanded="true"
                        class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl bg-[#eef3fa] hover:bg-[#dfe9f7] text-[#1b3b6f] border border-[#d6e2f2] text-[11px] font-semibold transition shrink-0"
                    >
                        <span data-collapse-label>Sembunyikan</span>
                        <svg data-collapse-icon class="w-3.5 h-3.5 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div data-collapse-body="roles_mapping" class="space-y-4 sm:space-y-5">
            <div class="bg-slate-50/80 border border-slate-200/70 rounded-xl p-3.5 sm:p-4 space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold text-slate-700">Formulir Tambah / Ubah Role</span>
                    <button
                        type="button"
                        data-collapse-btn="roles_assign_form"
                        onclick="toggleMasterBlock('roles_assign_form')"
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
            <form id="assignRoleForm" data-collapse-body="roles_assign_form" action="{{ route('mgmt.role-users.assign') }}" method="POST" class="space-y-3 text-xs pt-1 transition">
                @csrf
                <input type="hidden" id="assignRoleUserId" name="role_user_id" value="">
                {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-5 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="assignUser" class="block font-semibold text-slate-700">Pengguna</label>
                            <input
                                id="assignUserQuickSearch"
                                type="text"
                                oninput="filterAssignUserSelect()"
                                placeholder="Ketik nama/username..."
                                class="w-40 rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-[11px] outline-none focus:border-blue-500"
                            >
                        </div>
                        <select id="assignUser" name="user_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                            {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                            @if($unmappedUsers->isNotEmpty())
                                <optgroup label="Belum Diatur ({{ $unmappedUsers->count() }})">
                                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                    @foreach($unmappedUsers as $u)
                                        <option value="{{ $u->id }}" data-search="{{ mb_strtolower($u->nama . ' ' . $u->uname) }}" data-unmapped="1">
                                            {{ $u->nama }} ({{ $u->uname }}) — Belum diatur
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endif
                            <optgroup label="Sudah Diatur ({{ $mappedUsersList->count() }})">
                                {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                                @foreach($mappedUsersList as $u)
                                    <option value="{{ $u->id }}" data-search="{{ mb_strtolower($u->nama . ' ' . $u->uname) }}" data-unmapped="0">
                                        {{ $u->nama }} ({{ $u->uname }})
                                    </option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="assignRole" class="block font-semibold text-slate-700 mb-1.5">Role</label>
                        <select id="assignRole" name="role_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($roles as $r)
                                <option value="{{ $r->id }}">{{ $r->nama_role }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="assignSatker" class="block font-semibold text-slate-700 mb-1.5">Unit Kerja</label>
                        <select id="assignSatker" name="satker_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                            {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                            @foreach($satkers as $s)
                                {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                                <option value="{{ $s->id }}">{{ $s->nama_satker ?: $s->kode_satker }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <button id="assignRoleSubmitBtn" type="submit" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-[#0f2547] via-[#1b3b6f] to-[#2b4c7e] hover:from-[#0b1c36] hover:via-[#16315c] hover:to-[#233f6b] text-white font-semibold shadow-sm">
                            Simpan
                        </button>
                    </div>
                </div>
            </form>
            </div>

            {{-- Tata letak grid responsif untuk menyusun kartu atau kolom konten --}}
            <div class="grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2 text-xs">
                <div class="relative col-span-2 sm:w-56">
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                    </svg>
                    <input
                        id="roleMapSearch"
                        type="text"
                        oninput="applyRoleMapFilters(1)"
                        placeholder="Cari nama, username, unit..."
                        class="rounded-xl border border-slate-200 pl-8 pr-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full"
                    >
                </div>

                <select id="roleMapFilter" onchange="applyRoleMapFilters(1)" class="w-full sm:w-auto rounded-xl border border-slate-200 px-3 py-2 bg-white font-medium text-slate-700 outline-none focus:border-blue-500">
                    <option value="">Semua Role</option>
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($roles as $r)
                        <option value="{{ $r->nama_role }}">{{ $r->nama_role }}</option>
                    @endforeach
                </select>

                <select id="unitMapFilter" onchange="applyRoleMapFilters(1)" class="w-full sm:w-auto rounded-xl border border-slate-200 px-3 py-2 bg-white font-medium text-slate-700 outline-none focus:border-blue-500">
                    <option value="">Semua Unit</option>
                    {{-- Perulangan untuk menampilkan setiap item data pada daftar --}}
                    @foreach($satkers as $s)
                        <option value="{{ $s->id }}">{{ $s->nama_satker }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tampilan kartu responsif khusus mobile & tablet untuk Penetapan Role --}}
            <div id="roleMapMobileList" class="lg:hidden space-y-2.5">
                @forelse($roleUsers as $ru)
                    @php
                        $namaUser   = $ru->user->nama ?? '';
                        $unameUser  = $ru->user->uname ?? '';
                        $namaRole   = $ru->role->nama_role ?? 'Belum diatur';
                        $namaSatker = trim($ru->satker->nama_satker ?? '');
                        $badgeClass = match($namaRole) {
                            'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                            'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default   => 'bg-slate-100 text-slate-700 border-slate-200',
                        };
                    @endphp
                    <div class="role-map-mobile-card rounded-2xl border border-slate-200/85 bg-slate-50/50 p-3.5 space-y-2.5 text-xs" data-role-map-idx="{{ $loop->index }}">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 leading-snug break-words">{{ $namaUser }}</div>
                                @if($unameUser)
                                    <div class="text-[11px] font-mono text-slate-500 mt-0.5 break-all">{{ $unameUser }}</div>
                                @endif
                            </div>
                            <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap shrink-0 {{ $badgeClass }}">{{ $namaRole }}</span>
                        </div>
                        <div class="text-[11px] text-slate-600 pt-2 border-t border-slate-200/70 break-words">
                            <span class="text-slate-400">Unit Kerja:</span>
                            <span class="font-semibold text-slate-700">{{ $namaSatker !== '' ? $namaSatker : 'Unit belum diatur' }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 pt-0.5">
                            <button
                                type="button"
                                onclick="editRoleMapping(this)"
                                data-role_user_id="{{ $ru->id }}"
                                data-user_id="{{ $ru->user_id }}"
                                data-user_nama="{{ $namaUser }}"
                                data-role_nama="{{ $namaRole }}"
                                data-role_id="{{ $ru->role_id }}"
                                data-satker_id="{{ $ru->satker_id }}"
                                class="px-3 py-2 rounded-xl bg-[#eef3fa] hover:bg-[#1b3b6f] text-[#1b3b6f] hover:text-white border border-[#d6e2f2] font-semibold text-[11px] transition text-center"
                            >
                                Ubah
                            </button>
                            <form action="{{ route('mgmt.role-users.destroy', $ru) }}" method="POST" onsubmit="return confirm('Hapus role {{ $namaRole }} untuk {{ $namaUser }}?')" class="contents">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-semibold text-[11px] transition text-center">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Belum ada pengaturan role pengguna.</div>
                @endforelse
                <div id="roleMapMobileEmpty" class="hidden py-8 text-center text-xs text-slate-400">
                    Tidak ada pengguna yang sesuai pencarian atau filter.
                </div>
            </div>

            {{-- Pembungkus tabel desktop --}}
            <div class="hidden lg:block overflow-x-auto">
                {{-- Tabel utama untuk menampilkan data secara terstruktur --}}
                <table class="w-full text-left border-collapse">
                    {{-- Bagian kepala tabel berisi judul masing-masing kolom --}}
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 px-2.5 sm:px-3">Pengguna</th>
                            <th class="py-3 px-2.5 sm:px-3">Role</th>
                            <th class="hidden sm:table-cell py-3 px-3">Unit Kerja</th>
                            <th class="py-3 px-2.5 sm:px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    {{-- Bagian isi tabel yang memuat baris data secara dinamis --}}
                    <tbody id="roleMapTableBody" class="divide-y divide-slate-100 text-xs">
                        {{-- Perulangan data disertai tampilan cadangan apabila daftar masih kosong --}}
                        @forelse($roleUsers as $ru)
                            {{-- Blok logika PHP untuk menyiapkan variabel dan perhitungan tampilan --}}
                            @php
                                // Menyiapkan informasi akun pengguna yang sedang masuk
                                $namaUser   = $ru->user->nama ?? '';
                                // Menyiapkan informasi akun pengguna yang sedang masuk
                                $unameUser  = $ru->user->uname ?? '';
                                // Menyiapkan variabel $namaRole untuk kebutuhan tampilan
                                $namaRole   = $ru->role->nama_role ?? 'Belum diatur';
                                // Menyiapkan variabel $kodeSatker untuk kebutuhan tampilan
                                $kodeSatker = trim($ru->satker->kode_satker ?? '');
                                // Menyiapkan variabel $namaSatker untuk kebutuhan tampilan
                                $namaSatker = trim($ru->satker->nama_satker ?? '');
                                // Menyiapkan variabel $sameUnit untuk kebutuhan tampilan
                                $sameUnit   = mb_strtolower($kodeSatker) === mb_strtolower($namaSatker);

                                // Menentukan kelas warna tampilan sesuai kondisi item
                                $badgeClass = match($namaRole) {
                                    'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default   => 'bg-slate-100 text-slate-700 border-slate-200',
                                };

                                // Menyiapkan variabel $searchKey untuk kebutuhan tampilan
                                $searchKey = mb_strtolower($namaUser . ' ' . $unameUser . ' ' . $namaRole . ' ' . $kodeSatker . ' ' . $namaSatker);
                            @endphp
                            <tr
                                class="role-map-row hover:bg-slate-50/80 transition"
                                data-role-map-idx="{{ $loop->index }}"
                                data-search="{{ $searchKey }}"
                                data-role="{{ $namaRole }}"
                                data-satker="{{ $ru->satker_id }}"
                            >
                                <td class="py-3 px-2.5 sm:px-3">
                                    <div class="font-semibold text-slate-800 leading-snug">{{ $namaUser }}</div>
                                    {{-- Pengecekan kondisi tampilan berdasarkan status atau hak akses pengguna --}}
                                    @if($unameUser)
                                        <div class="text-[11px] font-mono text-slate-400">{{ $unameUser }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-2.5 sm:px-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-semibold {{ $badgeClass }}">
                                        {{ $namaRole }}
                                    </span>
                                </td>
                                <td class="hidden sm:table-cell py-3 px-3 max-w-[220px] whitespace-normal break-words">
                                    @if($namaSatker === '')
                                        <span class="text-[11px] text-slate-400 italic">Unit belum diatur</span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-slate-100 text-slate-700 border border-slate-200/70 font-semibold text-[11px] leading-snug break-words">
                                            {{ $namaSatker }}
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button
                                            type="button"
                                            onclick="editRoleMapping(this)"
                                            data-role_user_id="{{ $ru->id }}"
                                            data-user_id="{{ $ru->user_id }}"
                                            data-user_nama="{{ $namaUser }}"
                                            data-role_nama="{{ $namaRole }}"
                                            data-role_id="{{ $ru->role_id }}"
                                            data-satker_id="{{ $ru->satker_id }}"
                                            class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 font-semibold text-[11px] transition"
                                        >
                                            Ubah
                                        </button>
                                        {{-- Formulir pengiriman data ke server beserta token keamanan CSRF --}}
                                        <form action="{{ route('mgmt.role-users.destroy', $ru) }}" method="POST" onsubmit="return confirm('Hapus role {{ $namaRole }} untuk {{ $namaUser }}?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 font-semibold text-[11px] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">Belum ada pengaturan role pengguna.</td>
                            </tr>
                        @endforelse

                        <tr id="roleMapEmptyRow" class="hidden">
                            <td colspan="4" class="py-8 text-center text-slate-400">
                                Tidak ada pengguna yang sesuai pencarian atau filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div id="roleMapPaginationBar" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-3 border-t border-slate-100 text-xs">
                <div id="roleMapPageRange" class="text-slate-500"></div>
                <div class="flex flex-wrap items-center gap-3">
                    <label for="roleMapPageSize" class="inline-flex items-center gap-1.5 text-slate-500">
                        <span>Baris</span>
                        <select id="roleMapPageSize" onchange="applyRoleMapFilters(1)" class="rounded-lg border border-slate-200 px-2.5 py-1.5 bg-white font-semibold text-slate-700 tabular-nums outline-none focus:border-blue-500">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                            <option value="all">Semua</option>
                        </select>
                    </label>
                    <div id="roleMapPageButtons" class="flex flex-wrap items-center gap-1"></div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Menambahkan skrip JavaScript khusus untuk interaktivitas halaman ini --}}
@push('scripts')
{{-- Skrip JavaScript untuk mengatur interaksi dan logika sisi klien --}}
<script>

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function filterAssignUserSelect() {
        const kw = (document.getElementById('assignUserQuickSearch')?.value || '').trim().toLowerCase();
        const select = document.getElementById('assignUser');
        if (!select) return;

        let firstVisible = null;
        Array.from(select.options).forEach((opt) => {
            const match = !kw || (opt.dataset.search || opt.textContent.toLowerCase()).includes(kw);
            opt.hidden = !match;
            if (match && !firstVisible) firstVisible = opt;
        });

        if (firstVisible && select.selectedOptions[0]?.hidden) {
            select.value = firstVisible.value;
        }
    }

    // Menjalankan fungsi focusUnmappedUser untuk mendukung interaksi antarmuka
    function focusUnmappedUser() {
        setMasterBlockState('roles_mapping', true, false);
        setMasterBlockState('roles_assign_form', true, false);
        const select = document.getElementById('assignUser');
        const form = document.getElementById('assignRoleForm');
        if (!select || !form) return;

        const firstUnmapped = Array.from(select.options).find((o) => o.dataset.unmapped === '1');
        if (firstUnmapped) {
            select.value = firstUnmapped.value;
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            form.classList.add('ring-2', 'ring-amber-400');
            setTimeout(() => form.classList.remove('ring-2', 'ring-amber-400'), 1500);
        }
    }

    // Menjalankan mode ubah untuk satu baris pemetaan role tertentu
    function editRoleMapping(btn) {
        setMasterBlockState('roles_mapping', true, false);
        setMasterBlockState('roles_assign_form', true, false);
        const hiddenId   = document.getElementById('assignRoleUserId');
        const selectUser = document.getElementById('assignUser');
        const selectRole = document.getElementById('assignRole');
        const selectUnit = document.getElementById('assignSatker');
        const form       = document.getElementById('assignRoleForm');
        const editBar    = document.getElementById('editingRoleBar');
        const badge      = document.getElementById('editingUserBadge');
        const submitBtn  = document.getElementById('assignRoleSubmitBtn');
        const quickInput = document.getElementById('assignUserQuickSearch');

        if (quickInput) {
            quickInput.value = '';
            filterAssignUserSelect();
        }
        if (hiddenId)   hiddenId.value   = btn.dataset.role_user_id || '';
        if (selectUser) selectUser.value = btn.dataset.user_id || '';
        if (selectRole) selectRole.value = btn.dataset.role_id || '';
        if (selectUnit) selectUnit.value = btn.dataset.satker_id || '';

        if (badge) {
            const roleLabel = btn.dataset.role_nama ? ` (${btn.dataset.role_nama})` : '';
            badge.textContent = `Mengubah: ${btn.dataset.user_nama || ''}${roleLabel}`;
        }
        if (editBar) {
            editBar.classList.remove('hidden');
        }
        if (submitBtn) {
            submitBtn.textContent = 'Perbarui';
        }

        if (form) {
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
            form.classList.add('ring-2', 'ring-blue-400');
            setTimeout(() => form.classList.remove('ring-2', 'ring-blue-400'), 1400);
        }
    }

    // Membatalkan mode ubah dan mengembalikan formulir ke mode tambah role baru
    function cancelEditRoleMapping() {
        const hiddenId  = document.getElementById('assignRoleUserId');
        const editBar   = document.getElementById('editingRoleBar');
        const submitBtn = document.getElementById('assignRoleSubmitBtn');

        if (hiddenId)  hiddenId.value = '';
        if (editBar)   editBar.classList.add('hidden');
        if (submitBtn) submitBtn.textContent = 'Simpan';
    }

    // Menjalankan fungsi renderRolePaginationButtons untuk mendukung interaksi antarmuka
    function renderRolePaginationButtons(containerEl, currentPage, totalPages) {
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
                btn.onclick = () => applyRoleMapFilters(targetPage);
            }
            return btn;
        };

        containerEl.appendChild(makeBtn('Sebelumnya', currentPage - 1, currentPage <= 1, false));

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

        containerEl.appendChild(makeBtn('Berikutnya', currentPage + 1, currentPage >= totalPages, false));
    }

    // Menyaring baris data secara langsung berdasarkan pencarian atau filter
    function applyRoleMapFilters(page = 1) {
        const keyword  = (document.getElementById('roleMapSearch')?.value || '').trim().toLowerCase();
        const role     = document.getElementById('roleMapFilter')?.value || '';
        const satkerId = document.getElementById('unitMapFilter')?.value || '';
        const rawSize  = document.getElementById('roleMapPageSize')?.value || '10';
        const allRows  = Array.from(document.querySelectorAll('#roleMapTableBody .role-map-row'));
        const pageSize = rawSize === 'all' ? Math.max(1, allRows.length) : parseInt(rawSize, 10) || 10;

        const matched = allRows.filter((row) => {
            const matchText   = !keyword || (row.dataset.search || '').includes(keyword);
            const matchRole   = !role || row.dataset.role === role;
            const matchSatker = !satkerId || row.dataset.satker === satkerId;
            return matchText && matchRole && matchSatker;
        });

        const total = matched.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        const currentPage = Math.min(Math.max(1, page), totalPages);
        const startIdx = (currentPage - 1) * pageSize;
        const endIdx = startIdx + pageSize;

        const mobileCards = Array.from(document.querySelectorAll('#roleMapMobileList .role-map-mobile-card'));
        const mobileMap = new Map(mobileCards.map((c) => [c.dataset.roleMapIdx, c]));

        allRows.forEach((row) => row.classList.add('hidden'));
        mobileCards.forEach((c) => c.classList.add('hidden'));
        matched.slice(startIdx, endIdx).forEach((row) => {
            row.classList.remove('hidden');
            const mCard = mobileMap.get(row.dataset.roleMapIdx);
            if (mCard) mCard.classList.remove('hidden');
        });

        const isEmpty = allRows.length > 0 && total === 0;
        const emptyRow = document.getElementById('roleMapEmptyRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', !isEmpty);
        }
        const mobileEmpty = document.getElementById('roleMapMobileEmpty');
        if (mobileEmpty) {
            mobileEmpty.classList.toggle('hidden', !isEmpty);
        }

        const barEl = document.getElementById('roleMapPaginationBar');
        const rangeEl = document.getElementById('roleMapPageRange');
        if (barEl) {
            barEl.classList.toggle('hidden', total === 0);
        }
        if (rangeEl && total > 0) {
            rangeEl.textContent = `Menampilkan ${startIdx + 1}–${Math.min(endIdx, total)} dari ${total} penetapan role`;
        }

        renderRolePaginationButtons(
            document.getElementById('roleMapPageButtons'),
            currentPage,
            totalPages
        );
    }


    // Pengaturan blok sembunyikan dan tampilkan (hide/expand) tersimpan per halaman
    const MASTER_COLLAPSE_KEY = 'simontu_collapse_roles';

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
        const defaults = { roles_kpi: true, roles_list: true, roles_mapping: true, roles_assign_form: window.innerWidth >= 1024 };
        Object.keys(defaults).forEach((key) => {
            const expanded = typeof saved[key] === 'boolean' ? saved[key] : defaults[key];
            setMasterBlockState(key, expanded, false);
        });
    }

    initMasterBlocks();
    applyRoleMapFilters(1);
</script>
@endpush