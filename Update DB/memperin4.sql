
--
-- Table structure for table `tbl_satuankerja`
--

CREATE TABLE `tbl_satuankerja` (
  `id_satker` int(11) NOT NULL,
  `kode_satker` varchar(24) NOT NULL,
  `nama_satker` varchar(64) NOT NULL,
  `singkatan` varchar(25) NOT NULL,
  `keuangan` varchar(25) NOT NULL,
  `created_at` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_satuankerja`
--

INSERT INTO `tbl_satuankerja` (`id_satker`, `kode_satker`, `nama_satker`, `singkatan`, `keuangan`, `created_at`, `created_by`, `updated_at`, `deleted_at`) VALUES
(1, '1.01', 'Balai Riset dan Standardisasi Industri Aceh', 'Aceh', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(2, '1.02', 'Balai Riset dan Standardisasi Industri Medan', 'Medan', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(3, '1.03', 'Balai Riset dan Standardisasi Industri Padang', 'Padang', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(4, '1.04', 'Balai Riset dan Standardisasi Industri Palembang', 'Palembang', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(5, '1.05', 'Balai Riset dan Standardisasi Industri Lampung', 'Lampung', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(6, '1.06', 'Balai Riset dan Standardisasi Industri Manado', 'Manado', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(7, '1.07', 'Balai Riset dan Standardisasi Industri Surabaya ', 'Surabaya', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(8, '1.08', 'Balai Riset dan Standardisasi Industri Samarinda ', 'Samarinda', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(9, '1.09', 'Balai Riset dan Standardisasi Industri Pontianak ', 'Pontianak', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(10, '1.10', 'Balai Riset dan Standardisasi Industri Banjarbaru ', 'Banjarbaru', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(11, '1.11', 'Balai Riset dan Standardisasi Industri Ambon ', 'Ambon', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(12, '2.01', 'Balai Besar Pulp dan Kertas (BBPK)', 'BBPK', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(13, '2.02', 'Balai Besar Agro (BBIA)', 'BBIA', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(14, '2.03', 'Balai Besar Industri Hasil Perkebunan (BBIHP)', 'BBIHP', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(15, '2.04', 'Balai Besar Kerajinan dan Batik (BBKB)', 'BBKB', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL),
(16, '2.05', 'Balai Besar Teknologi Pencegahan dan Pencemaran Industri (BBTPPI', 'BBTPPI', 'PNBP', '0000-00-00 00:00:00', 0, '2019-11-12 04:45:40', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_tarif_kemenkeu`
--

CREATE TABLE `tbl_tarif_kemenkeu` (
  `id_tarif` int(11) NOT NULL,
  `kddept` int(11) NOT NULL DEFAULT 0,
  `kdpp` int(11) NOT NULL DEFAULT 0,
  `kdtarif` int(11) NOT NULL DEFAULT 0,
  `kdmu` int(11) NOT NULL DEFAULT 0,
  `kode_level` varchar(24) NOT NULL,
  `kdtarifmpn` varchar(24) NOT NULL,
  `uraian` text NOT NULL,
  `satuan` varchar(24) NOT NULL,
  `jml_tarif` int(11) NOT NULL DEFAULT 0,
  `catatan` varchar(250) NOT NULL,
  `psntarif` int(11) NOT NULL DEFAULT 0,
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
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_by` int(11) DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_tarif_kemenkeu`
--

--
-- Table structure for table `tbl_uji_kalibrasi`
--

CREATE TABLE `tbl_uji_kalibrasi` (
  `id_pengajuan` int(11) NOT NULL,
  `kode_booking` int(11) DEFAULT NULL,
  `id_jenis_pengujian` int(11) DEFAULT NULL,
  `id_satker` int(11) DEFAULT NULL,
  `lunas` int(1) DEFAULT NULL,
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
  `qty_pengujian` varchar(12) NOT NULL,
  `ket_pengujian` text DEFAULT NULL,
  `uraian_pengujian` text DEFAULT NULL,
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
  `next_role` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbl_uji_kalibrasi`
--

INSERT INTO `tbl_uji_kalibrasi` (`id_pengajuan`, `kode_booking`, `id_jenis_pengujian`, `id_satker`, `lunas`, `id_kontak_pengusul`, `nama_kontak_pengusul`, `no_berita_acara`, `alamat_kontak_pengusul`, `hp_pengusul`, `email_pengusul`, `company_pengusul`, `id_negara`, `id_provinsi`, `id_kabupaten`, `alamat_company_pengusul`, `phone_company_pengusul`, `tgl_pengujian`, `sample_pengujian`, `sample_oleh`, `merek_sample`, `qty_pengujian`, `ket_pengujian`, `uraian_pengujian`, `company_biaya`, `alamat_company_biaya`, `company_laporan`, `alamat_company_laporan`, `pernyataan_perubahan`, `bahasa`, `sisa_sample`, `pernyataan_setuju`, `status`, `status_date`, `status_by`, `next_urutan`, `jml_approver`, `next_role`, `created_at`, `updated_at`, `created_by`) VALUES
(42, NULL, 1, 1, NULL, 9, 'Gilang Agradiputra', '', 'Depokk', '081308130813', 'kaguya0@gmail.com', 'Astragraphia IT', 1, 2, 3, 'Jl Kramat Raya No 43', '0812 102 124 62', '2019-12-01', 'Demo', 'Pelanggan', 'Demo', '2', 'Demo', 'Demo', 'Demo', 'Demo', 'Demo', NULL, 0, 1, 1, 0, 4, NULL, 30, 0, 0, 25, '2019-12-01 12:37:13', '2019-12-01 08:43:32', 20),
(43, NULL, 1, 1, NULL, 9, 'Gilang Agradiputra', '', 'Depokk', '081308130813', 'kaguya0@gmail.com', 'Torche Indonesia', 1, 2, 1, '', 'Bandung', '2019-12-31', 'Air Minum', 'Pelanggan', 'Aqui', '2', 'Aqui air minum kedua', 'Aqui air minum kedua', 'Torche indonesia', 'Bandung', '', NULL, 0, 1, 1, 0, 1, NULL, NULL, 1, 1, 25, '2019-12-01 12:59:17', '2019-12-01 06:01:51', 20),
(44, NULL, 1, 1, 1, 9, 'Gilang Agradiputra', '', 'Depokk', '081308130813', 'kaguya0@gmail.com', 'Xxxx', 1, 2, 3, 'demo asli', '08122121212', '2019-12-24', '-', 'Pelanggan', '-', '2', 'vxvxv', 'xxv', 'xvxv', 'vxv', 'vxv', NULL, 0, 1, 1, 0, 4, NULL, 30, 0, 0, 25, '2019-12-01 14:42:44', '2019-12-01 08:40:06', 20);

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
  `hasil_analisa` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tbl_uji_parameter`
--

INSERT INTO `tbl_uji_parameter` (`id`, `id_pengajuan`, `id_parameter_uji`, `kriteria_uji`, `tarif_kriteria_uji`, `id_analis`, `hasil_analisa`, `created_at`, `updated_at`, `deleted_at`, `created_by`) VALUES
(4, 11, 4, 'Kekeruhan', 2000, NULL, NULL, '2019-11-27 14:59:13', '2019-11-27 07:59:13', NULL, 20),
(5, 35, 102, 'Angka Lempeng Total', 2000, 10, NULL, '2019-11-28 16:38:04', '2019-11-28 09:38:04', NULL, 20),
(6, 35, 103, 'Coliform', 2000, 10, NULL, '2019-11-28 16:38:04', '2019-11-28 09:38:04', NULL, 20),
(7, 35, 104, 'Pseudomonas aeroginosa', 2000, 10, NULL, '2019-11-28 16:38:04', '2019-11-28 09:38:04', NULL, 20),
(8, 33, 27, 'Nitrogen', 2000, 10, NULL, '2019-11-28 16:41:03', '2019-11-28 09:41:03', NULL, 20),
(9, 33, 28, 'Kadar Air', 2000, 10, NULL, '2019-11-28 16:41:03', '2019-11-28 09:41:03', NULL, 20),
(10, 33, 29, 'Kadar Biuret', 2000, 10, NULL, '2019-11-28 16:41:03', '2019-11-28 09:41:03', NULL, 20),
(11, 28, 56, 'Kadar Air', 2000, 10, NULL, '2019-11-28 17:58:04', '2019-11-28 10:58:04', NULL, 20),
(12, 28, 57, 'Kadar Abu', 2000, 10, NULL, '2019-11-28 17:58:04', '2019-11-28 10:58:04', NULL, 20),
(13, 28, 58, 'Kealkalian Abu', 2000, 10, NULL, '2019-11-28 17:58:04', '2019-11-28 10:58:04', NULL, 20),
(14, 38, 96, 'Kuat Tekan (3, 7, 28 hari)', 2000, 10, NULL, '2019-11-28 18:21:32', '2019-11-28 11:21:32', '2019-11-28 18:21:42', 20),
(15, 38, 97, 'Kehalusan (Blaine)', 2000, 10, NULL, '2019-11-28 18:21:32', '2019-11-28 11:21:32', NULL, 20),
(16, 38, 98, 'Konsistensi Normal', 2000, 10, NULL, '2019-11-28 18:21:32', '2019-11-28 11:21:32', NULL, 20),
(17, 40, 1, 'Bau', 2000, 10, NULL, '2019-11-28 18:44:39', '2019-11-28 11:44:39', '2019-11-29 16:31:53', 20),
(18, 40, 56, 'Kadar Air', 2000, 10, NULL, '2019-11-28 18:45:11', '2019-11-28 11:45:11', '2019-11-29 16:31:58', 20),
(19, 40, 57, 'Kadar Abu', 2000, 10, NULL, '2019-11-28 18:45:11', '2019-11-28 11:45:11', '2019-11-28 18:46:14', 20),
(20, 40, 81, 'Warna', 2000, 10, NULL, '2019-11-28 18:46:31', '2019-11-28 11:46:31', '2019-11-29 16:32:03', 20),
(21, 40, 83, 'Indeks Bias', 2000, 10, NULL, '2019-11-28 18:46:31', '2019-11-28 11:46:31', '2019-11-28 18:46:39', 20),
(22, 44, 27, 'Nitrogen', 2000, 10, NULL, '2019-11-29 07:29:36', '2019-11-29 00:29:36', NULL, 20),
(23, 44, 28, 'Kadar Air', 2000, 10, NULL, '2019-11-29 07:29:36', '2019-11-29 00:29:36', NULL, 20),
(24, 45, 2, 'Rasa', 2000, 10, NULL, '2019-11-29 09:45:50', '2019-11-29 02:45:50', NULL, 20),
(25, 45, 50, 'Bagian Tak Larut', 2000, 10, NULL, '2019-11-29 09:46:03', '2019-11-29 02:46:03', NULL, 20),
(26, 39, 48, 'SiO2', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', '2019-11-29 16:13:29', 20),
(27, 39, 49, 'SO3', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', '2019-11-29 16:13:34', 20),
(28, 39, 50, 'Bagian Tak Larut', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', '2019-11-29 16:13:40', 20),
(29, 39, 51, 'Hilang Pijar', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', NULL, 20),
(30, 39, 52, 'Fe2O3', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', NULL, 20),
(31, 39, 53, 'MgO', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', NULL, 20),
(32, 39, 54, 'CaO', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', NULL, 20),
(33, 39, 55, 'Al2O3', 2000, 10, NULL, '2019-11-29 15:20:31', '2019-11-29 08:20:31', NULL, 20),
(34, 39, 48, 'SiO2', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', NULL, 20),
(35, 39, 49, 'SO3', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', NULL, 20),
(36, 39, 50, 'Bagian Tak Larut', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', NULL, 20),
(37, 39, 51, 'Hilang Pijar', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', NULL, 20),
(38, 39, 52, 'Fe2O3', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', NULL, 20),
(39, 39, 53, 'MgO', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', '2019-11-29 16:14:10', 20),
(40, 39, 54, 'CaO', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', '2019-11-29 16:14:04', 20),
(41, 39, 55, 'Al2O3', 2000, 10, NULL, '2019-11-29 15:20:47', '2019-11-29 08:20:47', '2019-11-29 16:13:52', 20),
(42, 40, 102, 'Angka Lempeng Total', 2000, 10, NULL, '2019-11-29 16:32:17', '2019-11-29 09:32:17', NULL, 20),
(43, 40, 103, 'Coliform', 2000, 10, NULL, '2019-11-29 16:32:17', '2019-11-29 09:32:17', NULL, 20),
(44, 40, 104, 'Pseudomonas aeroginosa', 2000, 10, NULL, '2019-11-29 16:32:17', '2019-11-29 09:32:17', NULL, 20),
(45, 41, 7, 'Zat Organik (KMnO4)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(46, 41, 8, 'Nitrat (Sebagai NO3)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(47, 41, 9, 'Nitrit (Sebagai NO2)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(48, 41, 10, 'Amonium (NH4)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(49, 41, 11, 'Sulfat (SO4)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(50, 41, 12, 'Klorida (Cl)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(51, 41, 13, 'Fluorida (F)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(52, 41, 14, 'Sianida (CN)*', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(53, 41, 15, 'Besi (Fe)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(54, 41, 16, 'Mangan (Mn)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(55, 41, 17, 'Klor bebas (Cl2)*', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(56, 41, 18, 'Kromium (Cr)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(57, 41, 19, 'Barium (Ba)', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(58, 41, 20, 'Boron (B)*', 2000, 10, NULL, '2019-11-29 16:49:28', '2019-11-29 09:49:28', NULL, 20),
(59, 42, 1, 'Bau', 2000, 10, NULL, '2019-12-01 12:37:31', '2019-12-01 05:37:31', NULL, 20),
(60, 42, 2, 'Rasa', 2000, 10, NULL, '2019-12-01 12:37:31', '2019-12-01 05:37:31', NULL, 20),
(61, 42, 89, 'Warna', 2000, 10, NULL, '2019-12-01 12:38:18', '2019-12-01 05:38:18', NULL, 20),
(62, 42, 90, 'Bau', 2000, 10, NULL, '2019-12-01 12:38:18', '2019-12-01 05:38:18', NULL, 20),
(63, 43, 1, 'Bau', 2000, 10, NULL, '2019-12-01 12:59:28', '2019-12-01 05:59:28', NULL, 20),
(64, 43, 2, 'Rasa', 2000, 10, NULL, '2019-12-01 12:59:28', '2019-12-01 05:59:28', NULL, 20),
(65, 44, 1, 'Bau', 2000, 10, NULL, '2019-12-01 14:43:22', '2019-12-01 07:43:22', NULL, 20);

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
  `id_layanan` int(11) DEFAULT 0,
  `nama_layanan` varchar(50) DEFAULT NULL,
  `tarif_layanan` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `uji_parameter`
--

INSERT INTO `uji_parameter` (`id`, `id_lab`, `kriteria_uji`, `metode_uji`, `tarif_kriteria_uji`, `alat_uji_utama`, `id_analis`, `wajib_sni`, `id_layanan`, `nama_layanan`, `tarif_layanan`, `created_at`, `updated_at`, `deleted_at`, `created_by`, `updated_by`) VALUES
(1, 13, 'Bau', 'SNI 3554 : 2015', 2000, '-', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(2, 13, 'Rasa', 'SNI 3554 : 2015', 2000, '-', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(3, 13, 'Warna', 'SNI 3554 : 2015', 2000, 'Tabung Nesler', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(4, 13, 'pH', 'SNI 3554 : 2015', 2000, 'pH Meter', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(5, 13, 'Kekeruhan', 'SNI 3554 : 2015', 2000, 'Turbidimeter', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(6, 13, 'Zat Terlarut', 'SNI 3554 : 2015', 2000, 'Oven', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(7, 13, 'Zat Organik (KMnO4)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(8, 13, 'Nitrat (Sebagai NO3)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(9, 13, 'Nitrit (Sebagai NO2)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(10, 13, 'Amonium (NH4)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(11, 13, 'Sulfat (SO4)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(12, 13, 'Klorida (Cl)', 'SNI 3554 : 2015', 2000, 'Buret', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(13, 13, 'Fluorida (F)', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(14, 13, 'Sianida (CN)*', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(15, 13, 'Besi (Fe)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(16, 13, 'Mangan (Mn)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(17, 13, 'Klor bebas (Cl2)*', 'SNI 3554 : 2015', 2000, 'Spektrofotometer', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(18, 13, 'Kromium (Cr)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(19, 13, 'Barium (Ba)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(20, 13, 'Boron (B)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(21, 13, 'Selenium (Se)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(22, 13, 'Timbal (Pb)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(23, 13, 'Tembaga (Cu)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(24, 13, 'Kadmium (Cd)', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(25, 13, 'Raksa (Hg)*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(26, 13, 'Cemaran Arsen*', 'SNI 3554 : 2015', 2000, 'AAS', 10, 'Y', 3, 'SNI AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(27, 13, 'Nitrogen ', 'SNI 2801 : 2010', 2000, 'Kjeldahl Distillation Apparatus', 10, 'Y', 4, 'PUPUK UREA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(28, 13, 'Kadar Air', 'SNI 2801 : 2010', 2000, 'Karl Fischer', 10, 'Y', 4, 'PUPUK UREA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(29, 13, 'Kadar Biuret', 'SNI 2801 : 2010', 2000, 'Spektrofotometer', 10, 'Y', 4, 'PUPUK UREA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(30, 13, 'Ukuran Butiran', 'SNI 2801 : 2010', 2000, 'Shieve Shaker', 10, 'Y', 4, 'PUPUK UREA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(31, 13, 'Ukuran Granular', 'SNI 2801 : 2010', 2000, 'Shieve Shaker', 10, 'Y', 4, 'PUPUK UREA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(32, 13, 'Nitrogen ', 'SNI 2803 : 2012', 2000, 'Kjeldahl Distillation Apparatus', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(33, 13, 'Fosfor total (P2O5)', 'SNI 2803 : 2012', 2000, 'Spektrofotometer', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(34, 13, 'Kalium (sebagai K2O)', 'SNI 2803 : 2012', 2000, 'AAS', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(35, 13, 'Kadar air', 'SNI 2803 : 2012', 2000, 'Karl Fischer', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(36, 13, 'Merkuri (Hg)', 'SNI 2803 : 2012', 2000, 'AAS', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(37, 13, 'Timbal (Pb)', 'SNI 2803 : 2012', 2000, 'AAS', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(38, 13, 'Kadmium (Cd)', 'SNI 2803 : 2012', 2000, 'AAS', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(39, 13, 'Arsenik (As)', 'SNI 2803 : 2012', 2000, 'AAS', 10, 'Y', 6, 'PUPUK NPK PADAT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(40, 13, 'Kadar Air', 'SNI 3556 : 2010', 2000, 'Oven', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(41, 13, 'Kadar NaCl', 'SNI 3556 : 2010', 2000, 'Buret', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(42, 13, 'Bagian Tak Larut Dalam Air', 'SNI 3556 : 2010', 2000, 'Oven', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(43, 13, 'Kadar Iodium (KIO3)', 'SNI 3556 : 2010', 2000, 'Buret', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(44, 13, 'Timbal (Pb)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(45, 13, 'Kadmium (Cd)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(46, 13, 'Arsenik (As)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(47, 13, 'Merkuri (Hg)', 'SNI 3556 : 2010', 2000, 'AAS', 10, 'Y', 7, 'GARAM KONSUMSI BERYODIUM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(48, 13, 'SiO2', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(49, 13, 'SO3', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(50, 13, 'Bagian Tak Larut', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(51, 13, 'Hilang Pijar', 'SNI 2049 : 2015', 2000, 'Furnace', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(52, 13, 'Fe2O3', 'SNI 2049 : 2015', 2000, 'Neraca Analitis', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(53, 13, 'MgO', 'SNI 2049 : 2015', 2000, 'Neraca Analitis', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(54, 13, 'CaO', 'SNI 2049 : 2015', 2000, 'Buret', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(55, 13, 'Al2O3', 'SNI 2049 : 2015', 2000, 'Buret', 10, 'Y', 8, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(56, 13, 'Kadar Air', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(57, 13, 'Kadar Abu', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(58, 13, 'Kealkalian Abu', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(59, 13, 'Protein', 'SNI 01-2891-1992', 2000, 'Kjeldahl Distillation Apparatus', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(60, 13, 'Lemak', 'SNI 01-2891-1992', 2000, 'Soxhlet', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(61, 13, 'Karbohidrat', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(62, 13, 'Serat Kasar', 'SNI 01-2891-1992', 2000, 'Fibertherm', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(63, 13, 'Bagian Tak Larut Dalam Air', 'SNI 01-2891-1992', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(64, 13, 'NaCl', 'SNI 01-2891-1992', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(65, 13, 'pH', 'SNI 01-2891-1992', 2000, 'pH Meter', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(66, 13, 'Bobot Jenis', 'SNI 01-2891-1992', 2000, 'Neraca Analitis', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(67, 13, 'Bau', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(68, 13, 'Rasa', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(69, 13, 'Warna', 'SNI 01-3542-2004', 2000, '-', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(70, 13, 'Kadar Air', 'SNI 01-3542-2004', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(71, 13, 'Kadar Abu', 'SNI 01-3542-2004', 2000, 'Furnace', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(72, 13, 'Kealkalian Abu', 'SNI 01-3542-2004', 2000, 'Buret', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(73, 13, 'Sari Kopi', 'SNI 01-3542-2004', 2000, 'Oven', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(74, 13, 'Kafein', 'SNI 01-3542-2004', 2000, 'HPLC', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(75, 13, 'Timbal (Pb)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(76, 13, 'Tembaga (Cu)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(77, 13, 'Seng (Zn)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(78, 13, 'Timah (Sn)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(79, 13, 'Merkuri (Hg)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(80, 13, 'Arsenik (As)', 'SNI 01-3542-2004', 2000, 'AAS', 10, 'N', 9, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(81, 13, 'Warna', 'SNI 06-2385-2006', 2000, '-', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(82, 13, 'Bobot Jenis', 'SNI 06-2385-2006', 2000, 'Neraca Analitis', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(83, 13, 'Indeks Bias', 'SNI 06-2385-2006', 2000, 'Refraktometer', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(84, 13, 'Kelarutan Dalam Alkohol', 'SNI 06-2385-2006', 2000, 'Tabung Nesler', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(85, 13, 'Bilangan Asam', 'SNI 06-2385-2006', 2000, 'Buret', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(86, 13, 'Bilangan Ester', 'SNI 06-2385-2006', 2000, 'Buret', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(87, 13, 'Patchouli Alcohol', 'GCMS', 2000, 'GCMS', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(88, 13, 'Besi (Fe)', 'SNI 06-2385-2006', 2000, 'AAS', 10, 'N', 10, 'MINYAK NILAM', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(89, 13, 'Warna', 'SNI 06-2388-2006', 2000, '-', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(90, 13, 'Bau', 'SNI 06-2388-2006', 2000, '-', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(91, 13, 'Bobot Jenis', 'SNI 06-2388-2006', 2000, 'Neraca Analitis', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(92, 13, 'Indeks Bias', 'SNI 06-2388-2006', 2000, 'Refraktometer', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(93, 13, 'Kelarutan Dalam Alkohol', 'SNI 06-2388-2006', 2000, 'Tabung Nesler', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(94, 13, 'Sisa Penguapan', 'SNI 06-2388-2006', 2000, 'Penangas Air', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(95, 13, 'Miristisin', 'GCMS', 2000, 'GCMS', 10, 'N', 11, 'MINYAK PALA', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(96, 14, 'Kuat Tekan (3, 7, 28 hari)', 'SNI 2049 : 2015', 2000, 'Compression Frame', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(97, 14, 'Kehalusan (Blaine)', 'SNI 2049 : 2015', 2000, 'Blaine Apparatus', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(98, 14, 'Konsistensi Normal', 'SNI 2049 : 2015', 2000, 'Mixer', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(99, 14, 'Waktu Pengikatan', 'SNI 2049 : 2015', 2000, 'Stopwatch', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(100, 14, 'Kekekalan Bentuk', 'SNI 2049 : 2015', 2000, 'Autoclave', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(101, 14, 'Pengikatan Semu', 'SNI 2049 : 2015', 2000, 'Stopwatch', 10, 'Y', 12, 'SEMEN PORTLAND', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(102, 15, 'Angka Lempeng Total', 'SNI 3554 : 2015', 2000, 'Inkubator', 10, 'Y', 13, 'AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(103, 15, 'Coliform', 'SNI 3554 : 2015', 2000, 'Membran Filter', 10, 'Y', 13, 'AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(104, 15, 'Pseudomonas aeroginosa', 'SNI 3554 : 2015', 2000, 'Membran Filter', 10, 'Y', 13, 'AMDK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(105, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 14, 'AIR LIMBAH DOMESTIK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(106, 15, 'Total Coliform', 'Standar Method 9221, 2017', 2000, 'Inkubator', 10, 'N', 15, 'AIR LIMBAH', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(107, 15, 'Fecal Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 16, 'AIR PERMUKAAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(108, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 16, 'AIR PERMUKAAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(109, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 17, 'AIR LAUT', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(110, 15, 'E Coli', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 18, 'AIR BERSIH', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(111, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 18, 'AIR BERSIH', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(112, 15, 'Kapang', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(113, 15, 'Khamir', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(114, 15, 'Angka Lempeng Total', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(115, 15, 'Salmonella', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(116, 15, 'Total Coliform', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(117, 15, 'E Coli', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 19, 'MAKANAN DAN MINUMAN', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(118, 15, 'Angka Lempeng Total', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 20, 'KOPI BUBUK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL),
(119, 15, 'Kapang', 'SNI 01-2897-1992', 2000, 'Inkubator', 10, 'N', 20, 'KOPI BUBUK', 2500000, NULL, '2019-11-28 08:14:13', NULL, NULL, NULL);

-- --------------------------------------------------------
