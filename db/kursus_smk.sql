-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: May 22, 2026 at 12:30 AM
-- Server version: 8.0.44
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kursus_smk`
--

-- --------------------------------------------------------

--
-- Table structure for table `jenis_kendaraan`
--

CREATE TABLE `jenis_kendaraan` (
  `id_jenis_kendaraan` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_jenis_kendaraan` varchar(255) NOT NULL,
  `keterangan` text,
  `status_default` varchar(255) NOT NULL,
  `urutan` int DEFAULT NULL,
  `durasi_parkir_gratis` int DEFAULT NULL,
  `durasi_parkir_harian` int DEFAULT NULL,
  `tarif_perjam` int DEFAULT NULL,
  `tarif_harian` int DEFAULT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `jenis_kendaraan`
--

INSERT INTO `jenis_kendaraan` (`id_jenis_kendaraan`, `id_user`, `nama_jenis_kendaraan`, `keterangan`, `status_default`, `urutan`, `durasi_parkir_gratis`, `durasi_parkir_harian`, `tarif_perjam`, `tarif_harian`, `tanggal_update`) VALUES
(1, 1, 'MPV', 'Avanza, Livina, Xenia dan sejenisnya', 'Ya', 2, 15, 12, 3000, 25000, '2026-05-21 14:26:54'),
(2, 1, 'SUV', 'Pajero, Fortuner, Hilux, Nissan Tera, dan sejenisnya', 'Tidak', 2, 15, 12, 2500, 20000, '2026-05-21 14:26:33'),
(3, 1, 'Hatchback', 'Brio, Ayla', 'Tidak', 3, 15, 12, 2000, 20000, '2026-05-21 14:28:33');

-- --------------------------------------------------------

--
-- Table structure for table `parkir`
--

