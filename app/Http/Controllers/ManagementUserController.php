<?php

namespace App\Http\Controllers;

use App\Models\{Karyawan, Role, RoleUser, Satker, Task, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class ManagementUserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()->isAdmin(), 403);
    }

    public function users()
    {
        $this->ensureAdmin();
        $users = User::with(['karyawan', 'roleUser.role'])->orderBy('id')->get();
        $karyawan = Karyawan::with(['user.roleUser.role', 'user.roleUser.satker'])
            ->orderBy('id')
            ->get()
            ->filter(fn ($k) => !$k->user?->isPelapor())
            ->values();

        return view('management.users', compact('users', 'karyawan'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'uname'              => 'required|string|max:60|unique:users,uname',
            'password'           => 'required|string|min:4',
            'nama'               => 'required|string|max:120',
            'jabatan'            => 'nullable|string|max:150',
            'email'              => 'required|email|unique:users,email',
            'status'             => 'required|in:Aktif,Nonaktif',
            'nip'                => 'nullable|string|max:40|unique:karyawan,nip',
            'no_hp'              => 'nullable|string|max:25',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'status_kepegawaian' => 'nullable|in:Tetap,Kontrak,Honorer,Magang',
            'tanggal_masuk'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:500',
        ]);

        $user = User::create([
            'uname'    => trim($data['uname']),
            'password' => Hash::make($data['password']),
            'nama'     => trim($data['nama']),
            'email'    => trim($data['email']),
            'status'   => $data['status'],
        ]);

        Karyawan::create([
            'user_id'            => $user->id,
            'nama'               => trim($data['nama']),
            'jabatan'            => trim((string) ($data['jabatan'] ?? '')) ?: 'Staf Unit Kerja',
            'nip'                => $data['nip'] ?? null,
            'no_hp'              => $data['no_hp'] ?? null,
            'jenis_kelamin'      => $data['jenis_kelamin'] ?? null,
            'status_kepegawaian' => $data['status_kepegawaian'] ?: 'Tetap',
            'tanggal_masuk'      => $data['tanggal_masuk'] ?? null,
            'alamat'             => $data['alamat'] ?? null,
        ]);

        $defaultRole   = Role::where('nama_role', 'Staff')->first() ?? Role::first();
        $defaultSatker = Satker::where('kode_satker', '!=', 'EKSTERNAL')->orderBy('id')->first() ?? Satker::first();
        if ($defaultRole && $defaultSatker) {
            RoleUser::create([
                'user_id'   => $user->id,
                'role_id'   => $defaultRole->id,
                'satker_id' => $defaultSatker->id,
            ]);
        }

        return redirect()->route('mgmt.users')->with('success', 'User dan data karyawan berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $this->ensureAdmin();
        $karyawanId = $user->karyawan?->id;

        $data = $request->validate([
            'uname'              => 'required|string|max:60|unique:users,uname,' . $user->id,
            'password'           => 'nullable|string|min:4',
            'nama'               => 'required|string|max:120',
            'jabatan'            => 'nullable|string|max:150',
            'email'              => 'required|email|unique:users,email,' . $user->id,
            'status'             => 'required|in:Aktif,Nonaktif',
            'nip'                => 'nullable|string|max:40|unique:karyawan,nip,' . ($karyawanId ?? 'NULL'),
            'no_hp'              => 'nullable|string|max:25',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'status_kepegawaian' => 'nullable|in:Tetap,Kontrak,Honorer,Magang',
            'tanggal_masuk'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:500',
        ]);

        if ((int) $user->id === (int) Auth::id() && $data['status'] !== 'Aktif') {
            return back()->with('error', 'Akun yang sedang login tidak dapat dinonaktifkan.');
        }

        $upd = [
            'uname'  => trim($data['uname']),
            'nama'   => trim($data['nama']),
            'email'  => trim($data['email']),
            'status' => $data['status'],
        ];
        if (!empty($data['password'])) {
            $upd['password'] = Hash::make($data['password']);
        }
        $user->update($upd);

        if (!$user->isPelapor()) {
            $karyawanPayload = [
                'nama'    => trim($data['nama']),
                'jabatan' => trim((string) ($data['jabatan'] ?? '')) ?: ($user->karyawan?->jabatan ?: 'Staf Unit Kerja'),
            ];

            foreach (['nip', 'no_hp', 'jenis_kelamin', 'status_kepegawaian', 'tanggal_masuk', 'alamat'] as $field) {
                if ($request->has($field)) {
                    $karyawanPayload[$field] = $data[$field] ?? null;
                }
            }

            if (!$user->karyawan && empty($karyawanPayload['status_kepegawaian'])) {
                $karyawanPayload['status_kepegawaian'] = 'Tetap';
            }

            $user->karyawan()->updateOrCreate(
                ['user_id' => $user->id],
                $karyawanPayload
            );
        }

        return redirect()->route('mgmt.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function updateKaryawan(Request $request, Karyawan $karyawan)
    {
        $this->ensureAdmin();

        if ($karyawan->user?->isPelapor()) {
            return back()->with('error', 'Akun Pelapor tidak memiliki data karyawan internal.');
        }

        $data = $request->validate([
            'nama'               => 'required|string|max:120',
            'jabatan'            => 'required|string|max:150',
            'nip'                => 'nullable|string|max:40|unique:karyawan,nip,' . $karyawan->id,
            'no_hp'              => 'nullable|string|max:25',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'status_kepegawaian' => 'required|in:Tetap,Kontrak,Honorer,Magang',
            'tanggal_masuk'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:500',
        ]);

        $data['nama']    = trim($data['nama']);
        $data['jabatan'] = trim($data['jabatan']);

        $karyawan->update($data);

        if ($karyawan->user) {
            $karyawan->user->update(['nama' => $data['nama']]);
        }

        return redirect()->route('mgmt.users')->with('success', 'Detail karyawan berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $this->ensureAdmin();
        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }
        if (Task::where('pic_user_id', $user->id)->exists()) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki tugas aktif.');
        }

        $user->delete();
        return redirect()->route('mgmt.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    public function roles()
    {
        $this->ensureAdmin();
        $roles     = Role::orderBy('id')->get();
        $users     = User::orderBy('id')->get();
        $satkers   = Satker::orderBy('id')->get();
        $roleUsers = RoleUser::with(['user', 'role', 'satker'])->get();

        return view('management.roles', compact('roles', 'users', 'satkers', 'roleUsers'));
    }

    public function storeRole(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate(['nama_role' => 'required|string|max:50|unique:roles,nama_role']);
        Role::create(['nama_role' => trim($data['nama_role'])]);

        return redirect()->route('mgmt.roles')->with('success', 'Role baru berhasil ditambahkan.');
    }

    public function destroyRole(Role $role)
    {
        $this->ensureAdmin();
        if (RoleUser::where('role_id', $role->id)->exists()) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan.');
        }

        $role->delete();
        return redirect()->route('mgmt.roles')->with('success', 'Role berhasil dihapus.');
    }

    public function assignRoleUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'role_id'   => 'required|exists:roles,id',
            'satker_id' => 'required|exists:satkers,id',
        ]);

        $role = Role::find($data['role_id']);
        if ((int) $data['user_id'] === (int) Auth::id() && $role && $role->nama_role !== 'Admin') {
            return back()->with('error', 'Role akun Admin yang sedang login tidak dapat diubah.');
        }

        RoleUser::updateOrCreate(
            ['user_id' => $data['user_id']],
            ['role_id' => $data['role_id'], 'satker_id' => $data['satker_id']]
        );

        $targetUser = User::find($data['user_id']);
        if ($targetUser && $role && $role->nama_role !== 'Pelapor') {
            Karyawan::firstOrCreate(
                ['user_id' => $targetUser->id],
                [
                    'nama'               => $targetUser->nama,
                    'jabatan'            => 'Staf Unit Kerja',
                    'status_kepegawaian' => 'Tetap',
                ]
            );
        }

        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan role dan unit berhasil diperbarui.');
    }

    public function destroyRoleUser(RoleUser $roleUser)
    {
        $this->ensureAdmin();
        if ((int) $roleUser->user_id === (int) Auth::id()) {
            return back()->with('error', 'Pemetaan role akun yang sedang login tidak dapat dihapus.');
        }

        $roleUser->delete();
        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan role berhasil dihapus.');
    }

    public function satkers()
    {
        $this->ensureAdmin();
        $satkers = Satker::orderBy('id')->get();

        return view('management.satker', compact('satkers'));
    }

    public function storeSatker(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'kode_satker' => 'required|string|max:30|unique:satkers,kode_satker',
            'nama_satker' => 'required|string|max:150',
        ]);

        Satker::create([
            'kode_satker' => trim($data['kode_satker']),
            'nama_satker' => trim($data['nama_satker']),
        ]);

        return redirect()->route('mgmt.satker')->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    public function updateSatker(Request $request, Satker $satker)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'kode_satker' => 'required|string|max:30|unique:satkers,kode_satker,' . $satker->id,
            'nama_satker' => 'required|string|max:150',
        ]);

        $satker->update([
            'kode_satker' => trim($data['kode_satker']),
            'nama_satker' => trim($data['nama_satker']),
        ]);

        return redirect()->route('mgmt.satker')->with('success', 'Data unit kerja berhasil diperbarui.');
    }

    public function destroySatker(Satker $satker)
    {
        $this->ensureAdmin();
        if (RoleUser::where('satker_id', $satker->id)->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena masih digunakan oleh pengguna.');
        }
        if (Task::where('target_satker_id', $satker->id)->exists()) {
            return back()->with('error', 'Unit tidak dapat dihapus karena masih memiliki data tugas.');
        }

        $satker->delete();
        return redirect()->route('mgmt.satker')->with('success', 'Unit kerja berhasil dihapus.');
    }
}