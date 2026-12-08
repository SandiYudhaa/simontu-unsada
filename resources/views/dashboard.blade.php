{{-- Menggunakan template layout utama SIMONTU UNSADA --}}
@extends('layouts.app')

{{-- Menetapkan judul halaman Dashboard --}}
@section('page_title', 'Dashboard')

{{-- Memulai bagian konten utama Dashboard --}}
@section('content')
@php
    // Pemetaan nama hari dan bulan dalam bahasa Indonesia
    $hariMap      = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulanMap     = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tanggalIndo  = $hariMap[(int) date('w')] . ', ' . date('d') . ' ' . $bulanMap[(int) date('n')] . ' ' . date('Y');
    $incomingList = $incomingTasks ?? collect();
@endphp

{{-- Banner sambutan pengguna dan tombol pintasan utama --}}
<div class="hero-banner-grad rounded-2xl p-6 sm:p-7 text-white shadow-sm relative overflow-hidden">
    <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        {{-- Informasi tanggal dan sapaan pengguna aktif --}}
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-semibold tracking-wide text-blue-50">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-300"></span>
                {{ $tanggalIndo }}
            </span>
            <h2 class="font-display text-2xl sm:text-[26px] font-extrabold tracking-tight leading-snug">
                Selamat datang, {{ $user->nama }}
            </h2>
            <p class="text-[13px] text-blue-100/90">
                Pantau progres pekerjaan dan ketepatan waktu tim secara ringkas hari ini.
            </p>
        </div>

        {{-- Kelompok tombol aksi cepat pada banner --}}
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            {{-- Tombol menuju halaman Task Manager atau Tugas Saya --}}
            <a href="{{ route('tasks.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-blue-700 hover:bg-blue-50 font-semibold text-xs shadow-sm hover:shadow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                <span>{{ $user->isStaff() ? 'Lihat Tugas Saya' : 'Kelola Tugas' }}</span>
            </a>

            {{-- Tombol menuju halaman Monitoring Kinerja --}}
            <a href="{{ route('monitoring.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-semibold text-xs backdrop-blur-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span>Monitoring Kinerja</span>
            </a>

            {{-- Tombol pintasan unduh data CSV --}}
            <a href="{{ route('tasks.export') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500/25 hover:bg-emerald-500/40 text-white border border-emerald-300/35 font-semibold text-xs backdrop-blur-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>
</div>

{{-- Panel pemberitahuan laporan masuk khusus Admin dan Kepala Unit --}}
@if(!$user->isStaff() && $incomingList->count() > 0)
<div class="bg-amber-50/90 border border-amber-200 rounded-2xl p-5 flex flex-wrap items-center justify-between gap-4">
    <div class="space-y-1">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold tabular-nums">{{ $incomingList->count() }} Baru</span>
            <h3 class="text-sm font-bold text-amber-950">Laporan Masuk Menunggu Penugasan</h3>
        </div>
        <p class="text-xs text-amber-800/90">
            @foreach($incomingList->take(2) as $inc)
                <span class="font-semibold">{{ $inc->kode_tiket ?? 'TKT-' . $inc->id }}</span> ({{ $inc->targetSatker->kode_satker ?? 'Unit' }}): {{ $inc->judul }}@if(!$loop->last); @endif
            @endforeach
        </p>
    </div>

    {{-- Tombol tindak lanjut penugasan laporan masuk --}}
    <a href="{{ route('tasks.index') }}" class="group inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold text-xs shadow-sm transition shrink-0">
        <span>Tugaskan Sekarang</span>
        <svg class="w-4 h-4 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
    </a>
</div>
@endif

