<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Model master komponen gaji standar per karyawan yang menjadi acuan generate payroll bulanan.
class PayrollTemplate extends Model
{
    protected $table = 'payroll_templates';

    protected $fillable = [
        'user_id',
        'gaji_pokok',
        'tunj_makan',
        'tunj_jabatan',
        'tunj_fungsional',
        'tunj_khusus',
        'tarif_transport',
        'pot_unsada',
        'pot_kopkar',
        'tarif_pot_terlambat',
        'tarif_pot_alpa',
        'pot_bpjs',
        'pot_masjid',
        'pot_dana_sosial',
        'pot_lain_lain',
    ];

    protected $casts = [
        'gaji_pokok'          => 'integer',
        'tunj_makan'          => 'integer',
        'tunj_jabatan'        => 'integer',
        'tunj_fungsional'     => 'integer',
        'tunj_khusus'         => 'integer',
        'tarif_transport'     => 'integer',
        'pot_unsada'          => 'integer',
        'pot_kopkar'          => 'integer',
        'tarif_pot_terlambat' => 'integer',
        'tarif_pot_alpa'      => 'integer',
        'pot_bpjs'            => 'integer',
        'pot_masjid'          => 'integer',
        'pot_dana_sosial'     => 'integer',
        'pot_lain_lain'       => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getEstimasiPendapatanTetapAttribute(): int
    {
        return (int) $this->gaji_pokok
            + (int) $this->tunj_makan
            + (int) $this->tunj_jabatan
            + (int) $this->tunj_fungsional
            + (int) $this->tunj_khusus;
    }

    public function getEstimasiPotonganTetapAttribute(): int
    {
        return (int) $this->pot_unsada
            + (int) $this->pot_kopkar
            + (int) $this->pot_bpjs
            + (int) $this->pot_masjid
            + (int) $this->pot_dana_sosial
            + (int) $this->pot_lain_lain;
    }
}