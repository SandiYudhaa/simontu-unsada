<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    protected $table = 'absensis';

    protected $fillable = [
        'user_id',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'keterangan',
        'foto_bukti',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    protected $appends = ['foto_bukti_url'];

    public function getFotoBuktiUrlAttribute(): ?string
    {
        return $this->foto_bukti ? asset('storage/' . ltrim($this->foto_bukti, '/')) : null;
    }

    public function getDurasiKerjaAttribute(): string
    {
        if (!$this->jam_masuk || !$this->jam_pulang) {
            return '-';
        }

        try {
            $in  = Carbon::parse($this->jam_masuk);
            $out = Carbon::parse($this->jam_pulang);
            if ($out->lessThan($in)) {
                return '-';
            }

            $mins = $in->diffInMinutes($out);
            $jam  = intdiv($mins, 60);
            $sisa = $mins % 60;

            return "{$jam}j {$sisa}m";
        } catch (\Throwable $e) {
            return '-';
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}