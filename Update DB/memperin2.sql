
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
  `_pass` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) DEFAULT 0,
  `level` int(11) DEFAULT 0,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `akses` enum('admin','adminsatker','pengguna','analis','cs','pjt','koorlab') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pengguna',
  `activation_code` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `_pass`, `status`, `level`, `remember_token`, `created_at`, `updated_at`, `deleted_at`, `akses`, `activation_code`) VALUES
(1, 'Admin', 'admin', 'sarwo.jowo@gmail.com', NULL, '$2y$10$oIJu22oasd1HtG6nAWZ9M.UkcciyjcOPi9zU/iUdgR6bfhoOu6/.O', 'eyJpdiI6IjBoWkIyek12Zml2bEtGTlJMMXJtV1E9PSIsInZhbHVlIjoiZm9OVWFkTW1OTGk2Nnh5ZXpLZSt6UT09IiwibWFjIjoiMDYxN2FlNWFhNjdmNDc1YjRiMWNmYjQxYjFlZjAzNjEzNDU4YmU2Y2ZlZGVhMTNiY2MxOWU4MTEzOGY1YjRiYyJ9', 1, 1, NULL, '2019-10-01 20:24:55', '2019-10-01 20:24:55', NULL, 'admin', ''),
(2, 'staf1', 'staf', 'test@mail.com', NULL, '$2y$10$/hRjTH9MxtpN4ALOv/Qb..YF5X8b7tKKc/5Y2NTp2toY1lK3f82Xm', 'eyJpdiI6ImtUUUd5bVNzSGhEcmo4b3RqaXJvZEE9PSIsInZhbHVlIjoiWFAxZmcycmIyc0xOcGpmeWFMR2R2dz09IiwibWFjIjoiZmJiNTQ2MTc5NGViZTUzZGJkYjEyZGVhMTc4ZDRlZWVlMjI1YTNjYzBlOWMwNjJjMTdiNWRlNTA4ZGEzNWFjYyJ9', 1, 2, NULL, '2019-10-01 17:00:00', NULL, NULL, 'pengguna', ''),
(3, 'PJTACEH', 'PJTACEH', 'pjt@gmail.com', NULL, '$2y$10$/sdeRdqZ72rAJZVJnAokYutrr5dF56qOi69BFkcdhXNHysPOtJAKy', 'eyJpdiI6ImZrU2liek1rVVwvdjdyN1ljdjdEM2J3PT0iLCJ2YWx1ZSI6IlRoUFpZeFh6ZnhUSHdqTXZ5YmNwNWc9PSIsIm1hYyI6IjQyM2JmNTM0NWE3MTE4ZDYxZTVjMDc2MmY0ZDlkYjI2ZjdiZGYyM2ZmNjI5ZmY3ZDg0ZDJkMTRjNzkyZDFlZGIifQ==', 1, 29, NULL, '2019-10-01 17:00:00', NULL, NULL, 'pjt', ''),
(4, 'teknisiuser', 'teknisiuser', 'sarwo2.jowo@gamil.com', NULL, '$2y$10$QDYzhrZGA0aXgnBjY/J1tev4G3linO5xAyd4l6H6mZ01u3gg9OsFS', 'eyJpdiI6InduUHVkRnB5Nlwva01aQkhjNno3TXVRPT0iLCJ2YWx1ZSI6ImxSVWlTMTZlaUNRMEtnSHNkZnU1Y1E9PSIsIm1hYyI6ImMwMTY2Y2E3ZDYyMDA0OWJiZTk2YTliY2JkMjYwMDBiOTk3OTBiMTgzNmUxYzZlNDM2OGY3MWJiNzc0OWQ5ZjQifQ==', 1, 7, NULL, '2019-10-20 13:18:25', NULL, NULL, 'pengguna', ''),
(5, 'dephead', 'dephead', 'saas@gamil.com', NULL, '$2y$10$VOKlE3g3xBuxw0/rDME2rOds3xPnsQrLwj84m3.3ZGVWLS.Mhqb/a', 'eyJpdiI6IkdiVG9YTkdSTnFFV09pTDBTRlNxNEE9PSIsInZhbHVlIjoiNFB3RXBHUDE4NElUeDlvK2NIbFVCQT09IiwibWFjIjoiN2Y4ZmJkZDQwMDc2OTY1MmNjYWYzMGQxNmQ2MTg0ZjI3NTNkZTFkN2QyZmJlZTNjOWQ3NzczYTg0ZjhlNzI0OSJ9', 1, 4, NULL, '2019-10-20 13:53:51', NULL, '2019-11-18 19:50:26', 'pengguna', ''),
(6, 'Customer Services 001', 'cs001', 'cs001@bppi.go.id', NULL, '$2y$10$oR7Cs3zRkjmZ7SBui04FmOCuGuah2As.V65mVWIwDIc39qPnKTtYG', 'eyJpdiI6Ijk1ZVNib3ZPWkpNdnFNU2tEK3dRRmc9PSIsInZhbHVlIjoiWGZRdm1aSDFLNWJaN3BiVUgxZ1lnZz09IiwibWFjIjoiMjljOWU5NDZhY2M2NWFhZGY2MjgxNmEyYTdjZGFhODBkYzI2NDQzNDYyNzJiNjA2ZDA5YmYzODU5YmE1OWYyZiJ9', 1, 9, NULL, '2019-10-21 00:47:32', NULL, NULL, 'cs', ''),
(7, 'kasie', 'kasie001', 'kasie001@bppi.go.id', NULL, '$2y$10$rs1w.8Gzv5jM4HMzbgInA.l087eWyofG0cWHxWECESIg5wGoI80gS', 'eyJpdiI6InZNT3NzVWl4MFZpRkorbjJpNzlFdkE9PSIsInZhbHVlIjoibk9sZEdrNUszT29neG82OXNJQWZ5Zz09IiwibWFjIjoiYzk2NWUyYzc4ZGVlMWJiZWRmZmU4OWQzNjBlNmQxNWNlMTY1ODRiMTU1NjY1MmVkZjVjOWVhMzVmOGU2ZDQ2NCJ9', 1, 10, NULL, '2019-10-21 00:48:12', NULL, NULL, 'pengguna', ''),
(8, 'Manajer Teknis 001', 'mantek001', 'mantek001@bppi.go.id', NULL, '$2y$10$oFkJ8TUZz98eGxwD9549auGgsY0EUuW.NQp6XRsmUGAJlM5IT/nNa', 'eyJpdiI6ImVSdHVjSEtoVzJjMjdOYzRxblpkeEE9PSIsInZhbHVlIjoiXC94MTN1NFdlSDVyZ1ZkTnVneFNEV2c9PSIsIm1hYyI6ImM5YzQxZTdhM2Y5ZjAwZDNiYTZlZDRmNTJkMDE2NGM3OGViZjc5MGZiN2M0NmY2YzBkNDIzZThjZjllMjgwYWUifQ==', 1, 11, NULL, '2019-10-21 00:49:16', NULL, NULL, 'pengguna', ''),
(9, 'Koordinator Lab 001 ACEH', 'korlabaceh01', 'korlab001@bppi.go.id', NULL, '$2y$10$mjjLUM3g64ncrAaKohKox.I06j9DHfPqOUyf3e4VHl6Q7vllmxuLC', 'eyJpdiI6ImxFZXV3VHllUXN5VDNoNmFtUklTVFE9PSIsInZhbHVlIjoiMURNaEZTNGhmTDZPODZCVk91cXQ0QT09IiwibWFjIjoiOTIwYzgzNTEwM2VhM2Q2ZTQ2MDQ4M2UyOGIwYTEwYmVmOWM1YmQ5MDNkMWJhZDRmMjlkMTYzMWJmODY3MWRkMCJ9', 1, 12, NULL, '2019-10-21 00:49:59', NULL, NULL, 'pengguna', ''),
(10, 'Analis Lab ACEH', 'analislab001', 'analislab@bppi.go.id', NULL, '$2y$10$1O/Kaf9EZK3mFminWP9ToOxKKGj5VTFA1QZ/VIhwJmyPf2u1/kK/C', 'eyJpdiI6ImtUbGcxUGVReWN5QzIwVUdjSGZ3cWc9PSIsInZhbHVlIjoiakV5T09tWW8rRllFdmkxcTNRZVU1Zz09IiwibWFjIjoiYWQyMTM4ZGY3MGRlNTMxYzRjZjEzNTY3NjZmNDBlYjQ5M2Q3MWZiMTIxOWZhMDM2ZjgzNDJhYTVmM2E5OGI5NiJ9', 1, 13, NULL, '2019-10-21 00:50:58', NULL, NULL, 'analis', ''),
(11, 'Analyst ACEH', 'analislab002', 'analistlab002@bppi.go.id', NULL, '$2y$10$OWYOuMv5HHcwmAbpwKo6rO6mXdXKb1/j3YbK/IvrLmuMdFoD4QCLC', 'eyJpdiI6IldQNHUwMmE0NFlrRnRTc2tGNXU4VkE9PSIsInZhbHVlIjoiZkdtS1ZreFZXNFwvb1NzSG00c3pOWGc9PSIsIm1hYyI6IjM4MDJkYjVlNTIxMWUyYTM5Yjc3ZGZjYjMxYTNiZWRmZGVlMGJmMjA3ZTZjOGVhOWEwZDg3YzI3MTMzN2VjZjIifQ==', 1, 13, NULL, '2019-10-21 00:51:49', NULL, NULL, 'analis', ''),
(20, 'Gilang Agradiputra', 'kaguya0@gmail.com', 'kaguya0@gmail.com', NULL, '$2y$10$8LQdtlzLd9DpF.7SQhAA9ehWr9RCkmrxwx4FbQmEYW0.o4BA33fkW', 'eyJpdiI6IngzdU5GUjdoRFgyNEVSK1ZLK2NFcHc9PSIsInZhbHVlIjoicHFcL05FR1RUNWhUQ2JlN3h4QjNFUHc9PSIsIm1hYyI6ImM0MGQ2MzUwYjVhY2IzZWNjOTkxMjUxYzNlNjQ5ZTQ3M2JkNDcxN2Q4YjNhY2IxMmM5YTZmYTMzNWNjNTJiYTEifQ==', 1, 16, NULL, '2019-11-05 12:27:17', '2019-11-05 12:27:17', NULL, 'pengguna', ''),
(21, 'Admin Baristand Industri Aceh', 'admin_aceh', 'admin_aceh@email.com', NULL, '$2y$10$gt8BreyoGOREUjtNXV.mjuL2Nbym5mEcSBvTDgJcBLz74yUukbLjq', 'eyJpdiI6Iks2cnkzejJubEJ3eUY0TTJhOU5Mdnc9PSIsInZhbHVlIjoiTCtUb2FrajN2UGhaOVpqcVFnK2RpZz09IiwibWFjIjoiNzMxNGM0Y2FjOTViYjVlNzlkMzgxNmZjODNkZjM0NWY2MzgyNTM4NzRkZDkxNDZmNThmMGU3ZjQ4NGZlODJiYyJ9', 1, 23, NULL, '2019-11-12 06:19:32', NULL, NULL, 'adminsatker', ''),
(22, 'Willy Derbyanto', 'derbyanto@gmail.com', 'derbyanto@gmail.com', NULL, '$2y$10$I7MACWGz0ZIqeaKtBDHkuOcAI3SJKGAiIu7sKHxm1bbY6Jm8/5u.C', 'eyJpdiI6Im9EZTBiazcrOWh5ZUlidENrQ2ZMYmc9PSIsInZhbHVlIjoiSFJlYkdZdlRtdjJ5TldkSW02UFY2Zz09IiwibWFjIjoiN2I3M2Y0Mjk2YWFkYTJmZmNlMDIzZDM5ZTNmYTBkZDE5NGY5ZWI1NjQ1NjYzMTliNGRjNGUzMWI5MDgzMTIxMyJ9', 1, 16, NULL, '2019-11-12 17:12:35', '2019-11-12 17:12:35', NULL, 'pengguna', ''),
(23, 'zurlaini', 'ilen@gmail.com', 'ilen@gmail.com', NULL, '$2y$10$MEE1xEDuzO93.RoW8m9C6e0cQG7T7jTiQ1mJDXp/g4wghZMqTXWIO', 'eyJpdiI6InpBUmI3eWZnSFJpUW1LOG84RkdnMnc9PSIsInZhbHVlIjoiTUV5N0FQMUtsaWxjd1lDMzFNWTU5dz09IiwibWFjIjoiNWQyMTNmYjIzZDczMWYwODNmMDQxMjAwYWRjN2Q3OWM3ZWE3Y2UxYTQ3Y2NkZWVhNzVhMGRiYTFiMjk1OWY4YyJ9', 1, 16, NULL, '2019-11-13 05:12:05', '2019-11-13 05:12:05', NULL, 'pengguna', ''),
(24, 'demo  pelanggan', 'sarwo2@mercusuar.ac.id', 'sarwo2@mercusuar.ac.id', NULL, '$2y$10$X5NAYisBvEYBl5wXJBjROe5KgVc5fDZf7emBJN4AKnHrNVUJbKzk6', 'eyJpdiI6Inh0NzUzQlN4Rm5VMSttdWRtYnpsdkE9PSIsInZhbHVlIjoiMTNUUmFRU1Bxb3d5TmVvSWJTdlFOUT09IiwibWFjIjoiYTkxZTJiOTg3MTMzMDc3YmFjNTY4ZGNlMjRjYjY3NmRlYWFhODk1ZTI0MTdjNWQ0MWFkYTJkZmQwN2MzNWJkNCJ9', 1, 16, NULL, '2019-11-18 14:27:43', '2019-11-18 14:27:43', NULL, 'pengguna', ''),
(25, 'qeqewewewe', 'sarwo.jow2o@gmail.com', 'sarwo.jow2o@gmail.com', NULL, '$2y$10$aSDM5i6eSou97mUEBzGjxu6YiVvR8AqoWYxO87Q1199AnEngOFZ6O', 'eyJpdiI6IlFiZlphUVR3b0lNM1dHTkdiN1A5Nmc9PSIsInZhbHVlIjoiQWRvM2Qxcm5Nd2ZIU253VVU2ZUdMUT09IiwibWFjIjoiNWM3ZTNkODI2NDkyYzRiYmM1ZjYzODAwNDE3YjRlZTkyYjc1ZTA1ZDY1ZTkzZDI2N2Y0OTZkZTM0ODExMDAxMyJ9', 1, 16, NULL, '2019-11-26 15:35:29', '2019-11-26 15:35:29', NULL, 'pengguna', ''),
(26, 'asasas', 'sarwo.jow2owww@gmail.com', 'sarwo.jow2owww@gmail.com', NULL, '$2y$10$pte8BrYRhfDisjkca7D9eebwmdNVL3Eqh/HDuAzp1qS8GlQTOMN02', 'eyJpdiI6InNwZndmdlpUcis2UG1YTzBJbnJFMWc9PSIsInZhbHVlIjoiS29LQTU1bGpmN21xR3B4bHRoT0NiZz09IiwibWFjIjoiMTgyN2M3N2JhMmI3NDMxYThiYjQxMmMwNzU0ZDA1YzlmZDAxYjZkYzIyZDM5M2Y0Mjg1ZDY1Y2YwMTBjZmYwMiJ9', 1, 16, NULL, '2019-11-26 15:37:54', '2019-11-26 15:37:54', NULL, '', ''),
(28, 'demooo', 'sarwo.sssjow2ow122ss@gmail.com', 'sarwo.sssjow2ow122ss@gmail.com', NULL, '$2y$10$7J2kh5mX2xDa80HfRB90n.dAw.giB1YeyzSTvW1n3cRO8vf8A2OZG', 'eyJpdiI6IjdRVjAxTDJhUFJcLytkQ0lFMTdOcW9nPT0iLCJ2YWx1ZSI6IjZBVVE1SlU4bTVPZ2FNckgwenYrNEE9PSIsIm1hYyI6IjM1NzYxYzdjM2JhMjYzM2IxNWE4MTBmZGVkMzY3MzNkNjIyNGJkMDJmNGI3NjI2MmM3ZTYwM2ZiYjM4NjBlOWYifQ==', 1, 16, NULL, '2019-11-26 15:45:07', '2019-11-26 15:45:07', NULL, 'pengguna', ''),
(29, 'Jhoko Pramono', 'staf_aceh', 'jhoko@mail.com', NULL, '$2y$10$z8mGsnRDBFmI0KBdvcKgue4BF5tey25AEAvfxSSGc6KS5sK/MOIdq', 'eyJpdiI6ImhVRTdpUldDSk01UEFGSHJ1RlZcL2pnPT0iLCJ2YWx1ZSI6IktzSkFuNW1XT1NtZVFIVFp6ejlsY0E9PSIsIm1hYyI6IjVmNDNkNjRlMzY2YzNlYzAxZDkxNGViYjg3ODViOWI2NjNkNDcyMWY4Y2ZhNWYyMjcxMmMyMmYwYjdjODI3YjkifQ==', 1, 26, NULL, '2019-11-28 03:01:08', NULL, NULL, 'pengguna', ''),
(30, 'Khalil', 'cs_aceh', 'khalil@mail.com', NULL, '$2y$10$WbiK5gVMOQAoe1HI3relOeNM6mh3BH.I.LkU5dsP7HBs2BNcRL3Z2', 'eyJpdiI6IkZTUjFuXC9xUkNheUVOVVZkd0hNT0x3PT0iLCJ2YWx1ZSI6IlM5bkRHNVl5WFI3Wm81c1JKbmhjb0E9PSIsIm1hYyI6IjRhODU1YmIzNTU4OTExMzlmY2M0MDkzM2QzNzQwYjY0OGYwYjcxN2E4ZTE3ZTM4Y2NkMGM0NzlhZDg4ZjlkZjUifQ==', 1, 25, NULL, '2019-11-28 03:01:58', NULL, NULL, 'cs', ''),
(31, 'Bambank', 'dephead_aceh', 'bambank@mail.com', NULL, '$2y$10$olMmvrV4v4ZkQgTZbR/NNO82AAjDWWAT3VuBql5/rJIxmhTyfT8y6', 'eyJpdiI6IlRvNzQ0UnhjS29aXC9tamd6WFcrXC8xZz09IiwidmFsdWUiOiI4d2IyelVrRVZJSEtLdWdnc1YwUWtBPT0iLCJtYWMiOiI1YWQ3NTEzZmZlYjZmYWFkMzNhNWEyMmFiMjNlZDAxZmEyNDNiODFlODE1YzBjNGU3MjM2OTU2MGY4MjM4ZmY2In0=', 1, 27, NULL, '2019-11-28 03:02:34', NULL, NULL, 'pengguna', ''),
(32, 'Gilang Agradiputra', 'staf2_aceh', 'agradiputra92@gmail.com', NULL, '$2y$10$FcuQ2zMlGlxAKcVsDjcnheej8c0MELq32OLJKyKqJ0awzFIpjBjaa', 'eyJpdiI6IklOdVwvXC9KZjNGK1lNakx2MjNmeE54QT09IiwidmFsdWUiOiJiNHQ1RmhtSWFMZUhmdkhoaUhvWUp3PT0iLCJtYWMiOiIzOThlYmRmM2MzOWQwM2RkMzVhMGI2MGUyMjNlMTFiMjdlNWQ2ZWQyYzYwNGI0NWJjMGYyMTBmZGYxMzQ5Y2Y4In0=', 1, 28, NULL, '2019-11-28 03:38:43', NULL, NULL, 'pengguna', '');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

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
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `FK1_tbl_answer` (`id_answer`),
  ADD KEY `FK2_tbl_question` (`id_question`);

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
-- Indexes for table `tbl_km`
--
ALTER TABLE `tbl_km`
  ADD PRIMARY KEY (`id_km`);