CREATE TABLE `parkir` (
  `id_parkir` int NOT NULL,
  `id_user` int NOT NULL,
  `id_jenis_kendaraan` int NOT NULL,
  `id_pintu_parkir` int DEFAULT NULL,
  `id_pintu_keluar` int DEFAULT NULL,
  `nomor_polisi` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `kode_parkir` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `tanggal_masuk` datetime NOT NULL,
  `tanggal_keluar` datetime DEFAULT NULL,
  `durasi_hari` int DEFAULT '0',
  `durasi_jam` int DEFAULT '0',
  `durasi_menit` int DEFAULT '0',
  `harga_harian` int DEFAULT '0',
  `harga_perjam` int DEFAULT '0',
  `total_bayar` int DEFAULT '0',
  `status_bayar` varchar(20) DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `tanggal_update` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parkir`
--

INSERT INTO `parkir` (`id_parkir`, `id_user`, `id_jenis_kendaraan`, `id_pintu_parkir`, `id_pintu_keluar`, `nomor_polisi`, `kode_parkir`, `tanggal_masuk`, `tanggal_keluar`, `durasi_hari`, `durasi_jam`, `durasi_menit`, `harga_harian`, `harga_perjam`, `total_bayar`, `status_bayar`, `foto`, `tanggal_update`) VALUES
(1, 1, 1, 1, NULL, 'B88EDR', '6GPJHRCQ', '2026-05-21 14:59:12', '2026-05-21 14:59:12', 0, 6, 4, 3000, 0, 18000, 'Sudah', NULL, '2026-05-21 22:01:02'),
(2, 1, 1, 4, NULL, '', 'C4VOA3Z5', '2026-05-21 20:43:23', '2026-05-21 20:43:23', 0, 0, 0, 0, 0, 0, 'Menunggu', NULL, '2026-05-22 03:43:43'),
(3, 1, 1, 1, NULL, 'B0875ERK', 'H28QJ488', '2026-05-20 03:47:00', '2026-05-20 03:47:00', 0, 0, 0, 0, 0, 0, 'Menunggu', NULL, '2026-05-22 03:48:00'),
(4, 1, 1, 1, NULL, '', '2VSVENFJ', '2026-05-21 03:48:00', '2026-05-21 03:48:00', 0, 0, 0, 0, 0, 0, 'Menunggu', NULL, '2026-05-22 03:48:12'),
(5, 1, 1, 1, NULL, 'F8888ERK', 'ZIVIFO10', '2026-05-21 03:51:00', '2026-05-21 03:51:00', 0, 0, 0, 0, 0, 0, 'Menunggu', NULL, '2026-05-22 03:51:46'),
(6, 1, 1, 1, NULL, 'R003PB', 'E8887UVP', '2026-05-21 03:51:00', '2026-05-21 03:51:00', 0, 0, 0, 0, 0, 0, 'Menunggu', NULL, '2026-05-22 03:51:59'),
(7, 1, 1, 1, NULL, 'XX', '5STJUWRW', '2026-05-13 03:52:00', '2026-05-13 03:52:00', 9, 216, 17, 3000, 3000, 261000, 'Sudah', NULL, '2026-05-22 04:09:15'),
(8, 1, 1, 1, NULL, 'B0875ERK', 'O100ECGH', '2026-05-21 04:00:00', '2026-05-21 04:00:00', 1, 24, 7, 3000, 3000, 61000, 'Sudah', NULL, '2026-05-22 04:08:09'),
(9, 1, 1, 1, NULL, 'B0875ERK', 'S1CAVLLN', '2026-05-22 04:02:00', '2026-05-22 04:02:00', 0, 0, 6, 0, 0, 0, 'Sudah', NULL, '2026-05-22 04:09:02'),
(10, 1, 1, 1, NULL, 'XXX', '3M50KXFT', '2026-05-22 04:03:00', '2026-05-22 04:03:00', 0, 0, 6, 0, 0, 0, 'Sudah', NULL, '2026-05-22 04:09:07');

-- --------------------------------------------------------

--
-- Table structure for table `pintu_parkir`
--

CREATE TABLE `pintu_parkir` (
  `id_pintu_parkir` int NOT NULL,
  `id_user` int NOT NULL,
  `nama_pintu_parkir` varchar(255) NOT NULL,
  `keterangan` text,
  `jenis_pintu` varchar(255) NOT NULL,
  `urutan` int DEFAULT NULL,
  `tanggal_update` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pintu_parkir`
--

INSERT INTO `pintu_parkir` (`id_pintu_parkir`, `id_user`, `nama_pintu_parkir`, `keterangan`, `jenis_pintu`, `urutan`, `tanggal_update`) VALUES
(1, 1, 'Pintu Masuk Barat 1', 'Pintu Barat', 'Masuk', 1, '2026-05-21 12:16:53'),
(2, 1, 'Pintu Keluar Timur 1', 'Pintuk keluar', 'Keluar', 2, '2026-05-21 12:17:10'),
(4, 1, 'Pintu Masuk Barat 2', 'Pintu masuk', 'Masuk', 3, '2026-05-21 12:17:21');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(32) NOT NULL,
  `password` varchar(256) NOT NULL,
  `akses_level` varchar(20) NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `username`, `password`, `akses_level`, `tanggal`) VALUES
(1, 'Andoyo Andoyo', 'andoyoandoyo@gmail.com', 'andoyo', '02bd2110cf6d75229745092321c819c1c72b91ad', 'Admin', '2026-05-20 07:09:15'),
(2, 'Kheira Alexandrina Andoyo', 'javawebmedia@gmail.com', 'kheira', 'fb61cc07d60735719fff32b247cbf966a784b845', 'User', '2026-05-20 07:13:32'),
(3, 'Izra Rashid Andoyo', 'izra@gmail.com', 'izra', '2ae84a8f8d0420457846192890ac86478ed3d37a', 'User', '2026-05-20 13:34:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  ADD PRIMARY KEY (`id_jenis_kendaraan`);

--
-- Indexes for table `parkir`
--
ALTER TABLE `parkir`
  ADD PRIMARY KEY (`id_parkir`),
  ADD UNIQUE KEY `nomor_parkir` (`kode_parkir`);

--
-- Indexes for table `pintu_parkir`
--
ALTER TABLE `pintu_parkir`
  ADD PRIMARY KEY (`id_pintu_parkir`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `jenis_kendaraan`
--
ALTER TABLE `jenis_kendaraan`
  MODIFY `id_jenis_kendaraan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `parkir`
--
ALTER TABLE `parkir`
  MODIFY `id_parkir` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `pintu_parkir`
--
ALTER TABLE `pintu_parkir`
  MODIFY `id_pintu_parkir` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
