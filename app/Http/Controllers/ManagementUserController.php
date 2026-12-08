<?php

namespace App\Http\Controllers;

use App\Models\{User, Karyawan, Role, Satker, RoleUser, Task};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ManagementUserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()->isAdmin(), 403);
    }

    // 1. Tabel User & Tabel Karyawan
    public function users()
    {
        $this->ensureAdmin();
        $users = User::with('karyawan')->orderBy('id')->get();
        $karyawan = Karyawan::with('user.roleUser.role')->orderBy('id')->get()->filter(fn ($k) => !$k->user?->isPelapor())->values();
        return view('management.users', compact('users', 'karyawan'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'uname'    => 'required|string|max:60|unique:users,uname',
            'password' => 'required|string|min:4',
            'nama'     => 'required|string|max:120',
            'jabatan'  => 'nullable|string|max:150',
            'email'    => 'required|email|unique:users,email',
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        $user = User::create([
            'uname'    => $data['uname'],
            'password' => Hash::make($data['password']),
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'status'   => $data['status'],
        ]);

        Karyawan::create([
            'user_id' => $user->id,
            'nama'    => $data['nama'],
            'jabatan' => $data['jabatan'] ?: 'Staf Unit Kerja',
        ]);

        $defaultRole = Role::where('nama_role', 'Staff')->first() ?? Role::first();
        $defaultSatker = Satker::first();
        if ($defaultRole && $defaultSatker) {
            RoleUser::create([
                'user_id'   => $user->id,
                'role_id'   => $defaultRole->id,
                'satker_id' => $defaultSatker->id,
            ]);
        }

        return redirect()->route('mgmt.users')->with('success', 'User & Karyawan berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'uname'    => 'required|string|max:60|unique:users,uname,' . $user->id,
            'password' => 'nullable|string|min:4',
            'nama'     => 'required|string|max:120',
            'jabatan'  => 'nullable|string|max:150',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'status'   => 'required|in:Aktif,Nonaktif',
        ]);

        $upd = [
            'uname'  => $data['uname'],
            'nama'   => $data['nama'],
            'email'  => $data['email'],
            'status' => $data['status'],
        ];
        if (!empty($data['password'])) {
            $upd['password'] = Hash::make($data['password']);
        }
        $user->update($upd);

        $user->karyawan()->updateOrCreate(
            ['user_id' => $user->id],
            ['nama' => $data['nama'], 'jabatan' => $data['jabatan'] ?: 'Staf Unit Kerja']
        );

        return redirect()->route('mgmt.users')->with('success', 'Data User & Karyawan diperbarui.');
    }

    public function destroyUser(User $user)
    {
        $this->ensureAdmin();
        if ((int) $user->id === (int) Auth::id()) {
            return back()->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }
        if (Task::where('pic_user_id', $user->id)->exists()) {
            return back()->with('error', 'User tidak dapat dihapus karena masih memiliki tugas pada Task Manager.');
        }
        $user->delete();
        return redirect()->route('mgmt.users')->with('success', 'User berhasil dihapus.');
    }

    // 2. Role Manager & Role User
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
        Role::create($data);
        return redirect()->route('mgmt.roles')->with('success', 'Role baru berhasil ditambahkan.');
    }

    public function destroyRole(Role $role)
    {
        $this->ensureAdmin();
        if (RoleUser::where('role_id', $role->id)->exists()) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh pengguna.');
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

        RoleUser::updateOrCreate(
            ['user_id' => $data['user_id']],
            ['role_id' => $data['role_id'], 'satker_id' => $data['satker_id']]
        );
        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan Role User & Satker diperbarui.');
    }

    public function destroyRoleUser(RoleUser $roleUser)
    {
        $this->ensureAdmin();
        $roleUser->delete();
        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan Role User dihapus.');
    }

    // 3. Manage Satker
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
        Satker::create($data);
        return redirect()->route('mgmt.satker')->with('success', 'Satker baru berhasil ditambahkan.');
    }

    public function updateSatker(Request $request, Satker $satker)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'kode_satker' => 'required|string|max:30|unique:satkers,kode_satker,' . $satker->id,
            'nama_satker' => 'required|string|max:150',
        ]);
        $satker->update($data);
        return redirect()->route('mgmt.satker')->with('success', 'Data Satker berhasil diperbarui.');
    }

    public function destroySatker(Satker $satker)
    {
        $this->ensureAdmin();
        if (RoleUser::where('satker_id', $satker->id)->exists()) {
            return back()->with('error', 'Satker tidak dapat dihapus karena masih terhubung ke penugasan role user.');
        }
        $satker->delete();
        return redirect()->route('mgmt.satker')->with('success', 'Satker berhasil dihapus.');
    }
}