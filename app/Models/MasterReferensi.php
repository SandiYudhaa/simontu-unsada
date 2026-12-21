<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class MasterReferensi extends Model
{
    protected $table = 'master_referensi';

    public const GRUP_KATEGORI_TUGAS = 'kategori_tugas';
    public const GRUP_TOPIK_KELUHAN  = 'topik_keluhan';
    public const GRUP_PRIORITAS      = 'prioritas';
    public const GRUP_STATUS_AWAL    = 'status_awal';

    public const GRUP_LABELS = [
        self::GRUP_KATEGORI_TUGAS => 'Kategori Tugas',
        self::GRUP_TOPIK_KELUHAN  => 'Topik / Jenis Keluhan',
        self::GRUP_PRIORITAS      => 'Prioritas',
        self::GRUP_STATUS_AWAL    => 'Status Awal',
    ];

    protected $fillable = [
        'grup',
        'nama',
        'keterangan',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif'  => 'boolean',
    ];

    public static function daftarAktif(string $grup, array $fallback = []): array
    {
        try {
            if (!Schema::hasTable('master_referensi')) {
                return $fallback;
            }

            $items = self::where('grup', $grup)
                ->where('aktif', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->pluck('nama')
                ->all();

            return !empty($items) ? $items : $fallback;
        } catch (\Throwable $e) {
            return $fallback;
        }
    }
}