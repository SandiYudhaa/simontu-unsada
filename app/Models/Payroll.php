<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model slip gaji bulanan per karyawan UNSADA lengkap dengan rincian pendapatan, potongan, dan Take Home Pay.
class Payroll extends Model
{
    protected $table = 'payrolls';

    protected $fillable = [
        'user_id',
        'periode',
        'status',
        'nama_karyawan',
        'nip',
        'unit_kerja',
        'jabatan',
        'nama_bank',
        'nomor_rekening',
        'nama_rekening',
        'hari_hadir',
        'hari_terlambat',
        'hari_alpa',
        'hari_izin',
        'hari_sakit',
        'gaji_pokok',
        'tunj_makan',
        'tunj_jabatan',
        'tunj_fungsional',
        'tunj_khusus',
        'transport_hari',
        'transport_tarif',
        'transport_total',
        'total_pendapatan',
        'pot_unsada',
        'pot_kopkar',
        'pot_kehadiran',
        'pot_bpjs',
        'pot_masjid',
        'pot_dana_sosial',
        'pot_lain_lain',
        'total_potongan',
        'take_home_pay',
        'catatan',
        'penandatangan_nama',
        'penandatangan_jabatan',
        'generated_by',
        'finalized_at',
    ];

    protected $casts = [
        'hari_hadir'       => 'integer',
        'hari_terlambat'   => 'integer',
        'hari_alpa'        => 'integer',
        'hari_izin'        => 'integer',
        'hari_sakit'       => 'integer',
        'gaji_pokok'       => 'integer',
        'tunj_makan'       => 'integer',
        'tunj_jabatan'     => 'integer',
        'tunj_fungsional'  => 'integer',
        'tunj_khusus'      => 'integer',
        'transport_hari'   => 'integer',
        'transport_tarif'  => 'integer',
        'transport_total'  => 'integer',
        'total_pendapatan' => 'integer',
        'pot_unsada'       => 'integer',
        'pot_kopkar'       => 'integer',
        'pot_kehadiran'    => 'integer',
        'pot_bpjs'         => 'integer',
        'pot_masjid'       => 'integer',
        'pot_dana_sosial'  => 'integer',
        'pot_lain_lain'    => 'integer',
        'total_potongan'   => 'integer',
        'take_home_pay'    => 'integer',
        'finalized_at'     => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function generator()
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function isFinal(): bool
    {
        return $this->status === 'Final';
    }

    public function getPeriodeLabelAttribute(): string
    {
        if (!preg_match('/^(\d{4})-(\d{2})$/', (string) $this->periode, $m)) {
            return (string) $this->periode;
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        return ($bulan[(int) $m[2]] ?? $m[2]) . ' ' . $m[1];
    }

    // Konversi nominal rupiah ke teks terbilang bahasa Indonesia untuk slip gaji A4
    public static function terbilang(int $angka): string
    {
        if ($angka < 0) {
            return 'Minus ' . self::terbilang(abs($angka));
        }
        if ($angka === 0) {
            return 'Nol';
        }

        $satuan = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];

        if ($angka < 12) {
            return $satuan[$angka];
        }
        if ($angka < 20) {
            return self::terbilang($angka - 10) . ' Belas';
        }
        if ($angka < 100) {
            return trim(self::terbilang(intdiv($angka, 10)) . ' Puluh ' . ($angka % 10 > 0 ? self::terbilang($angka % 10) : ''));
        }
        if ($angka < 200) {
            return trim('Seratus ' . ($angka - 100 > 0 ? self::terbilang($angka - 100) : ''));
        }
        if ($angka < 1000) {
            return trim(self::terbilang(intdiv($angka, 100)) . ' Ratus ' . ($angka % 100 > 0 ? self::terbilang($angka % 100) : ''));
        }
        if ($angka < 2000) {
            return trim('Seribu ' . ($angka - 1000 > 0 ? self::terbilang($angka - 1000) : ''));
        }
        if ($angka < 1000000) {
            return trim(self::terbilang(intdiv($angka, 1000)) . ' Ribu ' . ($angka % 1000 > 0 ? self::terbilang($angka % 1000) : ''));
        }
        if ($angka < 1000000000) {
            return trim(self::terbilang(intdiv($angka, 1000000)) . ' Juta ' . ($angka % 1000000 > 0 ? self::terbilang($angka % 1000000) : ''));
        }

        return trim(self::terbilang(intdiv($angka, 1000000000)) . ' Miliar ' . ($angka % 1000000000 > 0 ? self::terbilang($angka % 1000000000) : ''));
    }
}