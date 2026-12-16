-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20260330.e0748802af
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 16, 2026 at 06:09 AM
-- Server version: 8.0.40
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem-akademik`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guru`
--

CREATE TABLE `guru` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `nip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guru`
--

INSERT INTO `guru` (`id`, `user_id`, `nip`, `nama`, `foto`, `jenis_kelamin`, `alamat`, `no_telepon`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, '198501012010011001', 'Budi Santoso', NULL, 'P', 'Semarang', '081234567811', 'aktif', '2026-12-14 12:23:47', '2026-12-14 23:22:39'),
(2, 7, '199712302020122111', 'Nida Hanifah', 'xBlo8BYK95K5PcDUTOXcamU9ACA2Is0CllMPVJGQ.jpg', 'L', 'Jl. Krakatau VII No. 7', '0812345678909', 'aktif', '2026-12-15 08:51:27', '2026-12-16 00:53:03'),
(3, 8, '199912122020122112', 'Aurellia Callista', NULL, 'P', 'Jl. Citarum', '0812345678999', 'aktif', '2026-12-15 09:44:05', '2026-12-15 09:44:05');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal`
--

CREATE TABLE `jadwal` (
  `id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint UNSIGNED NOT NULL,
  `guru_id` bigint UNSIGNED NOT NULL,
  `mata_pelajaran_id` bigint UNSIGNED NOT NULL,
  `tahun_ajaran_id` bigint UNSIGNED NOT NULL,
  `hari` enum('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `ruangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `jadwal`
--

INSERT INTO `jadwal` (`id`, `kelas_id`, `guru_id`, `mata_pelajaran_id`, `tahun_ajaran_id`, `hari`, `jam_mulai`, `jam_selesai`, `ruangan`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 1, 2, 'Selasa', '12:00:00', '15:00:00', 'Lab. Komputer 401', '2026-12-14 23:41:08', '2026-12-14 23:41:48'),
(2, 3, 2, 2, 2, 'Rabu', '01:02:00', '02:00:00', 'Kelas X IPA 2', '2026-12-15 09:00:24', '2026-12-15 11:02:27'),
(3, 2, 3, 3, 2, 'Kamis', '09:00:00', '11:00:00', 'Kelas X IPA 1', '2026-12-15 09:55:54', '2026-12-15 09:55:54'),
(5, 2, 2, 2, 2, 'Senin', '10:00:00', '11:00:00', 'Kelas X IPA 1', '2026-12-15 10:09:58', '2026-12-15 10:12:10');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kelas`
--

CREATE TABLE `kelas` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tingkat` enum('X','XI','XII') COLLATE utf8mb4_unicode_ci NOT NULL,
  `wali_kelas_id` bigint UNSIGNED DEFAULT NULL,
  `tahun_ajaran_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kelas`
--

INSERT INTO `kelas` (`id`, `nama_kelas`, `tingkat`, `wali_kelas_id`, `tahun_ajaran_id`, `created_at`, `updated_at`) VALUES
(2, 'X IPA 1', 'X', 1, 2, '2026-12-14 21:22:09', '2026-12-14 21:22:09'),
(3, 'X IPA 2', 'X', 2, 2, '2026-12-15 08:58:05', '2026-12-15 08:58:05');

-- --------------------------------------------------------

--
-- Table structure for table `mata_pelajaran`
--

CREATE TABLE `mata_pelajaran` (
  `id` bigint UNSIGNED NOT NULL,
  `kode_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_mapel` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `jumlah_jam` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mata_pelajaran`
--

INSERT INTO `mata_pelajaran` (`id`, `kode_mapel`, `nama_mapel`, `deskripsi`, `jumlah_jam`, `created_at`, `updated_at`) VALUES
(1, 'MTK-01', 'Matematika', NULL, 2, '2026-12-14 22:09:49', '2026-12-14 22:16:52'),
(2, 'ENG-02', 'Bahasa Inggris', NULL, 3, '2026-12-15 08:55:52', '2026-12-15 08:56:58'),
(3, 'BIO-03', 'Biologi', NULL, 2, '2026-12-15 09:40:13', '2026-12-15 09:40:13'),
(4, 'KIM-04', 'Kimia', NULL, 3, '2026-12-15 09:40:47', '2026-12-15 09:40:47');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_12_04_044032_create_gurus_table', 1),
(5, '2026_12_04_044428_create_tahun_ajarans_table', 1),
(6, '2026_12_04_044508_create_mata_pelajarans_table', 1),
(7, '2026_12_04_044558_create_kelas_table', 1),
(8, '2026_12_04_044606_create_siswas_table', 1),
(9, '2026_12_04_044614_create_jadwals_table', 1),
(10, '2026_12_04_044625_create_presensi_siswas_table', 1),
(11, '2026_12_04_044634_create_nilais_table', 1),
(12, '2026_12_08_135717_add_role_to_users_table', 2),
(13, '2026_12_14_090221_create_tagihan_spp_table', 3),
(14, '2026_12_14_090312_create_pembayaran_spp_table', 3),
(15, '2026_12_14_161234_create_users_table', 4),
(16, '2026_12_16_011721_add_foto_to_guru_table', 5),
(17, '2026_12_16_071840_add_foto_to_siswa_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `nilai`
--

CREATE TABLE `nilai` (
  `id` bigint UNSIGNED NOT NULL,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `jadwal_id` bigint UNSIGNED NOT NULL,
  `nilai_tugas` decimal(5,2) DEFAULT NULL,
  `nilai_uts` decimal(5,2) DEFAULT NULL,
  `nilai_uas` decimal(5,2) DEFAULT NULL,
  `nilai_akhir` decimal(5,2) DEFAULT NULL,
  `nilai_huruf` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_publikasi` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nilai`
--

INSERT INTO `nilai` (`id`, `siswa_id`, `jadwal_id`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_akhir`, `nilai_huruf`, `status_publikasi`, `created_at`, `updated_at`) VALUES
(3, 1, 2, 80.00, 75.00, 85.00, 80.50, 'B', 1, '2026-12-15 09:59:33', '2026-12-15 10:13:45'),
(4, 2, 5, 85.00, 70.00, 75.00, 76.50, 'B', 1, '2026-12-15 10:11:42', '2026-12-15 10:13:52'),
(5, 3, 2, 70.00, 80.00, 85.00, 79.00, 'B', 1, '2026-12-15 10:13:06', '2026-12-15 10:14:02');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembayaran_spp`
--

CREATE TABLE `pembayaran_spp` (
  `id` bigint UNSIGNED NOT NULL,
  `tagihan_spp_id` bigint UNSIGNED NOT NULL,
  `order_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gross_amount` bigint UNSIGNED NOT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_url` text COLLATE utf8mb4_unicode_ci,
  `snap_token` text COLLATE utf8mb4_unicode_ci,
  `paid_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayaran_spp`
--

INSERT INTO `pembayaran_spp` (`id`, `tagihan_spp_id`, `order_id`, `transaction_id`, `gross_amount`, `payment_method`, `transaction_status`, `payment_url`, `snap_token`, `paid_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'SPP-1-78562T9S2G2D', 'd1af722a-15fe-4a5e-876b-8fe08edfe6be', 150000, 'qris', 'settlement', NULL, 'a1985d9b-a800-4d60-a238-0f7c9f135d2b', '2026-12-15 10:19:54', '2026-12-15 02:22:01', '2026-12-15 04:17:58'),
(2, 2, 'SPP-2-952NBKZL7NS2', '0a05d6a4-e1f7-48c9-9f54-1ed7cdc84f3b', 150000, 'bank_transfer', 'settlement', NULL, '4309b3b6-2c72-4ac3-b232-40d595120f20', '2026-12-15 12:55:02', '2026-12-15 05:54:01', '2026-12-15 06:44:15'),
(3, 4, 'SPP-4-GSZ6RWXFCXLG', '8f47fc5b-bddf-4a49-a83c-99edd6f3af7c', 150000, 'bank_transfer', 'settlement', NULL, '4238e273-3239-48e9-807f-a3dadf69b9f4', '2026-12-15 14:14:45', '2026-12-15 07:14:07', '2026-12-15 07:14:40'),
(4, 3, 'SPP-3-YF8692GYOBQH', '506c53a6-9e58-4ef9-b597-9c009649f137', 150000, 'qris', 'settlement', NULL, '041488ab-b440-49e4-9139-53c5a46c1087', '2026-12-15 14:30:49', '2026-12-15 07:29:55', '2026-12-15 07:30:44');

-- --------------------------------------------------------

--
-- Table structure for table `presensi_siswa`
--

CREATE TABLE `presensi_siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `jadwal_id` bigint UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `status_kehadiran` enum('hadir','izin','sakit','alpa') COLLATE utf8mb4_unicode_ci NOT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `presensi_siswa`
--

INSERT INTO `presensi_siswa` (`id`, `siswa_id`, `jadwal_id`, `tanggal`, `status_kehadiran`, `keterangan`, `created_at`, `updated_at`) VALUES
(3, 1, 2, '2026-12-15', 'izin', NULL, '2026-12-15 09:58:31', '2026-12-15 10:10:48'),
(4, 2, 5, '2026-12-15', 'hadir', NULL, '2026-12-15 10:10:30', '2026-12-15 10:10:30'),
(5, 3, 2, '2026-12-15', 'sakit', NULL, '2026-12-15 10:10:48', '2026-12-15 10:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('mhzXQdg8UnWeHqnSzXbG4IHNP73LkYtvbU9SUVX3', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiNXp6S1dxYllZVHFiaDc4S0xLU3dBeVhlaHJvTVoxZ0pNc09KS1Z1ViI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9jbGFzcyI7czo1OiJyb3V0ZSI7czoxNzoiYWRtaW4uY2xhc3MuaW5kZXgiO31zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2NDoiZDZjZDIwMGY3NGZlN2UwNDA4MWExNmQzMjdmN2E5NWQ0MWY3MzcxOWEwYTUyOWI0NGY4NjMyZDU2N2MzYzVkNCI7fQ==', 1797400978);

-- --------------------------------------------------------

--
-- Table structure for table `siswa`
--

CREATE TABLE `siswa` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `kelas_id` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nisn` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tempat_lahir` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `no_telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tahun_masuk` year NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswa`
--

INSERT INTO `siswa` (`id`, `user_id`, `kelas_id`, `nis`, `nisn`, `nama`, `foto`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`, `no_telepon`, `tahun_masuk`, `created_at`, `updated_at`) VALUES
(1, 5, 3, '23670060', '0011223344', 'Nida Hanifah', NULL, 'P', 'Brebes', NULL, 'Semarang', '081234567891', '2026', '2026-12-14 21:23:58', '2026-12-15 08:58:43'),
(2, 6, 2, '23670155', '0022446688', 'Aurellia Callista Dewi', NULL, 'P', 'Semarang', NULL, 'Semarang', '081234567800', '2026', '2026-12-14 21:35:00', '2026-12-14 23:23:24'),
(3, 10, 3, '23670097', '0011223377', 'Bayu Sukma', 'wNrvvur56Wx523Fj0SLu1v1TSTEoBK2EwcPrI0kG.jpg', 'L', 'Semarang', '2004-12-20', 'Jl. Sidodadi', '0812345678901', '2026', '2026-12-15 09:54:33', '2026-12-16 00:34:08');

-- --------------------------------------------------------

--
-- Table structure for table `tagihan_spp`
--

CREATE TABLE `tagihan_spp` (
  `id` bigint UNSIGNED NOT NULL,
  `siswa_id` bigint UNSIGNED NOT NULL,
  `bulan` tinyint UNSIGNED NOT NULL,
  `tahun` smallint UNSIGNED NOT NULL,
  `nominal` bigint UNSIGNED NOT NULL,
  `tanggal_jatuh_tempo` date NOT NULL,
  `status` enum('belum_bayar','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_bayar',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tagihan_spp`
--

INSERT INTO `tagihan_spp` (`id`, `siswa_id`, `bulan`, `tahun`, `nominal`, `tanggal_jatuh_tempo`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2026, 150000, '2026-01-30', 'lunas', '2026-12-15 02:21:35', '2026-12-15 04:17:58'),
(2, 2, 1, 2026, 150000, '2026-01-30', 'lunas', '2026-12-15 02:21:35', '2026-12-15 06:44:15'),
(3, 1, 2, 2026, 150000, '2026-02-28', 'lunas', '2026-12-15 07:13:39', '2026-12-15 07:30:44'),
(4, 2, 2, 2026, 150000, '2026-02-28', 'lunas', '2026-12-15 07:13:39', '2026-12-15 07:14:40'),
(5, 1, 3, 2026, 150000, '2026-03-30', 'belum_bayar', '2026-12-15 10:14:39', '2026-12-15 10:14:39'),
(6, 2, 3, 2026, 150000, '2026-03-30', 'belum_bayar', '2026-12-15 10:14:39', '2026-12-15 10:14:39'),
(7, 3, 3, 2026, 150000, '2026-03-30', 'belum_bayar', '2026-12-15 10:14:39', '2026-12-15 10:14:39');

-- --------------------------------------------------------

--
-- Table structure for table `tahun_ajaran`
--

CREATE TABLE `tahun_ajaran` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_tahun_ajaran` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` enum('Ganjil','Genap') COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_mulai` date NOT NULL,
  `tanggal_selesai` date NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tahun_ajaran`
--

INSERT INTO `tahun_ajaran` (`id`, `nama_tahun_ajaran`, `semester`, `tanggal_mulai`, `tanggal_selesai`, `status_aktif`, `created_at`, `updated_at`) VALUES
(1, '2025/2026', 'Genap', '2026-02-22', '2026-07-20', 0, '2026-12-08 10:12:27', '2026-12-15 10:36:14'),
(2, '2026/2027', 'Ganjil', '2026-09-07', '2027-01-22', 1, '2026-12-08 19:57:29', '2026-12-08 19:57:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','guru','siswa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'siswa'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Administrator', 'admin', 'admin@sistemakademik.test', NULL, '$2y$12$7sxOnE51LLF2A67cp7d2i.r3YsIlNrhjUeYLx7AnRJsQ2SZjvXgOW', NULL, '2026-12-14 12:04:50', '2026-12-14 12:04:50', 'admin'),
(2, 'Budi Santoso', '198501012010011001', 'guru01@sistemakademik.test', NULL, '$2y$12$KiveqfAqzp130b0C/w.46uKgqWXjAolWZwGx32zrdm7qZQ73z.bhO', NULL, '2026-12-14 12:23:47', '2026-12-14 12:23:47', 'guru'),
(5, 'Nida Hanifah', '23670060', '23670060@gmail.com', NULL, '$2y$12$jOXBNgfofabcvf3GDfx7UepLcWyR.uxm6LfOJgELJFGyCGE14h2Xm', NULL, '2026-12-14 21:23:57', '2026-12-14 21:23:57', 'siswa'),
(6, 'Aurellia Callista Dewi', '23670155', '23670155@gmail.com', NULL, '$2y$12$8BJK4umofxqqaiPATtbAsu11S2wETlVSX2Nww5lbbzpgmYLas81Xa', NULL, '2026-12-14 21:35:00', '2026-12-14 23:23:24', 'siswa'),
(7, 'Nida Hanifah', '199712302020122111', 'guru@gmail.com', NULL, '$2y$12$g0NRov33f4VnrCRbaTNNAOQlIXllKMgbAFsxHuNCL33Vo1AmC/yGy', NULL, '2026-12-15 08:51:27', '2026-12-15 08:51:27', 'guru'),
(8, 'Aurellia Callista', '199912122020122112', 'Aurell@gmail.com', NULL, '$2y$12$ZLWtS1Uf4IOqmgoFYBmvu.gRZYpm0ggYPALTzliNlQUpCiGR33BEG', NULL, '2026-12-15 09:44:05', '2026-12-15 09:44:05', 'guru'),
(9, 'Bayu Sukma', '200012122020122111', 'Bayu@gmail.co', NULL, '$2y$12$9AY26eFyzCPvxF6FGRWnWu6y8clcs9bYBEm75JAXU.vrC4pDEyo6m', NULL, '2026-12-15 09:47:49', '2026-12-16 00:51:37', 'guru'),
(10, 'Bayu Sukma', '23670097', 'Bayu@gmail.com', NULL, '$2y$12$1/0TWVAVYRYqc37sxOkioejHAllbOckXmsNIV9VmasYy3so1hGDiS', NULL, '2026-12-15 09:54:33', '2026-12-15 09:54:33', 'siswa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `guru`
--
ALTER TABLE `guru`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `guru_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `guru_nip_unique` (`nip`);

--
-- Indexes for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jadwal_kelas_id_foreign` (`kelas_id`),
  ADD KEY `jadwal_guru_id_foreign` (`guru_id`),
  ADD KEY `jadwal_mata_pelajaran_id_foreign` (`mata_pelajaran_id`),
  ADD KEY `jadwal_tahun_ajaran_id_foreign` (`tahun_ajaran_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kelas`
--
ALTER TABLE `kelas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kelas_nama_kelas_tahun_ajaran_id_unique` (`nama_kelas`,`tahun_ajaran_id`),
  ADD KEY `kelas_wali_kelas_id_foreign` (`wali_kelas_id`),
  ADD KEY `kelas_tahun_ajaran_id_foreign` (`tahun_ajaran_id`);

--
-- Indexes for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mata_pelajaran_kode_mapel_unique` (`kode_mapel`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nilai`
--
ALTER TABLE `nilai`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nilai_siswa_id_jadwal_id_unique` (`siswa_id`,`jadwal_id`),
  ADD KEY `nilai_jadwal_id_foreign` (`jadwal_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pembayaran_spp`
--
ALTER TABLE `pembayaran_spp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pembayaran_spp_order_id_unique` (`order_id`),
  ADD UNIQUE KEY `pembayaran_spp_transaction_id_unique` (`transaction_id`),
  ADD KEY `pembayaran_spp_tagihan_spp_id_foreign` (`tagihan_spp_id`);

--
-- Indexes for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `presensi_siswa_siswa_id_jadwal_id_tanggal_unique` (`siswa_id`,`jadwal_id`,`tanggal`),
  ADD KEY `presensi_siswa_jadwal_id_foreign` (`jadwal_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswa`
--
ALTER TABLE `siswa`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswa_user_id_unique` (`user_id`),
  ADD UNIQUE KEY `siswa_nis_unique` (`nis`),
  ADD UNIQUE KEY `siswa_nisn_unique` (`nisn`),
  ADD KEY `siswa_kelas_id_foreign` (`kelas_id`);

--
-- Indexes for table `tagihan_spp`
--
ALTER TABLE `tagihan_spp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tagihan_spp_siswa_periode_unique` (`siswa_id`,`bulan`,`tahun`);

--
-- Indexes for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tahun_ajaran_nama_tahun_ajaran_semester_unique` (`nama_tahun_ajaran`,`semester`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guru`
--
ALTER TABLE `guru`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kelas`
--
ALTER TABLE `kelas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mata_pelajaran`
--
ALTER TABLE `mata_pelajaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `nilai`
--
ALTER TABLE `nilai`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pembayaran_spp`
--
ALTER TABLE `pembayaran_spp`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `siswa`
--
ALTER TABLE `siswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tagihan_spp`
--
ALTER TABLE `tagihan_spp`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tahun_ajaran`
--
ALTER TABLE `tahun_ajaran`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `guru`
--
ALTER TABLE `guru`
  ADD CONSTRAINT `guru_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `jadwal`
--
ALTER TABLE `jadwal`
  ADD CONSTRAINT `jadwal_guru_id_foreign` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `jadwal_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `jadwal_mata_pelajaran_id_foreign` FOREIGN KEY (`mata_pelajaran_id`) REFERENCES `mata_pelajaran` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `jadwal_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `kelas`
--
ALTER TABLE `kelas`
  ADD CONSTRAINT `kelas_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `kelas_wali_kelas_id_foreign` FOREIGN KEY (`wali_kelas_id`) REFERENCES `guru` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `nilai`
--
ALTER TABLE `nilai`
  ADD CONSTRAINT `nilai_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `nilai_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `pembayaran_spp`
--
ALTER TABLE `pembayaran_spp`
  ADD CONSTRAINT `pembayaran_spp_tagihan_spp_id_foreign` FOREIGN KEY (`tagihan_spp_id`) REFERENCES `tagihan_spp` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `presensi_siswa`
--
ALTER TABLE `presensi_siswa`
  ADD CONSTRAINT `presensi_siswa_jadwal_id_foreign` FOREIGN KEY (`jadwal_id`) REFERENCES `jadwal` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `presensi_siswa_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `siswa`
--
ALTER TABLE `siswa`
  ADD CONSTRAINT `siswa_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `siswa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tagihan_spp`
--
ALTER TABLE `tagihan_spp`
  ADD CONSTRAINT `tagihan_spp_siswa_id_foreign` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
