<?php

namespace App\Http\Controllers;

use App\Models\{Satker, Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

class TaskController extends Controller
{
    private function scopedTaskQuery(User $user, Request $request)
    {
        $query = Task::with(['pic.roleUser.satker', 'targetSatker', 'pelapor'])->latest('id');

        if ($user->isStaff()) {
            $query->where('pic_user_id', $user->id);
        } elseif ($user->isKepala()) {
            $satkerId = $user->satker_id;
            $query->where(function ($sub) use ($satkerId) {
                $sub->where('target_satker_id', $satkerId)
                    ->orWhereHas('pic.roleUser', fn ($r) => $r->where('satker_id', $satkerId));
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }
        if ($request->filled('pic_user_id') && !$user->isStaff()) {
            $query->where('pic_user_id', $request->pic_user_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = trim((string) $request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('kode_tiket', 'like', "%{$q}%")
                    ->orWhere('sub_kategori', 'like', "%{$q}%");
            });
        }

        return $query;
    }

    private function canManageUnitTask(User $user, Task $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        if (!$user->isKepala()) {
            return false;
        }

        $task->loadMissing('pic.roleUser');
        return (int) $task->target_satker_id === (int) $user->satker_id
            || (int) ($task->pic?->satker_id ?? 0) === (int) $user->satker_id;
    }

    public function index(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

        $tasks = $this->scopedTaskQuery($user, $request)->get();
        $incomingTasks = !$user->isStaff()
            ? $tasks->where('status', 'Menunggu Penugasan')->values()
            : collect();

        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->get();
        $picList = User::with(['karyawan', 'roleUser.role', 'roleUser.satker'])
            ->where('status', 'Aktif')
            ->get()
            ->filter(function ($u) use ($user) {
                if (!$u->isStaff()) {
                    return false;
                }
                if ($user->isKepala()) {
                    return (int) $u->satker_id === (int) $user->satker_id;
                }
                return true;
            })
            ->values();

        $subKategoriList = PelaporController::SUB_KATEGORI_LIST;

        return view('tasks.index', compact('user', 'tasks', 'incomingTasks', 'picList', 'satkers', 'subKategoriList'));
    }

    public function store(Request $request)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_if($user->isStaff(), 403);

        $data = $request->validate([
            'tanggal'          => 'required|date',
            'jenis'            => 'required|in:Complain,Instruksi Pimpinan,Pemeliharaan Rutin,Pengembangan Sistem',
            'sub_kategori'     => 'nullable|string|max:100',
            'judul'            => 'required|string|max:200',
            'deskripsi'        => 'nullable|string|max:2000',
            'lokasi'           => 'required|string|max:150',
            'target_satker_id' => 'nullable|exists:satkers,id',
            'pic_user_id'      => 'required|exists:users,id',
            'deadline'         => 'required|date',
            'prioritas'        => 'required|in:Tinggi,Sedang,Rendah',
            'status'           => 'required|in:Pending,In Progress',
            'catatan'          => 'nullable|string|max:2000',
            'foto_keluhan'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_keluhan.image' => 'Lampiran harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'   => 'Ukuran foto maksimal 2 MB.',
        ]);

        $pic = User::with('roleUser')->findOrFail($data['pic_user_id']);
        if ($user->isKepala() && (int) $pic->satker_id !== (int) $user->satker_id) {
            return back()->with('error', 'Kepala unit hanya dapat menugaskan staff di unitnya.');
        }

        if ($request->hasFile('foto_keluhan')) {
            $data['foto_keluhan'] = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        } else {
            unset($data['foto_keluhan']);
        }

        $nextNum = (Task::max('id') ?? 0) + 1;
        $data['kode_tiket']       = 'TKT-' . now('Asia/Jakarta')->format('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        $data['judul']            = trim($data['judul']);
        $data['lokasi']           = trim($data['lokasi']);
        $data['target_satker_id'] = $data['target_satker_id'] ?? $pic->satker_id ?? $user->satker_id;
        $data['progres']          = $data['status'] === 'In Progress' ? 25 : 0;
        $data['completed_date']   = null;

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function assign(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        $data = $request->validate([
            'target_satker_id' => 'required|exists:satkers,id',
            'pic_user_id'      => 'nullable|exists:users,id',
            'deadline'         => 'nullable|date',
            'prioritas'        => 'required|in:Tinggi,Sedang,Rendah',
        ]);

        if (empty($data['pic_user_id'])) {
            $targetSatker = Satker::find($data['target_satker_id']);
            $task->update([
                'target_satker_id' => $data['target_satker_id'],
                'pic_user_id'      => null,
                'prioritas'        => $data['prioritas'],
                'deadline'         => $data['deadline'] ?? $task->deadline,
                'status'           => 'Menunggu Penugasan',
                'dibaca_at'        => null,
            ]);
            $unitName = $targetSatker ? $targetSatker->kode_satker : 'Unit Tujuan';

            return redirect()->route('tasks.index')->with('success', "Laporan {$task->kode_tiket} diteruskan ke {$unitName}.");
        }

        $pic = User::with('roleUser')->findOrFail($data['pic_user_id']);
        if ($user->isKepala() && (int) $pic->satker_id !== (int) $user->satker_id) {
            return back()->with('error', 'PIC harus berasal dari unit Anda.');
        }

        $task->update([
            'target_satker_id' => $pic->satker_id ?? $data['target_satker_id'],
            'pic_user_id'      => $pic->id,
            'deadline'         => $data['deadline'] ?: now('Asia/Jakarta')->addDays(2)->toDateString(),
            'prioritas'        => $data['prioritas'],
            'status'           => 'Pending',
            'progres'          => 0,
            'dibaca_at'        => $task->dibaca_at ?? now(),
        ]);

        return redirect()->route('tasks.index')->with('success', "Laporan ditugaskan kepada {$pic->nama}.");
    }

    public function toggleNotificationRead(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_if($user->isStaff() || $user->isPelapor(), 403);

        if ($user->isKepala() && (int) $task->target_satker_id !== (int) $user->satker_id) {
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

    public function markAllNotificationsRead(Request $request)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_if($user->isStaff() || $user->isPelapor(), 403);

        $q = Task::where('status', 'Menunggu Penugasan')->whereNull('dibaca_at');
        if ($user->isKepala()) {
            $q->where('target_satker_id', $user->satker_id);
        }
        $q->update(['dibaca_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function update(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        $data = $request->validate([
            'tanggal'          => 'required|date',
            'jenis'            => 'required|in:Complain,Instruksi Pimpinan,Pemeliharaan Rutin,Pengembangan Sistem',
            'sub_kategori'     => 'nullable|string|max:100',
            'judul'            => 'required|string|max:200',
            'deskripsi'        => 'nullable|string|max:2000',
            'lokasi'           => 'required|string|max:150',
            'target_satker_id' => 'nullable|exists:satkers,id',
            'pic_user_id'      => 'required|exists:users,id',
            'deadline'         => 'required|date',
            'prioritas'        => 'required|in:Tinggi,Sedang,Rendah',
            'status'           => 'required|in:Menunggu Penugasan,Pending,In Progress,Selesai,Terlambat',
            'catatan'          => 'nullable|string|max:2000',
        ]);

        $pic = User::with('roleUser')->findOrFail($data['pic_user_id']);
        if ($user->isKepala() && (int) $pic->satker_id !== (int) $user->satker_id) {
            return back()->with('error', 'Kepala unit hanya dapat menugaskan staff di unitnya.');
        }

        $data['judul']            = trim($data['judul']);
        $data['lokasi']           = trim($data['lokasi']);
        $data['target_satker_id'] = $data['target_satker_id'] ?? $pic->satker_id ?? $task->target_satker_id;

        if ($data['status'] === 'Selesai') {
            $data['progres']        = 100;
            $data['completed_date'] = $task->completed_date ?? now('Asia/Jakarta')->toDateString();
        } else {
            $data['completed_date'] = null;
        }

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Data tugas berhasil diperbarui.');
    }

    public function updateProgress(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        if ($user->isStaff() && (int) $task->pic_user_id !== (int) $user->id) {
            abort(403, 'Akses ditolak.');
        }
        if ($user->isKepala() && !$this->canManageUnitTask($user, $task)) {
            abort(403, 'Akses ditolak.');
        }

        $data = $request->validate([
            'steps'        => 'nullable|array',
            'steps.*'      => 'integer|between:1,4',
            'progres'      => 'nullable|integer|min:0|max:100',
            'catatan'      => 'nullable|string|max:2000',
            'foto_selesai' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_selesai.image' => 'Bukti penyelesaian harus berformat JPG, PNG, atau WEBP.',
            'foto_selesai.max'   => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($request->has('checklist_submitted') || $request->has('steps')) {
            $pct = min(4, count(array_unique($data['steps'] ?? []))) * 25;
        } else {
            $pct = (int) ($data['progres'] ?? $task->progres);
        }

        $status = $pct === 100 ? 'Selesai' : ($pct > 0 ? 'In Progress' : 'Pending');

        if ($status === 'Selesai') {
            if (!$request->hasFile('foto_selesai') && empty($task->foto_selesai)) {
                return back()->with('error', 'Foto bukti penyelesaian wajib diunggah untuk status Selesai.');
            }
            if (trim((string) ($data['catatan'] ?? $task->catatan ?? '')) === '') {
                return back()->with('error', 'Catatan hasil penanganan wajib diisi untuk status Selesai.');
            }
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

        return redirect()->route('tasks.index')->with('success', "Progres diperbarui menjadi {$pct}% ({$status}).");
    }

    public function destroy(Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_unless($this->canManageUnitTask($user, $task), 403);

        if ($task->foto_keluhan) {
            Storage::disk('public')->delete($task->foto_keluhan);
        }
        if ($task->foto_selesai) {
            Storage::disk('public')->delete($task->foto_selesai);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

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
            fputcsv($out, ['Kode Tiket', 'Tanggal', 'Kategori', 'Sub-Kategori', 'Tugas', 'Deskripsi', 'Lokasi', 'Unit', 'PIC', 'Deadline', 'Progres', 'Status', 'Bukti Foto Awal', 'Bukti Foto Selesai']);
            foreach ($tasks as $t) {
                fputcsv($out, [
                    $t->kode_tiket ?? 'TKT-' . $t->id,
                    optional($t->tanggal)->format('Y-m-d') ?? '-',
                    $t->jenis,
                    $t->sub_kategori ?? '-',
                    $t->judul,
                    $t->deskripsi ?? '-',
                    $t->lokasi,
                    $t->targetSatker->kode_satker ?? '-',
                    $t->pic->nama ?? '-',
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