<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensis')) {
            return;
        }

        Schema::table('absensis', function (Blueprint $table) {
            if (!Schema::hasColumn('absensis', 'foto_hasil_kerja')) {
                $table->string('foto_hasil_kerja', 255)->nullable()->after('foto_bukti');
            }
            if (!Schema::hasColumn('absensis', 'link_hasil_kerja')) {
                $table->string('link_hasil_kerja', 500)->nullable()->after('foto_hasil_kerja');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('absensis')) {
            return;
        }

        Schema::table('absensis', function (Blueprint $table) {
            if (Schema::hasColumn('absensis', 'link_hasil_kerja')) {
                $table->dropColumn('link_hasil_kerja');
            }
            if (Schema::hasColumn('absensis', 'foto_hasil_kerja')) {
                $table->dropColumn('foto_hasil_kerja');
            }
        });
    }
};