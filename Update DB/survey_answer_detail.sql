CREATE TABLE `survey_answer_detail` (
  `id_detail` int(11) UNSIGNED NOT NULL,
  `id_answer` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `id_question` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `answer` text  varchar(250) NOT NULL,
  `created_at` datetime,
  `updated_at` datetime,
  `deleted_at` datetime
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `survey_answer_detail`
--

INSERT INTO `survey_answer_detail` (`id_detail`, `id_answer`, `id_question`, `answer`, `created_at`, `updated_at`, `deleted_at`) VALUES
(47, 207, 1, '1', '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(48, 207, 5, 'tes komen', '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(49, 207, 6, 'bagus banget', '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(50, 207, 7, '1', '2019-11-05 19:31:35', '0000-00-00 00:00:00', '0000-00-00 00:00:00');
