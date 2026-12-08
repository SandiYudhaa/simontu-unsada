<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['uname', 'password', 'nama', 'email', 'status'];
    protected $hidden   = ['password', 'remember_token'];

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    public function roleUser()
    {
        return $this->hasOne(RoleUser::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'pic_user_id');
    }

    public function getRoleNameAttribute(): string
    {
        return $this->roleUser?->role?->nama_role ?? 'Staff';
    }

    public function getSatkerIdAttribute(): ?int
    {
        return $this->roleUser?->satker_id;
    }

    public function getSatkerNameAttribute(): string
    {
        return $this->roleUser?->satker?->nama_satker ?? 'UPT IJK';
    }

    public function getSatkerKodeAttribute(): string
    {
        return $this->roleUser?->satker?->kode_satker ?? 'UPT IJK';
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