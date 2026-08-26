-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2026 at 08:22 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kedungkumpul_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','pejabat') NOT NULL DEFAULT 'admin',
  `recovery_hash` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama`, `username`, `email`, `password`, `role`, `recovery_hash`, `created_at`, `updated_at`) VALUES
(1, 'Bahrul KKN', 'admin', NULL, '$2y$10$5/NoiVAdq7MU65UkACQGlO9Wm8wMpfl9CJowavJzmYGa/uG96sakO', 'superadmin', NULL, '2026-08-18 17:01:06', '2026-08-18 17:32:41'),
(2, 'Admin Desa', 'kedungkumpul', NULL, '$2y$10$oMt3A5SQF111joUykRCfL.wd8yGtUj.dNZC6.e2MUZRM/26Ks21Pm', 'admin', '$2y$10$Zccj.CKN6wWSCsgLuhq6J.r6i0tZfSpnqou/PyOdMXaj1/LhniVTO', '2026-08-18 18:31:53', '2026-08-24 03:40:20');

-- --------------------------------------------------------

--
-- Table structure for table `aparatur`
--

CREATE TABLE `aparatur` (
  `id` int(10) UNSIGNED NOT NULL,
  `dusun_id` int(10) UNSIGNED DEFAULT NULL,
  `nama` varchar(120) NOT NULL,
  `jabatan` varchar(150) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aparatur`
--

