
CREATE TABLE `tbl_approval` (
  `id_approval` int(11) NOT NULL,
  `id_jns_uji` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `urutan` int(11) NOT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_approval`
--

INSERT INTO `tbl_approval` (`id_approval`, `id_jns_uji`, `role_id`, `urutan`, `id_satker`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 1, 2, 1, NULL, '2019-10-18 05:45:17', 1, '2019-12-01 02:09:08', '2019-12-01 09:09:08'),
(2, 1, 4, 2, NULL, '2019-10-18 05:45:34', 1, '2019-11-18 10:11:00', '2019-11-18 17:11:00'),
(3, 2, 1, 1, NULL, '2019-10-19 03:25:19', 1, '2019-10-19 03:25:19', NULL),
(4, 1, 13, 3, 1, '2019-10-20 20:32:39', 1, '2019-12-01 08:49:15', NULL),
(5, 1, 7, 4, NULL, '2019-10-20 20:34:41', 1, '2019-10-20 13:36:22', '2019-10-20 20:36:22'),
(6, 4, 9, 1, NULL, '2019-10-21 07:37:42', 1, '2019-10-21 00:37:42', NULL),
(7, 4, 10, 2, NULL, '2019-10-21 07:38:07', 1, '2019-10-21 00:38:07', NULL),
(8, 4, 11, 3, NULL, '2019-10-21 07:38:29', 1, '2019-10-21 00:38:29', NULL),
(9, 4, 12, 4, NULL, '2019-10-21 07:38:45', 1, '2019-10-21 00:38:45', NULL),
(10, 4, 13, 5, NULL, '2019-10-21 07:39:07', 1, '2019-10-21 00:39:07', NULL),
(11, 4, 12, 6, NULL, '2019-10-21 07:39:28', 1, '2019-10-21 00:39:28', NULL),
(12, 4, 10, 7, NULL, '2019-10-21 07:39:48', 1, '2019-10-21 00:39:48', NULL),
(13, 4, 14, 8, NULL, '2019-10-21 07:40:06', 1, '2019-10-21 00:40:06', NULL),
(14, 4, 9, 9, NULL, '2019-10-21 07:40:29', 1, '2019-10-21 00:40:29', NULL),
(15, 1, 12, 2, 1, '2019-11-18 07:40:49', 1, '2019-12-01 08:46:53', NULL),
(16, 1, 7, 3, NULL, '2019-11-18 17:11:37', 21, '2019-11-18 10:11:46', '2019-11-18 17:11:46'),
(17, 1, 12, 4, 1, '2019-11-26 23:10:04', 1, '2019-12-01 08:50:44', NULL),
(18, 1, 25, 1, 1, '2019-11-28 10:06:42', 1, '2019-11-28 03:15:02', NULL),
(19, 1, 26, 2, 1, '2019-11-28 10:06:52', 1, '2019-12-01 02:08:56', '2019-12-01 09:08:56'),
(20, 1, 27, 2, 1, '2019-11-28 10:07:04', 1, '2019-12-01 02:16:13', '2019-12-01 09:16:13'),
(21, 1, 23, 3, 1, '2019-11-28 10:07:18', 1, '2019-12-01 03:31:15', '2019-12-01 10:31:15'),
(22, 1, 28, 4, 1, '2019-11-28 10:39:46', 1, '2019-12-01 02:08:50', '2019-12-01 09:08:50'),
(23, 1, 13, 2, NULL, '2019-12-01 09:16:06', 1, '2019-12-01 08:47:15', '2019-12-01 15:47:15'),
(24, 1, 11, 5, 1, '2019-12-01 15:51:37', 1, '2019-12-01 08:51:37', NULL),
(25, 1, 29, 6, 1, '2019-12-01 15:54:50', 1, '2019-12-01 08:54:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_biaya_lain`
--

CREATE TABLE `tbl_biaya_lain` (
  `id` int(11) NOT NULL,
  `nama_biaya` varchar(50) NOT NULL DEFAULT '',
  `id_satker` int(11) NOT NULL DEFAULT 0,
  `nominal` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) NOT NULL,
  `deleted_at` datetime NOT NULL,
  `deleted_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_biaya_lain`
--

INSERT INTO `tbl_biaya_lain` (`id`, `nama_biaya`, `id_satker`, `nominal`, `created_at`, `created_by`, `updated_at`, `updated_by`, `deleted_at`, `deleted_by`) VALUES
(1, 'Biaya Peralatan', 1, 10000, '0000-00-00 00:00:00', 0, '2019-11-30 15:23:47', 0, '2019-11-30 23:14:15', 1),
(2, 'Biaya Petugas', 1, 50000, '0000-00-00 00:00:00', 0, '2019-11-30 15:23:47', 0, '2019-11-30 23:14:15', 1),
(3, 'Biaya Transport dan Akomodasi', 1, 100000, '0000-00-00 00:00:00', 0, '2019-11-30 15:23:47', 0, '2019-11-30 23:14:15', 1),
(4, 'Biaya Lain-lain', 1, 5000, '0000-00-00 00:00:00', 0, '2019-11-30 15:23:47', 0, '2019-11-30 23:14:15', 1),
(5, 'Biaya Baru', 2, 120, '2019-11-30 23:10:07', 1, '2019-11-30 16:10:07', 0, '2019-11-30 23:14:15', 1),
(7, 'Biaya Peralatan', 1, 10000, '2019-11-30 23:36:44', 1, '2019-11-30 16:36:44', 0, '0000-00-00 00:00:00', 0),
(8, 'Biaya Petugas', 1, 50000, '2019-11-30 23:37:35', 1, '2019-11-30 16:37:35', 0, '0000-00-00 00:00:00', 0),
(9, 'Biaya Transportasi dan Akomodasi', 1, 100000, '2019-11-30 23:38:11', 1, '2019-11-30 16:38:11', 0, '0000-00-00 00:00:00', 0),
(10, 'Biaya Lain-lain', 1, 5000, '2019-11-30 23:38:34', 1, '2019-11-30 16:38:34', 0, '0000-00-00 00:00:00', 0),
(11, 'Tes Hapus Biaya', 1, 100, '2019-11-30 23:38:47', 1, '2019-11-30 16:38:47', 0, '2019-11-30 23:38:54', 1),
(12, 'Biaya Percobaan', 1, 90000, '2019-12-01 01:01:25', 30, '2019-11-30 18:01:25', 0, '2019-12-01 01:01:53', 30);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jenis_pelanggan`
--

CREATE TABLE `tbl_jenis_pelanggan` (
  `id_jp` int(11) NOT NULL,
  `kode_jp` varchar(24) NOT NULL,
  `nama_jp` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_jenis_pelanggan`
--

INSERT INTO `tbl_jenis_pelanggan` (`id_jp`, `kode_jp`, `nama_jp`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '001', 'Umum', '2019-10-08 02:59:51', 1, '2019-10-22 14:11:37', NULL),
(2, '002', 'Mahasiswa', '2019-10-08 03:01:45', 1, '2019-10-22 14:11:47', NULL),
(3, '003', 'kontraktual', '2019-10-08 03:02:35', 1, '2019-10-22 14:12:00', NULL),
(4, '9088', 'Test by yansen', '2019-10-08 03:03:32', 1, '2019-10-22 14:08:56', '2019-10-22 21:08:56');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_jns_uji`
--

CREATE TABLE `tbl_jns_uji` (
  `id_pengujian` int(11) NOT NULL,
  `jns_pengujian` varchar(32) NOT NULL,
  `id_satker` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_jns_uji`
--

INSERT INTO `tbl_jns_uji` (`id_pengujian`, `jns_pengujian`, `id_satker`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Kalibrasi', 1, '2019-10-18 05:44:54', 1, '2019-11-28 03:06:02', NULL),
(2, 'kalibori', 0, '2019-10-19 03:24:59', 1, '2019-10-21 00:36:37', '2019-10-21 07:36:37'),
(3, 'kalibori', 0, '2019-10-19 03:24:59', 1, '2019-10-19 03:25:06', '2019-10-19 03:25:06'),
(4, 'Pengujian', 1, '2019-10-21 07:37:20', 1, '2019-11-18 09:04:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kabupaten`
--

CREATE TABLE `tbl_kabupaten` (
  `id_kabupaten` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `kode_kabupaten` varchar(32) NOT NULL,
  `nama_kabupaten` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kabupaten`
--

INSERT INTO `tbl_kabupaten` (`id_kabupaten`, `id_provinsi`, `kode_kabupaten`, `nama_kabupaten`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 2, '1101', 'Kab. Aceh Selatan', '2019-11-14 11:19:01', 1, '2019-11-15 09:41:07', NULL),
(2, 2, '1102', 'Kab. Aceh Tenggara', '2019-11-14 11:19:25', 1, '2019-11-15 09:41:44', NULL),
(3, 2, '11.03', 'Kab. Aceh Timur', '2019-11-14 11:19:46', 1, '2019-11-14 04:19:46', NULL),
(4, 3, '32.01', 'Kab. Bogor', '2019-11-14 11:20:28', 1, '2019-11-14 04:20:28', NULL),
(5, 3, '32.76', 'Kota Depok', '2019-11-14 11:20:59', 1, '2019-11-14 04:20:59', NULL),
(6, 4, '31.01', 'Kab. Adm. Kepulauan Seribu', '2019-11-14 11:21:38', 1, '2019-11-14 04:21:38', NULL),
(7, 4, '31.71', 'Kota Adm. Jakarta Pusat', '2019-11-14 11:22:01', 1, '2019-11-14 04:22:01', NULL),
(8, 5, '61.01', 'Kab. Sambas', '2019-11-14 11:22:31', 1, '2019-11-14 04:22:31', NULL),
(9, 5, '61.02', 'Kab. Pontianak', '2019-11-14 11:22:46', 1, '2019-11-14 04:22:46', NULL),
(10, 6, '73.01', 'Kab. Selayar', '2019-11-14 11:23:15', 1, '2019-11-14 04:23:15', NULL),
(11, 6, '73.02', 'Kab. Bulukumba', '2019-11-14 11:23:29', 1, '2019-11-14 04:23:29', NULL),
(12, 7, '91.01', 'Kab. Merauke', '2019-11-14 11:24:01', 1, '2019-11-14 04:24:01', NULL),
(13, 7, '91.02', 'Kab. Jayawijaya', '2019-11-14 11:24:20', 1, '2019-11-14 04:24:20', NULL),
(515, 35, '8101', 'MALUKU TENGAH', '2019-11-27 07:56:56', 1, '2019-11-27 00:56:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_kategori_km`
--

CREATE TABLE `tbl_kategori_km` (
  `id_kat` int(11) NOT NULL,
  `nama_kat` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_kategori_km`
--

INSERT INTO `tbl_kategori_km` (`id_kat`, `nama_kat`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo', '2019-10-26 10:27:55', 1, '2019-10-26 03:27:55', NULL);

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
  `file_name` text DEFAULT NULL,
  `ext` varchar(15) DEFAULT NULL,
  `lampiran` varchar(255) NOT NULL,
  `kategori` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_km`
--

INSERT INTO `tbl_km` (`id_km`, `judul`, `berita`, `tgl`, `expired_at`, `file`, `file_name`, `ext`, `lampiran`, `kategori`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'Demo', 'Demo Berita', '2019-10-26', '2019-11-30 00:00:00', 'eyJpdiI6ImVqRE9cL3NSanR5UFwva1wvQ2JGakFyN1E9PSIsInZhbHVlIjoiVFcycXd0V3lJMEh5WHZyZ3o2Sno1WUFVaGg5aVwvWjliVThQYmlrenJhY1NhTDdXZ1JLeHF6MmlFZXVtdkk3aFIiLCJtYWMiOiIxNzg4OTE2ODI0NzQzMWYzNGZjYzQzYzE0N2JlOGQ5MGRhODE2NjM1Y2JlNTE3OGVjMjcxM2Y0NzRjOWE2ZWMwIn0=', '2019_2608_TALE_SARWO-FINAL.pdf', 'pdf', '', 1, '2019-10-26 10:28:57', 1, '2019-11-02 08:04:51', NULL),
(2, 'Demo', 'Demo Juga', '2019-11-19', '2019-11-30 00:00:00', 'eyJpdiI6IjBpblRScGdBXC9GS1daQ1V3MnRtMFRnPT0iLCJ2YWx1ZSI6IlVHbGhmUXcxYzQwZm5YVkk3SXgxbUpPcFNsdHRoMWFHeUx3WFAyK09wdEE9IiwibWFjIjoiNGY2YTczYjdiNTgyOWE3NWMzYzNjZmYzZjlmMzYyMjkxNDdlODFmZTMwZmRjMjc4ZTcwY2ExYTRmMjJjOTM1ZiJ9', 'doa.jpg', 'jpg', 'Demo 3', 1, '2019-11-02 10:06:41', 1, '2019-11-02 09:17:46', NULL),
(3, 'Demo 3', 'Demo 3', '2019-11-12', '2019-11-28 00:00:00', 'eyJpdiI6Ilpsak1YNGNiUklFdE96VjNaVDZIUHc9PSIsInZhbHVlIjoibEVTdXFSaWNOOHlreWxNTnBcL1NIVG1MUlVLMHozRkRpSml6Yks5NXRoZGM9IiwibWFjIjoiODQ4NWVhMGIyMWY3NDY3M2M3NGQ1OTVmNjEyOGY4ODdiZDZlNmJkOTBiYzEzYjRhMjZiNjZlODRmOGVhYTJiOSJ9', 'test doc.pdf', 'pdf', 'Demo 3', 1, '2019-11-02 13:51:35', 1, '2019-11-02 12:46:53', NULL),
(4, 'Demo 4', 'Demo 4', '2019-11-20', '2019-11-22 00:00:00', 'eyJpdiI6IkM0SVJTT0lic28rbFZBbGJDOXVFQWc9PSIsInZhbHVlIjoiTFBcL1VkM3FKMjdFSjM2VkNkN2FlajFDTHdDQ0ZmaFhOejdEU3h1TCtTWlU9IiwibWFjIjoiYTFiMmQ0MmRjOWE1ODMxMjJhYTNhOGI5MjFlOWE3YzhlZDM4OGZhODk0M2M2MGU5MjAzNTlkOGUxMzcxZmJlZSJ9', 'buani.JPG', 'JPG', 'Demo 4', 1, '2019-11-02 13:53:17', 1, '2019-11-02 12:47:10', NULL);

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_laboratorium`
--

INSERT INTO `tbl_laboratorium` (`id_lab`, `kode_lab`, `nama_lab`, `id_koorlab`, `id_satker`, `ket`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '1.01.LAB01', 'Laboratorium Pengujian Bahan Bak', 9, 1, 'Laboratorium Pengujian Bahan Baku', '2019-10-31 23:31:44', 1, '2019-11-24 10:30:41', NULL),
(2, '1.01.LAB02', 'Laboratorium Pengujian Kimia', 9, 1, 'Laboratorium Pengujian Kimia', '2019-10-31 23:35:52', 1, '2019-11-24 10:30:41', NULL),
(3, 'LAB003', 'tes ketiga delete', 9, 4, 'delete lab nya', '2019-10-31 23:36:26', 1, '2019-11-24 10:30:41', '2019-10-31 23:37:16'),
(4, '1.01.LAB03', 'Laboratorium Pengujian Tableware', 9, 1, 'Laboratorium Pengujian Tableware', '2019-11-12 15:41:15', 1, '2019-11-24 10:30:41', NULL),
(5, '1.01.LAB04', 'Laboratorium Pengujian Saniter', 9, 1, 'Laboratorium Pengujian Saniter', '2019-11-12 15:42:27', 1, '2019-11-24 10:30:41', NULL),
(6, '1.01.LAB05', 'Laboratorium Pengujian Kaca', 0, 1, 'Laboratorium Pengujian Kaca', '2019-11-12 15:43:04', 1, '2019-11-12 08:43:04', NULL),
(7, '1.01.LAB06', 'Laboratorium Pengujian Ubin', 0, 1, 'Laboratorium Pengujian Ubin', '2019-11-12 15:43:36', 1, '2019-11-12 08:43:36', NULL),
(8, '1.01.LAB07', 'Laboratorium Pengujian Genteng', 0, 1, 'Laboratorium Pengujian Genteng', '2019-11-12 15:44:05', 1, '2019-11-12 08:44:05', NULL),
(9, '1.01.LAB08', 'Laboratorium Pengujian Refraktor', 0, 1, 'Laboratorium Pengujian Refraktori', '2019-11-12 15:44:37', 1, '2019-11-12 08:44:37', NULL),
(10, '1.01.LAB09', 'Laboratorium Pengujian Mikrostru', 0, 1, 'Laboratorium Pengujian Mikrostruktur', '2019-11-12 15:45:14', 1, '2019-11-12 08:45:14', NULL),
(11, '1.02.01', 'Laboratorium Fisika', 0, 2, '', '2019-11-18 18:36:36', 1, '2019-11-18 11:36:36', NULL),
(13, '1.01KIM', 'Laboratorium Kimia Umum', 33, 1, '', '2019-11-28 13:50:45', 1, '2019-11-28 06:50:45', NULL),
(14, '1.01SEM', 'Laboratorium Semen dan bahan Bangunan', 33, 1, '', '2019-11-28 13:51:31', 1, '2019-11-28 06:53:59', NULL),
(15, '1.01MIK', 'Laboratorium Mikrobiologi', 34, 1, '', '2019-11-28 13:52:47', 1, '2019-11-28 06:52:47', NULL);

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
(3, 'KODE001', 'SNI AMDK', 1, 1, 1, '2019-10-31 10:43:57', NULL, NULL),
(4, 'KODE002', 'PUPUK UREA', 1, 5, 1, '2019-10-31 10:44:15', NULL, NULL),
(5, 'LY003', 'Tes delete layanan', NULL, 0, 1, '2019-10-31 10:44:57', NULL, '2019-10-31 10:45:04'),
(6, 'KODE003', 'PUPUK NPK PADAT', 1, 2, 1, '2019-11-27 09:37:24', NULL, NULL),
(7, 'KODE004', 'GARAM KONSUMSI BERYODIUM', 1, 13, 1, '2019-11-28 06:58:07', NULL, NULL),
(8, 'KODE005', 'SEMEN PORTLAND', 1, 13, 1, '2019-11-28 06:59:33', NULL, NULL),
(9, 'KODE006', 'MAKANAN DAN MINUMAN', 1, 13, 1, '2019-11-28 07:00:27', NULL, NULL),
(10, 'KODE007', 'MINYAK NILAM', 1, 13, 1, '2019-11-28 07:01:08', NULL, NULL),
(11, 'KODE008', 'MINYAK PALA', 1, 13, 1, '2019-11-28 07:01:44', NULL, NULL),
(12, 'KODE009', 'SEMEN PORTLAND', 1, 14, 1, '2019-11-28 07:02:30', NULL, NULL),
(13, 'KODE010', 'AMDK', 1, 15, 1, '2019-11-28 07:02:57', NULL, NULL),
(14, 'KODE011', 'AIR LIMBAH DOMESTIK', 1, 15, 1, '2019-11-28 07:03:32', NULL, NULL),
(15, 'KODE012', 'AIR LIMBAH', 1, 15, 1, '2019-11-28 07:04:02', NULL, NULL),
(16, 'KODE013', 'AIR PERMUKAAN', 1, 15, 1, '2019-11-28 07:06:09', NULL, NULL),
(17, 'KODE014', 'AIR LAUT', 1, 15, 1, '2019-11-28 07:05:14', NULL, NULL),
(18, 'KODE015', 'AIR BERSIH', 1, 15, 1, '2019-11-28 07:06:06', NULL, NULL),
(19, 'KODE016', 'MAKANAN DAN MINUMAN', 1, 15, 1, '2019-11-28 07:06:54', NULL, NULL),
(20, 'KODE017', 'KOPI BUBUK', 1, 15, 1, '2019-11-28 07:07:22', NULL, NULL);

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_negara`
--

INSERT INTO `tbl_negara` (`id_negara`, `kode_negara`, `nama_negara`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '62', 'Indonesia', '2019-10-07 02:53:29', 1, '2019-10-07 02:53:29', NULL);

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_organisasi`
--

INSERT INTO `tbl_organisasi` (`id_organisasi`, `kode_organisasi`, `nama_organisasi`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '123', 'demo nm', '2019-10-08 03:04:56', 1, '2019-10-08 03:04:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_parameter`
--

CREATE TABLE `tbl_parameter` (
  `id_param` int(11) NOT NULL,
  `param` varchar(255) NOT NULL,
  `val` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_parameter`
--

INSERT INTO `tbl_parameter` (`id_param`, `param`, `val`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 'USD', '20000', '2019-10-09 14:39:53', 1, '2019-10-09 14:39:53', NULL);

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `id_negara` int(11) NOT NULL,
  `id_provinsi` int(11) NOT NULL,
  `id_kabupaten` int(11) NOT NULL,
  `type` enum('individu','student','perusahaan') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_pelanggan`
--

INSERT INTO `tbl_pelanggan` (`id_pelanggan`, `kode_pelanggan`, `nama_pelanggan`, `NIK`, `file_ktp`, `emails`, `hp`, `alamat`, `jp`, `pass_word`, `created_at`, `created_by`, `updated_at`, `deleted_at`, `id_negara`, `id_provinsi`, `id_kabupaten`, `type`) VALUES
(1, '', 'sarwo demo', '21212', 'sarwo demo.png', 'sarwo.jowo@gmail.com', '081210212462', 'demo', 0, '$2y$10$OSpUqrxLsBUB1fVnJPNulOHD5HuAWQh3OoXFmuK0u78', '2019-10-27 18:21:06', 0, '2019-11-18 12:48:21', '2019-11-03 20:57:17', 0, 0, 0, NULL),
(2, 'KODE1234', 'Hanaya', '123456', 'Hanaya.jpg', 'hanaya@mail.com', '081384179889', 'Jalan Margonda Raya Gang STM Mandiri RT 04/09 No. 102', 0, '$2y$10$OOBWgJ1.j.bs2du1KU7ss.NIKJAKCHKkul9nkB1dP2I', '2019-10-27 21:14:49', 0, '2019-11-18 12:48:15', NULL, 0, 0, 0, NULL),
(3, 'KODE12345', 'Agra', '12345', 'uploads/Agra.jpeg', 'agra@mail.com', '0856', 'depok', 1, '$2y$10$4pa1lm4AcG2hXYf7mK9vauG24MxftPtrj803TVJWvMM', '2019-10-27 21:22:32', 0, '2019-11-03 13:56:46', NULL, 0, 0, 0, NULL),
(5, '', 'pelangggan 5', 'pelangggan 2', 'uploads/pelangggan 5.JPG', 'sarwo.jowo2@gmail.com', '08121032323', 'tetsing aja', 0, '$2y$10$5qE/.i9cKWWflARwP.QGL.pe3pxLt30Qxw9HUX2H58x', '2019-10-28 04:49:38', 0, '2019-11-03 13:57:23', '2019-11-03 20:57:23', 0, 0, 0, NULL),
(6, '', 'sarwo jowo', '1111111111', 'uploads/sarwo jowo.JPG', 'sarwo@mercusuar.ac.id', '081210212462', 'cluster alam semai, Pondok Gede', 0, '$2y$10$SbmrHgyIj5XF4oFFZd/M3ucL6PXlz3hcWJb3HPPDbQP', '2019-11-03 10:07:51', 0, '2019-11-03 13:57:34', '2019-11-03 20:57:34', 0, 0, 0, NULL),
(7, '', 'SARWO', '21212121212', 'uploads/SARWO.JPG', 'sarwo@mercusuar.ac.id', '081210212462', 'Cluster Alam Semai, Pondok Gede', 0, '$2y$10$p1cXPqmEbOZ6BMlQjZ9hvutoNgoZbsGeJCWTh0vxteQ', '2019-11-03 10:10:03', 0, '2019-11-03 13:57:40', '2019-11-03 20:57:40', 0, 0, 0, NULL),
(8, '', 'SARWO', '21212121212', 'uploads/SARWO.JPG', 'sarwo@mercusuar.ac.id', '081210212462', 'Cluster Alam Semai, Pondok Gede', 0, '$2y$10$H5xCJsAbXJakyRxKkzEvBeEwxLCZorwhh9oUUU3JblQ', '2019-11-03 10:11:13', 0, '2019-11-03 13:57:09', '2019-11-03 20:57:09', 0, 0, 0, NULL),
(9, 'KDPEL9512', 'Gilang Agradiputra', '327605132818129', 'Gilang Agradiputra.jpg', 'kaguya0@gmail.com', '081308130813', 'Depokk', 0, '$2y$10$kaGzo/ihy2L9QO3eDsXExeM9KcshowIQLmWLDteBuOB', '2019-11-05 19:27:17', 0, '2019-11-29 08:11:55', NULL, 0, 0, 0, 'student'),
(10, 'KDPEL9513', 'Willy Derbyanto', '10294036111111', 'Willy Derbyanto.PNG', 'derbyanto@gmail.com', '081222917700', 'Jl. Rinjani 3 No. 16 Kota Bandung', 1, '$2y$10$I7MACWGz0ZIqeaKtBDHkuOcAI3SJKGAiIu7sKHxm1bb', '2019-11-13 00:12:35', 0, '2019-11-18 02:56:07', NULL, 0, 0, 0, NULL),
(11, '', 'zurlaini', '131313131313131313', 'zurlaini.png', 'ilen@gmail.com', '08121212121212', 'demo test', 0, '$2y$10$MEE1xEDuzO93.RoW8m9C6e0cQG7T7jTiQ1mJDXp/g4w', '2019-11-13 12:12:05', 0, '2019-11-18 12:48:45', NULL, 0, 0, 0, NULL),
(12, '', 'demo 6', '2121212', 'demo 6.jpg', '', '0812121212', 'jakarta', 0, '$2y$10$CI2knYtq1M87obtuWvMG2.XE9yaSWg6xvWIkKyWsLsf', '2019-11-18 21:05:28', 0, '2019-11-18 14:05:28', NULL, 0, 0, 0, NULL),
(13, '', 'demo 6', '2121212', 'demo 6.jpg', '', '0812121212', 'jakarta', 0, '$2y$10$uEcHQWH1vxuM6O/a3DSyZOvT0y05MqryzwjYdZleCiV', '2019-11-18 21:07:22', 0, '2019-11-18 14:07:22', NULL, 0, 0, 0, NULL),
(14, '', 'demo  pelanggan', '212121212', 'demo  pelanggan.JPG', '', '0812232323233', 'demo', 0, '$2y$10$pIw.ShHmVl9euifINr80h.h.p..RiOURttY57JIcZCt', '2019-11-18 21:27:43', 0, '2019-11-18 14:27:43', NULL, 0, 0, 0, NULL),
(15, '', 'qeqewewewe', '1131313', 'qeqewewewe.JPG', '', '221212', 'sasasa', 0, '$2y$10$wvUxq8KGqmsCANKsofqyAezECk62AUIga3BaQASmasY', '2019-11-26 22:35:29', 0, '2019-11-26 15:35:29', NULL, 0, 0, 0, ''),
(16, '', 'asasas', '121212', 'asasas.jpg', '', '0821212', 'asasas', 0, '$2y$10$jKp2eOFsHa8/cyGJCixzGO7rl3FrslNEdELE8S3FnD8', '2019-11-26 22:37:54', 0, '2019-11-26 15:37:54', NULL, 0, 0, 0, ''),
(17, '', 'demoasasas', '2121212', 'demoasasas.JPG', 'sarwo.jow2owww@gmail.com', '244242', 'dadadad', 0, '$2y$10$9vofrltRfA/zsHHDLW/Ii.tMm1MqjrpJn78Zh1yYCyW', '2019-11-26 22:44:04', 0, '2019-11-26 15:44:04', NULL, 0, 0, 0, ''),
(18, '', 'demooo', '121212', 'demooo.JPG', 'sarwo.sssjow2ow122ss@gmail.com', '082121212', 'sqwqwq', 0, '$2y$10$mG4DJ8d97P2r.pZbRY43Y.WRyh7sZP/4xeUuhsfCY0j', '2019-11-26 22:45:07', 0, '2019-11-26 15:45:07', NULL, 0, 0, 0, '');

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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_provinsi`
--

INSERT INTO `tbl_provinsi` (`id_provinsi`, `id_negara`, `kode_provinsi`, `nama_provinsi`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, 1, '11', 'demo', '2019-10-07 02:54:05', 1, '2019-11-14 04:14:55', '2019-11-14 11:14:55'),
(2, 1, '11', 'Aceh', '2019-11-14 11:15:04', 1, '2019-11-14 04:15:04', NULL),
(3, 1, '32', 'Jawa Barat', '2019-11-14 11:15:42', 1, '2019-11-14 04:15:42', NULL),
(4, 1, '31', 'DKI Jakarta', '2019-11-14 11:16:02', 1, '2019-11-14 04:16:02', NULL),
(5, 1, '61', 'Kalimantan Barat', '2019-11-14 11:16:26', 1, '2019-11-14 04:16:26', NULL),
(6, 1, '73', 'Sulawesi Selatan', '2019-11-14 11:17:01', 1, '2019-11-14 04:17:01', NULL),
(7, 1, '91', 'Papua', '2019-11-14 11:18:07', 1, '2019-11-14 04:18:07', NULL),
(35, 1, '82', 'MALUKU', '2019-11-27 07:56:19', 1, '2019-11-27 00:56:19', NULL);