--
-- Indexes for table `tbl_laboratorium`
--
ALTER TABLE `tbl_laboratorium`
  ADD PRIMARY KEY (`id_lab`);

--
-- Indexes for table `tbl_layanan`
--
ALTER TABLE `tbl_layanan`
  ADD PRIMARY KEY (`id_layanan`),
  ADD UNIQUE KEY `tbl_layanan_kode_layanan_unique` (`kode_layanan`);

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
-- Indexes for table `tbl_tarif_kemenkeu`
--
ALTER TABLE `tbl_tarif_kemenkeu`
  ADD PRIMARY KEY (`id_tarif`);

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
-- Indexes for table `uji_parameter`
--
ALTER TABLE `uji_parameter`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `file_uji_kalibrasi`
--
ALTER TABLE `file_uji_kalibrasi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `history_pengajuan`
--
ALTER TABLE `history_pengajuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `inbox`
--
ALTER TABLE `inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `level`
--
ALTER TABLE `level`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `survey`
--
ALTER TABLE `survey`
  MODIFY `id_survey` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `survey_answer`
--
ALTER TABLE `survey_answer`
  MODIFY `id_answer` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `survey_answer_detail`
--
ALTER TABLE `survey_answer_detail`
  MODIFY `id_detail` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `survey_question`
--
ALTER TABLE `survey_question`
  MODIFY `id_question` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `survey_question_choice`
--
ALTER TABLE `survey_question_choice`
  MODIFY `id_sqc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_approval`
--
ALTER TABLE `tbl_approval`
  MODIFY `id_approval` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_biaya_lain`
