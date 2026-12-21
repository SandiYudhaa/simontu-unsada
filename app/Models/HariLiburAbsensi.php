<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class HariLiburAbsensi extends Model
{
    protected $table = 'hari_libur_absensi';

    protected $fillable = [
        'tanggal',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public static function cekTanggal(string $tanggal): ?self
    {
        try {
            if (!Schema::hasTable('hari_libur_absensi')) {
                return null;
            }
            return self::whereDate('tanggal', $tanggal)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function daftarTanggalBulan(string $bulan): array
    {
        try {
            if (!Schema::hasTable('hari_libur_absensi') || !preg_match('/^\d{4}-\d{2}$/', $bulan)) {
                return [];
            }
            [$year, $month] = explode('-', $bulan);
            return self::whereYear('tanggal', (int) $year)
                ->whereMonth('tanggal', (int) $month)
                ->pluck('tanggal')
                ->map(fn ($d) => $d->toDateString())
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}