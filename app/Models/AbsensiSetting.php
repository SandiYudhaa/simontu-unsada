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
        'ip_kampus',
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
            'ip_kampus'       => null,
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

    public function campusIpList(): array
    {
        $raw = (string) ($this->ip_kampus ?? '');
        if (trim($raw) === '') {
            return [];
        }

        return collect(preg_split('/[\r\n,;]+/', $raw))
            ->map(fn ($ip) => trim((string) $ip))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    public function hasCampusIpConfig(): bool
    {
        return !empty($this->campusIpList());
    }

    public function isCampusIp(?string $clientIp): bool
    {
        $ip = trim((string) $clientIp);
        if ($ip === '') {
            return false;
        }

        $allowedList = $this->campusIpList();
        if (empty($allowedList)) {
            return false;
        }

        foreach ($allowedList as $entry) {
            if ($entry === $ip) {
                return true;
            }
            if (str_ends_with($entry, '*') && str_starts_with($ip, rtrim($entry, '*'))) {
                return true;
            }
            if (str_ends_with($entry, '.') && str_starts_with($ip, $entry)) {
                return true;
            }
            if (str_contains($entry, '/') && $this->ipMatchesCidr($ip, $entry)) {
                return true;
            }
        }

        return false;
    }

    private function ipMatchesCidr(string $ip, string $cidr): bool
    {
        [$subnet, $mask] = array_pad(explode('/', $cidr, 2), 2, null);
        if ($mask === null || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) || !filter_var($subnet, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }
        $maskInt = (int) $mask;
        if ($maskInt < 0 || $maskInt > 32) {
            return false;
        }
        $ipLong = ip2long($ip);
        $subLong = ip2long($subnet);
        $netmask = $maskInt === 0 ? 0 : (~((1 << (32 - $maskInt)) - 1));
        return ($ipLong & $netmask) === ($subLong & $netmask);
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