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

        if (!Schema::hasColumn('karyawan', 'nik_karyawan')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->string('nik_karyawan', 40)->nullable()->unique()->after('nip');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('karyawan')) {
            return;
        }

        if (Schema::hasColumn('karyawan', 'nik_karyawan')) {
            Schema::table('karyawan', function (Blueprint $table) {
                $table->dropUnique(['nik_karyawan']);
                $table->dropColumn('nik_karyawan');
            });
        }
    }
};