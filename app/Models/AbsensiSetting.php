<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AbsensiSetting extends Model
{
    protected $table = 'absensi_settings';

    protected $fillable = [
        'jam_masuk',
        'jam_masuk_mulai',
        'jam_masuk_selesai',
        'toleransi_menit',
        'jam_pulang',
        'jam_pulang_mulai',
        'jam_pulang_selesai',
        'hari_kerja',
        'ip_kampus',
    ];

    protected $casts = [
        'toleransi_menit' => 'integer',
    ];

    public static function current(): self
    {
        return self::first() ?? self::create([
            'jam_masuk'          => '08:00',
            'jam_masuk_mulai'    => '07:00',
            'jam_masuk_selesai'  => '09:00',
            'toleransi_menit'    => 15,
            'jam_pulang'         => '17:00',
            'jam_pulang_mulai'   => '16:00',
            'jam_pulang_selesai' => '18:00',
            'hari_kerja'         => '1,2,3,4,5',
            'ip_kampus'          => null,
        ]);
    }

    // Mengembalikan konfigurasi jam buka dan batas akhir presensi (format HH:MM) untuk aksi masuk atau pulang.
    public function windowConfig(string $aksi): array
    {
        if ($aksi === 'pulang') {
            $mulai   = trim((string) ($this->jam_pulang_mulai ?? '')) ?: '16:00';
            $selesai = trim((string) ($this->jam_pulang_selesai ?? '')) ?: '18:00';
        } else {
            $mulai   = trim((string) ($this->jam_masuk_mulai ?? '')) ?: '07:00';
            $selesai = trim((string) ($this->jam_masuk_selesai ?? '')) ?: '09:00';
        }

        return [
            'mulai'   => substr($mulai, 0, 5),
            'selesai' => substr($selesai, 0, 5),
        ];
    }

    // Memeriksa apakah waktu WIB saat ini berada pada rentang jam presensi masuk atau pulang.
    public function checkAttendanceWindow(string $aksi, ?Carbon $now = null): array
    {
        $now       = ($now ?? now('Asia/Jakarta'))->copy()->timezone('Asia/Jakarta');
        $win       = $this->windowConfig($aksi);
        $mulai     = $win['mulai'];
        $selesai   = $win['selesai'];
        $currentHm = $now->format('H:i');
        $labelAksi = $aksi === 'pulang' ? 'pulang' : 'masuk';

        if ($currentHm < $mulai) {
            return [
                'status'       => 'belum_tersedia',
                'allowed'      => false,
                'button_label' => 'Belum Tersedia',
                'message'      => "Presensi {$labelAksi} belum tersedia. Dibuka pukul {$mulai} – {$selesai} WIB.",
                'mulai'        => $mulai,
                'selesai'      => $selesai,
            ];
        }

        if ($currentHm > $selesai) {
            return [
                'status'       => 'terlewat',
                'allowed'      => false,
                'button_label' => 'Absensi Terlewat',
                'message'      => "Waktu presensi {$labelAksi} sudah terlewat (batas akhir pukul {$selesai} WIB).",
                'mulai'        => $mulai,
                'selesai'      => $selesai,
            ];
        }

        return [
            'status'       => 'tersedia',
            'allowed'      => true,
            'button_label' => 'Kirim Presensi',
            'message'      => "Presensi {$labelAksi} dibuka pukul {$mulai} – {$selesai} WIB.",
            'mulai'        => $mulai,
            'selesai'      => $selesai,
        ];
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