<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, MasterReferensi, Satker, Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

// Controller untuk mengelola siklus penugasan pada Task Manager mulai dari laporan masuk, pembagian multi-PIC, pembaruan progres 4 tahap, hingga ekspor CSV.
class TaskController extends Controller
{
    // Menangani proses logika untuk fungsi masterOptions
    private function masterOptions(): array
    {
        $kategoriList = MasterReferensi::daftarAktif(
            MasterReferensi::GRUP_KATEGORI_TUGAS,
            ['Permintaan', 'Pemeliharaan', 'Pengaduan', 'Pengembangan', 'Proyek']
        );

        $subKategoriList = MasterReferensi::daftarAktif(
            MasterReferensi::GRUP_TOPIK_KELUHAN,
            PelaporController::SUB_KATEGORI_LIST
        );

        $prioritasList = MasterReferensi::daftarAktif(
            MasterReferensi::GRUP_PRIORITAS,
            ['Tinggi', 'Sedang', 'Rendah']
        );

        $statusAwalList = MasterReferensi::daftarAktif(
            MasterReferensi::GRUP_STATUS_AWAL,
            ['Ditugaskan']
        );

        $assignedStatusCandidates = array_values(array_filter(
            $statusAwalList,
            fn ($item) => mb_strtolower(trim((string) $item)) !== 'menunggu penugasan'
        ));

        $defaultStatusAwal = collect($assignedStatusCandidates)
            ->first(fn ($item) => mb_strtolower(trim((string) $item)) === 'ditugaskan')
            ?? ($assignedStatusCandidates[0] ?? 'Ditugaskan');

        return [
            'kategoriList'      => $kategoriList,
            'subKategoriList'   => $subKategoriList,
            'prioritasList'     => $prioritasList,
            'statusAwalList'    => $statusAwalList,
            'defaultStatusAwal' => $defaultStatusAwal,
        ];
    }

    // Memeriksa apakah pengguna hanya berperan sebagai Staff tanpa hak Admin maupun Kepala Unit
    private function isStaffOnly(User $user): bool
    {
        return $user->isStaff() && !$user->isAdmin() && !$user->isKepala();
    }

