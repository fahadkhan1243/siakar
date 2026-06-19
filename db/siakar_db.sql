-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Jun 2026 pada 10.30
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `siakar_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi`
--

CREATE TABLE `absensi` (
  `id` int(11) NOT NULL,
  `karyawan_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL,
  `pulang_awal` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = pulang lebih awal dari jadwal',
  `pulang_awal_alasan` varchar(100) DEFAULT NULL COMMENT 'Kategori alasan: Izin, Sakit, Dinas Luar, Keperluan Mendadak',
  `pulang_awal_keterangan` text DEFAULT NULL COMMENT 'Keterangan tambahan alasan pulang awal',
  `pulang_awal_bukti` varchar(255) DEFAULT NULL COMMENT 'Nama file bukti pendukung (opsional)',
  `status` enum('Hadir','Terlambat','Izin','Sakit','Cuti','Alfa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi`
--

INSERT INTO `absensi` (`id`, `karyawan_id`, `tanggal`, `jam_masuk`, `jam_keluar`, `pulang_awal`, `pulang_awal_alasan`, `pulang_awal_keterangan`, `pulang_awal_bukti`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-06-08', '07:55:00', '17:05:00', 0, NULL, NULL, NULL, 'Hadir', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(2, 3, '2026-06-08', '08:20:00', NULL, 0, NULL, NULL, NULL, 'Terlambat', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(3, 2, '2026-06-09', NULL, NULL, 0, NULL, NULL, NULL, 'Cuti', '2026-06-09 07:43:18', '2026-06-09 08:24:32'),
(5, 2, '2026-06-10', NULL, NULL, 0, NULL, NULL, NULL, 'Cuti', '2026-06-09 08:24:32', '2026-06-09 08:24:32'),
(6, 2, '2026-06-11', NULL, NULL, 0, NULL, NULL, NULL, 'Cuti', '2026-06-09 08:24:32', '2026-06-09 08:24:32'),
(7, 2, '2026-06-12', NULL, NULL, 0, NULL, NULL, NULL, 'Cuti', '2026-06-09 08:24:32', '2026-06-09 08:24:32'),
(8, 5, '2026-06-11', '04:59:45', NULL, 0, NULL, NULL, NULL, 'Terlambat', '2026-06-11 02:59:45', '2026-06-11 02:59:45'),
(9, 9, '2026-06-11', '06:04:47', NULL, 0, NULL, NULL, NULL, 'Hadir', '2026-06-11 04:04:47', '2026-06-11 04:04:47'),
(10, 6, '2026-06-11', '06:16:25', '06:18:45', 0, NULL, NULL, NULL, 'Hadir', '2026-06-11 04:16:25', '2026-06-11 04:18:45'),
(11, 3, '2026-06-11', '14:18:48', '14:19:24', 1, 'Sakit', 'demam tinggi', 'PULANG_3_20260611_141924.jpg', 'Terlambat', '2026-06-11 07:18:48', '2026-06-11 07:19:24'),
(12, 9, '2026-06-18', '16:19:37', '16:19:41', 0, NULL, NULL, NULL, 'Terlambat', '2026-06-18 09:19:37', '2026-06-18 09:19:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `aktivitas_log`
--

CREATE TABLE `aktivitas_log` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `aktivitas` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `aktivitas_log`
--

INSERT INTO `aktivitas_log` (`id`, `user_id`, `aktivitas`, `created_at`) VALUES
(1, 1, 'Admin melakukan login ke sistem', '2026-06-08 16:13:01'),
(2, 1, 'Admin menyetujui pengajuan sakit Citra Lestari', '2026-06-08 16:13:01'),
(3, 2, 'Budi melakukan absensi masuk', '2026-06-08 16:13:01'),
(4, 2, 'Budi Raharjo melakukan Absen Masuk pada pukul 09:43:18 (Terlambat)', '2026-06-09 07:43:18'),
(5, 2, 'Budi Raharjo melakukan Absen Pulang pada pukul 09:44:01', '2026-06-09 07:44:01'),
(6, 2, 'Budi Raharjo mengajukan permohonan dispensasi (Cuti) mulai 2026-06-09 s.d 2026-06-14', '2026-06-09 08:23:23'),
(7, 1, 'System Administrator mengubah status pengajuan Cuti (Budi Raharjo) menjadi: Disetujui', '2026-06-09 08:24:32'),
(8, 1, 'System Administrator mengubah status pengajuan Cuti (Budi Raharjo) menjadi: Ditolak', '2026-06-09 17:27:49'),
(9, 1, 'System Administrator memperbarui akun login untuk Amelda (Username: amelda)', '2026-06-11 01:33:43'),
(10, 1, 'System Administrator memperbarui akun login untuk Yudi (Username: yudi)', '2026-06-11 01:33:56'),
(11, 1, 'System Administrator memperbarui akun login untuk Fahad Hariri (Username: FAhadhariri)', '2026-06-11 01:34:24'),
(12, 1, 'System Administrator memperbarui akun login untuk Citra Lestari (Username: citralestari)', '2026-06-11 01:34:51'),
(13, 4, 'Fahad Hariri melakukan Absen Masuk (Terlambat)', '2026-06-11 02:59:45'),
(14, 8, 'Amelda melakukan absen masuk (Hadir) pukul 06:04', '2026-06-11 04:04:47'),
(15, 5, 'Yudi melakukan absen masuk (Hadir) pukul 06:16', '2026-06-11 04:16:25'),
(16, 5, 'Yudi melakukan absen pulang pukul 06:18', '2026-06-11 04:18:45'),
(17, 3, 'Citra Lestari melakukan absen masuk (Terlambat) pukul 14:18', '2026-06-11 07:18:48'),
(18, 3, 'Citra Lestari melakukan absen pulang LEBIH AWAL pukul 14:19 (Alasan: Sakit)', '2026-06-11 07:19:24'),
(19, 8, 'Amelda melakukan absen masuk (Terlambat) pukul 16:19', '2026-06-18 09:19:37'),
(20, 8, 'Amelda melakukan absen pulang pukul 16:19', '2026-06-18 09:19:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `hari_kerja`
--

CREATE TABLE `hari_kerja` (
  `id` int(11) NOT NULL,
  `hari` varchar(15) NOT NULL,
  `status` enum('Kerja','Libur') NOT NULL DEFAULT 'Kerja',
  `jam_masuk` time NOT NULL DEFAULT '08:00:00',
  `jam_pulang` time NOT NULL DEFAULT '17:00:00',
  `toleransi` int(11) NOT NULL DEFAULT 15,
  `toleransi_pulang` int(11) NOT NULL DEFAULT 30 COMMENT 'Toleransi menit sebelum jam pulang yang masih dianggap normal'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `hari_kerja`
--

INSERT INTO `hari_kerja` (`id`, `hari`, `status`, `jam_masuk`, `jam_pulang`, `toleransi`, `toleransi_pulang`) VALUES
(1, 'Senin', 'Kerja', '08:00:00', '15:00:00', 15, 30),
(2, 'Selasa', 'Kerja', '08:00:00', '15:00:00', 15, 30),
(3, 'Rabu', 'Kerja', '08:00:00', '15:00:00', 15, 30),
(4, 'Kamis', 'Kerja', '08:00:00', '15:00:00', 15, 30),
(5, 'Jumat', 'Kerja', '08:00:00', '15:00:00', 15, 30),
(6, 'Sabtu', 'Libur', '00:00:00', '00:00:00', 0, 30),
(7, 'Minggu', 'Libur', '00:00:00', '00:00:00', 0, 30);

-- --------------------------------------------------------

--
-- Struktur dari tabel `izin_cuti`
--

CREATE TABLE `izin_cuti` (
  `id` int(11) NOT NULL,
  `karyawan_id` int(11) NOT NULL,
  `jenis` enum('Izin','Sakit','Cuti') NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `alasan` text NOT NULL,
  `status` enum('Pending','Disetujui','Ditolak') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `izin_cuti`
--

INSERT INTO `izin_cuti` (`id`, `karyawan_id`, `jenis`, `tanggal_mulai`, `tanggal_selesai`, `alasan`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Cuti', '2026-06-15', '2026-06-17', 'Acara keluarga di luar kota', 'Ditolak', '2026-06-08 16:13:01', '2026-06-09 17:27:49'),
(2, 3, 'Sakit', '2026-06-05', '2026-06-06', 'Demam tinggi, butuh istirahat', 'Disetujui', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(3, 2, 'Cuti', '2026-06-09', '2026-06-14', 'acara keluarga', 'Disetujui', '2026-06-09 08:23:23', '2026-06-09 08:24:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jabatan`
--

CREATE TABLE `jabatan` (
  `id` int(11) NOT NULL,
  `nama_jabatan` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jabatan`
--

INSERT INTO `jabatan` (`id`, `nama_jabatan`, `created_at`, `updated_at`) VALUES
(1, 'Manager IT', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(2, 'Senior Programmer', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(3, 'UI/UX Designer', '2026-06-08 16:13:01', '2026-06-08 16:13:01'),
(4, 'HR Specialist', '2026-06-08 16:13:01', '2026-06-10 10:05:00'),
(5, 'Business analyst', '2026-06-10 10:04:39', '2026-06-10 10:04:39'),
(6, 'HRD', '2026-06-11 00:53:47', '2026-06-11 00:53:47'),
(7, 'Admin', '2026-06-18 09:11:54', '2026-06-18 09:11:54');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jam_kerja`
--

CREATE TABLE `jam_kerja` (
  `id` int(11) NOT NULL,
  `jam_masuk` time NOT NULL,
  `jam_keluar` time NOT NULL,
  `toleransi_keterlambatan` int(11) DEFAULT 0 COMMENT 'Satuan dalam Menit',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) NOT NULL,
  `nik` varchar(50) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) DEFAULT NULL,
  `jabatan_id` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT 'default.png',
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `nik`, `nama`, `email`, `telepon`, `jabatan_id`, `foto`, `status`, `created_at`, `updated_at`) VALUES
(2, '3322126732', 'Budi Raharjo', 'budi@siakar.id', '081234567891', 2, 'KRY_2_1781141816.jpg', 'Aktif', '2026-06-08 16:13:01', '2026-06-11 01:36:56'),
(3, '3322125763', 'Citra Lestari', 'citra@siakar.id', '081234567892', 3, 'KRY_3_1781141808.jpg', 'Aktif', '2026-06-08 16:13:01', '2026-06-11 01:36:48'),
(5, '3322134534', 'Fahad Hariri', 'simic@gmail.com', '0827271222', 2, 'default.png', 'Aktif', '2026-06-09 17:11:10', '2026-06-10 05:37:09'),
(6, '3321212132', 'Yudi', 'yau@gmail.com', '0897868556', 1, 'KRY_6_1781141784.jpg', 'Aktif', '2026-06-09 17:24:42', '2026-06-11 04:06:07'),
(9, '33221256565', 'Amelda', 'krisna@gmail.com', '0895665456', 5, 'KRY_9_1781141772.jpg', 'Aktif', '2026-06-10 23:44:06', '2026-06-11 01:36:12'),
(10, '3322145452', 'Akbar Rozaki', 'akbar@gmail.com', '089787787662', 7, 'KRY_10_1781774318.jpg', 'Aktif', '2026-06-18 09:12:39', '2026-06-18 09:18:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Karyawan') NOT NULL,
  `karyawan_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `foto` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `karyawan_id`, `created_at`, `updated_at`, `foto`) VALUES
(1, 'admin', '$2y$10$9cpMZw4ETcGR7ZUMDeViAO9dA1SoMj57KDl6XwdYI2dsCFkR7aq4m', 'Admin', NULL, '2026-06-08 16:13:01', '2026-06-09 06:51:50', 'default.png'),
(2, 'budi', '$2y$10$2p7/OUpnL5XjIQty2Ywz4.koBm9JsGtKjYvwtD5vyIMM3S699cqa.', 'Karyawan', 2, '2026-06-08 16:13:01', '2026-06-09 17:24:03', 'KRY_2_1781025843.jpg'),
(3, 'citralestari', '$2y$10$DZg01qFlfu7yxC/QYyinduaTigBU5EOQqFNAkPq7T3UL7bxp8ubLy', 'Karyawan', 3, '2026-06-08 16:13:01', '2026-06-11 01:34:51', 'KRY_3_1781025789.jpg'),
(4, 'FAhadhariri', '$2y$10$4RzlLm1RJow73hfnY9wb9.Fo7.ec7YX93.1bFkv5Q3ba9Qw031NMe', 'Karyawan', 5, '2026-06-09 17:11:10', '2026-06-11 01:34:24', 'KRY_5_1781025964.jpg'),
(5, 'yudi', '$2y$10$tC4XRWaB5HdhNcx7uLlqWOmWeOjyqg.N2MT1DELEasy53CktokN9G', 'Karyawan', 6, '2026-06-09 17:24:42', '2026-06-11 01:33:56', 'KRY_6_1781139872.jpg'),
(8, 'amelda', '$2y$10$ELnhPviTu.4EsoRpIfNnzuuOidYn5ynDGA3lEJfm3n4pTSqrOeGI.', 'Karyawan', 9, '2026-06-10 23:44:06', '2026-06-11 01:33:43', 'KRY_9_1781135075.jpg'),
(9, '3322145452', '$2y$10$aK5dWriyldm5TMlFGHSL1O4ix.wIczfsj7JvP116CTKP1raM/O/fu', 'Karyawan', 10, '2026-06-18 09:12:40', '2026-06-18 09:12:40', 'default.png');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `karyawan_tanggal_unique` (`karyawan_id`,`tanggal`);

--
-- Indeks untuk tabel `aktivitas_log`
--
ALTER TABLE `aktivitas_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_log_users` (`user_id`);

--
-- Indeks untuk tabel `hari_kerja`
--
ALTER TABLE `hari_kerja`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hari` (`hari`);

--
-- Indeks untuk tabel `izin_cuti`
--
ALTER TABLE `izin_cuti`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_izin_cuti_karyawan` (`karyawan_id`);

--
-- Indeks untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jam_kerja`
--
ALTER TABLE `jam_kerja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_karyawan_jabatan` (`jabatan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `fk_users_karyawan` (`karyawan_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi`
--
ALTER TABLE `absensi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `aktivitas_log`
--
ALTER TABLE `aktivitas_log`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `hari_kerja`
--
ALTER TABLE `hari_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `izin_cuti`
--
ALTER TABLE `izin_cuti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jabatan`
--
ALTER TABLE `jabatan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `jam_kerja`
--
ALTER TABLE `jam_kerja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi`
--
ALTER TABLE `absensi`
  ADD CONSTRAINT `fk_absensi_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `aktivitas_log`
--
ALTER TABLE `aktivitas_log`
  ADD CONSTRAINT `fk_log_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `izin_cuti`
--
ALTER TABLE `izin_cuti`
  ADD CONSTRAINT `fk_izin_cuti_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_karyawan_jabatan` FOREIGN KEY (`jabatan_id`) REFERENCES `jabatan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_karyawan` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
