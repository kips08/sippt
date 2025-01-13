-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2019 at 12:35 PM
-- Server version: 10.4.6-MariaDB
-- PHP Version: 7.3.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `memperin`
--

-- --------------------------------------------------------

--
-- Table structure for table `file_uji_kalibrasi`
--

CREATE TABLE `file_uji_kalibrasi` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `file` text NOT NULL,
  `file_name` text NOT NULL,
  `ext` varchar(8) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `file_uji_kalibrasi`
--

INSERT INTO `file_uji_kalibrasi` (`id`, `id_pengajuan`, `file`, `file_name`, `ext`, `created_at`, `updated_at`) VALUES
(1, 2, '1571479311img-6181554-0001.pdf', 'img-6181554-0001.pdf', 'pdf', '2019-10-19 17:01:51', '2019-10-19 10:01:51'),
(2, 3, '1571579382test doc.pdf', 'test doc.pdf', 'pdf', '2019-10-20 20:49:42', '2019-10-20 13:49:42'),
(3, 12, '1572175870img-6181554-0001.pdf', 'img-6181554-0001.pdf', 'pdf', '2019-10-27 18:31:10', '2019-10-27 11:31:10'),
(4, 23, '1574084986Radiogram Rakornas Dukcapil II 2019 (Jakarta, 25 s.d. 27 November 2019).pdf', 'Radiogram Rakornas Dukcapil II 2019 (Jakarta, 25 s.d. 27 November 2019).pdf', 'pdf', '2019-11-18 20:49:46', '2019-11-18 13:49:46');

-- --------------------------------------------------------

--
-- Table structure for table `history_pengajuan`
--

CREATE TABLE `history_pengajuan` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `urutan` int(11) DEFAULT 0,
  `role_id` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `notes` text DEFAULT NULL,
  `type` varchar(20) DEFAULT 'NULL',
  `status_by` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `history_pengajuan`
--

