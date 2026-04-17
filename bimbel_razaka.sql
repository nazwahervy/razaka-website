-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 17 Apr 2026 pada 04.59
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bimbel_razaka`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi_detail`
--

CREATE TABLE `absensi_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `absensi_kelas_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` enum('hadir','izin','sakit','alfa') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi_detail`
--

INSERT INTO `absensi_detail` (`id`, `absensi_kelas_id`, `user_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'hadir', '2025-06-25 07:10:17', '2025-06-25 07:10:17'),
(2, 1, 2, 'izin', '2025-06-25 07:10:17', '2025-06-25 07:10:17'),
(3, 2, 1, 'hadir', '2025-06-25 15:33:12', '2025-06-25 15:33:12'),
(4, 2, 2, 'hadir', '2025-06-25 15:34:24', '2025-06-25 15:34:24'),
(5, 3, 2, 'hadir', '2025-06-25 15:40:06', '2025-06-25 15:40:06'),
(6, 4, 2, 'hadir', '2025-06-25 15:45:45', '2025-06-25 15:45:45'),
(7, 5, 3, 'hadir', '2025-06-25 20:48:40', '2025-06-25 20:48:40'),
(8, 6, 6, 'hadir', '2025-09-30 10:34:55', '2025-09-30 10:34:55'),
(9, 7, 7, 'hadir', '2025-09-30 19:53:22', '2025-09-30 19:53:22');

-- --------------------------------------------------------

--
-- Struktur dari tabel `absensi_kelas`
--

CREATE TABLE `absensi_kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paket_bimbel_id` bigint(20) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_mulai` time NOT NULL,
  `waktu_selesai` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `absensi_kelas`
--

INSERT INTO `absensi_kelas` (`id`, `paket_bimbel_id`, `tanggal`, `waktu_mulai`, `waktu_selesai`, `created_at`, `updated_at`) VALUES
(1, 2, '2025-06-25', '08:00:00', '12:00:00', '2025-06-25 07:10:17', '2025-06-25 07:10:17'),
(2, 2, '2025-06-26', '02:00:00', '07:00:00', '2025-06-25 14:46:38', '2025-06-25 14:46:38'),
(3, 2, '2025-06-26', '06:00:00', '07:00:00', '2025-06-25 15:39:48', '2025-06-25 15:39:48'),
(4, 2, '2025-06-26', '06:00:00', '07:00:00', '2025-06-25 15:45:31', '2025-06-25 15:45:31'),
(5, 2, '2025-06-26', '08:00:00', '12:00:00', '2025-06-25 20:47:59', '2025-06-25 20:47:59'),
(6, 5, '2025-10-01', '00:34:00', '00:36:00', '2025-09-30 10:34:38', '2025-09-30 10:34:38'),
(7, 5, '2025-10-01', '09:51:00', '10:51:00', '2025-09-30 19:51:55', '2025-09-30 19:51:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `hasil_tryout`
--

CREATE TABLE `hasil_tryout` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_soal_id` bigint(20) UNSIGNED NOT NULL,
  `jumlah_benar` int(11) NOT NULL,
  `jumlah_salah` int(11) NOT NULL,
  `jumlah_kosong` int(11) NOT NULL,
  `skor` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `hasil_tryout`
--

INSERT INTO `hasil_tryout` (`id`, `user_id`, `jenis_soal_id`, `jumlah_benar`, `jumlah_salah`, `jumlah_kosong`, `skor`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 1, 2, 0, 5, '2025-06-24 22:38:52', '2025-06-24 22:38:52'),
(2, 1, 2, 1, 2, 0, 5, '2025-06-24 22:38:55', '2025-06-24 22:38:55'),
(3, 1, 2, 1, 2, 0, 5, '2025-06-24 22:38:55', '2025-06-24 22:38:55'),
(4, 1, 1, 1, 0, 0, 5, '2025-06-24 22:41:49', '2025-06-24 22:41:49'),
(5, 1, 1, 1, 0, 0, 5, '2025-06-24 22:44:37', '2025-06-24 22:44:37'),
(6, 1, 1, 0, 0, 1, 0, '2025-06-24 22:46:49', '2025-06-24 22:46:49'),
(7, 3, 2, 1, 2, 0, 5, '2025-06-25 20:45:25', '2025-06-25 20:45:25'),
(8, 6, 1, 1, 0, 0, 5, '2025-09-30 10:29:52', '2025-09-30 10:29:52'),
(9, 6, 2, 3, 0, 0, 15, '2025-09-30 10:30:17', '2025-09-30 10:30:17'),
(10, 6, 2, 2, 1, 0, 10, '2025-09-30 10:30:35', '2025-09-30 10:30:35'),
(11, 6, 3, 0, 1, 0, 0, '2025-09-30 10:30:49', '2025-09-30 10:30:49'),
(12, 6, 3, 0, 1, 0, 0, '2025-09-30 10:31:15', '2025-09-30 10:31:15'),
(13, 6, 3, 1, 0, 0, 5, '2025-09-30 10:31:25', '2025-09-30 10:31:25'),
(14, 6, 3, 1, 0, 0, 5, '2025-09-30 19:35:19', '2025-09-30 19:35:19'),
(15, 6, 2, 1, 1, 0, 5, '2025-09-30 19:35:45', '2025-09-30 19:35:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_soal`
--

CREATE TABLE `jenis_soal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(255) NOT NULL,
  `kategori` enum('TIU','TKP','TWK','Full') NOT NULL,
  `ambang_batas` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `jenis_soal`
--

INSERT INTO `jenis_soal` (`id`, `nama`, `kategori`, `ambang_batas`, `created_at`, `updated_at`) VALUES
(1, 'TWK 1', 'TWK', 65, '2025-06-24 15:07:43', '2025-06-24 15:07:43'),
(2, 'TWK 2', 'TWK', 5, '2025-06-24 16:46:33', '2025-06-24 16:46:33'),
(3, 'TIU 1', 'TIU', 130, '2025-06-25 20:46:56', '2025-06-25 20:46:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `materi_kelas`
--

CREATE TABLE `materi_kelas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul_materi` varchar(255) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `paket_bimbel_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `materi_kelas`
--

INSERT INTO `materi_kelas` (`id`, `judul_materi`, `file_path`, `deskripsi`, `paket_bimbel_id`, `created_at`, `updated_at`) VALUES
(1, 'TIU - Analogi', 'materi/3wGfS7X48ZXcwJ93I7Y3CfcSGKpBDW1MdKGa28bf.pdf', NULL, 2, '2025-06-24 09:18:33', '2025-06-24 09:18:33'),
(2, 'TWK', 'materi/bltlg7O1NCc4EbbmyHgQBmUJBczkNucKCop8zddj.pdf', '<p>ini desk</p>', 2, '2025-06-24 09:53:51', '2025-06-24 09:53:51'),
(3, 'TKP 2', 'materi/XfPpFfBzs7OMtqSZZKW5vVGVdDfqjIQUzDGjTr6F.pdf', '<p>ghvh</p>', 2, '2025-06-24 10:01:04', '2025-06-24 10:01:04'),
(4, 'TIU 23', 'materi/ke6dUz6QxBxBNDrpT0JyF8kY7DYjXpWvfWmAsgXD.pdf', '<p>ewruhbe</p>', 2, '2025-06-24 10:01:21', '2025-06-24 10:01:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_06_24_012404_create_paket_bimbels_table', 2),
(5, '2025_06_24_132645_add_jenis_kelamin_to_users_razaka_table', 3),
(6, '2025_06_24_142749_add_nama_kelas_to_paket_bimbel_table', 4),
(7, '2025_06_24_174048_create_paket_pembelian_table', 5),
(8, '2025_06_24_213233_create_jenis_soal_table', 6),
(9, '2025_06_24_223410_create_soal_table', 7),
(10, '2025_06_25_042134_create_hasil_tryout_table', 8),
(11, '2025_06_25_062203_create_absensi_kelas_table', 9),
(12, '2025_06_25_062204_create_absensi_detail_table', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_bimbel`
--

CREATE TABLE `paket_bimbel` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_kelas` varchar(255) NOT NULL,
  `nama_paket` enum('cpns','pppk','polri','tryout_satuan') NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `kuota_peserta` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `paket_bimbel`
--

INSERT INTO `paket_bimbel` (`id`, `nama_kelas`, `nama_paket`, `deskripsi`, `harga`, `kuota_peserta`, `created_at`, `updated_at`) VALUES
(2, 'PK1', 'pppk', 'Kelas PPPK', 10000, 10, '2025-06-24 07:33:28', '2025-06-24 07:33:28'),
(3, 'CP1', 'cpns', 'Kelas CPNS', 10000, 20, '2025-06-25 20:46:25', '2025-06-25 20:46:25'),
(5, 'CP2', 'cpns', 'CPNS', 12555, 1, '2025-06-25 21:08:28', '2025-06-25 21:08:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_bimbel_tryout`
--

CREATE TABLE `paket_bimbel_tryout` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `paket_bimbel_id` bigint(20) UNSIGNED NOT NULL,
  `jenis_soal_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `paket_pembelian`
--

CREATE TABLE `paket_pembelian` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `paket_bimbel_id` bigint(20) UNSIGNED NOT NULL,
  `status_verifikasi` enum('menunggu','valid','tidak_valid') NOT NULL DEFAULT 'menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `paket_pembelian`
--

INSERT INTO `paket_pembelian` (`id`, `user_id`, `paket_bimbel_id`, `status_verifikasi`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'valid', '2025-06-24 10:54:25', '2025-06-24 11:10:55'),
(2, 2, 2, 'valid', '2025-06-24 17:32:11', '2025-06-24 17:32:38'),
(3, 3, 2, 'valid', '2025-06-25 20:43:48', '2025-06-25 20:44:32'),
(4, 4, 5, 'valid', '2025-06-25 21:09:32', '2025-06-25 21:10:46'),
(5, 5, 5, 'valid', '2025-06-25 21:10:33', '2025-06-25 21:10:50'),
(6, 6, 3, 'tidak_valid', '2025-09-30 10:25:39', '2025-09-30 10:27:22'),
(7, 6, 5, 'valid', '2025-09-30 10:28:45', '2025-09-30 10:29:13'),
(8, 8, 2, 'tidak_valid', '2025-09-30 19:37:07', '2025-09-30 19:37:39'),
(9, 8, 3, 'valid', '2025-09-30 19:38:49', '2025-09-30 19:39:45'),
(10, 7, 5, 'valid', '2025-09-30 19:39:22', '2025-09-30 19:39:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('GLhnGmA5GXl4eRRwlVjolIa58gPy8Qc36Yns7iKk', 7, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZXZ3eUJFVU84TEVUZUFNODVua2RLUm82d0N4eU0zZU92MjRuRU13TSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9hYnNlbnNpLzIiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo3O3M6NDoicm9sZSI7czo1OiJhZG1pbiI7fQ==', 1759280718),
('YTibQczO8IxWIru4fD2WwXbTsnezhEemUSbyWCMo', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZDNhdW1Zam1RYldPb3VyamlNdXpyeWwxMFZkdkl3NHpRRDdZMXF1UyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoLWFrdW4iO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo5O3M6NDoicm9sZSI7czo3OiJwZXNlcnRhIjt9', 1759290755);

-- --------------------------------------------------------

--
-- Struktur dari tabel `soal`
--

CREATE TABLE `soal` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis_soal_id` bigint(20) UNSIGNED NOT NULL,
  `pertanyaan` text NOT NULL,
  `pilihan_a` text NOT NULL,
  `pilihan_b` text NOT NULL,
  `pilihan_c` text NOT NULL,
  `pilihan_d` text NOT NULL,
  `pilihan_e` text NOT NULL,
  `jawaban_benar` char(1) NOT NULL,
  `pembahasan` text NOT NULL,
  `tingkat_kesulitan` enum('Mudah','Menengah','Sulit') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `soal`
--

INSERT INTO `soal` (`id`, `jenis_soal_id`, `pertanyaan`, `pilihan_a`, `pilihan_b`, `pilihan_c`, `pilihan_d`, `pilihan_e`, `jawaban_benar`, `pembahasan`, `tingkat_kesulitan`, `created_at`, `updated_at`) VALUES
(1, 1, '1+1', '1', '2', '3', '4', '5', 'b', 'duaa', 'Mudah', '2025-06-24 16:39:39', '2025-06-24 16:39:39'),
(4, 2, '9+1', '1', '4', '9', '10', '3', 'd', 'pembahsan', 'Mudah', '2025-06-24 17:00:20', '2025-06-24 17:00:20'),
(5, 3, '1+2', '3', '45', '5', '4', '6', 'a', 'asdh', 'Mudah', '2025-06-25 20:47:28', '2025-06-25 20:47:28'),
(6, 2, '1+6', '3', '7', '5', '4', '6', 'b', 'ini pembahasan', 'Mudah', '2025-09-30 10:36:56', '2025-09-30 10:36:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users_razaka`
--

CREATE TABLE `users_razaka` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(255) NOT NULL DEFAULT 'Tidak diketahui',
  `nama` varchar(100) NOT NULL,
  `telepon` varchar(13) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users_razaka`
--

INSERT INTO `users_razaka` (`id`, `email`, `jenis_kelamin`, `nama`, `telepon`, `password`, `created_at`, `updated_at`) VALUES
(1, 'nazwaa.eka20@gmail.com', 'Perempuan', 'Nazwa Eka Hervy', '0812345676581', '$2y$12$dba2s12mWPKScizLCuo7HO5inpoEGmTM4y6ymhtqAppwUrNM6GUlm', '2025-06-23 17:58:28', '2025-06-24 06:57:23'),
(2, 'peserta1@gmail.com', 'Tidak diketahui', 'Peserta 1', '0812345678968', '$2y$12$soLVDxi5VOoE7aa4VO9OPehmcyXxQ3YSUZ1jMZFRRqpo7XKqGfCFq', '2025-06-24 17:31:38', '2025-06-24 17:31:38'),
(3, 'nazwa.hervy12@gmail.com', 'Tidak diketahui', 'Nazwa Eka', '0812345678456', '$2y$12$AUqbRJ9mAYqJw8PojKUQsuANojuxvkcwS4Oj6rb2IBzQjmw1ki07.', '2025-06-25 20:43:14', '2025-06-25 20:43:14'),
(4, 'nazwa@gmail.com', 'Tidak diketahui', 'Nazwa', '123456781122', '$2y$12$j.JM3b/JLxvXKyZv3fF4/ueBd5M3FhZJztf/BguZWu58KEMD6yZUS', '2025-06-25 21:09:08', '2025-06-25 21:09:08'),
(5, 'eka@gmail.com', 'Tidak diketahui', 'nazwa', '098978675678', '$2y$12$vY6IW6BO053TrY6AbgKKLepmsX6EOP2TFprCqEIRgmgFAgNSa4wUu', '2025-06-25 21:10:11', '2025-06-25 21:10:11'),
(6, 'pesertaa1@gmail.com', 'Tidak diketahui', 'peserta1', '081234567890', '$2y$12$B/dX4vt1KjzuzngvI58cTeK9/5hyHrqAkxoAh4SKuM7lU1743nPU.', '2025-09-30 10:24:36', '2025-09-30 10:24:36'),
(7, 'peserta2@gmail.com', 'Tidak diketahui', 'peserta2', '081234567890', '$2y$12$dlmucyFGItfHk5nekoboNOakDulZB39rFpWyVK1Ay.RUB/t5blPmm', '2025-09-30 17:43:45', '2025-09-30 17:43:45'),
(8, 'peserta3@gmail.com', 'Tidak diketahui', 'peserta3', '081234567890', '$2y$12$K1ERms3IL1im56x1WYEf2OSxZve1YhB3s2g6WGSsOlJpBhrTWSqAS', '2025-09-30 19:36:35', '2025-09-30 19:36:35'),
(9, 'peserta4@gmail.com', 'Tidak diketahui', 'peserta4', '081234567890', '$2y$12$t9rsmre1iWU4yAEVqs9as.g1JIhlXnE3ynZlU4FT1pylKN56PSZFG', '2025-09-30 20:52:19', '2025-09-30 20:52:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absensi_detail`
--
ALTER TABLE `absensi_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensi_detail_absensi_kelas_id_foreign` (`absensi_kelas_id`),
  ADD KEY `absensi_detail_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `absensi_kelas`
--
ALTER TABLE `absensi_kelas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `absensi_kelas_paket_bimbel_id_foreign` (`paket_bimbel_id`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `hasil_tryout`
--
ALTER TABLE `hasil_tryout`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hasil_tryout_user_id_foreign` (`user_id`),
  ADD KEY `hasil_tryout_jenis_soal_id_foreign` (`jenis_soal_id`);

--
-- Indeks untuk tabel `jenis_soal`
--
ALTER TABLE `jenis_soal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `materi_kelas`
--
ALTER TABLE `materi_kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket_bimbel`
--
ALTER TABLE `paket_bimbel`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket_bimbel_tryout`
--
ALTER TABLE `paket_bimbel_tryout`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `paket_pembelian`
--
ALTER TABLE `paket_pembelian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paket_pembelian_user_id_foreign` (`user_id`),
  ADD KEY `paket_pembelian_paket_bimbel_id_foreign` (`paket_bimbel_id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD PRIMARY KEY (`id`),
  ADD KEY `soal_jenis_soal_id_foreign` (`jenis_soal_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `users_razaka`
--
ALTER TABLE `users_razaka`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absensi_detail`
--
ALTER TABLE `absensi_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `absensi_kelas`
--
ALTER TABLE `absensi_kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `hasil_tryout`
--
ALTER TABLE `hasil_tryout`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `jenis_soal`
--
ALTER TABLE `jenis_soal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `materi_kelas`
--
ALTER TABLE `materi_kelas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `paket_bimbel`
--
ALTER TABLE `paket_bimbel`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `paket_bimbel_tryout`
--
ALTER TABLE `paket_bimbel_tryout`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `paket_pembelian`
--
ALTER TABLE `paket_pembelian`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `soal`
--
ALTER TABLE `soal`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users_razaka`
--
ALTER TABLE `users_razaka`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absensi_detail`
--
ALTER TABLE `absensi_detail`
  ADD CONSTRAINT `absensi_detail_absensi_kelas_id_foreign` FOREIGN KEY (`absensi_kelas_id`) REFERENCES `absensi_kelas` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `absensi_detail_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users_razaka` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `absensi_kelas`
--
ALTER TABLE `absensi_kelas`
  ADD CONSTRAINT `absensi_kelas_paket_bimbel_id_foreign` FOREIGN KEY (`paket_bimbel_id`) REFERENCES `paket_bimbel` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `hasil_tryout`
--
ALTER TABLE `hasil_tryout`
  ADD CONSTRAINT `hasil_tryout_jenis_soal_id_foreign` FOREIGN KEY (`jenis_soal_id`) REFERENCES `jenis_soal` (`id`),
  ADD CONSTRAINT `hasil_tryout_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users_razaka` (`id`);

--
-- Ketidakleluasaan untuk tabel `paket_pembelian`
--
ALTER TABLE `paket_pembelian`
  ADD CONSTRAINT `paket_pembelian_paket_bimbel_id_foreign` FOREIGN KEY (`paket_bimbel_id`) REFERENCES `paket_bimbel` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `paket_pembelian_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users_razaka` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `soal`
--
ALTER TABLE `soal`
  ADD CONSTRAINT `soal_jenis_soal_id_foreign` FOREIGN KEY (`jenis_soal_id`) REFERENCES `jenis_soal` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
