<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('karyawan')) {
            return;
        }

        $columns = [
            'gelar_depan'        => fn (Blueprint $t) => $t->string('gelar_depan', 50)->nullable(),
            'gelar_belakang'     => fn (Blueprint $t) => $t->string('gelar_belakang', 80)->nullable(),
            'email_kampus'       => fn (Blueprint $t) => $t->string('email_kampus', 150)->nullable(),
            'email_pribadi'      => fn (Blueprint $t) => $t->string('email_pribadi', 150)->nullable(),
            'home_base'          => fn (Blueprint $t) => $t->string('home_base', 150)->nullable(),
            'jabatan_struktural' => fn (Blueprint $t) => $t->string('jabatan_struktural', 150)->nullable(),
            'tempat_lahir'       => fn (Blueprint $t) => $t->string('tempat_lahir', 100)->nullable(),
            'tanggal_lahir'      => fn (Blueprint $t) => $t->date('tanggal_lahir')->nullable(),
            'agama'              => fn (Blueprint $t) => $t->string('agama', 30)->nullable(),
            'status_pegawai'     => fn (Blueprint $t) => $t->string('status_pegawai', 40)->nullable()->default('Aktif'),
            'jenis_pegawai'      => fn (Blueprint $t) => $t->string('jenis_pegawai', 80)->nullable(),
            'golongan'           => fn (Blueprint $t) => $t->string('golongan', 60)->nullable(),
            'jabatan_fungsional' => fn (Blueprint $t) => $t->string('jabatan_fungsional', 80)->nullable(),
            'nik_ktp'            => fn (Blueprint $t) => $t->string('nik_ktp', 25)->nullable(),
            'npwp'               => fn (Blueprint $t) => $t->string('npwp', 35)->nullable(),
            'nama_bank'          => fn (Blueprint $t) => $t->string('nama_bank', 80)->nullable(),
            'nomor_rekening'     => fn (Blueprint $t) => $t->string('nomor_rekening', 50)->nullable(),
            'nama_rekening'      => fn (Blueprint $t) => $t->string('nama_rekening', 150)->nullable(),
        ];

        Schema::table('karyawan', function (Blueprint $table) use ($columns) {
            foreach ($columns as $name => $define) {
                if (!Schema::hasColumn('karyawan', $name)) {
                    $define($table);
                }
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('karyawan')) {
            return;
        }

        $drop = [
            'gelar_depan',
            'gelar_belakang',
            'email_kampus',
            'email_pribadi',
            'home_base',
            'jabatan_struktural',
            'tempat_lahir',
            'tanggal_lahir',
            'agama',
            'status_pegawai',
            'jenis_pegawai',
            'golongan',
            'jabatan_fungsional',
            'nik_ktp',
            'npwp',
            'nama_bank',
            'nomor_rekening',
            'nama_rekening',
        ];

        $existing = array_values(array_filter($drop, fn ($col) => Schema::hasColumn('karyawan', $col)));
        if (!empty($existing)) {
            Schema::table('karyawan', function (Blueprint $table) use ($existing) {
                $table->dropColumn($existing);
            });
        }
    }
};