    // Menangani proses logika untuk fungsi scopedTaskQuery
    private function scopedTaskQuery(User $user, Request $request)
    {
        $query = Task::with(['pic.roleUser.satker', 'pics.roleUser.satker', 'targetSatker', 'pelapor'])->latest('id');

        if ($this->isStaffOnly($user)) {
            $query->where(function ($sub) use ($user) {
                $sub->where('pic_user_id', $user->id)
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $user->id));
            });
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $query->where(function ($sub) use ($satkerId, $user) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhere('pic_user_id', $user->id)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId))
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $user->id))
                    ->orWhereHas('pics.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('pic_user_id') && !$this->isStaffOnly($user)) {
            $picId = (int) $request->pic_user_id;
            $query->where(function ($sub) use ($picId) {
                $sub->where('pic_user_id', $picId)
                    ->orWhereHas('pics', fn ($p) => $p->where('users.id', $picId));
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $searchKeyword = trim((string) ($request->q ?? $request->search ?? ''));
        if ($searchKeyword !== '') {
            $query->where(function ($sub) use ($searchKeyword) {
                $sub->where('judul', 'like', "%{$searchKeyword}%")
                    ->orWhere('lokasi', 'like', "%{$searchKeyword}%")
                    ->orWhere('kode_tiket', 'like', "%{$searchKeyword}%")
                    ->orWhere('sub_kategori', 'like', "%{$searchKeyword}%")
                    ->orWhereHas('pics', fn ($p) => $p->where('nama', 'like', "%{$searchKeyword}%"))
                    ->orWhereHas('pic', fn ($p) => $p->where('nama', 'like', "%{$searchKeyword}%"));
            });
        }

        return $query;
    }

    // Memeriksa ketentuan hak akses atau kondisi validasi melalui metode canManageUnitTask
    private function canManageUnitTask(User $user, Task $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if (!$user->isKepala()) {
            return false;
        }

        $task->loadMissing(['pic.roleUser', 'pics.roleUser']);
        if ((int) $task->target_satker_id === (int) $user->satker_id) {
            return true;
        }
        if ((int) ($task->pic?->satker_id ?? 0) === (int) $user->satker_id) {
            return true;
        }
        if ($task->hasPic((int) $user->id)) {
            return true;
        }
        return $task->pics->contains(fn ($p) => (int) $p->satker_id === (int) $user->satker_id);
    }

    // Menangani proses logika untuk fungsi allowedPicList
    private function userSatkerIds(User $target): array
    {
        $ids = $target->roleUsers->pluck('satker_id')->filter()->map(fn ($id) => (int) $id)->all();
        if ($target->satker_id) {
            $ids[] = (int) $target->satker_id;
        }
        return array_values(array_unique($ids));
    }

    private function allowedPicList(User $user)
    {
        return User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker'])
            ->where('status', 'Aktif')
            ->get()
            ->filter(function ($u) use ($user) {
                if ((int) $u->id === (int) $user->id) {
                    return true;
                }
                if ($user->isAdmin()) {
                    return $u->isStaff() || $u->isKepala() || $u->isAdmin();
                }
                if ($user->isKepala()) {
                    return ($u->isStaff() || $u->isKepala())
                        && in_array((int) $user->satker_id, $this->userSatkerIds($u), true);
                }
                return false;
            })
            ->sortBy(function ($u) use ($user) {
                return ((int) $u->id === (int) $user->id ? '0_' : '1_') . mb_strtolower((string) $u->nama);
            })
            ->values();
    }

    // Menampilkan halaman utama beserta data yang sudah disesuaikan dengan hak akses pengguna
    public function index(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);

        $tasks = $this->scopedTaskQuery($user, $request)->get();
        // Hanya tampilkan tiket yang benar-benar belum memiliki PIC pada panel Laporan Masuk Menunggu Penugasan.
        $incomingTasks = !$this->isStaffOnly($user)
            ? $tasks->filter(fn ($t) => $t->status === 'Menunggu Penugasan' && empty($t->picIds()))->values()
            : collect();

        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->get();
        $picList = $this->allowedPicList($user);
        $master = $this->masterOptions();

        return view('tasks.index', array_merge(
            compact('user', 'tasks', 'incomingTasks', 'picList', 'satkers'),
            $master
        ));
    }

    // Memvalidasi dan menyimpan data penugasan baru termasuk penugasan mandiri oleh staf
    public function store(Request $request)
    {
        $user = Auth::user()->load(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);
        abort_unless($user->isInternal(), 403);
        $isStaffOnly = $this->isStaffOnly($user);

        $master = $this->masterOptions();

        $data = $request->validate([
            'tanggal'          => 'required|date',
            'jenis'            => 'required|string|max:100',
            'sub_kategori'     => 'nullable|string|max:100',
            'judul'            => 'required|string|max:200',
            'deskripsi'        => 'nullable|string|max:2000',
            'lokasi'           => 'required|string|max:150',
            'target_satker_id' => 'nullable|exists:satkers,id',
            'pic_user_ids'     => 'required|array|min:1',
            'pic_user_ids.*'   => 'integer|exists:users,id',
            'deadline'         => 'required|date',
            'prioritas'        => 'required|string|max:50',
            'poin'             => 'required|integer|min:1|max:1000',
            'catatan'          => 'nullable|string|max:2000',
            'foto_keluhan'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'pic_user_ids.required' => 'Pilih minimal 1 PIC penanggung jawab tugas.',
            'pic_user_ids.min'      => 'Pilih minimal 1 PIC penanggung jawab tugas.',
            'poin.required'         => 'Poin tugas wajib diisi.',
            'poin.min'              => 'Poin tugas minimal 1.',
            'foto_keluhan.image'    => 'Lampiran harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'      => 'Ukuran foto maksimal 20 MB.',
        ]);

        $picIds = collect($data['pic_user_ids'])->map(fn ($id) => (int) $id)->unique()->values()->all();

        if ($isStaffOnly) {
            if (count($picIds) !== 1 || (int) $picIds[0] !== (int) $user->id) {
                return back()->withInput()->with('error', 'Staf hanya dapat membuat penugasan untuk diri sendiri.');
            }
            $picIds = [(int) $user->id];
        }

        $pics = User::with(['roleUsers.satker', 'roleUser.satker'])->whereIn('id', $picIds)->get();

        if ($user->isKepala() && !$user->isAdmin()) {
            $invalidPic = $pics->first(fn ($p) => (int) $p->id !== (int) $user->id && (int) $p->satker_id !== (int) $user->satker_id);
            if ($invalidPic) {
                return back()->withInput()->with('error', 'Kepala unit hanya dapat menugaskan diri sendiri atau anggota di unitnya.');
            }
        }

        if ($request->hasFile('foto_keluhan')) {
            $data['foto_keluhan'] = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        } else {
            unset($data['foto_keluhan']);
        }

        $firstPic = $pics->firstWhere('id', $picIds[0]) ?? $pics->first();
        $nextNum = (Task::max('id') ?? 0) + 1;

        $task = Task::create([
            'tanggal'          => $data['tanggal'],
            'jenis'            => trim($data['jenis']),
            'sub_kategori'     => $data['sub_kategori'] ?? null,
            'judul'            => trim($data['judul']),
            'deskripsi'        => $data['deskripsi'] ?? null,
            'lokasi'           => trim($data['lokasi']),
            'target_satker_id' => $isStaffOnly ? $user->satker_id : ($data['target_satker_id'] ?? $firstPic?->satker_id ?? $user->satker_id),
            'kode_tiket'       => 'TKT-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
            'pic_user_id'      => $picIds[0],
            'deadline'         => $data['deadline'],
            'prioritas'        => trim($data['prioritas']),
            'poin'             => (int) $data['poin'],
            'progres'          => 0,
            'status'           => $master['defaultStatusAwal'],
            'completed_date'   => null,
            'dibaca_at'        => now(),
            'catatan'          => $data['catatan'] ?? null,
            'foto_keluhan'     => $data['foto_keluhan'] ?? null,
        ]);

        $task->pics()->sync($picIds);

        $successMsg = $isStaffOnly
            ? 'Tugas mandiri berhasil ditambahkan dan telah masuk ke daftar penugasan unit.'
            : 'Tugas baru berhasil ditambahkan.';

        ActivityLog::record('Tambah', 'Tugas', "Membuat tugas baru: {$request->judul}.", $request->judul);

        return redirect()->route('tasks.index')->with('success', $successMsg);
    }

    // Menugaskan tiket laporan masuk kepada satu atau lebih PIC atau meneruskannya ke unit tujuan
    public function assign(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        $master = $this->masterOptions();

        $data = $request->validate([
            'target_satker_id' => 'required|exists:satkers,id',
            'pic_user_ids'     => 'nullable|array',
            'pic_user_ids.*'   => 'integer|exists:users,id',
            'pic_user_id'      => 'nullable|integer|exists:users,id',
            'deadline'         => 'nullable|date',
            'prioritas'        => 'required|string|max:50',
            'poin'             => 'nullable|integer|min:1|max:1000',
            'berkas_pendukung' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,webp|max:20480',
        ], [
            'berkas_pendukung.file'  => 'Berkas atau surat pendukung tidak valid.',
            'berkas_pendukung.mimes' => 'Berkas pendukung harus berformat PDF, DOC, DOCX, JPG, PNG, atau WEBP.',
            'berkas_pendukung.max'   => 'Ukuran berkas pendukung maksimal 20 MB.',
        ]);

        $berkasUpdate = [];
        if ($request->hasFile('berkas_pendukung')) {
            if ($task->berkas_pendukung) {
                Storage::disk('public')->delete($task->berkas_pendukung);
            }
            $berkasFile = $request->file('berkas_pendukung');
            $berkasUpdate = [
                'berkas_pendukung'      => $berkasFile->store('tasks/berkas', 'public'),
                'berkas_pendukung_nama' => $berkasFile->getClientOriginalName(),
            ];
        }

        $rawIds = $data['pic_user_ids'] ?? [];
        if (empty($rawIds) && !empty($data['pic_user_id'])) {
            $rawIds = [(int) $data['pic_user_id']];
        }
        $picIds = collect($rawIds)->filter()->map(fn ($id) => (int) $id)->unique()->values()->all();

        if (empty($picIds)) {
            $targetSatker = Satker::find($data['target_satker_id']);
            $task->update(array_merge([
                'target_satker_id' => $data['target_satker_id'],
                'pic_user_id'      => null,
                'prioritas'        => trim($data['prioritas']),
                'poin'             => (int) ($data['poin'] ?? $task->poin ?? 10),
                'deadline'         => $data['deadline'] ?? $task->deadline,
                'status'           => 'Menunggu Penugasan',
                'dibaca_at'        => null,
            ], $berkasUpdate));
            $task->pics()->sync([]);
            $unitName = $targetSatker ? ($targetSatker->nama_satker ?: $targetSatker->kode_satker) : 'Unit Tujuan';

            ActivityLog::record('Edit', 'Tugas', "Meneruskan tiket laporan {$task->kode_tiket} ke {$unitName}.", $task->kode_tiket);

            return redirect()->route('tasks.index')->with('success', "Laporan {$task->kode_tiket} diteruskan ke {$unitName}.");
        }

        $pics = User::with(['roleUsers.satker', 'roleUser.satker'])->whereIn('id', $picIds)->get();
        if ($user->isKepala() && !$user->isAdmin()) {
            $invalidPic = $pics->first(fn ($p) => (int) $p->id !== (int) $user->id && !in_array((int) $user->satker_id, $this->userSatkerIds($p), true));
            if ($invalidPic) {
                return back()->with('error', 'PIC harus berasal dari unit Anda atau diri sendiri.');
            }
        }

        $firstPic = $pics->firstWhere('id', $picIds[0]) ?? $pics->first();

        $task->update(array_merge([
            'target_satker_id' => $data['target_satker_id'] ?? $firstPic?->satker_id ?? $task->target_satker_id,
            'pic_user_id'      => $picIds[0],
            'deadline'         => $data['deadline'] ?: now('Asia/Jakarta')->addDays(2)->toDateString(),
            'prioritas'        => trim($data['prioritas']),
            'poin'             => (int) ($data['poin'] ?? $task->poin ?? 10),
            'status'           => $master['defaultStatusAwal'],
            'progres'          => 0,
            'dibaca_at'        => $task->dibaca_at ?? now(),
        ], $berkasUpdate));
        $task->pics()->sync($picIds);

        $namaPics = $pics->pluck('nama')->implode(', ');
        ActivityLog::record('Edit', 'Tugas', "Menugaskan laporan {$task->kode_tiket} kepada {$namaPics}.", $task->kode_tiket ?: $task->judul);

        return redirect()->route('tasks.index')->with('success', "Laporan ditugaskan kepada {$namaPics}.");
    }

    // Memperbarui status penanda atau notifikasi melalui metode toggleNotificationRead
    public function toggleNotificationRead(Request $request, Task $task)
    {
        $user = Auth::user()->load(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);
        abort_unless($user->isAdmin() || $user->isKepala(), 403);

        if ($user->isKepala() && !$user->isAdmin() && (int) $task->target_satker_id !== (int) $user->satker_id) {
            abort(403);
        }

        $mode = $request->input('mode');
        if ($mode === 'read') {
            $newVal = now();
        } elseif ($mode === 'unread') {
            $newVal = null;
        } else {
            $newVal = $task->dibaca_at ? null : now();
        }

        $task->update(['dibaca_at' => $newVal]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'is_read' => $newVal !== null,
            ]);
        }

        return back();
    }

    // Memperbarui status penanda atau notifikasi melalui metode markAllNotificationsRead
    public function markAllNotificationsRead(Request $request)
    {
        $user = Auth::user()->load(['roleUsers.role', 'roleUsers.satker', 'roleUser.role', 'roleUser.satker']);
        abort_unless($user->isAdmin() || $user->isKepala(), 403);

        $q = Task::where('status', 'Menunggu Penugasan')->whereNull('dibaca_at');
        if ($user->isKepala() && !$user->isAdmin()) {
            $q->where('target_satker_id', $user->satker_id);
        }
        $q->update(['dibaca_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    // Memvalidasi dan memperbarui data yang sudah ada di database
    public function update(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        $data = $request->validate([
            'tanggal'          => 'required|date',
            'jenis'            => 'required|string|max:100',
            'sub_kategori'     => 'nullable|string|max:100',
            'judul'            => 'required|string|max:200',
            'deskripsi'        => 'nullable|string|max:2000',
            'lokasi'           => 'required|string|max:150',
            'target_satker_id' => 'nullable|exists:satkers,id',
            'pic_user_ids'     => 'required|array|min:1',
            'pic_user_ids.*'   => 'integer|exists:users,id',
            'deadline'         => 'required|date',
            'prioritas'        => 'required|string|max:50',
            'poin'             => 'required|integer|min:1|max:1000',
            'status'           => 'required|string|max:60',
            'catatan'          => 'nullable|string|max:2000',
        ], [
            'pic_user_ids.required' => 'Pilih minimal 1 PIC penanggung jawab tugas.',
            'poin.required'         => 'Poin tugas wajib diisi.',
        ]);

        $picIds = collect($data['pic_user_ids'])->map(fn ($id) => (int) $id)->unique()->values()->all();
        $pics = User::with('roleUser')->whereIn('id', $picIds)->get();

        if ($user->isKepala()) {
            $invalidPic = $pics->first(fn ($p) => (int) $p->id !== (int) $user->id && (int) $p->satker_id !== (int) $user->satker_id);
            if ($invalidPic) {
                return back()->with('error', 'Kepala unit hanya dapat menugaskan diri sendiri atau anggota di unitnya.');
            }
        }

        $firstPic = $pics->firstWhere('id', $picIds[0]) ?? $pics->first();
        $master = $this->masterOptions();
        $resolvedStatus = trim($data['status']);
        if (!empty($picIds) && mb_strtolower($resolvedStatus) === 'menunggu penugasan') {
            $resolvedStatus = $master['defaultStatusAwal'];
        }

        $payload = [
            'tanggal'          => $data['tanggal'],
            'jenis'            => trim($data['jenis']),
            'sub_kategori'     => $data['sub_kategori'] ?? null,
            'judul'            => trim($data['judul']),
            'deskripsi'        => $data['deskripsi'] ?? null,
            'lokasi'           => trim($data['lokasi']),
            'target_satker_id' => $data['target_satker_id'] ?? $firstPic?->satker_id ?? $task->target_satker_id,
            'pic_user_id'      => $picIds[0],
            'deadline'         => $data['deadline'],
            'prioritas'        => trim($data['prioritas']),
            'poin'             => (int) $data['poin'],
            'status'           => $resolvedStatus,
            'catatan'          => $data['catatan'] ?? null,
        ];

        if ($payload['status'] === 'Selesai') {
            $payload['progres']        = 100;
            $payload['completed_date'] = $task->completed_date ?? now('Asia/Jakarta')->toDateString();
        } else {
            $payload['completed_date'] = null;
            if ($task->progres === 100) {
                $payload['progres'] = 75;
            }
        }

        $task->update($payload);
        $task->pics()->sync($picIds);

        ActivityLog::record('Edit', 'Tugas', "Memperbarui data penugasan: {$task->judul}.", $task->kode_tiket ?: $task->judul);

        return redirect()->route('tasks.index')->with('success', 'Data penugasan berhasil diperbarui.');
    }

    // Memperbarui persentase progres 4 tahap, status tugas, catatan, serta bukti foto pengerjaan
    public function updateProgress(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        $task->loadMissing(['pic.roleUser', 'pics.roleUser']);

        if ($this->isStaffOnly($user) && !$task->hasPic((int) $user->id)) {
            abort(403, 'Akses ditolak.');
        }
        if ($user->isKepala() && !$user->isAdmin() && !$this->canManageUnitTask($user, $task)) {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'steps'        => 'nullable|array',
            'steps.*'      => 'integer|between:1,4',
            'progres'      => 'nullable|integer|min:0|max:100',
            'catatan'      => 'nullable|string|max:2000',
            'foto_selesai' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'foto_selesai.image' => 'Bukti foto harus berformat JPG, PNG, atau WEBP.',
            'foto_selesai.max'   => 'Ukuran foto maksimal 20 MB.',
        ]);

        $selectedSteps = array_values(array_unique(array_map('intval', $data['steps'] ?? [])));

        if ($request->has('checklist_submitted') || $request->has('steps')) {
            $pct = min(4, count($selectedSteps)) * 25;
        } else {
            $pct = (int) ($data['progres'] ?? $task->progres);
        }

        $isStage4Checked = in_array(4, $selectedSteps, true) || $pct === 100;
        if ($isStage4Checked && !$request->hasFile('foto_selesai') && empty($task->foto_selesai)) {
            return back()->with('error', 'Foto bukti penyelesaian wajib diunggah saat Tahap 4 dicentang.');
        }

        $master = $this->masterOptions();
        $status = $pct === 100 ? 'Selesai' : ($pct > 0 ? 'In Progress' : $master['defaultStatusAwal']);

        if ($status === 'Selesai' && trim((string) ($data['catatan'] ?? $task->catatan ?? '')) === '') {
            return back()->with('error', 'Catatan hasil penanganan wajib diisi untuk status Selesai.');
        }

        $fotoSelesaiPath = $task->foto_selesai;
        if ($request->hasFile('foto_selesai')) {
            if ($task->foto_selesai) {
                Storage::disk('public')->delete($task->foto_selesai);
            }
            $fotoSelesaiPath = $request->file('foto_selesai')->store('tasks/selesai', 'public');
        }

        $task->update([
            'progres'        => $pct,
            'status'         => $status,
            'catatan'        => $data['catatan'] ?? $task->catatan,
            'foto_selesai'   => $fotoSelesaiPath,
            'completed_date' => $status === 'Selesai' ? now('Asia/Jakarta')->toDateString() : null,
        ]);

        ActivityLog::record('Edit', 'Tugas', "Memperbarui progres tugas '{$task->judul}' menjadi {$pct}% ({$status}).", $task->kode_tiket ?: $task->judul);

        return redirect()->route('tasks.index')->with('success', "Progres diperbarui menjadi {$pct}% ({$status}).");
    }

    // Menghapus data terpilih beserta berkas lampiran terkait jika ada
    public function destroy(Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        if ($task->foto_keluhan) {
            Storage::disk('public')->delete($task->foto_keluhan);
        }
        if ($task->berkas_pendukung) {
            Storage::disk('public')->delete($task->berkas_pendukung);
        }
        if ($task->foto_selesai) {
            Storage::disk('public')->delete($task->foto_selesai);
        }

        $task->delete();

        ActivityLog::record('Hapus', 'Tugas', "Menghapus tugas: {$task->judul}.", $task->kode_tiket ?: $task->judul);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    // Mengekspor daftar data sesuai filter aktif ke dalam format berkas CSV
    public function exportCsv(Request $request)
    {
        $user  = Auth::user()->load('roleUser.satker');
        $tasks = $this->scopedTaskQuery($user, $request)->get();

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="Task_Manager_SIMONTU_UNSADA.csv"',
        ];

        $callback = function () use ($tasks) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, [
                'Kode Tiket', 'Tanggal', 'Kategori', 'Sub-Kategori', 'Tugas', 'Deskripsi',
                'Lokasi', 'Unit', 'PIC', 'Poin Tugas', 'Poin per PIC', 'Deadline',
                'Progres', 'Status', 'Bukti Foto Awal', 'Bukti Foto Selesai',
            ]);
            foreach ($tasks as $t) {
                fputcsv($out, [
                    $t->kode_tiket ?? 'TKT-' . $t->id,
                    optional($t->tanggal)->format('Y-m-d') ?? '-',
                    $t->jenis,
                    $t->sub_kategori ?? '-',
                    $t->judul,
                    $t->deskripsi ?? '-',
                    $t->lokasi,
                    $t->targetSatker->nama_satker ?? '-',
                    $t->pic_names,
                    (int) ($t->poin ?? 10),
                    $t->poin_per_pic,
                    $t->deadline ? $t->deadline->format('Y-m-d') : '-',
                    $t->progres . '%',
                    $t->status,
                    $t->foto_keluhan ? 'Ada' : 'Tidak Ada',
                    $t->foto_selesai ? 'Ada' : 'Belum Ada',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}