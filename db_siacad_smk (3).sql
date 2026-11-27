-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 02:27 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.36

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_siacad_smk`
--

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` int NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `nip`, `nama`, `jenis_kelamin`, `user_id`) VALUES
(1, '4566686', 'Budi Santoso, S.Kom', 'L', 2),
(2, '199005052015022002', 'Siti Aminah, M.Pd.', 'P', 3),
(4, '4566686', 'Budi Santoso, S.Kom', 'L', 2),
(5, '198707072011011005', 'Eko Prasetyo, S.T.', 'L', 3),
(6, '45767', 'Jenny Nur Apriyanti S.Pd', 'P', 9),
(7, '54567', 'Thalassa Galatea S.Pd', 'P', 10),
(10, '6437689', 'Jamal S.Pd', 'L', 13),
(11, '54654', 'Mutiara Zahra,S.Pd.', 'P', 20),
(12, '56546', 'Intana S.Kom', 'P', 21),
(13, '6786899', 'Azkara S.H.,S.Kom', 'L', 23),
(14, '787889', 'Sasa Umama S.Pd', 'P', 27),
(15, '6786872', 'Naisa S.Pd', 'P', 28);

-- --------------------------------------------------------

--
-- Table structure for table `mapel`
--

CREATE TABLE `mapel` (
  `id` int NOT NULL,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `guru_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mapel`
--

INSERT INTO `mapel` (`id`, `kode_mapel`, `nama_mapel`, `guru_id`) VALUES
(1, 'MP01', 'Matematika', 1),
(2, 'MP02', 'Bahasa Indonesia', 2),
(4, 'MP04', 'Bahasa Inggris', 4),
(5, 'MP05', 'Bahasa Italy', 5),
(8, 'MP126', 'PJOK', 10),
(10, 'MPUU12', 'Desain kreatif', 11),
(11, 'MP551', 'Bahasa Arab', 14);

-- --------------------------------------------------------

--
-- Table structure for table `mengajar`
--

CREATE TABLE `mengajar` (
  `id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `guru_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `mengajar`
--

INSERT INTO `mengajar` (`id`, `mapel_id`, `siswa_id`, `guru_id`) VALUES
(13, 10, 6, 11),
(14, 10, 7, 11),
(15, 8, 6, 10);

-- --------------------------------------------------------

--
-- Table structure for table `nilai_rapor`
--

CREATE TABLE `nilai_rapor` (
  `id` int NOT NULL,
  `siswa_id` int NOT NULL,
  `mapel_id` int NOT NULL,
  `nilai_kkm` int NOT NULL,
  `nilai_pengetahuan` int NOT NULL,
  `nilai_keterampilan` int NOT NULL,
  `Keterangan` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `nilai_rapor`
--

INSERT INTO `nilai_rapor` (`id`, `siswa_id`, `mapel_id`, `nilai_kkm`, `nilai_pengetahuan`, `nilai_keterampilan`, `Keterangan`) VALUES
(14, 6, 10, 75, 97, 98, 'sanga baik baik'),
(15, 6, 8, 75, 97, 99, 'Sangat Baik');

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` int NOT NULL,
  `nis` varchar(10) NOT NULL,
  `nama_siswa` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `nis`, `nama_siswa`, `kelas`, `jenis_kelamin`, `user_id`) VALUES
(6, '75465785', 'Viona Apnikaa', '11 RPL 1', 'P', 7),
(7, '5671254', 'Refi Trias Saputra', '11 RPL 2', 'L', 8),
(8, '7526755', 'Dinar Mufidah', '11 RPL 1', 'P', 14),
(9, '67853', 'Davina Genyas ', '11 RPL 1', 'P', 15),
(10, '9876721', 'Zahra Salsabila', '11 RPL 1', 'P', 16),
(11, '123575', 'Raihan Humaidy', '11 RPL 2', 'L', 17),
(12, '7674367', 'Intan Amalia', '11 RPL 3', 'P', 18),
(13, '678217', 'Annisa Rahma', '11 RPL 4', 'P', 19),
(15, '5675299', 'Fera Mahatawa', '11 RPL 3', 'P', 26);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(2, 'guru_budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', '2026-10-29 23:59:44'),
(3, 'guru_siti', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'guru', '2026-10-29 23:59:44'),
(6, 'jena', '12345', 'admin', '2026-10-30 05:30:40'),
(7, 'vio', '12345', 'siswa', '2026-10-30 13:34:45'),
(8, 'trias', '$2y$10$Z1XCLRU4UNIbd5hULHXqX.oT68GcfwV7.VNv.DAWfAo72E/7miPqG', 'siswa', '2026-10-30 15:25:32'),
(9, 'jenny', '$2y$10$2ulrPzSbvcYcZK7m.GIkPuEe.4jYBEDMVDhiYvH5VLSeLg/nNi5Fy', 'guru', '2026-10-30 15:46:17'),
(10, 'assa', '$2y$10$uvOE8aSlbH/CmSuw9mV3t.SCiATK65Cy7jVvos033pgSJ6M7o4ecq', 'guru', '2026-10-30 15:47:18'),
(13, 'jamal', '$2y$10$WPGBTRzeecanB2KpSZSEHuheuDsfVYPP6GZ6Upx8gwpXhTaXO3/kW', 'guru', '2026-11-01 12:16:06'),
(14, 'narr', '$2y$10$iufXrJPoDteuDscHcq4S7eztcIEwBVUI6IMH.UaMuimkCRzqk9Ap6', 'siswa', '2026-11-01 12:17:44'),
(15, 'pinapinn', '$2y$10$lwGdIFTrn//qN86x2312ceG5L3AZQ6700xI0d68cbYU0Uo3NlNIBK', 'siswa', '2026-11-01 12:19:27'),
(16, 'Jajah', '$2y$10$c/NDF6Ewv8It9aTjTqwxeOwfu2TADIEzVz86n0nDdmEY8aTHixYfq', 'siswa', '2026-11-01 12:20:16'),
(17, 'rai', '$2y$10$2rnkwVOGwRCKaCCOtAsq0.ZQ4zH3tRCS23pcw5t/2crvWXK57wi3C', 'siswa', '2026-11-01 12:22:18'),
(18, 'amali', '$2y$10$sV2Jx75yOt58iNNZm56KUOoCxs.bdxZIxwAZEMXUFnukusynBBXwi', 'siswa', '2026-11-01 12:23:17'),
(19, 'nisa', '$2y$10$/6FRRl5cWBlQgyEHfOIju.GdQKGlKCWctERu9AbaDa58U48gdb4vK', 'siswa', '2026-11-01 12:24:37'),
(20, 'mutia', '$2y$10$kYV67Me9pgx0/f8xQnEH/eesSKHxKdw9f/5smrQnzVitfDaSmiSrK', 'guru', '2026-11-10 12:37:45'),
(21, 'intan', '$2y$10$CQYYOm8LSkLo.iOhGK/y0udJNcqH3V7qyDd3L7qtUW0ux4QQw4I1.', 'guru', '2026-11-10 14:53:11'),
(22, 'salama', '$2y$10$k5IC5l1Nk.3sTMK33mUGNuQGA9PbUYEJiQUqsXqlKOGHg0t0I9ujm', 'admin', '2026-11-10 14:53:41'),
(23, 'kara', '$2y$10$sVOi9h1M841LHx/mELxv3eOELSOffUN5R7ebqxyUfKrA0O5vFB3sC', 'guru', '2026-11-10 14:54:55'),
(25, 'alaska', '$2y$10$x/YVnj3ZKkIAH1wt9bcKMOu1DkGPFYCsHWDFInaRw2RhNeN50C2/6', 'admin', '2026-11-15 12:16:11'),
(26, 'fera', '$2y$10$.gGjN2r4Dz/MTA71JoSQDeWrMr8zBfNfJLmcjXR3KazX8NZa08i02', 'siswa', '2026-11-15 12:17:10'),
(27, 'umamasa', '$2y$10$EUxaMlMgHM9bXBRWTB56Zu9tuk.E3h/4wtRLVN5Uq./XiknfweB/S', 'guru', '2026-11-15 12:18:28'),
(28, 'nai', '$2y$10$Fe6FcJX9wTSdjeuhst/STuVrz6nvOqaqa.CjvU8i6s13GfkcZfHSe', 'guru', '2026-11-15 12:19:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_guru_user` (`user_id`);

--
-- Indexes for table `mapel`
--
ALTER TABLE `mapel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mapel_guru` (`guru_id`);

--
-- Indexes for table `mengajar`
--
ALTER TABLE `mengajar`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_mengajar_mapel` (`mapel_id`),
  ADD KEY `fk_mengajar_siswa` (`siswa_id`);

--
-- Indexes for table `nilai_rapor`
--
ALTER TABLE `nilai_rapor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_nilairepor_siswa` (`siswa_id`),
  ADD KEY `fk_nilairepor_mapel` (`mapel_id`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_siswa_user` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `mapel`
--
ALTER TABLE `mapel`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `mengajar`
--
ALTER TABLE `mengajar`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `nilai_rapor`
--
ALTER TABLE `nilai_rapor`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `fk_guru_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mapel`
--
ALTER TABLE `mapel`
  ADD CONSTRAINT `fk_mapel_guru` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `mengajar`
--
ALTER TABLE `mengajar`
  ADD CONSTRAINT `fk_mengajar_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mengajar_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `nilai_rapor`
--
ALTER TABLE `nilai_rapor`
  ADD CONSTRAINT `fk_nilairepor_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_nilairepor_siswa` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `fk_siswa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
