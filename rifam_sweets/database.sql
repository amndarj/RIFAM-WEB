CREATE DATABASE IF NOT EXISTS toko_roti CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE toko_roti;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    alergen TEXT,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    emoji VARCHAR(20) DEFAULT '🍞',
    tersedia TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    diskon VARCHAR(100),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO admins (username, password, nama)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC9bFh6j9M8m4xQq9u5G', 'Administrator')
ON DUPLICATE KEY UPDATE username=username;

INSERT IGNORE INTO categories (id, nama) VALUES
(1, 'Roti'), (2, 'Pastry'), (3, 'Cake'), (4, 'Cookies');

INSERT INTO products (category_id, nama, deskripsi, alergen, harga, emoji, tersedia) VALUES
(1, 'Roti Cokelat', 'Roti lembut dengan isian cokelat yang manis dan creamy.', 'Mengandung gluten, susu, dan kedelai.', 12000, '🍫', 1),
(2, 'Croissant Butter', 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah.', 'Mengandung gluten, susu, dan telur.', 15000, '🥐', 1),
(3, 'Strawberry Cake', 'Cake lembut dengan cream dan sentuhan strawberry yang segar.', 'Mengandung gluten, susu, dan telur.', 45000, '🍰', 1),
(4, 'Cookies Choco Chip', 'Cookies renyah dengan chocolate chips di setiap gigitan.', 'Mengandung gluten, susu, telur, dan kedelai.', 25000, '🍪', 1),
(1, 'Roti Keju', 'Roti empuk dengan isian keju gurih dan topping keju melimpah.', 'Mengandung gluten, susu, dan telur.', 13000, '🧀', 1),
(2, 'Pain au Chocolat', 'Pastry berlapis dengan batang cokelat di bagian tengah.', 'Mengandung gluten, susu, dan kedelai.', 18000, '🥐', 1),
(3, 'Red Velvet Cake', 'Cake red velvet lembut dengan cream cheese frosting.', 'Mengandung gluten, susu, telur, dan kedelai.', 48000, '🍰', 1),
(4, 'Butter Cookies', 'Cookies butter klasik dengan rasa gurih dan aroma yang harum.', 'Mengandung gluten, susu, dan telur.', 28000, '🍪', 1);

INSERT INTO promos (judul, deskripsi, diskon, tanggal_mulai, tanggal_selesai, aktif) VALUES
('Promo Pembukaan', 'Nikmati promo spesial untuk pilihan roti dan pastry.', 'Diskon hingga 20%', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1);
