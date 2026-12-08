@extends('layouts.app')

{{-- Menetapkan judul halaman pada header dan tab browser --}}
@section('page_title', 'Master Data — Hak Akses & Pemetaan Unit')

{{-- Memulai bagian konten utama --}}
@section('content')
@php
    // Menghitung ringkasan jumlah peran, pemetaan aktif, dan unit kerja
    $totalRoles     = $roles->count();
    $totalPemetaan  = $roleUsers->count();
    $totalSatker    = $satkers->count();
@endphp

<div class="space-y-6">
    {{-- Kartu ringkasan hak akses dan pemetaan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1">
            <div class="text-xs font-medium text-slate-500">Total Hak Akses</div>
            <div class="text-2xl font-extrabold text-slate-800 tabular-nums">{{ $totalRoles }}</div>
            <div class="text-[11px] text-slate-400">Jenis peran terdaftar di sistem</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1">
            <div class="text-xs font-medium text-slate-500">Pengguna Terpetakan</div>
            <div class="text-2xl font-extrabold text-blue-600 tabular-nums">{{ $totalPemetaan }}</div>
            <div class="text-[11px] text-slate-400">Relasi aktif pengguna dengan peran dan unit</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5 space-y-1">
            <div class="text-xs font-medium text-slate-500">Unit Kerja Tersedia</div>
            <div class="text-2xl font-extrabold text-emerald-600 tabular-nums">{{ $totalSatker }}</div>
            <div class="text-[11px] text-slate-400">Satuan kerja aktif untuk penugasan</div>
        </div>
    </div>

    {{-- Tata letak dua kolom: daftar role di kiri dan pemetaan role user di kanan --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kartu pengelolaan daftar hak akses (Role Manager) --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Daftar Hak Akses</h3>
                <p class="text-xs text-slate-400 mt-0.5">Tambahkan atau kelola jenis hak akses aplikasi.</p>
            </div>

            {{-- Formulir tambah hak akses baru --}}
            <form action="{{ route('mgmt.roles.store') }}" method="POST" class="flex items-center gap-2 text-xs">
                @csrf
                <input
                    type="text"
                    name="nama_role"
                    required
                    placeholder="Masukkan nama hak akses baru..."
                    class="flex-1 rounded-xl border border-slate-200 px-3.5 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
                >
                <button type="submit" class="px-4 py-2.5 rounded-xl btn-primary-grad text-white font-semibold shadow-sm shrink-0">
                    + Tambah
                </button>
            </form>

            {{-- Tabel daftar hak akses --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 px-3">Hak Akses</th>
                            <th class="py-3 px-3 text-center">Pengguna</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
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
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-3 px-3">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[11px] font-semibold {{ $roleBadge }}">
                                        {{ $r->nama_role }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center font-semibold text-slate-600 tabular-nums">{{ $jumlahPengguna }}</td>
                                <td class="py-3 px-3 text-right">
                                    <form action="{{ route('mgmt.roles.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus hak akses {{ $r->nama_role }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-400">Belum ada data hak akses.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kartu pemetaan pengguna, hak akses, dan unit kerja --}}
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-sm font-bold text-slate-800">Pemetaan Pengguna, Hak Akses &amp; Unit</h3>
                <p class="text-xs text-slate-400 mt-0.5">Atur peran dan unit kerja masing-masing akun pengguna.</p>
            </div>

            {{-- Formulir penetapan peran dan unit pengguna --}}
            <form action="{{ route('mgmt.role-users.assign') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end text-xs bg-slate-50/80 border border-slate-100 rounded-xl p-4">
                @csrf
                <div class="sm:col-span-4">
                    <label for="assignUser" class="block font-semibold text-slate-700 mb-1">Pengguna</label>
                    <select id="assignUser" name="user_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                        @foreach($users as $u)
                            <option value="{{ $u->id }}">{{ $u->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="assignRole" class="block font-semibold text-slate-700 mb-1">Hak Akses</label>
                    <select id="assignRole" name="role_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                        @foreach($roles as $r)
                            <option value="{{ $r->id }}">{{ $r->nama_role }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3">
                    <label for="assignSatker" class="block font-semibold text-slate-700 mb-1">Unit Kerja</label>
                    <select id="assignSatker" name="satker_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500">
                        @foreach($satkers as $s)
                            <option value="{{ $s->id }}">{{ $s->kode_satker }} — {{ $s->nama_satker }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="w-full py-2.5 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">
                        Simpan
                    </button>
                </div>
            </form>

            {{-- Pencarian dan filter daftar pemetaan --}}
            <div class="flex flex-wrap items-center justify-between gap-2">
                <input
                    id="roleMapSearch"
                    type="text"
                    oninput="filterRoleMapRows()"
                    placeholder="Cari nama pengguna atau unit..."
                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-56"
                >
                <select id="roleMapFilter" onchange="filterRoleMapRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500">
                    <option value="">Semua Hak Akses</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->nama_role }}">{{ $r->nama_role }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Tabel daftar pemetaan pengguna --}}
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                            <th class="py-3 px-3">Pengguna</th>
                            <th class="py-3 px-3">Hak Akses</th>
                            <th class="py-3 px-3">Unit Kerja</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="roleMapTableBody" class="divide-y divide-slate-100 text-xs">
                        @forelse($roleUsers as $ru)
                            @php
                                $namaUser   = $ru->user->nama ?? '-';
                                $namaRole   = $ru->role->nama_role ?? '-';
                                $kodeSatker = $ru->satker->kode_satker ?? '-';
                                $namaSatker = $ru->satker->nama_satker ?? '-';

                                $badgeClass = match($namaRole) {
                                    'Admin'   => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'Kepala'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Staff'   => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Pelapor' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default   => 'bg-slate-100 text-slate-700 border-slate-200',
                                };

                                $searchKey = mb_strtolower($namaUser . ' ' . $namaRole . ' ' . $kodeSatker . ' ' . $namaSatker);
                            @endphp
                            <tr class="role-map-row hover:bg-slate-50/80 transition" data-search="{{ $searchKey }}" data-role="{{ $namaRole }}">
                                <td class="py-3 px-3 font-semibold text-slate-800 whitespace-nowrap">{{ $namaUser }}</td>
                                <td class="py-3 px-3 whitespace-nowrap">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full border text-[10px] font-semibold {{ $badgeClass }}">
                                        {{ $namaRole }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="inline-block px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $kodeSatker }}</span>
                                    <span class="text-[11px] text-slate-500 ml-1">{{ $namaSatker }}</span>
                                </td>
                                <td class="py-3 px-3 text-right whitespace-nowrap">
                                    <form action="{{ route('mgmt.role-users.destroy', $ru) }}" method="POST" onsubmit="return confirm('Hapus pemetaan hak akses untuk {{ $namaUser }}?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-400">Belum ada data pemetaan pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- Skrip penyaringan tabel pemetaan hak akses --}}
@push('scripts')
<script>
    // Menyaring baris pemetaan berdasarkan kata kunci dan pilihan hak akses
    function filterRoleMapRows() {
        const keyword = (document.getElementById('roleMapSearch')?.value || '').trim().toLowerCase();
        const role    = document.getElementById('roleMapFilter')?.value || '';

        document.querySelectorAll('#roleMapTableBody .role-map-row').forEach((row) => {
            const matchText = !keyword || (row.dataset.search || '').includes(keyword);
            const matchRole = !role || row.dataset.role === role;
            row.classList.toggle('hidden', !(matchText && matchRole));
        });
    }
</script>
@endpush