<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'berkas_pendukung')) {
                $table->string('berkas_pendukung', 255)->nullable()->after('foto_keluhan');
            }
            if (!Schema::hasColumn('tasks', 'berkas_pendukung_nama')) {
                $table->string('berkas_pendukung_nama', 255)->nullable()->after('berkas_pendukung');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $cols = [];
            if (Schema::hasColumn('tasks', 'berkas_pendukung_nama')) {
                $cols[] = 'berkas_pendukung_nama';
            }
            if (Schema::hasColumn('tasks', 'berkas_pendukung')) {
                $cols[] = 'berkas_pendukung';
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};