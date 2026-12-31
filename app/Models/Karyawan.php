<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';

    protected $fillable = [
        'user_id',
        'nip',
        'nidn',
        'nama',
        'gelar_depan',
        'gelar_belakang',
        'jabatan',
        'jabatan_struktural',
        'jabatan_fungsional',
        'golongan',
        'home_base',
        'jenis_pegawai',
        'status_pegawai',
        'status_kepegawaian',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'email_kampus',
        'email_pribadi',
        'no_hp',
        'tanggal_masuk',
        'alamat',
        'nik_ktp',
        'npwp',
        'nama_bank',
        'nomor_rekening',
        'nama_rekening',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNamaLengkapGelarAttribute(): string
    {
        $parts = [];
        $depan = trim((string) ($this->gelar_depan ?? ''));
        $nama = trim((string) ($this->nama ?? ''));
        $belakang = trim((string) ($this->gelar_belakang ?? ''));

        if ($depan !== '') {
            $parts[] = $depan;
        }
        if ($nama !== '') {
            $parts[] = $nama;
        }

        $base = implode(' ', $parts);
        if ($belakang !== '') {
            return $base !== '' ? ($base . ', ' . $belakang) : $belakang;
        }

        return $base;
    }
}