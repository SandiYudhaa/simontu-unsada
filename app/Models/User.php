<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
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

    public function activeRoleUser(): ?RoleUser
    {
        $default = $this->roleUser;
        if (Auth::check() && (int) Auth::id() === (int) $this->id) {
            $activeId = session('active_role_user_id');
            if ($activeId && (int) ($default?->id ?? 0) !== (int) $activeId) {
                $selected = $this->roleUsers()->with(['role', 'satker'])->find($activeId);
                if ($selected) {
                    return $selected;
                }
            }
        }

        return $default;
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
        return $this->role_name === 'Staff';
    }
}