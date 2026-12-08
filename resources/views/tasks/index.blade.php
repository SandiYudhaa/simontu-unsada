@extends('layouts.app')
@section('page_title', $user->isStaff() ? 'Tugas Saya' : 'Task Manager')

@section('content')
@if(!$user->isStaff() && $incomingTasks->count() > 0)
    {{-- Panel laporan masuk menunggu penugasan --}}
    <div class="bg-amber-50 border border-amber-200/90 rounded-2xl p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-amber-200 pb-3">
            <div class="flex items-center gap-2.5">
                <span class="px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold tabular-nums">{{ $incomingTasks->count() }} Masuk</span>
                <h3 class="text-sm font-bold text-amber-950">Laporan Masuk Menunggu Penugasan</h3>
            </div>
            <span class="text-xs font-medium text-amber-800">Tugaskan ke Staff unit Anda atau teruskan ke unit lain</span>
        </div>

        <div class="space-y-3">
            @foreach($incomingTasks as $inc)
                <form action="{{ route('tasks.assign', $inc) }}" method="POST" class="bg-white rounded-xl border border-amber-200/80 p-4 grid grid-cols-1 lg:grid-cols-12 gap-3 items-end shadow-sm">
                    @csrf
                    @method('PATCH')
                    <div class="lg:col-span-4 space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-[11px] font-bold text-blue-600">{{ $inc->kode_tiket ?? 'TKT-' . $inc->id }}</span>
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $inc->targetSatker->kode_satker ?? 'Unit' }}</span>
                        </div>
                        <div class="font-bold text-slate-800 text-xs leading-snug">{{ $inc->judul }}</div>
                        <div class="text-[11px] text-slate-500">{{ $inc->lokasi }} — {{ $inc->pelapor->nama ?? 'Pelapor' }} ({{ $inc->instansi_pelapor ?? 'Eksternal' }})</div>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit Tujuan</label>
                        <select name="target_satker_id" class="w-full rounded-xl border border-slate-200 px-2.5 py-2 bg-white text-xs font-medium outline-none focus:border-blue-500">
                            @foreach($satkers as $s)
                                <option value="{{ $s->id }}" {{ (int)$inc->target_satker_id === (int)$s->id ? 'selected' : '' }}>{{ $s->kode_satker }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tugaskan Staff</label>
                        <select name="pic_user_id" class="w-full rounded-xl border border-slate-200 px-2.5 py-2 bg-white text-xs font-medium outline-none focus:border-blue-500">
                            <option value="">Teruskan Unit Saja</option>
                            @foreach($picList as $p)
                                <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->satker_kode }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deadline</label>
                        <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+2 days')) }}" class="w-full rounded-xl border border-slate-200 px-2.5 py-2 text-xs outline-none focus:border-blue-500">
                    </div>

                    <div class="lg:col-span-1">
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Prioritas</label>
                        <select name="prioritas" class="w-full rounded-xl border border-slate-200 px-2 py-2 bg-white text-xs outline-none focus:border-blue-500">
                            <option value="Tinggi" {{ $inc->prioritas === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                            <option value="Sedang" {{ $inc->prioritas === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                            <option value="Rendah" {{ $inc->prioritas === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                        </select>
                    </div>

                    <div class="lg:col-span-1">
                        <button type="submit" class="w-full py-2 px-3 rounded-xl btn-primary-grad text-white font-semibold text-xs shadow-sm">Proses</button>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
@endif

@if(!$user->isStaff())
    {{-- Form tambah tugas baru --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-800">Tambah Tugas Baru</h3>
            <span class="text-xs text-slate-400">Lengkapi data penugasan karyawan</span>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Kategori *</label>
                <select name="jenis" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="Complain">Complain</option>
                    <option value="Instruksi Pimpinan">Instruksi Pimpinan</option>
                    <option value="Pemeliharaan Rutin">Pemeliharaan Rutin</option>
                    <option value="Pengembangan Sistem">Pengembangan Sistem</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label class="block font-semibold text-slate-700 mb-1.5">Tugas *</label>
                <input type="text" name="judul" required placeholder="Contoh: Perbaikan jaringan ruang dosen" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Lokasi *</label>
                <input type="text" name="lokasi" required placeholder="Contoh: R. Dosen FT" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">PIC Staff *</label>
                <select name="pic_user_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach($picList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->satker_kode }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Deadline *</label>
                <input type="date" name="deadline" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Prioritas &amp; Status</label>
                <div class="grid grid-cols-2 gap-2">
                    <select name="prioritas" class="rounded-xl border border-slate-200 px-2.5 py-2.5 bg-white outline-none focus:border-blue-500">
                        <option value="Tinggi">Tinggi</option>
                        <option value="Sedang" selected>Sedang</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                    <select name="status" class="rounded-xl border border-slate-200 px-2.5 py-2.5 bg-white outline-none focus:border-blue-500">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div class="lg:col-span-3">
                <input type="text" name="catatan" placeholder="Catatan instruksi tugas (opsional)..." class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div>
                <button type="submit" class="w-full py-2.5 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">+ Simpan Tugas</button>
            </div>
        </form>
    </div>
@endif

{{-- Daftar tugas dan filter --}}
<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <h3 class="text-sm font-bold text-slate-800">Daftar Penugasan</h3>
            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold tabular-nums">{{ $tasks->count() }} Tugas</span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <input
                id="taskSearchInput"
                type="text"
                oninput="filterTaskRows()"
                placeholder="Cari tugas, tiket, atau PIC..."
                class="rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-52"
            >
            <select id="taskStatusFilter" onchange="filterTaskRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500">
                <option value="">Semua Status</option>
                <option value="Menunggu Penugasan">Menunggu Penugasan</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Selesai">Selesai</option>
                <option value="Terlambat">Terlambat</option>
            </select>
            <a href="{{ route('tasks.export') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition">
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                    <th class="py-3 px-3">Tanggal</th>
                    <th class="py-3 px-3">Unit</th>
                    <th class="py-3 px-3">Tugas</th>
                    <th class="py-3 px-3">Lokasi</th>
                    <th class="py-3 px-3">PIC</th>
                    <th class="py-3 px-3">Deadline</th>
                    <th class="py-3 px-3 min-w-[175px]">Progres &amp; Status</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="taskTableBody" class="divide-y divide-slate-100 text-xs">
                @forelse($tasks as $t)
                    @php
                        $barColor = match($t->status) {
                            'Selesai'            => 'bg-emerald-500',
                            'Terlambat'          => 'bg-rose-500',
                            'In Progress'        => 'bg-blue-600',
                            'Menunggu Penugasan' => 'bg-amber-400',
                            default              => 'bg-slate-300',
                        };
                        $badgeClass = match($t->status) {
                            'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                            'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                            'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                            'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                            default              => 'bg-slate-100 text-slate-600 border-slate-200',
                        };
                        $searchBlob = mb_strtolower(
                            ($t->kode_tiket ?? '') . ' ' . $t->judul . ' ' . $t->lokasi . ' ' . ($t->pic->nama ?? '') . ' ' . ($t->targetSatker->kode_satker ?? '')
                        );
                    @endphp
                    <tr class="task-row hover:bg-slate-50/80 transition" data-search="{{ $searchBlob }}" data-status="{{ $t->status }}">
                        <td class="py-3.5 px-3 font-mono text-slate-600 tabular-nums whitespace-nowrap">{{ optional($t->tanggal)->format('d/m/Y') }}</td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">{{ $t->targetSatker->kode_satker ?? '-' }}</span>
                        </td>
                        <td class="py-3.5 px-3 max-w-xs">
                            <div class="font-semibold text-slate-800 leading-snug">
                                @if($t->kode_tiket)
                                    <span class="font-mono text-[10px] font-bold text-blue-600 mr-1">{{ $t->kode_tiket }}</span>
                                @endif
                                {{ $t->judul }}
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5 line-clamp-2">{{ $t->jenis }}{{ $t->catatan ? ' — ' . $t->catatan : '' }}</div>
                        </td>
                        <td class="py-3.5 px-3 text-slate-600">{{ $t->lokasi }}</td>
                        <td class="py-3.5 px-3 font-medium text-slate-700 whitespace-nowrap">{{ $t->pic->nama ?? 'Belum ditugaskan' }}</td>
                        <td class="py-3.5 px-3 font-mono text-slate-600 tabular-nums whitespace-nowrap">{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}</td>
                        <td class="py-3.5 px-3">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold {{ $badgeClass }}">{{ $t->status }}</span>
                                    <span class="font-bold text-slate-700 tabular-nums text-[11px]">{{ $t->progres }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $t->progres }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-1.5">
                                @if($t->status !== 'Menunggu Penugasan')
                                    <button
                                        type="button"
                                        onclick="openProgressModal(this)"
                                        data-action="{{ route('tasks.progress', $t) }}"
                                        data-judul="{{ $t->judul }}"
                                        data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                        data-pic="{{ $t->pic->nama ?? '-' }}"
                                        data-deadline="{{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}"
                                        data-progres="{{ $t->progres }}"
                                        data-catatan="{{ $t->catatan ?? '' }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition"
                                    >
                                        Update Progres
                                    </button>
                                @endif

                                @if(!$user->isStaff())
                                    <form action="{{ route('tasks.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini secara permanen?')" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-[11px] transition">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-400 text-xs">Belum ada data penugasan tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal pembaruan progres 4 tahap dengan tata letak ringkas dan responsif --}}
<div id="progressModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-xl max-h-[90vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        {{-- Header modal --}}
        <div class="hero-banner-grad px-5 py-3.5 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div class="font-display font-bold text-sm leading-tight">Perbarui Progres Tugas</div>
                <div id="pmSubtitle" class="text-[11px] text-blue-100 truncate mt-0.5">-</div>
            </div>
            <button type="button" onclick="closeProgressModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2 transition" aria-label="Tutup">&times;</button>
        </div>

        {{-- Formulir isi modal dengan area gulir otomatis jika layar kecil --}}
        <form id="progressModalForm" method="POST" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf
            @method('PATCH')
            <input type="hidden" name="checklist_submitted" value="1">

            <div class="p-5 space-y-4 overflow-y-auto flex-1">
                {{-- Ringkasan tugas terpilih --}}
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-3 space-y-0.5">
                    <div id="pmJudul" class="font-bold text-slate-800 text-[13px] leading-snug">-</div>
                    <div id="pmMeta" class="text-[11px] text-slate-500">-</div>
                </div>

                {{-- Pratinjau progres otomatis --}}
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="font-semibold text-slate-700">Estimasi Progres Otomatis</span>
                        <div class="flex items-center gap-2">
                            <span id="pmStatusBadge" class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600">Pending</span>
                            <span id="pmPercentText" class="font-bold text-blue-600 tabular-nums text-sm">0%</span>
                        </div>
                    </div>
                    <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                        <div id="pmBarFill" class="h-full rounded-full bg-blue-600 transition-all duration-200" style="width: 0%"></div>
                    </div>
                </div>

                {{-- Pilihan 4 tahapan pengerjaan dalam grid 2x2 --}}
                <div class="space-y-2">
                    <div class="font-semibold text-slate-700">Centang Tahapan Selesai (25% per tahap)</div>
                    @php
                        $stageLabels = [
                            1 => ['Tahap 1', 'Identifikasi dan analisis kendala'],
                            2 => ['Tahap 2', 'Penanganan dan pengerjaan teknis'],
                            3 => ['Tahap 3', 'Pengujian dan verifikasi hasil'],
                            4 => ['Tahap 4', 'Finalisasi dan penyelesaian tugas'],
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($stageLabels as $idx => [$kode, $ket])
                            <label class="flex items-start gap-2.5 p-3 rounded-xl border border-slate-200 hover:border-blue-300 hover:bg-blue-50/40 cursor-pointer transition">
                                <input
                                    type="checkbox"
                                    name="steps[]"
                                    value="{{ $idx }}"
                                    onchange="recalcProgressPreview()"
                                    class="pm-step-checkbox mt-0.5 w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500 shrink-0"
                                >
                                <div class="min-w-0">
                                    <div class="font-semibold text-slate-800">{{ $kode }} <span class="text-slate-400 font-normal">(+25%)</span></div>
                                    <div class="text-[11px] text-slate-500 leading-snug mt-0.5">{{ $ket }}</div>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                {{-- Catatan perkembangan tugas --}}
                <div>
                    <label for="pmCatatan" class="block font-semibold text-slate-700 mb-1">Catatan Progres (Opsional)</label>
                    <textarea id="pmCatatan" name="catatan" rows="2" placeholder="Tambahkan keterangan progres pengerjaan..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 resize-none"></textarea>
                </div>
            </div>

            {{-- Footer tombol aksi modal --}}
            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeProgressModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">Simpan Progres</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Filter baris tabel berdasarkan kata kunci dan status
    function filterTaskRows() {
        const keyword = (document.getElementById('taskSearchInput')?.value || '').trim().toLowerCase();
        const status  = document.getElementById('taskStatusFilter')?.value || '';

        document.querySelectorAll('#taskTableBody .task-row').forEach((row) => {
            const matchText   = !keyword || (row.dataset.search || '').includes(keyword);
            const matchStatus = !status || row.dataset.status === status;
            row.classList.toggle('hidden', !(matchText && matchStatus));
        });
    }

    // Membuka modal pembaruan progres sesuai tugas yang dipilih
    function openProgressModal(btn) {
        const modal = document.getElementById('progressModal');
        const form  = document.getElementById('progressModalForm');
        const progres = parseInt(btn.dataset.progres || '0', 10);
        const doneSteps = Math.floor(progres / 25);

        form.action = btn.dataset.action;
        document.getElementById('pmSubtitle').textContent = btn.dataset.tiket + ' — PIC: ' + btn.dataset.pic;
        document.getElementById('pmJudul').textContent    = btn.dataset.judul;
        document.getElementById('pmMeta').textContent     = 'PIC: ' + btn.dataset.pic + ' | Deadline: ' + btn.dataset.deadline;
        document.getElementById('pmCatatan').value        = btn.dataset.catatan || '';

        document.querySelectorAll('.pm-step-checkbox').forEach((cb) => {
            cb.checked = parseInt(cb.value, 10) <= doneSteps;
        });

        recalcProgressPreview();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    // Menutup modal pembaruan progres
    function closeProgressModal() {
        const modal = document.getElementById('progressModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    // Menghitung pratinjau persentase dan status otomatis di dalam modal
    function recalcProgressPreview() {
        const checked = document.querySelectorAll('.pm-step-checkbox:checked').length;
        const pct = Math.min(4, checked) * 25;
        const badge = document.getElementById('pmStatusBadge');
        const fill  = document.getElementById('pmBarFill');

        document.getElementById('pmPercentText').textContent = pct + '%';
        fill.style.width = pct + '%';

        if (pct === 100) {
            badge.textContent = 'Selesai';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700';
            fill.className = 'h-full rounded-full bg-emerald-500 transition-all duration-200';
        } else if (pct > 0) {
            badge.textContent = 'In Progress';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700';
            fill.className = 'h-full rounded-full bg-blue-600 transition-all duration-200';
        } else {
            badge.textContent = 'Pending';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600';
            fill.className = 'h-full rounded-full bg-slate-300 transition-all duration-200';
        }
    }

    // Menutup modal saat area luar diklik atau tombol Esc ditekan
    document.getElementById('progressModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'progressModal') closeProgressModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProgressModal();
    });
</script>
@endpush