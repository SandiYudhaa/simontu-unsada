<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks', 'sub_kategori')) {
                $table->string('sub_kategori', 100)->nullable()->after('jenis');
            }
            if (!Schema::hasColumn('tasks', 'deskripsi')) {
                $table->text('deskripsi')->nullable()->after('judul');
            }
            if (!Schema::hasColumn('tasks', 'foto_keluhan')) {
                $table->string('foto_keluhan', 255)->nullable()->after('catatan');
            }
            if (!Schema::hasColumn('tasks', 'foto_selesai')) {
                $table->string('foto_selesai', 255)->nullable()->after('foto_keluhan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $cols = array_filter(
                ['sub_kategori', 'deskripsi', 'foto_keluhan', 'foto_selesai'],
                fn ($c) => Schema::hasColumn('tasks', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};