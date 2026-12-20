@extends('layouts.app')
@section('page_title', $user->isStaff() ? 'Tugas Saya' : 'Task Manager')
@section('content')
<div class="space-y-5 pb-20 sm:pb-8">
@if(!$user->isStaff() && $incomingTasks->count() > 0)
    <div id="panel-laporan-masuk" class="bg-amber-50 border border-amber-200/90 rounded-2xl p-4 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-amber-200 pb-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[11px] font-bold tabular-nums whitespace-nowrap shrink-0">{{ $incomingTasks->count() }} Masuk</span>
                <h3 class="text-sm font-bold text-amber-950 leading-snug">Laporan Masuk Menunggu Penugasan</h3>
            </div>
            <span class="text-xs font-medium text-amber-800">Tugaskan ke Staff atau teruskan ke unit terkait</span>
        </div>

        <div class="space-y-3.5">
            @foreach($incomingTasks as $inc)
                <form action="{{ route('tasks.assign', $inc) }}" method="POST" class="bg-white rounded-xl border border-amber-200/80 p-4 sm:p-5 space-y-4 shadow-sm">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div class="space-y-1.5 min-w-0">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="font-mono text-[11px] font-bold text-blue-600">{{ $inc->kode_tiket ?? 'TKT-' . $inc->id }}</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-bold">{{ $inc->targetSatker->kode_satker ?? 'Unit' }}</span>
                                @if($inc->sub_kategori)
                                    <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 text-[10px] font-semibold">{{ $inc->sub_kategori }}</span>
                                @endif
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold {{ $inc->dibaca_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $inc->dibaca_at ? 'Sudah Dibaca' : 'Belum Dibaca' }}
                                </span>
                            </div>

                            <div class="font-bold text-slate-800 text-sm leading-snug break-words">{{ $inc->judul }}</div>

                            @if($inc->deskripsi)
                                <div class="text-xs text-slate-600 leading-relaxed break-words">{{ $inc->deskripsi }}</div>
                            @endif

                            <div class="text-[11px] text-slate-500 break-words">
                                Lokasi: <span class="font-medium text-slate-700">{{ $inc->lokasi }}</span>
                                &bull; Pelapor: <span class="font-medium text-slate-700">{{ $inc->pelapor->nama ?? 'Pelapor' }}</span> ({{ $inc->instansi_pelapor ?? 'Eksternal' }})
                            </div>
                        </div>

                        @if($inc->foto_keluhan_url)
                            <div class="shrink-0">
                                <a href="{{ $inc->foto_keluhan_url }}" target="_blank" rel="noopener" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 px-3 py-2 sm:py-1.5 rounded-xl sm:rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-semibold transition">
                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span>Lihat Foto</span>
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="pt-3.5 border-t border-slate-100 space-y-3.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
                            <div class="lg:col-span-2 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Unit Tujuan</label>
                                <select name="target_satker_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white text-xs font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    @foreach($satkers as $s)
                                        <option value="{{ $s->id }}" {{ (int)$inc->target_satker_id === (int)$s->id ? 'selected' : '' }}>{{ $s->kode_satker }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-4 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Tugaskan Staff</label>
                                <select name="pic_user_id" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white text-xs font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">Teruskan ke Unit Saja</option>
                                    @foreach($picList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->satker_kode }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-3 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Deadline</label>
                                <input type="date" name="deadline" value="{{ now('Asia/Jakarta')->addDays(2)->toDateString() }}" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                            </div>

                            <div class="lg:col-span-3 min-w-0">
                                <label class="block text-[11px] font-semibold text-slate-600 mb-1">Prioritas</label>
                                <select name="prioritas" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white text-xs font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="Tinggi" {{ $inc->prioritas === 'Tinggi' ? 'selected' : '' }}>Tinggi</option>
                                    <option value="Sedang" {{ $inc->prioritas === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="Rendah" {{ $inc->prioritas === 'Rendah' ? 'selected' : '' }}>Rendah</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-2.5 pt-3 border-t border-slate-100">
                            <p class="text-[11px] text-slate-400 text-center sm:text-left">Pastikan unit tujuan, staff, dan deadline sudah sesuai sebelum memproses.</p>
                            <button type="submit" class="w-full sm:w-auto sm:min-w-[140px] py-2.5 px-5 rounded-xl btn-primary-grad text-white font-semibold text-xs shadow-sm shrink-0">Proses</button>
                        </div>
                    </div>
                </form>
            @endforeach
        </div>
    </div>
@endif

@if(!$user->isStaff())
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-sm font-bold text-slate-800">Tambah Tugas Baru</h3>
        </div>

        <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs">
            @csrf
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Tanggal *</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Kategori *</label>
                <select name="jenis" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="Complain">Complain</option>
                    <option value="Instruksi Pimpinan">Instruksi Pimpinan</option>
                    <option value="Pemeliharaan Rutin">Pemeliharaan Rutin</option>
                    <option value="Pengembangan Sistem">Pengembangan Sistem</option>
                </select>
            </div>
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Topik / Jenis Keluhan</label>
                <select name="sub_kategori" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Pilih Topik --</option>
                    @foreach($subKategoriList as $sk)
                        <option value="{{ $sk }}">{{ $sk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Lokasi *</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: R. Dosen FT Lt. 2" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Judul Tugas *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Perbaikan jaringan ruang dosen" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">PIC Staff *</label>
                <select name="pic_user_id" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach($picList as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->satker_kode }})</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Deadline *</label>
                <input type="date" name="deadline" value="{{ old('deadline', now('Asia/Jakarta')->addDays(2)->toDateString()) }}" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Uraian Detail Tugas / Instruksi</label>
                <textarea name="deskripsi" rows="2" placeholder="Jelaskan detail kendala atau instruksi..." class="w-full rounded-xl border border-slate-200 px-3 py-2.5 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="sm:col-span-2 lg:col-span-2 min-w-0">
                <label class="block font-semibold text-slate-700 mb-1.5">Prioritas &amp; Status Awal</label>
                <div class="grid grid-cols-2 gap-2.5">
                    <select name="prioritas" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="Tinggi">Tinggi</option>
                        <option value="Sedang" selected>Sedang</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                    <select name="status" class="w-full rounded-xl border border-slate-200 px-3 py-2.5 bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                    </select>
                </div>
            </div>
            <div class="sm:col-span-2 lg:col-span-4 space-y-2">
                <label for="taskFotoAwalInput" class="block font-semibold text-slate-700">Foto Kondisi Awal <span class="font-normal text-slate-400">(Opsional &bull; JPG, PNG, WEBP maks. 2 MB)</span></label>
                <input
                    id="taskFotoAwalInput"
                    type="file"
                    name="foto_keluhan"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="handleTaskFotoAwalChange(this)"
                    class="hidden"
                >
                <div
                    id="taskFotoAwalDropzone"
                    onclick="document.getElementById('taskFotoAwalInput').click()"
                    ondragover="handleTaskDzOver(event, 'taskFotoAwalDropzone')"
                    ondragleave="handleTaskDzLeave(event, 'taskFotoAwalDropzone')"
                    ondrop="handleTaskDzDrop(event, 'taskFotoAwalDropzone', 'taskFotoAwalInput', handleTaskFotoAwalChange)"
                    class="group rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 bg-slate-50/60 hover:bg-blue-50/30 p-3.5 sm:p-4 transition cursor-pointer"
                >
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 border border-blue-100 flex items-center justify-center shrink-0 group-hover:bg-blue-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-700 text-xs">Pilih foto kondisi awal atau tarik file ke sini</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Foto tersimpan otomatis saat tugas disimpan.</div>
                            </div>
                        </div>
                        <span class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-blue-700 font-semibold text-xs group-hover:border-blue-300 group-hover:bg-blue-50 transition shrink-0">Pilih Foto</span>
                    </div>
                </div>
                <div id="taskFotoAwalPreviewCard" class="hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3.5">
                    <div class="flex flex-col sm:flex-row sm:items-center gap-3.5">
                        <button type="button" onclick="openTaskLightbox(document.getElementById('taskFotoAwalPreview').src)" class="relative w-full sm:w-24 h-40 sm:h-24 rounded-xl border border-slate-200 bg-white overflow-hidden shrink-0">
                            <img id="taskFotoAwalPreview" src="" alt="Pratinjau foto awal" class="w-full h-full object-contain p-1">
                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/70 text-white text-[10px] font-medium">Perbesar</span>
                        </button>
                        <div class="flex-1 min-w-0 space-y-1">
                            <div class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Foto siap dilampirkan
                            </div>
                            <div id="taskFotoAwalName" class="font-semibold text-slate-800 text-xs truncate">-</div>
                            <div id="taskFotoAwalMeta" class="text-[11px] text-slate-500">-</div>
                        </div>
                        <div class="flex items-center gap-2 sm:flex-col sm:items-stretch sm:w-28 shrink-0">
                            <button type="button" onclick="document.getElementById('taskFotoAwalInput').click()" class="flex-1 sm:flex-none px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-blue-700 border border-slate-200 hover:border-blue-300 font-semibold text-[11px] transition text-center">Ganti Foto</button>
                            <button type="button" onclick="clearTaskFotoAwal()" class="flex-1 sm:flex-none px-3 py-1.5 rounded-xl bg-white hover:bg-rose-50 text-rose-600 border border-slate-200 hover:border-rose-200 font-semibold text-[11px] transition text-center">Hapus</button>
                        </div>
                    </div>
                </div>
                <div id="taskFotoAwalError" class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-700"></div>
            </div>
            <div class="sm:col-span-2 lg:col-span-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-between gap-3 border-t border-slate-100 pt-4 mt-1">
                <p class="text-[11px] text-slate-400 text-center sm:text-left">Pastikan PIC dan deadline sudah sesuai sebelum menyimpan tugas.</p>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl btn-primary-grad text-white font-semibold shadow-sm shrink-0">+ Simpan Tugas</button>
            </div>
        </form>
    </div>
@endif

<div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-4 sm:p-6 space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <h3 class="text-sm font-bold text-slate-800">Daftar Penugasan</h3>
            <span id="taskCountBadge" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold tabular-nums">{{ $tasks->count() }} Tugas</span>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-2 w-full lg:w-auto">
            <div class="relative w-full sm:w-56">
                <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3"/>
                </svg>
                <input
                    id="taskSearchInput"
                    type="text"
                    oninput="filterTaskRows()"
                    placeholder="Cari tugas, tiket, atau PIC..."
                    class="rounded-xl border border-slate-200 pl-8 pr-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-full transition"
                >
            </div>
            <select id="taskStatusFilter" onchange="filterTaskRows()" class="rounded-xl border border-slate-200 px-3 py-2 bg-white text-xs font-medium text-slate-700 outline-none focus:border-blue-500 w-full sm:w-auto">
                <option value="">Semua Status</option>
                <option value="Menunggu Penugasan">Menunggu Penugasan</option>
                <option value="Pending">Pending</option>
                <option value="In Progress">In Progress</option>
                <option value="Selesai">Selesai</option>
                <option value="Terlambat">Terlambat</option>
            </select>
            <a id="taskExportCsvBtn" data-base-url="{{ route('tasks.export') }}" href="{{ route('tasks.export') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition w-full sm:w-auto shrink-0">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <div id="taskMobileList" class="md:hidden space-y-3">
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
                    ($t->kode_tiket ?? ('TKT-' . $t->id)) . ' ' . $t->judul . ' ' . ($t->sub_kategori ?? '') . ' ' . $t->lokasi . ' ' . ($t->pic->nama ?? '') . ' ' . ($t->targetSatker->kode_satker ?? '')
                );
                $ringkasanTugas = $t->deskripsi ?: $t->catatan;
            @endphp
            <div class="task-card rounded-2xl border border-slate-200/80 bg-white p-3.5 space-y-3 shadow-sm" data-search="{{ $searchBlob }}" data-status="{{ $t->status }}">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-1.5 min-w-0">
                        <span class="font-mono text-[11px] font-bold text-blue-600">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $t->targetSatker->kode_satker ?? '-' }}</span>
                        @if($t->foto_keluhan_url)
                            <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-semibold">Foto Awal</span>
                        @endif
                        @if($t->foto_selesai_url)
                            <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Bukti Selesai</span>
                        @endif
                    </div>
                    <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $badgeClass }}">{{ $t->status }}</span>
                </div>

                <div class="space-y-1">
                    <div class="font-bold text-slate-800 text-[13px] leading-snug break-words">{{ $t->judul }}</div>
                    <div class="text-[11px] font-medium text-slate-500 leading-snug whitespace-normal break-words">
                        {{ $t->jenis }}@if($t->sub_kategori) &bull; {{ $t->sub_kategori }}@endif
                    </div>
                    @if($ringkasanTugas)
                        <div class="text-[11px] text-slate-400 leading-relaxed line-clamp-2 break-words">{{ $ringkasanTugas }}</div>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2.5 rounded-xl bg-slate-50/90 border border-slate-100 p-2.5 text-[11px]">
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Lokasi</div>
                        <div class="font-medium text-slate-700 mt-0.5 break-words">{{ $t->lokasi }}</div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">PIC</div>
                        <div class="mt-0.5 break-words">
                            @if($t->pic)
                                <span class="font-medium text-slate-700">{{ $t->pic->nama }}</span>
                            @else
                                <span class="text-slate-400 italic">Belum ditugaskan</span>
                            @endif
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Tanggal</div>
                        <div class="font-mono text-slate-600 tabular-nums mt-0.5">{{ optional($t->tanggal)->format('d/m/Y') }}</div>
                    </div>
                    <div class="min-w-0">
                        <div class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">Batas Waktu</div>
                        <div class="font-mono tabular-nums mt-0.5 {{ $t->status === 'Terlambat' ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                            {{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}
                        </div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-medium text-slate-500">Progres Pengerjaan</span>
                        <span class="font-bold text-slate-700 tabular-nums">{{ $t->progres }}%</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $t->progres }}%"></div>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2.5 border-t border-slate-100">
                    <button
                        type="button"
                        onclick="openTaskDetailModal(this)"
                        data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                        data-judul="{{ $t->judul }}"
                        data-kategori="{{ $t->jenis }}{{ $t->sub_kategori ? ' • ' . $t->sub_kategori : '' }}"
                        data-unit="{{ $t->targetSatker->kode_satker ?? '-' }}"
                        data-lokasi="{{ $t->lokasi }}"
                        data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                        data-pic="{{ $t->pic->nama ?? 'Belum ditugaskan' }}"
                        data-status="{{ $t->status }} ({{ $t->progres }}%)"
                        data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                        data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                        data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                        data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                        class="flex-1 py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs text-center transition"
                    >
                        Detail
                    </button>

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
                            data-deskripsi="{{ $t->deskripsi ?: '' }}"
                            data-catatan="{{ $t->catatan ?? '' }}"
                            data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                            data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                            class="flex-1 py-2 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-xs text-center transition"
                        >
                            Progres
                        </button>
                    @endif

                    @if(!$user->isStaff())
                        <form action="{{ route('tasks.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus tugas ini secara permanen?')" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-semibold text-xs text-center transition">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-10 text-center text-slate-400 text-xs">Belum ada data penugasan tercatat.</div>
        @endforelse
        <div id="taskFilterEmptyMobile" class="hidden py-10 text-center text-slate-400 text-xs">Tidak ada tugas yang sesuai pencarian atau filter.</div>
    </div>

    <div class="hidden md:block overflow-x-auto">
        <div class="inline-block min-w-full align-middle">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-[11px] uppercase tracking-wider font-bold text-slate-400">
                        <th class="py-3 pr-3 min-w-[260px]">Tugas &amp; Keluhan</th>
                        <th class="py-3 px-3">Lokasi</th>
                        <th class="py-3 px-3 whitespace-nowrap">PIC</th>
                        <th class="py-3 px-3 whitespace-nowrap">Jadwal</th>
                        <th class="py-3 px-3 w-[195px]">Progres &amp; Status</th>
                        <th class="py-3 pl-3 text-right whitespace-nowrap w-[1%]">Aksi</th>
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
                                ($t->kode_tiket ?? ('TKT-' . $t->id)) . ' ' . $t->judul . ' ' . ($t->sub_kategori ?? '') . ' ' . $t->lokasi . ' ' . ($t->pic->nama ?? '') . ' ' . ($t->targetSatker->kode_satker ?? '')
                            );
                            $ringkasanTugas = $t->deskripsi ?: $t->catatan;
                        @endphp
                        <tr class="task-row hover:bg-slate-50/80 transition align-top" data-search="{{ $searchBlob }}" data-status="{{ $t->status }}">
                            <td class="py-3.5 pr-3">
                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                    <span class="font-mono text-[10px] font-bold text-blue-600">{{ $t->kode_tiket ?? 'TKT-' . $t->id }}</span>
                                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold text-[10px]">{{ $t->targetSatker->kode_satker ?? '-' }}</span>
                                    @if($t->foto_keluhan_url)
                                        <span class="px-1.5 py-0.5 rounded bg-blue-50 text-blue-700 text-[10px] font-semibold">Foto Awal</span>
                                    @endif
                                    @if($t->foto_selesai_url)
                                        <span class="px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-semibold">Bukti Selesai</span>
                                    @endif
                                </div>
                                <div class="font-semibold text-slate-800 leading-snug break-words">{{ $t->judul }}</div>
                                <div class="text-[11px] font-medium text-slate-500 mt-1 leading-snug whitespace-normal break-words">
                                    {{ $t->jenis }}@if($t->sub_kategori) &bull; {{ $t->sub_kategori }}@endif
                                </div>
                                @if($ringkasanTugas)
                                    <div class="text-[11px] text-slate-400 mt-0.5 leading-relaxed line-clamp-2 break-words" title="{{ $ringkasanTugas }}">
                                        {{ $ringkasanTugas }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 text-slate-600 max-w-[180px]">
                                <div class="whitespace-normal break-words leading-snug">{{ $t->lokasi }}</div>
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                @if($t->pic)
                                    <span class="font-medium text-slate-700">{{ $t->pic->nama }}</span>
                                @else
                                    <span class="text-slate-400 italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <div class="font-mono text-[11px] text-slate-600 tabular-nums">{{ optional($t->tanggal)->format('d/m/Y') }}</div>
                                <div class="font-mono text-[11px] tabular-nums mt-0.5 {{ $t->status === 'Terlambat' ? 'text-rose-600 font-semibold' : 'text-slate-400' }}">
                                    Batas: {{ $t->deadline ? $t->deadline->format('d/m/Y') : '-' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-3">
                                <div class="space-y-1.5 min-w-[175px]">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="px-2 py-0.5 rounded-full border text-[10px] font-semibold whitespace-nowrap {{ $badgeClass }}">{{ $t->status }}</span>
                                        <span class="font-bold text-slate-700 tabular-nums text-[11px] shrink-0">{{ $t->progres }}%</span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full rounded-full transition-all duration-300 {{ $barColor }}" style="width: {{ $t->progres }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        onclick="openTaskDetailModal(this)"
                                        data-tiket="{{ $t->kode_tiket ?? 'TKT-' . $t->id }}"
                                        data-judul="{{ $t->judul }}"
                                        data-kategori="{{ $t->jenis }}{{ $t->sub_kategori ? ' • ' . $t->sub_kategori : '' }}"
                                        data-unit="{{ $t->targetSatker->kode_satker ?? '-' }}"
                                        data-lokasi="{{ $t->lokasi }}"
                                        data-pelapor="{{ $t->pelapor->nama ?? 'Internal' }}{{ $t->instansi_pelapor ? ' (' . $t->instansi_pelapor . ')' : '' }}"
                                        data-pic="{{ $t->pic->nama ?? 'Belum ditugaskan' }}"
                                        data-status="{{ $t->status }} ({{ $t->progres }}%)"
                                        data-deskripsi="{{ $t->deskripsi ?: 'Tidak ada uraian keluhan tambahan.' }}"
                                        data-catatan="{{ $t->catatan ?: 'Belum ada catatan penanganan.' }}"
                                        data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                                        data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                                        class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-[11px] transition"
                                    >
                                        Detail
                                    </button>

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
                                            data-deskripsi="{{ $t->deskripsi ?: '' }}"
                                            data-catatan="{{ $t->catatan ?? '' }}"
                                            data-foto-keluhan="{{ $t->foto_keluhan_url ?? '' }}"
                                            data-foto-selesai="{{ $t->foto_selesai_url ?? '' }}"
                                            class="px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition"
                                        >
                                            Progres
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
                            <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Belum ada data penugasan tercatat.</td>
                        </tr>
                    @endforelse
                    <tr id="taskFilterEmptyRow" class="hidden">
                        <td colspan="6" class="py-10 text-center text-slate-400 text-xs">Tidak ada tugas yang sesuai pencarian atau filter.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<div id="taskDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-5 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="tdTiket" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm truncate">Detail Penugasan &amp; Bukti Foto</div>
            </div>
            <button type="button" onclick="closeTaskDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2">&times;</button>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto text-xs flex-1">
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-1">
                <div id="tdJudul" class="font-bold text-slate-800 text-sm break-words">-</div>
                <div id="tdKategori" class="text-[11px] text-slate-500 break-words">-</div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit &amp; Lokasi</div>
                    <div id="tdLokasi" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Pelapor / Sumber</div>
                    <div id="tdPelapor" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Penanggung Jawab (PIC)</div>
                    <div id="tdPic" class="font-semibold text-slate-700 mt-1 break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status &amp; Progres</div>
                    <div id="tdStatus" class="font-semibold text-blue-700 mt-1">-</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Uraian Keluhan / Instruksi Awal</div>
                    <div id="tdDeskripsi" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Hasil Penanganan</div>
                    <div id="tdCatatan" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line break-words">-</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200/80 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-slate-500">Foto Kondisi Awal (Before)</div>
                    <div id="tdFotoKeluhanBox" class="text-slate-400 italic text-[11px]">Tidak ada foto kondisi awal.</div>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/30 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-emerald-700">Foto Bukti Selesai (After)</div>
                    <div id="tdFotoSelesaiBox" class="text-slate-400 italic text-[11px]">Belum ada foto bukti penyelesaian.</div>
                </div>
            </div>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
            <button type="button" onclick="closeTaskDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold text-xs">Tutup</button>
        </div>
    </div>
</div>

<div id="progressModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-sm p-4">
    <div class="bg-white w-full max-w-xl max-h-[92vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-5 py-3.5 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div class="font-display font-bold text-sm leading-tight">Perbarui Progres Tugas</div>
                <div id="pmSubtitle" class="text-[11px] text-blue-100 truncate mt-0.5">-</div>
            </div>
            <button type="button" onclick="closeProgressModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2 transition" aria-label="Tutup">&times;</button>
        </div>

        <form id="progressModalForm" method="POST" enctype="multipart/form-data" class="flex flex-col flex-1 min-h-0 text-xs">
            @csrf
            @method('PATCH')
            <input type="hidden" name="checklist_submitted" value="1">

            <div class="p-5 space-y-4 overflow-y-auto flex-1">
                <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-4 py-3 space-y-1">
                    <div id="pmJudul" class="font-bold text-slate-800 text-[13px] leading-snug break-words">-</div>
                    <div id="pmMeta" class="text-[11px] text-slate-500">-</div>
                    <div id="pmDeskripsiBox" class="hidden pt-1.5 mt-1.5 border-t border-slate-200/70 text-[11px] text-slate-600 break-words"></div>
                    <div id="pmFotoAwalLink" class="hidden pt-1"></div>
                </div>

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

                <div id="pmEvidenceWrap" class="rounded-xl border border-slate-200 p-3.5 space-y-2.5 bg-slate-50/50">
                    <div class="flex items-center justify-between gap-2">
                        <label for="pmFotoSelesai" class="font-semibold text-slate-700">
                            Foto Bukti Penyelesaian <span id="pmFotoReqBadge" class="text-[10px] font-normal text-slate-400">(Wajib saat 100% Selesai)</span>
                        </label>
                    </div>
                    <input
                        id="pmFotoSelesai"
                        type="file"
                        name="foto_selesai"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="previewProgressPhoto(this)"
                        class="hidden"
                    >
                    <div id="pmExistingFotoInfo" class="hidden text-[11px] text-emerald-700 font-medium"></div>
                    <div
                        id="pmFotoDropzone"
                        onclick="document.getElementById('pmFotoSelesai').click()"
                        class="group rounded-xl border-2 border-dashed border-slate-200 hover:border-emerald-400 bg-white hover:bg-emerald-50/30 p-3 transition cursor-pointer flex items-center justify-between gap-3"
                    >
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-slate-700 text-xs">Pilih foto bukti penyelesaian</div>
                                <div class="text-[10px] text-slate-400">JPG, PNG, WEBP maks. 2 MB</div>
                            </div>
                        </div>
                        <span class="px-3 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-semibold text-[11px] shrink-0">Pilih Foto</span>
                    </div>
                    <div id="pmNewFotoPreviewWrap" class="hidden rounded-xl border border-slate-200 bg-white p-3">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                            <button type="button" onclick="openTaskLightbox(document.getElementById('pmNewFotoPreview').src)" class="relative w-full sm:w-20 h-32 sm:h-20 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden shrink-0">
                                <img id="pmNewFotoPreview" src="" alt="Pratinjau foto selesai" class="w-full h-full object-contain p-1">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-slate-900/70 text-white text-[9px]">Perbesar</span>
                            </button>
                            <div class="flex-1 min-w-0 space-y-1">
                                <div class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-semibold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Siap disimpan
                                </div>
                                <div id="pmNewFotoName" class="font-semibold text-slate-800 text-xs truncate">-</div>
                                <div id="pmNewFotoMeta" class="text-[10px] text-slate-500">-</div>
                            </div>
                            <div class="flex items-center gap-2 sm:flex-col sm:items-stretch sm:w-24 shrink-0">
                                <button type="button" onclick="document.getElementById('pmFotoSelesai').click()" class="flex-1 sm:flex-none px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-blue-50 text-blue-700 border border-slate-200 font-semibold text-[11px] text-center">Ganti</button>
                                <button type="button" onclick="clearProgressPhoto()" class="flex-1 sm:flex-none px-2.5 py-1.5 rounded-lg bg-slate-50 hover:bg-rose-50 text-rose-600 border border-slate-200 font-semibold text-[11px] text-center">Hapus</button>
                            </div>
                        </div>
                    </div>
                    <div id="pmFotoError" class="hidden rounded-lg bg-rose-50 border border-rose-200 px-3 py-2 text-[11px] font-medium text-rose-700"></div>
                </div>

                <div>
                    <label for="pmCatatan" class="block font-semibold text-slate-700 mb-1">
                        Catatan Hasil Penanganan <span id="pmCatatanReqBadge" class="text-[10px] font-normal text-slate-400">(Wajib saat 100% Selesai)</span>
                    </label>
                    <textarea id="pmCatatan" name="catatan" rows="2" placeholder="Jelaskan tindakan perbaikan yang sudah dilakukan..." class="w-full rounded-xl border border-slate-200 px-3 py-2 text-xs outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 resize-none"></textarea>
                </div>
            </div>

            <div class="px-5 py-3.5 bg-slate-50/80 border-t border-slate-100 flex items-center justify-end gap-2 shrink-0">
                <button type="button" onclick="closeProgressModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-primary-grad text-white font-semibold shadow-sm">Simpan Progres</button>
            </div>
        </form>
    </div>
</div>

<div id="taskImageLightbox" class="fixed inset-0 z-[70] hidden items-center justify-center bg-slate-900/80 backdrop-blur-sm p-4" onclick="closeTaskLightbox()">
    <div class="relative max-w-3xl w-full flex flex-col items-center" onclick="event.stopPropagation()">
        <button type="button" onclick="closeTaskLightbox()" class="self-end mb-2 px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold transition">Tutup &times;</button>
        <img id="taskLightboxImg" src="" alt="Pratinjau gambar penuh" class="max-h-[80vh] w-auto max-w-full rounded-2xl bg-white p-1.5 shadow-2xl object-contain">
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentHasExistingFinishPhoto = false;

    function filterTaskRows() {
        const keyword = (document.getElementById('taskSearchInput')?.value || '').toLowerCase().trim();
        const status  = document.getElementById('taskStatusFilter')?.value || '';
        const rows    = document.querySelectorAll('#taskTableBody .task-row');
        const cards   = document.querySelectorAll('#taskMobileList .task-card');
        let visible   = 0;

        rows.forEach((row) => {
            const matchText   = !keyword || (row.dataset.search || '').includes(keyword);
            const matchStatus = !status || (row.dataset.status || '') === status;
            const show        = matchText && matchStatus;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        cards.forEach((card) => {
            const matchText   = !keyword || (card.dataset.search || '').includes(keyword);
            const matchStatus = !status || (card.dataset.status || '') === status;
            card.style.display = (matchText && matchStatus) ? '' : 'none';
        });

        const totalCount = rows.length || cards.length;
        const badge = document.getElementById('taskCountBadge');
        if (badge) {
            badge.textContent = (keyword || status)
                ? `${visible} dari ${totalCount} Tugas`
                : `${totalCount} Tugas`;
        }

        const emptyRow = document.getElementById('taskFilterEmptyRow');
        if (emptyRow) {
            emptyRow.classList.toggle('hidden', totalCount === 0 || visible > 0);
        }

        const emptyMobile = document.getElementById('taskFilterEmptyMobile');
        if (emptyMobile) {
            emptyMobile.classList.toggle('hidden', totalCount === 0 || visible > 0);
        }

        const exportBtn = document.getElementById('taskExportCsvBtn');
        if (exportBtn) {
            const baseUrl = exportBtn.dataset.baseUrl || exportBtn.getAttribute('href');
            const params = new URLSearchParams();
            if (keyword) params.set('search', keyword);
            if (status) params.set('status', status);
            const qs = params.toString();
            exportBtn.href = qs ? `${baseUrl}?${qs}` : baseUrl;
        }
    }

    function renderDetailPhoto(containerId, url, emptyText) {
        const box = document.getElementById(containerId);
        if (!box) return;
        if (url) {
            box.innerHTML = `<a href="${url}" target="_blank" rel="noopener" class="block group">
                <img src="${url}" alt="Bukti foto" class="w-full h-40 object-cover rounded-lg border border-slate-200 group-hover:opacity-90 transition">
                <span class="block text-[10px] text-blue-600 font-semibold mt-1.5 group-hover:underline">Perbesar gambar</span>
            </a>`;
        } else {
            box.innerHTML = `<span class="text-slate-400 italic text-[11px]">${emptyText}</span>`;
        }
    }

    function openTaskDetailModal(btn) {
        document.getElementById('tdTiket').textContent     = btn.dataset.tiket || '-';
        document.getElementById('tdJudul').textContent     = btn.dataset.judul || '-';
        document.getElementById('tdKategori').textContent  = btn.dataset.kategori || '-';
        document.getElementById('tdLokasi').textContent    = (btn.dataset.unit || '-') + ' — ' + (btn.dataset.lokasi || '-');
        document.getElementById('tdPelapor').textContent   = btn.dataset.pelapor || '-';
        document.getElementById('tdPic').textContent       = btn.dataset.pic || '-';
        document.getElementById('tdStatus').textContent    = btn.dataset.status || '-';
        document.getElementById('tdDeskripsi').textContent = btn.dataset.deskripsi || '-';
        document.getElementById('tdCatatan').textContent   = btn.dataset.catatan || '-';

        renderDetailPhoto('tdFotoKeluhanBox', btn.dataset.fotoKeluhan, 'Tidak ada foto kondisi awal.');
        renderDetailPhoto('tdFotoSelesaiBox', btn.dataset.fotoSelesai, 'Belum ada foto bukti penyelesaian.');

        const modal = document.getElementById('taskDetailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeTaskDetailModal() {
        const modal = document.getElementById('taskDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    const TASK_ALLOWED_IMG = ['image/jpeg', 'image/png', 'image/webp'];
    const TASK_MAX_IMG_BYTES = 2 * 1024 * 1024;

    function formatTaskBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function validateTaskImage(file) {
        if (!file) return null;
        if (!TASK_ALLOWED_IMG.includes(file.type)) return 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.';
        if (file.size > TASK_MAX_IMG_BYTES) return 'Ukuran foto melebihi 2 MB. Pilih file lebih kecil.';
        return null;
    }

    function openTaskLightbox(src) {
        if (!src) return;
        const box = document.getElementById('taskImageLightbox');
        const img = document.getElementById('taskLightboxImg');
        if (img) img.src = src;
        box?.classList.remove('hidden');
        box?.classList.add('flex');
    }

    function closeTaskLightbox() {
        const box = document.getElementById('taskImageLightbox');
        box?.classList.add('hidden');
        box?.classList.remove('flex');
    }

    function handleTaskDzOver(e, dzId) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.add('border-blue-500', 'bg-blue-50/60');
    }

    function handleTaskDzLeave(e, dzId) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.remove('border-blue-500', 'bg-blue-50/60');
    }

    function handleTaskDzDrop(e, dzId, inputId, handler) {
        e.preventDefault();
        document.getElementById(dzId)?.classList.remove('border-blue-500', 'bg-blue-50/60');
        const files = e.dataTransfer?.files;
        const input = document.getElementById(inputId);
        if (files && files.length > 0 && input) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            input.files = dt.files;
            handler(input);
        }
    }

    function handleTaskFotoAwalChange(input) {
        const file = input.files?.[0];
        const dz = document.getElementById('taskFotoAwalDropzone');
        const card = document.getElementById('taskFotoAwalPreviewCard');
        const img = document.getElementById('taskFotoAwalPreview');
        const nameEl = document.getElementById('taskFotoAwalName');
        const metaEl = document.getElementById('taskFotoAwalMeta');
        const errEl = document.getElementById('taskFotoAwalError');
        errEl?.classList.add('hidden');
        if (!file) {
            card?.classList.add('hidden');
            dz?.classList.remove('hidden');
            return;
        }
        const err = validateTaskImage(file);
        if (err) {
            input.value = '';
            card?.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            if (img) img.src = e.target.result;
            if (nameEl) nameEl.textContent = file.name;
            if (metaEl) metaEl.textContent = formatTaskBytes(file.size) + ' • ' + file.type.replace('image/', '').toUpperCase();
            dz?.classList.add('hidden');
            card?.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function clearTaskFotoAwal() {
        const input = document.getElementById('taskFotoAwalInput');
        if (input) input.value = '';
        document.getElementById('taskFotoAwalPreviewCard')?.classList.add('hidden');
        document.getElementById('taskFotoAwalDropzone')?.classList.remove('hidden');
        document.getElementById('taskFotoAwalError')?.classList.add('hidden');
    }

    function previewProgressPhoto(input) {
        const file = input.files?.[0];
        const dz   = document.getElementById('pmFotoDropzone');
        const wrap = document.getElementById('pmNewFotoPreviewWrap');
        const img  = document.getElementById('pmNewFotoPreview');
        const nameEl = document.getElementById('pmNewFotoName');
        const metaEl = document.getElementById('pmNewFotoMeta');
        const errEl  = document.getElementById('pmFotoError');
        errEl?.classList.add('hidden');
        if (!file || !wrap || !img) {
            wrap?.classList.add('hidden');
            dz?.classList.remove('hidden');
            return;
        }
        const err = validateTaskImage(file);
        if (err) {
            input.value = '';
            wrap.classList.add('hidden');
            dz?.classList.remove('hidden');
            if (errEl) { errEl.textContent = err; errEl.classList.remove('hidden'); }
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            img.src = e.target.result;
            if (nameEl) nameEl.textContent = file.name;
            if (metaEl) metaEl.textContent = formatTaskBytes(file.size) + ' • ' + file.type.replace('image/', '').toUpperCase();
            dz?.classList.add('hidden');
            wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function clearProgressPhoto() {
        const input = document.getElementById('pmFotoSelesai');
        if (input) input.value = '';
        document.getElementById('pmNewFotoPreviewWrap')?.classList.add('hidden');
        document.getElementById('pmFotoDropzone')?.classList.remove('hidden');
        document.getElementById('pmFotoError')?.classList.add('hidden');
    }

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

        const deskBox = document.getElementById('pmDeskripsiBox');
        if (btn.dataset.deskripsi) {
            deskBox.textContent = 'Keluhan/Instruksi: ' + btn.dataset.deskripsi;
            deskBox.classList.remove('hidden');
        } else {
            deskBox.classList.add('hidden');
        }

        const fotoAwalLink = document.getElementById('pmFotoAwalLink');
        if (btn.dataset.fotoKeluhan) {
            fotoAwalLink.innerHTML = `<a href="${btn.dataset.fotoKeluhan}" target="_blank" rel="noopener" class="text-[11px] font-semibold text-blue-600 hover:underline">Lihat Foto Kondisi Awal</a>`;
            fotoAwalLink.classList.remove('hidden');
        } else {
            fotoAwalLink.classList.add('hidden');
        }

        const existingInfo = document.getElementById('pmExistingFotoInfo');
        currentHasExistingFinishPhoto = Boolean(btn.dataset.fotoSelesai);
        if (currentHasExistingFinishPhoto) {
            existingInfo.innerHTML = `Foto bukti selesai sudah tersimpan (<a href="${btn.dataset.fotoSelesai}" target="_blank" rel="noopener" class="underline">lihat foto</a>). Upload lagi jika ingin mengganti.`;
            existingInfo.classList.remove('hidden');
        } else {
            existingInfo.classList.add('hidden');
        }

        clearProgressPhoto();

        document.querySelectorAll('.pm-step-checkbox').forEach((cb) => {
            cb.checked = parseInt(cb.value, 10) <= doneSteps;
        });

        recalcProgressPreview();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProgressModal() {
        const modal = document.getElementById('progressModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function recalcProgressPreview() {
        const checked = document.querySelectorAll('.pm-step-checkbox:checked').length;
        const pct = Math.min(4, checked) * 25;
        const badge = document.getElementById('pmStatusBadge');
        const fill  = document.getElementById('pmBarFill');
        const fotoInput = document.getElementById('pmFotoSelesai');
        const fotoBadge = document.getElementById('pmFotoReqBadge');
        const catInput  = document.getElementById('pmCatatan');
        const catBadge  = document.getElementById('pmCatatanReqBadge');
        const wrap      = document.getElementById('pmEvidenceWrap');

        document.getElementById('pmPercentText').textContent = pct + '%';
        fill.style.width = pct + '%';

        if (pct === 100) {
            badge.textContent = 'Selesai';
            badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700';
            fill.className = 'h-full rounded-full bg-emerald-500 transition-all duration-200';
            fotoInput.required = !currentHasExistingFinishPhoto;
            catInput.required  = true;
            fotoBadge.textContent = currentHasExistingFinishPhoto ? '(Sudah ada — opsional ganti)' : '* Wajib diisi untuk 100%';
            fotoBadge.className = 'text-[10px] font-bold text-emerald-700';
            catBadge.textContent = '* Wajib diisi untuk 100%';
            catBadge.className = 'text-[10px] font-bold text-emerald-700';
            wrap.className = 'rounded-xl border border-emerald-300 p-3.5 space-y-2 bg-emerald-50/40';
        } else {
            fotoInput.required = false;
            catInput.required  = false;
            fotoBadge.textContent = '(Wajib saat 100% Selesai)';
            fotoBadge.className = 'text-[10px] font-normal text-slate-400';
            catBadge.textContent = '(Wajib saat 100% Selesai)';
            catBadge.className = 'text-[10px] font-normal text-slate-400';
            wrap.className = 'rounded-xl border border-slate-200 p-3.5 space-y-2 bg-slate-50/50';

            if (pct > 0) {
                badge.textContent = 'In Progress';
                badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-blue-50 text-blue-700';
                fill.className = 'h-full rounded-full bg-blue-600 transition-all duration-200';
            } else {
                badge.textContent = 'Pending';
                badge.className = 'px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-600';
                fill.className = 'h-full rounded-full bg-slate-300 transition-all duration-200';
            }
        }
    }

    document.getElementById('progressModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'progressModal') closeProgressModal();
    });
    document.getElementById('taskDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'taskDetailModal') closeTaskDetailModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProgressModal();
            closeTaskDetailModal();
            closeTaskLightbox();
        }
    });
</script>
@endpush