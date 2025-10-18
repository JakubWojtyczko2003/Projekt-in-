-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 01, 2025 at 07:32 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `whistleblower_system`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `email`, `password_hash`, `created_at`) VALUES
(3, 'admin@email.pl', '$2y$10$Tn1W9zBrpYHYMoqhUzvHiOF5u/WcteOWD0v9FGdkX550sRNI7Stc2', '2024-11-11 11:37:46'),
(4, 'admin2@email.pl', '$2y$10$6wMO03K..pLDTOMbuJeQRuQhY66UA0fTb9Lg71TGM3yJ0pzxZRMgO', '2024-11-15 11:26:45'),
(6, 'admin3@email.pl', '$2y$10$OmpyyAhvJOBOojL9ryNFi.p1er7tlySq5Zt4l4mAZlG7oyIvWHbay', '2024-11-15 12:03:33'),
(7, 'admin@email.pl', '$2y$10$fSHN5RgQLS9CTW8ZX4mUPeW1R6zvkUTufcroRSeZ4tX3rp7rziQQq', '2024-11-18 23:12:28'),
(8, 'admin@email.pl', '$2y$10$qkdOCzLvj7kj7DZuWIb5IeVnWbvWOTTBrqYqy71P3VNUYVv5G6r/e', '2024-11-19 00:18:45');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `reports`
--

CREATE TABLE `reports` (
  `report_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `description` text NOT NULL,
  `delivery_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('oczekujące','rozwiązane','zamknięte') DEFAULT 'oczekujące',
  `delay` int(11) DEFAULT 0,
  `attachment_path` varchar(255) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `solved_date` datetime DEFAULT NULL,
  `admin_comment` text DEFAULT NULL,
  `kategoria` varchar(200) DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`report_id`, `user_id`, `description`, `delivery_time`, `status`, `delay`, `attachment_path`, `admin_id`, `solved_date`, `admin_comment`, `kategoria`, `assigned_to`) VALUES
