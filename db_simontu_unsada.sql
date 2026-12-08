-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Des 2026 pada 19.49
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_simontu_unsada`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(120) NOT NULL,
  `jabatan` varchar(150) NOT NULL DEFAULT 'Staf Unit Kerja',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `user_id`, `nama`, `jabatan`, `created_at`, `updated_at`) VALUES
(1, 1, 'Administrator Sistem', 'Administrator Sistem UPT IJK', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(2, 2, 'Bagus Tri Mahardika', 'Kepala UPT Infrastruktur & Jaringan Komputer', '2026-12-07 06:25:20', '2026-12-07 06:25:20'),
(3, 3, 'Elmina Dahlia', 'Staf Administrasi UPT & Layanan Sistem Informasi', '2026-12-07 06:25:23', '2026-12-07 06:25:23'),
(4, 4, 'Edhy Athoilah', 'Staf Pengembangan & Pemeliharaan Sistem Informasi', '2026-12-07 06:25:24', '2026-12-07 06:25:24'),
(5, 5, 'Nur Rahman', 'Staf Pengelola Infrastruktur & Jaringan', '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(6, 6, 'M. Fiqri', 'Tim Keamanan Jaringan & Jaringan Lokal', '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(7, 7, 'Raka Pratama', 'PT Mitra Teknologi Nusantara', '2026-12-07 06:25:26', '2026-12-07 06:25:26');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_25_000001_create_simontu_tables', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_role` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `nama_role`, `created_at`, `updated_at`) VALUES
(1, 'Admin', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(2, 'Kepala', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(3, 'Staff', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(4, 'Pelapor', '2026-12-07 06:25:19', '2026-12-07 06:25:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_users`
--

CREATE TABLE `role_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `satker_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_users`
--

INSERT INTO `role_users` (`id`, `user_id`, `role_id`, `satker_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(2, 2, 2, 1, '2026-12-07 06:25:20', '2026-12-07 06:25:20'),
(3, 3, 3, 1, '2026-12-07 06:25:23', '2026-12-07 06:25:23'),
(4, 4, 3, 1, '2026-12-07 06:25:24', '2026-12-07 06:25:24'),
(5, 5, 3, 1, '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(6, 6, 3, 1, '2026-12-07 06:25:25', '2026-12-07 06:25:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `satkers`
--

CREATE TABLE `satkers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `kode_satker` varchar(30) NOT NULL,
  `nama_satker` varchar(150) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `satkers`
--

INSERT INTO `satkers` (`id`, `kode_satker`, `nama_satker`, `created_at`, `updated_at`) VALUES
(1, 'UPT-IJK', 'UPT Infrastruktur & Jaringan Komputer', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(2, 'FT', 'Fakultas Teknik', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(3, 'BAAK', 'Biro Administrasi Akademik', '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(4, 'SDM', 'Biro Sumber Daya Manusia', '2026-12-07 06:25:19', '2026-12-07 06:25:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('WUbqDTIWAkMl062VWyeY1RoJHyWnEPHOzb37HfdM', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiN1BWdTlXWFA3cU1HVVFkRzFBSmVsVGNiSEpGUWlMWHNRamRLU1dqQSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1796650478);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tasks`
--

CREATE TABLE `tasks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jenis` enum('Complain','Instruksi Pimpinan','Pemeliharaan Rutin','Pengembangan Sistem') NOT NULL DEFAULT 'Complain',
  `judul` varchar(200) NOT NULL,
  `lokasi` varchar(150) NOT NULL,
  `kode_tiket` varchar(30) DEFAULT NULL,
  `pic_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `pelapor_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `instansi_pelapor` varchar(150) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `prioritas` enum('Tinggi','Sedang','Rendah') NOT NULL DEFAULT 'Sedang',
  `progres` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` enum('Menunggu Penugasan','Pending','In Progress','Selesai','Terlambat') NOT NULL DEFAULT 'Pending',
  `completed_date` date DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `tasks`
--

INSERT INTO `tasks` (`id`, `tanggal`, `jenis`, `judul`, `lokasi`, `kode_tiket`, `pic_user_id`, `pelapor_user_id`, `instansi_pelapor`, `deadline`, `prioritas`, `progres`, `status`, `completed_date`, `catatan`, `created_at`, `updated_at`) VALUES
(1, '2026-11-11', 'Complain', 'Inet mati', 'R. dosen FT', NULL, 6, NULL, NULL, '2026-11-12', 'Tinggi', 100, 'Selesai', '2026-11-11', 'Penggantian konektor RJ45 dan restart switch lantai 2 selesai dilakukan.', '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(2, '2026-11-14', 'Pemeliharaan Rutin', 'Backup database SIAKAD & pemeliharaan server', 'Ruang Data Center UPT IJK', NULL, 4, NULL, NULL, '2026-11-16', 'Tinggi', 100, 'Selesai', '2026-11-15', 'Backup penuh basis data dan pengecekan log server berhasil.', '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(3, '2026-11-18', 'Instruksi Pimpinan', 'Penarikan kabel LAN baru & instalasi Access Point', 'Gedung FT Lt. 3 Ruang 302', NULL, 5, NULL, NULL, '2026-11-26', 'Tinggi', 70, 'Terlambat', NULL, 'Penarikan kabel selesai, sedang konfigurasi SSID.', '2026-12-07 06:25:25', '2026-12-07 06:27:36'),
(4, '2026-11-19', 'Instruksi Pimpinan', 'Penyusunan dokumen laporan operasional bulanan UPT IJK', 'Ruang Administrasi UPT IJK', NULL, 3, NULL, NULL, '2026-11-25', 'Sedang', 100, 'Selesai', '2026-11-22', 'Dokumen operasional telah diserahkan kepada Kepala UPT IJK.', '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(5, '2026-11-20', 'Complain', 'Konfigurasi ulang firewall & akses VPN dosen', 'BAAK & Fakultas Teknik', NULL, 6, NULL, NULL, '2026-11-21', 'Tinggi', 60, 'Terlambat', NULL, 'Menunggu penyesuaian sertifikat VPN dari vendor jaringan.', '2026-12-07 06:25:25', '2026-12-07 06:25:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uname` varchar(60) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(120) NOT NULL,
  `email` varchar(120) NOT NULL,
  `status` enum('Aktif','Nonaktif') NOT NULL DEFAULT 'Aktif',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `uname`, `password`, `nama`, `email`, `status`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$UZTHHKH5IM/bJuu6hb4h4OY/kd0.vPV5dZd9BtIZvjM4OIILJVEru', 'Administrator Sistem', 'admin.ijk@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:19', '2026-12-07 06:25:19'),
(2, 'bagus', '$2y$12$M6EisWVbLzTaZ1noPJ85/uLj7TaKQJYoKRev4484UJ85h9uhg6xiu', 'Bagus Tri Mahardika', 'bagus.tm@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:20', '2026-12-07 06:25:20'),
(3, 'elmina', '$2y$12$JFIWAQmR3QEGObNFSif2kuRFohsGWJ5TxTcXRsejfMfVwn50kR7aC', 'Elmina Dahlia', 'elmina.dahlia@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:20', '2026-12-07 06:25:20'),
(4, 'edhy', '$2y$12$4t316RV5mDTa7WdhNN5rTumao9OWIOI1NfdfNjrxzFFMdhC/ikxsO', 'Edhy Athoilah', 'edhy.athoilah@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:24', '2026-12-07 06:25:24'),
(5, 'nurrahman', '$2y$12$o4pnhOkM.04FIUwoE0vGYOBPBs86EYgrw2nG6ALU93okgxDSj2L36', 'Nur Rahman', 'nur.rahman@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(6, 'fiqri', '$2y$12$GF7tcfctM6yP8ov.7Jc4aeh1eZ1RbTj4r6f7r3lW2aIzt3NjS.Mye', 'M. Fiqri', 'm.fiqri@unsada.ac.id', 'Aktif', NULL, '2026-12-07 06:25:25', '2026-12-07 06:25:25'),
(7, 'mitra01', '$2y$12$URY0PWz36FPX/v/O9RcjP.TXm0FYkuCd.kdyDpgFN32/TGmw6cXGi', 'Raka Pratama', 'raka@mitrateknologi.id', 'Aktif', NULL, '2026-12-07 06:25:26', '2026-12-07 06:25:26');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `karyawan_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_nama_role_unique` (`nama_role`);

--
-- Indeks untuk tabel `role_users`
--
ALTER TABLE `role_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_users_user_id_foreign` (`user_id`),
  ADD KEY `role_users_role_id_foreign` (`role_id`),
  ADD KEY `role_users_satker_id_foreign` (`satker_id`);

--
-- Indeks untuk tabel `satkers`
--
ALTER TABLE `satkers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `satkers_kode_satker_unique` (`kode_satker`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tasks_kode_tiket_unique` (`kode_tiket`),
  ADD KEY `tasks_pic_user_id_foreign` (`pic_user_id`),
  ADD KEY `tasks_pelapor_user_id_foreign` (`pelapor_user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_uname_unique` (`uname`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `role_users`
--
ALTER TABLE `role_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `satkers`
--
ALTER TABLE `satkers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `karyawan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `role_users`
--
ALTER TABLE `role_users`
  ADD CONSTRAINT `role_users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_users_satker_id_foreign` FOREIGN KEY (`satker_id`) REFERENCES `satkers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tasks`
--
ALTER TABLE `tasks`
  ADD CONSTRAINT `tasks_pelapor_user_id_foreign` FOREIGN KEY (`pelapor_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `tasks_pic_user_id_foreign` FOREIGN KEY (`pic_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
