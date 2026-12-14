<?php

namespace App\Http\Controllers;

use App\Models\{Satker, Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Storage};

class TaskController extends Controller
{
    public function index(Request $request)
    {
        Task::syncOverdueTasks();
        $user = Auth::user()->load('roleUser.satker');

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
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('kode_tiket', 'like', "%{$q}%")
                    ->orWhere('sub_kategori', 'like', "%{$q}%");
            });
        }

        $tasks = $query->get();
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
            'foto_keluhan.image' => 'Lampiran gambar harus berformat JPG, PNG, atau WEBP.',
            'foto_keluhan.max'   => 'Ukuran foto lampiran maksimal 2 MB.',
        ]);

        $pic = User::with('roleUser')->findOrFail($data['pic_user_id']);
        if ($user->isKepala() && (int) $pic->satker_id !== (int) $user->satker_id) {
            return back()->with('error', 'Kepala unit hanya dapat menugaskan staff di bawah unitnya.');
        }

        if ($request->hasFile('foto_keluhan')) {
            $data['foto_keluhan'] = $request->file('foto_keluhan')->store('tasks/keluhan', 'public');
        } else {
            unset($data['foto_keluhan']);
        }

        $data['target_satker_id'] = $data['target_satker_id'] ?? $pic->satker_id ?? $user->satker_id;
        $data['progres'] = $data['status'] === 'In Progress' ? 25 : 0;
        $data['completed_date'] = null;

        Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function assign(Request $request, Task $task)
    {
        $user = Auth::user()->load('roleUser.satker');
        abort_if($user->isStaff(), 403);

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
            return back()->with('error', 'Pilih staff di bawah unit Anda, atau kosongkan PIC untuk meneruskan ke unit lain.');
        }

        $task->update([
            'target_satker_id' => $pic->satker_id ?? $data['target_satker_id'],
            'pic_user_id'      => $pic->id,
            'deadline'         => $data['deadline'] ?: now()->addDays(2)->toDateString(),
            'prioritas'        => $data['prioritas'],
            'status'           => 'Pending',
            'progres'          => 0,
            'dibaca_at'        => $task->dibaca_at ?? now(),
        ]);

        return redirect()->route('tasks.index')->with('success', "Laporan berhasil ditugaskan kepada {$pic->nama}.");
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
        abort_if(Auth::user()->isStaff(), 403);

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

        if ($data['status'] === 'Selesai') {
            $data['progres'] = 100;
            $data['completed_date'] = $task->completed_date ?? now()->toDateString();
        }

        $task->update($data);
        return redirect()->route('tasks.index')->with('success', 'Data tugas berhasil diperbarui.');
    }

    public function updateProgress(Request $request, Task $task)
    {
        $user = Auth::user();
        if ($user->isStaff() && (int) $task->pic_user_id !== (int) $user->id) {
            abort(403, 'Anda hanya dapat memperbarui tugas milik sendiri.');
        }

        $data = $request->validate([
            'steps'        => 'nullable|array',
            'steps.*'      => 'integer|between:1,4',
            'progres'      => 'nullable|integer|min:0|max:100',
            'catatan'      => 'nullable|string|max:2000',
            'foto_selesai' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'foto_selesai.image' => 'Bukti penyelesaian harus berupa file gambar (JPG, PNG, atau WEBP).',
            'foto_selesai.max'   => 'Ukuran foto bukti penyelesaian maksimal 2 MB.',
        ]);

        if ($request->has('checklist_submitted') || $request->has('steps')) {
            $pct = min(4, count(array_unique($data['steps'] ?? []))) * 25;
        } else {
            $pct = (int) ($data['progres'] ?? $task->progres);
        }

        $status = $pct === 100 ? 'Selesai' : ($pct > 0 ? 'In Progress' : 'Pending');

        if ($status === 'Selesai') {
            if (!$request->hasFile('foto_selesai') && empty($task->foto_selesai)) {
                return back()->with('error', 'Wajib mengunggah foto bukti penyelesaian sebelum menandai tugas 100% Selesai.');
            }
            if (trim((string) ($data['catatan'] ?? $task->catatan ?? '')) === '') {
                return back()->with('error', 'Wajib mengisi catatan hasil penanganan sebelum menandai tugas 100% Selesai.');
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
            'completed_date' => $status === 'Selesai' ? now()->toDateString() : null,
        ]);

        return redirect()->route('tasks.index')->with('success', "Progres diperbarui otomatis menjadi {$pct}% ({$status}).");
    }

    public function destroy(Task $task)
    {
        abort_if(Auth::user()->isStaff(), 403);
        if ($task->foto_keluhan) {
            Storage::disk('public')->delete($task->foto_keluhan);
        }
        if ($task->foto_selesai) {
            Storage::disk('public')->delete($task->foto_selesai);
        }
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }

    public function exportCsv()
    {
        $tasks = Task::with(['pic', 'targetSatker'])->latest('tanggal')->get();
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => 'attachment; filename="Task_Manager_SIMONTU_UNSADA.csv"',
        ];

        $callback = function () use ($tasks) {
            $out = fopen('php://output', 'w');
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