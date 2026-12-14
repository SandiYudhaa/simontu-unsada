@extends('layouts.app')
@section('page_title', 'Laporan Saya')

@section('content')
<div class="space-y-6">
    {{-- Ringkasan KPI Pelapor --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Laporan</span>
            <div class="font-display text-2xl font-extrabold text-slate-800 mt-1 tabular-nums">{{ $reports->count() }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Seluruh tiket yang pernah dikirim</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Sedang Diproses</span>
            <div class="font-display text-2xl font-extrabold text-blue-600 mt-1 tabular-nums">{{ $reports->where('status', '!=', 'Selesai')->count() }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Menunggu penugasan / dalam pengerjaan</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Selesai Ditangani</span>
            <div class="font-display text-2xl font-extrabold text-emerald-600 mt-1 tabular-nums">{{ $reports->where('status', 'Selesai')->count() }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Tuntas beserta foto bukti penanganan</div>
        </div>
    </div>

    {{-- Form Pengaduan / Pelaporan Terstruktur + Upload Foto Bukti --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Buat Laporan / Pengaduan Baru</h3>
                <p class="text-xs text-slate-400 mt-0.5">Jelaskan kendala secara spesifik dan lampirkan foto kondisi awal agar cepat ditangani</p>
            </div>
        </div>

        <form action="{{ route('pelapor.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Unit Kerja Tujuan *</label>
                <select name="target_satker_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    @foreach($satkers as $s)
                        <option value="{{ $s->id }}" @selected(old('target_satker_id') == $s->id)>{{ $s->kode_satker }} — {{ $s->nama_satker }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Kategori Layanan *</label>
                <select name="jenis" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="Complain" @selected(old('jenis') === 'Complain')>Complain / Pengaduan Kendala</option>
                    <option value="Pemeliharaan Rutin" @selected(old('jenis') === 'Pemeliharaan Rutin')>Pemeliharaan Rutin</option>
                    <option value="Pengembangan Sistem" @selected(old('jenis') === 'Pengembangan Sistem')>Pengembangan Sistem</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Topik / Jenis Keluhan *</label>
                <select name="sub_kategori" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium bg-white outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                    <option value="">-- Pilih Jenis Keluhan --</option>
                    @foreach($subKategoriList as $sk)
                        <option value="{{ $sk }}" @selected(old('sub_kategori') === $sk)>{{ $sk }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Lokasi Spesifik (Gedung / Lantai / Ruang) *</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Gedung FT Lt. 2 Ruang Lab Jaringan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Judul Singkat Laporan *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Wi-Fi Lab Jaringan tidak terhubung ke internet" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">Asal Instansi / Fakultas / Bagian</label>
                <input type="text" name="instansi_pelapor" value="{{ old('instansi_pelapor') }}" placeholder="Contoh: Fakultas Teknik / Prodi Teknologi Informasi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div class="md:col-span-2">
                <label class="block font-semibold text-slate-700 mb-1.5">Uraian Detail Keluhan (Min. 15 karakter) *</label>
                <textarea name="deskripsi" rows="3" required minlength="15" placeholder="Jelaskan kronologi kendala, perangkat/fasilitas yang bermasalah, dan dampaknya secara jelas..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 font-medium outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="md:col-span-2">
                <label class="block font-semibold text-slate-700 mb-1.5">Upload Foto Bukti Kendala (JPG/PNG/WEBP, maks. 2 MB)</label>
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <input
                        id="pelaporFotoInput"
                        type="file"
                        name="foto_keluhan"
                        accept="image/jpeg,image/png,image/webp"
                        onchange="previewImageFile(this, 'pelaporFotoPreview', 'pelaporFotoPreviewWrap')"
                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-200 rounded-xl p-1.5 bg-slate-50/50"
                    >
                </div>
                <div id="pelaporFotoPreviewWrap" class="hidden mt-3">
                    <img id="pelaporFotoPreview" src="" alt="Pratinjau foto keluhan" class="h-36 rounded-xl border border-slate-200 object-cover shadow-sm">
                </div>
            </div>

            <div class="md:col-span-2 flex justify-end pt-1">
                <button type="submit" class="px-6 py-2.5 rounded-xl btn-primary-grad text-white font-semibold text-xs shadow-sm">Kirim Laporan</button>
            </div>
        </form>
    </div>

    {{-- Tabel Riwayat Laporan & Tindak Lanjut --}}
    <div class="bg-white rounded-2xl border border-slate-200/70 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-800">Status Laporan &amp; Bukti Penanganan</h3>
                <p class="text-xs text-slate-400 mt-0.5">Klik tombol Detail untuk melihat foto kondisi awal dan bukti selesai ditangani</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] tracking-wider border-y border-slate-200">
                        <th class="py-3 px-3">Kode Tiket</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Unit Tujuan</th>
                        <th class="py-3 px-3">Laporan &amp; Lokasi</th>
                        <th class="py-3 px-3">PIC Ditugaskan</th>
                        <th class="py-3 px-3">Progres</th>
                        <th class="py-3 px-3">Status</th>
                        <th class="py-3 px-3 text-right">Bukti &amp; Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                        @php
                            $badgeClass = match($r->status) {
                                'Selesai'            => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'Terlambat'          => 'bg-rose-50 text-rose-700 border-rose-200',
                                'In Progress'        => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Menunggu Penugasan' => 'bg-amber-50 text-amber-700 border-amber-200',
                                default              => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 px-3 font-mono font-bold text-blue-600 whitespace-nowrap">{{ $r->kode_tiket ?? 'TKT-' . $r->id }}</td>
                            <td class="py-3.5 px-3 tabular-nums whitespace-nowrap text-slate-600">{{ optional($r->tanggal)->format('d/m/Y') }}</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold text-[11px]">{{ $r->targetSatker->kode_satker ?? '-' }}</span>
                            </td>
                            <td class="py-3.5 px-3 max-w-xs">
                                <div class="font-semibold text-slate-800">{{ $r->judul }}</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $r->sub_kategori ?: $r->jenis }} — {{ $r->lokasi }}
                                </div>
                            </td>
                            <td class="py-3.5 px-3 text-slate-700 whitespace-nowrap">{{ $r->pic->nama ?? 'Menunggu penugasan' }}</td>
                            <td class="py-3.5 px-3 font-bold text-blue-600 tabular-nums whitespace-nowrap">{{ $r->progres }}%</td>
                            <td class="py-3.5 px-3 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-semibold {{ $badgeClass }}">{{ $r->status }}</span>
                            </td>
                            <td class="py-3.5 px-3 text-right whitespace-nowrap">
                                <button
                                    type="button"
                                    onclick="openPelaporDetailModal(this)"
                                    data-tiket="{{ $r->kode_tiket ?? 'TKT-' . $r->id }}"
                                    data-judul="{{ $r->judul }}"
                                    data-kategori="{{ $r->jenis }}{{ $r->sub_kategori ? ' • ' . $r->sub_kategori : '' }}"
                                    data-unit="{{ $r->targetSatker->kode_satker ?? '-' }}"
                                    data-lokasi="{{ $r->lokasi }}"
                                    data-pic="{{ $r->pic->nama ?? 'Menunggu penugasan' }}"
                                    data-status="{{ $r->status }} ({{ $r->progres }}%)"
                                    data-deskripsi="{{ $r->deskripsi ?: ($r->catatan ?: '-') }}"
                                    data-catatan="{{ $r->catatan ?: 'Belum ada catatan penanganan dari petugas.' }}"
                                    data-foto-keluhan="{{ $r->foto_keluhan_url ?? '' }}"
                                    data-foto-selesai="{{ $r->foto_selesai_url ?? '' }}"
                                    class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-semibold text-[11px] transition"
                                >
                                    Detail &amp; Bukti
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-10 text-center text-slate-400">Belum ada laporan dikirim.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Detail Laporan & Perbandingan Foto Sebelum vs Sesudah --}}
<div id="pelaporDetailModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-slate-900/55 backdrop-blur-[2px] p-4">
    <div class="bg-white w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <div class="hero-banner-grad px-5 py-4 text-white flex items-center justify-between gap-3 shrink-0">
            <div class="min-w-0">
                <div id="pdTiket" class="text-[11px] font-mono text-blue-100">-</div>
                <div class="font-display font-bold text-sm truncate">Detail Laporan &amp; Bukti Penanganan</div>
            </div>
            <button type="button" onclick="closePelaporDetailModal()" class="p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/15 text-lg leading-none px-2">&times;</button>
        </div>

        <div class="p-5 space-y-4 overflow-y-auto text-xs flex-1">
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 space-y-1">
                <div id="pdJudul" class="font-bold text-slate-800 text-sm">-</div>
                <div id="pdKategori" class="text-[11px] text-slate-500">-</div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Unit &amp; Lokasi</div>
                    <div id="pdLokasi" class="font-semibold text-slate-700 mt-1">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Petugas (PIC)</div>
                    <div id="pdPic" class="font-semibold text-slate-700 mt-1">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Status &amp; Progres</div>
                    <div id="pdStatus" class="font-semibold text-blue-700 mt-1">-</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Uraian Keluhan Awal</div>
                    <div id="pdDeskripsi" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line">-</div>
                </div>
                <div class="rounded-xl border border-slate-100 p-3">
                    <div class="text-[10px] font-bold uppercase text-slate-400">Catatan Hasil Penanganan</div>
                    <div id="pdCatatan" class="text-slate-600 mt-1 leading-relaxed whitespace-pre-line">-</div>
                </div>
            </div>

            {{-- Foto Sebelum vs Sesudah --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="rounded-xl border border-slate-200/80 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-slate-500">Foto Kondisi Awal (Before)</div>
                    <div id="pdFotoKeluhanBox" class="text-slate-400 italic text-[11px]">Tidak ada lampiran foto awal.</div>
                </div>
                <div class="rounded-xl border border-emerald-200/80 bg-emerald-50/30 p-3 space-y-2">
                    <div class="text-[10px] font-bold uppercase text-emerald-700">Foto Bukti Selesai (After)</div>
                    <div id="pdFotoSelesaiBox" class="text-slate-400 italic text-[11px]">Belum ada foto bukti penyelesaian.</div>
                </div>
            </div>
        </div>

        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-100 flex justify-end shrink-0">
            <button type="button" onclick="closePelaporDetailModal()" class="px-4 py-2 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-100 font-semibold text-xs">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImageFile(input, imgId, wrapId) {
        const file = input.files?.[0];
        const img = document.getElementById(imgId);
        const wrap = document.getElementById(wrapId);
        if (!file || !img || !wrap) {
            wrap?.classList.add('hidden');
            return;
        }
        const reader = new FileReader();
        reader.onload = (e) => {
            img.src = e.target.result;
            wrap.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    function renderEvidencePhoto(containerId, url, emptyText) {
        const box = document.getElementById(containerId);
        if (!box) return;
        if (url) {
            box.innerHTML = `<a href="${url}" target="_blank" rel="noopener" class="block group">
                <img src="${url}" alt="Bukti foto" class="w-full h-40 object-cover rounded-lg border border-slate-200 group-hover:opacity-90 transition">
                <span class="block text-[10px] text-blue-600 font-semibold mt-1.5 group-hover:underline">Klik gambar untuk perbesar &rarr;</span>
            </a>`;
        } else {
            box.innerHTML = `<span class="text-slate-400 italic text-[11px]">${emptyText}</span>`;
        }
    }

    function openPelaporDetailModal(btn) {
        document.getElementById('pdTiket').textContent     = btn.dataset.tiket || '-';
        document.getElementById('pdJudul').textContent     = btn.dataset.judul || '-';
        document.getElementById('pdKategori').textContent  = btn.dataset.kategori || '-';
        document.getElementById('pdLokasi').textContent    = (btn.dataset.unit || '-') + ' — ' + (btn.dataset.lokasi || '-');
        document.getElementById('pdPic').textContent       = btn.dataset.pic || '-';
        document.getElementById('pdStatus').textContent    = btn.dataset.status || '-';
        document.getElementById('pdDeskripsi').textContent = btn.dataset.deskripsi || '-';
        document.getElementById('pdCatatan').textContent   = btn.dataset.catatan || '-';

        renderEvidencePhoto('pdFotoKeluhanBox', btn.dataset.fotoKeluhan, 'Tidak ada lampiran foto awal.');
        renderEvidencePhoto('pdFotoSelesaiBox', btn.dataset.fotoSelesai, 'Belum ada foto bukti penyelesaian.');

        const modal = document.getElementById('pelaporDetailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closePelaporDetailModal() {
        const modal = document.getElementById('pelaporDetailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('pelaporDetailModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'pelaporDetailModal') closePelaporDetailModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closePelaporDetailModal();
    });
</script>
@endpush