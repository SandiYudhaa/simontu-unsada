@extends('layouts.app')
@section('page_title', 'Laporan Saya')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase">Total Laporan</span>
            <div class="text-2xl font-extrabold text-slate-800 mt-1">{{ $reports->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase">Diproses</span>
            <div class="text-2xl font-extrabold text-blue-600 mt-1">{{ $reports->where('status', '!=', 'Selesai')->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <span class="text-[11px] font-bold text-slate-400 uppercase">Selesai</span>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $reports->where('status', 'Selesai')->count() }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
        <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-3">Buat Laporan Baru</h3>
        <form action="{{ route('pelapor.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Unit Tujuan *</label>
                <select name="target_satker_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold bg-white outline-none focus:border-blue-500">
                    @foreach($satkers as $s)
                        <option value="{{ $s->id }}">{{ $s->kode_satker }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <select name="jenis" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold bg-white outline-none focus:border-blue-500">
                    <option value="Complain">Complain</option>
                    <option value="Pemeliharaan Rutin">Pemeliharaan Rutin</option>
                    <option value="Pengembangan Sistem">Pengembangan Sistem</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Kejadian *</label>
                <input type="text" name="lokasi" required placeholder="Contoh: Auditorium Gedung Utama" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Instansi Pelapor</label>
                <input type="text" name="instansi_pelapor" placeholder="Contoh: PT Mitra Teknologi Nusantara" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Laporan *</label>
                <input type="text" name="judul" required placeholder="Contoh: Akses jaringan presentasi tamu" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Detail *</label>
                <textarea name="catatan" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-500"></textarea>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm">Kirim Laporan</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
        <h3 class="text-sm font-bold text-slate-800">Status Laporan &amp; Tindak Lanjut</h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] border-y border-slate-200">
                        <th class="py-3 px-3">Kode Tiket</th>
                        <th class="py-3 px-3">Tanggal</th>
                        <th class="py-3 px-3">Unit Tujuan</th>
                        <th class="py-3 px-3">Laporan &amp; Lokasi</th>
                        <th class="py-3 px-3">PIC Ditugaskan</th>
                        <th class="py-3 px-3">Deadline</th>
                        <th class="py-3 px-3">Progres</th>
                        <th class="py-3 px-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $r)
                    <tr>
                        <td class="py-3 px-3 font-mono font-bold text-blue-600">{{ $r->kode_tiket ?? 'TKT-' . $r->id }}</td>
                        <td class="py-3 px-3">{{ optional($r->tanggal)->format('d/m/Y') }}</td>
                        <td class="py-3 px-3 font-bold">{{ $r->targetSatker->kode_satker ?? '-' }}</td>
                        <td class="py-3 px-3">
                            <div class="font-bold text-slate-800">{{ $r->judul }}</div>
                            <div class="text-[11px] text-slate-400">{{ $r->lokasi }} ({{ $r->jenis }})</div>
                        </td>
                        <td class="py-3 px-3">{{ $r->pic->nama ?? 'Menunggu penugasan' }}</td>
                        <td class="py-3 px-3">{{ $r->deadline ? $r->deadline->format('d/m/Y') : '-' }}</td>
                        <td class="py-3 px-3 font-bold text-blue-600">{{ $r->progres }}%</td>
                        <td class="py-3 px-3 font-bold">{{ $r->status }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="py-8 text-center text-slate-400">Belum ada laporan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection