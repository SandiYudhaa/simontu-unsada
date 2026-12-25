<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom pengaturan jam buka dan batas akhir presensi masuk (07:00-09:00) serta pulang (16:00-18:00).
    public function up(): void
    {
        if (!Schema::hasTable('absensi_settings')) {
            return;
        }

        Schema::table('absensi_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('absensi_settings', 'jam_masuk_mulai')) {
                $table->string('jam_masuk_mulai', 5)->nullable()->default('07:00')->after('jam_masuk');
            }
            if (!Schema::hasColumn('absensi_settings', 'jam_masuk_selesai')) {
                $table->string('jam_masuk_selesai', 5)->nullable()->default('09:00')->after('jam_masuk_mulai');
            }
            if (!Schema::hasColumn('absensi_settings', 'jam_pulang_mulai')) {
                $table->string('jam_pulang_mulai', 5)->nullable()->default('16:00')->after('jam_pulang');
            }
            if (!Schema::hasColumn('absensi_settings', 'jam_pulang_selesai')) {
                $table->string('jam_pulang_selesai', 5)->nullable()->default('18:00')->after('jam_pulang_mulai');
            }
        });

        DB::table('absensi_settings')->whereNull('jam_masuk_mulai')->update(['jam_masuk_mulai' => '07:00']);
        DB::table('absensi_settings')->whereNull('jam_masuk_selesai')->update(['jam_masuk_selesai' => '09:00']);
        DB::table('absensi_settings')->whereNull('jam_pulang_mulai')->update(['jam_pulang_mulai' => '16:00']);
        DB::table('absensi_settings')->whereNull('jam_pulang_selesai')->update(['jam_pulang_selesai' => '18:00']);
    }

    // Menghapus kolom rentang jam presensi apabila migrasi dibatalkan.
    public function down(): void
    {
        if (!Schema::hasTable('absensi_settings')) {
            return;
        }

        Schema::table('absensi_settings', function (Blueprint $table) {
            foreach (['jam_masuk_mulai', 'jam_masuk_selesai', 'jam_pulang_mulai', 'jam_pulang_selesai'] as $col) {
                if (Schema::hasColumn('absensi_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};