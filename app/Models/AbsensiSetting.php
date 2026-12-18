<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AbsensiSetting extends Model
{
    protected $table = 'absensi_settings';

    protected $fillable = [
        'jam_masuk',
        'toleransi_menit',
        'jam_pulang',
        'hari_kerja',
    ];

    protected $casts = [
        'toleransi_menit' => 'integer',
    ];

    public static function current(): self
    {
        return self::first() ?? self::create([
            'jam_masuk'       => '08:00',
            'toleransi_menit' => 15,
            'jam_pulang'      => '17:00',
            'hari_kerja'      => '1,2,3,4,5',
        ]);
    }

    public function workingDaysArray(): array
    {
        return collect(explode(',', (string) $this->hari_kerja))
            ->map(fn ($d) => (int) trim($d))
            ->filter(fn ($d) => $d >= 1 && $d <= 7)
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function batasTepatWaktuLabel(): string
    {
        try {
            return Carbon::createFromFormat('H:i', $this->jam_masuk, 'Asia/Jakarta')
                ->addMinutes((int) $this->toleransi_menit)
                ->format('H:i');
        } catch (\Throwable $e) {
            return $this->jam_masuk ?: '08:00';
        }
    }

    public function workingDaysLabel(): string
    {
        $names = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
        $days = $this->workingDaysArray();
        if ($days === [1, 2, 3, 4, 5]) {
            return 'Senin – Jumat';
        }
        if ($days === [1, 2, 3, 4, 5, 6]) {
            return 'Senin – Sabtu';
        }
        return collect($days)->map(fn ($d) => $names[$d] ?? '')->filter()->implode(', ') ?: 'Senin – Jumat';
    }
}