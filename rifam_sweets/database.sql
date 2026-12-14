-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 13 Des 2026 pada 19.01
-- Versi server: 8.0.30
-- Versi PHP: 8.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `rifam_sweets`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `nama`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC9bFh6j9M8m4xQq9u5G', 'Administrator');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `nama`) VALUES
(3, 'Cake'),
(4, 'Cookies'),
(2, 'Pastry'),
(1, 'Roti');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int NOT NULL,
  `category_id` int NOT NULL,
  `nama` varchar(150) NOT NULL,
  `deskripsi` text,
  `harga` decimal(12,2) NOT NULL DEFAULT '0.00',
  `emoji` varchar(20) DEFAULT '?',
  `tersedia` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `alergen` text,
  `gambar` varchar(255) DEFAULT NULL,
  `ketersediaan` int NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `category_id`, `nama`, `deskripsi`, `harga`, `emoji`, `tersedia`, `created_at`, `alergen`, `gambar`, `ketersediaan`) VALUES
(1, 1, 'Roti Cokelat', 'Roti lembut dengan isian cokelat yang manis dan creamy. Alergen: mengandung susu, telur, dan gandum.', 12000.00, '🍫', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(2, 2, 'Croissant Butter', 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah. Alergen: mengandung susu, telur, dan gandum.', 15000.00, '🥐', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(3, 3, 'Strawberry Cake', 'Cake lembut dengan cream dan sentuhan strawberry yang segar. Alergen: mengandung susu, telur, dan gandum.', 45000.00, '🍰', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(4, 4, 'Cookies Choco Chip', 'Cookies renyah dengan chocolate chips di setiap gigitan. Alergen: mengandung susu, telur, dan gandum.', 25000.00, '🍪', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(5, 1, 'Roti Keju', 'Roti empuk dengan isian keju gurih dan topping keju melimpah. Alergen: mengandung susu, telur, dan gandum.', 13000.00, '🧀', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(6, 2, 'Pain au Chocolat', 'Pastry berlapis dengan batang cokelat di bagian tengah. Alergen: mengandung susu, telur, dan gandum.', 18000.00, '🥐', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(7, 3, 'Red Velvet Cake', 'Cake red velvet lembut dengan cream cheese frosting. Alergen: mengandung susu, telur, dan gandum.', 48000.00, '🍰', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(8, 4, 'Butter Cookies', 'Cookies butter klasik dengan rasa gurih dan aroma yang harum. Alergen: mengandung susu, telur, dan gandum.', 28000.00, '🍪', 1, '2026-10-04 13:40:25', NULL, NULL, 0),
(9, 1, 'Roti Cokelat', 'Roti lembut dengan isian cokelat yang manis dan creamy. Alergen: mengandung susu, telur, dan gandum.', 12000.00, '🍫', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(10, 2, 'Croissant Butter', 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah. Alergen: mengandung susu, telur, dan gandum.', 15000.00, '🥐', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(11, 3, 'Strawberry Cake', 'Cake lembut dengan cream dan sentuhan strawberry yang segar. Alergen: mengandung susu, telur, dan gandum.', 45000.00, '🍰', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(12, 4, 'Cookies Choco Chip', 'Cookies renyah dengan chocolate chips di setiap gigitan. Alergen: mengandung susu, telur, dan gandum.', 25000.00, '🍪', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(13, 1, 'Roti Keju', 'Roti empuk dengan isian keju gurih dan topping keju melimpah. Alergen: mengandung susu, telur, dan gandum.', 13000.00, '🧀', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(14, 2, 'Pain au Chocolat', 'Pastry berlapis dengan batang cokelat di bagian tengah. Alergen: mengandung susu, telur, dan gandum.', 18000.00, '🥐', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(15, 3, 'Red Velvet Cake', 'Cake red velvet lembut dengan cream cheese frosting. Alergen: mengandung susu, telur, dan gandum.', 48000.00, '🍰', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(16, 4, 'Butter Cookies', 'Cookies butter klasik dengan rasa gurih dan aroma yang harum. Alergen: mengandung susu, telur, dan gandum.', 28000.00, '🍪', 1, '2026-10-04 13:40:38', NULL, NULL, 0),
(17, 1, 'Roti Cokelat', 'Roti lembut dengan isian cokelat yang manis dan creamy. Alergen: mengandung susu, telur, dan gandum.', 12000.00, '🍫', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(18, 2, 'Croissant Butter', 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah. Alergen: mengandung susu, telur, dan gandum.', 15000.00, '🥐', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(19, 3, 'Strawberry Cake', 'Cake lembut dengan cream dan sentuhan strawberry yang segar. Alergen: mengandung susu, telur, dan gandum.', 45000.00, '🍰', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(20, 4, 'Cookies Choco Chip', 'Cookies renyah dengan chocolate chips di setiap gigitan. Alergen: mengandung susu, telur, dan gandum.', 25000.00, '🍪', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(21, 1, 'Roti Keju', 'Roti empuk dengan isian keju gurih dan topping keju melimpah. Alergen: mengandung susu, telur, dan gandum.', 13000.00, '🧀', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(22, 2, 'Pain au Chocolat', 'Pastry berlapis dengan batang cokelat di bagian tengah. Alergen: mengandung susu, telur, dan gandum.', 18000.00, '🥐', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(23, 3, 'Red Velvet Cake', 'Cake red velvet lembut dengan cream cheese frosting. Alergen: mengandung susu, telur, dan gandum.', 48000.00, '🍰', 1, '2026-10-04 13:40:44', NULL, NULL, 0),
(24, 4, 'Butter Cookies', 'Cookies butter klasik dengan rasa gurih dan aroma yang harum. Alergen: mengandung susu, telur, dan gandum.', 28000.00, '🍪', 1, '2026-10-04 13:40:44', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `promos`
--

CREATE TABLE `promos` (
  `id` int NOT NULL,
  `product_id` int NOT NULL,
  `harga_promo` decimal(12,2) NOT NULL,
  `jumlah` int NOT NULL DEFAULT '0',
  `tanggal` date NOT NULL,
  `status` enum('Aktif','Habis','Selesai') NOT NULL DEFAULT 'Aktif',
  `admin_id` int NOT NULL DEFAULT '1',
  `judul` varchar(150) DEFAULT NULL,
  `deskripsi` text,
  `diskon` varchar(100) DEFAULT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_selesai` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `promos`
--

INSERT INTO `promos` (`id`, `product_id`, `harga_promo`, `jumlah`, `tanggal`, `status`, `admin_id`, `judul`, `deskripsi`, `diskon`, `tanggal_mulai`, `tanggal_selesai`, `aktif`, `created_at`) VALUES
(1, 1, 8000.00, 8, '2026-10-04', 'Aktif', 1, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-13 18:45:58'),
(2, 9, 8000.00, 8, '2026-10-04', 'Aktif', 1, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-13 18:45:58'),
(3, 17, 8000.00, 8, '2026-10-04', 'Aktif', 1, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-13 18:45:58');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nama` (`nama`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indeks untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `promos`
--
ALTER TABLE `promos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT;

--
-- Ketidakleluasaan untuk tabel `promos`
--
ALTER TABLE `promos`
  ADD CONSTRAINT `promos_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