(91, 12, '1111111', '2024-11-16 10:59:22', 'rozwiązane', 0, '[]', 3, '2024-11-27 18:47:34', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(92, 12, '2222222222', '2024-11-16 10:59:24', 'rozwiązane', 0, '[]', 3, '2024-11-27 18:38:28', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(93, 12, '3333333333', '2024-11-16 10:59:26', 'rozwiązane', 0, '[]', 3, '2024-11-28 15:17:24', 'kot', 'Przestępstwa i nadużycia finansowe', 4),
(94, 12, '44444444', '2024-11-16 10:59:27', 'rozwiązane', 0, '[]', 3, '2024-11-22 21:12:50', NULL, 'Przestępstwa i nadużycia finansowe', 6),
(95, 12, '55555555', '2024-11-16 10:59:29', 'rozwiązane', 0, '[]', 3, '2024-11-28 22:14:30', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(96, 12, '6666666666666666', '2024-11-16 10:59:31', 'rozwiązane', 0, '[]', 3, '2024-12-11 19:15:36', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(97, 12, '7777777777', '2024-11-16 10:59:33', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(98, 12, '88888', '2024-11-16 10:59:35', 'rozwiązane', 0, '[]', 3, '2024-11-19 10:31:51', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(99, 12, '999999999', '2024-11-16 10:59:38', 'rozwiązane', 0, '[]', 3, '2024-11-19 10:32:13', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(100, 14, 'as', '2024-11-18 22:46:49', '', 0, '[]', 3, NULL, NULL, 'Inne', 4),
(101, 14, 'asss', '2024-11-18 22:47:50', 'rozwiązane', 0, '[]', 3, '2024-11-28 22:15:02', NULL, 'Nadużycia środowiskowe', 6),
(103, 14, 'sssss', '2024-11-18 22:53:03', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa przeciwko prawu pracy', 4),
(106, 16, 'aaaaaaaa', '2024-11-19 00:02:30', 'rozwiązane', 0, '[]', 3, '2024-11-28 15:24:03', 'asia', 'Przestępstwa i nadużycia finansowe', 4),
(107, 16, 'qaaaa', '2024-11-19 00:02:45', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(108, 16, 'sss', '2024-11-19 00:07:49', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 6),
(109, 16, 'sss', '2024-11-19 00:08:05', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(110, 16, 'sss', '2024-11-19 00:08:10', 'rozwiązane', 0, '[]', 3, '2024-11-21 18:35:45', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(111, 16, 'sss', '2024-11-19 00:08:15', 'rozwiązane', 0, '[]', 3, '2024-11-21 18:35:57', 'aaaaaa', 'Przestępstwa i nadużycia finansowe', NULL),
(112, 16, 'sss', '2024-11-19 00:08:36', 'rozwiązane', 0, '[]', 3, '2024-11-27 17:27:40', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(113, 16, 'gg', '2024-11-19 00:08:59', 'zamknięte', 0, '[]', 3, '2024-11-27 18:12:22', 'kok', 'Przestępstwa i nadużycia finansowe', NULL),
(114, 16, 'gg', '2024-11-19 00:09:26', 'zamknięte', 0, '[]', 3, '2024-11-27 18:26:57', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(115, 16, 'gg', '2024-11-19 00:09:31', 'zamknięte', 0, '[]', 3, '2024-11-27 18:27:28', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(116, 16, 'sssssaaaaaaaaaaqq', '2024-11-19 00:09:56', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(117, 16, 'sssssaaaaaaaaaaqq', '2024-11-19 00:10:53', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(118, 16, 'sssssaaaaaaaaaaqq', '2024-11-19 00:12:58', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(119, 16, 'aaa', '2024-11-19 00:13:03', 'rozwiązane', 0, '[]', 3, '2024-11-28 15:18:30', 'aaa', 'Przestępstwa i nadużycia finansowe', NULL),
(120, 16, 'assas', '2024-11-19 00:13:32', 'rozwiązane', 0, '[]', 3, '2024-12-04 15:30:04', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(121, 16, 'jajko bardzo duze jajko', '2024-11-19 00:14:13', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(122, 16, 'kok', '2024-11-19 00:14:59', 'rozwiązane', 0, '[]', 3, '2024-12-04 15:30:11', NULL, 'Inne', NULL),
(123, 16, 'kok', '2024-11-19 00:21:20', 'rozwiązane', 0, '[]', 3, '2024-11-27 17:45:01', 'sprawdzam se ', 'Inne', 6),
(124, 16, 'asiek\r\n', '2024-11-19 00:21:56', '', 0, '[]', 3, NULL, 'lubie placki', 'Przestępstwa i nadużycia finansowe', 4),
(125, 16, 'aaaaaaaadddgvg', '2024-11-19 00:26:28', 'rozwiązane', 0, '[]', 3, '2024-12-04 15:31:35', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(126, 16, 'aa', '2024-11-19 00:39:55', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(127, 16, 'sss', '2024-11-19 00:42:31', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(128, 16, 'aaa', '2024-11-19 08:47:12', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(129, 16, 'ss', '2024-11-19 08:47:48', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(130, 16, 'aaa', '2024-11-19 08:48:29', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(131, 16, 'aaa', '2024-11-19 08:51:04', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(132, 16, 'ass', '2024-11-19 08:51:09', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(133, 16, 'kuba', '2024-11-19 08:51:14', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(134, 16, 'placki', '2024-11-19 08:52:40', '', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', 4),
(135, 16, 'qqq', '2024-11-19 08:53:55', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(136, 16, 'qqq', '2024-11-19 08:56:12', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(137, 16, 'kuzzz', '2024-11-19 08:56:18', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(138, 16, 'warka', '2024-11-19 08:58:58', 'rozwiązane', 0, '[]', 3, '2024-11-27 18:06:39', NULL, 'Przestępstwa i nadużycia finansowe', 6),
(139, 16, 'warka', '2024-11-19 08:59:33', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(140, 16, 'asiwww', '2024-11-19 09:02:37', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(141, 16, 'placki', '2024-11-19 09:16:12', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(142, 16, 'aaa', '2024-11-19 09:29:47', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(143, 16, 'as', '2024-11-19 10:13:28', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(144, 14, 'assaas', '2024-11-21 17:33:39', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(145, 14, 'dom rodzinny', '2024-11-21 18:00:47', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(146, 16, 'jak ja nie lubie swojej roboty', '2024-11-22 10:58:53', 'rozwiązane', 0, '[]', 3, '2024-11-22 21:13:37', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(147, 16, 'załączniki ', '2024-11-22 11:01:23', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(148, 14, 'sdasda', '2024-11-22 11:06:36', 'oczekujące', 1, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(149, 14, 'kuba pije alkohol', '2024-11-22 20:10:50', 'rozwiązane', 0, '[]', 3, '2024-11-28 15:19:06', 'nieladnie', 'Inne', 6),
(150, 16, 'katowice nocą', '2024-11-27 15:55:49', 'rozwiązane', 0, '[\"uploads\\/67474105b6d95_Zrzut ekranu 2024-11-21 185844.png\"]', 3, '2024-11-27 18:40:21', 'kato', 'Przestępstwa i nadużycia finansowe', 4),
(151, 16, 'asia', '2024-11-27 15:58:53', 'rozwiązane', 0, '[\"uploads\\/674741bd167ea_Zrzut ekranu 2024-11-18 180755.png\"]', 3, '2024-11-27 18:00:12', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(152, 16, 'asia', '2024-11-27 16:07:13', 'rozwiązane', 0, '[\"uploads\\/Zrzut ekranu 2024-11-18 180755.png\"]', 3, '2024-11-27 17:37:25', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(153, 16, 'krakowianie', '2024-11-27 16:07:44', 'rozwiązane', 0, '[]', 3, '2024-11-27 18:13:23', 'krakkowianie', 'Inne', NULL),
(154, 16, 'zgloszenie test', '2024-11-27 16:08:50', '', 0, '[]', 3, NULL, NULL, 'Inne', 4),
(155, 16, 'yyy', '2024-11-27 16:10:34', 'zamknięte', 0, '[\"uploads\\/6747447ac1801_Zrzut ekranu 2024-11-21 185844.png\"]', 3, '2024-11-27 17:57:51', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(156, 16, 'basia i kasia kradna owoce', '2024-11-27 16:15:23', 'rozwiązane', 0, '[\"uploads\\/6747459b54945_Zrzut ekranu 2024-11-18 163016.png\"]', 3, '2024-11-27 18:03:57', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(157, 16, 'woda zdrowia doda', '2024-11-27 16:16:52', 'rozwiązane', 0, '[\"uploads\\/674745f4a4fe1_Zrzut ekranu 2024-11-19 100540.png\"]', 3, '2024-11-27 18:07:15', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(158, 16, 'kuba ma wszy', '2024-11-27 16:22:35', 'zamknięte', 0, '[\"uploads\\/6747474b0608d_Zrzut ekranu 2024-11-18 195107.png\"]', 3, '2024-11-27 17:58:08', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(159, 16, 'kuuu', '2024-11-27 16:24:18', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(160, 16, 'kuuu', '2024-11-27 16:24:56', 'oczekujące', 0, '[]', 3, NULL, NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(161, 16, 'kkk', '2024-11-27 16:25:08', 'zamknięte', 0, '[]', 3, '2024-11-27 18:11:44', 'jajko', 'Przestępstwa i nadużycia finansowe', NULL),
(162, 16, 'asia lubi placki', '2024-11-27 16:26:22', 'rozwiązane', 0, '[\"uploads\\/6747482ecef21_Zrzut ekranu 2024-11-21 185844.png\"]', 3, '2024-11-27 18:01:57', 'oooo', 'Przestępstwa i nadużycia finansowe', NULL),
(163, 16, 'asss', '2024-11-27 16:36:27', 'rozwiązane', 0, '[\"uploads\\/67474a8bdf803_Zrzut ekranu 2024-11-19 102516.png\"]', 3, '2024-11-28 15:18:11', NULL, 'Naruszenia związane z cyberbezpieczeństwem', NULL),
(164, 19, 'asia', '2024-11-27 18:41:36', 'rozwiązane', 0, '[\"uploads\\/674767e06db2b_Zrzut ekranu 2024-11-21 185844.png\"]', 3, '2024-11-27 19:47:33', NULL, 'Oszustwa', NULL),
(165, 16, 'znak', '2024-11-28 14:09:53', 'rozwiązane', 0, '[\"uploads\\/674879b198d88_Zrzut ekranu 2024-11-18 195107.png\"]', 3, '2024-11-28 15:11:16', NULL, 'Przestępstwa i nadużycia finansowe', 4),
(166, 16, 'qqqqqq', '2024-11-28 14:22:43', 'rozwiązane', 0, '[\"uploads\\/67487cb38144f_Zrzut ekranu 2024-11-19 102516.png\"]', 3, '2024-11-28 15:23:19', NULL, 'Przestępstwa i nadużycia finansowe', NULL),
(167, 16, 'asia', '2024-11-28 21:15:43', 'oczekujące', 0, '[]', 3, NULL, NULL, 'masakra', NULL),
(168, 16, 'baza danych', '2024-11-28 21:31:17', 'oczekujące', 0, '[]', 3, NULL, NULL, 'maskarada', NULL),
(169, 16, 'aaa', '2024-11-28 21:46:44', 'oczekujące', 0, '[]', 3, NULL, NULL, 'aaa', NULL),
(170, 16, 'asdasd', '2024-12-04 14:27:14', 'rozwiązane', 0, '[\"uploads\\/675066c2e2cb1_Zrzut ekranu 2024-11-21 185810.png\"]', 3, '2024-12-04 15:28:03', NULL, 'aaa', 4),
(171, 16, 'cokolwiek', '2025-01-26 10:56:19', 'oczekujące', 0, '[\"uploads\\/679614d3716e9_Zrzut ekranu 2025-01-24 224713.png\"]', 3, NULL, NULL, 'asdasd', NULL);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `user_uuid` char(36) NOT NULL,
  `login` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_uuid`, `login`, `password_hash`, `created_at`, `updated_at`) VALUES
(12, '67309276d45812.42289364', 'user1', '$2y$10$4RuIJVs3kdLlCPUPCRjsE.LleTZopCYZ1oHoBEHqqTjDSjCoJuNfO', '2024-11-10 11:01:10', '2024-11-10 11:01:10'),
(13, '6730a1d4214716.01511702', 'user2', '$2y$10$BHmVarc03WdFpZWcE5fAau6VLeBqp5EDgil4RopmJDazLoZ.mpu8C', '2024-11-10 12:06:44', '2024-11-10 12:06:44'),
(14, '673bc304c8fc42.05472446', 'hiouwadhusadgoyahi', '$2y$10$Fj0AP8EADX/IVKhbLSJ/deohkUSxraWzj0oJ7ZsJ2LKpSlpn8/BSS', '2024-11-18 22:43:16', '2024-11-18 22:43:16'),
(16, '673bd129cee270.81552666', 'admin@email.pl', '$2y$10$ycSdR1oo7soiZ3NonOR.s.URr3Yyhi1MUi.JzRDw.CIz8dC3IHJHu', '2024-11-18 23:43:37', '2024-11-18 23:43:37'),
(17, '673bd5847964c5.86865052', 'admin@email.pl22', '$2y$10$syoJYDajruHq4jIJ7Z0FZO1K3lTTRG0TmT4wgIvUBwjBIJVco.lsq', '2024-11-19 00:02:12', '2024-11-19 00:02:12'),
(18, '673c5a7ce3a5f3.10329603', 'admin@email.pld', '$2y$10$E0tK.Ou5hbbHtzKC4/rSs.SJlPAAfkLB.nDzlsckNsqfzVGg.0l36', '2024-11-19 09:29:32', '2024-11-19 09:29:32'),
(19, '6747679a5c9382.33389086', 'asia', '$2y$10$Ny7O4idS4mA3ssCaPXl2gOxtGdfbwr1uNa3gNoPCE1jYcUpwSvQ5K', '2024-11-27 18:40:26', '2024-11-27 18:40:26'),
(20, '679614af4f19d5.76872342', 'kuba@os.pl', '$2y$10$zrxBD/B.c9Hqi5Kb45EtYuCyv5DAnCjDIyx284AdYtwlTJ8ChGuya', '2025-01-26 10:55:43', '2025-01-26 10:55:43');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD KEY `idx_admin_email_hash` (`email`);

--
-- Indeksy dla tabeli `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`report_id`),
  ADD KEY `idx_reports_user_id` (`user_id`),
  ADD KEY `idx_reports_status` (`status`),
  ADD KEY `idx_reports_delivery_time` (`delivery_time`),
  ADD KEY `admin_id` (`admin_id`),
  ADD KEY `assigned_to` (`assigned_to`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_uuid` (`user_uuid`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `idx_users_user_uuid` (`user_uuid`),
  ADD KEY `idx_users_login` (`login`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `report_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=172;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`),
  ADD CONSTRAINT `reports_ibfk_3` FOREIGN KEY (`assigned_to`) REFERENCES `admin` (`admin_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
