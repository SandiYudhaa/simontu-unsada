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
        'jabatan',
        'no_hp',
        'jenis_kelamin',
        'status_kepegawaian',
        'tanggal_masuk',
        'alamat',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}