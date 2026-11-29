-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: sistem-pakar-jambu-db
-- Generation Time: Nov 29, 2026 at 12:27 PM
-- Server version: 8.0.46
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_sistem_pakar_jambu`
--

-- --------------------------------------------------------

--
-- Table structure for table `basis_pengetahuan`
--

CREATE TABLE `basis_pengetahuan` (
  `id_hama` int UNSIGNED DEFAULT NULL,
  `id_gejala` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `basis_pengetahuan`
--

INSERT INTO `basis_pengetahuan` (`id_hama`, `id_gejala`) VALUES
(3, 25),
(3, 26),
(3, 27),
(5, 32),
(5, 33),
(5, 34),
(5, 35),
(5, 36),
(8, 46),
(8, 47),
(8, 48),
(8, 49),
(9, 44),
(9, 50),
(9, 51),
(9, 52),
(4, 20),
(4, 21),
(4, 22),
(7, 23),
(7, 24),
(3, 24),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(2, 37),
(2, 38),
(2, 39),
(2, 40),
(2, 41),
(6, 34),
(6, 35),
(6, 42),
(6, 43),
(6, 44),
(6, 45);

-- --------------------------------------------------------

--
-- Table structure for table `diagnosa`
--

CREATE TABLE `diagnosa` (
  `id` int UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `id_hama` int UNSIGNED DEFAULT NULL,
  `persentase` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `diagnosa`
--

INSERT INTO `diagnosa` (`id`, `user_id`, `id_hama`, `persentase`, `created_at`, `updated_at`) VALUES
(1, 2, 7, 30.00, '2026-05-10 23:20:21', '2026-05-10 23:20:21'),
(2, 3, 8, 29.37, '2026-05-18 20:19:26', '2026-05-18 20:19:26'),
(3, 4, 8, 9.37, '2026-05-19 21:41:51', '2026-05-19 21:41:51'),
(4, 2, 7, 30.00, '2026-06-02 23:07:53', '2026-06-02 23:07:53'),
(5, 2, 1, 37.77, '2026-06-02 23:20:12', '2026-06-02 23:20:12'),
(6, 2, 8, 29.37, '2026-06-03 06:07:15', '2026-06-03 06:07:15'),
(7, 2, 4, 87.50, '2026-06-03 08:10:31', '2026-06-03 08:10:31'),
(11, 2, 8, 28.80, '2026-07-23 07:53:19', '2026-07-23 07:53:19'),
(18, 2, 4, 50.22, '2026-07-23 10:33:35', '2026-07-23 10:33:35'),
(19, 2, 7, 70.00, '2026-07-23 10:34:16', '2026-07-23 10:34:16'),
(20, 2, 1, 47.42, '2026-07-23 10:35:04', '2026-07-23 10:35:04'),
(21, 2, 5, 34.07, '2026-07-23 10:36:04', '2026-07-23 10:36:04'),
(22, 2, 5, 19.14, '2026-07-23 10:36:52', '2026-07-23 10:36:52'),
(23, 2, 2, 38.38, '2026-07-23 10:37:53', '2026-07-23 10:37:53'),
(24, 2, 8, 24.80, '2026-07-23 10:38:47', '2026-07-23 10:38:47'),
(25, 2, 8, 46.46, '2026-07-23 10:39:46', '2026-07-23 10:39:46'),
(26, 2, 5, 25.49, '2026-07-23 10:40:36', '2026-07-23 10:40:36'),
(27, 2, 7, 70.00, '2026-07-23 10:41:26', '2026-07-23 10:41:26'),
(28, 2, 2, 30.92, '2026-07-23 10:43:39', '2026-07-23 10:43:39'),
(29, 2, 6, 31.61, '2026-07-23 10:45:24', '2026-07-23 10:45:24'),
(30, 2, 4, 36.00, '2026-07-23 10:46:18', '2026-07-23 10:46:18'),
(31, 2, 9, 45.80, '2026-07-23 10:47:09', '2026-07-23 10:47:09'),
(32, 2, 2, 21.50, '2026-07-23 10:48:14', '2026-07-23 10:48:14'),
(33, 2, 7, 50.00, '2026-07-23 11:02:01', '2026-07-23 11:02:01'),
(34, 2, 3, 31.42, '2026-07-23 11:05:05', '2026-07-23 11:05:05'),
(35, 7, 6, 24.03, '2026-07-23 11:27:11', '2026-07-23 11:27:11'),
(36, 7, 4, 50.22, '2026-07-28 00:56:21', '2026-07-28 00:56:21'),
(37, 8, 4, 20.00, '2026-07-28 09:14:10', '2026-07-28 09:14:10'),
(38, 2, 4, 50.22, '2026-07-28 09:37:33', '2026-07-28 09:37:33'),
(39, 2, 4, 37.77, '2026-07-28 09:41:01', '2026-07-28 09:41:01'),
(40, 2, 9, 27.15, '2026-11-19 00:16:13', '2026-11-19 00:16:13'),
(41, 2, 4, 20.00, '2026-11-19 08:24:11', '2026-11-19 08:24:11'),
(42, 2, 4, 20.00, '2026-11-19 08:54:15', '2026-11-19 08:54:15'),
(43, 2, 5, 10.08, '2026-11-19 08:56:17', '2026-11-19 08:56:17'),
(44, 2, 4, 50.22, '2026-11-19 09:11:01', '2026-11-19 09:11:02');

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
-- Table structure for table `gejala`
--

CREATE TABLE `gejala` (
  `id` int UNSIGNED NOT NULL,
  `id_kategori` int UNSIGNED DEFAULT NULL,
  `kode` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `bobot` decimal(8,2) DEFAULT NULL,
  `media_type` enum('image','video') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gejala`
