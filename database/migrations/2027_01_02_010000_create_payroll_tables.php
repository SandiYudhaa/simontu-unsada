<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('payroll_templates')) {
            Schema::create('payroll_templates', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();

                // Pendapatan (Income)
                $table->unsignedBigInteger('gaji_pokok')->default(0);
                $table->unsignedBigInteger('tunj_makan')->default(0);
                $table->unsignedBigInteger('tunj_jabatan')->default(0);
                $table->unsignedBigInteger('tunj_fungsional')->default(0);
                $table->unsignedBigInteger('tunj_khusus')->default(0);
                $table->unsignedBigInteger('tarif_transport')->default(0);

                // Potongan (Deductions)
                $table->unsignedBigInteger('pot_unsada')->default(0);
                $table->unsignedBigInteger('pot_kopkar')->default(0);
                $table->unsignedBigInteger('tarif_pot_terlambat')->default(0);
                $table->unsignedBigInteger('tarif_pot_alpa')->default(0);
                $table->unsignedBigInteger('pot_bpjs')->default(0);
                $table->unsignedBigInteger('pot_masjid')->default(0);
                $table->unsignedBigInteger('pot_dana_sosial')->default(0);
                $table->unsignedBigInteger('pot_lain_lain')->default(0);

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payrolls')) {
            Schema::create('payrolls', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('periode', 7); // Format YYYY-MM
                $table->string('status', 20)->default('Draft'); // Draft | Final

                // Snapshot identitas karyawan saat payroll dibuat
                $table->string('nama_karyawan', 180);
                $table->string('nip', 60)->nullable();
                $table->string('unit_kerja', 160)->nullable();
                $table->string('jabatan', 160)->nullable();
                $table->string('nama_bank', 80)->nullable();
                $table->string('nomor_rekening', 60)->nullable();
                $table->string('nama_rekening', 150)->nullable();

                // Rekap kehadiran dari tabel absensis
                $table->unsignedSmallInteger('hari_hadir')->default(0);
                $table->unsignedSmallInteger('hari_terlambat')->default(0);
                $table->unsignedSmallInteger('hari_alpa')->default(0);
                $table->unsignedSmallInteger('hari_izin')->default(0);
                $table->unsignedSmallInteger('hari_sakit')->default(0);

                // Rincian Pendapatan (Income)
                $table->unsignedBigInteger('gaji_pokok')->default(0);
                $table->unsignedBigInteger('tunj_makan')->default(0);
                $table->unsignedBigInteger('tunj_jabatan')->default(0);
                $table->unsignedBigInteger('tunj_fungsional')->default(0);
                $table->unsignedBigInteger('tunj_khusus')->default(0);
                $table->unsignedSmallInteger('transport_hari')->default(0);
                $table->unsignedBigInteger('transport_tarif')->default(0);
                $table->unsignedBigInteger('transport_total')->default(0);
                $table->unsignedBigInteger('total_pendapatan')->default(0);

                // Rincian Potongan (Deductions)
                $table->unsignedBigInteger('pot_unsada')->default(0);
                $table->unsignedBigInteger('pot_kopkar')->default(0);
                $table->unsignedBigInteger('pot_kehadiran')->default(0);
                $table->unsignedBigInteger('pot_bpjs')->default(0);
                $table->unsignedBigInteger('pot_masjid')->default(0);
                $table->unsignedBigInteger('pot_dana_sosial')->default(0);
                $table->unsignedBigInteger('pot_lain_lain')->default(0);
                $table->unsignedBigInteger('total_potongan')->default(0);

                // Take Home Pay
                $table->bigInteger('take_home_pay')->default(0);

                $table->text('catatan')->nullable();
                $table->string('penandatangan_nama', 120)->default('Lina Erviana, S.E.');
                $table->string('penandatangan_jabatan', 150)->default('Biro Perencanaan dan Keuangan');
                $table->foreignId('generated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('finalized_at')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'periode'], 'payrolls_user_periode_unique');
                $table->index(['periode', 'status'], 'payrolls_periode_status_idx');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('payroll_templates');
    }
};