<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('master_referensi')) {
            Schema::create('master_referensi', function (Blueprint $table) {
                $table->id();
                $table->string('grup', 40)->index();
                $table->string('nama', 120);
                $table->string('keterangan', 255)->nullable();
                $table->unsignedSmallInteger('urutan')->default(1);
                $table->boolean('aktif')->default(true);
                $table->timestamps();

                $table->unique(['grup', 'nama']);
            });
        }

        $now = now('Asia/Jakarta');
        $defaults = [
            ['grup' => 'kategori_tugas', 'nama' => 'Complain', 'keterangan' => 'Pengaduan kendala dan gangguan layanan', 'urutan' => 1],
            ['grup' => 'kategori_tugas', 'nama' => 'Pemeliharaan Rutin', 'keterangan' => 'Perawatan berkala perangkat dan fasilitas', 'urutan' => 2],
            ['grup' => 'kategori_tugas', 'nama' => 'Pengembangan Sistem', 'keterangan' => 'Pembuatan atau pembaruan sistem dan aplikasi', 'urutan' => 3],

            ['grup' => 'topik_keluhan', 'nama' => 'Gangguan Jaringan / Wi-Fi', 'keterangan' => 'Koneksi internet, LAN, atau akses poin', 'urutan' => 1],
            ['grup' => 'topik_keluhan', 'nama' => 'Perangkat Keras (PC / Printer / Proyektor)', 'keterangan' => 'Kerusakan komputer, printer, atau proyektor', 'urutan' => 2],
            ['grup' => 'topik_keluhan', 'nama' => 'Sistem Informasi / Aplikasi Kampus', 'keterangan' => 'Kendala SIAKAD, portal, atau aplikasi internal', 'urutan' => 3],
            ['grup' => 'topik_keluhan', 'nama' => 'Sarana & Prasarana Ruangan', 'keterangan' => 'AC, listrik, pencahayaan, dan fasilitas ruang', 'urutan' => 4],
            ['grup' => 'topik_keluhan', 'nama' => 'Permintaan Instalasi / Layanan Teknis', 'keterangan' => 'Pemasangan perangkat lunak atau konfigurasi baru', 'urutan' => 5],
            ['grup' => 'topik_keluhan', 'nama' => 'Lainnya', 'keterangan' => 'Topik keluhan di luar kategori utama', 'urutan' => 6],

            ['grup' => 'prioritas', 'nama' => 'Rendah', 'keterangan' => 'Dapat dijadwalkan reguler', 'urutan' => 1],
            ['grup' => 'prioritas', 'nama' => 'Sedang', 'keterangan' => 'Penanganan standar sesuai antrean', 'urutan' => 2],
            ['grup' => 'prioritas', 'nama' => 'Tinggi', 'keterangan' => 'Perlu penanganan cepat', 'urutan' => 3],
            ['grup' => 'prioritas', 'nama' => 'Darurat', 'keterangan' => 'Mengganggu operasional utama, segera ditangani', 'urutan' => 4],

            ['grup' => 'status_awal', 'nama' => 'Menunggu Penugasan', 'keterangan' => 'Status awal untuk tiket laporan yang belum memiliki PIC', 'urutan' => 1],
            ['grup' => 'status_awal', 'nama' => 'Masuk', 'keterangan' => 'Status awal untuk tugas baru yang langsung masuk', 'urutan' => 2],
            ['grup' => 'status_awal', 'nama' => 'Ditugaskan', 'keterangan' => 'Status awal saat tugas sudah langsung diberikan ke PIC', 'urutan' => 3],
        ];

        foreach ($defaults as $row) {
            DB::table('master_referensi')->insertOrIgnore([
                'grup'       => $row['grup'],
                'nama'       => $row['nama'],
                'keterangan' => $row['keterangan'],
                'urutan'     => $row['urutan'],
                'aktif'      => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('master_referensi');
    }
};