--

INSERT INTO `gejala` (`id`, `id_kategori`, `kode`, `nama`, `deskripsi`, `bobot`, `media_type`, `media_url`) VALUES
(20, 2, 'G01', 'Daun muda/pucuk keriput', NULL, 0.90, 'image', 'storage/2026/07/1785194835_IMG_3025.jpeg'),
(21, 2, 'G02', 'Daun Menggulung', NULL, 0.90, 'image', 'storage/2026/07/1785195149_G2.png'),
(22, 2, 'G03', 'Terdapat kutu pada pucuk/daun muda', NULL, 1.00, 'image', 'storage/2026/07/1785195219_G3.jpg'),
(23, 2, 'G04', 'Daun berlubang/rusak', NULL, 0.80, 'image', 'storage/2026/07/1785195239_G4.jpg'),
(24, 2, 'G05', 'Daun tinggal tulang/tangkai', NULL, 1.00, 'image', 'storage/2026/07/1785195254_G5.jpg'),
(25, 2, 'G06', 'Tajuk tampak kering seperti terbakar', NULL, 1.00, 'image', 'storage/2026/07/1785195277_G6.jpg'),
(26, 2, 'G07', 'Daun berlubang bagian bawah', NULL, 0.90, 'image', 'storage/2026/07/1785195297_G7.jpg'),
(27, 2, 'G08', 'Ada kantung ulat menggantung', NULL, 1.00, 'image', 'storage/2026/07/1785195311_G8.jpg'),
(28, 3, 'G09', 'Buah busuk', NULL, 0.90, 'image', 'storage/2026/07/1785195322_G9.jpg'),
(29, 3, 'G10', 'Buah rontok sebelum matang', NULL, 0.90, 'image', 'storage/2026/07/1785195334_G10.jpg'),
(30, 3, 'G11', 'Ada belatung dalam buah', NULL, 1.00, 'image', 'storage/2026/07/1785195483_G11.jpg'),
(31, 3, 'G12', 'Lubang kecil pada buah', NULL, 1.00, 'image', 'storage/2026/07/1785195495_G12.jpg'),
(32, 2, 'G13', 'Daun berwarna keperakan', NULL, 1.00, 'image', 'storage/2026/07/1785195512_G13.jpg'),
(33, 2, 'G14', 'Daun tedapat bercak/tinja hitam', NULL, 0.90, 'image', 'storage/2026/07/1785195528_G14.jpg'),
(34, 2, 'G15', 'Daun meguning', NULL, 0.70, 'image', 'storage/2026/07/1785195548_G15.jpg'),
(35, 2, 'G16', 'Daun rontok', NULL, 0.70, 'image', 'storage/2026/07/1785195572_G16.jpg'),
(36, 3, 'G17', 'Buah cacat', NULL, 0.80, 'image', 'storage/2026/07/1785195593_G17.jpg'),
(37, 3, 'G18', 'Bercak nekrotik hitam pada buah', NULL, 1.00, 'image', 'storage/2026/07/1785195612_G18.jpg'),
(38, 3, 'G19', 'Buah muda mengering (mumifikasi)', NULL, 1.00, 'image', 'storage/2026/07/1785195630_G19.jpg'),
(39, 3, 'G20', 'Buah retak dan bentuk berubah', NULL, 0.90, 'image', 'storage/2026/07/1785195657_G20.jpg'),
(40, 2, 'G21', 'Mati pucuk', NULL, 0.90, 'image', 'storage/2026/07/1785195694_G21.jpg'),
(41, 2, 'G22', 'Bintik hitam pada daun/bunga', NULL, 0.90, 'image', 'storage/2026/07/1785195721_G22.jpg'),
(42, 2, 'G23', 'Daun layu', NULL, 0.70, 'image', 'storage/2026/07/1785195750_G23.jpg'),
(43, 2, 'G24', 'Tunas muda mengering', NULL, 0.80, 'image', 'storage/2026/07/1785195769_G24.jpg'),
(44, 2, 'G25', 'Embun jelaga', NULL, 0.80, 'image', 'storage/2026/07/1785195785_G25.jpg'),
(45, 2, 'G26', 'Pertumbuhan terganggu', NULL, 0.60, 'image', 'storage/2026/07/1785195801_G26.jpg'),
(46, 1, 'G27', 'Batang/cabang berlubang', NULL, 1.00, 'image', 'storage/2026/07/1785195815_G27.jpg'),
(47, 1, 'G28', 'Serbuk kayu/kotoran pada batang', NULL, 1.00, 'image', 'storage/2026/07/1785195829_G28.jpg'),
(48, 1, 'G29', 'Kulit batang terkelupas', NULL, 0.90, 'image', 'storage/2026/07/1785195844_G29.jpg'),
(49, 1, 'G30', 'Cabang mengering', NULL, 0.80, 'image', 'storage/2026/07/1785195859_G30.jpg'),
(50, 2, 'G31', 'Ada kutu tempurung', NULL, 1.00, 'image', 'storage/2026/07/1785195870_G31.jpg'),
(51, 2, 'G32', 'Daun tua gugur', NULL, 0.80, 'image', 'storage/2026/07/1785195885_G32.jpg'),
(52, 2, 'G33', 'Respirasi/asimilasi terganggu', NULL, 0.70, 'image', 'storage/2026/07/1785195905_G33.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `gejala_diagnosa`
--

CREATE TABLE `gejala_diagnosa` (
  `id_diagnosa` int UNSIGNED DEFAULT NULL,
  `id_gejala` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gejala_diagnosa`
--

INSERT INTO `gejala_diagnosa` (`id_diagnosa`, `id_gejala`) VALUES
(11, 34),
(11, 46),
(11, 47),
(18, 20),
(18, 21),
(18, 22),
(18, 44),
(18, 45),
(19, 23),
(19, 24),
(19, 25),
(19, 27),
(20, 28),
(20, 29),
(20, 30),
(20, 31),
(21, 32),
(21, 33),
(21, 36),
(21, 45),
(22, 34),
(22, 35),
(22, 41),
(22, 51),
(23, 37),
(23, 38),
(23, 39),
(23, 41),
(24, 40),
(24, 43),
(24, 48),
(24, 49),
(25, 46),
(25, 47),
(25, 48),
(25, 49),
(26, 22),
(26, 32),
(26, 33),
(26, 44),
(26, 52),
(27, 23),
(27, 24),
(27, 26),
(27, 27),
(28, 28),
(28, 29),
(28, 37),
(28, 38),
(28, 39),
(29, 34),
(29, 35),
(29, 40),
(29, 42),
(29, 43),
(30, 20),
(30, 21),
(30, 34),
(30, 36),
(30, 45),
(31, 22),
(31, 44),
(31, 50),
(31, 51),
(31, 52),
(32, 31),
(32, 37),
(32, 41),
(32, 42),
(32, 49),
(33, 24),
(33, 25),
(33, 27),
(34, 25),
(34, 27),
(34, 34),
(34, 35),
(35, 34),
(35, 44),
(35, 45),
(36, 20),
(36, 21),
(36, 22),
(37, 20),
(37, 26),
(38, 20),
(38, 21),
(38, 22),
(38, 36),
(38, 39),
(38, 45),
(38, 46),
(38, 49),
(39, 20),
(39, 22),
(39, 36),
(39, 39),
(39, 45),
(39, 46),
(39, 49),
(40, 30),
(40, 50),
(40, 52),
(41, 20),
(41, 25),
(41, 38),
(42, 21),
(43, 34),
(44, 20),
(44, 21),
(44, 22);

-- --------------------------------------------------------

--
-- Table structure for table `hama`
--

CREATE TABLE `hama` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` mediumtext COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hama`
--

INSERT INTO `hama` (`id`, `kode`, `nama`, `deskripsi`, `foto`) VALUES
(1, 'H04', 'Lalat Buah', NULL, 'storage/2026/06/1780416995_Lalat Buah.jpg'),
(2, 'H06', 'Kepik', NULL, 'storage/2026/06/1780417012_Kepik.jpeg'),
(3, 'H03', 'Ulat Kantung', NULL, 'storage/2026/06/1780417028_Ulat Kantung.JPG'),
(4, 'H01', 'Kutu Daun', NULL, 'storage/2026/06/1780417123_Kutu Daun.jpg'),
(5, 'H05', 'Thrip Pita Merah', NULL, 'storage/2026/06/1780417057_Thrip Pita Merah.jpg'),
(6, 'H07', 'Kutu Putih', NULL, 'storage/2026/06/1780417090_Kutu Putih.jpg'),
(7, 'H02', 'Ulat Daun', NULL, 'storage/2026/06/1780417105_Ulat Daun.jpg'),
(8, 'H08', 'Ulat Pemakan Kulit Kayu', NULL, 'storage/2026/06/1780417146_Ulat Pemakan Kulit Kayu.jpg'),
(9, 'H09', 'Kutu Tempurung', NULL, 'storage/2026/06/1780417157_Kutu Tempurung.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_gejala`
--

CREATE TABLE `kategori_gejala` (
  `id` int UNSIGNED NOT NULL,
  `nama` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_gejala`
--

INSERT INTO `kategori_gejala` (`id`, `nama`) VALUES
(1, 'Batang'),
(2, 'Daun'),
(3, 'Buah');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2023_12_10_034615_add_column_to_users_table', 1),
(6, '2023_12_21_161651_create_kategori_gejala_table', 1),
(7, '2023_12_21_161652_create_gejala_table', 1),
(8, '2023_12_21_161653_create_hama_table', 1),
(9, '2023_12_21_161654_create_solusi_table', 1),
(10, '2023_12_21_161656_create_diagnosa_table', 1),
(11, '2023_12_21_161659_create_basis_pengetahuan_table', 1),
(12, '2023_12_21_161659_create_gejala_konsultasi_table', 1),
(13, '2023_12_21_161659_create_solusi_hama_table', 1),
(14, '2024_05_11_020453_rename_hama_table', 1);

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solusi`
--

CREATE TABLE `solusi` (
  `id` int UNSIGNED NOT NULL,
  `kode` varchar(4) COLLATE utf8mb4_unicode_ci NOT NULL,
  `solusi` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solusi`
--

INSERT INTO `solusi` (`id`, `kode`, `solusi`) VALUES
(1, 'S01', 'Pengendalian kutu daun biasanya menggunakan insektisida sintetik seperti, metindo, timber, cypiran, apaut dan spontan. Penggunaan insektisida sintetik dilakukan dengan menyesuaikan kondisi tanaman, jika serangan hama terlalu banyak maka dilakukan aplikasi insektisida tanaman. Jika seranggan yang terjadi tidak terlalu banyak dapat menggunakan insektisida nabati yang bertujuan untuk mencegah terjadinya serangan hama.'),
(2, 'S02', 'Pengendalian secara kimiawi dapat dilakukan dengan menggunakan insektisida berbahan aktif Dimethoate, Alfametrin, Ablamektin dan Sipermetrin secara penyemprotan terbatas pada tunas-tunas yang terserang dan apabila serangan parah dapat dikendalikan dengan midaklopind yang diaplikasikan melalui saputan batang'),
(3, 'S03', 'Pengendalian dapat dilakukan menggunakan pestisida kimia. Namun penggunaan pestisida kimia berdampak negatif terhadap ekosistem lingkungan sehingga perlu dilakukan usaha untuk mengurangi penggunaan bahan kimia yaitu mengganti pestisida kimia dengan pestisida nabati.'),
(4, 'S04', 'Pengendalian dapat dilakukan dengan cara pengumpulan dan pemusnahan buah yang jatuh merupakan. Buah yang jatuh harus dikubur dalam lubang sedalam 1-2 m dan ditutup dengan tanah. Insektisida dapat digunakan untuk mengendalikan populasi lalat buah dewasa.'),
(5, 'S05', 'Pengendalian dapat dilakukan dengan insektisida kimia. Untuk mengurangi dampak negatif yang ditimbulkan akibat penggunaan insektisida kimia terlalu banyak, telah  dikembangkan insektisida yang lebih ramah lingkungan, yaitu dari bahan nabati yang terdapat dalam tanaman.'),
(6, 'S06', 'Pengendalian secara mekanlis dilakukan dengan mengatur kepadatan tajuk tanaman agar tidak terlalu rimbun dan saling menaungi sehingga cahaya matahari bisa masuk ke dalam tajuk dan mencegah berpindahnya kutu. Pengendalian secara kimia dengan insektisida dilakukan secara selektif.'),
(7, 'S07', 'Pengendalian dapat dilakukan menggunakan jamur enltomopatogen Aschersonlia sp. adalah salah satu jenis  jamur entomopatogen yanlg dapat dimanfaatkan sebagai agen pengendali hayati'),
(8, 'S08', 'Pengendalian alternatif pada pertanaman hortikultura yang aman dan direkomendasikan adalah memanfaatkan agensia hayati dengan menggunakan jamur entomopatogen sebagai bioinsektisida untuk mengendalikan hama dan penyakit tumbuhan.'),
(9, 'S09', 'Pengendalian dapat dilakukan dengan pemeriksaan pohon setiap minggu. Membasmi serangga muda (nimfa) yang berkumpul di batang pohon jeruk. Predator terpenting dari hama ini adalah semut pohon merah. Pestisida tidak dianjurkan karena mengganggu mekanisme pengendalian alami yang penting (telur parasitoid dan semut pohon merah).'),
(10, 'S10', 'Pengendalian dapat dilakukan secara bliologis yaitu dengan memanfaatkan parasitoid Bacillus thuringiensis (bt), secara mekanis dengan melakukan pemangkasan ranting yang terdapat banyak larva, mengambil larva tersebut kemudian membakarnya. Secara kimia, ulat kantong dapat dikendalikan dengan penyemprotan atau injeksi batang menggunakan insektisida.');

-- --------------------------------------------------------

--
-- Table structure for table `solusi_hama`
--

CREATE TABLE `solusi_hama` (
  `id_solusi` int UNSIGNED DEFAULT NULL,
  `id_hama` int UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solusi_hama`
--

INSERT INTO `solusi_hama` (`id_solusi`, `id_hama`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 9);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `profile_picture`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@jambu.app', 'admin', NULL, '2026-05-09 18:47:27', '$2y$12$cv7uQ1mtkLNbRAdOdkCsp.SiHsZ94aUTaTk81./H/dI3uVgy1shvi', 'hl0ejMPXJLkrOXl8AOM4cmBv6NB2NbXW05AWymeuennQzX28Ci8bzClJwd5b', '2026-05-09 18:47:27', '2026-05-22 05:24:40'),
(2, 'wini', 'wini@gmail.com', 'user', NULL, NULL, '$2y$12$MK/f/NLaukKwxgcwAvpAx.M4Txxfw8cMib.wFKv5E47vWvqSE69pe', NULL, '2026-05-10 23:19:00', '2026-05-10 23:19:00'),
(3, 'Wiwi', 'wiwi@wiwi.wiwi', 'user', NULL, NULL, '$2y$12$DfdFJpS8S436q6LwRUyll.DtDBG3Ookksk7RMQLYEBlDE4lJiwfVy', NULL, '2026-05-18 20:19:03', '2026-05-18 20:19:03'),
(4, 'testing', 'testing@gmail.com', 'user', NULL, NULL, '$2y$12$UQgjhvHYXCgcQz5DG89pTe38s/1PakPwRQKkGWPgYz5/9jMnO61ma', NULL, '2026-05-19 20:21:59', '2026-05-19 20:21:59'),
(5, 'wi', 'wi13@gmail.com', 'user', NULL, NULL, '$2y$12$Fs.nwPFvo2cOrPV38Cz0jORr981TUkqhIQ490RXTQpDfhtTKL/iJm', NULL, '2026-05-22 06:05:15', '2026-05-22 06:05:15'),
(6, 'wiwi', 'wiwi1@gmail.com', 'user', NULL, NULL, '$2y$12$jIu02pfbHogzcXL08k6yHO6V5PPoPzJpFg84FvGQntLN9VWwrb89i', NULL, '2026-05-25 13:49:43', '2026-05-25 13:49:43'),
(7, 'harpa', 'harpa12@gmail.com', 'user', NULL, NULL, '$2y$12$LEFrvDvMLWf0R96afHZAFeqwT/QLKSPIQzk0QNjuHtSZbCsllJD4q', NULL, '2026-07-23 06:19:54', '2026-07-23 06:19:54'),
(8, 'febri', 'febri@gmail.com', 'user', NULL, NULL, '$2y$12$yRBYhryMXrs//x7hAY9LBOc3uMKB3cxr4EQzGLMwftMreJQdXTkr.', NULL, '2026-07-28 09:12:16', '2026-07-28 09:12:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `basis_pengetahuan`
--
ALTER TABLE `basis_pengetahuan`
  ADD KEY `basis_pengetahuan_id_gejala_foreign` (`id_gejala`),
  ADD KEY `basis_pengetahuan_id_hama_foreign` (`id_hama`);

--
-- Indexes for table `diagnosa`
--
ALTER TABLE `diagnosa`
  ADD PRIMARY KEY (`id`),
  ADD KEY `diagnosa_id_hama_foreign` (`id_hama`),
  ADD KEY `diagnosa_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `gejala`
--
ALTER TABLE `gejala`
  ADD PRIMARY KEY (`id`),
  ADD KEY `gejala_id_kategori_foreign` (`id_kategori`);

--
-- Indexes for table `gejala_diagnosa`
--
ALTER TABLE `gejala_diagnosa`
  ADD KEY `gejala_diagnosa_id_diagnosa_foreign` (`id_diagnosa`),
  ADD KEY `gejala_diagnosa_id_gejala_foreign` (`id_gejala`);

--
-- Indexes for table `hama`
--
ALTER TABLE `hama`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori_gejala`
--
ALTER TABLE `kategori_gejala`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `solusi`
--
ALTER TABLE `solusi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solusi_hama`
--
ALTER TABLE `solusi_hama`
  ADD KEY `solusi_hama_id_hama_foreign` (`id_hama`),
  ADD KEY `solusi_hama_id_solusi_foreign` (`id_solusi`);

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
-- AUTO_INCREMENT for table `diagnosa`
--
ALTER TABLE `diagnosa`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `gejala`
--
ALTER TABLE `gejala`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `hama`
--
ALTER TABLE `hama`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `kategori_gejala`
--
ALTER TABLE `kategori_gejala`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solusi`
--
ALTER TABLE `solusi`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `basis_pengetahuan`
--
ALTER TABLE `basis_pengetahuan`
  ADD CONSTRAINT `basis_pengetahuan_id_gejala_foreign` FOREIGN KEY (`id_gejala`) REFERENCES `gejala` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `basis_pengetahuan_id_hama_foreign` FOREIGN KEY (`id_hama`) REFERENCES `hama` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `diagnosa`
--
ALTER TABLE `diagnosa`
  ADD CONSTRAINT `diagnosa_id_hama_foreign` FOREIGN KEY (`id_hama`) REFERENCES `hama` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `diagnosa_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `gejala`
--
ALTER TABLE `gejala`
  ADD CONSTRAINT `gejala_id_kategori_foreign` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_gejala` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `gejala_diagnosa`
--
ALTER TABLE `gejala_diagnosa`
  ADD CONSTRAINT `gejala_diagnosa_id_diagnosa_foreign` FOREIGN KEY (`id_diagnosa`) REFERENCES `diagnosa` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gejala_diagnosa_id_gejala_foreign` FOREIGN KEY (`id_gejala`) REFERENCES `gejala` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solusi_hama`
--
ALTER TABLE `solusi_hama`
  ADD CONSTRAINT `solusi_hama_id_hama_foreign` FOREIGN KEY (`id_hama`) REFERENCES `hama` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `solusi_hama_id_solusi_foreign` FOREIGN KEY (`id_solusi`) REFERENCES `solusi` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