INSERT INTO `history_pengajuan` (`id`, `id_pengajuan`, `urutan`, `role_id`, `status`, `notes`, `type`, `status_by`, `created_at`, `updated_at`) VALUES
(1, 1, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-19 15:14:31', '2019-10-19 08:14:31'),
(2, 1, 1, 1, 3, 'demo', 'NULL', 1, '2019-10-19 16:59:47', '2019-10-19 09:59:47'),
(3, 2, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-19 17:01:51', '2019-10-19 10:01:51'),
(4, 3, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-20 20:49:42', '2019-10-20 13:49:42'),
(5, 3, 1, 2, 3, 'test aja', 'NULL', 2, '2019-10-20 20:52:31', '2019-10-20 13:52:31'),
(6, 3, 2, 4, 3, 'dephead approve', 'NULL', 5, '2019-10-20 20:54:48', '2019-10-20 13:54:48'),
(7, 3, 3, 7, 3, 'teknisi demo', 'NULL', 4, '2019-10-20 20:55:50', '2019-10-20 13:55:50'),
(8, 4, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-21 07:32:54', '2019-10-21 00:32:54'),
(9, 5, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-21 07:56:44', '2019-10-21 00:56:44'),
(10, 5, 1, 9, 3, 'verifikasi dokumen & Bahan sudah dilakukan', 'NULL', 6, '2019-10-21 08:01:02', '2019-10-21 01:01:02'),
(11, 5, 2, 10, 3, 'Dokumen dan Bahan sudah valid', 'NULL', 7, '2019-10-21 10:03:24', '2019-10-21 03:03:24'),
(12, 5, 3, 11, 2, 'dokumen ada yang salah', 'NULL', 8, '2019-10-21 10:05:50', '2019-10-21 03:05:50'),
(13, 5, 3, 11, 2, 'dokumen ada yang salah', 'NULL', 8, '2019-10-21 10:06:01', '2019-10-21 03:06:01'),
(14, 6, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-21 10:16:07', '2019-10-21 03:16:07'),
(15, 7, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-22 08:58:07', '2019-10-22 01:58:07'),
(16, 8, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-26 20:42:20', '2019-10-26 13:42:20'),
(17, 8, 1, 2, 2, 'tes batal -  ubah jadwal', 'NULL', 2, '2019-10-26 23:39:48', '2019-10-26 16:39:48'),
(18, 9, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-26 23:49:10', '2019-10-26 16:49:10'),
(19, 9, 1, 2, 2, 'tes reject mundur', 'NULL', 2, '2019-10-27 00:27:20', '2019-10-26 17:27:20'),
(20, 10, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-27 08:48:14', '2019-10-27 01:48:14'),
(21, 10, 1, 9, 3, 'approve level 1', 'NULL', 6, '2019-10-27 09:52:03', '2019-10-27 02:52:03'),
(22, 10, 2, 10, 2, 'reject mundur', 'NULL', 7, '2019-10-27 10:01:26', '2019-10-27 03:01:26'),
(23, 11, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-27 10:44:05', '2019-10-27 03:44:05'),
(24, 11, 1, 2, 3, 'approve level 1', 'NULL', 2, '2019-10-27 10:45:12', '2019-10-27 03:45:12'),
(25, 11, 2, 4, 2, 'reject mundur', 'NULL', 5, '2019-10-27 10:59:47', '2019-10-27 03:59:47'),
(26, 12, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-27 18:31:10', '2019-10-27 11:31:10'),
(27, 12, 1, 2, 3, 'oke demo', 'NULL', 2, '2019-10-27 18:32:42', '2019-10-27 11:32:42'),
(28, 12, 2, 4, 2, 'reject mundur', 'NULL', 5, '2019-10-27 18:34:31', '2019-10-27 11:34:31'),
(29, 12, 1, 2, 3, 'demo user', 'NULL', 2, '2019-10-27 18:36:27', '2019-10-27 11:36:27'),
(30, 12, 2, 4, 3, 'demo user', 'NULL', 5, '2019-10-27 18:37:21', '2019-10-27 11:37:21'),
(31, 12, 3, 7, 3, 'oke approve', 'NULL', 4, '2019-10-27 18:41:21', '2019-10-27 11:41:21'),
(32, 13, 0, NULL, 1, NULL, 'NULL', 0, '2019-10-27 21:23:53', '2019-10-27 14:23:53'),
(33, 13, 1, 2, 3, 'approve level 1', 'NULL', 2, '2019-10-27 21:29:34', '2019-10-27 14:29:34'),
(34, 13, 2, 4, 2, 'reject mundur', 'NULL', 5, '2019-10-27 21:32:53', '2019-10-27 14:32:53'),
(35, 14, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-13 00:19:09', '2019-11-12 17:19:09'),
(36, 15, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-13 00:23:00', '2019-11-12 17:23:00'),
(37, 19, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-15 15:10:17', '2019-11-15 08:10:17'),
(38, 20, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-18 07:31:25', '2019-11-18 00:31:25'),
(39, 20, 1, 2, 3, '', 'NULL', 2, '2019-11-18 07:42:26', '2019-11-18 00:42:26'),
(40, 20, 2, 2, 3, '', 'NULL', 5, '2019-11-18 07:45:02', '2019-11-18 00:45:02'),
(41, 20, 2, 2, 3, '', 'NULL', 7, '2019-11-18 07:47:17', '2019-11-18 00:47:17'),
(42, 20, 3, 2, 3, '', 'NULL', 4, '2019-11-18 07:50:03', '2019-11-18 00:50:03'),
(43, 21, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-18 08:58:21', '2019-11-18 01:58:21'),
(44, 22, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-18 09:07:40', '2019-11-18 02:07:40'),
(45, 23, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-18 20:49:46', '2019-11-18 13:49:46'),
(46, 23, 1, 9, 3, 'oke next approval pilih di bawah', 'NULL', 6, '2019-11-18 20:52:25', '2019-11-18 13:52:25'),
(47, 24, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-26 23:12:45', '2019-11-26 16:12:45'),
(48, 24, 1, 2, 3, 'dari staf approve', 'NULL', 2, '2019-11-26 23:16:14', '2019-11-26 16:16:14'),
(49, 24, 2, 2, 3, 'approve dari kasie', 'NULL', 7, '2019-11-26 23:17:40', '2019-11-26 16:17:40'),
(50, 24, 3, 2, 3, 'approve by mantek', 'NULL', 8, '2019-11-26 23:18:56', '2019-11-26 16:18:56'),
(51, 24, 4, 2, 3, 'approve complete', 'NULL', 6, '2019-11-26 23:20:29', '2019-11-26 16:20:29'),
(52, 25, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-27 16:02:42', '2019-11-27 09:02:42'),
(53, 26, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-27 16:04:30', '2019-11-27 09:04:30'),
(54, 27, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 10:08:24', '2019-11-28 03:08:24'),
(55, 28, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 10:18:55', '2019-11-28 03:18:55'),
(56, 28, 1, 25, 3, 'oke coba lanjut', 'NULL', 30, '2019-11-28 11:07:55', '2019-11-28 04:07:55'),
(57, 29, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 11:22:38', '2019-11-28 04:22:38'),
(58, 30, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 11:28:37', '2019-11-28 04:28:37'),
(59, 31, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 11:31:47', '2019-11-28 04:31:47'),
(60, 31, 1, 25, 3, '', 'NULL', 30, '2019-11-28 11:34:08', '2019-11-28 04:34:08'),
(61, 32, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 11:47:54', '2019-11-28 04:47:54'),
(62, 32, 1, 25, 3, '', 'NULL', 30, '2019-11-28 11:48:35', '2019-11-28 04:48:35'),
(63, 33, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 11:49:56', '2019-11-28 04:49:56'),
(64, 33, 1, 25, 3, '', 'NULL', 30, '2019-11-28 11:50:21', '2019-11-28 04:50:21'),
(65, 34, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 12:27:06', '2019-11-28 05:27:06'),
(66, 34, 1, 25, 3, '', 'NULL', 30, '2019-11-28 12:32:51', '2019-11-28 05:32:51'),
(67, 34, 2, 25, 3, '', 'NULL', 29, '2019-11-28 12:34:47', '2019-11-28 05:34:47'),
(68, 34, 2, 25, 3, '', 'NULL', 31, '2019-11-28 12:35:12', '2019-11-28 05:35:12'),
(69, 35, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 12:44:24', '2019-11-28 05:44:24'),
(70, 35, 1, 25, 3, '', 'NULL', 30, '2019-11-28 12:45:09', '2019-11-28 05:45:09'),
(71, 35, 2, 25, 3, '', 'NULL', 29, '2019-11-28 12:45:46', '2019-11-28 05:45:46'),
(72, 35, 2, 25, 3, '', 'NULL', 29, '2019-11-28 12:45:47', '2019-11-28 05:45:47'),
(73, 36, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 17:31:52', '2019-11-28 10:31:52'),
(74, 37, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 17:38:00', '2019-11-28 10:38:00'),
(75, 38, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 17:40:08', '2019-11-28 10:40:08'),
(76, 39, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 17:49:30', '2019-11-28 10:49:30'),
(77, 40, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 18:44:27', '2019-11-28 11:44:27'),
(78, 41, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 21:55:36', '2019-11-28 14:55:36'),
(79, 42, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 21:56:28', '2019-11-28 14:56:28'),
(80, 43, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-28 22:09:56', '2019-11-28 15:09:56'),
(81, 44, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-29 07:29:26', '2019-11-29 00:29:26'),
(82, 45, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-29 09:45:44', '2019-11-29 02:45:44'),
(83, 39, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-29 15:16:37', '2019-11-29 08:16:37'),
(84, 40, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-29 16:31:38', '2019-11-29 09:31:38'),
(85, 41, 0, NULL, 1, NULL, 'NULL', 0, '2019-11-29 16:48:54', '2019-11-29 09:48:54'),
(86, 42, 0, NULL, 1, NULL, 'NULL', 0, '2019-12-01 12:37:13', '2019-12-01 05:37:13'),
(87, 43, 0, NULL, 1, NULL, 'NULL', 0, '2019-12-01 12:59:17', '2019-12-01 05:59:18'),
(88, 44, 0, NULL, 1, NULL, 'NULL', 0, '2019-12-01 14:42:44', '2019-12-01 07:42:44'),
(89, 44, 1, NULL, 3, 'dari CS  Aceh', 'NULL', 30, '2019-12-01 15:40:06', '2019-12-01 08:40:06'),
(90, 42, 1, NULL, 3, 'oke dari CS', 'NULL', 30, '2019-12-01 15:43:32', '2019-12-01 08:43:32');

-- --------------------------------------------------------

--
-- Table structure for table `inbox`
--

CREATE TABLE `inbox` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `approval_by` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `role` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inbox`
--

INSERT INTO `inbox` (`id`, `id_pengajuan`, `approval_by`, `status`, `role`, `urutan`, `created_at`, `updated_at`) VALUES
(37, 42, 0, 3, 25, 1, '2019-12-01 12:37:13', '2019-12-01 08:43:32'),
(38, 43, 0, 1, 25, 1, '2019-12-01 12:59:18', '2019-12-01 05:59:18'),
(39, 44, 0, 3, 25, 1, '2019-12-01 14:42:44', '2019-12-01 08:40:06');

-- --------------------------------------------------------

--
-- Table structure for table `level`
--

CREATE TABLE `level` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_level` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `kode_satker` varchar(24) COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `layanan` int(11) DEFAULT NULL,
  `users` int(11) DEFAULT NULL,
  `level` int(11) DEFAULT NULL,
  `area` int(11) DEFAULT 0,
  `jp` int(11) DEFAULT 0,
  `pelanggan` int(11) DEFAULT 0,
  `lab` int(11) DEFAULT 0,
  `param` int(11) DEFAULT 0,
  `tarif_kemenkeu` int(11) DEFAULT 0,
  `satker` int(11) DEFAULT 0,
  `survey` int(11) NOT NULL DEFAULT 0,
  `kat_km` int(11) DEFAULT 0,
  `km` int(11) DEFAULT 0,
  `jns_uji` int(11) DEFAULT 0,
  `data_pengujian` int(11) DEFAULT 0,
  `data_pengajuan` int(11) DEFAULT NULL,
  `penerimaan` int(11) NOT NULL,
  `uji_parameter` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `biaya_lain` int(11) NOT NULL,
  `input_hasil` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id`, `nama_level`, `id_satker`, `kode_satker`, `layanan`, `users`, `level`, `area`, `jp`, `pelanggan`, `lab`, `param`, `tarif_kemenkeu`, `satker`, `survey`, `kat_km`, `km`, `jns_uji`, `data_pengujian`, `data_pengajuan`, `penerimaan`, `uji_parameter`, `created_at`, `updated_at`, `deleted_at`, `biaya_lain`, `input_hasil`) VALUES
(1, 'Admin', 0, '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, '2019-10-01 17:00:00', '2019-10-01 17:00:00', NULL, 1, 1),
(2, 'Staf', 1, '1', 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, NULL, NULL, NULL, 0, 0),
(3, 'No Akses', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-02 20:59:46', NULL, '2019-10-21 09:02:38', 0, 0),
(4, 'Dephead(BB)', NULL, '1', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-10-06 07:50:39', NULL, '2019-11-18 16:37:06', 0, 0),
(5, 'demo', NULL, '0', NULL, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-06 20:39:36', NULL, '2019-10-08 00:54:57', 0, 0),
(6, 'demo', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-09 07:00:57', NULL, '2019-10-09 14:01:34', 0, 0),
(7, 'Teknisi', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 0, 0, 0, '2019-10-20 13:16:41', NULL, NULL, 0, 0),
(8, 'teknisi', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, NULL, 0, 0, '2019-10-20 13:16:42', NULL, '2019-10-20 20:32:49', 0, 0),
(9, 'Customer Service (ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-10-20 14:53:31', NULL, NULL, 0, 0),
(10, 'Kasie Pengujian (ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, '2019-10-20 14:54:27', NULL, NULL, 0, 0),
(11, 'Manajer Teknis (ACEH)', 1, '1', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-10-20 14:55:11', NULL, NULL, 0, 0),
(12, 'Koordinator Lab  (ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-10-20 14:55:32', NULL, NULL, 0, 0),
(13, 'Analis Lab(ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 1, '2019-10-20 14:56:28', NULL, NULL, 0, 0),
(14, 'Kabid PJT (ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-10-20 14:57:15', NULL, NULL, 0, 0),
(15, 'Bendahara(ACEH)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, '2019-10-21 02:01:12', NULL, NULL, 0, 0),
(16, 'Pelanggan', NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, 0, 0, '2019-10-27 15:22:29', NULL, NULL, 0, 0),
(17, 'Bendahara(BI)', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 02:50:07', NULL, '2019-11-18 19:43:22', 0, 0),
(18, 'Staf(BI)', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 02:50:21', NULL, '2019-11-18 19:43:00', 0, 0),
(19, 'Dephead(BI)', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 02:50:35', NULL, '2019-11-18 19:42:52', 0, 0),
(20, 'Customer Service(BI)', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 02:50:46', NULL, '2019-11-18 19:42:44', 0, 0),
(21, 'Teknisi(BI)', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 02:51:03', NULL, '2019-11-18 19:42:35', 0, 0),
(22, 'adminsatker', NULL, '0', NULL, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, NULL, 0, 0, '2019-10-28 03:23:13', NULL, '2019-11-18 16:38:04', 0, 0),
(23, 'Admin_aceh', 1, '1', 1, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, '2019-11-12 06:18:44', NULL, NULL, 0, 0),
(24, 'Adminsatker', NULL, '', 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 1, 0, 1, 0, 0, '2019-11-12 06:56:51', NULL, '2019-11-18 16:37:47', 0, 0),
(25, 'Customer Service Aceh', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-11-28 02:58:52', NULL, NULL, 0, 0),
(26, 'Staf Aceh', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-11-28 02:59:10', NULL, NULL, 0, 0),
(27, 'Dephead Aceh', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-11-28 02:59:35', NULL, NULL, 0, 0),
(28, 'Staf 2 Aceh', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-11-28 03:37:23', NULL, '2019-12-01 10:23:19', 0, 0),
(29, 'PJT (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, '2019-11-29 09:58:00', NULL, NULL, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2019_10_02_131824_create_level_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `survey`
--

CREATE TABLE `survey` (
  `id_survey` int(11) NOT NULL,
  `survey_name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `survey`
--

INSERT INTO `survey` (`id_survey`, `survey_name`, `status`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Survey Kepuasan Pelanggan', 1, '2019-10-09 14:45:03', 1, '2019-11-12 13:34:19', NULL),
(2, 'Demo', 1, '2019-10-09 14:45:03', 1, '2019-10-09 14:45:11', '2019-10-09 14:45:11'),
(3, 'Teset', 1, '2019-10-11 02:54:52', 1, '2019-10-11 02:54:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survey_answer`
--

CREATE TABLE `survey_answer` (
  `id_answer` int(11) UNSIGNED NOT NULL,
  `id_user` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `id_survey` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `survey_answer`
--

INSERT INTO `survey_answer` (`id_answer`, `id_user`, `id_survey`, `created_at`, `updated_at`, `deleted_at`) VALUES
(207, 20, 1, '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `survey_answer_detail`
--


-- --------------------------------------------------------

--
-- Table structure for table `survey_question`
--

CREATE TABLE `survey_question` (
  `id_question` int(11) UNSIGNED NOT NULL,
  `id_survey` int(11) UNSIGNED NOT NULL,
  `question` text NOT NULL,
  `question_type` varchar(15) NOT NULL,
  `order_number` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `survey_question`
--

INSERT INTO `survey_question` (`id_question`, `id_survey`, `question`, `question_type`, `order_number`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Kecepatan waktu pelayanan', 'checkbox', 1, '2019-10-09 14:45:41', 1, '2019-11-13 01:35:30', NULL),
(2, 3, 'Masukan dan saran pelayanan', 'comment', 1, '2019-10-11 02:55:13', 1, '2019-11-13 01:36:27', NULL),
(3, 3, 'Kejelasan prosedur pelayanan', 'checkbox', 2, '2019-10-11 02:55:30', 1, '2019-11-13 01:37:43', NULL),
(4, 1, 'Keramahan staf pelayanan', 'checkbox', 2, '2019-10-11 02:56:56', 1, '2019-11-13 01:40:09', '2019-11-02 10:29:24'),
(5, 1, 'comment.', 'comment', 3, '2019-10-11 02:57:15', 1, '2019-11-18 04:54:11', NULL),
(6, 1, 'bagaimana kinerja layanan uji lab bandung', 'comment', 4, '2019-10-20 20:26:17', 1, '2019-10-20 13:26:17', NULL),
(7, 1, 'Bisa tidak nih?', 'radiogroup', 4, '2019-11-05 13:09:11', 1, '2019-11-05 06:09:11', NULL),
(8, 1, 'comment demo', 'radiogroup', 6, '2019-11-13 12:31:43', 1, '2019-11-13 05:31:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survey_question_choice`
--

CREATE TABLE `survey_question_choice` (
  `id_sqc` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  `choice` text DEFAULT NULL,
  `order_number` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `survey_question_choice`
--

INSERT INTO `survey_question_choice` (`id_sqc`, `id_question`, `choice`, `order_number`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'baik', 1, '2019-10-09 14:46:02', 1, '2019-10-09 14:46:02', NULL),
(2, 1, 'Buruk', 2, '2019-10-09 14:46:18', 1, '2019-10-09 14:46:18', NULL),
(3, 7, 'Bisa do0ng', 1, '2019-11-05 13:09:27', 1, '2019-11-05 06:10:00', NULL),
(4, 7, 'Gak Bisa!', 2, '2019-11-05 13:09:46', 1, '2019-11-05 06:09:46', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_approval`
--


-- --------------------------------------------------------

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
