<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            if (!Schema::hasColumn('karyawan', 'nip')) {
                $table->string('nip', 40)->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('karyawan', 'no_hp')) {
                $table->string('no_hp', 25)->nullable()->after('jabatan');
            }
            if (!Schema::hasColumn('karyawan', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 15)->nullable()->after('no_hp');
            }
            if (!Schema::hasColumn('karyawan', 'status_kepegawaian')) {
                $table->string('status_kepegawaian', 30)->default('Tetap')->after('jenis_kelamin');
            }
            if (!Schema::hasColumn('karyawan', 'tanggal_masuk')) {
                $table->date('tanggal_masuk')->nullable()->after('status_kepegawaian');
            }
            if (!Schema::hasColumn('karyawan', 'alamat')) {
                $table->text('alamat')->nullable()->after('tanggal_masuk');
            }
        });
    }

    public function down(): void
    {
        Schema::table('karyawan', function (Blueprint $table) {
            $cols = array_filter(
                ['nip', 'no_hp', 'jenis_kelamin', 'status_kepegawaian', 'tanggal_masuk', 'alamat'],
                fn ($c) => Schema::hasColumn('karyawan', $c)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};