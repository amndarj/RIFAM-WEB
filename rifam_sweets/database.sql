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
(1, 'admin', '$2y$10$Y4PqSKCBrdtc/a0Sq6IRrOrShLX/6t1It3wkv18dDEHrTXFSMlPl6', 'Administrator');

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
(1, 4, 'Nastar', 'Kue kering lembut dengan isian selai nanas yang manis dan sedikit asam. Alergen: mengandung susu, telur, dan gandum.', 35000.00, '🍍', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'nastar.jpg', 0),
(2, 4, 'Oatmeal Raisin Cookies', 'Cookies berbahan oatmeal dengan tambahan kismis yang memberikan rasa manis alami. Alergen: mengandung gandum, dan dapat mengandung susu serta telur.', 28000.00, '🍪', 1, '2026-10-04 13:40:44', 'Gandum (gluten), dapat mengandung susu dan telur', 'oatmeal-raisin-cookies.jpg', 14),
(3, 1, 'Roti Sosis', 'Roti lembut dengan isian sosis dan saus gurih sebagai pelengkap. Alergen: mengandung susu, telur, dan gandum.', 16000.00, '🌭', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'roti-sosis.jpg', 15),
(4, 4, 'Double Chocolate Cookies', 'Cookies renyah dengan perpaduan adonan cokelat dan potongan chocolate chips. Alergen: mengandung susu, telur, dan gandum.', 30000.00, '🍪', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'double-chocolate-cookies.jpg', 10),
(5, 2, 'Cinnamon Roll', 'Pastry gulung lembut dengan isian gula dan kayu manis serta lapisan glaze. Alergen: mengandung susu, telur, dan gandum.', 19000.00, '🍥', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'cinnamon-roll.jpg', 2),
(6, 3, 'Tiramisu Cake', 'Cake lembut dengan perpaduan krim mascarpone dan aroma kopi. Alergen: mengandung susu, telur, dan gandum.', 50000.00, '🍰', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'tiramisu-cake.jpg', 0),
(7, 1, 'Roti Sobek Pandan', 'Roti sobek bertekstur lembut dengan aroma pandan dan rasa manis yang khas. Alergen: mengandung susu, telur, dan gandum.', 22000.00, '🍞', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'roti-sobek-pandan.jpg', 18),
(8, 4, 'Matcha White Chocolate Cookies', 'Cookies dengan rasa matcha dan potongan cokelat putih yang manis. Alergen: mengandung susu, telur, dan gandum.', 32000.00, '🍵', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'matcha-white-chocolate-cookies.jpg', 0),
(9, 2, 'Pain au Chocolat', 'Pastry berlapis dengan batang cokelat di bagian tengah. Alergen: mengandung susu, telur, dan gandum.', 18000.00, '🥐', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'pain-au-chocolat.jpg', 20),
(10, 1, 'Roti Susu', 'Roti lembut dengan rasa susu yang gurih dan sedikit manis. Alergen: mengandung susu, telur, dan gandum.', 14000.00, '🥛', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'roti-susu.jpg', 1),
(11, 3, 'Lemon Cheesecake', 'Cheesecake lembut dengan perpaduan rasa keju yang creamy dan lemon yang segar. Alergen: mengandung susu, telur, dan gandum.', 52000.00, '🍋', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'lemon-cheesecake.jpg', 5),
(12, 2, 'Almond Croissant', 'Croissant berlapis dengan taburan almond dan rasa butter yang harum. Alergen: mengandung susu, telur, gandum, dan kacang almond.', 22000.00, '🥐', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur, almond', 'almond-croissant.jpg', 13),
(13, 1, 'Garlic Cheese Bread', 'Roti gurih dengan olesan bawang putih dan taburan keju yang melimpah. Alergen: mengandung susu, telur, dan gandum.', 18000.00, '🧄', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', '1797694024-garlic-cheese-bread.jpg', 12),
(14, 3, 'Black Forest Cake', 'Cake cokelat berlapis krim dengan sentuhan ceri yang menyegarkan. Alergen: mengandung susu, telur, dan gandum.', 48000.00, '🍒', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'black-forest-cake.jpg', 4),
(15, 4, 'Butter Cookies', 'Cookies butter klasik dengan rasa gurih dan aroma yang harum. Alergen: mengandung susu, telur, dan gandum.', 28000.00, '🍪', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'butter-cookies.jpg', 1),
(16, 2, 'Danish Blueberry', 'Pastry berlapis dengan isian blueberry yang manis dan sedikit asam. Alergen: mengandung susu, telur, dan gandum.', 23000.00, '🫐', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'danish-blueberry.jpg', 8),
(17, 1, 'Roti Cokelat', 'Roti lembut dengan isian cokelat yang manis dan creamy. Alergen: mengandung susu, telur, dan gandum.', 12000.00, '🍫', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'roti-cokelat.jpg', 9),
(18, 3, 'Red Velvet Cake', 'Cake red velvet lembut dengan cream cheese frosting. Alergen: mengandung susu, telur, dan gandum.', 48000.00, '🍰', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'red-velvet-cake.jpg', 11),
(19, 2, 'Apple Turnover', 'Pastry renyah berisi potongan apel dengan sentuhan rasa manis dan kayu manis. Alergen: mengandung susu, telur, dan gandum.', 20000.00, '🍎', 1, '2026-10-04 13:40:38', 'Gandum (gluten), susu, telur', 'apple-turnover.jpg', 6),
(20, 3, 'Matcha Roll Cake', 'Bolu gulung lembut dengan rasa matcha dan isian krim yang manis. Alergen: mengandung susu, telur, dan gandum.', 42000.00, '🍵', 1, '2026-10-04 13:40:44', 'Gandum (gluten), susu, telur', 'matcha-roll-cake.jpg', 5),
(21, 1, 'Roti Keju', 'Roti empuk dengan isian keju gurih dan topping keju melimpah. Alergen: mengandung susu, telur, dan gandum.', 13000.00, '🧀', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', '1797693893-roti-keju.jpg', 0),
(22, 4, 'Cookies Choco Chip', 'Cookies renyah dengan chocolate chips di setiap gigitan. Alergen: mengandung susu, telur, dan gandum.', 25000.00, '🍪', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'cookies-choco-chip.jpg', 7),
(23, 2, 'Croissant Butter', 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah. Alergen: mengandung susu, telur, dan gandum.', 15000.00, '🥐', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'croissant-butter.jpg', 4),
(24, 3, 'Strawberry Cake', 'Cake lembut dengan cream dan sentuhan strawberry yang segar. Alergen: mengandung susu, telur, dan gandum.', 45000.00, '🍰', 1, '2026-10-04 13:40:25', 'Gandum (gluten), susu, telur', 'strawberry-cake.jpg', 12);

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
(1, 1, 28000.00, 8, '2026-12-19', 'Aktif', 1,'Promo Spesial Hari Ibu', 'Rayakan Hari Ibu dengan Nastar istimewa dari Rifam Sweets. Nikmati harga spesial untuk setiap momen bersama keluarga.', 'Hemat 20%', '2026-12-19', '2026-12-22', 1, '2026-12-19 12:00:00'),
(2, 9, 15000.00, 8, '2026-12-19', 'Aktif', 1, 'Christmas Treat', 'Sambut hangatnya Natal dengan Pain au Chocolat yang renyah dan berisi cokelat lezat. Jadikan momen Natal semakin manis!', 'Hemat 17%', '2026-12-19', '2026-12-25', 1, '2026-12-19 12:00:00'),
(3, 17, 10000.00, 8, '2026-12-19', 'Aktif', 1, 'Year-End Sweet Deals', 'Tutup tahun dengan Roti Cokelat favorit! Nikmati penawaran spesial untuk menemani waktu santai menjelang tahun baru.', 'Hemat 17%', '2026-12-19', '2026-12-31', 1, '2026-12-19 12:00:00');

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
