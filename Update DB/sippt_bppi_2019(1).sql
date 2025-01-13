-- phpMyAdmin SQL Dump
-- version 4.5.4.1deb2ubuntu2.1
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 10, 2020 at 07:45 PM
-- Server version: 5.7.28-0ubuntu0.16.04.2
-- PHP Version: 7.3.13-1+ubuntu16.04.1+deb.sury.org+1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sippt_bppi_2019`
--

-- --------------------------------------------------------

--
-- Table structure for table `file_pemb_kalibrasi`
--

CREATE TABLE `file_pemb_kalibrasi` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `file` text NOT NULL,
  `file_name` text NOT NULL,
  `ext` varchar(8) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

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
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `file_uji_kalibrasi`
--

INSERT INTO `file_uji_kalibrasi` (`id`, `id_pengajuan`, `file`, `file_name`, `ext`, `created_at`, `updated_at`) VALUES
(1, 2, '1571479311img-6181554-0001.pdf', 'img-6181554-0001.pdf', 'pdf', '2019-10-19 17:01:51', '2019-10-19 10:01:51'),
(2, 3, '1571579382test doc.pdf', 'test doc.pdf', 'pdf', '2019-10-20 20:49:42', '2019-10-20 13:49:42'),
(3, 12, '1572175870img-6181554-0001.pdf', 'img-6181554-0001.pdf', 'pdf', '2019-10-27 18:31:10', '2019-10-27 11:31:10'),
(4, 23, '1574084986Radiogram Rakornas Dukcapil II 2019 (Jakarta, 25 s.d. 27 November 2019).pdf', 'Radiogram Rakornas Dukcapil II 2019 (Jakarta, 25 s.d. 27 November 2019).pdf', 'pdf', '2019-11-18 20:49:46', '2019-11-18 13:49:46'),
(5, 65, '1575945519tarifuji.pdf', 'tarifuji.pdf', 'pdf', '2019-12-10 09:38:45', '2019-12-10 02:38:45');

-- --------------------------------------------------------

--
-- Table structure for table `history_pengajuan`
--

CREATE TABLE `history_pengajuan` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) NOT NULL,
  `urutan` int(11) DEFAULT '0',
  `role_id` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `notes` text,
  `type` varchar(20) DEFAULT 'NULL',
  `status_by` int(11) DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `history_pengajuan`
--

INSERT INTO `history_pengajuan` (`id`, `id_pengajuan`, `urutan`, `role_id`, `status`, `notes`, `type`, `status_by`, `created_at`, `updated_at`) VALUES
(224, 100, 0, NULL, 1, NULL, 'NULL', 0, '2020-01-04 14:10:24', '2020-01-04 07:10:24'),
(225, 100, 1, NULL, 2, 'revisi dulu', 'NULL', 6, '2020-01-17 08:06:34', '2020-01-17 01:06:35');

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
  `updated_at` datetime NOT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `inbox`
--

INSERT INTO `inbox` (`id`, `id_pengajuan`, `approval_by`, `status`, `role`, `urutan`, `created_at`, `updated_at`) VALUES
(171, 100, 0, 2, 25, 1, '2020-01-04 14:10:29', '2020-01-16 20:06:34');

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
  `area` int(11) DEFAULT '0',
  `jp` int(11) DEFAULT '0',
  `pelanggan` int(11) DEFAULT '0',
  `lab` int(11) DEFAULT '0',
  `param` int(11) DEFAULT '0',
  `tarif_kemenkeu` int(11) DEFAULT '0',
  `satker` int(11) DEFAULT '0',
  `survey` int(11) NOT NULL DEFAULT '0',
  `kat_km` int(11) DEFAULT '0',
  `km` int(11) DEFAULT '0',
  `jns_uji` int(11) DEFAULT '0',
  `data_pengujian` int(11) DEFAULT '0',
  `data_pengajuan` int(11) DEFAULT NULL,
  `penerimaan` int(11) NOT NULL,
  `uji_parameter` int(11) NOT NULL,
  `wlhu` int(11) NOT NULL,
  `wfterima` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `biaya_lain` int(11) NOT NULL,
  `input_hasil` int(11) NOT NULL,
  `no_berita_acara` int(11) NOT NULL,
  `wbayar` int(11) NOT NULL,
  `target` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `level`
--

INSERT INTO `level` (`id`, `nama_level`, `id_satker`, `kode_satker`, `layanan`, `users`, `level`, `area`, `jp`, `pelanggan`, `lab`, `param`, `tarif_kemenkeu`, `satker`, `survey`, `kat_km`, `km`, `jns_uji`, `data_pengujian`, `data_pengajuan`, `penerimaan`, `uji_parameter`, `wlhu`, `wfterima`, `created_at`, `updated_at`, `deleted_at`, `biaya_lain`, `input_hasil`, `no_berita_acara`, `wbayar`, `target`) VALUES
(1, 'Admin', 0, '', 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, 0, 0, '2019-10-01 17:00:00', '2019-10-01 17:00:00', NULL, 1, 0, 0, 0, 1),
(2, 'Staf', 1, '1', 0, 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, NULL, NULL, NULL, 0, 0, 0, 0, 0),
(7, 'Teknisi', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 1, 0, 0, 0, 0, 0, '2019-10-20 13:16:41', NULL, NULL, 0, 0, 0, 0, 0),
(10, 'Kasie Pengujian (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, 0, '2019-10-20 14:54:27', NULL, NULL, 0, 0, 0, 0, 0),
(11, 'Manajer Teknis (Aceh)', 1, '1', 1, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, '2019-10-20 14:55:11', NULL, NULL, 0, 0, 0, 0, 0),
(12, 'Koordinator Lab (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, '2019-10-20 14:55:32', NULL, NULL, 0, 0, 0, 0, 0),
(13, 'Analis Lab (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 1, 1, 0, '2019-10-20 14:56:28', NULL, NULL, 0, 0, 0, 0, 0),
(15, 'Bendahara (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-10-21 02:01:12', NULL, NULL, 0, 0, 0, 1, 0),
(16, 'Pelanggan', NULL, '', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-10-27 15:22:29', NULL, NULL, 0, 0, 0, 0, 0),
(23, 'Admin_aceh', 1, '1', 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, 0, 1, 1, 1, 0, 0, 0, 0, '2019-11-12 06:18:44', NULL, NULL, 0, 0, 0, 0, 0),
(25, 'Customer Service  (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 1, '2019-11-28 02:58:52', NULL, NULL, 0, 0, 1, 0, 0),
(29, 'PJT (Aceh)', 1, '1', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 1, 0, '2019-11-29 09:58:00', NULL, NULL, 0, 1, 0, 0, 0),
(30, 'Customer Service (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 1, 1, '2019-12-05 00:57:21', NULL, NULL, 0, 0, 1, 0, 0),
(31, 'Manajer Puncak (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-05 01:01:26', NULL, NULL, 0, 0, 0, 0, 0),
(32, 'Manajer Teknik (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-05 01:01:58', NULL, NULL, 0, 0, 0, 0, 0),
(33, 'Koordinator Lab  (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-05 01:03:21', NULL, NULL, 0, 0, 0, 0, 0),
(35, 'Analis Lab (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 1, 1, 0, '2019-12-09 03:48:58', NULL, NULL, 0, 0, 0, 0, 0),
(37, 'Bendahara (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-09 04:44:41', NULL, NULL, 0, 0, 0, 1, 0),
(38, 'PJT (Manado)', 6, '6', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 1, 0, '2019-12-09 05:00:11', NULL, NULL, 0, 0, 0, 0, 0),
(39, 'Customer Service (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 1, 1, '2019-12-10 01:41:51', NULL, NULL, 0, 0, 1, 0, 0),
(40, 'Bendahara (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 0, 0, 0, 0, 0, '2019-12-10 01:42:41', NULL, NULL, 0, 0, 0, 1, 0),
(41, 'Pengelola Lab (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-10 01:44:04', NULL, NULL, 0, 0, 0, 0, 0),
(42, 'Analis Lab (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-10 01:46:02', NULL, NULL, 0, 0, 0, 0, 0),
(43, 'Kepala Seksi SS (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 0, 0, '2019-12-10 01:46:58', NULL, NULL, 0, 0, 0, 0, 0),
(44, 'Pencetak Sertifikat (Ambon)', 11, '11', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 0, 0, 1, 0, '2019-12-10 01:47:26', NULL, NULL, 0, 0, 0, 0, 0);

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
(3, '2019_10_02_131824_create_level_table', 2),
(4, '2019_12_31_072551_add_field_kontak_person_to_tbl_pelanggan', 3),
(5, '2019_12_31_121212_create_pages_table', 3),
(6, '2020_02_03_145701_add_field_menu_to_pages_table', 4),
(7, '2020_02_04_081221_create_sop_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `pages`
--

CREATE TABLE `pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pages`
--

INSERT INTO `pages` (`id`, `code`, `menu`, `title`, `content`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'BERANDA', 'Beranda', 'Selamat Datang di SIPPT BPPI', '<p class="kt-login__subtitle">Sistem Informasi Pelayanan Publik Terpadu (SIPPT) BPPI merupakan sistem layanan terintegrasi yang akan digunakan Balai Besar dan Baristand Industri dalam penyelenggaraan pelayanan publik.<br />Pada Tahun 2019 Badan Penelitian dan Pengembangan Industri (BPPI) Kementerian Perindustrian mempunyai 5 (lima) unit setingkat eselon II di pusat dan 24 Unit Pelaksana Teknis (UPT) yang tersebar di 17 provinsi di Indonesia yang terdiri dari 11 Balai Besar, 11 Balai Riset dan Standardisasi Industri (Baristand Industri), Balai Sertifikasi Industri (BSI), dan Balai Pengembangan Produk dan Standardisasi Industri (BPPSI).<br />Pada Tahun 2019 ini SIPPT BPPI baru melayani jenis pelayanan pengujian pada 3 Baristand, yaitu: Baristand Banda Aceh, Baristand Manado dan Baristand Ambon.<br />Dari tahun ke tahun diharapkan SIPPT BPPI makin luas layanannya dan makin luas cakupan penggunanya.</p>', NULL, '2020-01-06 19:06:19', '2020-01-06 19:06:19'),
(2, 'SOP_REGISTRASI', 'SOP', 'Registrasi Online pada SIPPT BPPI', '<p><img src="public/uploads/5e12dccaa07bf.png" alt="" width="100%" /></p>', '2020-02-04 15:26:52', '2020-01-06 19:08:29', '2020-02-04 15:26:52'),
(3, 'SOP_PENGUJIAN', 'SOP', 'SOP Pengujian Sample', '<p><img src="public/uploads/5e12dd3db94cc.png" alt="" width="100%" /></p>', '2020-02-04 15:26:41', '2020-01-06 19:10:14', '2020-02-04 15:26:41'),
(4, 'SOP_PEMASUKAN', 'SOP', 'SOP Pemasukan Sample Uji', '<p><img src="public/uploads/5e12dd6607a10.png" alt="" width="100%" /></p>', '2020-02-04 15:26:35', '2020-01-06 19:10:55', '2020-02-04 15:26:35'),
(5, 'LAYANAN', 'Layanan', 'Layanan', '<p><span style="font-family: \'Open Sans\', Arial, sans-serif; font-size: 14px; text-align: justify; background-color: #ffffff;">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</span></p>', NULL, '2020-01-06 19:12:58', '2020-01-06 19:12:58'),
(6, 'KONTAK', 'Kontak', 'Hubungi Kami', '<p style="text-align: center;"><span style="color: #333333; font-family: \'Open Sans\', sans-serif; font-size: 14px; text-align: center; background-color: #ffffff;">Gedung Kementerian Perindustrian<br /></span><span style="color: #333333; font-family: \'Open Sans\', sans-serif; font-size: 14px; text-align: center; background-color: #ffffff;">Jl. Jend. Gatot Subroto Kav. 52-53</span><br style="box-sizing: border-box; font-family: \'Open Sans\', sans-serif; color: #333333; font-size: 14px; text-align: center; background-color: #ffffff;" /><span style="color: #333333; font-family: \'Open Sans\', sans-serif; font-size: 14px; text-align: center; background-color: #ffffff;">Jakarta Selatan 12950</span><br style="box-sizing: border-box; font-family: \'Open Sans\', sans-serif; color: #333333; font-size: 14px; text-align: center; background-color: #ffffff;" /><span style="color: #333333; font-family: \'Open Sans\', sans-serif; font-size: 14px; text-align: center; background-color: #ffffff;">Telp. +62 21 5255 509 ext 2666</span></p>', NULL, '2020-02-03 21:32:26', '2020-02-03 21:32:26');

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
-- Table structure for table `sop`
--

CREATE TABLE `sop` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(4) NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sop`
--

