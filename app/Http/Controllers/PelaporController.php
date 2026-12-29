<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, MasterReferensi, Satker, Task};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};
use Illuminate\Validation\Rule;

// Controller untuk mengelola pengajuan Tiket Laporan kendala oleh pelapor maupun akun internal serta pemantauan riwayat tiket.
class PelaporController extends Controller
{
    public const KATEGORI_LIST = [
        'Permintaan',
        'Pemeliharaan',
        'Pengaduan',
        'Pengembangan',
        'Proyek',
    ];

    public const SUB_KATEGORI_LIST = [
        'Internet',
        'Hardware',
        'Sistem Informasi',
        'Sarana Prasarana',
        'Layanan Teknis',
        'Tata Kelola Digital',
        'Administrasi',
        'Lainnya',
    ];

    public const PRIORITAS_LIST = [
        'Rendah',
        'Sedang',
        'Tinggi',
        'Darurat',
    ];

    // Menampilkan halaman utama beserta data yang sudah disesuaikan dengan hak akses pengguna
    public function index()
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->loadMissing('roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker');
        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->get();
        $reports = Task::with(['pic', 'targetSatker'])
            ->where('pelapor_user_id', $user->id)
            ->latest('id')
            ->get();

        $kategoriList    = MasterReferensi::daftarAktif(MasterReferensi::GRUP_KATEGORI_TUGAS, self::KATEGORI_LIST);
        $subKategoriList = MasterReferensi::daftarAktif(MasterReferensi::GRUP_TOPIK_KELUHAN, self::SUB_KATEGORI_LIST);
        $prioritasList   = MasterReferensi::daftarAktif(MasterReferensi::GRUP_PRIORITAS, self::PRIORITAS_LIST);

        return view('pelapor.index', compact('user', 'satkers', 'reports', 'kategoriList', 'subKategoriList', 'prioritasList'));
    }

    // Memvalidasi dan menyimpan data baru ke dalam database
    public function store(Request $request)
    {
        $user = Auth::user();
        $kategoriList  = MasterReferensi::daftarAktif(MasterReferensi::GRUP_KATEGORI_TUGAS, self::KATEGORI_LIST);
        $prioritasList = MasterReferensi::daftarAktif(MasterReferensi::GRUP_PRIORITAS, self::PRIORITAS_LIST);
        $statusAwalList = MasterReferensi::daftarAktif(MasterReferensi::GRUP_STATUS_AWAL, ['Menunggu Penugasan']);
        $defaultStatus = $statusAwalList[0] ?? 'Menunggu Penugasan';

        $data = $request->validate([
            'target_satker_id' => 'required|exists:satkers,id',
            'jenis'            => ['required', 'string', 'max:120', Rule::in($kategoriList)],
            'sub_kategori'     => 'required|string|max:120',
            'prioritas'        => ['nullable', 'string', 'max:40', Rule::in($prioritasList)],
            'judul'            => 'required|string|max:200',
            'lokasi'           => 'required|string|max:150',
            'instansi_pelapor' => 'nullable|string|max:150',
            'deskripsi'        => 'required|string|max:2000',
            'foto_keluhan'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:20480',
        ], [
            'jenis.required'         => 'Kategori tugas wajib dipilih.',
            'sub_kategori.required'  => 'Topik keluhan wajib dipilih.',
            'deskripsi.required'     => 'Uraian keluhan wajib diisi.',
            'foto_keluhan.image'     => 'Lampiran foto harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.mimes'     => 'Lampiran foto harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'       => 'Ukuran foto maksimal 20 MB.',
            'berkas_pendukung.file'  => 'Berkas pendukung tidak valid.',
            'berkas_pendukung.mimes' => 'Berkas pendukung harus berformat PDF, DOC, DOCX, JPG, PNG, atau WEBP.',
            'berkas_pendukung.max'   => 'Ukuran berkas pendukung maksimal 20 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_keluhan')) {
            $fotoPath = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        }

        $berkasPath = null;
        $berkasNama = null;
        if ($request->hasFile('berkas_pendukung')) {
            $berkasFile = $request->file('berkas_pendukung');
            $berkasPath = $berkasFile->store('tasks/berkas', 'public');
            $berkasNama = $berkasFile->getClientOriginalName();
        }

        $nextNum = (Task::max('id') ?? 0) + 1;
        $kode    = 'TKT-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $satker  = Satker::find($data['target_satker_id']);

        $user->loadMissing('roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker');

        $defaultInstansi = !$user->isOnlyPelapor()
            ? ($user->satker_name ?: 'Unit Internal')
            : 'Pihak Eksternal';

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
            'instansi_pelapor' => trim((string) ($data['instansi_pelapor'] ?? '')) ?: $defaultInstansi,
            'deadline'         => null,
            'prioritas'        => $data['prioritas'] ?? (in_array('Sedang', $prioritasList, true) ? 'Sedang' : ($prioritasList[0] ?? 'Sedang')),
            'progres'          => 0,
            'status'           => $defaultStatus,
            'catatan'               => null,
            'foto_keluhan'          => $fotoPath,
            'berkas_pendukung'      => $berkasPath,
            'berkas_pendukung_nama' => $berkasNama,
        ]);

        $unitLabel = $satker ? ($satker->nama_satker ?: $satker->kode_satker) : 'Unit Tujuan';

        ActivityLog::record('Tambah', 'Tiket Laporan', "Mengirim tiket laporan {$kode} ke {$unitLabel}: {$request->judul}.", $kode);

        return redirect()
            ->route('pelapor.index')
            ->with('success', "Tiket laporan {$kode} berhasil dikirim ke {$unitLabel}.");
    }

    // Memvalidasi dan memperbarui data melalui metode updateFoto
    public function updateFoto(Request $request, Task $task)
    {
        $user = Auth::user();
        abort_unless((int) $task->pelapor_user_id === (int) $user->id, 403, 'Akses ditolak.');

        if ($task->status === 'Selesai') {
            return back()->with('error', 'Tiket laporan yang sudah selesai tidak dapat diubah foto buktinya.');
        }

        $request->validate([
            'foto_keluhan' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'foto_keluhan.required' => 'Pilih foto bukti kendala terlebih dahulu.',
            'foto_keluhan.image'    => 'Lampiran harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.mimes'    => 'Lampiran harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'      => 'Ukuran foto maksimal 20 MB.',
        ]);

        if ($task->foto_keluhan) {
            Storage::disk('public')->delete($task->foto_keluhan);
        }

        $fotoPath = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        $task->update(['foto_keluhan' => $fotoPath]);

        $kode = $task->kode_tiket ?? 'TKT-' . $task->id;

        ActivityLog::record('Edit', 'Tiket Laporan', "Memperbarui foto bukti kendala untuk tiket {$kode}.", $kode);

        return redirect()
            ->route('pelapor.index')
            ->with('success', "Foto bukti kendala untuk tiket laporan {$kode} berhasil disimpan.");
    }
}