{{-- Empat kartu ringkasan KPI yang terhubung ke halaman terkait --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    {{-- Kartu KPI total seluruh penugasan --}}
    <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/70 hover:border-blue-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-500">Total Tugas</span>
            <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
        </div>
        <div class="font-display text-3xl font-extrabold text-slate-800 mt-3 tabular-nums">{{ $totalTask }}</div>
        <div class="flex items-center justify-between mt-1">
            <p class="text-[11px] text-slate-400">Seluruh penugasan tercatat</p>
            <span class="text-[11px] font-semibold text-blue-600 opacity-0 group-hover:opacity-100 transition">Lihat &rarr;</span>
        </div>
    </a>

    {{-- Kartu KPI jumlah tugas selesai --}}
    <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/70 hover:border-emerald-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-500">Tugas Selesai</span>
            <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <div class="font-display text-3xl font-extrabold text-emerald-600 mt-3 tabular-nums">{{ $doneTask }}</div>
        <div class="flex items-center justify-between mt-1">
            <p class="text-[11px] text-slate-400">Sudah tuntas 100%</p>
            <span class="text-[11px] font-semibold text-emerald-600 opacity-0 group-hover:opacity-100 transition">Lihat &rarr;</span>
        </div>
    </a>

    {{-- Kartu KPI jumlah tugas aktif dalam pengerjaan --}}
    <a href="{{ route('tasks.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/70 hover:border-indigo-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-500">Sedang Diproses</span>
            <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="font-display text-3xl font-extrabold text-indigo-600 mt-3 tabular-nums">{{ $progTask }}</div>
        <div class="flex items-center justify-between mt-1">
            <p class="text-[11px] text-slate-400">Aktif dalam pengerjaan</p>
            <span class="text-[11px] font-semibold text-indigo-600 opacity-0 group-hover:opacity-100 transition">Lihat &rarr;</span>
        </div>
    </a>

    {{-- Kartu KPI persentase ketepatan waktu --}}
    <a href="{{ route('monitoring.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/70 hover:border-amber-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition block">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-500">Ketepatan Waktu</span>
            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
        </div>
        <div class="font-display text-3xl font-extrabold text-slate-800 mt-3 tabular-nums">{{ $onTimePct }}%</div>
        <div class="w-full bg-slate-100 h-1.5 rounded-full mt-2 overflow-hidden">
            <div class="bg-blue-600 h-full rounded-full transition-all duration-300" style="width: {{ $onTimePct }}%"></div>
        </div>
    </a>
</div>

{{-- Kartu tabel daftar penugasan terkini --}}
<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm overflow-hidden">
    {{-- Header tabel dengan filter status cepat dan tombol buka Task Manager --}}
    <div class="px-6 py-4 flex flex-wrap items-center justify-between gap-3 border-b border-slate-100">
        <div>
            <h3 class="text-[15px] font-bold text-slate-800">Daftar Penugasan Terkini</h3>
            <p class="text-xs text-slate-400 mt-0.5">Klik baris penugasan untuk melihat ringkasan detail</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            {{-- Tombol penyaring status penugasan terkini --}}
            <div class="inline-flex items-center rounded-xl bg-slate-100 p-1 text-[11px] font-semibold">
                <button type="button" onclick="filterRecentTasks('', this)" class="dash-filter-btn px-2.5 py-1 rounded-lg bg-white text-blue-700 shadow-sm transition">Semua</button>
                <button type="button" onclick="filterRecentTasks('Pending', this)" class="dash-filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-800 transition">Pending</button>
                <button type="button" onclick="filterRecentTasks('In Progress', this)" class="dash-filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-800 transition">In Progress</button>
                <button type="button" onclick="filterRecentTasks('Selesai', this)" class="dash-filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-800 transition">Selesai</button>
            </div>

            {{-- Tombol interaktif menuju halaman Task Manager --}}
            <a href="{{ route('tasks.index') }}" class="group inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 hover:border-blue-600 font-semibold text-xs shadow-sm transition">
                <span>Buka Task Manager</span>
                <svg class="w-3.5 h-3.5 transition-transform group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>
    </div>

    {{-- Tabel data penugasan terbaru --}}
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                    <th class="py-3.5 px-5">Tanggal</th>
                    <th class="py-3.5 px-4">Unit</th>
                    <th class="py-3.5 px-4">Tugas</th>
                    <th class="py-3.5 px-4">Lokasi</th>
                    <th class="py-3.5 px-4">PIC</th>
                    <th class="py-3.5 px-4">Progres</th>
                    <th class="py-3.5 px-4 text-right">Status</th>
                    <th class="py-3.5 px-5 text-right">Detail</th>
                </tr>
            </thead>
            <tbody id="recentTaskBody" class="divide-y divide-slate-100 text-[13px]">
                @forelse($recentTasks as $t)
                    @php
                        // Menentukan kode unit, gaya warna badge status, dan warna progress bar
                        $unitKode = $t->targetSatker->kode_satker ?? $t->pic?->satker_kode ?? '-';
                        $badgeClass = match($t->status) {
                            'Selesai'            => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70',
                            'Terlambat'          => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/70',
                            'In Progress'        => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70',
                            'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70',
                            default              => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200/70',
                        };
                        $barColor = $t->status === 'Selesai' ? 'bg-emerald-500' : ($t->status === 'Terlambat' ? 'bg-rose-500' : 'bg-blue-600');
                    @endphp
                    <tr
                        class="recent-task-row hover:bg-blue-50/40 cursor-pointer transition"
                        data-status="{{ $t->status }}"
                        data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                        data-judul="{{ $t->judul }}"
                        data-kategori="{{ $t->jenis ?? '-' }}"
                        data-unit="{{ $unitKode }}"
                        data-lokasi="{{ $t->lokasi }}"
                        data-pic="{{ $t->pic->nama ?? 'Belum ditugaskan' }}"
                        data-tanggal="{{ optional($t->tanggal)->format('d/m/Y') ?? '-' }}"
                        data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                        data-progres="{{ $t->progres }}"
                        data-catatan="{{ $t->catatan ?: 'Tidak ada catatan tambahan.' }}"
                        onclick="openTaskDetailModal(this)"
                    >
                        <td class="py-3.5 px-5 text-slate-500 tabular-nums whitespace-nowrap">{{ optional($t->tanggal)->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <span class="inline-block px-2.5 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">{{ $unitKode }}</span>
                        </td>
                        <td class="py-3.5 px-4 font-semibold text-slate-800">{{ $t->judul }}</td>
                        <td class="py-3.5 px-4 text-slate-500">{{ $t->lokasi }}</td>
                        <td class="py-3.5 px-4 text-slate-700 font-medium whitespace-nowrap">{{ $t->pic->nama ?? 'Belum ditugaskan' }}</td>
                        <td class="py-3.5 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2.5">
                                <div class="w-16 bg-slate-100 h-1.5 rounded-full overflow-hidden">
                                    <div class="{{ $barColor }} h-full rounded-full" style="width: {{ $t->progres }}%"></div>
                                </div>
                                <span class="text-xs font-semibold text-slate-700 tabular-nums">{{ $t->progres }}%</span>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="py-3.5 px-5 text-right whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-blue-100 text-slate-600 hover:text-blue-700 text-[11px] font-semibold transition">
                                Lihat
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400 text-sm">Belum ada penugasan tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal pratinjau ringkasan detail penugasan --}}
<div id="dashTaskDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
        {{-- Header modal detail tugas --}}
        <div class="hero-banner-grad px-5 py-4 text-white flex items-center justify-between gap-3">
            <div class="min-w-0">
                <div id="dtKode" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm leading-tight truncate">Ringkasan Detail Penugasan</div>
            </div>
            <button type="button" onclick="closeTaskDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2 transition" aria-label="Tutup">&times;</button>
        </div>

        {{-- Isi informasi detail tugas --}}
        <div class="p-5 space-y-4 text-xs">
            <div class="rounded-xl bg-slate-50 border border-slate-200/70 p-4 space-y-1">
                <div id="dtJudul" class="font-bold text-slate-800 text-sm leading-snug">-</div>
                <div id="dtKategori" class="text-[11px] text-slate-500">-</div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit &amp; Lokasi</div>
                    <div id="dtLokasi" class="font-semibold text-slate-700 mt-1">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Penanggung Jawab (PIC)</div>
                    <div id="dtPic" class="font-semibold text-slate-700 mt-1">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Tanggal / Tenggat</div>
                    <div id="dtTanggal" class="font-semibold text-slate-700 mt-1 tabular-nums">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status &amp; Progres</div>
                    <div id="dtStatus" class="font-semibold text-blue-700 mt-1">-</div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-100 p-3">
                <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Tugas</div>
                <div id="dtCatatan" class="text-slate-600 mt-1 leading-relaxed">-</div>
            </div>
        </div>

        {{-- Footer tombol aksi modal --}}
        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2 text-xs">
            <button type="button" onclick="closeTaskDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold transition">Tutup</button>
            <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">Kelola di Task Manager &rarr;</a>
        </div>
    </div>
</div>
@endsection

{{-- Skrip penyaringan status dan modal pratinjau penugasan --}}
@push('scripts')
<script>
    // Menyaring baris penugasan terkini berdasarkan status yang dipilih
    function filterRecentTasks(status, tombolAktif) {
        document.querySelectorAll('.dash-filter-btn').forEach((btn) => {
            btn.className = 'dash-filter-btn px-2.5 py-1 rounded-lg text-slate-600 hover:text-slate-800 transition';
        });
        if (tombolAktif) {
            tombolAktif.className = 'dash-filter-btn px-2.5 py-1 rounded-lg bg-white text-blue-700 shadow-sm transition';
        }

        document.querySelectorAll('#recentTaskBody .recent-task-row').forEach((row) => {
            row.classList.toggle('hidden', status !== '' && row.dataset.status !== status);
        });
    }

    // Membuka modal detail penugasan dengan data dari baris terpilih
    function openTaskDetailModal(row) {
        const modal = document.getElementById('dashTaskDetailModal');
        document.getElementById('dtKode').textContent     = row.dataset.tiket || '-';
        document.getElementById('dtJudul').textContent    = row.dataset.judul || '-';
        document.getElementById('dtKategori').textContent = 'Kategori: ' + (row.dataset.kategori || '-');
        document.getElementById('dtLokasi').textContent   = (row.dataset.unit || '-') + ' — ' + (row.dataset.lokasi || '-');
        document.getElementById('dtPic').textContent      = row.dataset.pic || '-';
        document.getElementById('dtTanggal').textContent  = (row.dataset.tanggal || '-') + ' s.d. ' + (row.dataset.deadline || '-');
        document.getElementById('dtStatus').textContent   = (row.dataset.status || '-') + ' (' + (row.dataset.progres || '0') + '%)';
        document.getElementById('dtCatatan').textContent  = row.dataset.catatan || '-';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup modal detail penugasan
    function closeTaskDetailModal() {
        const modal = document.getElementById('dashTaskDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Menutup modal saat area luar kotak diklik atau tombol Esc ditekan
    document.getElementById('dashTaskDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'dashTaskDetailModal') closeTaskDetailModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeTaskDetailModal();
    });
</script>
@endpush