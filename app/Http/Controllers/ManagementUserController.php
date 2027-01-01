<?php

namespace App\Http\Controllers;

use App\Models\{ActivityLog, Karyawan, MasterReferensi, Role, RoleUser, Satker, Task, User};
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

// Controller administrasi untuk mengelola data Pengguna, Karyawan, Role, Satuan Kerja (Unit), serta Data Master Referensi.
class ManagementUserController extends Controller
{
    // Menangani proses logika untuk fungsi ensureAdmin
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()->isAdmin(), 403);
    }

    // Mengubah nilai string kosong menjadi null sebelum validasi unique dijalankan
    private function normalizeNullableInput(Request $request, array $fields): void
    {
        $merged = [];
        foreach ($fields as $field) {
            if ($request->has($field)) {
                $val = trim((string) $request->input($field, ''));
                $merged[$field] = $val !== '' ? $val : null;
            }
        }
        if (!empty($merged)) {
            $request->merge($merged);
        }
    }

    // Menangani proses logika untuk fungsi users
    public function users()
    {
        $this->ensureAdmin();
        $users = User::with(['karyawan', 'roleUsers.role', 'roleUsers.satker', 'roleUser.role'])->orderBy('id')->get();
        $karyawan = Karyawan::with(['user.roleUsers.role', 'user.roleUsers.satker', 'user.roleUser.role', 'user.roleUser.satker'])
            ->orderBy('id')
            ->get()
            ->filter(fn ($k) => !$k->user?->isOnlyPelapor())
            ->values();

        $satkers = Satker::where('kode_satker', '!=', 'EKSTERNAL')
            ->orderBy('nama_satker')
            ->get();

        return view('management.users', compact('users', 'karyawan', 'satkers'));
    }

    // Memvalidasi dan menyimpan data baru melalui metode storeUser
    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $this->normalizeNullableInput($request, ['nip', 'nik_karyawan', 'no_hp', 'jenis_kelamin', 'tanggal_masuk', 'alamat']);

        $data = $request->validate([
            'uname'              => 'required|string|max:60|unique:users,uname',
            'password'           => 'required|string|min:4',
            'nama'               => 'required|string|max:120',
            'jabatan'            => 'nullable|string|max:150',
            'email'              => 'required|email|unique:users,email',
            'status'             => 'required|in:Aktif,Nonaktif',
            'nip'                => 'nullable|string|max:40|unique:karyawan,nip',
            'nik_karyawan'       => 'nullable|string|max:40|unique:karyawan,nik_karyawan',
            'no_hp'              => 'nullable|string|max:25',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'status_kepegawaian' => 'nullable|in:Tetap,Kontrak,Honorer,Magang',
            'tanggal_masuk'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:500',
        ], [
            'uname.required'        => 'Username wajib diisi.',
            'uname.unique'          => 'Username tersebut sudah digunakan oleh pengguna lain.',
            'password.required'     => 'Kata sandi wajib diisi.',
            'password.min'          => 'Kata sandi minimal 4 karakter.',
            'nama.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Email tersebut sudah terdaftar pada akun lain.',
            'nip.unique'            => 'NIP tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIP yang berbeda.',
            'nik_karyawan.unique'   => 'NIK Karyawan tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIK Karyawan yang berbeda.',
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
            'nik_karyawan'       => $data['nik_karyawan'] ?? null,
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

        ActivityLog::record('Tambah', 'Manajemen Pengguna', "Menambahkan pengguna baru {$request->nama} ({$request->uname}).", $request->uname);

        return redirect()->route('mgmt.users')->with('success', 'User dan data karyawan berhasil ditambahkan.');
    }

    // Memvalidasi dan memperbarui data melalui metode updateUser
    public function updateUser(Request $request, User $user)
    {
        $this->ensureAdmin();
        $karyawanId = $user->karyawan?->id;
        $this->normalizeNullableInput($request, ['nip', 'nik_karyawan', 'no_hp', 'jenis_kelamin', 'tanggal_masuk', 'alamat']);

        $data = $request->validate([
            'uname'              => 'required|string|max:60|unique:users,uname,' . $user->id,
            'password'           => 'nullable|string|min:4',
            'nama'               => 'required|string|max:120',
            'jabatan'            => 'nullable|string|max:150',
            'email'              => 'required|email|unique:users,email,' . $user->id,
            'status'             => 'required|in:Aktif,Nonaktif',
            'nip'                => ['nullable', 'string', 'max:40', Rule::unique('karyawan', 'nip')->ignore($karyawanId)],
            'nik_karyawan'       => ['nullable', 'string', 'max:40', Rule::unique('karyawan', 'nik_karyawan')->ignore($karyawanId)],
            'no_hp'              => 'nullable|string|max:25',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'status_kepegawaian' => 'nullable|in:Tetap,Kontrak,Honorer,Magang',
            'tanggal_masuk'      => 'nullable|date',
            'alamat'             => 'nullable|string|max:500',
        ], [
            'uname.required'        => 'Username wajib diisi.',
            'uname.unique'          => 'Username tersebut sudah digunakan oleh pengguna lain.',
            'password.min'          => 'Kata sandi baru minimal 4 karakter.',
            'nama.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Alamat email wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.unique'          => 'Email tersebut sudah terdaftar pada akun lain.',
            'nip.unique'            => 'NIP tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIP yang berbeda.',
            'nik_karyawan.unique'   => 'NIK Karyawan tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIK Karyawan yang berbeda.',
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

        if (!$user->isOnlyPelapor()) {
            $karyawanPayload = [
                'nama'    => trim($data['nama']),
                'jabatan' => trim((string) ($data['jabatan'] ?? '')) ?: ($user->karyawan?->jabatan ?: 'Staf Unit Kerja'),
            ];

            foreach (['nip', 'nik_karyawan', 'no_hp', 'jenis_kelamin', 'status_kepegawaian', 'tanggal_masuk', 'alamat'] as $field) {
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

        ActivityLog::record('Edit', 'Manajemen Pengguna', "Memperbarui data pengguna {$user->nama} ({$user->uname}).", $user->uname);

        return redirect()->route('mgmt.users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Memvalidasi dan memperbarui data melalui metode updateKaryawan
    public function updateKaryawan(Request $request, Karyawan $karyawan)
    {
        $this->ensureAdmin();

        if ($karyawan->user?->isOnlyPelapor()) {
            return back()->with('error', 'Akun Pelapor tidak memiliki data karyawan internal.');
        }

        $this->normalizeNullableInput($request, [
            'nip', 'nik_karyawan', 'nidn', 'gelar_depan', 'gelar_belakang',
            'email_kampus', 'home_base', 'jabatan', 'jabatan_struktural',
            'jabatan_fungsional', 'tempat_lahir', 'tanggal_lahir', 'agama',
            'alamat', 'no_hp', 'status_pegawai', 'jenis_pegawai', 'golongan',
            'tanggal_masuk', 'nik_ktp', 'npwp', 'nama_bank', 'nomor_rekening', 'nama_rekening',
        ]);

        $data = $request->validate([
            'nip'                => ['nullable', 'string', 'max:40', Rule::unique('karyawan', 'nip')->ignore($karyawan->id)],
            'nik_karyawan'       => ['nullable', 'string', 'max:40', Rule::unique('karyawan', 'nik_karyawan')->ignore($karyawan->id)],
            'nidn'               => 'nullable|string|max:40',
            'nama'               => 'required|string|max:120',
            'gelar_depan'        => 'nullable|string|max:50',
            'gelar_belakang'     => 'nullable|string|max:80',
            'jenis_kelamin'      => 'nullable|in:Laki-laki,Perempuan',
            'email_kampus'       => 'nullable|email|max:150',
            'email_pribadi'      => 'required|email|max:150',
            'home_base'          => 'nullable|string|max:150',
            'jabatan'            => 'nullable|string|max:150',
            'jabatan_struktural' => 'nullable|string|max:150',
            'jabatan_fungsional' => 'nullable|string|max:80',
            'tempat_lahir'       => 'nullable|string|max:100',
            'tanggal_lahir'      => 'nullable|date',
            'agama'              => 'nullable|string|max:30',
            'alamat'             => 'nullable|string|max:500',
            'no_hp'              => 'nullable|string|max:25',
            'status_pegawai'     => 'nullable|string|max:40',
            'status_kepegawaian' => 'required|in:Tetap,Kontrak,Honorer,Magang',
            'jenis_pegawai'      => 'nullable|string|max:80',
            'golongan'           => 'nullable|string|max:60',
            'tanggal_masuk'      => 'nullable|date',
            'nik_ktp'            => ['nullable', 'string', 'max:25', Rule::unique('karyawan', 'nik_ktp')->ignore($karyawan->id)],
            'npwp'               => 'nullable|string|max:35',
            'nama_bank'          => 'nullable|string|max:80',
            'nomor_rekening'     => 'nullable|string|max:50',
            'nama_rekening'      => 'nullable|string|max:150',
        ], [
            'nip.unique'                  => 'NIP tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIP yang berbeda.',
            'nik_karyawan.unique'         => 'NIK Karyawan tersebut sudah digunakan oleh karyawan lain. Silakan gunakan NIK Karyawan yang berbeda.',
            'nik_ktp.unique'              => 'NIK KTP tersebut sudah terdaftar pada karyawan lain. Silakan periksa kembali nomor KTP.',
            'nama.required'               => 'Nama lengkap karyawan wajib diisi.',
            'email_kampus.email'          => 'Format email kampus tidak valid.',
            'email_pribadi.required'      => 'Email pribadi wajib diisi.',
            'email_pribadi.email'         => 'Format email pribadi tidak valid.',
            'status_kepegawaian.required' => 'Status kepegawaian wajib dipilih.',
            'tanggal_lahir.date'          => 'Format tanggal lahir tidak valid.',
            'tanggal_masuk.date'          => 'Format tanggal masuk tidak valid.',
        ]);

        foreach ([
            'nip', 'nik_karyawan', 'nidn', 'nama', 'gelar_depan', 'gelar_belakang',
            'email_kampus', 'email_pribadi', 'home_base', 'jabatan',
            'jabatan_struktural', 'jabatan_fungsional', 'tempat_lahir',
            'agama', 'alamat', 'no_hp', 'status_pegawai', 'jenis_pegawai',
            'golongan', 'nik_ktp', 'npwp', 'nama_bank', 'nomor_rekening', 'nama_rekening',
        ] as $field) {
            if (array_key_exists($field, $data)) {
                $val = trim((string) ($data[$field] ?? ''));
                $data[$field] = $val !== '' ? $val : null;
            }
        }

        $data['jabatan'] = $data['jabatan']
            ?: ($data['jabatan_struktural'] ?: ($karyawan->jabatan ?: 'Staf Unit Kerja'));
        $data['status_pegawai'] = $data['status_pegawai'] ?: 'Aktif';

        $karyawan->update($data);

        if ($karyawan->user) {
            $karyawan->user->update(['nama' => $data['nama']]);
        }

        $karyawan->loadMissing('user');
        $empNama = $karyawan->user?->nama ?: 'Karyawan';
        ActivityLog::record('Edit', 'Manajemen Pengguna', "Memperbarui detail data kepegawaian {$empNama}.", $empNama);

        return redirect()->route('mgmt.users')->with('success', 'Detail data karyawan berhasil diperbarui.');
    }

    // Menghapus data terpilih melalui metode destroyUser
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
        ActivityLog::record('Hapus', 'Manajemen Pengguna', "Menghapus akun pengguna {$user->nama} ({$user->uname}).", $user->uname);

        return redirect()->route('mgmt.users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // Menangani proses logika untuk fungsi roles
    public function roles()
    {
        $this->ensureAdmin();
        $roles     = Role::orderBy('id')->get();
        $users     = User::orderBy('id')->get();
        $satkers   = Satker::orderBy('id')->get();
        $roleUsers = RoleUser::with(['user', 'role', 'satker'])
            ->orderBy('user_id')
            ->orderBy('id')
            ->get();

        return view('management.roles', compact('roles', 'users', 'satkers', 'roleUsers'));
    }

    // Memvalidasi dan menyimpan data baru melalui metode storeRole
    public function storeRole(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'nama_role' => 'required|string|max:50|unique:roles,nama_role',
        ], [
            'nama_role.required' => 'Nama role wajib diisi.',
            'nama_role.unique'   => 'Nama role tersebut sudah terdaftar.',
        ]);
        Role::create(['nama_role' => trim($data['nama_role'])]);

        ActivityLog::record('Tambah', 'Role', "Menambahkan role baru: {$request->nama_role}.", $request->nama_role);

        return redirect()->route('mgmt.roles')->with('success', 'Role baru berhasil ditambahkan.');
    }

    // Menghapus data terpilih melalui metode destroyRole
    public function destroyRole(Role $role)
    {
        $this->ensureAdmin();
        if (RoleUser::where('role_id', $role->id)->exists()) {
            return back()->with('error', 'Role tidak dapat dihapus karena masih digunakan.');
        }

        $role->delete();
        ActivityLog::record('Hapus', 'Role', "Menghapus role: {$role->nama_role}.", $role->nama_role);

        return redirect()->route('mgmt.roles')->with('success', 'Role berhasil dihapus.');
    }

    // Menambahkan role baru untuk pengguna atau memperbarui penetapan role tertentu
    public function assignRoleUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'role_user_id' => 'nullable|integer|exists:role_users,id',
            'user_id'      => 'required|exists:users,id',
            'role_id'      => 'required|exists:roles,id',
            'satker_id'    => 'required|exists:satkers,id',
        ]);

        if (!empty($data['role_user_id'])) {
            $existingRoleUser = RoleUser::findOrFail((int) $data['role_user_id']);
            return $this->updateRoleUser($request, $existingRoleUser);
        }

        $alreadyExists = RoleUser::where('user_id', $data['user_id'])
            ->where('role_id', $data['role_id'])
            ->where('satker_id', $data['satker_id'])
            ->exists();

        if ($alreadyExists) {
            return back()->with('error', 'Pengguna tersebut sudah memiliki kombinasi role dan unit kerja yang sama.');
        }

        RoleUser::create([
            'user_id'   => (int) $data['user_id'],
            'role_id'   => (int) $data['role_id'],
            'satker_id' => (int) $data['satker_id'],
        ]);

        $role       = Role::find($data['role_id']);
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

        $mappedUser = User::find($request->user_id);
        $mappedRole = Role::find($request->role_id);
        $uNama = $mappedUser?->nama ?: 'Pengguna';
        $rNama = $mappedRole?->nama_role ?: 'Role';
        ActivityLog::record('Tambah', 'Role', "Menambahkan role {$rNama} untuk pengguna {$uNama}.", $uNama);

        return redirect()->route('mgmt.roles')->with('success', 'Role baru berhasil ditambahkan untuk pengguna.');
    }

    // Memperbarui satu baris pemetaan role dan unit kerja milik pengguna tanpa menimpa role lainnya
    public function updateRoleUser(Request $request, RoleUser $roleUser)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'user_id'   => 'required|exists:users,id',
            'role_id'   => 'required|exists:roles,id',
            'satker_id' => 'required|exists:satkers,id',
        ]);

        $newRole = Role::find($data['role_id']);
        $oldRole = $roleUser->role;

        if ((int) $roleUser->user_id === (int) Auth::id() && $oldRole?->nama_role === 'Admin') {
            $removingAdminFromSelf = (int) $data['user_id'] !== (int) Auth::id()
                || ($newRole && $newRole->nama_role !== 'Admin');

            if ($removingAdminFromSelf) {
                $otherAdminCount = RoleUser::where('user_id', Auth::id())
                    ->where('id', '!=', $roleUser->id)
                    ->whereHas('role', fn ($q) => $q->where('nama_role', 'Admin'))
                    ->count();

                if ($otherAdminCount === 0) {
                    return back()->with('error', 'Role Admin utama pada akun yang sedang login tidak dapat dicabut.');
                }
            }
        }

        $duplicate = RoleUser::where('user_id', $data['user_id'])
            ->where('role_id', $data['role_id'])
            ->where('satker_id', $data['satker_id'])
            ->where('id', '!=', $roleUser->id)
            ->exists();

        if ($duplicate) {
            return back()->with('error', 'Kombinasi pengguna, role, dan unit kerja tersebut sudah terdaftar.');
        }

        $roleUser->update([
            'user_id'   => (int) $data['user_id'],
            'role_id'   => (int) $data['role_id'],
            'satker_id' => (int) $data['satker_id'],
        ]);

        $targetUser = User::find($data['user_id']);
        if ($targetUser && $newRole && $newRole->nama_role !== 'Pelapor') {
            Karyawan::firstOrCreate(
                ['user_id' => $targetUser->id],
                [
                    'nama'               => $targetUser->nama,
                    'jabatan'            => 'Staf Unit Kerja',
                    'status_kepegawaian' => 'Tetap',
                ]
            );
        }

        $roleUser->load(['user', 'role', 'satker']);
        $uNama = $roleUser->user?->nama ?: 'Pengguna';
        $rNama = $roleUser->role?->nama_role ?: 'Role';
        ActivityLog::record('Edit', 'Role', "Memperbarui pemetaan role {$rNama} untuk pengguna {$uNama}.", $uNama);

        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan role dan unit berhasil diperbarui.');
    }

    // Menghapus satu baris pemetaan role milik pengguna
    public function destroyRoleUser(RoleUser $roleUser)
    {
        $this->ensureAdmin();

        if ((int) $roleUser->user_id === (int) Auth::id() && $roleUser->role?->nama_role === 'Admin') {
            $otherAdminCount = RoleUser::where('user_id', Auth::id())
                ->where('id', '!=', $roleUser->id)
                ->whereHas('role', fn ($q) => $q->where('nama_role', 'Admin'))
                ->count();

            if ($otherAdminCount === 0) {
                return back()->with('error', 'Role Admin utama pada akun yang sedang login tidak dapat dihapus.');
            }
        }

        $roleUser->delete();
        $uNama = $roleUser->user?->nama ?: 'Pengguna';
        $rNama = $roleUser->role?->nama_role ?: 'Role';
        ActivityLog::record('Hapus', 'Role', "Menghapus pemetaan role {$rNama} dari pengguna {$uNama}.", $uNama);

        return redirect()->route('mgmt.roles')->with('success', 'Pemetaan role berhasil dihapus.');
    }

    // Menangani proses logika untuk fungsi satkers
    public function satkers()
    {
        $this->ensureAdmin();
        $satkers = Satker::orderBy('id')->get();

        return view('management.satker', compact('satkers'));
    }

    // Memvalidasi dan menyimpan data baru melalui metode storeSatker
    public function storeSatker(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'kode_satker' => 'required|string|max:30|unique:satkers,kode_satker',
            'nama_satker' => 'required|string|max:150',
        ], [
            'kode_satker.required' => 'Kode unit kerja wajib diisi.',
            'kode_satker.unique'   => 'Kode unit kerja tersebut sudah digunakan.',
            'nama_satker.required' => 'Nama unit kerja wajib diisi.',
        ]);

        Satker::create([
            'kode_satker' => trim($data['kode_satker']),
            'nama_satker' => trim($data['nama_satker']),
        ]);

        ActivityLog::record('Tambah', 'Unit Kerja', "Menambahkan unit kerja {$request->nama_satker} ({$request->kode_satker}).", $request->nama_satker);

        return redirect()->route('mgmt.satker')->with('success', 'Unit kerja berhasil ditambahkan.');
    }

    // Memvalidasi dan memperbarui data melalui metode updateSatker
    public function updateSatker(Request $request, Satker $satker)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'kode_satker' => 'required|string|max:30|unique:satkers,kode_satker,' . $satker->id,
            'nama_satker' => 'required|string|max:150',
        ], [
            'kode_satker.required' => 'Kode unit kerja wajib diisi.',
            'kode_satker.unique'   => 'Kode unit kerja tersebut sudah digunakan.',
            'nama_satker.required' => 'Nama unit kerja wajib diisi.',
        ]);

        $satker->update([
            'kode_satker' => trim($data['kode_satker']),
            'nama_satker' => trim($data['nama_satker']),
        ]);

        ActivityLog::record('Edit', 'Unit Kerja', "Memperbarui unit kerja {$satker->nama_satker} ({$satker->kode_satker}).", $satker->nama_satker);

        return redirect()->route('mgmt.satker')->with('success', 'Data unit kerja berhasil diperbarui.');
    }

    // Menghapus data terpilih melalui metode destroySatker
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
        ActivityLog::record('Hapus', 'Unit Kerja', "Menghapus unit kerja {$satker->nama_satker} ({$satker->kode_satker}).", $satker->nama_satker);

        return redirect()->route('mgmt.satker')->with('success', 'Unit kerja berhasil dihapus.');
    }

    // Menangani proses logika untuk fungsi referensi
    public function referensi()
    {
        $this->ensureAdmin();
        $items = MasterReferensi::orderBy('grup')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('management.referensi', compact('items'));
    }

    // Memvalidasi dan menyimpan data baru melalui metode storeReferensi
    public function storeReferensi(Request $request)
    {
        $this->ensureAdmin();
        $validGroups = array_keys(MasterReferensi::GRUP_LABELS);

        $data = $request->validate([
            'grup'       => ['required', 'string', Rule::in($validGroups)],
            'nama'       => [
                'required',
                'string',
                'max:120',
                Rule::unique('master_referensi', 'nama')->where(fn ($q) => $q->where('grup', $request->input('grup'))),
            ],
            'keterangan' => 'nullable|string|max:255',
            'urutan'     => 'required|integer|min:1|max:999',
            'aktif'      => 'required|in:0,1',
        ], [
            'nama.unique' => 'Nama item sudah terdaftar pada kelompok master tersebut.',
        ]);

        MasterReferensi::create([
            'grup'       => $data['grup'],
            'nama'       => trim($data['nama']),
            'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
            'urutan'     => (int) $data['urutan'],
            'aktif'      => (bool) ((int) $data['aktif']),
        ]);

        $grupLabel = MasterReferensi::GRUP_LABELS[$data['grup']] ?? $data['grup'];
        ActivityLog::record('Tambah', 'Data Master', "Menambahkan data master {$grupLabel}: " . trim($data['nama']) . ".", trim($data['nama']));

        return redirect()
            ->route('mgmt.referensi', ['grup' => $data['grup']])
            ->with('success', 'Data master berhasil ditambahkan.');
    }

    // Memvalidasi dan memperbarui data melalui metode updateReferensi
    public function updateReferensi(Request $request, MasterReferensi $referensi)
    {
        $this->ensureAdmin();
        $validGroups = array_keys(MasterReferensi::GRUP_LABELS);

        $data = $request->validate([
            'grup'       => ['required', 'string', Rule::in($validGroups)],
            'nama'       => [
                'required',
                'string',
                'max:120',
                Rule::unique('master_referensi', 'nama')
                    ->where(fn ($q) => $q->where('grup', $request->input('grup')))
                    ->ignore($referensi->id),
            ],
            'keterangan' => 'nullable|string|max:255',
            'urutan'     => 'required|integer|min:1|max:999',
            'aktif'      => 'required|in:0,1',
        ], [
            'nama.unique' => 'Nama item sudah terdaftar pada kelompok master tersebut.',
        ]);

        $referensi->update([
            'grup'       => $data['grup'],
            'nama'       => trim($data['nama']),
            'keterangan' => trim((string) ($data['keterangan'] ?? '')) ?: null,
            'urutan'     => (int) $data['urutan'],
            'aktif'      => (bool) ((int) $data['aktif']),
        ]);

        $grupLabel = MasterReferensi::GRUP_LABELS[$data['grup']] ?? $data['grup'];
        ActivityLog::record('Edit', 'Data Master', "Memperbarui data master {$grupLabel}: " . trim($data['nama']) . ".", trim($data['nama']));

        return redirect()
            ->route('mgmt.referensi', ['grup' => $data['grup']])
            ->with('success', 'Data master berhasil diperbarui.');
    }

    // Menghapus data terpilih melalui metode destroyReferensi
    public function destroyReferensi(MasterReferensi $referensi)
    {
        $this->ensureAdmin();
        $grup = $referensi->grup;
        $namaItem = $referensi->nama;
        $grupLabel = MasterReferensi::GRUP_LABELS[$grup] ?? $grup;
        $referensi->delete();

        ActivityLog::record('Hapus', 'Data Master', "Menghapus data master {$grupLabel}: {$namaItem}.", $namaItem);

        return redirect()
            ->route('mgmt.referensi', ['grup' => $grup])
            ->with('success', 'Data master berhasil dihapus.');
    }
}