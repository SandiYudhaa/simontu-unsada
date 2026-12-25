<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Memperbarui data master kategori/topik, menambahkan jenis jadwal WFA/WFH per tanggal, serta merapikan status tugas yang sudah memiliki PIC.
    public function up(): void
    {
        if (Schema::hasTable('hari_libur_absensi') && !Schema::hasColumn('hari_libur_absensi', 'jenis')) {
            Schema::table('hari_libur_absensi', function (Blueprint $table) {
                $table->string('jenis', 20)->default('Libur')->after('tanggal');
            });
        }

        if (Schema::hasTable('absensi_settings') && Schema::hasColumn('absensi_settings', 'ip_kampus')) {
            DB::table('absensi_settings')
                ->where(function ($q) {
                    $q->whereNull('ip_kampus')->orWhere('ip_kampus', '');
                })
                ->update([
                    'ip_kampus'  => '192.168.0.0/24',
                    'updated_at' => now(),
                ]);
        }

        if (Schema::hasTable('master_referensi')) {
            $now = now();

            $kategoriBaru = [
                'Permintaan',
                'Pemeliharaan',
                'Pengaduan',
                'Pengembangan',
                'Proyek',
            ];

            $topikBaru = [
                'Internet',
                'Hardware',
                'Sistem Informasi',
                'Sarana Prasarana',
                'Layanan Teknis',
                'Tata Kelola Digital',
                'Administrasi',
                'Lainnya',
            ];

            DB::table('master_referensi')
                ->where('grup', 'kategori_tugas')
                ->whereNotIn('nama', $kategoriBaru)
                ->update([
                    'aktif'      => false,
                    'updated_at' => $now,
                ]);

            foreach ($kategoriBaru as $idx => $nama) {
                DB::table('master_referensi')->updateOrInsert(
                    ['grup' => 'kategori_tugas', 'nama' => $nama],
                    [
                        'urutan'     => $idx + 1,
                        'aktif'      => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }

            DB::table('master_referensi')
                ->where('grup', 'topik_keluhan')
                ->whereNotIn('nama', $topikBaru)
                ->update([
                    'aktif'      => false,
                    'updated_at' => $now,
                ]);

            foreach ($topikBaru as $idx => $nama) {
                DB::table('master_referensi')->updateOrInsert(
                    ['grup' => 'topik_keluhan', 'nama' => $nama],
                    [
                        'urutan'     => $idx + 1,
                        'aktif'      => true,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }

        if (Schema::hasTable('tasks')) {
            $pivotTaskIds = Schema::hasTable('task_pics')
                ? DB::table('task_pics')->distinct()->pluck('task_id')->all()
                : [];

            DB::table('tasks')
                ->where('status', 'Menunggu Penugasan')
                ->where(function ($q) use ($pivotTaskIds) {
                    $q->whereNotNull('pic_user_id');
                    if (!empty($pivotTaskIds)) {
                        $q->orWhereIn('id', $pivotTaskIds);
                    }
                })
                ->update([
                    'status'     => 'Ditugaskan',
                    'dibaca_at'  => DB::raw('COALESCE(dibaca_at, NOW())'),
                    'updated_at' => now(),
                ]);
        }
    }

    // Mengembalikan perubahan kolom jenis jadwal absensi apabila migrasi dibatalkan.
    public function down(): void
    {
        if (Schema::hasTable('hari_libur_absensi') && Schema::hasColumn('hari_libur_absensi', 'jenis')) {
            Schema::table('hari_libur_absensi', function (Blueprint $table) {
                $table->dropColumn('jenis');
            });
        }
    }
};