<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{Role, Satker, User, Karyawan, RoleUser, Task};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $rAdmin   = Role::create(['nama_role' => 'Admin']);
        $rKepala  = Role::create(['nama_role' => 'Kepala']);
        $rStaff   = Role::create(['nama_role' => 'Staff']);
        $rPelapor = Role::create(['nama_role' => 'Pelapor']);

        $sIjk  = Satker::create(['kode_satker' => 'UPT IJK',   'nama_satker' => 'UPT IJK']);
        $sFt   = Satker::create(['kode_satker' => 'FT',        'nama_satker' => 'FT']);
        $sBaak = Satker::create(['kode_satker' => 'BAAK',      'nama_satker' => 'BAAK']);
        $sSdm  = Satker::create(['kode_satker' => 'SDM',       'nama_satker' => 'SDM']);
        $sEkst = Satker::create(['kode_satker' => 'EKSTERNAL', 'nama_satker' => 'Eksternal']);

        $personel = [
            ['uname' => 'admin',     'nama' => 'Administrator Sistem', 'email' => 'admin.ijk@unsada.ac.id',     'jabatan' => 'Administrator Sistem UPT IJK',                      'role' => $rAdmin->id,  'satker' => $sIjk->id],
            ['uname' => 'bagus',     'nama' => 'Bagus Tri Mahardika',  'email' => 'bagus.tm@unsada.ac.id',      'jabatan' => 'Kepala UPT Infrastruktur & Jaringan Komputer',      'role' => $rKepala->id, 'satker' => $sIjk->id],
            ['uname' => 'kepala_ft', 'nama' => 'Hendra Wijaya',        'email' => 'hendra.ft@unsada.ac.id',     'jabatan' => 'Kepala Unit Fakultas Teknik',                       'role' => $rKepala->id, 'satker' => $sFt->id],
            ['uname' => 'elmina',    'nama' => 'Elmina Dahlia',        'email' => 'elmina.dahlia@unsada.ac.id', 'jabatan' => 'Staf Administrasi UPT & Layanan Sistem Informasi',  'role' => $rStaff->id,  'satker' => $sIjk->id],
            ['uname' => 'edhy',      'nama' => 'Edhy Athoilah',        'email' => 'edhy.athoilah@unsada.ac.id', 'jabatan' => 'Staf Pengembangan & Pemeliharaan Sistem Informasi', 'role' => $rStaff->id,  'satker' => $sIjk->id],
            ['uname' => 'nurrahman', 'nama' => 'Nur Rahman',           'email' => 'nur.rahman@unsada.ac.id',    'jabatan' => 'Staf Pengelola Infrastruktur & Jaringan',           'role' => $rStaff->id,  'satker' => $sIjk->id],
            ['uname' => 'fiqri',     'nama' => 'M. Fiqri',             'email' => 'm.fiqri@unsada.ac.id',       'jabatan' => 'Tim Keamanan Jaringan & Jaringan Lokal',            'role' => $rStaff->id,  'satker' => $sIjk->id],
            ['uname' => 'staff_ft',  'nama' => 'Dimas Pratama',        'email' => 'dimas.ft@unsada.ac.id',      'jabatan' => 'Staf Teknis Laboratorium Fakultas Teknik',          'role' => $rStaff->id,  'satker' => $sFt->id],
        ];

        $userMap = [];
        foreach ($personel as $p) {
            $u = User::create([
                'uname'    => $p['uname'],
                'password' => Hash::make('123456'),
                'nama'     => $p['nama'],
                'email'    => $p['email'],
                'status'   => 'Aktif',
            ]);
            Karyawan::create(['user_id' => $u->id, 'nama' => $p['nama'], 'jabatan' => $p['jabatan']]);
            RoleUser::create(['user_id' => $u->id, 'role_id' => $p['role'], 'satker_id' => $p['satker']]);
            $userMap[$p['uname']] = $u->id;
        }

        // Pelapor Eksternal (tidak masuk tabel karyawan)
        $uMitra = User::create([
            'uname'    => 'mitra01',
            'password' => Hash::make('123456'),
            'nama'     => 'Raka Pratama',
            'email'    => 'raka@mitrateknologi.id',
            'status'   => 'Aktif',
        ]);
        RoleUser::create([
            'user_id'   => $uMitra->id,
            'role_id'   => $rPelapor->id,
            'satker_id' => $sEkst->id,
        ]);

        // Data Awal Task Manager
        Task::insert([
            [
                'tanggal' => '2026-11-11', 'jenis' => 'Complain', 'judul' => 'Inet mati',
                'lokasi' => 'R. dosen FT', 'target_satker_id' => $sIjk->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['fiqri'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-11-12', 'prioritas' => 'Tinggi', 'progres' => 100,
                'status' => 'Selesai', 'completed_date' => '2026-11-11',
                'catatan' => 'Penggantian konektor RJ45 dan restart switch lantai 2 selesai dilakukan.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-11-14', 'jenis' => 'Pemeliharaan Rutin', 'judul' => 'Backup database SIAKAD & pemeliharaan server',
                'lokasi' => 'Ruang Data Center UPT IJK', 'target_satker_id' => $sIjk->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['edhy'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-11-16', 'prioritas' => 'Tinggi', 'progres' => 100,
                'status' => 'Selesai', 'completed_date' => '2026-11-15',
                'catatan' => 'Backup penuh basis data dan pengecekan log server berhasil.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-11-18', 'jenis' => 'Instruksi Pimpinan', 'judul' => 'Penarikan kabel LAN baru & instalasi Access Point',
                'lokasi' => 'Gedung FT Lt. 3 Ruang 302', 'target_satker_id' => $sIjk->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['nurrahman'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-12-26', 'prioritas' => 'Tinggi', 'progres' => 75,
                'status' => 'In Progress', 'completed_date' => null,
                'catatan' => 'Penarikan kabel selesai, sedang konfigurasi SSID.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-11-19', 'jenis' => 'Instruksi Pimpinan', 'judul' => 'Penyusunan dokumen laporan operasional bulanan UPT IJK',
                'lokasi' => 'Ruang Administrasi UPT IJK', 'target_satker_id' => $sIjk->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['elmina'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-11-25', 'prioritas' => 'Sedang', 'progres' => 100,
                'status' => 'Selesai', 'completed_date' => '2026-11-22',
                'catatan' => 'Dokumen operasional telah diserahkan kepada Kepala UPT IJK.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-11-20', 'jenis' => 'Complain', 'judul' => 'Konfigurasi ulang firewall & akses VPN dosen',
                'lokasi' => 'BAAK & Fakultas Teknik', 'target_satker_id' => $sIjk->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['fiqri'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-11-21', 'prioritas' => 'Tinggi', 'progres' => 50,
                'status' => 'Terlambat', 'completed_date' => null,
                'catatan' => 'Menunggu penyesuaian sertifikat VPN dari vendor jaringan.',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'tanggal' => '2026-12-05', 'jenis' => 'Pemeliharaan Rutin', 'judul' => 'Pengecekan perangkat proyektor dan PC Lab TI',
                'lokasi' => 'Lab Komputer FT Lt. 2', 'target_satker_id' => $sFt->id, 'kode_tiket' => null,
                'pic_user_id' => $userMap['staff_ft'], 'pelapor_user_id' => null, 'instansi_pelapor' => null,
                'deadline' => '2026-12-20', 'prioritas' => 'Sedang', 'progres' => 50,
                'status' => 'In Progress', 'completed_date' => null,
                'catatan' => 'Kalibrasi proyektor dan update OS workstation praktikum.',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);

        // Contoh Laporan Masuk dari Pelapor Eksternal
        Task::create([
            'kode_tiket'       => 'TKT-2026-003',
            'tanggal'          => now()->toDateString(),
            'jenis'            => 'Complain',
            'judul'            => 'Akses jaringan presentasi tamu di Auditorium',
            'lokasi'           => 'Auditorium Gedung Utama',
            'target_satker_id' => $sIjk->id,
            'pic_user_id'      => null,
            'pelapor_user_id'  => $uMitra->id,
            'instansi_pelapor' => 'PT Mitra Teknologi Nusantara',
            'deadline'         => null,
            'prioritas'        => 'Tinggi',
            'progres'          => 0,
            'status'           => 'Menunggu Penugasan',
            'catatan'          => 'Permohonan aktivasi jalur LAN dan WiFi khusus kegiatan seminar mitra eksternal.',
        ]);
    }
}