INSERT INTO `aparatur` (`id`, `dusun_id`, `nama`, `jabatan`, `foto`, `telepon`, `email`, `alamat`, `urutan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Sunarti', 'Kepala Desa', 'uploads/aparatur/fe0ba637e27952c40a214a401cce08e0.jpg', '', '', '', 1, 1, '2026-08-18 18:26:41', '2026-08-24 13:24:07'),
(2, NULL, 'Fatkur Rohman', 'Sekertaris Desa', 'uploads/aparatur/da0d2b355c987c739a8655c2768cbaa2.jpg', '', '', '', 2, 1, '2026-08-24 11:35:09', '2026-08-24 13:24:17'),
(3, NULL, 'Rebu', 'Kaur Perencanaan', 'uploads/aparatur/98a244e195b2c5561681839a0b88c165.jpg', '', '', '', 4, 1, '2026-08-24 11:36:12', '2026-08-24 16:10:42'),
(4, NULL, 'Lispriono', 'Kaur Umum', 'uploads/aparatur/6969b75380533ab42f93719155c5fb8d.jpg', '', '', '', 3, 1, '2026-08-24 11:36:51', '2026-08-24 13:07:55'),
(5, NULL, 'Yahya', 'Kaur Keuangan', 'uploads/aparatur/fb71d4f2f9621cb34984fc418ed6adb3.jpg', '', '', '', 5, 1, '2026-08-24 11:37:55', '2026-08-24 13:13:19'),
(6, NULL, 'Sa\'un Wibowo', 'Kasi Pemerintahan', 'uploads/aparatur/859988fdff0d8c11b397dec5d5b59199.jpg', '', '', '', 6, 1, '2026-08-24 11:38:33', '2026-08-24 13:15:35'),
(7, NULL, 'Sinom Harianto', 'Kasi Pelayanan', 'uploads/aparatur/88dd61f4950727aab1044a246359ddb5.jpg', '', '', '', 7, 1, '2026-08-24 11:39:11', '2026-08-24 13:11:12'),
(8, NULL, 'Abdul Jalal', 'Kasi Kesejahteraan', 'uploads/aparatur/3f43966d4ddf5f26ae90f55e4ab9f965.jpg', '', '', '', 8, 1, '2026-08-24 11:39:49', '2026-08-24 13:09:07'),
(9, 7, 'Kasturi', 'Kepala Dusun', 'uploads/aparatur/87e860bcec018af63c9778c0196745fa.jpg', '', '', '', -3, 1, '2026-08-24 11:42:12', '2026-08-24 16:07:41'),
(10, 2, 'Ahmad Saim', 'Kepala Dusun', 'uploads/aparatur/f686182e42b9277cd6905766808a1df5.jpg', '', '', '', 0, 1, '2026-08-24 11:45:37', '2026-08-24 15:53:11'),
(11, 3, 'Rahayu Winarti', 'Kepala Dusun', 'uploads/aparatur/e404796f63e5ca0a6bb01486f4730899.jpg', '', '', '', 0, 1, '2026-08-24 11:46:34', '2026-08-24 15:58:44'),
(12, 10, 'Herwanto', 'Kepala Dusun', 'uploads/aparatur/140648ae9956a9d621005b090690a46a.jpg', '', '', '', 0, 1, '2026-08-24 11:46:56', '2026-08-24 16:05:39'),
(13, 6, 'Imam  Mawardi', 'Kepala Dusun', 'uploads/aparatur/b8f99c32b39660876e8efb95b2164e9a.jpg', '', '', '', 0, 1, '2026-08-24 11:47:18', '2026-08-24 16:09:17');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `entity` varchar(80) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `details` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `admin_id`, `action`, `entity`, `entity_id`, `details`, `ip_address`, `created_at`) VALUES
(1, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-18 18:23:16'),
(2, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-18 18:23:47'),
(3, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-18 18:24:48'),
(4, 1, 'update', 'berita', 1, 'Mengubah berita: Dicari Anak KKN Yang hilang Saat izin ke kordes Dugem', '::1', '2026-08-18 18:26:14'),
(5, 1, 'create', 'aparatur', 1, 'Menambah aparatur: Sunarti', '::1', '2026-08-18 18:26:41'),
(6, 1, 'update_status', 'pelayanan', 1, 'Status pelayanan menjadi diproses', '::1', '2026-08-18 18:28:31'),
(7, 1, 'create', 'admin', 2, 'Membuat akun admin kedungkumpul', '::1', '2026-08-18 18:31:53'),
(8, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-19 06:28:14'),
(9, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-19 06:29:08'),
(10, 1, 'update', 'berita', 1, 'Mengubah berita: Dicari Anak KKN Yang hilang Saat izin ke kordes Dugem', '::1', '2026-08-19 06:29:32'),
(11, 1, 'encrypt_migration', 'security', NULL, 'Migrasi enkripsi: 1 pelayanan, 0 pengaduan', '::1', '2026-08-19 06:30:14'),
(12, 1, 'update', 'notification_settings', 1, 'Memperbarui penerima notifikasi', '::1', '2026-08-19 06:30:56'),
(13, 1, 'update', 'notification_settings', 1, 'Memperbarui penerima notifikasi', '::1', '2026-08-19 06:32:56'),
(14, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-22 07:35:09'),
(15, 1, 'update', 'whatsapp_link_settings', 1, 'Memperbarui nomor dan template wa.me Sekdes', '::1', '2026-08-22 07:35:30'),
(16, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-23 07:16:29'),
(17, 1, 'update', 'dusun', 4, 'Mengubah dusun: Dusun Prembugan', '::1', '2026-08-23 07:17:45'),
(18, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-23 07:18:13'),
(19, 1, 'update', 'berita', 1, 'Mengubah berita: Dicari Anak KKN Yang hilang Saat izin ke kordes Dugem', '::1', '2026-08-23 07:18:40'),
(20, 1, 'update', 'umkm', 1, 'Mengubah UMKM: Zaid Coffe Shop', '::1', '2026-08-23 07:19:01'),
(21, 1, 'update', 'site_settings', 1, 'Memperbarui kontak dan identitas website', '::1', '2026-08-23 07:19:29'),
(22, 1, 'update_status', 'pelayanan', 4, 'Status pelayanan menjadi diproses', '::1', '2026-08-23 07:25:37'),
(23, 1, 'update_status', 'pelayanan', 4, 'Status pelayanan menjadi diproses', '::1', '2026-08-23 07:26:55'),
(24, 1, 'create', 'berita', 2, 'Menambah berita: terjadi pencegahan stunting di desa kedungkumpul', '::1', '2026-08-23 07:28:43'),
(25, 1, 'update', 'berita', 2, 'Mengubah berita: terjadi pencegahan stunting di desa kedungkumpul', '::1', '2026-08-23 07:28:50'),
(26, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-24 03:39:19'),
(27, 1, 'update_password', 'admin', 2, 'Mengubah akun dan password kedungkumpul', '::1', '2026-08-24 03:40:20'),
(28, 1, 'logout', 'admin', 1, 'Logout admin', '::1', '2026-08-24 03:40:27'),
(29, 2, 'login', 'admin', 2, 'Login admin berhasil', '::1', '2026-08-24 03:40:41'),
(30, 2, 'update', 'berita', 1, 'Mengubah berita: Dicari Anak KKN Yang hilang Saat izin ke kordes pulang', '::1', '2026-08-24 03:42:19'),
(31, 2, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-24 04:08:25'),
(32, 2, 'update', 'dusun', 1, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 04:16:08'),
(33, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-24 05:07:08'),
(34, 1, 'delete', 'dusun', 1, 'Menghapus dusun', '::1', '2026-08-24 05:07:44'),
(35, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-24 05:10:22'),
(36, 1, 'logout', 'admin', 1, 'Logout admin', '::1', '2026-08-24 05:15:15'),
(37, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-24 05:34:57'),
(38, 1, 'update', 'home', 1, 'Memperbarui halaman Home', '::1', '2026-08-24 05:35:17'),
(39, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 07:20:43'),
(40, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-24 09:56:06'),
(41, 1, 'update', 'site_settings', 1, 'Memperbarui kontak dan identitas website', '::1', '2026-08-24 09:56:39'),
(42, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 10:03:19'),
(43, 1, 'delete', 'dusun', 4, 'Menghapus dusun', '::1', '2026-08-24 10:59:11'),
(44, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:00:01'),
(45, 1, 'update', 'dusun', 2, 'Mengubah dusun: Dusun Kemlaten', '::1', '2026-08-24 11:01:26'),
(46, 1, 'update', 'dusun', 3, 'Mengubah dusun: Dusun Keduwul', '::1', '2026-08-24 11:01:37'),
(47, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:01:41'),
(48, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 11:01:56'),
(49, 1, 'update', 'dusun', 5, 'Mengubah dusun: Dusun Kepuh', '::1', '2026-08-24 11:02:11'),
(50, 1, 'update', 'dusun', 6, 'Mengubah dusun: Dusun Walangkopo', '::1', '2026-08-24 11:02:22'),
(51, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:27:56'),
(52, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:32:56'),
(53, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:33:29'),
(54, 1, 'create', 'aparatur', 2, 'Menambah aparatur: Fatkur Rohman', '::1', '2026-08-24 11:35:09'),
(55, 1, 'create', 'aparatur', 3, 'Menambah aparatur: Reni', '::1', '2026-08-24 11:36:12'),
(56, 1, 'create', 'aparatur', 4, 'Menambah aparatur: Lispriono', '::1', '2026-08-24 11:36:51'),
(57, 1, 'update', 'aparatur', 1, 'Mengubah aparatur: Sunarti', '::1', '2026-08-24 11:37:00'),
(58, 1, 'update', 'aparatur', 3, 'Mengubah aparatur: Reni', '::1', '2026-08-24 11:37:18'),
(59, 1, 'create', 'aparatur', 5, 'Menambah aparatur: Yahya', '::1', '2026-08-24 11:37:55'),
(60, 1, 'create', 'aparatur', 6, 'Menambah aparatur: Sa\'un Wibowo', '::1', '2026-08-24 11:38:33'),
(61, 1, 'create', 'aparatur', 7, 'Menambah aparatur: Sinom Harianto', '::1', '2026-08-24 11:39:11'),
(62, 1, 'create', 'aparatur', 8, 'Menambah aparatur: Abdul Jalal', '::1', '2026-08-24 11:39:49'),
(63, 1, 'create', 'aparatur', 9, 'Menambah aparatur: Kasturi', '::1', '2026-08-24 11:42:12'),
(64, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 11:43:12'),
(65, 1, 'create', 'aparatur', 10, 'Menambah aparatur: Ahmad Saim', '::1', '2026-08-24 11:45:37'),
(66, 1, 'create', 'aparatur', 11, 'Menambah aparatur: Rahayu Winarti', '::1', '2026-08-24 11:46:34'),
(67, 1, 'create', 'aparatur', 12, 'Menambah aparatur: Herwanto', '::1', '2026-08-24 11:46:56'),
(68, 1, 'create', 'aparatur', 13, 'Menambah aparatur: Imam  Mawardi', '::1', '2026-08-24 11:47:18'),
(69, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 11:54:56'),
(70, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 11:58:14'),
(71, 1, 'update', 'dusun', 3, 'Mengubah dusun: Dusun Keduwul', '::1', '2026-08-24 12:03:40'),
(72, 1, 'update', 'aparatur', 3, 'Mengubah aparatur: Rebi', '::1', '2026-08-24 12:03:52'),
(73, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 12:43:37'),
(74, 1, 'update', 'dusun', 7, 'Mengubah dusun: Dusun Kedung', '::1', '2026-08-24 12:46:20'),
(75, 1, 'update', 'dusun', 2, 'Mengubah dusun: Dusun Kemlaten', '::1', '2026-08-24 12:55:42'),
(76, 1, 'update', 'dusun', 3, 'Mengubah dusun: Dusun Keduwul', '::1', '2026-08-24 12:56:38'),
(77, 1, 'update', 'dusun', 6, 'Mengubah dusun: Dusun Walangkopo', '::1', '2026-08-24 12:57:08'),
(78, 1, 'update', 'dusun', 2, 'Mengubah dusun: Dusun Kemlaten', '::1', '2026-08-24 13:02:08'),
(79, 1, 'update', 'dusun', 2, 'Mengubah dusun: Dusun Kemlaten', '::1', '2026-08-24 13:02:49'),
(80, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 13:06:20'),
(81, 1, 'update', 'aparatur', 4, 'Mengubah aparatur: Lispriono', '::1', '2026-08-24 13:07:55'),
(82, 1, 'update', 'aparatur', 4, 'Mengubah aparatur: Lispriono', '::1', '2026-08-24 13:08:37'),
(83, 1, 'update', 'aparatur', 8, 'Mengubah aparatur: Abdul Jalal', '::1', '2026-08-24 13:09:07'),
(84, 1, 'update', 'aparatur', 7, 'Mengubah aparatur: Sinom Harianto', '::1', '2026-08-24 13:11:12'),
(85, 1, 'update', 'aparatur', 5, 'Mengubah aparatur: Yahya', '::1', '2026-08-24 13:13:19'),
(86, 1, 'update', 'aparatur', 3, 'Mengubah aparatur: Rebi', '::1', '2026-08-24 13:14:10'),
(87, 1, 'update', 'aparatur', 6, 'Mengubah aparatur: Sa\'un Wibowo', '::1', '2026-08-24 13:15:35'),
(88, 1, 'update', 'aparatur', 1, 'Mengubah aparatur: Sunarti', '::1', '2026-08-24 13:24:07'),
(89, 1, 'update', 'aparatur', 2, 'Mengubah aparatur: Fatkur Rohman', '::1', '2026-08-24 13:24:17'),
(90, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 13:30:55'),
(91, 1, 'update', 'dusun', 10, 'Mengubah dusun: Dusun Prembukan', '::1', '2026-08-24 13:31:25'),
(92, 1, 'update', 'dusun', 3, 'Mengubah dusun: Dusun Keduwul', '::1', '2026-08-24 13:37:36'),
(93, 1, 'update', 'dusun', 5, 'Mengubah dusun: Dusun Kepuh', '::1', '2026-08-24 13:42:10'),
(94, 1, 'update', 'dusun', 6, 'Mengubah dusun: Dusun Walangkopo', '::1', '2026-08-24 13:47:26'),
(95, 1, 'update', 'hero', NULL, 'Mengubah hero Kontak', '::1', '2026-08-24 14:13:24'),
(96, 1, 'update', 'hero', NULL, 'Mengubah hero Berita', '::1', '2026-08-24 14:13:38'),
(97, 1, 'update', 'hero', NULL, 'Mengubah hero Pelayanan & Pengaduan', '::1', '2026-08-24 14:14:00'),
(98, 1, 'update', 'hero', NULL, 'Mengubah hero Dusun', '::1', '2026-08-24 14:14:20'),
(99, 1, 'update', 'hero', NULL, 'Mengubah hero UMKM', '::1', '2026-08-24 14:14:35'),
(100, 1, 'delete', 'umkm', 1, 'Menghapus UMKM', '::1', '2026-08-24 14:26:43'),
(101, 1, 'create', 'umkm', 2, 'Menambah UMKM: DIMSUM ENDUL', '::1', '2026-08-24 14:27:25'),
(102, 1, 'create', 'umkm', 3, 'Menambah UMKM: SANDAL PERKASA', '::1', '2026-08-24 14:28:14'),
(103, 1, 'create', 'umkm', 4, 'Menambah UMKM: MIE KEDUWUL', '::1', '2026-08-24 14:28:37'),
(104, 1, 'update', 'umkm', 4, 'Mengubah UMKM: MIE KEDUWUL', '::1', '2026-08-24 14:28:50'),
(105, 1, 'create', 'umkm', 5, 'Menambah UMKM: AFFAH BAKERY', '::1', '2026-08-24 14:29:22'),
(106, 1, 'delete', 'berita', 2, 'Menghapus berita', '::1', '2026-08-24 14:30:45'),
(107, 1, 'delete', 'berita', 1, 'Menghapus berita', '::1', '2026-08-24 14:30:47'),
(108, 1, 'encrypt_migration', 'security', NULL, 'Migrasi enkripsi: 4 pelayanan, 0 pengaduan', '::1', '2026-08-24 14:30:58'),
(109, 1, 'update', 'whatsapp_link_settings', 1, 'Memperbarui nomor dan template wa.me Sekdes', '::1', '2026-08-24 14:34:33'),
(110, 1, 'login', 'admin', 1, 'Login admin berhasil', '::1', '2026-08-24 15:52:51'),
(111, 1, 'update', 'aparatur', 10, 'Mengubah aparatur: Ahmad Saim', '::1', '2026-08-24 15:53:11'),
(112, 1, 'update', 'aparatur', 11, 'Mengubah aparatur: Rahayu Winarti', '::1', '2026-08-24 15:58:44'),
(113, 1, 'update', 'aparatur', 12, 'Mengubah aparatur: Herwanto', '::1', '2026-08-24 16:05:39'),
(114, 1, 'update', 'aparatur', 9, 'Mengubah aparatur: Kasturi', '::1', '2026-08-24 16:07:41'),
(115, 1, 'update', 'aparatur', 13, 'Mengubah aparatur: Imam  Mawardi', '::1', '2026-08-24 16:09:17'),
(116, 1, 'update', 'aparatur', 3, 'Mengubah aparatur: Rebu', '::1', '2026-08-24 16:10:42'),
(117, 1, 'update', 'hero', NULL, 'Mengubah hero UMKM', '::1', '2026-08-24 16:17:00'),
(118, 1, 'update', 'hero', NULL, 'Mengubah hero Berita', '::1', '2026-08-24 16:17:22'),
(119, 1, 'update', 'hero', NULL, 'Mengubah hero Kontak', '::1', '2026-08-24 16:17:46'),
(120, 1, 'update', 'hero', NULL, 'Mengubah hero Kontak', '::1', '2026-08-24 16:17:52'),
(121, 1, 'update', 'hero', NULL, 'Mengubah hero Berita', '::1', '2026-08-24 16:22:19'),
(122, 1, 'update', 'hero', NULL, 'Mengubah hero Dusun', '::1', '2026-08-24 16:22:48'),
(123, 1, 'update', 'hero', NULL, 'Mengubah hero Kontak', '::1', '2026-08-24 16:23:12'),
(124, 1, 'update', 'umkm', 5, 'Mengubah UMKM: AFFAH BAKERY', '::1', '2026-08-24 16:38:31'),
(125, 1, 'update', 'umkm', 5, 'Mengubah UMKM: AFAH BAKERY', '::1', '2026-08-24 16:42:14'),
(126, 1, 'update', 'umkm', 2, 'Mengubah UMKM: DIMSUM ENDUL', '::1', '2026-08-24 16:45:48'),
(127, 1, 'update', 'umkm', 2, 'Mengubah UMKM: DIMSUM ENDUL', '::1', '2026-08-24 16:47:46'),
(128, 1, 'update', 'umkm', 4, 'Mengubah UMKM: MIE KEDUWUL', '::1', '2026-08-24 16:52:00'),
(129, 1, 'update', 'umkm', 3, 'Mengubah UMKM: SANDAL PERKASA', '::1', '2026-08-24 16:59:18');

-- --------------------------------------------------------

--
-- Table structure for table `berita`
--

CREATE TABLE `berita` (
  `id` int(10) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `ringkasan` text DEFAULT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `lokasi_nama` varchar(180) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('draft','publish') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dusun`
--

CREATE TABLE `dusun` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `ringkasan` text DEFAULT NULL,
  `profil` longtext DEFAULT NULL,
  `sejarah` longtext DEFAULT NULL,
  `kepala_dusun` varchar(120) DEFAULT NULL,
  `jumlah_penduduk` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_laki_laki` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_perempuan` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_kk` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_rw` int(10) UNSIGNED DEFAULT NULL,
  `jumlah_rt` int(10) UNSIGNED DEFAULT NULL,
  `potensi` text DEFAULT NULL,
  `fasilitas` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dusun`
--

INSERT INTO `dusun` (`id`, `nama`, `slug`, `ringkasan`, `profil`, `sejarah`, `kepala_dusun`, `jumlah_penduduk`, `jumlah_laki_laki`, `jumlah_perempuan`, `jumlah_kk`, `jumlah_rw`, `jumlah_rt`, `potensi`, `fasilitas`, `alamat`, `latitude`, `longitude`, `gambar`, `urutan`, `aktif`, `created_at`, `updated_at`) VALUES
(2, 'Dusun Kemlaten', 'dusun-kemlaten', 'Profil Dusun Kemlaten', 'Dusun Kemlaten merupakan salah satu dari enam dusun yang berada di Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Dusun ini memiliki karakter wilayah pedesaan yang didukung oleh kegiatan pertanian, pendidikan, keagamaan, UMKM, dan kepemudaan. Keberadaan sejumlah lembaga pendidikan menjadikan Kemlaten sebagai salah satu pusat pelayanan pendidikan masyarakat di Desa Kedungkumpul.', 'Dusun Kemlaten telah tercatat sebagai bagian dari Desa Kedungkumpul dalam data pemerintahan Kecamatan Sarirejo tahun 2011. Perkembangan kehidupan keagamaan masyarakat dapat dilihat dari keberadaan Masjid Al-Hidayah yang berdiri sejak tahun 1976 dan Masjid Al-Muttaqin sejak tahun 1977. Namun, asal-usul nama Kemlaten dan tokoh pembuka dusun belum ditemukan dalam sumber publik sehingga perlu dilengkapi melalui wawancara dengan kepala dusun dan sesepuh setempat.', 'Ahmad Saim', 258, 126, 132, 77, 1, 2, 'Pertanian padi.\r\nBudidaya kangkung.\r\nPeternakan.\r\nUMKM rumah tangga.\r\nPengolahan hasil pertanian.\r\nKarang Taruna Cahaya Melati.', 'SD Negeri 2 Kedungkumpul.\r\nTK Dharma Wanita Kedungkumpul.\r\nKB Cahaya.\r\nTPQ Al-Hidayah.\r\nMasjid Al-Hidayah.\r\nMasjid Al-Muttaqin.', 'Dusun Kemlaten, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281.', -7.1997000, 112.4213000, 'uploads/dusun/663c9553964ba2141512df41a78f1c6c.png', 2, 1, '2026-08-18 17:32:41', '2026-08-24 13:02:49'),
(3, 'Dusun Keduwul', 'dusun-keduwul', 'Profil Dusun Keduwul', 'Dusun Keduwul merupakan salah satu dari enam dusun yang berada di Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Dusun ini memiliki jumlah penduduk sebanyak 213 jiwa, terdiri dari 109 laki-laki dan 104 perempuan. Data jumlah KK, RT, dan RW', 'Penamaan Keduwul berasal dari kondisi topografi dan sejarah pembukaan lahan (babat alas) di masa lampau. Menurut cerita tutur masyarakat setempat, nama ini berakar dari karakteristik lahan setempat yang memiliki bentang alam tanah tinggi/gumuk datar (duwul/kedhuwul) yang mengelilingi areal pesawahan. Para pemukim awal memanfaatkan struktur tanah ini sebagai pemukiman yang aman dari genangan air musim hujan, hingga akhirnya berkembang menjadi kawasan dusun mandiri di Desa Kedungkumpul.', 'Rahayu Winarti', 213, 109, 104, 54, 1, 2, 'Pertanian padi.\r\nBudidaya kangkung.\r\nPeternakan.\r\nUMKM rumah tangga.\r\nPengolahan hasil pertanian.\r\nPerdagangan kecil.', 'Masjid Arrosyidin.\r\nMushalla Ar Rosyidin.\r\nJalan lingkungan.\r\nAkses jalan pertanian.', 'Dusun Keduwul, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281.', -7.2046000, 112.4225000, 'uploads/dusun/e3112c02eebffebd26179aded4747b77.png', 3, 1, '2026-08-18 17:32:41', '2026-08-24 13:37:36'),
(5, 'Dusun Kepuh', 'dusun-kepuh', 'Profil Dusun Kepuh', 'Dusun Kepuh merupakan salah satu dari enam dusun yang berada di Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Dusun ini memiliki jumlah penduduk sebanyak 421 jiwa, terdiri dari 207 laki-laki dan 214 perempuan, dengan 128 kepala keluarga, 5 RT, dan 1 RW.', 'Penamaan Kepuh diambil dari keberadaan pohon Kepuh (Sterculia foetida) berukuran besar yang tumbuh di wilayah ini pada masa awal pembukaan pemukiman (babat alas). Oleh pemukim terdahulu, pohon Kepuh ini tidak hanya dijadikan penanda batas wilayah dan punden desa, tetapi juga penjaga mata air/resapan air lokal yang memberikan sumber air bersih bagi warga sekitar. Keberadaan pohon legendaris tersebut akhirnya melekat menjadi nama Dusun Kepuh hingga saat ini.', '-', 421, 207, 214, 128, 1, 5, 'Pertanian padi.\r\nBudidaya kangkung.\r\nPeternakan.\r\nUMKM rumah tangga.\r\nPengolahan hasil pertanian.\r\nKegiatan pendidikan dan keagamaan.', 'SD Negeri 1 Kedungkumpul.\r\nMasjid Baitul Muttaqin.\r\nHalaman atau lapangan sekolah.\r\nJalan lingkungan.\r\nAkses jalan pertanian.', 'Dusun Kepuh, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281.', -7.2024000, 112.4322000, 'uploads/dusun/0d86b8ecd0105a479a1ec3a1583f42e3.png', 5, 1, '2026-08-18 17:32:41', '2026-08-24 13:42:10'),
(6, 'Dusun Walangkopo', 'dusun-walangkopo', 'Profil Dusun Walangkopo', 'Dusun Walangkopo merupakan salah satu dari enam dusun di Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Dusun ini memiliki potensi pertanian, peternakan, pendidikan Islam, dan kegiatan keagamaan. Data jumlah penduduk, KK, RT, dan RW', 'Penamaan Walangkopo berasal dari perpaduan dua kata lokal Jawa, yaitu walang (belalang) dan kopo (pohon kopo). Konon pada masa awal pembukaan kawasan persawahan dan ladang (babat alas), wilayah perbatasan ini didominasi oleh rimbunan pohon kopo yang menjadi habitat alami kawanan belalang. Fenomena alam tersebut dijadikan pandom atau penanda wilayah oleh para pemukim pertama, hingga akhirnya kawasan ini dinamai Dusun Walangkopo.', 'Imam Mawardi', 594, 286, 308, 162, 1, 5, 'Pertanian padi.\r\nBudidaya kangkung.\r\nPeternakan.\r\nUMKM rumah tangga.\r\nPendidikan Islam.\r\nPengelolaan air dan pupuk organik.', 'KB Islamiyah.\r\nMasjid Irsyadul Ibad.\r\nMasjid At-Tauhid.\r\nPondok Pesantren Darut Tauhid.\r\nTelaga dan penampungan air.\r\nJalan lingkungan dan akses pertanian.\r\nMI Islamiyah Walangkopo', 'Dusun Walangkopo, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281.', -7.2087000, 112.4337000, 'uploads/dusun/62787a8a9254a12f0147beefe807cd0e.png', 6, 1, '2026-08-18 17:32:41', '2026-08-24 13:47:26'),
(7, 'Dusun Kedung', 'dusun-kedung', 'Profil Dusun Kedung', 'Dusun Kedung merupakan salah satu dari enam dusun yang berada di Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Wilayah ini memiliki karakter permukiman pedesaan yang berdampingan dengan kawasan pertanian. Sebagian masyarakat menjalankan aktivitas pada sektor pertanian, peternakan, perdagangan kecil, dan usaha rumah tangga.\r\n\r\nSecara administratif, alamat wilayahnya adalah Dusun Kedung, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281. Titik tengah permukiman Dusun Kedung berada pada koordinat sekitar -7.1940 latitude dan 112.4215 longitude. Koordinat tersebut dapat digunakan sebagai penanda peta digital, tetapi bukan merupakan batas administratif resmi dusun.', 'Dusun Kedung telah tercatat sebagai bagian dari Desa Kedungkumpul dalam data pemerintahan Kecamatan Sarirejo tahun 2011. Dalam publikasi tersebut, Kedung tercantum bersama lima dusun lainnya, yaitu Kepuh, Walangkopo, Prembukan, Keduwul, dan Kemlaten. Kepala Dusun Kedung yang tercatat pada tahun 2011 adalah Kasturi. Data tersebut merupakan catatan sejarah pemerintahan dan bukan informasi kepala dusun yang menjabat saat ini.\r\n\r\nSalah satu penanda perkembangan kehidupan masyarakat Dusun Kedung adalah keberadaan Masjid Darus Salam yang tercatat berdiri pada tahun 1982. Keberadaan masjid tersebut menunjukkan bahwa kehidupan keagamaan dan sosial masyarakat telah berkembang setidaknya sejak dekade 1980-an.\r\n\r\nSementara itu, sejarah mengenai asal-usul nama “Kedung”, tokoh pertama yang membuka permukiman, dan tahun awal terbentuknya dusun belum ditemukan dalam dokumen publik. Informasi tersebut perlu dilengkapi melalui wawancara dengan kepala dusun, tokoh agama, dan sesepuh masyarakat.', 'Kasturi', 432, 221, 211, 102, 1, 4, 'Pertanian mentimun\r\nPertanian padi\r\nBudidaya kangkung\r\nPeternakan\r\nUMKM rumah tangga\r\nFasilitas', 'Masjid Darus Salam\r\nJalan lingkungan\r\nAkses jalan pertanian\r\nLahan pertanian', 'Jln. Raya Dusun Kedung, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur (Kode Pos 62281).', -7.1940000, 112.4215000, 'uploads/dusun/2ffc8799780b93be237aedfe72098355.png', 1, 1, '2026-08-24 05:06:53', '2026-08-24 12:46:20'),
(10, 'Dusun Prembukan', 'dusun-prembukan', 'Profil Dusun Prembukan', 'Dusun Prembukan merupakan salah satu dari enam dusun di Desa Kedungkumpul sekaligus lokasi pusat pemerintahan desa. Dusun ini memiliki jumlah penduduk sebanyak 284 jiwa, terdiri dari 146 laki-laki dan 138 perempuan, dengan 71 kepala keluarga, 2 RT, dan 1 RW.', 'Nama Prembukan berakar dari kata Jawa rembuk atau nurembuk yang berarti bermusyawarah/berdiskusi. Berdasarkan tradisi tutur dan sejarah lokal masyarakat setempat, kawasan ini pada masa lampau merupakan tempat titik temu para tetua desa, sesepuh, dan kelompok tani dari wilayah sekitarnya untuk berkumpul dan bermusyawarah (rembugan). Lokasi ini difungsikan untuk menyelesaikan berbagai urusan tata kelola air pembagian sawah, penyelesaian perselisihan warga, hingga kesepakatan adat sebelum diajukan ke pusat pemerintahan desa.', 'Herwanto', 284, 146, 138, 71, 1, 2, 'Pertanian padi.\r\nBudidaya kangkung.\r\nPeternakan.\r\nUMKM rumah tangga.\r\nUsaha warung dan jasa.\r\nPelayanan digital desa.', 'Kantor Pemerintah Desa Kedungkumpul.\r\nMasjid Ihya Uddin.\r\nMushalla Al Ikhlas.\r\nPelayanan administrasi E-Desa.\r\nJalan lingkungan dan akses pertanian.', 'Dusun Prembukan, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Jawa Timur 62281.', -7.2039000, 112.4235000, 'uploads/dusun/02f0a576a13ebf88e2362f37219a16fd.png', 4, 1, '2026-08-24 05:06:53', '2026-08-24 13:31:25');

-- --------------------------------------------------------

--
-- Table structure for table `home_settings`
--

CREATE TABLE `home_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `hero_label` varchar(150) DEFAULT NULL,
  `hero_title` varchar(200) DEFAULT NULL,
  `hero_subtitle` text DEFAULT NULL,
  `hero_video` varchar(255) DEFAULT NULL,
  `hero_image` varchar(255) DEFAULT NULL,
  `button_primary_label` varchar(80) DEFAULT NULL,
  `button_primary_link` varchar(255) DEFAULT NULL,
  `button_secondary_label` varchar(80) DEFAULT NULL,
  `button_secondary_link` varchar(255) DEFAULT NULL,
  `intro_label` varchar(120) DEFAULT NULL,
  `intro_title` varchar(255) DEFAULT NULL,
  `intro_text` text DEFAULT NULL,
  `feature_label` varchar(120) DEFAULT NULL,
  `feature_title` varchar(255) DEFAULT NULL,
  `feature_text` text DEFAULT NULL,
  `banner_label` varchar(120) DEFAULT NULL,
  `banner_title` varchar(255) DEFAULT NULL,
  `news_label` varchar(120) DEFAULT NULL,
  `news_title` varchar(255) DEFAULT NULL,
  `dusun_label` varchar(120) DEFAULT NULL,
  `dusun_title` varchar(255) DEFAULT NULL,
  `aparatur_label` varchar(120) DEFAULT NULL,
  `aparatur_title` varchar(255) DEFAULT NULL,
  `umkm_label` varchar(120) DEFAULT NULL,
  `umkm_title` varchar(255) DEFAULT NULL,
  `service_label` varchar(120) DEFAULT NULL,
  `service_title` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_settings`
--

INSERT INTO `home_settings` (`id`, `hero_label`, `hero_title`, `hero_subtitle`, `hero_video`, `hero_image`, `button_primary_label`, `button_primary_link`, `button_secondary_label`, `button_secondary_link`, `intro_label`, `intro_title`, `intro_text`, `feature_label`, `feature_title`, `feature_text`, `banner_label`, `banner_title`, `news_label`, `news_title`, `dusun_label`, `dusun_title`, `aparatur_label`, `aparatur_title`, `umkm_label`, `umkm_title`, `service_label`, `service_title`, `updated_at`) VALUES
(1, 'Website Resmi Pemerintah Desa', 'Kedungkumpul', 'Mengenal desa, membaca kabar, menemukan UMKM, mengakses layanan, dan menyampaikan pengaduan dari satu portal digital.', 'uploads/home/33e86b2a7f9afd07943a37df6c607559.mp4', 'uploads/home/0c924a20fdd48e798f0f6a183f924726.jpg', 'Layanan Desa', 'pelayanan.php', 'Kirim Pengaduan', 'pengaduan.php', 'Tentang Kedungkumpul', 'Desa yang terhubung dengan warganya.', 'Website ini menjadi pusat informasi, pelayanan, profil wilayah, UMKM, dan komunikasi masyarakat Desa Kedungkumpul.', 'Portal Desa', 'Semua informasi dalam satu website.', 'Data di halaman ini dapat dikelola dari dashboard admin.', 'Wilayah Desa', 'Enam dusun dengan cerita dan potensi masing-masing.', 'Kabar Desa', 'Berita terbaru', 'Wilayah', 'Profil dusun', 'Pemerintahan', 'Aparatur desa', 'Ekonomi Lokal', 'UMKM Desa', 'Pelayanan Masyarakat', 'Pelayanan dan pengaduan dalam satu portal.', '2026-08-24 05:35:17');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `identity` varchar(150) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `identity`, `ip_address`, `success`, `attempted_at`) VALUES
(5, 'admin', '::1', 1, '2026-08-24 03:39:19'),
(7, 'admin', '::1', 1, '2026-08-24 05:07:08'),
(8, 'admin', '::1', 1, '2026-08-24 05:34:57'),
(9, 'admin', '::1', 1, '2026-08-24 09:56:06'),
(10, 'admin', '::1', 1, '2026-08-24 15:52:51'),
(6, 'kedungkumpul', '::1', 1, '2026-08-24 03:40:41');

-- --------------------------------------------------------

--
-- Table structure for table `notification_logs`
--

CREATE TABLE `notification_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `submission_type` varchar(30) NOT NULL,
  `submission_code` varchar(50) NOT NULL,
  `recipient_role` varchar(30) NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `error_summary` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_logs`
--

INSERT INTO `notification_logs` (`id`, `submission_type`, `submission_code`, `recipient_role`, `success`, `error_summary`, `created_at`) VALUES
(1, 'test', 'TEST', 'kades', 0, 'WhatsApp Cloud API belum dikonfigurasi.', '2026-08-19 06:32:59');

-- --------------------------------------------------------

--
-- Table structure for table `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `kades_name` varchar(120) DEFAULT NULL,
  `kades_whatsapp` longtext DEFAULT NULL,
  `kades_active` tinyint(1) NOT NULL DEFAULT 0,
  `sekdes_name` varchar(120) DEFAULT NULL,
  `sekdes_whatsapp` longtext DEFAULT NULL,
  `sekdes_active` tinyint(1) NOT NULL DEFAULT 0,
  `notify_pelayanan` tinyint(1) NOT NULL DEFAULT 1,
  `notify_pengaduan` tinyint(1) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notification_settings`
--

INSERT INTO `notification_settings` (`id`, `kades_name`, `kades_whatsapp`, `kades_active`, `sekdes_name`, `sekdes_whatsapp`, `sekdes_active`, `notify_pelayanan`, `notify_pengaduan`, `updated_at`) VALUES
(1, 'bahrul', 'enc:v1:ghF35Vb3JYVPa5FQLQY6mxx2A1I+UmQqsr9aRZQwa20QVfsPCHfiBw==', 1, '', NULL, 1, 1, 1, '2026-08-19 06:32:56');

-- --------------------------------------------------------

--
-- Table structure for table `page_hero_settings`
--

CREATE TABLE `page_hero_settings` (
  `page_key` varchar(40) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `page_hero_settings`
--

INSERT INTO `page_hero_settings` (`page_key`, `image`, `updated_at`) VALUES
('berita', 'uploads/hero/a2edebb172a5b43ac35c2a185b9493d3.png', '2026-08-24 16:22:19'),
('dusun', 'uploads/hero/d2dfd7783305b3c2964ced48e173a50d.png', '2026-08-24 16:22:48'),
('kontak', 'uploads/hero/ad167a3968da9eb60cb069ee19b2a90d.png', '2026-08-24 16:23:12'),
('pelayanan_pengaduan', 'uploads/hero/daf078b9620bfeabab2d755411921ebb.jpg', '2026-08-24 14:14:00'),
('umkm', 'uploads/hero/e789b915ccf9172d985fb4b82648558b.png', '2026-08-24 16:17:00');

-- --------------------------------------------------------

--
-- Table structure for table `pelayanan_jenis`
--

CREATE TABLE `pelayanan_jenis` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(180) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `persyaratan` text DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelayanan_jenis`
--

INSERT INTO `pelayanan_jenis` (`id`, `nama`, `deskripsi`, `persyaratan`, `urutan`, `aktif`, `created_at`, `updated_at`) VALUES
(1, 'Surat Keterangan', 'Pengajuan surat keterangan sesuai kebutuhan warga.', NULL, 1, 1, '2026-08-18 17:32:42', '2026-08-18 17:32:42'),
(2, 'Administrasi Kependudukan', 'Layanan administrasi kependudukan.', NULL, 2, 1, '2026-08-18 17:32:42', '2026-08-18 17:32:42'),
(3, 'Surat Pengantar', 'Pengajuan surat pengantar administrasi.', NULL, 3, 1, '2026-08-18 17:32:42', '2026-08-18 17:32:42');

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_pengaduan` varchar(30) NOT NULL,
  `nama` longtext NOT NULL,
  `whatsapp` longtext NOT NULL,
  `whatsapp_hash` char(64) DEFAULT NULL,
  `kategori` varchar(100) NOT NULL,
  `isi` longtext NOT NULL,
  `status` enum('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
  `catatan_admin` longtext DEFAULT NULL,
  `consent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pengajuan_layanan`
--

CREATE TABLE `pengajuan_layanan` (
  `id` int(10) UNSIGNED NOT NULL,
  `kode_layanan` varchar(30) NOT NULL,
  `pelayanan_id` int(10) UNSIGNED DEFAULT NULL,
  `nama` longtext NOT NULL,
  `whatsapp` longtext NOT NULL,
  `whatsapp_hash` char(64) DEFAULT NULL,
  `jenis_layanan` varchar(150) NOT NULL,
  `keterangan` longtext NOT NULL,
  `status` enum('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
  `catatan_admin` longtext DEFAULT NULL,
  `consent_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengajuan_layanan`
--

INSERT INTO `pengajuan_layanan` (`id`, `kode_layanan`, `pelayanan_id`, `nama`, `whatsapp`, `whatsapp_hash`, `jenis_layanan`, `keterangan`, `status`, `catatan_admin`, `consent_at`, `created_at`, `updated_at`) VALUES
(1, 'LYN-20260819-F6AC36', 1, 'enc:v1:QxaOQTBYvI3pum6qSHGDxRn6EWwGIV7luYFMvqawkxLOcAlAc7vwB4z59lAdYj2OwMbNaR99j/f0UW+2a1hsUHU=', 'enc:v1:ICoHvrFyRQa02fxdY46A0dhSctwSEvBfTWSqph6BAyC9pyIgOA3z3lYBIeCyWBLycVh6g7Y/EQsc84WjSUwu4SU=', '39b20c8fe2885894405ad39aac666f4e948a52a41c8ca1d61d9534b14716ba69', 'Surat Keterangan', 'enc:v1:x6wcX9DWLdJCDojqK16nMed9angQ8YnoRde7u6V86YLfMf8trjEdlxa0DBEQd3GgHfVuX6b+W53sW3TPpJfPO/o=', 'diproses', 'enc:v1:H+HZr+gIU8wTChmdc3W6DUd9Stn21N815O8ys/Ts3R8UouQbdDUbCzJhS4fvwETKQfSK+lJD29saGI5bTqA4O/4=', NULL, '2026-08-18 18:27:40', '2026-08-24 14:30:58'),
(2, 'LYN-20260819-19249B', 1, 'enc:v1:AL5DY130WvO/ss9m2ucqU73p17BEqukegzq6d/leC9d9UcoQwGP3MixDYT5Aql8pjWYZ63tG4MkFKoo5DU+paOs=', 'enc:v1:p20LC04Ig7h0reMDcxKNOeOujW37LRAIPJgcc6eMpbG6v0TCRxvuR0jPznG2fgS0H21QygmFYzT+HzpTda3O8yw=', '39b20c8fe2885894405ad39aac666f4e948a52a41c8ca1d61d9534b14716ba69', 'Surat Keterangan', 'enc:v1:o8WeI7bBW1vvIaRTp+6kZqwDvqwglfMKILvHE0xxI//NkNVoRsoWtGZ51h1nLKnnq+UUEeDsLjS9zFmpUldD08c=', 'baru', NULL, '2026-08-19 13:32:19', '2026-08-19 06:32:19', '2026-08-24 14:30:58'),
(3, 'LYN-20260822-7C1046', 1, 'enc:v1:Qwk6knaqikZeRc2YGSdm9RnNF9Zyl5YV6gioe2GLVdlFda1lrYP9fhQiriOJEaYp4iDUbiOUkBxpwxSmz2LbXck=', 'enc:v1:dA2S3xDE36ZGShKG6N+pgM6Mb8g7vF/riMcolBfrL5nWZWDHTbGQwLysPiVJ3Xioo2REJEJY60rsGsiYdqZ8vsQ=', '39b20c8fe2885894405ad39aac666f4e948a52a41c8ca1d61d9534b14716ba69', 'Surat Keterangan', 'enc:v1:H02zbSmnxXmj7ZwDnM3BHT5etQJR9MQ2YyUjo7Qw9Kr8bG0aUtp8JLs9sF2ywOFY/M6WT00iAPMntnCUd9FSVi8=', 'baru', NULL, '2026-08-22 14:34:13', '2026-08-22 07:34:13', '2026-08-24 14:30:58'),
(4, 'LYN-20260823-4BE4DB', 1, 'enc:v1:cJe/LWx9qe2AYrXx8CY6oZzmJltjb0OMihfA8jle2KDCWLb12Wa0Dd4EWOQQ4ms/eeSvzBQGjqebwdE8TQyFq8w=', 'enc:v1:wTHNef+7f5k7qH33cowKGU6Ffnb9VXr1I77lYjkfKfOCALqvCNK1llP9ZnbUsBbsUR3lqHeH5Mmg0yXSH5uXWKo=', '39b20c8fe2885894405ad39aac666f4e948a52a41c8ca1d61d9534b14716ba69', 'Surat Keterangan', 'enc:v1:+JnCzHYinTg7E68u1XcsJXQ7ZpIVR9/kcvih+4IrATuShILaaNnnoOAjnXrO2jyWPkhbw2ktQp0b9/Qkog1IrtQ=', 'diproses', NULL, '2026-08-23 14:24:48', '2026-08-23 07:24:48', '2026-08-24 14:30:58'),
(5, 'LYN-20260824-8DB543', 1, 'enc:v1:g1KvMhMCPirhS/vqqfXUOHnGcnK53twsLo5GGeiURaBSeO8=', 'enc:v1:Z2w3kIstA1qFw66vRcbKbq96+hO2c/bFeMfxuaLrNNeWcJzgCv8tew==', '933d3185a8041911b7e3859f8c67b71f10f384d3b3ff5843ced5cfe0308ef496', 'Surat Keterangan', 'enc:v1:isX90Bw2NkmFJnvtGfrxceLvGBVuWf3xkQ/XMGQchskXPW3OZHC6nc9+LS860rIFCzOCVHl2kdE9V4r4CA==', 'baru', NULL, '2026-08-24 21:37:42', '2026-08-24 14:37:42', '2026-08-24 14:37:42');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `nama_desa` varchar(120) NOT NULL DEFAULT 'Desa Kedungkumpul',
  `kecamatan` varchar(120) NOT NULL DEFAULT 'Sarirejo',
  `kabupaten` varchar(120) NOT NULL DEFAULT 'Lamongan',
  `provinsi` varchar(120) NOT NULL DEFAULT 'Jawa Timur',
  `logo` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `telepon` varchar(50) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `facebook` varchar(255) DEFAULT NULL,
  `youtube` varchar(255) DEFAULT NULL,
  `jam_pelayanan` text DEFAULT NULL,
  `footer_text` text DEFAULT NULL,
  `footer_tagline` varchar(180) DEFAULT NULL,
  `website_url` varchar(255) DEFAULT NULL,
  `seo_description` varchar(255) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `nama_desa`, `kecamatan`, `kabupaten`, `provinsi`, `logo`, `alamat`, `telepon`, `whatsapp`, `email`, `instagram`, `facebook`, `youtube`, `jam_pelayanan`, `footer_text`, `footer_tagline`, `website_url`, `seo_description`, `latitude`, `longitude`, `updated_at`) VALUES
(1, 'Desa Kedungkumpul', 'Sarirejo', 'Lamongan', 'Jawa Timur', 'uploads/site/fc5163060acbe407b4872780c315ebbe.png', 'Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan', '', '', '', '', '', '', 'Senin - Jumat', 'Portal informasi dan pelayanan Pemerintah Desa Kedungkumpul.', 'Digital • Informatif • Transparan', '', 'Website resmi Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan.', -7.2031763, 112.4207147, '2026-08-24 09:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `umkm`
--

CREATE TABLE `umkm` (
  `id` int(10) UNSIGNED NOT NULL,
  `dusun_id` int(10) UNSIGNED DEFAULT NULL,
  `nama` varchar(180) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `pemilik` varchar(150) DEFAULT NULL,
  `kategori` varchar(120) DEFAULT NULL,
  `deskripsi` longtext DEFAULT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(50) DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL,
  `marketplace` varchar(255) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `unggulan` tinyint(1) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `umkm`
--

INSERT INTO `umkm` (`id`, `dusun_id`, `nama`, `slug`, `pemilik`, `kategori`, `deskripsi`, `gambar`, `whatsapp`, `instagram`, `marketplace`, `alamat`, `latitude`, `longitude`, `unggulan`, `aktif`, `created_at`, `updated_at`) VALUES
(2, 5, 'DIMSUM ENDUL', 'dimsum-endul', '', 'Kuliner', 'Dimsum Endul adalah usaha mikro, kecil, dan menengah (UMKM) kuliner yang menyajikan aneka olahan dimsum dan camilan olahan daging bercita rasa lezat (Pure Deliciousness!) dengan harga terjangkau. Berlokasi di Dusun Kepuh, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Dimsum Endul hadir menjadi pilihan favorit untuk camilan harian maupun hidangan acara bersantai.\r\n\r\nMenu & Variasi Produk (Harga serba Rp10.000 / porsi)\r\n\r\nSiomai Dimsum: Dimsum kukus klasik yang gurih dan lembut.\r\n\r\nSiomai Goreng: Kreasi dimsum goreng renyah di luar, lembut di dalam.\r\n\r\nGohjong: Olahan daging gulung khas beraroma rempah lezat.\r\n\r\nNori Roll: Dimsum balut rumput laut yang kaya rasa.\r\n\r\nUdang Rambutan: Camilan olahan udang berbaju mie renyah berbentuk bulat.\r\n\r\nSate Kepal: Olahan daging kepal bakar/goreng praktis dengan tusukan sate.\r\n\r\nSiomai Wonton: Pangsit siomai lembut khas yang nikmat disantap hangat.\r\n\r\nUdang Keju: Kombinasi gurihnya udang dan lelehan keju favorit.', 'uploads/umkm/40c83a0b27de34ea4400985b0b56179b.png', '0823-3071-8642', '', '', 'Dusun Kepuh, Desa Kedungkumpul, Kec. Sarirejo, Kab. Lamongan', -7.2032140, 112.4323960, 1, 1, '2026-08-24 14:27:25', '2026-08-24 16:47:46'),
(3, 5, 'SANDAL PERKASA', 'sandal-perkasa', '', 'Kerajinan', 'Sendal Perkasa adalah usaha mikro, kecil, dan menengah (UMKM) yang bergerak di bidang manufaktur dan perdagangan alas kaki, khususnya berbagai variasi sandal berkualitas. Berlokasi di Dusun Kepuh, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Sendal Perkasa menghadirkan produk sandal yang mengutamakan daya tahan, kenyamanan penggunaan sehari-hari, serta harga yang ramah di kantong.\r\n\r\nKeunggulan Produk\r\n\r\nKuat & Tahan Lama: Dibuat dengan material pilihan yang terbukti awet untuk pemakaian jangka panjang.\r\n\r\nNyaman Dipakai: Desain ergonomis yang pas di kaki untuk mendukung aktivitas harian.\r\n\r\nHarga Terjangkau: Menawarkan kualitas terbaik dengan harga yang bersahabat bagi seluruh lapisan masyarakat.\r\n\r\nBeragam Varian: Menyediakan bermacam model dan corak alas kaki, mulai dari sandal santai dewasa hingga motif menarik untuk anak-anak.', 'uploads/umkm/7c67a0befa5a4f9b56fbbef32ac3294e.png', '0838-4347-5526', '', '', 'Dusun Kepuh, Desa Kedungkumpul, Kec. Sarirejo, Kab. Lamongan', -7.2021970, 112.4327010, 1, 1, '2026-08-24 14:28:14', '2026-08-24 16:59:18'),
(4, 3, 'MIE KEDUWUL', 'mie-keduwul', '', 'Kuliner', 'Mie Keduwul adalah usaha mikro, kecil, dan menengah (UMKM) produsen bahan baku mie yang berlokasi di Dusun Prembukan, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan. Mengusung komitmen untuk menyediakan bahan baku mie berkualitas premium, Mie Keduwul hadir sebagai mitra terpercaya bagi para pelaku usaha kuliner—mulai dari pedagang mie ayam, bakso, pedagang kedai mie, hingga bisnis katering—maupun konsumsi rumah tangga.\r\nKeunggulan & Layanan\r\n\r\nBahan Baku Berkualitas: Diproduksi dengan standar higienis untuk menghasilkan tekstur mie yang kenyal, lezat, dan pas dipadukan dengan berbagai racikan bumbu.\r\n\r\nMitra Usaha Kuliner: Solusi pasokan mie mentah yang konsisten dan andal untuk mendukung kelancaran operasional bisnis kuliner Anda.\r\n\r\nMenerima Pesanan: Melayani pembelian untuk kebutuhan partai besar (grosir) maupun eceran.', 'uploads/umkm/dcaf985a9034008a2a9741dc82ec7b76.png', '0857-9033-1829', '', '', 'Dusun keduwul, Desa Kedungkumpul, Kec. Sarirejo, Kab. Lamongan', -7.2035370, 112.4218820, 1, 1, '2026-08-24 14:28:37', '2026-08-24 16:52:00'),
(5, 2, 'AFAH BAKERY', 'afah-bakery', '', 'Kuliner', 'Afah Bakery adalah usaha mikro, kecil, dan menengah (UMKM) yang bergerak di bidang industri kuliner, khususnya produk olahan roti dan kue (bakery). Berlokasi di Dusun Kemlaten, Desa Kedungkumpul, Kecamatan Sarirejo, Kabupaten Lamongan, Afah Bakery berkomitmen menyajikan produk roti yang lezat, segar, dan berkualitas untuk memenuhi kebutuhan konsumsi harian maupun acara spesial.\r\n\r\nProduk Utama\r\n\r\nRoti Tawar: Tekstur lembut yang cocok untuk sarapan keluarga atau bahan baku usaha olahan roti.\r\n\r\nRoti Burger: Roti bernutrisi dengan taburan wijen yang siap digunakan untuk kreasi burger rumahan maupun usaha kuliner.\r\n\r\nDonat & Lainnya: Berbagai varian donat manis dan aneka olahan roti lezat lainnya.\r\n\r\nLayanan dan Pemesanan\r\n\r\nAfah Bakery menerima pemesanan grosir, eceran, maupun pesanan khusus untuk berbagai acara (syukuran, acara sekolah, rapat, dan pesta).', 'uploads/umkm/9c042e92dfeb37d462a9b5feb80e1a52.png', '0895-1234-5678', '', '', 'Dusun Kemlaten, Desa Kedungkumpul, Kec. Sarirejo, Kab. Lamongan', NULL, NULL, 1, 1, '2026-08-24 14:29:22', '2026-08-24 16:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `whatsapp_link_settings`
--

CREATE TABLE `whatsapp_link_settings` (
  `id` tinyint(3) UNSIGNED NOT NULL,
  `sekdes_name` varchar(120) DEFAULT NULL,
  `sekdes_whatsapp` longtext DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 0,
  `template_layanan` text NOT NULL,
  `template_pengaduan` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `whatsapp_link_settings`
--

INSERT INTO `whatsapp_link_settings` (`id`, `sekdes_name`, `sekdes_whatsapp`, `aktif`, `template_layanan`, `template_pengaduan`, `updated_at`) VALUES
(1, 'Sekretaris Desa', 'enc:v1:3nN75F4LE0Rq90tuilYMcUB7qD8h/ar4AJKPPhwW5g/AwH9Yco0wvw==', 1, 'Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\r\n\r\nSaya {nama} telah mengajukan pelayanan melalui website desa.\r\nKode pengajuan: {kode}\r\nJenis layanan: {layanan}\r\n\r\nMohon dapat ditindaklanjuti. Terima kasih.', 'Halo Bapak/Ibu Sekdes Desa Kedungkumpul.\r\n\r\nSaya {nama} telah mengirim pengaduan melalui website desa.\r\nKode pengaduan: {kode}\r\nKategori: {kategori}\r\n\r\nMohon dapat ditindaklanjuti. Terima kasih.', '2026-08-24 14:34:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `aparatur`
--
ALTER TABLE `aparatur`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_aparatur_dusun` (`dusun_id`),
  ADD KEY `idx_aparatur_scope` (`aktif`,`dusun_id`,`urutan`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_audit_admin_time` (`admin_id`,`created_at`),
  ADD KEY `idx_audit_time` (`created_at`);

--
-- Indexes for table `berita`
--
ALTER TABLE `berita`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_berita_status` (`status`),
  ADD KEY `idx_berita_published` (`published_at`),
  ADD KEY `idx_berita_status_tanggal` (`status`,`published_at`);

--
-- Indexes for table `dusun`
--
ALTER TABLE `dusun`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_dusun_aktif_urutan` (`aktif`,`urutan`);

--
-- Indexes for table `home_settings`
--
ALTER TABLE `home_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_login_lookup` (`identity`,`ip_address`,`success`,`attempted_at`),
  ADD KEY `idx_login_time` (`attempted_at`);

--
-- Indexes for table `notification_logs`
--
ALTER TABLE `notification_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notification_time` (`created_at`),
  ADD KEY `idx_notification_submission` (`submission_type`,`submission_code`);

--
-- Indexes for table `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `page_hero_settings`
--
ALTER TABLE `page_hero_settings`
  ADD PRIMARY KEY (`page_key`);

--
-- Indexes for table `pelayanan_jenis`
--
ALTER TABLE `pelayanan_jenis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pelayanan_aktif` (`aktif`,`urutan`);

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_pengaduan` (`kode_pengaduan`),
  ADD KEY `idx_pengaduan_status` (`status`),
  ADD KEY `idx_pengaduan_created` (`created_at`),
  ADD KEY `idx_pengaduan_phone_hash` (`whatsapp_hash`),
  ADD KEY `idx_pengaduan_status_tanggal` (`status`,`created_at`);

--
-- Indexes for table `pengajuan_layanan`
--
ALTER TABLE `pengajuan_layanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_layanan` (`kode_layanan`),
  ADD KEY `idx_layanan_status` (`status`),
  ADD KEY `idx_layanan_created` (`created_at`),
  ADD KEY `idx_layanan_phone_hash` (`whatsapp_hash`),
  ADD KEY `idx_layanan_status_tanggal` (`status`,`created_at`),
  ADD KEY `fk_pengajuan_jenis` (`pelayanan_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `umkm`
--
ALTER TABLE `umkm`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_umkm_dusun` (`dusun_id`),
  ADD KEY `idx_umkm_aktif_unggulan` (`aktif`,`unggulan`);

--
-- Indexes for table `whatsapp_link_settings`
--
ALTER TABLE `whatsapp_link_settings`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `aparatur`
--
ALTER TABLE `aparatur`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=130;

--
-- AUTO_INCREMENT for table `berita`
--
ALTER TABLE `berita`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dusun`
--
ALTER TABLE `dusun`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `notification_logs`
--
ALTER TABLE `notification_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pelayanan_jenis`
--
ALTER TABLE `pelayanan_jenis`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pengajuan_layanan`
--
ALTER TABLE `pengajuan_layanan`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `umkm`
--
ALTER TABLE `umkm`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aparatur`
--
ALTER TABLE `aparatur`
  ADD CONSTRAINT `fk_aparatur_dusun` FOREIGN KEY (`dusun_id`) REFERENCES `dusun` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `fk_audit_admin` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `pengajuan_layanan`
--
ALTER TABLE `pengajuan_layanan`
  ADD CONSTRAINT `fk_pengajuan_jenis` FOREIGN KEY (`pelayanan_id`) REFERENCES `pelayanan_jenis` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `umkm`
--
ALTER TABLE `umkm`
  ADD CONSTRAINT `fk_umkm_dusun` FOREIGN KEY (`dusun_id`) REFERENCES `dusun` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
