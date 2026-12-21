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
        'mode_kerja',
        'ip_address',
        'dalam_jaringan_kampus',
        'sumber_absen',
        'keterangan',
        'foto_bukti',
    ];

    protected $casts = [
        'tanggal'               => 'date',
        'dalam_jaringan_kampus' => 'boolean',
    ];

    protected $appends = ['foto_bukti_url', 'label_lokasi_kerja'];

    public function getFotoBuktiUrlAttribute(): ?string
    {
        return $this->foto_bukti ? asset('storage/' . ltrim($this->foto_bukti, '/')) : null;
    }

    public function getLabelLokasiKerjaAttribute(): string
    {
        if (!in_array($this->status, ['Hadir', 'Terlambat'], true)) {
            return '-';
        }
        $mode = strtoupper((string) ($this->mode_kerja ?? 'WFO'));
        if ($mode === 'WFH') {
            return 'WFH';
        }
        if ($mode === 'WFA') {
            return 'WFA';
        }
        if ($this->dalam_jaringan_kampus === false) {
            return 'Di Luar Jaringan Kampus / WFA';
        }
        return 'WFO (Kampus)';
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