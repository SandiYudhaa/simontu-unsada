<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'tanggal', 'jenis', 'judul', 'lokasi', 'target_satker_id',
        'kode_tiket', 'pic_user_id', 'pelapor_user_id', 'instansi_pelapor',
        'deadline', 'prioritas', 'progres', 'status', 'completed_date', 'catatan'
    ];

    protected $casts = [
        'tanggal'        => 'date',
        'deadline'       => 'date',
        'completed_date' => 'date',
    ];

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
            ->whereDate('deadline', '<', now()->toDateString())
            ->update(['status' => 'Terlambat']);
    }
}