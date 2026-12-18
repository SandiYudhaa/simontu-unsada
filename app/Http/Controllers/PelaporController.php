<?php

namespace App\Http\Controllers;

use App\Models\{Satker, Task};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelaporController extends Controller
{
    public const SUB_KATEGORI_LIST = [
        'Gangguan Jaringan / Wi-Fi',
        'Perangkat Keras (PC / Printer / Proyektor)',
        'Sistem Informasi / Aplikasi Kampus',
        'Sarana & Prasarana Ruangan',
        'Permintaan Instalasi / Layanan Teknis',
        'Lainnya',
    ];

    public function index()
    {
        Task::syncOverdueTasks();
        $user = Auth::user();
        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->get();
        $reports = Task::with(['pic', 'targetSatker'])
            ->where('pelapor_user_id', $user->id)
            ->latest('id')
            ->get();
        $subKategoriList = self::SUB_KATEGORI_LIST;

        return view('pelapor.index', compact('user', 'satkers', 'reports', 'subKategoriList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'target_satker_id' => 'required|exists:satkers,id',
            'jenis'            => 'required|in:Complain,Pemeliharaan Rutin,Pengembangan Sistem',
            'sub_kategori'     => 'required|string|max:100',
            'judul'            => 'required|string|max:200',
            'lokasi'           => 'required|string|max:150',
            'instansi_pelapor' => 'nullable|string|max:150',
            'deskripsi'        => 'required|string|min:15|max:2000',
            'foto_keluhan'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'sub_kategori.required' => 'Topik keluhan wajib dipilih.',
            'deskripsi.min'         => 'Uraian keluhan minimal 15 karakter.',
            'foto_keluhan.image'    => 'Lampiran harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'      => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_keluhan')) {
            $fotoPath = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        }

        $nextNum = (Task::max('id') ?? 0) + 1;
        $kode    = 'TKT-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $satker  = Satker::find($data['target_satker_id']);

        Task::create([
            'kode_tiket'       => $kode,
            'tanggal'          => now('Asia/Jakarta')->toDateString(),
            'jenis'            => $data['jenis'],
            'sub_kategori'     => $data['sub_kategori'],
            'judul'            => trim($data['judul']),
            'deskripsi'        => trim($data['deskripsi']),
            'lokasi'           => trim($data['lokasi']),
            'target_satker_id' => $data['target_satker_id'],
            'pic_user_id'      => null,
            'pelapor_user_id'  => $user->id,
            'instansi_pelapor' => trim((string) ($data['instansi_pelapor'] ?? '')) ?: 'Pihak Eksternal',
            'deadline'         => null,
            'prioritas'        => 'Sedang',
            'progres'          => 0,
            'status'           => 'Menunggu Penugasan',
            'catatan'          => null,
            'foto_keluhan'     => $fotoPath,
        ]);

        $unitLabel = $satker ? $satker->kode_satker : 'Unit Tujuan';

        return redirect()
            ->route('pelapor.index')
            ->with('success', "Laporan {$kode} berhasil dikirim ke {$unitLabel}.");
    }
}