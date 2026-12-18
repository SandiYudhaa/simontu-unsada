<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'tanggal', 'jenis', 'sub_kategori', 'judul', 'deskripsi', 'lokasi',
        'target_satker_id', 'kode_tiket', 'pic_user_id', 'pelapor_user_id',
        'instansi_pelapor', 'deadline', 'prioritas', 'progres', 'status',
        'completed_date', 'catatan', 'foto_keluhan', 'foto_selesai', 'dibaca_at',
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'deadline'       => 'date',
        'completed_date' => 'date',
        'dibaca_at'      => 'datetime',
        'progres'        => 'integer',
    ];

    protected $appends = ['foto_keluhan_url', 'foto_selesai_url'];

    public function getFotoKeluhanUrlAttribute(): ?string
    {
        return $this->foto_keluhan ? asset('storage/' . ltrim($this->foto_keluhan, '/')) : null;
    }

    public function getFotoSelesaiUrlAttribute(): ?string
    {
        return $this->foto_selesai ? asset('storage/' . ltrim($this->foto_selesai, '/')) : null;
    }

    public function targetSatker()
    {
        return $this->belongsTo(Satker::class, 'target_satker_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_user_id');
    }

    public function pic()
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public static function syncOverdueTasks(): int
    {
        return static::whereIn('status', ['Pending', 'In Progress'])
            ->whereNotNull('deadline')
            ->whereDate('deadline', '<', now('Asia/Jakarta')->toDateString())
            ->update(['status' => 'Terlambat']);
    }
}