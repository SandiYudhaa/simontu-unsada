<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'uname',
        'password',
        'nama',
        'email',
        'foto_profil',
        'status',
        'active_session_id',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'active_session_id',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
    ];

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    public function roleUser()
    {
        return $this->hasOne(RoleUser::class);
    }

    public function roleUsers()
    {
        return $this->hasMany(RoleUser::class);
    }

    // Mengambil seluruh penugasan role milik pengguna tanpa mengulang kueri jika relasi sudah dimuat
    public function resolvedRoleUsers(): Collection
    {
        $assignments = $this->relationLoaded('roleUsers')
            ? $this->getRelation('roleUsers')
            : $this->roleUsers()->with(['role', 'satker'])->get();

        if ($assignments->isEmpty()) {
            $single = $this->relationLoaded('roleUser')
                ? $this->getRelation('roleUser')
                : $this->roleUser()->with(['role', 'satker'])->first();

            if ($single) {
                return collect([$single]);
            }
        }

        return $assignments;
    }

    // Mengambil penugasan role aktif sesuai pilihan sesi pengguna di halaman Pilih Role
    public function activeRoleUser(): ?RoleUser
    {
        $assignments = $this->resolvedRoleUsers();
        if ($assignments->isEmpty()) {
            return null;
        }

        if (Auth::check() && (int) Auth::id() === (int) $this->id) {
            $activeId = (int) session('active_role_user_id', 0);
            if ($activeId > 0) {
                $selected = $assignments->firstWhere('id', $activeId);
                if ($selected) {
                    return $selected;
                }
            }
        }

        $priority = [
            'Admin'   => 1,
            'Kepala'  => 2,
            'Staff'   => 3,
            'Pelapor' => 4,
        ];

        return $assignments
            ->sortBy(fn ($ru) => $priority[$ru->role?->nama_role ?? ''] ?? 50)
            ->first();
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'pic_user_id');
    }

    public function reportedTasks()
    {
        return $this->hasMany(Task::class, 'pelapor_user_id');
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function getFotoProfilUrlAttribute(): ?string
    {
        if (empty($this->foto_profil)) {
            return null;
        }

        if (str_starts_with($this->foto_profil, 'http://') || str_starts_with($this->foto_profil, 'https://')) {
            return $this->foto_profil;
        }

        return asset('storage/' . ltrim($this->foto_profil, '/'));
    }

    // Mengembalikan daftar unik seluruh nama role yang dimiliki pengguna
    public function getAllRoleNamesAttribute(): array
    {
        $priority = [
            'Admin'   => 1,
            'Kepala'  => 2,
            'Staff'   => 3,
            'Pelapor' => 4,
        ];

        $names = $this->resolvedRoleUsers()
            ->map(fn ($ru) => $ru->role?->nama_role)
            ->filter()
            ->unique()
            ->sortBy(fn ($name) => $priority[$name] ?? 50)
            ->values()
            ->all();

        return !empty($names) ? $names : ['Staff'];
    }

    // Mengembalikan label gabungan seluruh role pengguna
    public function getRoleNamesLabelAttribute(): string
    {
        return implode(', ', $this->all_role_names);
    }

    // Mengembalikan daftar unik seluruh ID satuan kerja yang dimiliki pengguna
    public function getAllSatkerIdsAttribute(): array
    {
        return $this->resolvedRoleUsers()
            ->pluck('satker_id')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values()
            ->all();
    }

    // Mengembalikan nama role yang sedang aktif pada sesi berjalan
    public function getRoleNameAttribute(): string
    {
        return $this->activeRoleUser()?->role?->nama_role ?? 'Staff';
    }

    public function getSatkerIdAttribute(): ?int
    {
        return $this->activeRoleUser()?->satker_id;
    }

    public function getSatkerNameAttribute(): string
    {
        return $this->activeRoleUser()?->satker?->nama_satker ?? 'Unit belum diatur';
    }

    public function getSatkerKodeAttribute(): string
    {
        return $this->activeRoleUser()?->satker?->kode_satker ?? 'Unit belum diatur';
    }

    // Memeriksa apakah pengguna memiliki role tertentu di antara seluruh role terdaftarnya
    public function hasRole(string $role): bool
    {
        return in_array($role, $this->all_role_names, true);
    }

    // Memeriksa apakah pengguna memiliki minimal satu role dari daftar role yang diizinkan
    public function hasAnyRole(array $roles): bool
    {
        $owned = $this->all_role_names;
        foreach ($roles as $role) {
            if (in_array($role, $owned, true)) {
                return true;
            }
        }

        return false;
    }

    // Memeriksa apakah role aktif saat ini cocok dengan salah satu role yang diizinkan
    public function hasActiveRole(array $roles): bool
    {
        $active = $this->role_name;
        if (in_array($active, $roles, true)) {
            return true;
        }

        // Role kustom non-Pelapor (mis. Security/KTIK) diberikan akses setara Staff agar tidak terkena 403
        $isCustomInternal = !in_array($active, ['Admin', 'Kepala', 'Staff', 'Pelapor'], true);
        if ($isCustomInternal && in_array('Staff', $roles, true)) {
            return true;
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->role_name === 'Admin';
    }

    public function isKepala(): bool
    {
        return $this->role_name === 'Kepala';
    }

    public function isPelapor(): bool
    {
        return $this->role_name === 'Pelapor';
    }

    public function isStaff(): bool
    {
        return $this->role_name === 'Staff'
            || !in_array($this->role_name, ['Admin', 'Kepala', 'Pelapor'], true);
    }

    // Memeriksa apakah role aktif saat ini termasuk role internal
    public function isInternal(): bool
    {
        return $this->role_name !== 'Pelapor';
    }

    // Memeriksa apakah pengguna tidak memiliki role internal sama sekali (khusus Pelapor)
    public function isOnlyPelapor(): bool
    {
        $owned = $this->all_role_names;
        $hasNonPelapor = collect($owned)->contains(fn ($r) => $r !== 'Pelapor');

        return !$hasNonPelapor && in_array('Pelapor', $owned, true);
    }
}