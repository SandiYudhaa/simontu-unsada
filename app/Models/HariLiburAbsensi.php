<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

// Model untuk menyimpan daftar tanggal merah (Libur) serta jadwal khusus WFA dan WFH per tanggal yang ditetapkan oleh Admin.
class HariLiburAbsensi extends Model
{
    public const JENIS_LIBUR = 'Libur';
    public const JENIS_WFA   = 'WFA';
    public const JENIS_WFH   = 'WFH';

    protected $table = 'hari_libur_absensi';

    protected $fillable = [
        'tanggal',
        'jenis',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Mengambil entri jadwal khusus atau hari libur pada tanggal tertentu.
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

    // Memeriksa apakah tanggal tertentu ditetapkan sebagai Hari Libur (tidak dihitung Alpa).
    public static function cekLiburTanggal(string $tanggal): ?self
    {
        try {
            if (!Schema::hasTable('hari_libur_absensi')) {
                return null;
            }
            $query = self::whereDate('tanggal', $tanggal);
            if (Schema::hasColumn('hari_libur_absensi', 'jenis')) {
                $query->where(function ($q) {
                    $q->where('jenis', self::JENIS_LIBUR)->orWhereNull('jenis');
                });
            }
            return $query->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Memeriksa apakah Admin menetapkan mode kerja khusus (WFA atau WFH) pada tanggal tertentu.
    public static function cekModeKhususTanggal(string $tanggal): ?self
    {
        try {
            if (!Schema::hasTable('hari_libur_absensi') || !Schema::hasColumn('hari_libur_absensi', 'jenis')) {
                return null;
            }
            return self::whereDate('tanggal', $tanggal)
                ->whereIn('jenis', [self::JENIS_WFA, self::JENIS_WFH])
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    // Mengambil daftar tanggal merah (khusus jenis Libur) dalam satu bulan agar tidak ditandai Alpa otomatis.
    public static function daftarTanggalBulan(string $bulan): array
    {
        try {
            if (!Schema::hasTable('hari_libur_absensi') || !preg_match('/^\d{4}-\d{2}$/', $bulan)) {
                return [];
            }
            [$year, $month] = explode('-', $bulan);
            $query = self::whereYear('tanggal', (int) $year)
                ->whereMonth('tanggal', (int) $month);

            if (Schema::hasColumn('hari_libur_absensi', 'jenis')) {
                $query->where(function ($q) {
                    $q->where('jenis', self::JENIS_LIBUR)->orWhereNull('jenis');
                });
            }

            return $query->pluck('tanggal')
                ->map(fn ($d) => $d->toDateString())
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}