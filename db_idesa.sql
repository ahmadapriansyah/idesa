-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 13 Nov 2026 pada 07.30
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
-- Database: `db_idesa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `connector_keys`
--

CREATE TABLE `connector_keys` (
  `id` int(11) NOT NULL,
  `api_key` varchar(64) NOT NULL,
  `kode_desa` varchar(20) NOT NULL,
  `sumber` enum('OpenSID','DIGIDES') NOT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `connector_keys`
--

INSERT INTO `connector_keys` (`id`, `api_key`, `kode_desa`, `sumber`, `aktif`) VALUES
(1, 'opensid-kepek-key-001', '34.03.12.2001', 'OpenSID', 1),
(2, 'digides-kepek-key-001', '34.03.12.2001', 'DIGIDES', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `data_kementerian`
--

CREATE TABLE `data_kementerian` (
  `id` int(11) NOT NULL,
  `kementerian` enum('Kemendagri','Kemensos','BPS','Kemendikbud') NOT NULL,
  `nik` char(16) NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`payload`)),
  `diterima_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `data_kementerian`
--

INSERT INTO `data_kementerian` (`id`, `kementerian`, `nik`, `payload`, `diterima_at`) VALUES
(1, 'Kemendagri', '3313040404060007', '{\"nik\":\"3313040404060007\",\"no_kk\":\"6543214578987665\",\"nama_lengkap\":\"SULISTO PRAJAMUSTI DININGKRAT\",\"alamat\":\"serengan Rt 02 R jw 05 Surakarta Jawa tengah\",\"kode_desa\":\"34.03.12.2001\"}', '2026-11-05 14:30:59'),
(2, 'Kemensos', '3313040404060007', '{\"nik\":\"3313040404060007\",\"nama\":\"SULISTO PRAJAMUSTI DININGKRAT\",\"id_dtks_ref\":\"DTKS-060007\",\"kode_desa\":\"34.03.12.2001\"}', '2026-11-05 14:31:01'),
(3, 'BPS', '3313040404060007', '{\"nik\":\"3313040404060007\",\"jenis_kelamin\":\"L\",\"tanggal_lahir\":\"1999-07-15\",\"wilayah\":\"34.03.12.2001\"}', '2026-11-05 14:31:03'),
(4, 'Kemendikbud', '3313040404060007', '{\"nik\":\"3313040404060007\",\"nama\":\"SULISTO PRAJAMUSTI DININGKRAT\",\"jenjang_pendidikan\":\"D3\"}', '2026-11-05 14:31:05'),
(5, 'Kemendagri', '3403121508980003', '{\"nik\":\"3403121508980003\",\"no_kk\":\"3403121508980000\",\"nama_lengkap\":\"Contoh Nama\",\"alamat\":\"RT 01 RW 02 Desa Contoh\",\"kode_desa\":\"3403121001\"}', '2026-11-07 03:08:55'),
(6, 'Kemensos', '3403121508980003', '{\"nik\":\"3403121508980003\",\"nama\":\"Contoh Nama\",\"id_dtks_ref\":\"DTKS-980003\",\"kode_desa\":\"3403121001\"}', '2026-11-07 03:08:57'),
(7, 'BPS', '3403121508980003', '{\"nik\":\"3403121508980003\",\"jenis_kelamin\":\"L\",\"tanggal_lahir\":\"1998-08-15\",\"wilayah\":\"3403121001\"}', '2026-11-07 03:08:59'),
(8, 'Kemendikbud', '3403121508980003', '{\"nik\":\"3403121508980003\",\"nama\":\"Contoh Nama\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-07 03:09:01'),
(33, 'Kemendikbud', '3403120101950019', '{\"nik\":\"3403120101950019\",\"nama\":\"Joko Susilo\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:03'),
(34, 'Kemendikbud', '3403120303980018', '{\"nik\":\"3403120303980018\",\"nama\":\"Nani Wijaya\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:05'),
(35, 'Kemendikbud', '3403120404930006', '{\"nik\":\"3403120404930006\",\"nama\":\"Gita Gutawa\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:07'),
(36, 'Kemendikbud', '3403120501880007', '{\"nik\":\"3403120501880007\",\"nama\":\"Cahyo Nugroho\",\"jenjang_pendidikan\":\"SMP\"}', '2026-11-05 22:48:09'),
(37, 'Kemendikbud', '3403120803980012', '{\"nik\":\"3403120803980012\",\"nama\":\"Rina Nose\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:12'),
(38, 'Kemendikbud', '3403120912910017', '{\"nik\":\"3403120912910017\",\"nama\":\"Irfan Bachdim\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:14'),
(39, 'Kemendikbud', '3403121010920001', '{\"nik\":\"3403121010920001\",\"nama\":\"Eko Prasetyo\",\"jenjang_pendidikan\":\"D3\"}', '2026-11-05 22:48:16'),
(40, 'Kemendikbud', '3403121111890008', '{\"nik\":\"3403121111890008\",\"nama\":\"Harni Astuti\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:18'),
(41, 'Kemendikbud', '3403121204850003', '{\"nik\":\"3403121204850003\",\"nama\":\"Agus Setiawan\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:20'),
(42, 'Kemendikbud', '3403121212990020', '{\"nik\":\"3403121212990020\",\"nama\":\"Olga Lydia\",\"jenjang_pendidikan\":\"D3\"}', '2026-11-05 22:48:22'),
(43, 'Kemendikbud', '3403121409940009', '{\"nik\":\"3403121409940009\",\"nama\":\"Dedi Kurniawan\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:24'),
(44, 'Kemendikbud', '3403121606010016', '{\"nik\":\"3403121606010016\",\"nama\":\"Maya Maya\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:26'),
(45, 'Kemendikbud', '3403121708970004', '{\"nik\":\"3403121708970004\",\"nama\":\"Fitri Handayani\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-05 22:48:28'),
(46, 'Kemendikbud', '3403121807830013', '{\"nik\":\"3403121807830013\",\"nama\":\"Giri Susanto\",\"jenjang_pendidikan\":\"SD\"}', '2026-11-05 22:48:30'),
(47, 'Kemendikbud', '3403121910870014', '{\"nik\":\"3403121910870014\",\"nama\":\"Kartika Sari\",\"jenjang_pendidikan\":\"SMP\"}', '2026-11-05 22:48:32'),
(48, 'Kemendikbud', '3403122006900005', '{\"nik\":\"3403122006900005\",\"nama\":\"Bambang Wijaya\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:34'),
(49, 'Kemendikbud', '3403122105960010', '{\"nik\":\"3403122105960010\",\"nama\":\"Indah Permatasari\",\"jenjang_pendidikan\":\"D3\"}', '2026-11-07 02:22:45'),
(50, 'Kemendikbud', '3403122202990015', '{\"nik\":\"3403122202990015\",\"nama\":\"Hendra Hendrawan\",\"jenjang_pendidikan\":\"D3\"}', '2026-11-07 02:22:47'),
(51, 'Kemendikbud', '3403122512950002', '{\"nik\":\"3403122512950002\",\"nama\":\"Dewi Lestari\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:41'),
(52, 'Kemendikbud', '3403123011960011', '{\"nik\":\"3403123011960011\",\"nama\":\"Fajar Ramadhan\",\"jenjang_pendidikan\":\"SMA\"}', '2026-11-05 22:48:43'),
(53, 'Kemensos', '3403120101950019', '{\"nik\":\"3403120101950019\",\"nama\":\"Joko Susilo\",\"id_dtks_ref\":\"DTKS-950019\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:15'),
(54, 'Kemensos', '3403120303980018', '{\"nik\":\"3403120303980018\",\"nama\":\"Nani Wijaya\",\"id_dtks_ref\":\"DTKS-980018\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:17'),
(55, 'Kemensos', '3403120404930006', '{\"nik\":\"3403120404930006\",\"nama\":\"Gita Gutawa\",\"id_dtks_ref\":\"DTKS-930006\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:19'),
(56, 'Kemensos', '3403120501880007', '{\"nik\":\"3403120501880007\",\"nama\":\"Cahyo Nugroho\",\"id_dtks_ref\":\"DTKS-880007\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:21'),
(57, 'Kemensos', '3403120803980012', '{\"nik\":\"3403120803980012\",\"nama\":\"Rina Nose\",\"id_dtks_ref\":\"DTKS-980012\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:23'),
(58, 'Kemensos', '3403120912910017', '{\"nik\":\"3403120912910017\",\"nama\":\"Irfan Bachdim\",\"id_dtks_ref\":\"DTKS-910017\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:25'),
(59, 'Kemensos', '3403121010920001', '{\"nik\":\"3403121010920001\",\"nama\":\"Eko Prasetyo\",\"id_dtks_ref\":\"DTKS-920001\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:27'),
(60, 'Kemensos', '3403121111890008', '{\"nik\":\"3403121111890008\",\"nama\":\"Harni Astuti\",\"id_dtks_ref\":\"DTKS-890008\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:29'),
(61, 'Kemensos', '3403121204850003', '{\"nik\":\"3403121204850003\",\"nama\":\"Agus Setiawan\",\"id_dtks_ref\":\"DTKS-850003\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:31'),
(62, 'Kemensos', '3403121212990020', '{\"nik\":\"3403121212990020\",\"nama\":\"Olga Lydia\",\"id_dtks_ref\":\"DTKS-990020\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:33'),
(63, 'Kemensos', '3403121409940009', '{\"nik\":\"3403121409940009\",\"nama\":\"Dedi Kurniawan\",\"id_dtks_ref\":\"DTKS-940009\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:35'),
(64, 'Kemensos', '3403121606010016', '{\"nik\":\"3403121606010016\",\"nama\":\"Maya Maya\",\"id_dtks_ref\":\"DTKS-010016\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:37'),
(65, 'Kemensos', '3403121708970004', '{\"nik\":\"3403121708970004\",\"nama\":\"Fitri Handayani\",\"id_dtks_ref\":\"DTKS-970004\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:40'),
(66, 'Kemensos', '3403121807830013', '{\"nik\":\"3403121807830013\",\"nama\":\"Giri Susanto\",\"id_dtks_ref\":\"DTKS-830013\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:42'),
(67, 'Kemensos', '3403121910870014', '{\"nik\":\"3403121910870014\",\"nama\":\"Kartika Sari\",\"id_dtks_ref\":\"DTKS-870014\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:44'),
(68, 'Kemensos', '3403122006900005', '{\"nik\":\"3403122006900005\",\"nama\":\"Bambang Wijaya\",\"id_dtks_ref\":\"DTKS-900005\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:46'),
(69, 'Kemensos', '3403122105960010', '{\"nik\":\"3403122105960010\",\"nama\":\"Indah Permatasari\",\"id_dtks_ref\":\"DTKS-960010\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:48'),
(70, 'Kemensos', '3403122202990015', '{\"nik\":\"3403122202990015\",\"nama\":\"Hendra Hendrawan\",\"id_dtks_ref\":\"DTKS-990015\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:50'),
(71, 'Kemensos', '3403122512950002', '{\"nik\":\"3403122512950002\",\"nama\":\"Dewi Lestari\",\"id_dtks_ref\":\"DTKS-950002\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:52'),
(72, 'Kemensos', '3403123011960011', '{\"nik\":\"3403123011960011\",\"nama\":\"Fajar Ramadhan\",\"id_dtks_ref\":\"DTKS-960011\",\"kode_desa\":\"3403121001\"}', '2026-11-05 22:41:54'),
(101, 'Kemendagri', '3313040404060005', '{\"nik\":\"3313040404060005\",\"no_kk\":\"6543214578987643\",\"nama_lengkap\":\"Mulyadi\",\"alamat\":\"SURAKARTA RT 02 RW 05 JAWA TENGAH\",\"kode_desa\":\"3403121001\"}', '2026-11-07 02:37:46'),
(102, 'Kemensos', '3313040404060005', '{\"nik\":\"3313040404060005\",\"nama\":\"Mulyadi\",\"id_dtks_ref\":\"DTKS-060005\",\"kode_desa\":\"3403121001\"}', '2026-11-07 02:37:48'),
(103, 'BPS', '3313040404060005', '{\"nik\":\"3313040404060005\",\"jenis_kelamin\":\"L\",\"tanggal_lahir\":\"2006-05-12\",\"wilayah\":\"3403121001\"}', '2026-11-07 02:37:50'),
(104, 'Kemendikbud', '3313040404060005', '{\"nik\":\"3313040404060005\",\"nama\":\"Mulyadi\",\"jenjang_pendidikan\":\"S1\"}', '2026-11-07 02:37:52'),
(105, 'Kemendagri', '2173617231236132', '{\"nik\":\"2173617231236132\",\"no_kk\":\"2131421461724612\",\"nama_lengkap\":\"Mulyadi\",\"alamat\":\"kepek rt 02 rw 05 wonosari gunung kidul\",\"kode_desa\":\"3403121001\"}', '2026-11-07 03:08:02'),
(106, 'Kemensos', '2173617231236132', '{\"nik\":\"2173617231236132\",\"nama\":\"Mulyadi\",\"id_dtks_ref\":\"DTKS-236132\",\"kode_desa\":\"3403121001\"}', '2026-11-07 03:08:04'),
(107, 'BPS', '2173617231236132', '{\"nik\":\"2173617231236132\",\"jenis_kelamin\":\"L\",\"tanggal_lahir\":\"1998-01-08\",\"wilayah\":\"3403121001\"}', '2026-11-07 03:08:06'),
(108, 'Kemendikbud', '2173617231236132', '{\"nik\":\"2173617231236132\",\"nama\":\"Mulyadi\",\"jenjang_pendidikan\":\"Tidak Sekolah\"}', '2026-11-07 03:08:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_desa`
--

CREATE TABLE `master_desa` (
  `kode_desa` varchar(20) NOT NULL,
  `nama_desa` varchar(100) NOT NULL,
  `kecamatan` varchar(100) NOT NULL,
  `kabupaten` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `master_desa`
--

INSERT INTO `master_desa` (`kode_desa`, `nama_desa`, `kecamatan`, `kabupaten`) VALUES
('34.03.12.2001', 'Kepek', 'Kapanewon Wonosari', 'Kab. Gunungkidul'),
('340312', 'Desa Kepek', 'Wonosari', 'Gunungkidul'),
('3403121001', 'Desa Kepek', 'Wonosari', 'Gunungkidul');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penduduk`
--

CREATE TABLE `penduduk` (
  `nik` char(16) NOT NULL,
  `no_kk` char(16) NOT NULL,
  `nama_lengkap` varchar(150) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tgl_lahir` date NOT NULL,
  `pendidikan` varchar(30) NOT NULL DEFAULT 'SMA',
  `alamat` text NOT NULL,
  `padukuhan` varchar(50) DEFAULT 'Kepek I',
  `kode_desa` varchar(20) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penduduk`
--

INSERT INTO `penduduk` (`nik`, `no_kk`, `nama_lengkap`, `jenis_kelamin`, `tgl_lahir`, `pendidikan`, `alamat`, `padukuhan`, `kode_desa`, `updated_at`) VALUES
('2173617231236132', '2131421461724612', 'Mulyadi', 'L', '1998-01-08', 'Tidak Sekolah', 'kepek rt 02 rw 05 wonosari gunung kidul', 'Kepek I', '3403121001', '2026-11-07 03:08:00'),
('3313040404060005', '6543214578987643', 'Mulyadi', 'L', '2006-05-12', 'S1', 'SURAKARTA RT 02 RW 05 JAWA TENGAH', 'Kepek I', '3403121001', '2026-11-07 02:37:44'),
('3403120101950019', '3403120101950000', 'Joko Susilo', 'L', '1995-01-01', 'SMA', 'RT 07 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403120303980018', '3403120303980000', 'Nani Wijaya', 'P', '1998-03-03', 'S1', 'RT 02 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403120404930006', '3403120404930000', 'Gita Gutawa', 'P', '1993-04-04', 'S1', 'Jl. Dahlia No. 12 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403120501880007', '3403120501880000', 'Cahyo Nugroho', 'L', '1988-01-05', 'SMP', 'RT 03 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403120504920007', '3403120504920000', 'Gilang Pratama', 'L', '1992-04-05', 'S1', 'RT 03 RW 05 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403120803980012', '3403120803980000', 'Rina Nose', 'P', '1998-03-08', 'SMA', 'RT 03 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403120810910010', '3403120810910000', 'Elvira Devinamira', 'P', '1991-10-08', 'SMA', 'Jl. Mawar No. 08 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403120912910017', '3403120912910000', 'Irfan Bachdim', 'L', '1991-12-09', 'S1', 'Jl. Mawar No. 10 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121010920001', '3403121010920000', 'Eko Prasetyo', 'L', '1992-10-10', 'D3', 'RT 05 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121011950005', '3403121011950000', 'Fikri Haikal', 'L', '1995-11-10', 'D3', 'Jl. Kenanga No. 12 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403121111890008', '3403121111890000', 'Harni Astuti', 'P', '1989-11-11', 'SMA', 'RT 01 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121204850003', '3403121204850000', 'Agus Setiawan', 'L', '1985-04-12', 'S1', 'RT 01 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121207860009', '3403121207860000', 'Hasan Basri', 'L', '1986-07-12', 'SMA', 'RT 04 RW 05 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403121212990020', '3403121212990000', 'Olga Lydia', 'P', '1999-12-12', 'D3', 'Jl. Melati No. 14 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121402990008', '3403121402990000', 'Dian Sastrowardoyo', 'P', '1999-02-14', 'S1', 'RT 03 RW 05 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403121409940009', '3403121409940000', 'Dedi Kurniawan', 'L', '1994-09-14', 'S1', 'Jl. Gatot Subroto No. 15 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121503900001', '3403121503900000', 'Bagus Hendrawan', 'L', '1990-03-15', 'S1', 'RT 01 RW 04 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403121606010016', '3403121606010000', 'Maya Maya', 'P', '2001-06-16', 'SMA', 'Jl. Kenanga No. 09 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121708970004', '3403121708970000', 'Fitri Handayani', 'P', '1997-08-17', 'S1', 'RT 06 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121807830013', '3403121807830000', 'Giri Susanto', 'L', '1983-07-18', 'SD', 'RT 02 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403121809930004', '3403121809930000', 'Bunga Citra', 'P', '1993-09-18', 'D3', 'Jl. Dahlia No. 05 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403121910870014', '3403121910870000', 'Kartika Sari', 'P', '1987-10-19', 'SMP', 'RT 05 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403122006900005', '3403122006900000', 'Bambang Wijaya', 'L', '1990-06-20', 'SMA', 'Jl. Pemuda No. 08 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403122008880003', '3403122008880000', 'Dimas Anggara', 'L', '1988-08-20', 'SMA', 'RT 02 RW 04 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403122105960010', '3403122105960000', 'Indah Permatasari', 'P', '1996-05-21', 'D3', 'Jl. Anggrek No. 07 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403122202990015', '3403122202990000', 'Hendra Hendrawan', 'L', '1999-02-22', 'D3', 'Jl. Melati No. 04 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403122501970002', '3403122501970000', 'Annisa Rahmawati', 'P', '1997-01-25', 'S1', 'RT 01 RW 04 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403122512950002', '3403122512950000', 'Dewi Lestari', 'P', '1995-12-25', 'SMA', 'Jl. Pemuda No. 45 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37'),
('3403123006960006', '3403123006960000', 'Citra Kirana', 'P', '1996-06-30', 'SMA', 'RT 02 RW 05 Baleharjo', 'Kepek I', '3403121001', '2026-11-07 11:01:48'),
('3403123011960011', '3403123011960000', 'Fajar Ramadhan', 'L', '1996-11-30', 'SMA', 'RT 04 Operator Desa Kepek', 'Kepek I', '3403121001', '2026-11-05 21:45:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sso_sessions`
--

CREATE TABLE `sso_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `kementerian` enum('Kemendagri','Kemensos','BPS','Kemendikbud') NOT NULL,
  `token` char(64) NOT NULL,
  `expired_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sso_sessions`
--

INSERT INTO `sso_sessions` (`id`, `user_id`, `kementerian`, `token`, `expired_at`, `created_at`) VALUES
(7, 3, 'Kemendagri', '5b0d1ba55162ceeb3436eceff049a78e6429f03ce406404635592047324a5365', '2026-11-06 08:00:57', '2026-11-06 00:00:57'),
(8, 3, 'Kemendagri', '82c3631379685b82afb4539d0387213bce423cc25661d96d8f11b5df2a54d9aa', '2026-11-06 08:06:43', '2026-11-06 00:06:43'),
(9, 3, 'Kemendagri', '8c6f4f7a5ac96e8896b6c81b89eca1cae72949bc86f951c6e5903460f7ae31f4', '2026-11-06 08:09:21', '2026-11-06 00:09:21'),
(10, 3, 'Kemendagri', '051c587d8eef61efe73459cd9f3920ba0a39f43127a93ea30b218f4b454a2537', '2026-11-06 08:10:22', '2026-11-06 00:10:22'),
(11, 3, 'Kemendagri', 'c896b59da4163c9b488a0e297169393f26ff8b035798f86b110dda8a59302abf', '2026-11-06 08:10:53', '2026-11-06 00:10:53'),
(12, 2, 'Kemendagri', '221c7562e66fafdb7ec149b5a78798112238c258bcac8218e00e207e181bdd79', '2026-11-07 05:55:50', '2026-11-06 21:55:50'),
(14, 1, 'Kemendagri', '22b9b4fe01aeeb510ccffc837376b9894355b8b67c56aefafe20a9cb8bbd6cd3', '2026-11-07 11:03:19', '2026-11-07 03:03:19'),
(15, 1, 'Kemensos', '413764b5563c78edb57b4e6ac2159da34c4701f4d881f7cdfb506562a301a6f6', '2026-11-07 11:03:25', '2026-11-07 03:03:25'),
(16, 1, 'BPS', '96fb4a99c7b2d2bc497ea30bd85fa1509371b0fd25e630298d93ac0f4268f618', '2026-11-07 11:03:31', '2026-11-07 03:03:31'),
(17, 1, 'Kemendikbud', '311dd1cb595fa6bc3a086e00508234ac4c15c020b5f875605eb5960e4386d8c6', '2026-11-07 11:03:37', '2026-11-07 03:03:37'),
(18, 3, 'Kemendagri', '1c5072705b3af42d7a12e7a8928546f552234340d67cfcceac9b7f692fe69341', '2026-11-07 11:15:20', '2026-11-07 03:15:20');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sync_logs`
--

CREATE TABLE `sync_logs` (
  `id` int(11) NOT NULL,
  `nik` char(16) NOT NULL,
  `kode_desa` varchar(20) NOT NULL,
  `kementerian` enum('Kemendagri','Kemensos','BPS','Kemendikbud') NOT NULL,
  `status_http` int(11) DEFAULT NULL,
  `status_sync` enum('Sukses','Gagal','Pending') NOT NULL DEFAULT 'Pending',
  `sumber_data` enum('OpenSID','DIGIDES','Web Form','Excel Bulk') NOT NULL,
  `retry_count` int(11) NOT NULL DEFAULT 0,
  `pesan` varchar(255) DEFAULT NULL,
  `waktu_sync` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sync_logs`
--

INSERT INTO `sync_logs` (`id`, `nik`, `kode_desa`, `kementerian`, `status_http`, `status_sync`, `sumber_data`, `retry_count`, `pesan`, `waktu_sync`) VALUES
(77, '3403122105960010', '3403121001', 'Kemendikbud', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:22:45'),
(78, '3403122202990015', '3403121001', 'Kemendikbud', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:22:47'),
(168, '3403122512950002', '3403121001', 'Kemendikbud', 0, 'Pending', 'Web Form', 0, 'HTTP 202 Accepted - In Queue (Test Simulation)', '2026-11-07 02:22:43'),
(169, '3403123011960011', '3403121001', 'Kemendikbud', 0, 'Pending', 'Web Form', 0, 'HTTP 202 Accepted - In Queue (Test Simulation)', '2026-11-07 02:22:43'),
(170, '3403122105960010', '3403121001', 'Kemendikbud', 500, 'Gagal', 'Web Form', 0, 'HTTP 500 Internal Server Error (Test Simulation)', '2026-11-07 02:22:43'),
(171, '3403122202990015', '3403121001', 'Kemendikbud', 500, 'Gagal', 'Web Form', 0, 'HTTP 500 Internal Server Error (Test Simulation)', '2026-11-07 02:22:43'),
(176, '3313040404060005', '3403121001', 'Kemendagri', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:37:46'),
(177, '3313040404060005', '3403121001', 'Kemensos', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:37:48'),
(178, '3313040404060005', '3403121001', 'BPS', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:37:50'),
(179, '3313040404060005', '3403121001', 'Kemendikbud', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 02:37:52'),
(180, '2173617231236132', '3403121001', 'Kemendagri', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 03:08:02'),
(181, '2173617231236132', '3403121001', 'Kemensos', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 03:08:04'),
(182, '2173617231236132', '3403121001', 'BPS', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 03:08:06'),
(183, '2173617231236132', '3403121001', 'Kemendikbud', 200, 'Sukses', 'Web Form', 0, 'Diterima kementerian', '2026-11-07 03:08:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `nama_operator` varchar(100) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'operator',
  `kode_desa` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `nama_lengkap`, `password`, `nama_operator`, `role`, `kode_desa`) VALUES
(1, 'operator_kepek', NULL, 'e10adc3949ba59abbe56e057f20f883e', 'Operator Desa Kepek', 'operator', '3403121001'),
(2, 'operator_baleharjo', NULL, '$2b$10$CbKq7llFuoT.8yxmGBI6eunY4ZodFwwiCQIu6kVtnkfYLhjamIVW.', 'Operator Baleharjo', 'operator', '3403121001'),
(3, 'admin_pusat', NULL, 'e10adc3949ba59abbe56e057f20f883e', 'Admin Pusat', 'admin', NULL),
(5, 'kades_kepek', NULL, 'e10adc3949ba59abbe56e057f20f883e', '', 'kades', '3403121001');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `connector_keys`
--
ALTER TABLE `connector_keys`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `api_key` (`api_key`),
  ADD KEY `kode_desa` (`kode_desa`);

--
-- Indeks untuk tabel `data_kementerian`
--
ALTER TABLE `data_kementerian`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_kem_nik` (`kementerian`,`nik`);

--
-- Indeks untuk tabel `master_desa`
--
ALTER TABLE `master_desa`
  ADD PRIMARY KEY (`kode_desa`);

--
-- Indeks untuk tabel `penduduk`
--
ALTER TABLE `penduduk`
  ADD PRIMARY KEY (`nik`),
  ADD KEY `kode_desa` (`kode_desa`);

--
-- Indeks untuk tabel `sso_sessions`
--
ALTER TABLE `sso_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `sync_logs`
--
ALTER TABLE `sync_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nik` (`nik`),
  ADD KEY `idx_status` (`status_sync`),
  ADD KEY `idx_desa` (`kode_desa`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `kode_desa` (`kode_desa`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `connector_keys`
--
ALTER TABLE `connector_keys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `data_kementerian`
--
ALTER TABLE `data_kementerian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT untuk tabel `sso_sessions`
--
ALTER TABLE `sso_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `sync_logs`
--
ALTER TABLE `sync_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `connector_keys`
--
ALTER TABLE `connector_keys`
  ADD CONSTRAINT `connector_keys_ibfk_1` FOREIGN KEY (`kode_desa`) REFERENCES `master_desa` (`kode_desa`);

--
-- Ketidakleluasaan untuk tabel `penduduk`
--
ALTER TABLE `penduduk`
  ADD CONSTRAINT `penduduk_ibfk_1` FOREIGN KEY (`kode_desa`) REFERENCES `master_desa` (`kode_desa`);

--
-- Ketidakleluasaan untuk tabel `sso_sessions`
--
ALTER TABLE `sso_sessions`
  ADD CONSTRAINT `sso_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `sync_logs`
--
ALTER TABLE `sync_logs`
  ADD CONSTRAINT `sync_logs_ibfk_1` FOREIGN KEY (`nik`) REFERENCES `penduduk` (`nik`) ON DELETE CASCADE,
  ADD CONSTRAINT `sync_logs_ibfk_2` FOREIGN KEY (`kode_desa`) REFERENCES `master_desa` (`kode_desa`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`kode_desa`) REFERENCES `master_desa` (`kode_desa`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