--
ALTER TABLE `tbl_biaya_lain`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_jenis_pelanggan`
--
ALTER TABLE `tbl_jenis_pelanggan`
  MODIFY `id_jp` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_jns_uji`
--
ALTER TABLE `tbl_jns_uji`
  MODIFY `id_pengujian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_kabupaten`
--
ALTER TABLE `tbl_kabupaten`
  MODIFY `id_kabupaten` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=516;

--
-- AUTO_INCREMENT for table `tbl_kategori_km`
--
ALTER TABLE `tbl_kategori_km`
  MODIFY `id_kat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_km`
--
ALTER TABLE `tbl_km`
  MODIFY `id_km` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_laboratorium`
--
ALTER TABLE `tbl_laboratorium`
  MODIFY `id_lab` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_layanan`
--
ALTER TABLE `tbl_layanan`
  MODIFY `id_layanan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tbl_negara`
--
ALTER TABLE `tbl_negara`
  MODIFY `id_negara` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id_pelanggan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tbl_pengajuan_layanan`
--
ALTER TABLE `tbl_pengajuan_layanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_provinsi`
--
ALTER TABLE `tbl_provinsi`
  MODIFY `id_provinsi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `tbl_satuankerja`
--
ALTER TABLE `tbl_satuankerja`
  MODIFY `id_satker` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_tarif_kemenkeu`
--
ALTER TABLE `tbl_tarif_kemenkeu`
  MODIFY `id_tarif` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5113;

--
-- AUTO_INCREMENT for table `tbl_uji_kalibrasi`
--
ALTER TABLE `tbl_uji_kalibrasi`
  MODIFY `id_pengajuan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `tbl_uji_parameter`
--
ALTER TABLE `tbl_uji_parameter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `uji_parameter`
--
ALTER TABLE `uji_parameter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `survey_answer_detail`
--
ALTER TABLE `survey_answer_detail`
  ADD CONSTRAINT `FK1_tbl_answer` FOREIGN KEY (`id_answer`) REFERENCES `survey_answer` (`id_answer`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK2_tbl_question` FOREIGN KEY (`id_question`) REFERENCES `survey_question` (`id_question`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Constraints for table `tbl_pengajuan_layanan`
--
ALTER TABLE `tbl_pengajuan_layanan`
  ADD CONSTRAINT `FK1_PL_Pengajuan` FOREIGN KEY (`id_pengajuan`) REFERENCES `tbl_uji_kalibrasi` (`id_pengajuan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `tbl_uji_kalibrasi`
--
ALTER TABLE `tbl_uji_kalibrasi`
  ADD CONSTRAINT `fk_uji_satker` FOREIGN KEY (`id_satker`) REFERENCES `tbl_satuankerja` (`id_satker`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;