INSERT INTO `sop` (`id`, `title`, `content`, `is_active`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Registrasi Online pada SIPPT BPPI', '<p><img src="public/uploads/5e38e3e7c7da9.png" alt="" width="100%" /></p>', 1, NULL, '2020-02-04 15:24:43', '2020-02-04 15:24:43'),
(2, 'SOP Pengujian Sample', '<p><img src="public/uploads/5e38e415635dd.png" alt="" width="100%" /></p>', 1, NULL, '2020-02-04 15:25:24', '2020-02-04 15:25:24'),
(3, 'SOP Pemasukan Sample Uji', '<p><img src="public/uploads/5e38e43e43c57.png" alt="" width="100%" /></p>', 1, NULL, '2020-02-04 15:26:04', '2020-02-04 15:26:04');

-- --------------------------------------------------------

--
-- Table structure for table `survey`
--

CREATE TABLE `survey` (
  `id_survey` int(11) NOT NULL,
  `survey_name` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `survey`
--

INSERT INTO `survey` (`id_survey`, `survey_name`, `status`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Survey Kepuasan Pelanggan', 0, '2019-10-09 14:45:03', 1, '2020-02-09 10:38:50', '2020-02-09 17:38:50'),
(2, 'Demo', 1, '2019-10-09 14:45:03', 1, '2019-10-09 14:45:11', '2019-10-09 14:45:11'),
(3, 'Survey Penggunaan SIPPT Baru', 1, '2019-10-11 02:54:52', 1, '2020-02-09 10:39:17', NULL),
(4, 'Demo2', 0, '2020-02-04 11:24:07', 1, '2020-02-09 10:38:39', '2020-02-09 17:38:39');

-- --------------------------------------------------------

--
-- Table structure for table `survey_answer`
--

CREATE TABLE `survey_answer` (
  `id_answer` int(11) UNSIGNED NOT NULL,
  `id_user` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `id_survey` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `deleted_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `survey_answer`
--

INSERT INTO `survey_answer` (`id_answer`, `id_user`, `id_survey`, `created_at`, `updated_at`, `deleted_at`) VALUES
(0, 71, 1, '2019-12-10 09:38:09', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(207, 20, 1, '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `survey_answer_detail`
--

CREATE TABLE `survey_answer_detail` (
  `id_detail` int(11) UNSIGNED NOT NULL,
  `id_answer` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `id_question` int(11) UNSIGNED NOT NULL DEFAULT '0',
  `answer` varchar(250) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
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
(8, 1, 'comment demo', 'radiogroup', 6, '2019-11-13 12:31:43', 1, '2019-11-13 05:31:43', NULL),
(9, 3, 'demo', 'radiogroup', 1, '2020-02-04 11:22:35', 1, '2020-02-04 04:22:35', NULL),
(10, 4, 'xxx', 'radiogroup', 1, '2020-02-04 11:24:54', 1, '2020-02-04 04:24:54', NULL),
(11, 4, 'xxx', 'radiogroup', 1, '2020-02-04 11:24:59', 1, '2020-02-04 04:24:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survey_question_choice`
--

CREATE TABLE `survey_question_choice` (
  `id_sqc` int(11) NOT NULL,
  `id_question` int(11) NOT NULL,
  `choice` text,
  `order_number` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `survey_question_choice`
--

INSERT INTO `survey_question_choice` (`id_sqc`, `id_question`, `choice`, `order_number`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 10, 'Puas', 1, '2020-02-04 11:25:37', 1, '2020-02-04 04:25:37', NULL),
(2, 8, 'rre', 1, '2020-02-07 14:13:33', 1, '2020-02-07 07:13:33', NULL),
(3, 8, 'eetet', 1, '2020-02-07 14:13:42', 1, '2020-02-07 07:13:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_approval`
--

CREATE TABLE `tbl_approval` (
  `id_approval` int(11) NOT NULL,
  `id_jns_uji` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `aktivitas` varchar(50) NOT NULL,
  `kelengkapan` varchar(50) NOT NULL,
  `waktu` int(11) NOT NULL,
  `output` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_approval`
--

INSERT INTO `tbl_approval` (`id_approval`, `id_jns_uji`, `role_id`, `urutan`, `id_satker`, `created_at`, `created_by`, `updated_at`, `deleted_at`, `aktivitas`, `kelengkapan`, `waktu`, `output`) VALUES
(3, 2, 1, 1, NULL, '2019-10-19 03:25:19', 1, '2020-01-16 11:36:39', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(4, 1, 13, 3, 1, '2019-10-20 20:32:39', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(6, 4, 25, 1, 1, '2019-10-21 07:37:42', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(15, 1, 12, 2, 1, '2019-11-18 07:40:49', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(17, 1, 12, 4, 1, '2019-11-26 23:10:04', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(18, 1, 25, 1, 1, '2019-11-28 10:06:42', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(24, 1, 11, 5, 1, '2019-12-01 15:51:37', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(25, 1, 29, 6, 1, '2019-12-01 15:54:50', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(26, 4, 15, 2, 1, '2019-12-04 20:30:46', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(27, 4, 25, 3, 1, '2019-12-04 20:33:48', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(29, 4, 12, 4, 1, '2019-12-04 20:34:58', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(30, 4, 13, 5, 1, '2019-12-04 20:35:13', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(31, 4, 12, 6, 1, '2019-12-04 20:35:30', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(32, 5, 30, 1, 6, '2019-12-04 20:36:17', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(33, 5, 31, 2, 6, '2019-12-04 20:36:42', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(34, 5, 32, 3, 6, '2019-12-04 20:37:17', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(35, 5, 33, 4, 6, '2019-12-04 20:38:01', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(38, 5, 34, 5, 6, '2019-12-04 20:42:36', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(39, 5, 33, 6, 6, '2019-12-04 20:43:12', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(42, 5, 32, 7, 6, '2019-12-04 20:44:52', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(43, 5, 31, 8, 6, '2019-12-04 20:45:07', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(44, 5, 30, 9, 6, '2019-12-04 20:45:37', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(45, 4, 11, 7, 1, '2019-12-08 23:32:02', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(46, 4, 29, 8, 1, '2019-12-08 23:34:20', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(47, 4, 25, 9, 1, '2019-12-08 23:42:06', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(48, 6, 30, 1, 6, '2019-12-08 23:43:34', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(49, 6, 37, 2, 6, '2019-12-08 23:52:33', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(50, 6, 30, 3, 6, '2019-12-08 23:55:07', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(51, 6, 33, 4, 6, '2019-12-08 23:55:30', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(52, 6, 35, 5, 6, '2019-12-08 23:57:55', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(53, 6, 33, 6, 6, '2019-12-08 23:58:42', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(54, 6, 32, 7, 6, '2019-12-08 23:59:07', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(55, 6, 38, 8, 6, '2019-12-09 00:04:30', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(56, 6, 30, 9, 6, '2019-12-09 00:04:58', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(57, 7, 39, 1, 11, '2019-12-09 20:49:03', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(58, 7, 40, 2, 11, '2019-12-09 20:49:48', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(59, 7, 39, 3, 11, '2019-12-09 20:50:09', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(60, 7, 41, 4, 11, '2019-12-09 20:50:35', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(61, 7, 42, 5, 11, '2019-12-09 20:50:59', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(62, 7, 41, 6, 11, '2019-12-09 20:51:20', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(63, 7, 43, 7, 11, '2019-12-09 20:51:38', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(64, 7, 44, 8, 11, '2019-12-09 20:54:16', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(65, 7, 39, 9, 11, '2019-12-09 20:54:36', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(66, 8, 25, 1, 1, '2019-12-10 00:29:19', 1, '2020-01-17 04:31:50', NULL, 'Menberikan Nomor BA', 'demo output', 4, 'Nomor BA'),
(67, 8, 16, 2, 1, '2019-12-10 00:29:48', 1, '2020-02-09 10:58:40', NULL, 'Persetujuan Order', 'E -Billing', 3, 'E -Billing'),
(68, 8, 15, 3, 1, '2019-12-10 00:30:03', 1, '2020-01-17 04:33:19', NULL, 'Generate E-Billing', 'Generate E-Billing', 3, 'E-Billing'),
(69, 8, 16, 4, 1, '2019-12-10 00:30:29', 1, '2020-01-17 04:33:57', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 3, 'Konfirmasi Pembayaran'),
(70, 8, 15, 5, 1, '2019-12-10 00:30:47', 1, '2020-02-09 11:04:24', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 3, 'E-Billing'),
(71, 8, 25, 6, 1, '2019-12-10 00:31:10', 1, '2020-01-17 04:36:25', NULL, 'Menerima Contoh/Sample', 'Periksa Contoh/Sample', 1, 'Periksa Contoh/Sample'),
(72, 8, 12, 7, 1, '2019-12-10 00:32:33', 1, '2020-01-17 06:44:23', NULL, 'Menerima Contoh/Sample', 'Contoh/Sample', 1, 'Contoh/Sample'),
(73, 8, 13, 8, 1, '2019-12-10 00:32:54', 1, '2020-01-17 04:39:19', NULL, 'Persiapan dan Pengujian Produk', 'Persiapan dan Pengujian Produk', 865, 'Persiapan dan Pengujian Produk'),
(74, 8, 12, 9, 1, '2019-12-10 00:33:13', 1, '2020-01-17 04:41:21', NULL, 'Pemeriksaan dan validasi pengujian', 'Pemeriksaan dan validasi pengujian', 1, 'Pemeriksaan dan validasi pengujian'),
(75, 8, 11, 10, 1, '2019-12-10 00:33:39', 1, '2020-01-17 04:41:57', NULL, 'Verifikasi LHU', 'LHU', 1, 'Verifikasi LHU'),
(76, 8, 29, 11, 1, '2019-12-10 00:34:07', 1, '2020-02-09 11:08:58', NULL, 'Cetak dan Generate Nomor LHU', 'Cetak dan Generate Nomor LHU', 1, 'LHU'),
(77, 8, 10, 12, 1, '2019-12-10 00:34:38', 1, '2020-02-09 11:10:37', NULL, 'Tanda Tangan/Pengesahan Laporan Hasil Uji (LHU)', 'Tanda Tangan/Pengesahan Laporan Hasil Uji (LHU)', 0, 'LHU'),
(78, 9, 30, 1, 6, '2019-12-10 00:42:44', 1, '2020-01-17 04:44:46', NULL, 'Menberikan Nomor BA', 'Menberikan Nomor BA', 0, 'Menberikan Nomor BA'),
(79, 9, 16, 2, 6, '2019-12-10 00:43:01', 1, '2020-01-17 04:45:15', NULL, 'Melakukan Request E-Billing', 'Melakukan Request E-Billing', 0, 'Melakukan Request E-Billing'),
(80, 9, 37, 3, 6, '2019-12-10 00:43:19', 1, '2020-01-17 04:46:08', NULL, 'Generate E-Billing', 'Generate E-Billing', 0, 'Generate E-Billing'),
(81, 9, 16, 4, 6, '2019-12-10 00:43:37', 1, '2020-01-17 04:46:34', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 0, 'Konfirmasi Pembayaran'),
(82, 9, 37, 5, 6, '2019-12-10 00:44:13', 1, '2020-01-17 04:46:53', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 0, 'Konfirmasi Pembayaran'),
(83, 9, 30, 6, 6, '2019-12-10 00:44:39', 1, '2020-01-17 04:47:39', NULL, 'Menerima Contoh/Sample', 'Menerima Contoh/Sample', 0, 'Menerima Contoh/Sample'),
(84, 9, 33, 7, 6, '2019-12-10 00:44:57', 1, '2020-01-17 04:48:33', NULL, 'Menerima Contoh/Sample', 'Menerima Contoh/Sample', 1, 'Menerima Contoh/Sample'),
(85, 9, 35, 8, 6, '2019-12-10 00:45:16', 1, '2020-01-17 04:49:22', NULL, 'Persiapan dan Pengujian Produk', 'Persiapan dan Pengujian Produk', 865, 'Persiapan dan Pengujian Produk'),
(86, 9, 33, 9, 6, '2019-12-10 00:45:35', 1, '2020-01-17 04:50:24', NULL, 'Pemeriksaan dan validasi pengujian', 'Pemeriksaan dan validasi pengujian', 1, 'Pemeriksaan dan validasi pengujian'),
(87, 9, 32, 10, 6, '2019-12-10 00:46:01', 1, '2020-01-17 04:52:09', NULL, 'Verifikasi LHU', 'Verifikasi LHU', 1, 'Verifikasi LHU'),
(88, 9, 38, 11, 6, '2019-12-10 00:46:26', 1, '2020-02-09 11:18:22', NULL, 'Cetak dan Generate nomor LHU', 'Cetak dan Generate nomor LHU', 0, 'LHU'),
(89, 9, 30, 12, 6, '2019-12-10 00:46:43', 1, '2020-02-09 11:19:06', NULL, 'Tanda Tangan dan Pengesahan LHU', 'Menerbitkan Laporan LHU', 0, 'LHU'),
(90, 10, 39, 1, 11, '2019-12-10 00:49:03', 1, '2020-01-17 04:53:34', NULL, 'Menberikan Nomor BA', 'Menberikan Nomor BA', 0, 'Menberikan Nomor BA'),
(91, 10, 16, 2, 11, '2019-12-10 00:49:17', 1, '2020-01-17 04:53:52', NULL, 'Melakukan Request E-Billing', 'Melakukan Request E-Billing', 0, 'Melakukan Request E-Billing'),
(92, 10, 40, 3, 11, '2019-12-10 00:50:17', 1, '2020-01-17 04:54:10', NULL, 'Generate E-Billing', 'Generate E-Billing', 0, 'Generate E-Billing'),
(93, 10, 16, 4, 11, '2019-12-10 00:50:36', 1, '2020-01-17 04:54:31', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 0, 'Konfirmasi Pembayaran'),
(94, 10, 40, 5, 11, '2019-12-10 00:50:51', 1, '2020-01-17 06:36:09', NULL, 'Konfirmasi Pembayaran', 'Konfirmasi Pembayaran', 0, 'Konfirmasi Pembayaran'),
(95, 10, 39, 6, 11, '2019-12-10 00:51:08', 1, '2020-01-17 06:42:06', NULL, 'Menerima Contoh/Sample', 'Menerima Contoh/Sample', 0, 'Contoh/Sample'),
(96, 10, 41, 7, 11, '2019-12-10 00:51:29', 1, '2020-01-17 06:45:09', NULL, 'Menerima Contoh/Sample', 'Contoh/Sample', 3, 'Contoh/Sample'),
(97, 10, 42, 8, 11, '2019-12-10 00:51:47', 1, '2020-01-17 06:47:53', NULL, 'Persiapan dan Pengujian Produk', 'Persiapan dan Pengujian Produk', 865, 'Hasil  Pengujian Produk'),
(98, 10, 41, 9, 11, '2019-12-10 00:52:05', 1, '2020-01-17 06:48:26', NULL, 'Pemeriksaan dan validasi pengujian', 'Pemeriksaan dan validasi pengujian', 1, 'Pemeriksaan dan validasi pengujian'),
(99, 10, 43, 10, 11, '2019-12-10 00:52:25', 1, '2020-01-17 06:48:52', NULL, 'Verifikasi LHU', 'Verifikasi LHU', 1, 'Verifikasi LHU'),
(100, 10, 44, 11, 11, '2019-12-10 00:52:49', 1, '2020-02-09 11:22:01', NULL, 'Cetak dan Menerbitkan Laporan LHU', 'LHU', 0, 'LHU'),
(101, 10, 43, 12, 11, '2019-12-10 00:53:06', 1, '2020-02-09 11:23:42', NULL, 'Tanda Tangan dan Pengesahan LHU', 'LHU', 0, 'LHU'),
(102, 11, 25, 1, NULL, '2019-12-10 08:50:47', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(103, 11, 35, 2, NULL, '2019-12-10 08:51:05', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(104, 11, 25, 3, NULL, '2019-12-10 08:51:28', 1, '2020-01-16 11:36:49', NULL, 'demo activitas', 'lengkap', 3, 'demo output'),
(108, 8, 25, 13, NULL, '2020-02-09 17:47:15', 1, '2020-02-09 11:14:19', NULL, 'Penerbitan Laporan Hasil Uji (LHU)', 'LHU', 0, 'Penerbitan Laporan Hasil Uji (LHU)'),
(109, 8, 16, 14, NULL, '2020-02-09 18:15:04', 1, '2020-02-09 11:15:04', NULL, 'survey', 'survey', 0, 'survey'),
(111, 9, 30, 13, NULL, '2020-02-09 18:20:10', 1, '2020-02-09 11:20:10', NULL, 'Penerbitan Laporan Hasil Uji (LHU)', 'LHU', 0, 'LHU'),
(112, 9, 16, 14, NULL, '2020-02-09 18:20:43', 1, '2020-02-09 11:20:43', NULL, 'survery', 'survery', 0, 'survery'),
(113, 10, 39, 13, NULL, '2020-02-09 18:24:29', 1, '2020-02-09 11:24:29', NULL, 'Penerbitan LHU', 'Penerbitan LHU', 0, 'Penerbitan LHU'),
(114, 10, 16, 14, NULL, '2020-02-09 18:24:54', 1, '2020-02-09 11:24:54', NULL, 'survey', 'survey', 0, 'survey');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_biaya_lain`
--

CREATE TABLE `tbl_biaya_lain` (
  `id` int(11) NOT NULL,
  `nama_biaya` varchar(50) NOT NULL DEFAULT '',
  `id_satker` int(11) NOT NULL DEFAULT '0',
  `nominal` int(11) NOT NULL DEFAULT '0',
  `created_at` date DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int(11) NOT NULL,
  `deleted_at` datetime NOT NULL,
  `deleted_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_biaya_lain`
--

INSERT INTO `tbl_biaya_lain` (`id`, `nama_biaya`, `id_satker`, `nominal`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES
(1, 'Biaya Peralatan', 1, 10000, '0000-00-00', 0, '2019-11-30 20:23:47', 0, '2019-11-30 23:14:15', 0),
(2, 'Biaya Petugas', 1, 50000, '0000-00-00', 0, '2019-11-30 20:23:47', 0, '2019-11-30 23:14:15', 0),
(3, 'Biaya Transport dan Akomodasi', 1, 100000, '0000-00-00', 0, '2019-11-30 20:23:47', 0, '2019-11-30 23:14:15', 0),
(4, 'Biaya Lain-lain', 1, 5000, '0000-00-00', 0, '2019-11-30 20:23:47', 0, '2019-11-30 23:14:15', 0),
(5, 'Biaya Baru', 2, 120, '2019-11-30', 1, '2019-11-30 21:10:07', 0, '2019-11-30 23:14:15', 0),
(6, 'Cetak Hasil Uji', 1, 10000, '2019-12-06', 1, '2019-12-06 14:18:37', 0, '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jenis_pelanggan`
--

CREATE TABLE `tbl_jenis_pelanggan` (
  `id_jp` int(11) NOT NULL,
  `kode_jp` enum('individu','student','perusahaan') NOT NULL,
  `nama_jp` varchar(32) NOT NULL,
  `diskon` float NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_jenis_pelanggan`
--

INSERT INTO `tbl_jenis_pelanggan` (`id_jp`, `kode_jp`, `nama_jp`, `diskon`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'individu', 'Umum', 0, '2019-10-08 02:59:51', 1, '2019-10-22 18:11:37', NULL),
(2, 'student', 'Mahasiswa', 2.5, '2019-10-08 03:01:45', 1, '2019-12-07 01:14:42', NULL),
(3, 'perusahaan', 'kontraktual', 0, '2019-10-08 03:02:35', 1, '2019-10-22 18:12:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jns_uji`
--

CREATE TABLE `tbl_jns_uji` (
  `id_pengujian` int(11) NOT NULL,
  `jns_pengujian` varchar(50) NOT NULL,
  `id_satker` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_jns_uji`
--

INSERT INTO `tbl_jns_uji` (`id_pengujian`, `jns_pengujian`, `id_satker`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(8, 'Pengujian (Aceh) Baru', 1, '2019-12-10 00:24:17', 1, '2019-12-09 17:48:30', NULL),
(9, 'Pengujian (Manado) baru', 6, '2019-12-10 00:41:33', 1, '2019-12-09 17:41:33', NULL),
(10, 'Pengujian (Ambon) Baru', 11, '2019-12-10 00:47:47', 1, '2019-12-09 17:48:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kabupaten`
--

CREATE TABLE `tbl_kabupaten` (
  `id_kabupaten` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `kode_kabupaten` int(10) NOT NULL,
  `nama_kabupaten` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kabupaten`
--

INSERT INTO `tbl_kabupaten` (`id_kabupaten`, `id_provinsi`, `kode_kabupaten`, `nama_kabupaten`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(9272, 11, 1101, 'ACEH SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9273, 11, 1102, 'ACEH TENGGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9274, 11, 1103, 'ACEH TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9275, 11, 1104, 'ACEH TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9276, 11, 1105, 'ACEH BARAT 2', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9277, 11, 1106, 'ACEH BESAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9278, 11, 1107, 'PIDIE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9279, 11, 1108, 'ACEH UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9280, 11, 1109, 'SIMEULUE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9281, 11, 1110, 'ACEH SINGKIL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9282, 11, 1111, 'BIREUEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9283, 11, 1112, 'ACEH BARAT DAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9284, 11, 1113, 'GAYO LUES', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9285, 11, 1114, 'ACEH JAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9286, 11, 1115, 'NAGAN RAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9287, 11, 1116, 'ACEH TAMIANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9288, 11, 1117, 'BENER MERIAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9289, 11, 1118, 'PIDIE JAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9290, 11, 1171, 'KOTA BANDA ACEH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9291, 11, 1172, 'KOTA SABANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9292, 11, 1173, 'KOTA LHOKSEUMAWE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9293, 11, 1174, 'KOTA LANGSA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9294, 11, 1175, 'SUBULUSSALAM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9295, 12, 1201, 'TAPANULI TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9296, 12, 1202, 'TAPANULI UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9297, 12, 1203, 'TAPANULI SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9298, 12, 1204, 'NIAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9299, 12, 1205, 'LANGKAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9300, 12, 1206, 'KARO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9301, 12, 1207, 'DELI SERDANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9302, 12, 1208, 'SIMALUNGUN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9303, 12, 1209, 'ASAHAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9304, 12, 1210, 'LABUAN BATU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9305, 12, 1211, 'DAIRI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9306, 12, 1212, 'TOBA SAMOSIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9307, 12, 1213, 'MANDAILING NATAL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9308, 12, 1214, 'NIAS SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9309, 12, 1215, 'PAKPAK BHARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9310, 12, 1216, 'HUMBANG HASUNDUTAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9311, 12, 1217, 'SAMOSIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9312, 12, 1218, 'SERDANG BEDAGAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9313, 12, 1219, 'BATU BARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9314, 12, 1220, 'PADANG LAWAS UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9315, 12, 1221, 'PADANG LAWAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9316, 12, 1222, 'LABUAN BATU SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9317, 12, 1223, 'LABUAN BATU UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9318, 12, 1224, 'NIAS UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9319, 12, 1225, 'NIAS BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9320, 12, 1271, 'KOTA MEDAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9321, 12, 1272, 'KOTA PEMATANG SIANTAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9322, 12, 1273, 'KOTA SIBOLGA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9323, 12, 1274, 'KOTA TANJUNG BALAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9324, 12, 1275, 'KOTA BINJAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9325, 12, 1276, 'KOTA TEBING TINGGI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9326, 12, 1277, 'KOTA PADANG SIDEMPUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9327, 12, 1278, 'KOTA GUNUNGSITOLI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9328, 13, 1301, 'PESISIR SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9329, 13, 1302, 'SOLOK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9330, 13, 1303, 'SAWAHLUNTOH-SIJUNJUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9331, 13, 1304, 'TANAH DATAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9332, 13, 1305, 'PADANG PARIAMAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9333, 13, 1306, 'AGAM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9334, 13, 1307, 'LIMA PULUH KOTO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9335, 13, 1308, 'PASAMAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9336, 13, 1309, 'KEPULAUAN MENTAWAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9337, 13, 1310, 'DHARMASRAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9338, 13, 1311, 'SOLOK SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9339, 13, 1312, 'PASAMAN BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9340, 13, 1371, 'KOTA PADANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9341, 13, 1372, 'KOTA SOLOK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9342, 13, 1373, 'KOTA SAWAH LUNTO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9343, 13, 1374, 'KOTA PADANG PANJANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9344, 13, 1375, 'KOTA BUKIT TINGGI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9345, 13, 1376, 'KOTA PAYAKUMBUH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9346, 13, 1377, 'KOTA PARIAMAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9347, 14, 1401, 'KAMPAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9348, 14, 1402, 'INDRAGIRI HULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9349, 14, 1403, 'BENGKALIS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9350, 14, 1404, 'INDRAGIRI HILIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9351, 14, 1405, 'PELALAWAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9352, 14, 1406, 'ROKAN HULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9353, 14, 1407, 'ROKAN HILIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9354, 14, 1408, 'SIAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9355, 14, 1409, 'KUANTAN SINGINGI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9356, 14, 1410, 'PULAU MERANTI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9357, 14, 1471, 'KOTA PEKANBARU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9358, 14, 1472, 'KOTA DUMAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9359, 15, 1501, 'KERINCI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9360, 15, 1502, 'MERANGIN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9361, 15, 1503, 'SAROLANGUN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9362, 15, 1504, 'BATANG HARI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9363, 15, 1505, 'MUARO JAMBI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9364, 15, 1506, 'TANJUNG JABUNG BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9365, 15, 1507, 'TANJUNG JABUNG TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9366, 15, 1508, 'BUNGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9367, 15, 1509, 'TEBO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9368, 15, 1571, 'KOTA JAMBI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9369, 15, 1572, 'KOTA SUNGAI PENUH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9370, 16, 1601, 'OGAN KOMERING ULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9371, 16, 1602, 'OGAN KOMERING ILIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9372, 16, 1603, 'MUARA ENIM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9373, 16, 1604, 'LAHAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9374, 16, 1605, 'MUSI RAWAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9375, 16, 1606, 'MUSI BANYUASIN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9376, 16, 1607, 'BANYUASIN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9377, 16, 1608, 'OGAN KOMERING ULU TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9378, 16, 1609, 'OGAN KOMERING ULU SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9379, 16, 1610, 'OGAN ILIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9380, 16, 1611, 'EMPAT LAWANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9381, 16, 1612, 'PENUKAL ABAB LEMATANG ILIR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9382, 16, 1613, 'MUSI RAWAS UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9383, 16, 1671, 'KOTA PALEMBANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9384, 16, 1672, 'KOTA PAGAR ALAM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9385, 16, 1673, 'KOTA LUBUK LINGGAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9386, 16, 1674, 'KOTA PRABUMULIH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9387, 17, 1701, 'BENGKULU SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9388, 17, 1702, 'REJANG LEBONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9389, 17, 1703, 'BENGKULU UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9390, 17, 1704, 'KAUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9391, 17, 1705, 'SELUMA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9392, 17, 1706, 'MUKO-MUKO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9393, 17, 1707, 'LEBONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9394, 17, 1708, 'KEPAHIANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9395, 17, 1709, 'BENGKULU TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9396, 17, 1771, 'BENGKULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9397, 18, 1801, 'LAMPUNG SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9398, 18, 1802, 'LAMPUNG TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9399, 18, 1803, 'LAMPUNG UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9400, 18, 1804, 'LAMPUNG BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9401, 18, 1805, 'TULANG BAWANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9402, 18, 1806, 'TANGGAMUS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9403, 18, 1807, 'LAMPUNG TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9404, 18, 1808, 'WAY KANAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9405, 18, 1809, 'PESAWARAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9406, 18, 1810, 'PRINGSEWU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9407, 18, 1811, 'MESUJI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9408, 18, 1812, 'TULANG BAWANG BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9409, 18, 1813, 'PESISIR BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9410, 18, 1871, 'BANDAR LAMPUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9411, 18, 1872, 'METRO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9412, 19, 1901, 'BANGKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9413, 19, 1902, 'BELITUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9414, 19, 1903, 'BANGKA SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9415, 19, 1904, 'BANGKA TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9416, 19, 1905, 'BANGKA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9417, 19, 1906, 'BELITUNG TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9418, 19, 1971, 'KOTA PANGKAL PINANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9419, 21, 2101, 'BINTAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9420, 21, 2102, 'KARIMUN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9421, 21, 2103, 'NATUNA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9422, 21, 2104, 'LINGGA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9423, 21, 2105, 'KEPULAUAN ANAMBAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9424, 21, 2171, 'KOTA BATAM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9425, 21, 2172, 'KOTA TANJUNG PINANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9426, 31, 3101, 'KEPULAUAN SERIBU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9427, 31, 3171, 'JAKARTA PUSAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9428, 31, 3172, 'JAKARTA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9429, 31, 3173, 'JAKARTA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9430, 31, 3174, 'JAKARTA SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9431, 31, 3175, 'JAKARTA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9432, 32, 3201, 'BOGOR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9433, 32, 3202, 'SUKABUMI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9434, 32, 3203, 'CIANJUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9435, 32, 3204, 'BANDUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9436, 32, 3205, 'GARUT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9437, 32, 3206, 'TASIKMALAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9438, 32, 3207, 'CIAMIS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9439, 32, 3208, 'KUNINGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9440, 32, 3209, 'CIREBON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9441, 32, 3210, 'MAJALENGKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9442, 32, 3211, 'SUMEDANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9443, 32, 3212, 'INDRAMAYU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9444, 32, 3213, 'SUBANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9445, 32, 3214, 'PURWAKARTA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9446, 32, 3215, 'KARAWANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9447, 32, 3216, 'BEKASI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9448, 32, 3217, 'BANDUNG BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9449, 32, 3218, 'PANGANDARAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9450, 32, 3271, 'KOTA BOGOR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9451, 32, 3272, 'KOTA SUKABUMI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9452, 32, 3273, 'KOTA BANDUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9453, 32, 3274, 'KOTA CIREBON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9454, 32, 3275, 'KOTA BEKASI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9455, 32, 3276, 'KOTA DEPOK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9456, 32, 3277, 'KOTA CIMAHI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9457, 32, 3278, 'KOTA TASIKMALAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9458, 32, 3279, 'KOTA BANJAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9459, 33, 3301, 'CILACAP', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9460, 33, 3302, 'BANYUMAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9461, 33, 3303, 'PURBALINGGA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9462, 33, 3304, 'BANJARNEGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9463, 33, 3305, 'KEBUMEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9464, 33, 3306, 'PURWOREJO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9465, 33, 3307, 'WONOSOBO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9466, 33, 3308, 'MAGELANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9467, 33, 3309, 'BOYOLALI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9468, 33, 3310, 'KLATEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9469, 33, 3311, 'SUKOHARJO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9470, 33, 3312, 'WONOGIRI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9471, 33, 3313, 'KARANGANYAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9472, 33, 3314, 'SRAGEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9473, 33, 3315, 'GROBOGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9474, 33, 3316, 'BLORA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9475, 33, 3317, 'REMBANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9476, 33, 3318, 'PATI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9477, 33, 3319, 'KUDUS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9478, 33, 3320, 'JEPARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9479, 33, 3321, 'DEMAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9480, 33, 3322, 'SEMARANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9481, 33, 3323, 'TEMANGGUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9482, 33, 3324, 'KENDAL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9483, 33, 3325, 'BATANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9484, 33, 3326, 'PEKALONGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9485, 33, 3327, 'PEMALANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9486, 33, 3328, 'TEGAL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9487, 33, 3329, 'BREBES', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9488, 33, 3371, 'KOTA MAGELANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9489, 33, 3372, 'KOTA SURAKARTA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9490, 33, 3373, 'KOTA SALATIGA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9491, 33, 3374, 'KOTA SEMARANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9492, 33, 3375, 'KOTA PEKALONGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9493, 33, 3376, 'KOTA TEGAL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9494, 34, 3401, 'KULONPROGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9495, 34, 3402, 'BANTUL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9496, 34, 3403, 'GUNUNG KIDUL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9497, 34, 3404, 'SLEMAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9498, 34, 3471, 'KOTA YOGYAKARTA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9499, 35, 3501, 'PACITAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9500, 35, 3502, 'PONOROGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9501, 35, 3503, 'TRENGGALEK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9502, 35, 3504, 'TULUNGAGUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9503, 35, 3505, 'BLITAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9504, 35, 3506, 'KEDIRI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9505, 35, 3507, 'MALANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9506, 35, 3508, 'LUMAJANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9507, 35, 3509, 'JEMBER', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9508, 35, 3510, 'BANYUWANGI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9509, 35, 3511, 'BONDOWOSO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9510, 35, 3512, 'SITUBONDO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9511, 35, 3513, 'PROBOLINGGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9512, 35, 3514, 'PASURUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9513, 35, 3515, 'SIDOARJO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9514, 35, 3516, 'MOJOKERTO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9515, 35, 3517, 'JOMBANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9516, 35, 3518, 'NGANJUK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9517, 35, 3519, 'MADIUN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9518, 35, 3520, 'MAGETAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9519, 35, 3521, 'NGAWI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9520, 35, 3522, 'BOJONEGORO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9521, 35, 3523, 'TUBAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9522, 35, 3524, 'LAMONGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9523, 35, 3525, 'GRESIK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9524, 35, 3526, 'BANGKALAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9525, 35, 3527, 'SAMPANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9526, 35, 3528, 'PAMEKASAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9527, 35, 3529, 'SUMENEP', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9528, 35, 3571, 'KOTA KEDIRI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9529, 35, 3572, 'KOTA BLITAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9530, 35, 3573, 'KOTA MALANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9531, 35, 3574, 'KOTA PROBOLINGGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9532, 35, 3575, 'KOTA PASURUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9533, 35, 3576, 'KOTA MOJOKERTO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9534, 35, 3577, 'KOTA MADIUN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9535, 35, 3578, 'KOTA SURABAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9536, 35, 3579, 'KOTA BATU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9537, 36, 3601, 'PANDEGLANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9538, 36, 3602, 'LEBAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9539, 36, 3603, 'TANGERANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9540, 36, 3604, 'SERANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9541, 36, 3671, 'KOTA TANGERANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9542, 36, 3672, 'KOTA CILEGON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9543, 36, 3673, 'KOTA SERANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9544, 36, 3674, 'KOTA TANGERANG SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9545, 51, 5101, 'JEMBRANA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9546, 51, 5102, 'TABANAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9547, 51, 5103, 'BADUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9548, 51, 5104, 'GIANYAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9549, 51, 5105, 'KLUNGKUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9550, 51, 5106, 'BANGLI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9551, 51, 5107, 'KARANG ASEM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9552, 51, 5108, 'BULELENG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9553, 51, 5171, 'KOTA DENPASAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9554, 52, 5201, 'LOMBOK BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9555, 52, 5202, 'LOMBOK TENGAH ', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9556, 52, 5203, 'LOMBOK TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9557, 52, 5204, 'SUMBAWA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9558, 52, 5205, 'DOMPU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9559, 52, 5206, 'BIMA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9560, 52, 5207, 'SUMBAWA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9561, 52, 5208, 'LOMBOK UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9562, 52, 5271, 'KOTA MATARAM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9563, 52, 5272, 'KOTA BIMA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9564, 53, 5301, 'KUPANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9565, 53, 5302, 'TIMOR TENGAH SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9566, 53, 5303, 'TIMOR TENGAH UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9567, 53, 5304, 'BELU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9568, 53, 5305, 'ALOR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9569, 53, 5306, 'FLORES TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9570, 53, 5307, 'SIKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9571, 53, 5308, 'ENDE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9572, 53, 5309, 'NGADA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9573, 53, 5310, 'MANGGARAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9574, 53, 5311, 'SUMBA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9575, 53, 5312, 'SUMBA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9576, 53, 5313, 'LEMBATA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9577, 53, 5314, 'ROTENDAO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9578, 53, 5315, 'MANGGARAI BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9579, 53, 5316, 'NAGEKO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9580, 53, 5317, 'SUMBA TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9581, 53, 5318, 'SUMBA BARAT DAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9582, 53, 5319, 'MANGGARAI TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9583, 53, 5320, 'SABU RAIJUA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9584, 53, 5321, 'MALAKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9585, 53, 5371, 'KOTA KUPANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9586, 61, 6101, 'SAMBAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9587, 61, 6102, 'PONTIANAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9588, 61, 6103, 'SANGGAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9589, 61, 6104, 'KETAPANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9590, 61, 6105, 'SINTANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9591, 61, 6106, 'KAPUAS HULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9592, 61, 6107, 'BENGKAYANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9593, 61, 6108, 'LANDAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9594, 61, 6109, 'SEKADAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9595, 61, 6110, 'MELAWI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9596, 61, 6111, 'KAYONG UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9597, 61, 6112, 'KUBU RAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9598, 61, 6171, 'KOTA PONTIANAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9599, 61, 6172, 'KOTA SINGKAWANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9600, 62, 6201, 'KOTAWARINGIN BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9601, 62, 6202, 'KOTAWARINGIN TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9602, 62, 6203, 'KAPUAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9603, 62, 6204, 'BARITO SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9604, 62, 6205, 'BARITO UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9605, 62, 6206, 'KATINGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9606, 62, 6207, 'SERUYAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9607, 62, 6208, 'SUKAMARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9608, 62, 6209, 'LAMANDAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9609, 62, 6210, 'GUNUNG MAS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9610, 62, 6211, 'PULANG PISAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9611, 62, 6212, 'MURUNG RAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9612, 62, 6213, 'BARITO TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9613, 62, 6271, 'KOTA PALANGKA RAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9614, 63, 6301, 'TANAH LAUT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9615, 63, 6302, 'BARU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9616, 63, 6303, 'BANJAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9617, 63, 6304, 'BARITO KUALA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9618, 63, 6305, 'TAPIN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9619, 63, 6306, 'HULU SUNGAI SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9620, 63, 6307, 'HULU SUNGAI TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9621, 63, 6308, 'HULU SUNGAI UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9622, 63, 6309, 'TABALONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9623, 63, 6310, 'TANAH BUMBU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9624, 63, 6311, 'BALANGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9625, 63, 6371, 'KOTA BANJARMASIN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9626, 63, 6372, 'KOTA BANJAR BARU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9627, 64, 6401, 'PASER', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9628, 64, 6402, 'KUTAI KERTANEGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9629, 64, 6403, 'BERAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9630, 64, 6404, 'BULUNGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9631, 64, 6405, 'NUNUKAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9632, 64, 6406, 'MALINAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9633, 64, 6407, 'KUTAI BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9634, 64, 6408, 'KUTAI TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9635, 64, 6409, 'PENAJAM PASER UTAMA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9636, 64, 6410, 'TANAH TIDUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9637, 64, 6471, 'KOTA BALIKPAPAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9638, 64, 6472, 'KOTA SAMARINDA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9639, 64, 6473, 'KOTA TARAKAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9640, 64, 6474, 'KOTA BONTANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9641, 65, 6501, 'BULUNGAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9642, 65, 6504, 'TANA TIDUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9643, 71, 7101, 'BOLAANG MONGONDO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9644, 71, 7102, 'MINAHASA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9645, 71, 7103, 'KEPULAUAN SANGIHE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9646, 71, 7104, 'KEPULAUAN TALAUD', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9647, 71, 7105, 'MINAHASA SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9648, 71, 7106, 'MINAHSA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9649, 71, 7107, 'MINAHASA TENGGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9650, 71, 7108, 'BOLMONG UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9651, 71, 7109, 'SITARO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9652, 71, 7110, 'BOLAANG MONGONDO TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9653, 71, 7111, 'BOLAANG MONGONDO SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9654, 71, 7171, 'KOTA MANADO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9655, 71, 7172, 'KOTA BITUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9656, 71, 7173, 'KOTA TOMOHON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9657, 71, 7174, 'KOTA MOBAGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9658, 72, 7201, 'BANGGAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9659, 72, 7202, 'POSO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9660, 72, 7203, 'DONGGALA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9661, 72, 7204, 'TOLI-TOLI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9662, 72, 7205, 'BUOL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9663, 72, 7206, 'MOROWALI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9664, 72, 7207, 'BANGGAI KEPULAUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9665, 72, 7208, 'PARIGI MOUTONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9666, 72, 7209, 'TOJO UNA-UNA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9667, 72, 7210, 'SIGI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9668, 72, 7212, 'MOROWALI UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9669, 72, 7271, 'KOTA PALU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9670, 73, 7301, 'KEPULAUAN SELAYAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9671, 73, 7302, 'BULUKUMBA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9672, 73, 7303, 'BANTAENG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9673, 73, 7304, 'JENEPONTO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9674, 73, 7305, 'TAKALAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9675, 73, 7306, 'GOWA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9676, 73, 7307, 'SINJAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9677, 73, 7308, 'BONE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9678, 73, 7309, 'MAROS', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9679, 73, 7310, 'PANGKAJENE KEPULAUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9680, 73, 7311, 'BARRU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9681, 73, 7312, 'SOPPENG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9682, 73, 7313, 'WAJO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9683, 73, 7314, 'SIDENRENG RAPPANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9684, 73, 7315, 'PINRANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9685, 73, 7316, 'ENREKANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9686, 73, 7317, 'LUWU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9687, 73, 7318, 'TANA TORAJA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9688, 73, 7322, 'LUWU UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9689, 73, 7324, 'LUWU TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9690, 73, 7326, 'TORAJA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9691, 73, 7371, 'KOTA MAKASAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9692, 73, 7372, 'KOTA PARE-PARE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9693, 73, 7373, 'KOTA PALOPO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9694, 74, 7401, 'KOLAKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9695, 74, 7402, 'KENDARI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9696, 74, 7403, 'MUNA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9697, 74, 7404, 'BUTON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9698, 74, 7405, 'KONAWE SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9699, 74, 7406, 'BOMBANA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9700, 74, 7407, 'WAKATOBI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9701, 74, 7408, 'KOLAKA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9702, 74, 7409, 'KONAWE UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9703, 74, 7410, 'BUTON UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9704, 74, 7411, 'KOLAKA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9705, 74, 7412, 'KONAWE KEPULAUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9706, 74, 7414, 'BUTON TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9707, 74, 7415, 'BUTON SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9708, 74, 7471, 'KOTA KENDARI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9709, 74, 7472, 'KOTA BAU-BAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9710, 75, 7501, 'GORONTALO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9711, 75, 7502, 'BOALEMO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9712, 75, 7503, 'BONE BOLANGO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9713, 75, 7504, 'POHUWATO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9714, 75, 7505, 'GORONTALO UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9715, 75, 7571, 'KOTA GORONTALO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9716, 76, 7601, 'MAMUJU UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9717, 76, 7602, 'MAMUJU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9718, 76, 7603, 'MAMASA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9719, 76, 7604, 'POLEWALI MANDAR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9720, 76, 7605, 'MAJENE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9721, 76, 7606, 'MAMUJU TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9722, 81, 8101, 'MALUKU TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9723, 81, 8102, 'MALUKU TENGGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9724, 81, 8103, 'MALUKU TENGGARA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9725, 81, 8104, 'BURU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9726, 81, 8105, 'KEPULAUAN ARU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9727, 81, 8106, 'SERAM BAGIAN BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9728, 81, 8107, 'SERAM BAGIAN TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9729, 81, 8108, 'MALUKU BARAT DAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9730, 81, 8109, 'BURU SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9731, 81, 8171, 'KOTA AMBON', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9732, 81, 8172, 'KAB. TUAL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9733, 82, 8201, 'HALMAHERA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9734, 82, 8202, 'HALMAHERA TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9735, 82, 8203, 'HALMAHERA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9736, 82, 8204, 'HALMAHERA SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9737, 82, 8205, 'KEPULAUAN SULA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9738, 82, 8206, 'HALMAHERA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9739, 82, 8207, 'PULAU MOROTAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9740, 82, 8208, 'KAB. P. TALIABU', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9741, 82, 8271, 'KOTA TERNATE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9742, 82, 8272, 'KOTA TIDORE KEPULAUAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9743, 91, 9101, 'MERAUKE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9744, 91, 9102, 'JAYAWIJAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9745, 91, 9103, 'JAYAPURA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9746, 91, 9104, 'NABIRE', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9747, 91, 9105, 'KEPULAUAN YAPEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9748, 91, 9106, 'BIAK NUMFOR', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9749, 91, 9107, 'PUNCAK JAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9750, 91, 9108, 'PANIAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9751, 91, 9109, 'MIMIKA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9752, 91, 9110, 'SARMI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9753, 91, 9111, 'KEEROM', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9754, 91, 9112, 'PEG. BINTANG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9755, 91, 9113, 'YAHUKIMO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9756, 91, 9114, 'TOLIKARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9757, 91, 9115, 'WAROPEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9758, 91, 9116, 'BOVEN DIGUL', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9759, 91, 9117, 'MAPPI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9760, 91, 9118, 'ASMAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9761, 91, 9119, 'SUPIORI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9762, 91, 9120, 'MAMBERAMO RAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9763, 91, 9121, 'MAMBERAMO TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9764, 91, 9122, 'YALIMO', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9765, 91, 9123, 'LANNY JAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9766, 91, 9124, 'NDUGA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9767, 91, 9125, 'KABUPATEN PUNCAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9768, 91, 9126, 'DOGIYAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9769, 91, 9127, 'INTAN JAYA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9770, 91, 9128, 'DEIYAI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9771, 91, 9171, 'KOTA JAYAPURA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9772, 92, 9201, 'SORONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9773, 92, 9202, 'MANOKWARI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9774, 92, 9203, 'FAKFAK', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9775, 92, 9204, 'SORONG SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9776, 92, 9205, 'RAJA AMPAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9777, 92, 9206, 'TELUK BINTUNI', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9778, 92, 9207, 'TELUK WONDAMA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9779, 92, 9208, 'KAIMANA', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9780, 92, 9209, 'TAMBRAUW', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9781, 92, 9210, 'MAYBRAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9782, 92, 9211, 'MANOKWARI SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL),
(9783, 92, 9271, 'KOTA SORONG', '0000-00-00 00:00:00', 0, '2019-12-05 04:56:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori_km`
--

CREATE TABLE `tbl_kategori_km` (
  `id_kat` int(11) NOT NULL,
  `nama_kat` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kategori_km`
--

INSERT INTO `tbl_kategori_km` (`id_kat`, `nama_kat`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo', '2019-10-26 10:27:55', 1, '2019-10-26 07:27:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_km`
--

CREATE TABLE `tbl_km` (
  `id_km` int(11) NOT NULL,
  `judul` varchar(34) NOT NULL,
  `berita` text NOT NULL,
  `tgl` date NOT NULL,
  `expired_at` datetime DEFAULT NULL,
  `file` text NOT NULL,
  `file_name` text,
  `ext` varchar(15) DEFAULT NULL,
  `lampiran` varchar(255) NOT NULL,
  `kategori` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_km`
--

INSERT INTO `tbl_km` (`id_km`, `judul`, `berita`, `tgl`, `expired_at`, `file`, `file_name`, `ext`, `lampiran`, `kategori`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo', 'Demo Berita', '2019-10-26', '2019-11-30 00:00:00', 'eyJpdiI6ImVqRE9cL3NSanR5UFwva1wvQ2JGakFyN1E9PSIsInZhbHVlIjoiVFcycXd0V3lJMEh5WHZyZ3o2Sno1WUFVaGg5aVwvWjliVThQYmlrenJhY1NhTDdXZ1JLeHF6MmlFZXVtdkk3aFIiLCJtYWMiOiIxNzg4OTE2ODI0NzQzMWYzNGZjYzQzYzE0N2JlOGQ5MGRhODE2NjM1Y2JlNTE3OGVjMjcxM2Y0NzRjOWE2ZWMwIn0=', '2019_2608_TALE_SARWO-FINAL.pdf', 'pdf', '', 1, '2019-10-26 10:28:57', 1, '2019-11-02 12:04:51', NULL),
(2, 'Demo', 'Demo Juga', '2019-11-19', '2019-11-30 00:00:00', 'eyJpdiI6IjBpblRScGdBXC9GS1daQ1V3MnRtMFRnPT0iLCJ2YWx1ZSI6IlVHbGhmUXcxYzQwZm5YVkk3SXgxbUpPcFNsdHRoMWFHeUx3WFAyK09wdEE9IiwibWFjIjoiNGY2YTczYjdiNTgyOWE3NWMzYzNjZmYzZjlmMzYyMjkxNDdlODFmZTMwZmRjMjc4ZTcwY2ExYTRmMjJjOTM1ZiJ9', 'doa.jpg', 'jpg', 'Demo 3', 1, '2019-11-02 10:06:41', 1, '2019-11-02 13:17:46', NULL),
(3, 'Demo 3', 'Demo 3', '2019-11-12', '2019-11-28 00:00:00', 'eyJpdiI6Ilpsak1YNGNiUklFdE96VjNaVDZIUHc9PSIsInZhbHVlIjoibEVTdXFSaWNOOHlreWxNTnBcL1NIVG1MUlVLMHozRkRpSml6Yks5NXRoZGM9IiwibWFjIjoiODQ4NWVhMGIyMWY3NDY3M2M3NGQ1OTVmNjEyOGY4ODdiZDZlNmJkOTBiYzEzYjRhMjZiNjZlODRmOGVhYTJiOSJ9', 'test doc.pdf', 'pdf', 'Demo 3', 1, '2019-11-02 13:51:35', 1, '2019-11-02 16:46:53', NULL),
(4, 'Demo 4', 'Demo 4', '2019-11-20', '2019-11-22 00:00:00', 'eyJpdiI6IkM0SVJTT0lic28rbFZBbGJDOXVFQWc9PSIsInZhbHVlIjoiTFBcL1VkM3FKMjdFSjM2VkNkN2FlajFDTHdDQ0ZmaFhOejdEU3h1TCtTWlU9IiwibWFjIjoiYTFiMmQ0MmRjOWE1ODMxMjJhYTNhOGI5MjFlOWE3YzhlZDM4OGZhODk0M2M2MGU5MjAzNTlkOGUxMzcxZmJlZSJ9', 'buani.JPG', 'JPG', 'Demo 4', 1, '2019-11-02 13:53:17', 1, '2019-11-02 16:47:10', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_laboratorium`
--

CREATE TABLE `tbl_laboratorium` (
  `id_lab` int(11) NOT NULL,
  `kode_lab` varchar(32) NOT NULL,
  `nama_lab` varchar(50) NOT NULL,
  `id_koorlab` int(11) NOT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `ket` text NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_laboratorium`
--

INSERT INTO `tbl_laboratorium` (`id_lab`, `kode_lab`, `nama_lab`, `id_koorlab`, `id_satker`, `ket`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'B020101', 'Laboratorium Pengujian Bahan Baku (Aceh)', 9, 1, 'Laboratorium Pengujian Bahan Baku Aceh)', '2019-10-31 23:31:44', 1, '2020-02-09 14:37:47', NULL),
(2, 'B020901', 'Laboratorium Pengujian Kimia (Manado)', 47, 6, 'Laboratorium Pengujian Kimia (Manado)', '2019-10-31 23:35:52', 1, '2020-02-09 16:30:30', NULL),
(3, 'B021001', 'Laboratorium Pengujian Tableware (Ambon)', 56, 11, 'Laboratorium Pengujian Tableware (Ambon)', '2019-11-12 15:41:15', 1, '2020-02-09 14:39:29', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_layanan`
--

CREATE TABLE `tbl_layanan` (
  `id_layanan` int(10) UNSIGNED NOT NULL,
  `kode_layanan` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_layanan` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `id_lab` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_layanan`
--

INSERT INTO `tbl_layanan` (`id_layanan`, `kode_layanan`, `nama_layanan`, `id_satker`, `id_lab`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 'KODE001', 'SNI AMDK', 1, 1, 1, '2019-10-31 14:43:57', NULL, NULL),
(4, 'KODE002', 'PUPUK UREA', 1, 2, 1, '2019-10-31 14:44:15', NULL, NULL),
(6, 'KODE003', 'PUPUK NPK PADAT', 1, 3, 1, '2019-11-27 14:37:24', NULL, NULL),
(7, 'KODE004', 'GARAM KONSUMSI BERYODIUM', 1, 13, 1, '2019-11-28 11:58:07', NULL, NULL),
(8, 'KODE005', 'SEMEN PORTLAND', 1, 13, 1, '2019-11-28 11:59:33', NULL, NULL),
(9, 'KODE006', 'MAKANAN DAN MINUMAN', 1, 13, 1, '2019-11-28 12:00:27', NULL, NULL),
(10, 'KODE007', 'MINYAK NILAM', 1, 13, 1, '2019-11-28 12:01:08', NULL, NULL),
(11, 'KODE008', 'MINYAK PALA', 1, 13, 1, '2019-11-28 12:01:44', NULL, NULL),
(12, 'KODE009', 'SEMEN PORTLAND', 1, 14, 1, '2019-11-28 12:02:30', NULL, NULL),
(13, 'KODE010', 'AMDK', 1, 15, 1, '2019-11-28 12:02:57', NULL, NULL),
(14, 'KODE011', 'AIR LIMBAH DOMESTIK', 1, 15, 1, '2019-11-28 12:03:32', NULL, NULL),
(15, 'KODE012', 'AIR LIMBAH', 1, 15, 1, '2019-11-28 12:04:02', NULL, NULL),
(16, 'KODE013', 'AIR PERMUKAAN', 1, 15, 1, '2019-11-28 12:06:09', NULL, NULL),
(17, 'KODE014', 'AIR LAUT', 1, 15, 1, '2019-11-28 12:05:14', NULL, NULL),
(18, 'KODE015', 'AIR BERSIH', 1, 15, 1, '2019-11-28 12:06:06', NULL, NULL),
(19, 'KODE016', 'MAKANAN DAN MINUMAN', 1, 15, 1, '2019-11-28 12:06:54', NULL, NULL),
(20, 'KODE017', 'KOPI BUBUK', 1, 15, 1, '2019-11-28 12:07:22', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_negara`
--

CREATE TABLE `tbl_negara` (
  `id_negara` int(11) NOT NULL,
  `kode_negara` varchar(32) NOT NULL,
  `nama_negara` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_negara`
--

INSERT INTO `tbl_negara` (`id_negara`, `kode_negara`, `nama_negara`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(62, '62', 'Indonesia', '2019-10-07 02:53:29', 1, '2019-12-05 07:02:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_organisasi`
--

CREATE TABLE `tbl_organisasi` (
  `id_organisasi` int(11) NOT NULL,
  `kode_organisasi` varchar(24) NOT NULL,
  `nama_organisasi` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_organisasi`
--

INSERT INTO `tbl_organisasi` (`id_organisasi`, `kode_organisasi`, `nama_organisasi`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '123', 'demo nm', '2019-10-08 03:04:56', 1, '2019-10-08 07:04:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_parameter`
--

CREATE TABLE `tbl_parameter` (
  `id_param` int(11) NOT NULL,
  `param` varchar(255) NOT NULL,
  `val` text,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_parameter`
--

INSERT INTO `tbl_parameter` (`id_param`, `param`, `val`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'USD', '20000', '2019-10-09 14:39:53', 1, '2019-10-09 18:39:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pelanggan`
--

CREATE TABLE `tbl_pelanggan` (
  `id_pelanggan` int(11) NOT NULL,
  `kode_pelanggan` varchar(24) NOT NULL COMMENT 'hidden sementara',
  `nama_pelanggan` varchar(64) NOT NULL,
  `NIK` varchar(50) NOT NULL,
  `file_ktp` varchar(100) NOT NULL,
  `emails` varchar(64) NOT NULL,
  `hp` varchar(16) NOT NULL,
  `alamat` text NOT NULL,
  `jp` int(11) NOT NULL,
  `pass_word` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `id_negara` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kabupaten` int(11) NOT NULL,
  `type` enum('individu','student','perusahaan') DEFAULT 'individu',
  `kontak_person` varchar(100) NOT NULL,
  `hp_kontak_person` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `kode_pelanggan`, `nama_pelanggan`, `NIK`, `file_ktp`, `emails`, `hp`, `alamat`, `jp`, `pass_word`, `created_at`, `created_by`, `updated_at`, `deleted_at`, `id_negara`, `id_provinsi`, `id_kabupaten`, `type`, `kontak_person`, `hp_kontak_person`) VALUES
(19, '', 'Test', '123456789', 'Test.jpeg', 'charly@torche.co.id', '0817622422', 'Jajajaj', 0, '$2y$10$4r8.4oLmFmRbEo5SgSTau.ixsBTnTSidi7hRgs3h5WQ', '2019-12-04 18:26:33', 0, '2019-12-04 23:26:33', NULL, 0, 0, 0, NULL, '', ''),
(20, '', 'Sarwo', '111111111111111', 'Prof. Dr., Sarwo,M.Kom.JPG', 'sarwo.jowo@gmail.com', '0812102212121', 'Desa Gandul Rt 08, 01, Madiun, Jawa Timur', 0, '$2y$10$eb/FgPhWggQ3QIOG3UlBXuEH8WoSbz1LeU4s9do9F0w', '2019-12-04 21:21:09', 0, '2019-12-18 00:10:54', NULL, 0, 0, 0, NULL, '', ''),
(21, '', 'charly', '1111111111111111', 'charly.jpeg', 'charly@torche.co.id', '0817622422', 'hsajkhjhak', 0, '$2y$10$e/3QxkP1xHy/abencu72zuG3BcSSZtvQJYP3/55hUAW', '2019-12-05 22:53:20', 0, '2019-12-06 03:53:20', NULL, 0, 0, 0, NULL, '', ''),
(22, '', 'Torche Indonesia', '11.111.122.2-222.000', 'Torche Indonesia.jpeg', 'care@torche.co.id', '0817622422', 'jkjkjfkl', 0, '$2y$10$3lGHvOwHbY3hoSyFaXM2t.7aAfZyAZvhvB5Y3Hmhooi', '2019-12-05 23:00:04', 0, '2019-12-06 04:00:04', NULL, 0, 0, 0, NULL, '', ''),
(23, '', 'Tia Wildanun Hakim', '3214015303910001', 'Tia Wildanun Hakim.pdf', 'tia@torche.co.id', '087822553535', 'Jl Candrawulan No.10 Rt 006 Rw 004 Kel. Turangga Kec.Lengkong Kota Bandung', 0, '$2y$10$v7kqA4QRCA0C79HqOY.D8eU1qxI9d180TYTaMEORF4k', '2019-12-06 10:40:15', 0, '2019-12-06 15:40:15', NULL, 0, 0, 0, NULL, '', ''),
(24, '', 'Agung D', '123456', 'Agung D.pdf', 'agung.rb@gmail.com', '0987654321', 'Uji coba', 0, '$2y$10$hVGhDW4VVgiW6MrD7tjHGO0UJTkboV/eaDCirWgE517', '2019-12-06 10:43:18', 0, '2019-12-06 15:43:18', NULL, 0, 0, 0, NULL, '', ''),
(25, '', 'Tester', '0987654321234567', 'Tester.pdf', 'tes@gmail.com', '098765432123', 'tes uji coba', 0, '$2y$10$AMtL8Jw3TVrKtIs/3q743OiQ/UNuWhCJegSTAMpU7gu', '2019-12-06 13:19:37', 0, '2019-12-06 18:19:37', NULL, 62, 11, 1102, 'individu', '', ''),
(26, '', 'CV Torche', '02.333.132.5-424.000', 'CV Torche.pdf', 'contoh@torche.co.id', '02273514433', 'Jl Sinom', 0, '$2y$10$n/20Qq0fuOK4U.rqujAdD.QUb9RcATJ/zWBG325WDSG', '2019-12-06 13:26:02', 0, '2019-12-06 18:26:02', NULL, 62, 32, 3204, 'perusahaan', '', ''),
(27, '', 'mahasiswa', 'nim2009060', 'mahasiswa.pdf', 'mhs@gmail.com', '0987678909', 'uji tes', 0, '$2y$10$GbNsIzhdt1a9MdZvM3seeOzJNJpYziGT/geJgU7ffkK', '2019-12-06 13:32:10', 0, '2019-12-06 18:32:10', NULL, 62, 61, 6172, '', '', ''),
(28, '', 'hamid arifin', '2222222222222222', 'hamid arifin.jpeg', 'charlieur@gmail.com', '0818931975', 'lavande', 0, '$2y$10$Cx62CcdKWoQqsQZPVgtteuK6bUDuGWE30h97UKKwZJ6', '2019-12-06 22:17:38', 0, '2019-12-07 03:17:38', NULL, 62, 31, 3174, 'individu', '', ''),
(29, '', 'Rezsa', 'MHS2019012', 'Rezsa.pdf', 'willdanoen@gmail.com', '0897654321', 'Jl Letnan Nipan Kp Bojong Purwakarta', 0, '$2y$10$jHt2gMm9Anw7buZnCCkdGOSpx9X2RM6kDuWlr.hFHni', '2019-12-10 06:53:15', 0, '2019-12-10 11:53:15', NULL, 62, 11, 1101, 'student', '', ''),
(30, '', 'Uji', '098765qwertyuiop', 'Uji.pdf', 'test@gmail.com', '0987654321234567', 'Uji coba alamat', 0, '$2y$10$mD3o9zUxL3u5HAZYYQ8dhOCd.j4TF0JLiR/La3qGdUz', '2019-12-10 07:23:51', 0, '2019-12-10 12:23:51', NULL, 62, 61, 6172, 'perusahaan', '', ''),
(31, '', 'Tester', 'nik1234567890poi', 'Tester.pdf', 'uji@yahoo.com', '0987654321234567', 'Tes', 0, '$2y$10$/6sO3Qz8ONHZwIwOafxXy.eGEvy1/DTIohwAVJXbVBS', '2019-12-10 07:25:19', 0, '2019-12-10 12:25:19', NULL, 62, 36, 3601, 'individu', '', ''),
(32, '', 'TORCHE IND', '12.123.244.2-535.323', 'TORCHE IND.pdf', 'ujilagi@gmail.com', '1234567890987654', 'Tester', 0, '$2y$10$ozX.VzVd9bm.6huJuZGidemFlG1EvRuTl1YzdS/JT2o', '2019-12-10 07:33:38', 0, '2019-12-10 12:33:38', NULL, 62, 12, 1218, 'perusahaan', '', ''),
(33, '', 'vasvasa', 'qwerty', 'vasvasa.pdf', 'ujiuji@gmail.com', '1111111111111111', 'test alamat', 0, '$2y$10$gYlu0wbIMP6hGc19fkpktu60QUdjpFwLhTvI6wpISEs', '2019-12-10 07:39:06', 0, '2019-12-10 12:39:06', NULL, 62, 62, 6271, 'individu', '', ''),
(34, '', 'hamid arifin', '2222222333333300', 'hamid arifin.jpeg', 'charly.nm@outlook.com', '0818931975', 'simeulue selatan rt 01', 0, '$2y$10$1Zwc3Qf2wGABa6BjCetLaupupM.mQQQgi8uKWgHUiII', '2019-12-10 08:20:08', 0, '2019-12-10 13:20:08', NULL, 62, 11, 1109, 'individu', '', ''),
(35, '', 'Ahmad S', '1234567891234567', 'Ahmad S.JPG', 'maxima.performa@gmail.com', '0821120181404', 'Cawang\r\nKramatjati', 0, '$2y$10$pPR9u02CpbXc4I6xMNSc8uXmb2YSk1zZoZiCmowiRgS', '2019-12-10 08:40:30', 0, '2019-12-10 13:40:30', NULL, 62, 11, 1101, 'individu', '', ''),
(36, '', 'dewi juliana', '1108025207920003', 'dewi juliana.jpg', 'jkifli7@gmail.com', '082275747214', 'Jl. SUka suka', 0, '$2y$10$MB8/0ImPROkqQ34UDob/Z.soij/e5YhtYsJkm/iNnhr', '2019-12-10 09:14:01', 0, '2019-12-10 14:14:01', NULL, 62, 11, 1171, 'individu', '', ''),
(37, '', 'CV DJK TECH', '81.447.934.1-101.000', 'CV DJK TECH.jpg', 'arief.setiawan93@gmail.com', '89634394884', 'Jalan Raya.07', 0, '$2y$10$UY1zj1mh8MyiXAYHMYOa1.hMpE0NVyGwrlbEdFn2Wvz', '2019-12-10 09:17:32', 0, '2019-12-10 14:17:32', NULL, 62, 11, 1171, 'perusahaan', '', ''),
(38, '', 'Iren Sunhaganta Sitepu', '1206021306920003', 'Iren Sunhaganta Sitepu.jpg', 'irenstp@gmail.com', '085762550292', 'Jln. Bunga Sedap Malam 1 No. 3', 0, '$2y$10$N5a6oM5JKvEzjpIVbf3Hl.7YzFDzqTHNx1JO/7OQA.F', '2019-12-10 09:20:01', 0, '2019-12-10 14:20:01', NULL, 62, 12, 1271, 'individu', '', ''),
(39, '', 'Brian Wahyu', '6103014408960001', 'Brian Wahyu.jpg', 'dark77seven@gmail.com', '089694181462', 'Budi Utomo', 0, '$2y$10$aAGn07boNBcG02I7SaXqP.k8ndkzgEd34jqPAeeqS0E', '2019-12-10 09:24:42', 0, '2019-12-10 14:24:42', NULL, 62, 61, 6171, 'individu', '', ''),
(40, '', 'Dwi Rahmi', '0987', 'Dwi Rahmi.jpg', 'uhuy@gmail.com', '0987654', 'Uhuy', 0, '$2y$10$bAN/WbyGf7ZNbkKwXsX4SudDaiG1VBTFq3PMiS/MThs', '2019-12-10 09:25:47', 0, '2019-12-10 14:25:47', NULL, 62, 11, 1104, 'student', '', ''),
(41, '', 'Yanto Karaseran', '717108280619900001', 'Yanto Karaseran.pdf', 'yanto.karaseran@gmail.com', '081355692455', 'Jl. Mr. A. A. Maramis', 0, '$2y$10$SxKJhXGg.NQQBxlQsH1AI.tz02vXJD6CEq5cSI14YGF', '2019-12-10 09:27:46', 0, '2019-12-10 14:27:46', NULL, 62, 71, 7171, 'individu', '', ''),
(42, '', 'Holong M. Situmorang', '1217022711930001', 'Holong M. Situmorang.jpg', 'holongm.situmorang@gmail.com', '081396349887', 'Jalan Tengku Amir Hamzah, Gang Asuhan, No. 10, Kelurahan Helvetia Timur, Kecamatan Medan Helvetia', 0, '$2y$10$9izWriNx1UMy0s.l3JmT.OKrJWsTLftfpAAPCmpenwl', '2019-12-10 09:28:36', 0, '2019-12-10 14:28:36', NULL, 62, 12, 1271, 'individu', '', ''),
(43, '', 'Diky Subhanuddin', '3271041110870017', 'Diky Subhanuddin.jpg', 'dikys_bgr@yahoo.com', '085393295255', 'Perum. Griya Mandiri Jl. Jeruk', 0, '$2y$10$0SNJ.ujh9fjQd/FedqAOe./.Bh/91uV5BNQmlcibZ/l', '2019-12-10 09:28:58', 0, '2019-12-10 14:28:58', NULL, 62, 63, 6372, 'individu', '', ''),
(44, '', 'Ahmad Soderi', '4321015068100644', 'Ahmad Soderi.jpg', 'soderi_torche@gmail.com', '08158131447', 'Jl. Imam Bonjol', 0, '$2y$10$0a.8ReBjA8Jw9JEsy4yoSOmfJ.BhiOc8zYJUkSEbXnv', '2019-12-10 09:29:03', 0, '2019-12-10 14:29:03', NULL, 62, 11, 1102, 'individu', '', ''),
(45, '', 'MASMULIADI', '1234567890123456', 'MASMULIADI.jpg', 'adhymarzo@gmail.com', '081348085284', 'MANADO', 0, '$2y$10$GQK4f5jM9ibgTOfv/pjFfe8v/hHjdZfvtAxwjDsFxA.', '2019-12-10 09:29:32', 0, '2019-12-10 14:29:32', NULL, 62, 71, 7171, 'individu', '', ''),
(46, '', 'Muchammad Firdaus Nuzulan', '3578021303830003', 'Muchammad Firdaus Nuzulan.jpg', 'idozm45@gmail.com', '081245564466', 'Jl. Sidosermo 6 Kav. 402 PDK Surabaya', 0, '$2y$10$TKRkN06lPpersZsgI6hWAuwozkGhPHiNxXoAQNPhtT3', '2019-12-10 09:30:38', 0, '2019-12-10 14:30:38', NULL, 62, 35, 3578, 'individu', '', ''),
(47, '', 'Rahmi Nur Fitria', '1371024404920006', 'Rahmi Nur Fitria.jpg', 'rahminurfitria@gmail.com', '082385367088', 'Jl. Banten No. 57 RT 02/ RW03', 0, '$2y$10$MDNIgE3ErnKr6D6H8ieZH.Y7NIT2JUjlC.o6ubWp7mF', '2019-12-10 09:31:54', 0, '2019-12-10 14:31:54', NULL, 62, 13, 1371, 'individu', '', ''),
(48, '', 'imam', '182391010', 'imam.pdf', 'imam.mashuri.007@gmail.com', '093830200', 'Jl. MT. Haryono', 0, '$2y$10$s31yi3Z7LUwdno3O5ivICu/C8RZ1wQqafp8gQRniIg3', '2019-12-10 09:32:46', 0, '2019-12-10 14:32:46', NULL, 62, 64, 6472, 'individu', '', ''),
(49, '', 'Andini', '16012010', 'Andini.pdf', 'luvgreeny@gmail.com', '082316181613', 'Lampeunerut', 0, '$2y$10$UNDYfGis1kpAxAMJj/PN5u3MbJY9ZySu6Z6JWpZIMdV', '2019-12-10 09:33:31', 0, '2019-12-10 14:33:31', NULL, 62, 11, 1106, 'student', '', ''),
(50, '', 'kurniawan', '337410304900002', 'kurniawan.jpg', 'ebeltsazar60@gmail.com', '081383856330', 'Jl. ki mangun sarkoro stadion\r\nSemarang', 0, '$2y$10$YMWphXTOtFq2bFHILyacpuXPAZ5zaSzS/7DFbhyFgwY', '2019-12-10 09:33:45', 0, '2019-12-10 14:33:45', NULL, 62, 33, 3374, 'individu', '', ''),
(51, '', 'Vembi Danang', '12.345.678.9', 'Vembi Danang.jpg', 'vembi.danang@yahoo.com', '081316413261', 'Loktabat Utara', 0, '$2y$10$o1IX0vlAeycbq6GinKbmGO2qIgfNMcFJWafvJxwp1o5', '2019-12-10 09:33:51', 0, '2019-12-10 14:33:51', NULL, 62, 63, 6372, 'perusahaan', '', ''),
(52, '', 'Debby Anggraini', '3174096112900001', 'Debby Anggraini.jpeg', 'dangg@gmail.com', '087812341234', 'Jl. Kecapi V', 0, '$2y$10$Ng/7J39rXgblH/t.qf.UKuh16lTiCkmIlQXfwLcXoai', '2019-12-10 09:34:42', 0, '2019-12-10 14:34:42', NULL, 62, 31, 3174, 'individu', '', ''),
(53, '', 'HAINUN BESARI', '467432478567987685', 'HAINUN BESARI.pdf', 'pekanbaru@gmail.com', '085355170159', 'Jln. Hangtuah Ujung No.124', 0, '$2y$10$8d3g87M8mDk/N6d./EHvxu11bGYDi/lBi3s8MJZacij', '2019-12-10 09:41:27', 0, '2019-12-10 14:41:27', NULL, 62, 14, 1471, 'individu', '', ''),
(54, '', 'Maria Stefani Tumogi', '3321114709860002', 'Maria Stefani Tumogi.jpg', 'mariastefani.tumogi@kemenperin.go.id', '082197632764', 'Jalan Tabae Jou RT 004 RW 002 Kel Waihoka Kec.Sirimau', 0, '$2y$10$.LDYsMb.tyod2/hLHInKsuA8hwgMWxgIDCpJqeApWCu', '2019-12-10 09:44:53', 0, '2019-12-10 14:44:53', NULL, 62, 81, 8171, 'individu', '', ''),
(55, '', 'Ade Wahyu Irawan', '1371070406810011', 'Ade Wahyu Irawan.jpg', 'adewahyuirawan@gmail.com', '085274732422', 'Jl. Raya LIK Ulu Gadut, No. 23 Limau Manis Selatan', 0, '$2y$10$z2CBfg/5WqLMpeW6J/4PtOXHpSygpr2z7jrmvIJMcOP', '2019-12-10 09:47:12', 0, '2019-12-10 14:47:12', NULL, 62, 13, 1371, 'individu', '', ''),
(56, '', 'CV DJK TECHKU', '81.277.834.1-001.007', 'CV DJK TECHKU.png', 'pjt.baristandptk@gmail.com', '089634394887', 'pontianak\r\nmedia', 0, '$2y$10$LREHEXkFk8e4I89J/mX26..X38DC7hfO5fkzQC/19JY', '2019-12-10 09:47:29', 0, '2019-12-10 14:47:29', NULL, 62, 61, 6171, 'perusahaan', '', ''),
(57, '', 'Dwi Meylitasari Tarigan', '1671116805910004', 'Dwi Meylitasari Tarigan.jpg', 'dwimeylitasaritarigan@gmail.com', '085783842254', 'Jl. Syekh A. Samad Lr. Kemartan', 0, '$2y$10$e6/PLoVYSt5/AvLKuD4GaedOiHJYv4rBrao27sRMw0L', '2019-12-10 10:00:01', 0, '2019-12-10 15:00:01', NULL, 62, 16, 1671, 'individu', '', ''),
(58, '', 'Nur Aini Haryati', '6472034702940003', 'Nur Aini Haryati.jpg', 'n.a.haryati@gmail.com', '081346247398', 'Jl. Raya Gadut Perum. Unand Blok D2/3/8', 0, '$2y$10$3UC0aZVbaB0BOxqrt7mkm.WTcpuuBNuR2JG/oubRUzj', '2019-12-12 14:57:58', 0, '2019-12-12 19:57:58', NULL, 62, 13, 1371, 'individu', '', ''),
(59, '', 'rendra', '0212525252525525', 'rendra.jpg', 'test123@gmail.com', '020202', 'blora', 0, '$2y$10$JFKgWZkRlseDbGrx9oEL9u3LLJK.LB1onpIw98lGRi4', '2020-01-24 08:52:50', 0, '2020-01-24 13:52:50', NULL, 62, 11, 1103, 'individu', 'james', '085252525');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_pengajuan_layanan`
--

CREATE TABLE `tbl_pengajuan_layanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `id_pengajuan` int(10) DEFAULT NULL,
  `id_tarif` int(11) UNSIGNED DEFAULT NULL,
  `nama_layanan` varchar(50) DEFAULT NULL,
  `tarif` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_provinsi`
--

CREATE TABLE `tbl_provinsi` (
  `id_provinsi` int(11) NOT NULL,
  `id_negara` int(11) NOT NULL,
  `kode_provinsi` varchar(32) NOT NULL,
  `nama_provinsi` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_provinsi`
--

INSERT INTO `tbl_provinsi` (`id_provinsi`, `id_negara`, `kode_provinsi`, `nama_provinsi`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(36, 62, '11', 'ACEH', '0000-00-00 00:00:00', 0, '2019-12-05 04:47:59', NULL),
(37, 62, '12', 'SUMATERA UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(38, 62, '13', 'SUMATERA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(39, 62, '14', 'RIAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(40, 62, '15', 'JAMBI', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(41, 62, '16', 'SUMATERA SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(42, 62, '17', 'BENGKULU', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(43, 62, '18', 'LAMPUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(44, 62, '19', 'KEPULAUAN BANGKA BELITUNG', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(45, 62, '21', 'KEPULAUAN RIAU', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(46, 62, '31', 'DKI JAKARTA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(47, 62, '32', 'JAWA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(48, 62, '33', 'JAWA TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(49, 62, '34', 'DAERAH ISTIMEWA YOGYAKARTA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(50, 62, '35', 'JAWA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(51, 62, '36', 'BANTEN', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(52, 62, '51', 'BALI', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(53, 62, '52', 'NUSA TENGGARA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(54, 62, '53', 'NUSA TENGGARA TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(55, 62, '61', 'KALIMANTAN BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(56, 62, '62', 'KALIMANTAN TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(57, 62, '63', 'KALIMANTAN SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(58, 62, '64', 'KALIMANTAN TIMUR', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(59, 62, '65', 'KALIMANTAN UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(60, 62, '71', 'SULAWESI UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(61, 62, '72', 'SULAWESI TENGAH', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(62, 62, '73', 'SULAWESI SELATAN', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(63, 62, '74', 'SULAWESI TENGGARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(64, 62, '75', 'GORONTALO', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(65, 62, '76', 'SULAWESI BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(66, 62, '81', 'MALUKU', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(67, 62, '82', 'MALUKU UTARA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(68, 62, '91', 'PAPUA', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL),
(69, 62, '92', 'PAPUA BARAT', '0000-00-00 00:00:00', 0, '2019-12-05 04:48:16', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_satuankerja`
--

CREATE TABLE `tbl_satuankerja` (
  `id_satker` int(11) NOT NULL,
  `kode_satker` varchar(24) NOT NULL,
  `nama_satker` varchar(100) NOT NULL,
  `singkatan` varchar(25) NOT NULL,
  `keuangan` varchar(25) NOT NULL,
  `alamat` varchar(250) NOT NULL,
  `email` varchar(50) NOT NULL,
  `website` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_satuankerja`
--

INSERT INTO `tbl_satuankerja` (`id_satker`, `kode_satker`, `nama_satker`, `singkatan`, `keuangan`, `alamat`, `email`, `website`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'B0201', 'Balai Riset dan Standardisasi Industri Aceh', 'ACEH', 'PNBP', 'Jln. Cut Nyak Dhien No. 377 Lamteumen Timur Banda Aceh 23230 Telp. (0615) 49714 Fax. (0651) 49556 - 6302642 ', 'rs_bna@yahoo.com ', 'http/baristandaceh.kemenperin.go.id', '2020-02-08 06:44:04', 0, '2020-02-08 06:44:04', NULL),
(2, 'B0202', 'Balai Riset dan Standardisasi Industri Medan', 'Medan', 'PNBP', '', '', '', '2020-02-08 06:46:40', 0, '2020-02-08 06:46:40', NULL),
(3, 'B0203', 'Balai Riset dan Standardisasi Industri Padang', 'Padang', 'PNBP', '', '', '', '2020-02-08 06:47:07', 0, '2020-02-08 06:47:07', NULL),
(4, 'B0204', 'Balai Riset dan Standardisasi Industri Palembang', 'Palembang', 'PNBP', '', '', '', '2020-02-08 06:47:25', 0, '2020-02-08 06:47:25', NULL),
(5, '1.05', 'Balai Riset dan Standardisasi Industri Lampung', 'Lampung', 'PNBP', '', '', '', '2020-02-08 06:49:55', 0, '2020-02-08 06:49:55', '2020-02-08 13:49:54'),
(6, 'B0209', 'Balai Riset dan Standardisasi Industri Manado', 'MANADO', 'PNBP', '', '', '', '2020-02-08 06:45:00', 0, '2020-02-08 06:45:00', NULL),
(7, 'B0205', 'Balai Riset dan Standardisasi Industri Surabaya', 'Surabaya', 'PNBP', '', '', '', '2020-02-08 06:48:47', 0, '2020-02-08 06:48:47', NULL),
(8, 'B0208', 'Balai Riset dan Standardisasi Industri Samarinda', 'Samarinda', 'PNBP', '', '', '', '2020-02-08 06:50:50', 0, '2020-02-08 06:50:50', NULL),
(9, 'B0206', 'Balai Riset dan Standardisasi Industri Pontianak', 'Pontianak', 'PNBP', '', '', '', '2020-02-08 06:49:47', 0, '2020-02-08 06:49:47', NULL),
(10, 'B0207', 'Balai Riset dan Standardisasi Industri Banjarbaru', 'Banjarbaru', 'PNBP', '', '', '', '2020-02-08 06:50:32', 0, '2020-02-08 06:50:32', NULL),
(11, 'B0210', 'Balai Riset dan Standardisasi Industri Ambon', 'AMBON', 'PNBP', '', '', '', '2020-02-08 06:45:59', 0, '2020-02-08 06:45:59', NULL),
(12, '2.01', 'Balai Besar Pulp dan Kertas (BBPK)', 'BBPK', 'PNBP', '', '', '', '2020-02-08 06:51:21', 0, '2020-02-08 06:51:21', '2020-02-08 13:51:21'),
(13, '2.02', 'Balai Besar Agro (BBIA)', 'BBIA', 'PNBP', '', '', '', '2020-02-08 06:51:36', 0, '2020-02-08 06:51:36', '2020-02-08 13:51:36'),
(14, '2.03', 'Balai Besar Industri Hasil Perkebunan (BBIHP)', 'BBIHP', 'PNBP', '', '', '', '2020-02-08 06:51:55', 0, '2020-02-08 06:51:55', '2020-02-08 13:51:55'),
(15, '2.04', 'Balai Besar Kerajinan dan Batik (BBKB)', 'BBKB', 'PNBP', '', '', '', '2020-02-08 06:52:10', 0, '2020-02-08 06:52:10', '2020-02-08 13:52:10'),
(16, '2.05', 'Balai Besar Teknologi Pencegahan dan Pencemaran Industri (BBTPPI', 'BBTPPI', 'PNBP', '', '', '', '2020-02-08 06:52:24', 0, '2020-02-08 06:52:24', '2020-02-08 13:52:24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_target`
--

CREATE TABLE `tbl_target` (
  `id_target` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `nominal` float NOT NULL,
  `id_satker` int(11) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_target`
--

INSERT INTO `tbl_target` (`id_target`, `tahun`, `nominal`, `id_satker`, `deleted_at`, `created_by`, `created_at`) VALUES
(1, 2020, 200000000, 1, NULL, 1, '2020-01-26 10:29:00');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tarif_kemenkeu`
--

CREATE TABLE `tbl_tarif_kemenkeu` (
  `id_tarif` int(11) NOT NULL,
  `kddept` int(11) NOT NULL DEFAULT '0',
  `kdpp` int(11) NOT NULL DEFAULT '0',
  `kdtarif` int(11) NOT NULL DEFAULT '0',
  `kdmu` int(11) NOT NULL DEFAULT '0',
  `kode_level` varchar(24) NOT NULL,
  `kdtarifmpn` varchar(24) NOT NULL,
  `uraian` text NOT NULL,
  `satuan` varchar(24) NOT NULL,
  `jml_tarif` int(11) NOT NULL DEFAULT '0',
  `catatan` varchar(250) NOT NULL,
  `psntarif` int(11) NOT NULL DEFAULT '0',
  `psnizin` varchar(250) NOT NULL,
  `kdizin` varchar(250) NOT NULL,
  `kdhitung` varchar(250) NOT NULL,
  `thn_dari` year(4) NOT NULL,
  `thn_sd` year(4) NOT NULL,
  `program_name` varchar(50) DEFAULT NULL,
  `kurs` varchar(50) DEFAULT NULL,
  `kdakun` varchar(50) DEFAULT NULL,
  `kdpnbp` varchar(50) DEFAULT NULL,
  `hargajual` int(11) DEFAULT NULL,
  `kelompok_jenis_pp` varchar(50) DEFAULT NULL,
  `kdunit` varchar(50) DEFAULT NULL,
  `kdsatker` varchar(50) DEFAULT NULL,
  `kdaktif` char(50) DEFAULT NULL,
  `flagexp` char(50) DEFAULT NULL,
  `kdakunplus` varchar(50) DEFAULT NULL,
  `kodetarif` varchar(50) DEFAULT NULL,
  `kodeheader` varchar(50) DEFAULT NULL,
  `kdaktifsda` varchar(50) DEFAULT NULL,
  `kdakun_old` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int(11) DEFAULT '0',
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_type_bayar`
--

CREATE TABLE `tbl_type_bayar` (
  `id_jp` int(11) NOT NULL,
  `kode_bayar` varchar(20) NOT NULL,
  `nama_bayar` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_type_bayar`
--

INSERT INTO `tbl_type_bayar` (`id_jp`, `kode_bayar`, `nama_bayar`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '01', 'Reguler', '2020-02-08 00:00:00', 1, '2020-02-08 14:34:31', NULL),
(2, '02', 'Kontraktual', '2020-02-08 00:00:00', 1, '2020-02-08 14:34:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_uji_kalibrasi`
--

CREATE TABLE `tbl_uji_kalibrasi` (
  `id_pengajuan` int(11) NOT NULL,
  `kode_booking` int(11) DEFAULT NULL,
  `id_jenis_pengujian` int(11) DEFAULT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `lunas` int(1) DEFAULT NULL,
  `total_bayar` float NOT NULL,
  `id_kontak_pengusul` int(11) DEFAULT NULL,
  `nama_kontak_pengusul` varchar(50) NOT NULL,
  `no_berita_acara` varchar(50) NOT NULL,
  `alamat_kontak_pengusul` varchar(255) NOT NULL,
  `hp_pengusul` varchar(20) NOT NULL,
  `email_pengusul` varchar(32) NOT NULL,
  `company_pengusul` varchar(32) DEFAULT NULL,
  `id_negara` int(11) DEFAULT NULL,
  `id_provinsi` int(11) DEFAULT NULL,
  `id_kabupaten` int(11) DEFAULT NULL,
  `alamat_company_pengusul` varchar(255) DEFAULT NULL,
  `phone_company_pengusul` varchar(20) DEFAULT NULL,
  `tgl_pengujian` date NOT NULL,
  `sample_pengujian` varchar(255) NOT NULL,
  `sample_oleh` varchar(50) NOT NULL,
  `merek_sample` varchar(50) NOT NULL,
  `qty_pengujian` int(10) NOT NULL,
  `ket_pengujian` text,
  `uraian_pengujian` text,
  `company_biaya` varchar(255) DEFAULT NULL,
  `alamat_company_biaya` varchar(255) DEFAULT NULL,
  `company_laporan` varchar(255) DEFAULT NULL,
  `alamat_company_laporan` varchar(255) DEFAULT NULL,
  `pernyataan_perubahan` int(11) DEFAULT NULL,
  `bahasa` int(11) DEFAULT NULL,
  `sisa_sample` int(11) DEFAULT NULL,
  `pernyataan_setuju` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_date` datetime DEFAULT NULL,
  `status_by` int(11) DEFAULT NULL,
  `next_urutan` int(11) DEFAULT NULL,
  `jml_approver` int(11) DEFAULT NULL,
  `next_role` int(11) DEFAULT '0',
  `opsi_paket` int(1) NOT NULL,
  `id_paket` int(11) NOT NULL,
  `type` enum('individu','student','perusahaan') NOT NULL,
  `type_bayar` enum('regular','kontrak','penelitian','ujibanding') NOT NULL,
  `st_sample` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` int(11) NOT NULL,
  `file_billing` varchar(100) DEFAULT NULL,
  `survey` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_uji_kalibrasi`
--

INSERT INTO `tbl_uji_kalibrasi` (`id_pengajuan`, `kode_booking`, `id_jenis_pengujian`, `id_satker`, `lunas`, `total_bayar`, `id_kontak_pengusul`, `nama_kontak_pengusul`, `no_berita_acara`, `alamat_kontak_pengusul`, `hp_pengusul`, `email_pengusul`, `company_pengusul`, `id_negara`, `id_provinsi`, `id_kabupaten`, `alamat_company_pengusul`, `phone_company_pengusul`, `tgl_pengujian`, `sample_pengujian`, `sample_oleh`, `merek_sample`, `qty_pengujian`, `ket_pengujian`, `uraian_pengujian`, `company_biaya`, `alamat_company_biaya`, `company_laporan`, `alamat_company_laporan`, `pernyataan_perubahan`, `bahasa`, `sisa_sample`, `pernyataan_setuju`, `status`, `status_date`, `status_by`, `next_urutan`, `jml_approver`, `next_role`, `opsi_paket`, `id_paket`, `type`, `type_bayar`, `st_sample`, `created_at`, `updated_at`, `created_by`, `file_billing`, `survey`) VALUES
(100, NULL, 8, 1, NULL, 0, 20, 'Sarwo', '', 'Desa Gandul Rt 08, 01, Madiun, Jawa Timur', '0812102212121', 'sarwo.jowo@gmail.com', '', NULL, NULL, NULL, '', '', '2020-04-01', '', 'Pelanggan', 'AQUA', 0, 'Uji kekeruhan, PH', 'Uji kekeruhan, PH', 'CV Torche', 'Jl. Mr. A. A. Maramis', 'Torche Indonesia', NULL, 1, 1, 2, 1, 2, NULL, 6, 1, 1, 0, 0, 0, '', 'regular', 2, '2020-01-04 14:10:24', '2020-01-17 01:06:35', 34, '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_uji_parameter`
--

CREATE TABLE `tbl_uji_parameter` (
  `id` int(11) NOT NULL,
  `id_pengajuan` int(11) DEFAULT NULL,
  `id_parameter_uji` int(11) DEFAULT NULL,
  `kriteria_uji` varchar(50) DEFAULT NULL,
  `tarif_kriteria_uji` int(11) DEFAULT NULL,
  `id_analis` int(11) DEFAULT NULL,
  `id_koorlab` int(11) NOT NULL,
  `hasil_analisa` varchar(50) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `id_sample` int(11) NOT NULL,
  `param_satker` int(11) NOT NULL,
  `st` int(11) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_uji_parameter`
--

INSERT INTO `tbl_uji_parameter` (`id`, `id_pengajuan`, `id_parameter_uji`, `kriteria_uji`, `tarif_kriteria_uji`, `id_analis`, `id_koorlab`, `hasil_analisa`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `id_sample`, `param_satker`, `st`) VALUES
(628, 100, 16, 'Mangan (Mn)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:12:58', '2020-01-04 07:12:58', NULL, 34, 2, 1, 0),
(629, 100, 1, 'Bau', 6000, 10, 0, NULL, NULL, '2020-01-04 14:12:59', '2020-01-04 07:12:59', NULL, 34, 2, 1, 0),
(630, 100, 17, 'Klor bebas (Cl2)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:12:59', '2020-01-04 07:12:59', NULL, 34, 2, 1, 0),
(631, 100, 2, 'Rasa', 6000, 11, 0, NULL, NULL, '2020-01-04 14:12:59', '2020-01-04 07:12:59', NULL, 34, 2, 1, 0),
(632, 100, 18, 'Kromium (Cr)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:12:59', '2020-01-04 07:12:59', NULL, 34, 2, 1, 0),
(633, 100, 3, 'Warna', 6000, 49, 0, NULL, NULL, '2020-01-04 14:13:00', '2020-01-04 07:13:00', NULL, 34, 2, 1, 0),
(634, 100, 19, 'Barium (Ba)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:00', '2020-01-04 07:13:00', NULL, 34, 2, 1, 0),
(635, 100, 4, 'pH', 6000, 11, 0, NULL, NULL, '2020-01-04 14:13:00', '2020-01-04 07:13:00', NULL, 34, 2, 1, 0),
(636, 100, 20, 'Boron (B)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:00', '2020-01-04 07:13:00', NULL, 34, 2, 1, 0),
(637, 100, 5, 'Kekeruhan', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:00', '2020-01-04 07:13:00', NULL, 34, 2, 1, 0),
(638, 100, 21, 'Selenium (Se)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:01', '2020-01-04 07:13:01', NULL, 34, 2, 1, 0),
(639, 100, 6, 'Zat Terlarut', 6000, 11, 0, NULL, NULL, '2020-01-04 14:13:01', '2020-01-04 07:13:01', NULL, 34, 2, 1, 0),
(640, 100, 22, 'Timbal (Pb)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:02', '2020-01-04 07:13:02', NULL, 34, 2, 1, 0),
(641, 100, 7, 'Zat Organik (KMnO4)', 6000, 13, 0, NULL, NULL, '2020-01-04 14:13:02', '2020-01-04 07:13:02', NULL, 34, 2, 1, 0),
(642, 100, 23, 'Tembaga (Cu)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:03', '2020-01-04 07:13:03', NULL, 34, 2, 1, 0),
(643, 100, 8, 'Nitrat (Sebagai NO3)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:03', '2020-01-04 07:13:03', NULL, 34, 2, 1, 0),
(644, 100, 24, 'Kadmium (Cd)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:03', '2020-01-04 07:13:03', NULL, 34, 2, 1, 0),
(645, 100, 9, 'Nitrit (Sebagai NO2)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:03', '2020-01-04 07:13:03', NULL, 34, 2, 1, 0),
(646, 100, 25, 'Raksa (Hg)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:04', '2020-01-04 07:13:04', NULL, 34, 2, 1, 0),
(647, 100, 10, 'Amonium (NH4)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:04', '2020-01-04 07:13:04', NULL, 34, 2, 1, 0),
(648, 100, 26, 'Cemaran Arsen*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:04', '2020-01-04 07:13:04', NULL, 34, 2, 1, 0),
(649, 100, 11, 'Sulfat (SO4)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:04', '2020-01-04 07:13:04', NULL, 34, 2, 1, 0),
(650, 100, 12, 'Klorida (Cl)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:05', '2020-01-04 07:13:05', NULL, 34, 2, 1, 0),
(651, 100, 13, 'Fluorida (F)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:05', '2020-01-04 07:13:05', NULL, 34, 2, 1, 0),
(652, 100, 14, 'Sianida (CN)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:05', '2020-01-04 07:13:05', NULL, 34, 2, 1, 0),
(653, 100, 15, 'Besi (Fe)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:05', '2020-01-04 07:13:05', NULL, 34, 2, 1, 0),
(654, 100, 16, 'Mangan (Mn)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:06', '2020-01-04 07:13:06', NULL, 34, 2, 1, 0),
(655, 100, 17, 'Klor bebas (Cl2)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:06', '2020-01-04 07:13:06', NULL, 34, 2, 1, 0),
(656, 100, 18, 'Kromium (Cr)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:06', '2020-01-04 07:13:06', NULL, 34, 2, 1, 0),
(657, 100, 19, 'Barium (Ba)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:06', '2020-01-04 07:13:06', NULL, 34, 2, 1, 0),
(658, 100, 20, 'Boron (B)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:06', '2020-01-04 07:13:06', NULL, 34, 2, 1, 0),
(659, 100, 21, 'Selenium (Se)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:07', '2020-01-04 07:13:07', NULL, 34, 2, 1, 0),
(660, 100, 22, 'Timbal (Pb)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:07', '2020-01-04 07:13:07', NULL, 34, 2, 1, 0),
(661, 100, 23, 'Tembaga (Cu)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:07', '2020-01-04 07:13:07', NULL, 34, 2, 1, 0),
(662, 100, 24, 'Kadmium (Cd)', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:07', '2020-01-04 07:13:07', NULL, 34, 2, 1, 0),
(663, 100, 25, 'Raksa (Hg)*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:08', '2020-01-04 07:13:08', NULL, 34, 2, 1, 0),
(664, 100, 26, 'Cemaran Arsen*', 6000, 10, 0, NULL, NULL, '2020-01-04 14:13:08', '2020-01-04 07:13:08', NULL, 34, 2, 1, 0),
(665, 100, 2, 'Rasa', 4000, 11, 0, NULL, NULL, '2020-01-04 14:13:31', '2020-01-04 07:13:31', NULL, 34, 3, 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_uji_sample`
--

CREATE TABLE `tbl_uji_sample` (
  `id_sample` int(11) NOT NULL,
  `id_pengajuan` int(11) DEFAULT NULL,
  `kode_sample` varchar(200) DEFAULT NULL,
  `kode_lhu` varchar(200) DEFAULT NULL,
  `nama_bahan` varchar(50) NOT NULL,
  `ket_sample` varchar(250) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT '0',
  `satuan` varchar(20) NOT NULL,
  `total_bayar` float NOT NULL,
  `id_paket` int(11) NOT NULL,
  `sample_satker` int(11) NOT NULL,
  `opsi_paket` int(11) NOT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_uji_sample`
--

INSERT INTO `tbl_uji_sample` (`id_sample`, `id_pengajuan`, `kode_sample`, `kode_lhu`, `nama_bahan`, `ket_sample`, `qty`, `satuan`, `total_bayar`, `id_paket`, `sample_satker`, `opsi_paket`, `updated_by`, `created_at`, `updated_at`, `deleted_at`, `created_by`) VALUES
(2, 100, NULL, NULL, 'Air', 'Bau', 3, '', 7500000, 3, 100, 2, NULL, '2020-01-04 14:10:50', '2020-01-04 07:10:50', NULL, 34),
(3, 100, NULL, NULL, 'Batu', 'Kalium (sebagai K2O)', 2, '', 4000, 0, 100, 1, NULL, '2020-01-04 14:11:27', '2020-01-04 07:11:27', NULL, 34);

-- --------------------------------------------------------

--
-- Table structure for table `uji_parameter`
--

CREATE TABLE `uji_parameter` (
  `id` int(11) NOT NULL,
  `id_lab` int(11) DEFAULT NULL,
  `kriteria_uji` varchar(50) DEFAULT NULL,
  `metode_uji` varchar(50) DEFAULT NULL,
  `tarif_kriteria_uji` int(11) DEFAULT NULL,
  `alat_uji_utama` varchar(50) DEFAULT NULL,
  `id_analis` int(11) DEFAULT NULL,
  `wajib_sni` enum('Y','N') DEFAULT NULL,
  `id_layanan` int(11) DEFAULT '0',
  `nama_layanan` varchar(50) DEFAULT NULL,
  `tarif_layanan` int(11) DEFAULT '0',
  `satuan` varchar(20) NOT NULL,
  `baku_mutu` varchar(50) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `uji_parameter`
--

INSERT INTO `uji_parameter` (`id`, `id_lab`, `kriteria_uji`, `metode_uji`, `tarif_kriteria_uji`, `alat_uji_utama`, `id_analis`, `wajib_sni`, `id_layanan`, `nama_layanan`, `tarif_layanan`, `satuan`, `baku_mutu`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`) VALUES
(1, 13, 'Bau', 'SNI 3554 : 2015', 2000, '-', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, 1),
(2, 13, 'Rasa', 'SNI 3554 : 2015', 2000, '-', 11, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, 1),
(3, 13, 'Warna', 'SNI 3554 : 2015', 2000, 'Tabung Nesler', 49, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, 1),
(4, 13, 'pH', 'SNI 3554 : 2015', 2000, 'pH Meter', 11, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(5, 13, 'Kekeruhan', 'SNI 3554 : 2015', 2000, 'Turbidimeter', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(6, 13, 'Zat Terlarut', 'SNI 3554 : 2015', 2000, 'Oven', 11, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(7, 13, 'Zat Organik (KMnO4)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 13, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(8, 13, 'Nitrat (Sebagai NO3)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(9, 13, 'Nitrit (Sebagai NO2)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(10, 13, 'Amonium (NH4)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(11, 13, 'Sulfat (SO4)', 'SNI 3554 : 2015', 2000, 'Spektro fotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, 10),
(12, 13, 'Klorida (Cl)', 'SNI 3554 : 2015', 2000, 'Buret', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(13, 13, 'Fluorida (F)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(14, 13, 'Sianida (CN)*', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(15, 13, 'Besi (Fe)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(16, 13, 'Mangan (Mn)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(17, 13, 'Klor bebas (Cl2)*', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(18, 13, 'Kromium (Cr)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(19, 13, 'Barium (Ba)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(20, 13, 'Boron (B)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(21, 13, 'Selenium (Se)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(22, 13, 'Timbal (Pb)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(23, 13, 'Tembaga (Cu)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(24, 13, 'Kadmium (Cd)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(25, 13, 'Raksa (Hg)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(26, 13, 'Cemaran Arsen*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(27, 13, 'Nitrogen ', 'SNI 2801 : 2010', 2000, 'Kjeldahl Distillation Apparatus', 52, 'Y', 4, 'PUPUK UREA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(28, 13, 'Kadar Air', 'SNI 2801 : 2010', 2000, 'Karl Fischer', 52, 'Y', 4, 'PUPUK UREA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(29, 13, 'Kadar Biuret', 'SNI 2801 : 2010', 2000, 'Spektrofotometer', 52, 'Y', 4, 'PUPUK UREA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(30, 13, 'Ukuran Butiran', 'SNI 2801 : 2010', 2000, 'Shieve Shaker', 52, 'Y', 4, 'PUPUK UREA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(31, 13, 'Ukuran Granular', 'SNI 2801 : 2010', 2000, 'Shieve Shaker', 52, 'Y', 4, 'PUPUK UREA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(32, 13, 'Nitrogen ', 'SNI 2803 : 2012', 2000, 'Kjeldahl Distillation Apparatus', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(33, 13, 'Fosfor total (P2O5)', 'SNI 2803 : 2012', 2000, 'Spektrofotometer', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(34, 13, 'Kalium (sebagai K2O)', 'SNI 2803 : 2012', 2000, 'AAS', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(35, 13, 'Kadar air', 'SNI 2803 : 2012', 2000, 'Karl Fischer', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(36, 13, 'Merkuri (Hg)', 'SNI 2803 : 2012', 2000, 'AAS', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(37, 13, 'Timbal (Pb)', 'SNI 2803 : 2012', 2000, 'AAS', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(38, 13, 'Kadmium (Cd)', 'SNI 2803 : 2012', 2000, 'AAS', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(39, 13, 'Arsenik (As)', 'SNI 2803 : 2012', 2000, 'AAS', 57, 'Y', 6, 'PUPUK NPK PADAT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(40, 13, 'Kadar Air', 'SNI 3556 : 2010', 2000, 'Oven', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(41, 13, 'Kadar NaCl', 'SNI 3556 : 2010', 2000, 'Buret', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(42, 13, 'Bagian Tak Larut Dalam Air', 'SNI 3556 : 2010', 2000, 'Oven', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(43, 13, 'Kadar Iodium (KIO3)', 'SNI 3556 : 2010', 2000, 'Buret', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(44, 13, 'Timbal (Pb)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(45, 13, 'Kadmium (Cd)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(46, 13, 'Arsenik (As)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(47, 13, 'Merkuri (Hg)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(48, 13, 'SiO2', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(49, 13, 'SO3', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(50, 13, 'Bagian Tak Larut', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(51, 13, 'Hilang Pijar', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(52, 13, 'Fe2O3', 'SNI 2049 : 2015', 2000, 'Neraca Analitis', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(53, 13, 'MgO', 'SNI 2049 : 2015', 2000, 'Neraca Analitis', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(54, 13, 'CaO', 'SNI 2049 : 2015', 2000, 'Buret', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(55, 13, 'Al2O3', 'SNI 2049 : 2015', 2000, 'Buret', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(56, 13, 'Kadar Air', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(57, 13, 'Kadar Abu', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(58, 13, 'Kealkalian Abu', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(59, 13, 'Protein', 'SNI 01-2891-1992', 2000, 'Kjeldahl Distillation Apparatus', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(60, 13, 'Lemak', 'SNI 01-2891-1992', 2000, 'Soxhlet', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(61, 13, 'Karbohidrat', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(62, 13, 'Serat Kasar', 'SNI 01-2891-1992', 2000, 'Fibertherm', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(63, 13, 'Bagian Tak Larut Dalam Air', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(64, 13, 'NaCl', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(65, 13, 'pH', 'SNI 01-2891-1992', 2000, 'pH Meter', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(66, 13, 'Bobot Jenis', 'SNI 01-2891-1992', 2000, 'Neraca Analitis', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(67, 13, 'Bau', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(68, 13, 'Rasa', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(69, 13, 'Warna', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(70, 13, 'Kadar Air', 'SNI 01-3542-2004', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(71, 13, 'Kadar Abu', 'SNI 01-3542-2004', 2000, 'Furnace', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(72, 13, 'Kealkalian Abu', 'SNI 01-3542-2004', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(73, 13, 'Sari Kopi', 'SNI 01-3542-2004', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(74, 13, 'Kafein', 'SNI 01-3542-2004', 2000, 'HPLC', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(75, 13, 'Timbal (Pb)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(76, 13, 'Tembaga (Cu)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(77, 13, 'Seng (Zn)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(78, 13, 'Timah (Sn)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(79, 13, 'Merkuri (Hg)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(80, 13, 'Arsenik (As)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(81, 13, 'Warna', 'SNI 06-2385-2006', 2000, '-', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(82, 13, 'Bobot Jenis', 'SNI 06-2385-2006', 2000, 'Neraca Analitis', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(83, 13, 'Indeks Bias', 'SNI 06-2385-2006', 2000, 'Refraktometer', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(84, 13, 'Kelarutan Dalam Alkohol', 'SNI 06-2385-2006', 2000, 'Tabung Nesler', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(85, 13, 'Bilangan Asam', 'SNI 06-2385-2006', 2000, 'Buret', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(86, 13, 'Bilangan Ester', 'SNI 06-2385-2006', 2000, 'Buret', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(87, 13, 'Patchouli Alcohol', 'GCMS', 2000, 'GCMS', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(88, 13, 'Besi (Fe)', 'SNI 06-2385-2006', 2000, 'AAS', 10, 'N', 10, 'MINYAK NILAM', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(89, 13, 'Warna', 'SNI 06-2388-2006', 2000, '-', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(90, 13, 'Bau', 'SNI 06-2388-2006', 2000, '-', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(91, 13, 'Bobot Jenis', 'SNI 06-2388-2006', 2000, 'Neraca Analitis', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(92, 13, 'Indeks Bias', 'SNI 06-2388-2006', 2000, 'Refraktometer', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(93, 13, 'Kelarutan Dalam Alkohol', 'SNI 06-2388-2006', 2000, 'Tabung Nesler', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(94, 13, 'Sisa Penguapan', 'SNI 06-2388-2006', 2000, 'Penangas Air', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(95, 13, 'Miristisin', 'GCMS', 2000, 'GCMS', 10, 'N', 11, 'MINYAK PALA', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(96, 14, 'Kuat Tekan (3, 7, 28 hari)', 'SNI 2049 : 2015', 2000, 'Compression Frame', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(97, 14, 'Kehalusan (Blaine)', 'SNI 2049 : 2015', 2000, 'Blaine Apparatus', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(98, 14, 'Konsistensi Normal', 'SNI 2049 : 2015', 2000, 'Mixer', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(99, 14, 'Waktu Pengikatan', 'SNI 2049 : 2015', 2000, 'Stopwatch', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(100, 14, 'Kekekalan Bentuk', 'SNI 2049 : 2015', 2000, 'Autoclave', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(101, 14, 'Pengikatan Semu', 'SNI 2049 : 2015', 2000, 'Stopwatch', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(102, 15, 'Angka Lempeng Total', 'SNI 3554 : 2015', 2000, 'Inkubator', 10, 'Y', 13, 'AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(103, 15, 'Coliform', 'SNI 3554 : 2015', 2000, 'Membran Filter', 10, 'Y', 13, 'AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(104, 15, 'Pseudomonas aeroginosa', 'SNI 3554 : 2015', 2000, 'Membran Filter', 10, 'Y', 13, 'AMDK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(105, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 14, 'AIR LIMBAH DOMESTIK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(106, 15, 'Total Coliform', 'Standar Method 9221, 2017', 2000, 'Inkubator', 10, 'N', 15, 'AIR LIMBAH', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(107, 15, 'Fecal Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 16, 'AIR PERMUKAAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(108, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 16, 'AIR PERMUKAAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(109, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 17, 'AIR LAUT', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(110, 15, 'E Coli', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 18, 'AIR BERSIH', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(111, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 18, 'AIR BERSIH', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(112, 15, 'Kapang', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(113, 15, 'Khamir', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(114, 15, 'Angka Lempeng Total', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(115, 15, 'Salmonella', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(116, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(117, 15, 'E Coli', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(118, 15, 'Angka Lempeng Total', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 20, 'KOPI BUBUK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(119, 15, 'Kapang', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 20, 'KOPI BUBUK', 2500000, '', '', NULL, '2019-11-28 13:14:13', NULL, NULL, NULL),
(120, 1, 'a', 'a', 450000, 'a', 10, 'Y', 3, 'SNI AMDK', 5000000, 'kg', 'a', '2019-12-09 16:18:25', '2019-12-09 09:18:25', '2019-12-09 16:19:12', 49, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `_pass` text COLLATE utf8mb4_unicode_ci,
  `status` int(11) DEFAULT '0',
  `level` int(11) DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `akses` enum('admin','adminsatker','pengguna','analis','cs','pjt','koorlab','kepalabalai','bendahara') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pengguna',
  `activation_code` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `_pass`, `status`, `level`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `akses`, `activation_code`) VALUES
(1, 'Admin', 'admin', 'charly@torche.co.id', NULL, '$2y$10$mj8UYFugUm14stobpE8Kwe3.RrhZsBOPkyjjMtro7M2x1BTpvkL.m', 'eyJpdiI6InU5UzFDTTd6b2hFaTZXc1hcL2NPUmhRPT0iLCJ2YWx1ZSI6Ik9qXC9BVHdqc3hneUJDdzZSMHRPNFl3PT0iLCJtYWMiOiJiZTlkNzk3NGU1MzY5MmY1MmU3MDgzMmMxYWI1MTQxMjNmY2Q3ZTVmYzFkZWM5NWJhN2M0NWMwNzU5YTllY2FkIn0=', 1, 1, NULL, '2019-10-02 00:24:55', '2019-10-02 00:24:55', '2020-01-05 16:05:35', 'admin', ''),
(3, 'pjtaceh', 'pjtaceh', 'pjt@gmail.com', NULL, '$2y$10$u/zuPFuP9qdGsrr33q7jGuj73EwNXU9mFqD0qCCbXrn3Y2hwSCzY6', 'eyJpdiI6ImdWUHlpQWRMV29JTzNqWVZHQ3VURUE9PSIsInZhbHVlIjoibGFZYnFJMUNnRlpHN1pLQXlCZnJxZz09IiwibWFjIjoiMTY2NjlhYmIwZGNmNTg1YzllMTg5MTdkN2RkNWU0NzdjMjk2N2NiYWViNDJjZmZkN2UxYjMzNDkxZGRiZDg0YSJ9', 1, 29, NULL, '2019-10-01 21:00:00', NULL, NULL, 'pjt', ''),
(6, 'CS Aceh', 'cs_aceh', 'cs001@bppi.go.id', NULL, '$2y$10$TtgF7Hih.8DazzU1zScjjO58pwbMUR88dCfQ3FFJK36bRslzpAJ56', 'eyJpdiI6IjdLUmx6blVoWVRFOVFTRkxJelwvNkxBPT0iLCJ2YWx1ZSI6ImNEQjk2RkVDT0NpRUJ1bWZIVGsrNHc9PSIsIm1hYyI6IjY3MjEwMWVjYzQ4NmM5ZDNiYTcwNTQ0M2ViN2E1MDc4OWU2Njg5ZjM0NzhlMmVhMmE2OTYzN2FlNzY4OWEyZWUifQ==', 1, 25, NULL, '2019-10-21 04:47:32', NULL, NULL, 'cs', ''),
(7, 'kasie', 'kasie001', 'kasie001@bppi.go.id', NULL, '$2y$10$rs1w.8Gzv5jM4HMzbgInA.l087eWyofG0cWHxWECESIg5wGoI80gS', 'eyJpdiI6InZNT3NzVWl4MFZpRkorbjJpNzlFdkE9PSIsInZhbHVlIjoibk9sZEdrNUszT29neG82OXNJQWZ5Zz09IiwibWFjIjoiYzk2NWUyYzc4ZGVlMWJiZWRmZmU4OWQzNjBlNmQxNWNlMTY1ODRiMTU1NjY1MmVkZjVjOWVhMzVmOGU2ZDQ2NCJ9', 1, 10, NULL, '2019-10-21 04:48:12', NULL, NULL, 'pengguna', ''),
(8, 'Manajer Teknis  Aceh 01', 'mantekaceh01', 'mantek001@bppi.go.id', NULL, '$2y$10$IKB7vOekpsKI7CeiZkmm5eyXd1285s9f2jN6YImnMT/VvptGXbcfS', 'eyJpdiI6Ik5mem1KSmhGM00wMkJ1RmdUUk1kSkE9PSIsInZhbHVlIjoiYUhlb3IwTmdXMjdSTVdqZDk3c1BXQT09IiwibWFjIjoiNDVhNDNjNmZlODk4MDg4OTYyYjQ4Nzc2YWFjMjBkZDg2ZGE0MjdjNWU3NDk3MDg1ZmY1NDBjNmU2MTZmZDBhOSJ9', 1, 11, NULL, '2019-10-21 04:49:16', NULL, NULL, 'admin', ''),
(9, 'Koordinator Lab 01 ACEH', 'korlabaceh01', 'korlab001@bppi.go.id', NULL, '$2y$10$axxmSlT5Sas6SQYN.9da4.hy9iY2FJVArXqslpQzKYFDyU/36qxVG', 'eyJpdiI6InNhY3NSQ3pLZU5QZmFhZHZjT0hOSEE9PSIsInZhbHVlIjoicnlSUFNyM3lNWDk4eFp2ckc0a2JqUT09IiwibWFjIjoiYTk4NDQyNmMyMjRkYzdhYTU3ZTUyZTVhZDVlMzVmMDc3YmY1Y2VkZjc3ODYxYTZiOTg0NDUyNWZhMzdlZDgwMCJ9', 1, 12, NULL, '2019-10-21 04:49:59', NULL, NULL, 'koorlab', ''),
(10, 'analislabaceh01', 'analislabaceh01', 'analislabaceh@bppi.go.id', NULL, '$2y$10$E8xKXeRenQk6DpjgxHQah.m4JW4yIJEQOd/pzOdXRMz8OMPioXWvq', 'eyJpdiI6Inc1YjNTZWE4b3hoRllQdXhTQ1MwR1E9PSIsInZhbHVlIjoiYjh6K3VicFh3cWt2Wk9KMWxlQW5yUT09IiwibWFjIjoiNWQ3ZTFlYTFkNjY0YTlmMDAzYjRkYzYzNDE4YzQ5NjA5NTQxZDJlNjc5OGM4ZWJiYzhkZmM1MTM4OGYxYmQ2MiJ9', 1, 13, NULL, '2019-10-21 04:50:58', NULL, NULL, 'analis', ''),
(11, 'analislabaceh02', 'analislabaceh02', 'analistlab002@bppi.go.id', NULL, '$2y$10$63exvAqHI5wtoFto6rqVmurFxK9aUnzuq54uFoh8aWXRnFT/aE.rm', 'eyJpdiI6IjZlWVR3UjFrMUhHeExiaWxmXC93anhBPT0iLCJ2YWx1ZSI6InZxYUtVMFBCOFhaYStJVE1lYTBiXC9BPT0iLCJtYWMiOiJlYmRlYjFjNDBiNjc3MjkxZGJmNTA2MjVjNDM1M2RkMmI2ZmU1Zjk4Zjk0ZjUxYjNjZDFhNmFkYzUwYzJjYWZkIn0=', 1, 13, NULL, '2019-10-21 04:51:49', NULL, NULL, 'analis', ''),
(21, 'Admin Baristand Industri Aceh', 'admin_aceh', 'admin_aceh@email.com', NULL, '$2y$10$gt8BreyoGOREUjtNXV.mjuL2Nbym5mEcSBvTDgJcBLz74yUukbLjq', 'eyJpdiI6Iks2cnkzejJubEJ3eUY0TTJhOU5Mdnc9PSIsInZhbHVlIjoiTCtUb2FrajN2UGhaOVpqcVFnK2RpZz09IiwibWFjIjoiNzMxNGM0Y2FjOTViYjVlNzlkMzgxNmZjODNkZjM0NWY2MzgyNTM4NzRkZDkxNDZmNThmMGU3ZjQ4NGZlODJiYyJ9', 1, 23, NULL, '2019-11-12 11:19:32', NULL, NULL, 'adminsatker', ''),
(34, 'Sarwo', 'sarwo.jowo@gmail.com', 'sarwo.jowo@gmail.com', NULL, '$2y$10$R1AbbUg2geTRqxgpTgHUBO3QNqYlcBNS9KgyqRX8hJCRiCTa2IYMq', 'eyJpdiI6IndHWVwveUpQd1V6QktKTUhVWFwvUGJQUT09IiwidmFsdWUiOiI2Z2sxU1UyTzFQMmh3Y2Yrd1dnM2dnPT0iLCJtYWMiOiIxYzVjYTgyOWZiODI5NzM0NmY5NTE3MjE5MTU4ODMxNzFiYTdiOTU1ODZmZDJiMjg0NjAyYjY5NmVjN2VlMzg0In0=', 1, 16, NULL, '2019-12-05 02:21:10', '2019-12-05 02:21:10', NULL, 'pengguna', ''),
(36, 'Torche Indonesia', 'care@torche.co.id', 'care@torche.co.id', NULL, '$2y$10$OC2IM3.Q08U4MIfpMcEadusdhzqnvFwurluX5qsQprlSwmFsoGZZm', 'eyJpdiI6ImtOM2l6ditQOWRiR29Pd3hWSHVMNEE9PSIsInZhbHVlIjoiUFRXS05pRW5sMU1lOUlxXC9TOGpFWUE9PSIsIm1hYyI6ImFhZTllYzllNTUwNTQ3NzA5YzcwNmM2MzNlYWRmN2YzMmE5ZmVkYWEyNDVmOTRkYmFmNmVjNjdhM2NhZWZjZDgifQ==', 1, 16, NULL, '2019-12-06 04:00:04', '2019-12-06 04:00:04', NULL, 'pengguna', ''),
(37, 'Tia Wildanun Hakim', 'tia@torche.co.id', 'tia@torche.co.id', NULL, '$2y$10$nlnG56pHEEEkS5jtXbeyMuZoSm5V/0Gt7PlRZ0GG6lW3d1gfMGIye', 'eyJpdiI6IlZJRFVsZnZGVEN4SHFDaDNPNEpobUE9PSIsInZhbHVlIjoiSnFVQWpsSllMeGtjcDZVSm80YjF5UT09IiwibWFjIjoiZmE2YWVhNDNmZmZlZDhjYzIyZDNjNWRjYTczMGIxNzI3NjRhZTc0YmZhNTk2MGMyMjRmZmMxMzZhOWI2YzFiZiJ9', 1, 16, NULL, '2019-12-06 15:40:16', '2019-12-06 15:40:16', NULL, 'pengguna', ''),
(38, 'Agung D', 'agung.rb@gmail.com', 'agung.rb@gmail.com', NULL, '$2y$10$CCgj7sHQkklozq72Uvl24.c7zR9dpvMwA7waeVayptYS86g53IIB6', 'eyJpdiI6ImxHK0dzV3NJTE10MDlmM25zVEFnR0E9PSIsInZhbHVlIjoiUWh5M0o4YUU2dWdCOFwvN2NWdzVcL3lRPT0iLCJtYWMiOiJjM2JkOTE2N2FjMDJjNWUyOWUyOTU3OTY4NDI1NWE4MTk4YWJiMzVmYWNjMDIxMTNlNDY3NWY1NzgyYjA5MWI0In0=', 1, 16, NULL, '2019-12-06 15:43:23', '2019-12-06 15:43:23', NULL, 'pengguna', ''),
(39, 'Tester', 'tes@gmail.com', 'tes@gmail.com', NULL, '$2y$10$AMtL8Jw3TVrKtIs/3q743OiQ/UNuWhCJegSTAMpU7gumWw0o2kfrG', 'eyJpdiI6InFNbUVBaUZ0UFR2T0RjcW96SFExK2c9PSIsInZhbHVlIjoibWF3YWJJU2xDMGtsZWZBVzFcL2Z1TXc9PSIsIm1hYyI6ImQ1YWM5MjA2Y2EzMDVjMjA4MWNmNzVhZDRlMmJiYTcyNzM3YzdmNWZmZTM4YTNhM2MwZjMzNjZiNjRkNzI4ZDUifQ==', 0, 16, NULL, '2019-12-06 18:19:37', '2019-12-06 18:19:37', '2019-12-10 09:07:32', 'pengguna', ''),
(40, 'CV Torche', 'contoh@torche.co.id', 'contoh@torche.co.id', NULL, '$2y$10$n/20Qq0fuOK4U.rqujAdD.QUb9RcATJ/zWBG325WDSGvbqjA8f0B.', 'eyJpdiI6IkE1M2tGXC85ZzdRbUlRZGdPVXdyRFZBPT0iLCJ2YWx1ZSI6Ik0xVmROMmNKTUVzemt0R1FmS1ZDY1E9PSIsIm1hYyI6IjQxNWRmZmJjYjljZGQxY2E3MGVjZGZhOTQ5MmJmODNlOGZkNzQ3ZTIxNWVlMjEwOWM1NzFlODI3MWYzZDQxMzYifQ==', 0, 16, NULL, '2019-12-06 18:26:02', '2019-12-06 18:26:02', '2019-12-10 09:07:45', 'pengguna', ''),
(41, 'mahasiswa', 'mhs@gmail.com', 'mhs@gmail.com', NULL, '$2y$10$GbNsIzhdt1a9MdZvM3seeOzJNJpYziGT/geJgU7ffkKrwoLngwM8C', 'eyJpdiI6IjNrdW8rbjZVMEVlVFdtV3RIVkpKMFE9PSIsInZhbHVlIjoicGRpK0k2RDlDZTNidkFHM3JGQjQxdz09IiwibWFjIjoiMjgwMjAxZDMzMjIwMzc5NmRjMGMwZDFhNWYzNWRmZTcxNWI0OWRlMTE2ZGMwZjcyMWRmY2UwZWM1ODNlYTQ3MSJ9', 0, 16, NULL, '2019-12-06 18:32:11', '2019-12-06 18:32:11', '2019-12-10 09:07:52', 'pengguna', ''),
(45, 'kasie Manado', 'mantek01mdn', 'kasiemdn@gmail.com', NULL, '$2y$10$ofqqXz8DKR7J1Wwqw5N.Y.pdArKKsSbhehDgAS5XgLuFr21YM30ha', 'eyJpdiI6IlVDekEyTWxOQWV1eW52ejVKRTVtVFE9PSIsInZhbHVlIjoiY0loa21lN0VKQzhrN3hZNCtxemhXZz09IiwibWFjIjoiMTE3ZDUyNzgwMWE2OWMzN2IyYzllZDM1OWM5ZWY2NzMxYjg3MTBkMDVjYjk1NTE1YjI2ODRjOTc4Zjk5ZjA1YSJ9', 1, 32, NULL, '2019-12-09 00:15:58', NULL, NULL, '', ''),
(47, 'Korlab 01 Manado', 'korlab01mdn', 'korlab01mdn@gmail.com', NULL, '$2y$10$k560Ii4R4TPc71O2YgT.I..zdJUJ.r6A5kiJtUjwSGvrH.Xq7OQzi', 'eyJpdiI6IlZWM3hiZisrQkRSTGVvNGlacE9xTnc9PSIsInZhbHVlIjoieTFoYnVZMjcrZ1NFXC9haUJDYVMrUmc9PSIsIm1hYyI6Ijc4YjFiMzYzMjljOGY5MjkwYWQyNzM1ODZlYmRkYWJkMTVjYWNlMzNjNzY0MTM2NTA3MzdiN2JkZmM5OGM4YTYifQ==', 1, 33, NULL, '2019-12-09 00:17:32', NULL, NULL, 'koorlab', ''),
(49, 'analislab02 Manado', 'analislab02mdn', 'analislab01mdn@gmail.com', NULL, '$2y$10$gBlbEK95xWedMbZIYZ4.uOgBpQ5GprniWgPcWcrVijAIryzRlXVqS', 'eyJpdiI6IkRUNkx1SlVoT1pXTTM5cnlQamdTT0E9PSIsInZhbHVlIjoiVmNBNWo2SnFsZGs2dHZIZDVPdDdMQT09IiwibWFjIjoiMzNiYWFhYWUyNzlmMjE3NjBhODY2ZmNmNzg1ZmQyMTRmYTVkMjBjOWJiNzJiNGQzODhlMmNhYmU5MjY4NGZiMSJ9', 1, 35, NULL, '2019-12-09 02:59:35', NULL, NULL, 'analis', ''),
(50, 'cs_manado', 'cs_manado', 'cs_manado@gmail.com', NULL, '$2y$10$uKOJGNDaHxyWiEM5YxzhfeX9B5ffARktk9RjxbQyM.z5AD13CDaze', 'eyJpdiI6IlVGV3gzR3VlR2xlbVJOZXJYelBselE9PSIsInZhbHVlIjoiYTFVNCs1VHkzM1l2Q1wvaTh0NjVvTkE9PSIsIm1hYyI6ImIzYWRmOTBlN2JkZDU4OGEyNDJiYTM5Y2IyYmU5NjM0MmExYTBmOWQ0OGNiN2M5YTY4MjMyNGMzZWVkMDUzNWQifQ==', 1, 30, NULL, '2019-12-09 03:39:29', NULL, NULL, 'cs', ''),
(52, 'analislab01 Mando', 'analislab01mdn', 'analislab01mdn22@gamil.com', NULL, '$2y$10$4w/VdivbjHQNrgxEObMxW.r2d.sWmF6DFIKi3Gn99zYXW1KJRgoWu', 'eyJpdiI6IlwvNlNmYmE4V2tJWDk4MFlDOGdZeEtBPT0iLCJ2YWx1ZSI6InhmelwvbzNGRHJvSjJcL1ZFeUw1bkRqdz09IiwibWFjIjoiY2ViNmIxNzFkNzViMDU4N2YzNmY5MzliNWYyMGFlMDE0NzMwZGI2MWUyZTA4OWFhMWU4NmFjZjZlNGRiZTM3NSJ9', 1, 35, NULL, '2019-12-09 04:00:32', NULL, NULL, 'analis', ''),
(54, 'bendahara_manado@gamil.com', 'bendahara_manado', 'bendahara_manado@gamil.com', NULL, '$2y$10$i.phCe4UYt2WjKCqwp9rg.ZaS6Xp19IAhaZdGa/tQQE6J8BB3JKCu', 'eyJpdiI6IlQ5WHJQeWdkZ2Q2dnJ5RmhnSmxQNlE9PSIsInZhbHVlIjoiXC9GWVQ4WWhkbW9wbmcyTXdJdklpY3c9PSIsIm1hYyI6ImJmZjRmMTEwOTM1ODhmYjhhOTI5MTIzYmI3MWM2ZmRmNWIyYWM3YmFhYTFlZDQ3OWYwMmRkMDM3ZTI1NDc4NDkifQ==', 1, 37, NULL, '2019-12-09 04:45:46', NULL, NULL, 'bendahara', ''),
(55, 'Mantek Ambon', 'mantek01amb', 'ambon@bppi.id', NULL, '$2y$10$rKuie9Lez1/UpRAJmsg0ye5rMZxiDB6M2rOVfW5xwohayfrIqZxxO', 'eyJpdiI6Iml6VTFtSDBnVGprQWppYXUzaVQrc3c9PSIsInZhbHVlIjoiMDNoa0VTSzdDS0dNQXVNYXB6THVhUT09IiwibWFjIjoiMWUxZDljNjYyYmRkOGFiODg0NDhmMGUyMWVlZDMyODViN2E4OWM3MDZiNjZlYmZlZjY3MmRlNzg4MmJlYmI1OSJ9', 1, 43, NULL, '2019-12-10 01:56:51', NULL, '2020-01-08 11:43:48', 'koorlab', ''),
(56, 'Korlab Ambon', 'korlab01amb', 'korlab@bppi.id', NULL, '$2y$10$NEtdYC03CTOpjorohjWKTuaS0Y/Rj31l6WLWicDQXXSIsxbA27C5O', 'eyJpdiI6IkxIS2JhRThmY3NJb2NEcjFMcVZjVGc9PSIsInZhbHVlIjoiNEZBbE1KZnNGc3QwV1wvUEE5eTB5Q0E9PSIsIm1hYyI6IjE4M2ZhNWFjYjMxZTM5MWIwZDQ5MjdkMmU1NjVjODAwODVlNWE4ZTNkZTdlMTlhMzMwYzlmNDgwYmE4NWQzZDQifQ==', 1, 41, NULL, '2019-12-10 01:58:10', NULL, '2020-01-08 11:43:28', 'koorlab', ''),
(57, 'analis Ambon', 'analislab01amb', 'analis@bppi.id', NULL, '$2y$10$rSuDjJyxte5OT92PIiDCjuFT67Rh8rYTD3TEbG5Xa3ov1xCNvkBa.', 'eyJpdiI6IngzN05lOGhhNzRHcUtkVFlxcnlDWnc9PSIsInZhbHVlIjoiejhES2FVb2FTODYwMll1XC8xQnlEZnc9PSIsIm1hYyI6ImFlYWQ1NjI1ZGQxZDZjZTM5ODI3NzEwMGZjYTI2NzlmZDY0ZTU0OGQxMzNlODYzZTVkM2NmMjg2OWViNTkxY2UifQ==', 1, 42, NULL, '2019-12-10 01:59:24', NULL, '2020-01-08 11:43:03', 'analis', ''),
(58, 'cs Ambon', 'cs_ambon', 'cs@bppi.id', NULL, '$2y$10$VWTbvz85lp1P3fR2Xyd5IO9/xPtoHtT7O9aJ7FqUGeDyLrNNVrpjm', 'eyJpdiI6Im11bHFvN2ZleXdSSkxiWDFhN0Nua0E9PSIsInZhbHVlIjoicVNiVFVJNkpUQXdUSVo0akxkZ3puZz09IiwibWFjIjoiYmI2YTIyNzViNzFkOWEzYTg2ZTIwODQ0ZjNjNjQ5YTEyZGEwNTdkMTY5MTMwNjM4MmJkZTViZWUzZWJlMTNjNSJ9', 1, 39, NULL, '2019-12-10 02:00:38', NULL, '2020-01-09 09:59:16', 'cs', ''),
(59, 'analis 02 Ambon', 'analislab02amb', 'analis02@bppi.id', NULL, '$2y$10$P1nlBHM2SXVvoxzjHxsFd.9zh7HsaoLV2Z.CSuLYUX6JjSUjWyCr.', 'eyJpdiI6Imlua3RsZVZ3MVV2MUN2cVdPdWc3K1E9PSIsInZhbHVlIjoibGdRNFBZWTZ0bnM4aWNqK3Zob0oyQT09IiwibWFjIjoiZGU5NjdiNDViMzE4MzhiYjU5MDcxZTAyYTQzMTgzOTBjMGZiZDk5M2IzMzUzY2Q0NDQ2MGU1ZmYxN2I3ZDQzMiJ9', 1, 42, NULL, '2019-12-10 02:02:19', NULL, '2020-01-08 11:42:46', 'analis', ''),
(60, 'Bendahara Ambon', 'bendahara_ambon', 'bendahara@bppi.id', NULL, '$2y$10$nvUgj70Gx62VbGkYJyTvreMNK86byj9/LXyeDtoEiYSSEY3f9V1qa', 'eyJpdiI6Ijc0RlFqbkRwU3Z2NHdubHh2TE11QlE9PSIsInZhbHVlIjoiQjZUOFZGWHFkXC9wM0k1bytGOTY4blE9PSIsIm1hYyI6Ijg1YmFhYWM4NjQxMTU2ODczY2RkYmIyYTBlZjVhYmFjNjE2MThiNzc5NmMyNzMzYjU3YzE2NWM3ZjEwMDI0OTcifQ==', 1, 40, NULL, '2019-12-10 02:03:27', NULL, '2020-01-08 11:41:59', 'bendahara', ''),
(61, 'bendaharaaceh01', 'bendaharaaceh01', 'bendaharaaceh01@gmail.com', NULL, '$2y$10$Q00iL5DFtpmCTjGdQILFve/DERlPNkf5GtR/L6pWLvdk2pB17B0qO', 'eyJpdiI6Iks5Nkd1b1pBbXREbTJ3SHczczh2QXc9PSIsInZhbHVlIjoiZzQwWVdNQ0ExT2c4K1wvOEZVOXdrNHc9PSIsIm1hYyI6IjQzNzU0NDRlY2EyOTAxMTA4NTA5MmI0YWNiYjcwNDM5M2JiMTlmOTVkZGY2ZjA4MTE0NmUwMjcxODJjMzBmY2YifQ==', 1, 15, NULL, '2019-12-10 06:25:58', NULL, NULL, 'bendahara', ''),
(62, 'Rezsa', 'willdanoen@gmail.com', 'willdanoen@gmail.com', NULL, '$2y$10$jHt2gMm9Anw7buZnCCkdGOSpx9X2RM6kDuWlr.hFHniHoomThoZfa', 'eyJpdiI6IkhBN0UyeHdLeWVpZGhZZVp0amRYS1E9PSIsInZhbHVlIjoiczdwbTZldDFMa0ZlQjE3WFhPUHMwZz09IiwibWFjIjoiZGJlNzBiYTk1NTc3MjhhZmNjOGE5MTM3YWU0YTI3ZTNkOWUxYWJiMzBhNTllZGU4ZTlkMmRjMGI0ZmJhZjRmOSJ9', 0, 16, NULL, '2019-12-10 11:53:15', '2019-12-10 11:53:15', '2019-12-10 09:08:06', 'pengguna', ''),
(63, 'Uji', 'test@gmail.com', 'test@gmail.com', NULL, '$2y$10$mD3o9zUxL3u5HAZYYQ8dhOCd.j4TF0JLiR/La3qGdUzPI3RJWxq3W', 'eyJpdiI6InExOXFTNkxaYVlNYWM0VHRIRUQwQmc9PSIsInZhbHVlIjoiZ1V0TFVoSDV0WStic3RyTVk3bmFUdz09IiwibWFjIjoiMDNiMzZlZTkyZGQ5MDI3YWZhM2ViNzAwMDIxMGJiNDdmN2RmYmRjNWE1NGQzNGRmNjMzYTUzMzY2ZWQ5ZDEzMyJ9', 0, 16, NULL, '2019-12-10 12:23:51', '2019-12-10 12:23:51', '2019-12-10 09:08:18', 'pengguna', ''),
(64, 'Tester', 'uji@yahoo.com', 'uji@yahoo.com', NULL, '$2y$10$/6sO3Qz8ONHZwIwOafxXy.eGEvy1/DTIohwAVJXbVBSY2npkuAFy6', 'eyJpdiI6IjhXalRZNU5nV1wvV0VmcHRTWTlMWjZBPT0iLCJ2YWx1ZSI6IkZTcWhpd3RiXC96NFp0aFlHYzFEeDlnPT0iLCJtYWMiOiIxOTcwN2RhZDgwY2ViYTlhNGVkMTYzNTY5ZjhjZTM5ODFjNjVmMzllMDcyNDNhMDc0MGQ4Y2I1ZmRmNmM2ZTNkIn0=', 0, 16, NULL, '2019-12-10 12:25:22', '2019-12-10 12:25:22', '2019-12-10 09:08:30', 'pengguna', ''),
(65, 'TORCHE IND', 'ujilagi@gmail.com', 'ujilagi@gmail.com', NULL, '$2y$10$ozX.VzVd9bm.6huJuZGidemFlG1EvRuTl1YzdS/JT2onWz6fxzOL6', 'eyJpdiI6ImlTcTkzNklmcVJIZGhzaHZLV1R6aWc9PSIsInZhbHVlIjoiWno4ZGdwQ0pPMzBWMzBiSHFJN2pUQT09IiwibWFjIjoiOTJlOTY0N2U5Y2Y4ODBhZDQ2NDdiNmQwOTkzNGE0NGY0ZjE2ZjMzNTM0YmVlNDlmNzAxMWVmNTRjNzY2YTQ2YiJ9', 0, 16, NULL, '2019-12-10 12:33:42', '2019-12-10 12:33:42', '2019-12-10 09:08:45', 'pengguna', ''),
(66, 'vasvasa', 'ujiuji@gmail.com', 'ujiuji@gmail.com', NULL, '$2y$10$gYlu0wbIMP6hGc19fkpktu60QUdjpFwLhTvI6wpISEsPFNANdcWSy', 'eyJpdiI6Ik9ucUpIckgzTnMyamd5N0VUejE4QVE9PSIsInZhbHVlIjoiSXgxaWZLWGZGb3BzVHo0QndKXC9rXC9nPT0iLCJtYWMiOiIyNzhkMzI3Y2NlYmU2NjYyMDE1NGRkMWU4M2MyZTViNTgxMGZiOTQ2ZjQ2NjNlMjFiNDBiYmQyNjIyNWU4MzY1In0=', 0, 16, NULL, '2019-12-10 12:39:08', '2019-12-10 12:39:08', '2019-12-10 09:08:57', 'pengguna', ''),
(67, 'hamid arifin', 'charly.nm@outlook.com', 'charly.nm@outlook.com', NULL, '$2y$10$zgjlEhGFXTciPqt6qkR.oe5ALYtHqLCJPEhLwJVD7YOGkbL.0/kJG', 'eyJpdiI6InFzYk9NdVJsRksxNzk2RkxRY2Jod3c9PSIsInZhbHVlIjoicHQ4NG5LTjVYVzBPVWJnd29RQ3JPUT09IiwibWFjIjoiOTMyNzVlNWM0YjZjNTYwZWU5NWRjMDFhYzYyMTA4NTlmNmJkMjc4ZjJjN2U0NWM0YTQ1MWNjMTMzMDE0NTA2MiJ9', 1, 16, NULL, '2019-12-10 13:20:09', '2019-12-10 13:20:09', NULL, 'pengguna', ''),
(68, 'Ahmad S', 'maxima.performa@gmail.com', 'maxima.performa@gmail.com', NULL, '$2y$10$s6RnqWYfvZCep3TtKjyIW.6nWMF12tVnBILOMbubS2olEkm9O1PGq', 'eyJpdiI6IkluMTlndlkrRDZXblErd2lUOHlaU3c9PSIsInZhbHVlIjoidk1cL2dJMGo2N0pCVXpBcUF6UDkydFE9PSIsIm1hYyI6IjQ1NmQ1ZmU1NGYzYjNiZTYxYjBkOThmZmEwNzA5NTMwNjIzOGY3ZDNhMDU2Y2M5YTMxYWUyYmEzZGRhYmNhNTkifQ==', 1, 16, NULL, '2019-12-10 13:40:30', '2019-12-10 13:40:30', NULL, 'pengguna', ''),
(69, 'dewi juliana', 'jkifli7@gmail.com', 'jkifli7@gmail.com', NULL, '$2y$10$R0SeK/RMD1ZmmglJpmbVsOuAKJJ152WZEcjXRCY29dGfIHEAaHBMC', 'eyJpdiI6ImNXdm93XC9DTjI2SlhDQjZPRnhmeE93PT0iLCJ2YWx1ZSI6IjdXb0gxQ1Nkc1VlNDFUZ0VOMnlvbkE9PSIsIm1hYyI6IjVmNDAxY2RlODk0ZWUxNDEwZDU1MTZlMThiOWFkMGViMTFiMmM5NzBkMzdmZjNlMDE1ZDM5NzI1MzRmZWY2MGUifQ==', 1, 16, NULL, '2019-12-10 14:14:01', '2019-12-10 14:14:01', NULL, 'pengguna', ''),
(70, 'CV DJK TECH', 'arief.setiawan93@gmail.com', 'arief.setiawan93@gmail.com', NULL, '$2y$10$p9cCCXkxcXG3VtXp4YskU.dGceXCCa6HnsmiMUXugyvL0gs83V2MC', 'eyJpdiI6IkQxT0VzRGN6RmFOaUY1UzNoOUdNQ0E9PSIsInZhbHVlIjoiSGhyVFVVelZrQ0hJcWdcLzU3ZTFScGc9PSIsIm1hYyI6IjAxYTIzOWY3MDVlZTZjNjU2NGE3ZjUzZGJjMjk3ZDJiY2Y1NTcwNmZhNGFhMTNhMzMxNjhkNzhkYzMzYTRiMmMifQ==', 1, 16, NULL, '2019-12-10 14:17:32', '2019-12-10 14:17:32', NULL, 'pengguna', ''),
(71, 'Iren Sunhaganta Sitepu', 'irenstp@gmail.com', 'irenstp@gmail.com', NULL, '$2y$10$nSoUTMqBbNyrJ.t1KKGdzenwxp7w.u.hQqto0dIRsETePdG9DWf1W', 'eyJpdiI6ImNJU3pxb2RjUmJQM3JWczdwZnA5NlE9PSIsInZhbHVlIjoiSVpGcEJXNUN1ZXAzS2piWEJ4WEdNZz09IiwibWFjIjoiNWRjOGYwNzc0YmY5NzUzYTQ4M2I2NjE0MTJmYWQ2MTg3NjZjZTIyZmM0ZWEyNTAwZDgzMWNiM2Q0NzQyYmRmMyJ9', 1, 16, NULL, '2019-12-10 14:20:01', '2019-12-10 14:20:01', NULL, 'pengguna', ''),
(72, 'Brian Wahyu', 'dark77seven@gmail.com', 'dark77seven@gmail.com', NULL, '$2y$10$U2RaZbXqsw5GxDgzaHNF5urMHZ.D.m2exP.oFPoqZ4mHzXQR8FjuC', 'eyJpdiI6IjczSjZDRkl3cTJSQmlOdHNvXC85NWNBPT0iLCJ2YWx1ZSI6Im9vNjRNWVVTbmtcL0NiV0Z3MFJCUUNnPT0iLCJtYWMiOiIwM2M5N2Y0ZDBhMTE5MmM1NjNhYzhlYmVlYmY5MzgzNmI4OGUzMWFkODA3ZTkyZmMyODM3ZDkwNjY2YmNlMTMyIn0=', 1, 16, NULL, '2019-12-10 14:24:43', '2019-12-10 14:24:43', NULL, 'pengguna', ''),
(73, 'Dwi Rahmi', 'uhuy@gmail.com', 'uhuy@gmail.com', NULL, '$2y$10$uSdNgdDKbzp60h/GYvOPDeL6YpT3QeIl5hpJDRRCKoiGLJpyx2vzy', 'eyJpdiI6IlpRanZ2WWNWaTZUM0k0M2Q1NFhVWHc9PSIsInZhbHVlIjoiblRWb3FVYTVYemY1VkQ4SVlhVzY0QT09IiwibWFjIjoiOTI1ZDE0ZjE4NTFhNDA5YjE2ZWNhZjAzZTc5MDIyMjU1ZTdhOTMxMWFhODdlNzIyMDZkNjVkNTc4NzAyNjY2MCJ9', 1, 16, NULL, '2019-12-10 14:25:47', '2019-12-10 14:25:47', NULL, 'pengguna', ''),
(74, 'Yanto Karaseran', 'yanto.karaseran@gmail.com', 'yanto.karaseran@gmail.com', NULL, '$2y$10$jcMNiM8n5.yjacJ2F1MSQ.ihMZ/d.z1P2WWHbgX08up/U2QJU09vO', 'eyJpdiI6IkhrMmppcCtiMzAxSGRsYTA5aEtkNUE9PSIsInZhbHVlIjoidzJXRmh6a0cyZFUyb1RpcnE4WEZcL2c9PSIsIm1hYyI6ImI0NmRhOGNmZmE5OTk0Mjg2NjM0ODEzZDllYzM4N2EzYWFmNDZjYjZlNmExYmFkMmRlZTRhNTI4NDgyNGQ4YTIifQ==', 1, 16, NULL, '2019-12-10 14:27:47', '2019-12-10 14:27:47', NULL, 'pengguna', ''),
(75, 'Holong M. Situmorang', 'holongm.situmorang@gmail.com', 'holongm.situmorang@gmail.com', NULL, '$2y$10$HhK99eBZJM40NXXvfsOdz.HL3YLNa8W/dSLNmD99oCBam8pprAkXW', 'eyJpdiI6Ik16SGhHaHVYS2tiQ01vYUpseUlROWc9PSIsInZhbHVlIjoiMVJPa2pDZXdUQm9jWEQ0RmwyRjNEQT09IiwibWFjIjoiY2RjYTFjMmI1OGQyYmVjZTEwY2E1MDBmMWYzYzU4YmY1N2I3ZWRkNmMxMjBhYWNjNjI5YTc3MDAzOTZmYjM5ZiJ9', 1, 16, NULL, '2019-12-10 14:28:37', '2019-12-10 14:28:37', NULL, 'pengguna', ''),
(76, 'Diky Subhanuddin', 'dikys_bgr@yahoo.com', 'dikys_bgr@yahoo.com', NULL, '$2y$10$kApc/UDvOf9Snv10CtIRSOR0v4gGKmfrPKiiSN91sle8FAGTLYof2', 'eyJpdiI6IlJVamhzVFEwbkJoWGpEelhsVThcL1BnPT0iLCJ2YWx1ZSI6IjNsMzRla3QyM1lxOHQ5VU1aYUltK2c9PSIsIm1hYyI6IjEwYzc2ZGNlM2M2MDYwMmUxNTJiNWRhZDViOGY1MGIzYmU0ZGM4MDU3NmVlODk1NjkyZGE4MmJhNTE5YWMyMDIifQ==', 1, 16, NULL, '2019-12-10 14:28:58', '2019-12-10 14:28:58', NULL, 'pengguna', ''),
(77, 'Ahmad Soderi', 'soderi_torche@gmail.com', 'soderi_torche@gmail.com', NULL, '$2y$10$y3eI1Rn8pQlMkJHz.84kFuSmg.szx5R./DdfAzCZpwAFOd/GENWL2', 'eyJpdiI6IlQ0bzBXbmVXR0lsRkdSRmRObEpoUFE9PSIsInZhbHVlIjoidjJ1NVRFdlYzVUtmaEZPelNCY2VcL3c9PSIsIm1hYyI6IjkzZDZlY2ZjZDc1MWJkODY1OTExOGYzYzUwNDU4YzY4ZGI4M2IwYmZmZGYzY2E1NGY1Y2ZhMjg5OGRjOTg4MDMifQ==', 1, 16, NULL, '2019-12-10 14:29:03', '2019-12-10 14:29:03', NULL, 'pengguna', ''),
(78, 'MASMULIADI', 'adhymarzo@gmail.com', 'adhymarzo@gmail.com', NULL, '$2y$10$rXHbBxkpkEUAfCwxym/yme5B13GF425OGhtlfpVnobHImkFWqGeWq', 'eyJpdiI6IlJrNkU2UDczXC9DTWY4KzZvcE54a3Z3PT0iLCJ2YWx1ZSI6IlFTeTJlWkk4dUw4UzRrVUJQOXRUTFE9PSIsIm1hYyI6IjIwNTRhZWZlMGMxYzBhZTY3NjFhMjU1NDlkNzZmYTM5Nzc5MmJhMjY0ZjdlYmU2NWI2ZmRhMGQ2NjZkZTY5NWIifQ==', 1, 16, NULL, '2019-12-10 14:29:32', '2019-12-10 14:29:32', NULL, 'pengguna', ''),
(79, 'Muchammad Firdaus Nuzulan', 'idozm45@gmail.com', 'idozm45@gmail.com', NULL, '$2y$10$lOrHEwJ4HxKfLs6NDJkzQeFBb03rfF82JqIhlCpPaAHY33PHEjc3i', 'eyJpdiI6IndqclFHRUJjT0h2YWJkVnlYbnViR3c9PSIsInZhbHVlIjoiaW12TTVIQ0R2YWRPVVpcL2RkRHRGU0E9PSIsIm1hYyI6ImU1NGMyNjU1ODAxYmM2YTI1Y2IwY2QwN2FhZDc2NjY2NGM1MzZiNDg2NjNlNTg1M2MwOGJjZGIyYzk5ZTljZjYifQ==', 1, 16, NULL, '2019-12-10 14:30:39', '2019-12-10 14:30:39', NULL, 'pengguna', ''),
(80, 'Rahmi Nur Fitria', 'rahminurfitria@gmail.com', 'rahminurfitria@gmail.com', NULL, '$2y$10$4AFzyPi9bcfRfMkAYJikoeEpEUfsOn1AbXvfXLiBfwhENegBB8qPO', 'eyJpdiI6InFXNCtCNFdZdnEzRFV3eER5NXdGZlE9PSIsInZhbHVlIjoiXC9EYmZqRXJxZlFkd2M1dTRqT0ZhT2c9PSIsIm1hYyI6IjUyOTQwY2VkYWIyNzE5MWM0NDc3ZWVhMjY5YjAxM2U1NjdlZGM0YmRiNzM0MTNiNjM1NzU5NWViNjIwY2FlZWQifQ==', 1, 16, NULL, '2019-12-10 14:31:55', '2019-12-10 14:31:55', NULL, 'pengguna', ''),
(81, 'imam', 'imam.mashuri.007@gmail.com', 'imam.mashuri.007@gmail.com', NULL, '$2y$10$TQ2LujGhHKlLclc2x4kAc.4U7.r/zUgoPOdqBBPgnXbkGUZoK1aAK', 'eyJpdiI6Iis3Wjkybm0ybHBnVUlOV1wvcjMxaG1BPT0iLCJ2YWx1ZSI6IjFSd2x2SEZPWHhiRmhPMTBLK3h4VGc9PSIsIm1hYyI6IjA2ZjAzYmVhMGY4YzQ2ODc1MzA5MWRhMjYxNmIwMGExNTI4MzYxMDBjNjc4ZTllZTJhNWRiNmYwMmExNjMxNDYifQ==', 1, 16, NULL, '2019-12-10 14:32:47', '2019-12-10 14:32:47', NULL, 'pengguna', ''),
(82, 'Andini', 'luvgreeny@gmail.com', 'luvgreeny@gmail.com', NULL, '$2y$10$N.BYo5VVLYyzvRXTOdzJruFJeMsVbfNpxyfhd0xx83sJjvzNaEsZ2', 'eyJpdiI6ImxJT3QrMGFYYkNMNzJHVVdGWUQ0TXc9PSIsInZhbHVlIjoiblZqQlBZeHpFcWl2NGtTR3doRVwvZGc9PSIsIm1hYyI6IjMzMTMzYjY4ZDZjYzlkNTYxMzIxNTU3ZTNjNmM2ZTY0Y2QwNWE3Y2U2MTg2Yjk5MGFmZjZlNTI3YzQ1NWJkODkifQ==', 1, 16, NULL, '2019-12-10 14:33:31', '2019-12-10 14:33:31', NULL, 'pengguna', ''),
(83, 'kurniawan', 'ebeltsazar60@gmail.com', 'ebeltsazar60@gmail.com', NULL, '$2y$10$nC14CieZI/ZuQI.zxdBVIeuSWx2qM7xVufi7n5qAV89KUf8Y2z.Nm', 'eyJpdiI6IjhQcW54dGNyNFdoaCtJMlFvR01qd0E9PSIsInZhbHVlIjoiaTJhQzVyWTRMdG10Yk1aWTdRV1R0Zz09IiwibWFjIjoiNWY5MDMyNmRlNDE2ZTU3ZjliMDcwN2FmMzJjNmRlMjk0M2Y3YjI1ZjcxYTIwNDdlM2MwZTYzYTYyNGU4M2VhMCJ9', 1, 16, NULL, '2019-12-10 14:33:51', '2019-12-10 14:33:51', NULL, 'pengguna', ''),
(84, 'Vembi Danang', 'vembi.danang@yahoo.com', 'vembi.danang@yahoo.com', NULL, '$2y$10$pmm.bA8F4R40amupL3w.VuVmOK9iLsSLADIePM/ZD4EWzmAS4IdmW', 'eyJpdiI6Ilc1MHhnelJuckJyMmtGVEJiWTdrNEE9PSIsInZhbHVlIjoid21IZUJHR2xrWHRKNUxzbmFqVlZiZz09IiwibWFjIjoiOTViZWQyMjgzYWZmYTQ1NjBlMTdjNGIxNTc5NDU4YTg5NWZkOGI1ODRlYjM5ZGRjYzM1ODAxYWY1ODI1NGM4ZCJ9', 1, 16, NULL, '2019-12-10 14:33:52', '2019-12-10 14:33:52', NULL, 'pengguna', ''),
(85, 'Debby Anggraini', 'dangg@gmail.com', 'dangg@gmail.com', NULL, '$2y$10$K6xjFAMoLNhtLfUgQfNg.uKzBSQH5RiADs2PjXsD719MR4qzobSDq', 'eyJpdiI6IkQ1NVBzNVpoMjFiSktiQlhwOTVGS1E9PSIsInZhbHVlIjoidURVM1JzOWtSNTBnZCtjVG04S0RQZz09IiwibWFjIjoiZTdkZWU1YTcxMmM4OGM5NDJmMWZhNDg2ZTMwNGM2YzQyNWQ0ZWUxZTFmMjk5YTI1M2E5ZGU0NWNlYWU3MzZlNiJ9', 1, 16, NULL, '2019-12-10 14:34:43', '2019-12-10 14:34:43', NULL, 'pengguna', ''),
(86, 'HAINUN BESARI', 'pekanbaru@gmail.com', 'pekanbaru@gmail.com', NULL, '$2y$10$ER0rSv5JwI/Gcq5JPO3Fvu7R1nCCOJWdb7rIMFarSrUr.dq8VXhhW', 'eyJpdiI6ImVPMExpSG5Rekt5M25hdmM5cXNoY3c9PSIsInZhbHVlIjoiN0UrRUF1VnVFWE41U1dtTWo2Z1pUUT09IiwibWFjIjoiNjRiNTdhY2Y4ODEzMDZiOWNlODhkMWQyNjM4ZTVjNDUyY2M1Zjc5MGMzOGViMTE0Y2FlYWNlMzFmMmExYjRjZCJ9', 1, 16, NULL, '2019-12-10 14:41:32', '2019-12-10 14:41:32', NULL, 'pengguna', ''),
(87, 'Maria Stefani Tumogi', 'mariastefani.tumogi@kemenperin.go.id', 'mariastefani.tumogi@kemenperin.go.id', NULL, '$2y$10$RueEwY/rVhJd5rbiVsvsvuD1ZWuC0wnyLykReIHR1xUo2/LX5bFpq', 'eyJpdiI6InptK2NVSjdsTUJLSW9CeFd6MU1BMUE9PSIsInZhbHVlIjoieEMycWN2TWlncEliOFNpMm9LRVpiZz09IiwibWFjIjoiNDA4OTBjM2MwYjY4YWMzYjc3ODRkZmIyNTU5OGI4NGQ3MTQyNzJlOTU1OWVjNGZhZDkwNDA0ZDFiYzg4NjdmMyJ9', 1, 16, NULL, '2019-12-10 14:44:57', '2019-12-10 14:44:57', NULL, 'pengguna', ''),
(88, 'Ade Wahyu Irawan', 'adewahyuirawan@gmail.com', 'adewahyuirawan@gmail.com', NULL, '$2y$10$/rnzUGSedlrCgTnYHKCmqOOZcLFhvkzreRekUNXEfjYohs/aVAn.C', 'eyJpdiI6IlB6NHphdzN3d3ljT1wvNEFMczdIeTFnPT0iLCJ2YWx1ZSI6Im11RHZYSXZlSjh1TWE0TzVGVXc0OHc9PSIsIm1hYyI6IjA4NmRiNmY3ODM4N2FlMWQwOGE2YzE3OTk5YWJjMWRiOTgwZWY5YzM5MWVmNzAxYjYxMzQ0MGMyMGVjNDg3YzMifQ==', 1, 16, NULL, '2019-12-10 14:47:13', '2019-12-10 14:47:13', NULL, 'pengguna', ''),
(89, 'CV DJK TECHKU', 'pjt.baristandptk@gmail.com', 'pjt.baristandptk@gmail.com', NULL, '$2y$10$UqGKf27dIxAfGB9fts2OJenRiNpdEc9dWKZ9lPZANIvl/yXvaqDXu', 'eyJpdiI6IjNrYlViVmN6eE5LOWhHYVpXUkhaN0E9PSIsInZhbHVlIjoibWM0N0dBNmFiTWZxc1RiZThoTk9jQT09IiwibWFjIjoiYmZlNzA4YTdjN2E5MjNjMWEwZWQ1Y2ZlMjRlNzk0ODFjMzZiYzMwOGQwNTNjNWY2MGVmOTc3M2ZhODZjNTZiNyJ9', 1, 16, NULL, '2019-12-10 14:47:41', '2019-12-10 14:47:41', NULL, 'pengguna', ''),
(90, 'Dwi Meylitasari Tarigan', 'dwimeylitasaritarigan@gmail.com', 'dwimeylitasaritarigan@gmail.com', NULL, '$2y$10$F5PRfo8Nx/3ZS6IegY5zceHc9CO4rGt.sa/e.EI.KkD3CktCnIt8m', 'eyJpdiI6ImdjRWZVengyanFQazIwOVJaaEkyU1E9PSIsInZhbHVlIjoidktNeXBWK282a2tDbWIwRGU5cnN2dz09IiwibWFjIjoiZGIyMmZjOGVlMGQ2ZTY5ZmZjOTg5YmQwNjBlY2Q2ODIwNmI2MWY1NjFmODk3ZjNjNWZiYTE5ZDlkNjM1ZmFkYyJ9', 1, 16, NULL, '2019-12-10 15:00:01', '2019-12-10 15:00:01', NULL, 'pengguna', ''),
(91, 'Nur Aini Haryati', 'n.a.haryati@gmail.com', 'n.a.haryati@gmail.com', NULL, '$2y$10$3UC0aZVbaB0BOxqrt7mkm.WTcpuuBNuR2JG/oubRUzj8q42xAKQF2', 'eyJpdiI6ImtMVHFjNlpaME5NdTRxQkJsK0hhVnc9PSIsInZhbHVlIjoiWkRPbVcwVlUxNnhTeXBvQ09pUHdVZz09IiwibWFjIjoiMzk5MTZlMDQ1MjBkMmMxOWNmM2Y5ZTkzNjFiYTkwNWMyY2I5MmExYzQxNWRkMDYyMDBhNjEzOTRkMTU4MTMzNCJ9', 0, 16, NULL, '2019-12-12 19:57:58', '2019-12-12 19:57:58', NULL, 'pengguna', ''),
(92, 'penyeliaPLG', 'penyeliaPLG', 'penyeliaPLG@gmail.com', NULL, '$2y$10$og.sWlCWaG3.YUmxxKzkpOg1fseoZIuOR0vqri3TVGchtozHGs/1W', 'eyJpdiI6IkVVbWIwWnFLa3NEbFN0SDZBY1dJWVE9PSIsInZhbHVlIjoiUEM1RnNVVG12Z0NkdGYrcHZvSFo4Zz09IiwibWFjIjoiMmE5MDhkMDUyOWIyZjkwMDA5OWU0YjIzZjE1MTgwZDJmNjNjY2I3Y2RlZjRlOTU3YTAwZDExMjBlNmJmY2E4MSJ9', 1, 12, NULL, '2019-12-12 20:06:46', NULL, NULL, '', ''),
(93, 'penyeliaPLG', 'penyeliaPLG', 'penyeliaPLG@gmail.com', NULL, '$2y$10$/PVEJq1S1SWdQ1kA5eHqY.fZ4ROMVR538mXDiul9qT/HARJX27iTK', 'eyJpdiI6IlFTZXptdVIxVStKT3JyVUk2cUNZZmc9PSIsInZhbHVlIjoic2NGVys2NmhcL1VcL3k4ZXhES2F2TlJnPT0iLCJtYWMiOiIyMTI2ZTU3ZjcwZTc1YjMwZjllZGJlNjU3MWYyZWZmZDQ4ODI4OGZhOGJiOGUyMGM0NWNkYmMxNjJjZDgyMjY0In0=', 1, 12, NULL, '2019-12-12 20:06:50', NULL, '2019-12-12 15:24:50', '', ''),
(94, 'PJT Manado', 'pjtmdn', 'pjtmdn@gmail.com', NULL, '$2y$10$XNArO5DIWza9jBL061D3z.hf.1oWMytXBjhFFvyujLiGuiKBYC2eq', 'eyJpdiI6IjBTVHh5SnQ3VHhwUGM0Q3FcL2h6WHRBPT0iLCJ2YWx1ZSI6InU0NDNBcnpHMVwvOUFwa1VoOFhzUFwvUT09IiwibWFjIjoiMGJiNzdmMGU1NmE0YjczMzc0M2I5ZmZmNTlkMmM4NGU5ZTc4ZDc4ZmZhYTA4Mjc1NWQ5MWRhZWZkMjg5Mzk3OCJ9', 1, 38, NULL, '2019-12-18 00:46:02', NULL, NULL, 'pjt', ''),
(95, 'Pjt Ambon', 'pjtamb', 'pjtamb@gmail.com', NULL, '$2y$10$dMz8AP42AFyT0o9rW0LL3O6j8Iw9OzKkKp5QO.d1a9DtktkX79Gt2', 'eyJpdiI6IjMxT0JWOW55VkkxbWFldThRTVJiRXc9PSIsInZhbHVlIjoiNCtsSjd6YmNNRFdKWnJPUVNpVm5xUT09IiwibWFjIjoiNmMyZGYyZTVjNzZhYWE3MzE2MTIyNzdlNTVlNTlkNjkyNDU0ZDJhMDk1ODdjZjI5MmEwZDljY2JlMmM1ZDZiMSJ9', 1, 44, NULL, '2019-12-18 02:51:34', NULL, '2020-01-08 11:42:30', 'pjt', ''),
(96, 'Pelanggan Ambon01', 'ambon_pelanggan', 'ambon_pelanggan@bppi.id', NULL, '$2y$10$42VaezyDPDBzuGR/q/GOHu8jYoQkAyFGc6huQZ6ZJyrMRHxYVjjjy', 'eyJpdiI6IjM5Q1hlXC9KK2RXN0VmNTlYUVZQc1JRPT0iLCJ2YWx1ZSI6Im53Mzd3S1F3VkRaUW85ZlNoRzFGcHc9PSIsIm1hYyI6IjQzY2IzNzlmZGI3NDQzMWIzYTQ1OTFlZTQxNmVjODk5MWE2NzVhNzNlOTAyNGMyOGU0ZGU3YTNjMGJlNDk3NmYifQ==', 1, 16, NULL, '2020-01-09 15:02:23', NULL, NULL, 'pengguna', ''),
(97, 'customer service ambon', 'ambon_cs', 'ambon_cs@bppi.id', NULL, '$2y$10$kniEXqmIzcizOX..KfFufeI0n3qGoHAAft3hBhdsY1QdFxh4Ahc2y', 'eyJpdiI6IlBWN2ZTaUZ5RERKOHJwMVhLZ1QrNXc9PSIsInZhbHVlIjoiQUVON2NXYXp1R1M2Rm54SmtsYkc2QT09IiwibWFjIjoiMmE5NTRiZjI5NDYzZDhmZGQ0YjUwYThiZDdkOTU2Yzc4NDAzMDVmNzM5NjFkYmIyMWFiODRlNGFkNDUzYmJmOCJ9', 1, 39, NULL, '2020-01-09 15:04:47', NULL, NULL, 'cs', ''),
(98, 'customer service ambon', 'ambon_cs', 'ambon_cs@bppi.id', NULL, '$2y$10$sDABTjkhPmR/SHajKsUGS.Ae0W7q.bppv7TjKRpyXD0Hgz2Mt0OSq', 'eyJpdiI6InNPMFQxT1VmTUdaTDdlODVSZjdBQlE9PSIsInZhbHVlIjoiTnF4RWd0a3A2VllMdGFVTFFLM3ZYUT09IiwibWFjIjoiYzhiMmMwYjkxMTIyZjU5ZmUyZmUwNzJlYzBkYjFjYWFlY2IzN2UxMjY5MmJlYzJjYWI1YzliZDBmMWIwZGFkOCJ9', 1, 39, NULL, '2020-01-09 15:05:00', NULL, '2020-01-09 10:06:39', 'cs', ''),
(99, 'customer service ambon', 'ambon_cs', 'ambon_cs@bppi.id', NULL, '$2y$10$D408q2w3bLIwZgDaJDmYPe7/qIU0Re9kDQAzf7armWsF56mTggSGC', 'eyJpdiI6ImQ0SUpwVHIzWTFDY21mSFl1ZjQrbEE9PSIsInZhbHVlIjoieENJNlpaZEYxTU8xWWJYVmpIUUt4Zz09IiwibWFjIjoiZDI2YjM4ZmM0YjBiYWE0ZGU2MmY5NDU4Y2EyY2Q1NTM3OWVlMDQ5Y2ZmOGFhZWYwM2VlNTdiYmVjMGEyZmExZSJ9', 1, 39, NULL, '2020-01-09 15:05:05', NULL, '2020-01-09 10:05:51', 'cs', ''),
(100, 'bendahara ambon', 'ambon_bendahara', 'ambon_bendahara@sippt.id', NULL, '$2y$10$RKUbd1D7PPCQtc4WVsm6zO0uvZLTwBaiGboY97pnUJHTcT1jkmjpe', 'eyJpdiI6IjNaejRES3BqOEc2R1FPM3Z0c0V4OEE9PSIsInZhbHVlIjoidTZqR3ZSRWpDUVhnaFU2UG1qZ3V4dz09IiwibWFjIjoiY2ZmMzdmZTcxMTJiYjA4ZmUzMDE5OGM1MmM0YjQ2OTRiYzAxMzJmYzFiNmZjMTAzMzQxYmQ5YTVmNTlhOWZlMiJ9', 1, 40, NULL, '2020-01-09 15:09:03', NULL, NULL, 'bendahara', ''),
(101, 'pengelola lab ambon', 'ambon_pengelola_lab', 'ambon_pengelola_lab@bppi.id', NULL, '$2y$10$9XaqgaoH7VBUuei26/zr..4VNznN8KFQJO1E58devc7CHOY/bW6/e', 'eyJpdiI6IkRYMW5TdHNaVFwvUnBDRTdkenRSZ2F3PT0iLCJ2YWx1ZSI6Ijl5eDYzNThYZW11citETkFZWm1LNEE9PSIsIm1hYyI6IjlmNzk3MTU5NDliYzM3YmZiZDYzMWU1MzE1Y2I1NTM5Yzg3ZjdiNmUxNWJmZTYzMjBlNDY5MjgzMDM5ZmU1ODUifQ==', 1, 41, NULL, '2020-01-09 15:12:10', NULL, NULL, '', ''),
(102, 'analis lab ambon01', 'ambon_analis01', 'ambon_analis01@bppi.id', NULL, '$2y$10$beWQjYGWT1E1G3Ei4a.NW.TWuV519VyTzZD1bH7LcARtw3vqosy1.', 'eyJpdiI6IkRPZStmZ1JyZXFCTkRONnpiNGdnTkE9PSIsInZhbHVlIjoiWGxackJhUU9RN3hGZHRtXC93SllJQnc9PSIsIm1hYyI6IjZjYmQ5ZmU5ZTY2ZmUxZWMxYmU1MjYzZGVkMjY3NmZhNDFkYWFlNTcyMzMyMTE0Y2JiNTI3MGNhNDdkNDQ5MTIifQ==', 1, 42, NULL, '2020-01-09 15:15:30', NULL, NULL, 'analis', ''),
(103, 'kepala seksi ss ambon', 'ambon_kepala_seksi_ss', 'ambon_kepala_seksi_ss@bppi.id', NULL, '$2y$10$egEL0ZtNS938zBIG4FHdTOU9PIUvrjOVMj9vhiAubHT4kxQF4j/BS', 'eyJpdiI6InRvakhvNE4rYUdXVzdHXC9FK0ZoTDFRPT0iLCJ2YWx1ZSI6IlQ4aVNBZllCTWdYQjB0MUlWbHE0Q2c9PSIsIm1hYyI6IjkxOGRlNTAwYjQ0NmIyNTBlMDYxYzg3MGExZmU2MjZjN2ZmY2UxNGUwMmZlMzdhMjE4N2Y3NmZlMDEzY2ViZjAifQ==', 1, 43, NULL, '2020-01-09 15:17:44', NULL, NULL, '', ''),
(104, 'analis02 lab ambon', 'ambon_analis02', 'ambon_analis02@bppi.id', NULL, '$2y$10$zGP1n7nqMvlXy5/5zh8uTuoBIdNQIpLdPM3Z.ylgU8SvOePmNAJ4e', 'eyJpdiI6InhJVWRmM2Y5YUlyXC9SNldnOGJjNEZnPT0iLCJ2YWx1ZSI6IkVKOVFSQUh4b3ZMbG5EcVVEbzUza0E9PSIsIm1hYyI6ImI3ZTRmODEyYTM5ZWYyNjhlNTgzYWFjOTRjMTQxMDVjMGQ5ZDQ4NDgzNjVmZWM3MjcwYjRjNmI5M2E2ZmIxMGMifQ==', 1, 42, NULL, '2020-01-09 15:19:11', NULL, NULL, 'analis', ''),
(105, 'pencetak sertifikat ambon', 'ambon_pencetak_sertifikat', 'ambon_pencetak_sertifikat@bppi.id', NULL, '$2y$10$pCBpV8iS61NWC9a7lPG18uBxKtIM1S2Nqj5/AGCgNEUKXcE2YdpSa', 'eyJpdiI6IlhZRUhjd3BHWk1cLzVuYkdTUHlcL0JOdz09IiwidmFsdWUiOiIxTW85MjcwOUhuOWpONGVOcmdhR3hRPT0iLCJtYWMiOiJiY2NhZjAyM2I5MmQzNTRjNGFiZjY2OTQzZGQzYTFkMTYzYWViZGI3ZDA5NjY4ZTQ3ZTFhMjZkZWRjMzIyODE3In0=', 1, 44, NULL, '2020-01-09 15:20:48', NULL, NULL, '', ''),
(106, 'rendra', 'test123@gmail.com', 'test123@gmail.com', NULL, '$2y$10$JFKgWZkRlseDbGrx9oEL9u3LLJK.LB1onpIw98lGRi4wSMZQU2H7q', 'eyJpdiI6Im1hUzhmaFYweTh4NjBuUjloXC9UdlFBPT0iLCJ2YWx1ZSI6IkliQlNIVmFpWVE3VmNTRXlDK0xZd0E9PSIsIm1hYyI6IjQ0ZGZmZDkyZWRhM2MyYjJlMjkxYjgwMGM1YTc5NjRmNDUxZmEyNTE3Y2VhN2Y2ZWE0MzgxYTM2MjNiZTRkMDIifQ==', 0, 16, NULL, '2020-01-24 13:52:50', '2020-01-24 13:52:50', NULL, 'pengguna', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `file_pemb_kalibrasi`
--
ALTER TABLE `file_pemb_kalibrasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `file_uji_kalibrasi`
--
ALTER TABLE `file_uji_kalibrasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history_pengajuan`
--
ALTER TABLE `history_pengajuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inbox`
--
ALTER TABLE `inbox`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `sop`
--
ALTER TABLE `sop`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `survey`
--
ALTER TABLE `survey`
  ADD PRIMARY KEY (`id_survey`);

--
-- Indexes for table `survey_answer`
--
ALTER TABLE `survey_answer`
  ADD PRIMARY KEY (`id_answer`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_survey` (`id_survey`);

--
-- Indexes for table `survey_answer_detail`
--
ALTER TABLE `survey_answer_detail`
  ADD PRIMARY KEY (`id_detail`);

--
-- Indexes for table `survey_question`
--
ALTER TABLE `survey_question`
  ADD PRIMARY KEY (`id_question`);

--
-- Indexes for table `survey_question_choice`
--
ALTER TABLE `survey_question_choice`
  ADD PRIMARY KEY (`id_sqc`);

--
-- Indexes for table `tbl_approval`
--
ALTER TABLE `tbl_approval`
  ADD PRIMARY KEY (`id_approval`);

--
-- Indexes for table `tbl_biaya_lain`
--
ALTER TABLE `tbl_biaya_lain`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_jenis_pelanggan`
--
ALTER TABLE `tbl_jenis_pelanggan`
  ADD PRIMARY KEY (`id_jp`);

--
-- Indexes for table `tbl_jns_uji`
--
ALTER TABLE `tbl_jns_uji`
  ADD PRIMARY KEY (`id_pengujian`);

--
-- Indexes for table `tbl_kabupaten`
--
ALTER TABLE `tbl_kabupaten`
  ADD PRIMARY KEY (`id_kabupaten`);

--
-- Indexes for table `tbl_kategori_km`
--
ALTER TABLE `tbl_kategori_km`
  ADD PRIMARY KEY (`id_kat`);

--
-- Indexes for table `tbl_laboratorium`
--
ALTER TABLE `tbl_laboratorium`
  ADD PRIMARY KEY (`id_lab`);

--
-- Indexes for table `tbl_layanan`
--
ALTER TABLE `tbl_layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `tbl_negara`
--
ALTER TABLE `tbl_negara`
  ADD PRIMARY KEY (`id_negara`);

--
-- Indexes for table `tbl_organisasi`
--
ALTER TABLE `tbl_organisasi`
  ADD PRIMARY KEY (`id_organisasi`);

--
-- Indexes for table `tbl_parameter`
--
ALTER TABLE `tbl_parameter`
  ADD PRIMARY KEY (`id_param`);

--
-- Indexes for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  ADD PRIMARY KEY (`id_pelanggan`);

--
-- Indexes for table `tbl_pengajuan_layanan`
--
ALTER TABLE `tbl_pengajuan_layanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK1_PL_Pengajuan` (`id_pengajuan`);

--
-- Indexes for table `tbl_provinsi`
--
ALTER TABLE `tbl_provinsi`
  ADD PRIMARY KEY (`id_provinsi`);

--
-- Indexes for table `tbl_satuankerja`
--
ALTER TABLE `tbl_satuankerja`
  ADD PRIMARY KEY (`id_satker`);

--
-- Indexes for table `tbl_target`
--
ALTER TABLE `tbl_target`
  ADD PRIMARY KEY (`id_target`);

--
-- Indexes for table `tbl_tarif_kemenkeu`
--
ALTER TABLE `tbl_tarif_kemenkeu`
  ADD PRIMARY KEY (`id_tarif`);

--
-- Indexes for table `tbl_type_bayar`
--
ALTER TABLE `tbl_type_bayar`
  ADD PRIMARY KEY (`id_jp`);

--
-- Indexes for table `tbl_uji_kalibrasi`
--
ALTER TABLE `tbl_uji_kalibrasi`
  ADD PRIMARY KEY (`id_pengajuan`),
  ADD KEY `fk_uji_satker` (`id_satker`);

--
-- Indexes for table `tbl_uji_parameter`
--
ALTER TABLE `tbl_uji_parameter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_uji_sample`
--
ALTER TABLE `tbl_uji_sample`
  ADD PRIMARY KEY (`id_sample`);

--
-- Indexes for table `uji_parameter`
--
ALTER TABLE `uji_parameter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `file_pemb_kalibrasi`
--
ALTER TABLE `file_pemb_kalibrasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `file_uji_kalibrasi`
--
ALTER TABLE `file_uji_kalibrasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT for table `history_pengajuan`
--
ALTER TABLE `history_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=226;
--
-- AUTO_INCREMENT for table `inbox`
--
ALTER TABLE `inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;
--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;
--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT for table `pages`
--
ALTER TABLE `pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `sop`
--
ALTER TABLE `sop`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `survey`
--
ALTER TABLE `survey`
  MODIFY `id_survey` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT for table `survey_answer_detail`
--
ALTER TABLE `survey_answer_detail`
  MODIFY `id_detail` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `survey_question`
--
ALTER TABLE `survey_question`
  MODIFY `id_question` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT for table `survey_question_choice`
--
ALTER TABLE `survey_question_choice`
  MODIFY `id_sqc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_approval`
--
ALTER TABLE `tbl_approval`
  MODIFY `id_approval` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;
--
-- AUTO_INCREMENT for table `tbl_biaya_lain`
--
ALTER TABLE `tbl_biaya_lain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT for table `tbl_jenis_pelanggan`
--
ALTER TABLE `tbl_jenis_pelanggan`
  MODIFY `id_jp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `tbl_jns_uji`
--
ALTER TABLE `tbl_jns_uji`
  MODIFY `id_pengujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT for table `tbl_kabupaten`
--
ALTER TABLE `tbl_kabupaten`
  MODIFY `id_kabupaten` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9784;
--
-- AUTO_INCREMENT for table `tbl_kategori_km`
--
ALTER TABLE `tbl_kategori_km`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tbl_laboratorium`
--
ALTER TABLE `tbl_laboratorium`
  MODIFY `id_lab` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
--
-- AUTO_INCREMENT for table `tbl_layanan`
--
ALTER TABLE `tbl_layanan`
  MODIFY `id_layanan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `tbl_negara`
--
ALTER TABLE `tbl_negara`
  MODIFY `id_negara` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;
--
-- AUTO_INCREMENT for table `tbl_organisasi`
--
ALTER TABLE `tbl_organisasi`
  MODIFY `id_organisasi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tbl_parameter`
--
ALTER TABLE `tbl_parameter`
  MODIFY `id_param` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tbl_pelanggan`
--
ALTER TABLE `tbl_pelanggan`
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;
--
-- AUTO_INCREMENT for table `tbl_pengajuan_layanan`
--
ALTER TABLE `tbl_pengajuan_layanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tbl_provinsi`
--
ALTER TABLE `tbl_provinsi`
  MODIFY `id_provinsi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;
--
-- AUTO_INCREMENT for table `tbl_satuankerja`
--
ALTER TABLE `tbl_satuankerja`
  MODIFY `id_satker` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
--
-- AUTO_INCREMENT for table `tbl_target`
--
ALTER TABLE `tbl_target`
  MODIFY `id_target` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `tbl_tarif_kemenkeu`
--
ALTER TABLE `tbl_tarif_kemenkeu`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `tbl_type_bayar`
--
ALTER TABLE `tbl_type_bayar`
  MODIFY `id_jp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT for table `tbl_uji_kalibrasi`
--
ALTER TABLE `tbl_uji_kalibrasi`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=101;
--
-- AUTO_INCREMENT for table `tbl_uji_parameter`
--
ALTER TABLE `tbl_uji_parameter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=666;
--
-- AUTO_INCREMENT for table `tbl_uji_sample`
--
ALTER TABLE `tbl_uji_sample`
  MODIFY `id_sample` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `uji_parameter`
--
ALTER TABLE `uji_parameter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
