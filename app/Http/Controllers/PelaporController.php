<?php

namespace App\Http\Controllers;

use App\Models\{Satker, Task};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PelaporController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->get();
        $reports = Task::with(['pic', 'targetSatker'])
            ->where('pelapor_user_id', $user->id)
            ->latest('id')
            ->get();

        return view('pelapor.index', compact('user', 'satkers', 'reports'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'target_satker_id' => 'required|exists:satkers,id',
            'jenis'            => 'required|in:Complain,Pemeliharaan Rutin,Pengembangan Sistem',
            'judul'            => 'required|string|max:200',
            'lokasi'           => 'required|string|max:150',
            'instansi_pelapor' => 'nullable|string|max:150',
            'catatan'          => 'required|string',
        ]);

        $nextNum = (Task::max('id') ?? 0) + 1;
        $kode = 'TKT-' . date('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $satker = Satker::find($data['target_satker_id']);

        Task::create([
            'kode_tiket'       => $kode,
            'tanggal'          => now()->toDateString(),
            'jenis'            => $data['jenis'],
            'judul'            => $data['judul'],
            'lokasi'           => $data['lokasi'],
            'target_satker_id' => $data['target_satker_id'],
            'pic_user_id'      => null,
            'pelapor_user_id'  => $user->id,
            'instansi_pelapor' => $data['instansi_pelapor'] ?: 'Pihak Eksternal',
            'deadline'         => null,
            'prioritas'        => 'Sedang',
            'progres'          => 0,
            'status'           => 'Menunggu Penugasan',
            'catatan'          => $data['catatan'],
        ]);

        $unitLabel = $satker ? $satker->kode_satker : 'Unit Tujuan';
        return redirect()->route('pelapor.index')->with('success', "Laporan {$kode} berhasil dikirim ke {$unitLabel}.");
    }
}