<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('karyawan') && !Schema::hasColumn('karyawan', 'nidn')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->string('nidn', 30)->nullable()->after('nip');
            });
        }

        if (Schema::hasTable('absensi_settings') && !Schema::hasColumn('absensi_settings', 'ip_kampus')) {
            Schema::table('absensi_settings', function (Blueprint $table) {
                $table->text('ip_kampus')->nullable()->after('hari_kerja');
            });
        }

        if (Schema::hasTable('absensis')) {
            Schema::table('absensis', function (Blueprint $table) {
                if (!Schema::hasColumn('absensis', 'mode_kerja')) {
                    $table->string('mode_kerja', 30)->default('WFO')->after('status');
                }
                if (!Schema::hasColumn('absensis', 'ip_address')) {
                    $table->string('ip_address', 45)->nullable()->after('mode_kerja');
                }
                if (!Schema::hasColumn('absensis', 'dalam_jaringan_kampus')) {
                    $table->boolean('dalam_jaringan_kampus')->nullable()->after('ip_address');
                }
                if (!Schema::hasColumn('absensis', 'sumber_absen')) {
                    $table->string('sumber_absen', 30)->default('aplikasi')->after('dalam_jaringan_kampus');
                }
            });
        }

        if (!Schema::hasTable('hari_libur_absensi')) {
            Schema::create('hari_libur_absensi', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal')->unique();
                $table->string('keterangan', 150);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hari_libur_absensi');

        if (Schema::hasTable('absensis')) {
            Schema::table('absensis', function (Blueprint $table) {
                $cols = array_filter(
                    ['mode_kerja', 'ip_address', 'dalam_jaringan_kampus', 'sumber_absen'],
                    fn ($col) => Schema::hasColumn('absensis', $col)
                );
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('absensi_settings') && Schema::hasColumn('absensi_settings', 'ip_kampus')) {
            Schema::table('absensi_settings', function (Blueprint $table) {
                $table->dropColumn('ip_kampus');
            });
        }

        if (Schema::hasTable('karyawan') && Schema::hasColumn('karyawan', 'nidn')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->dropColumn('nidn');
            });
        }
    }
};