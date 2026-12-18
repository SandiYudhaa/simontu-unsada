<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensi_settings')) {
            Schema::create('absensi_settings', function (Blueprint $table) {
                $table->id();
                $table->string('jam_masuk', 5)->default('08:00');
                $table->unsignedSmallInteger('toleransi_menit')->default(15);
                $table->string('jam_pulang', 5)->default('17:00');
                $table->string('hari_kerja', 30)->default('1,2,3,4,5');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_settings');
    }
};