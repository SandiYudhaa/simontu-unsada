<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tabel Role Manager (Admin, Kepala, Staff, Pelapor)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_role', 50)->unique();
            $table->timestamps();
        });

        // 2. Tabel Unit / Satker
        Schema::create('satkers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_satker', 30)->unique();
            $table->string('nama_satker', 150);
            $table->timestamps();
        });

        // 3. Tabel User
        Schema::dropIfExists('users');
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('uname', 60)->unique();
            $table->string('password');
            $table->string('nama', 120);
            $table->string('email', 120)->unique();
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->rememberToken();
            $table->timestamps();
        });

        // 4. Tabel Karyawan (khusus internal: Admin, Kepala, Staff)
        Schema::create('karyawan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama', 120);
            $table->string('jabatan', 150)->default('Staf Unit Kerja');
            $table->timestamps();
        });

        // 5. Tabel Role User (Pemetaan User -> Role -> Unit)
        Schema::create('role_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('satker_id')->constrained('satkers')->cascadeOnDelete();
            $table->timestamps();
        });

        // 6. Tabel Task Manager & Laporan Masuk
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('jenis', [
                'Complain',
                'Instruksi Pimpinan',
                'Pemeliharaan Rutin',
                'Pengembangan Sistem'
            ])->default('Complain');
            $table->string('judul', 200);
            $table->string('lokasi', 150);
            $table->foreignId('target_satker_id')->nullable()->constrained('satkers')->nullOnDelete();
            $table->string('kode_tiket', 30)->nullable()->unique();
            $table->foreignId('pic_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('pelapor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('instansi_pelapor', 150)->nullable();
            $table->date('deadline')->nullable();
            $table->enum('prioritas', ['Tinggi', 'Sedang', 'Rendah'])->default('Sedang');
            $table->unsignedTinyInteger('progres')->default(0); // 0, 25, 50, 75, 100
            $table->enum('status', ['Menunggu Penugasan', 'Pending', 'In Progress', 'Selesai', 'Terlambat'])->default('Pending');
            $table->date('completed_date')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('role_users');
        Schema::dropIfExists('karyawan');
        Schema::dropIfExists('users');
        Schema::dropIfExists('satkers');
        Schema::dropIfExists('roles');
    }
};