CREATE DATABASE IF NOT EXISTS toko_roti
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE toko_roti;


-- =========================
-- ADMINS
-- =========================

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);


-- =========================
-- CATEGORIES
-- =========================

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL UNIQUE
);


-- =========================
-- PRODUCTS
-- =========================

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    category_id INT NOT NULL,
    nama VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    alergen TEXT,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    gambar VARCHAR(255),
    ketersediaan INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (admin_id)
        REFERENCES admins(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    FOREIGN KEY (category_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);


-- =========================
-- PROMOS
-- =========================

CREATE TABLE IF NOT EXISTS promos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    product_id INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    diskon VARCHAR(100),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (admin_id)
        REFERENCES admins(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE,

    FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);


-- =========================
-- ADMIN
-- =========================

INSERT INTO admins (id, username, password, nama)
VALUES (1, 'admin', 'admin123', 'Administrator')
ON DUPLICATE KEY UPDATE
username = username;


-- =========================
-- CATEGORIES
-- =========================

INSERT IGNORE INTO categories (id, nama) VALUES
(1, 'Roti'),
(2, 'Pastry'),
(3, 'Cake'),
(4, 'Cookies');


-- =========================
-- PRODUCTS
-- =========================

INSERT INTO products
(admin_id, category_id, nama, deskripsi, alergen, harga, gambar, ketersediaan)
VALUES
(1, 1, 'Roti Cokelat',
 'Roti lembut dengan isian cokelat yang manis dan creamy.',
 'Mengandung gluten, susu, dan kedelai.',
 12000, 'roti-cokelat.jpg', 20),

(1, 2, 'Croissant Butter',
 'Croissant berlapis dengan aroma butter yang harum dan tekstur renyah.',
 'Mengandung gluten, susu, dan telur.',
 15000, 'croissant-butter.jpg', 15),

(1, 3, 'Strawberry Cake',
 'Cake lembut dengan cream dan sentuhan strawberry yang segar.',
 'Mengandung gluten, susu, dan telur.',
 45000, 'strawberry-cake.jpg', 8),

(1, 4, 'Cookies Choco Chip',
 'Cookies renyah dengan chocolate chips di setiap gigitan.',
 'Mengandung gluten, susu, telur, dan kedelai.',
 25000, 'cookies-choco-chip.jpg', 20),

(1, 1, 'Roti Keju',
 'Roti empuk dengan isian keju gurih dan topping keju melimpah.',
 'Mengandung gluten, susu, dan telur.',
 13000, 'roti-keju.jpg', 15),

(1, 2, 'Pain au Chocolat',
 'Pastry berlapis dengan batang cokelat di bagian tengah.',
 'Mengandung gluten, susu, dan kedelai.',
 18000, 'pain-au-chocolat.jpg', 10),

(1, 3, 'Red Velvet Cake',
 'Cake red velvet lembut dengan cream cheese frosting.',
 'Mengandung gluten, susu, telur, dan kedelai.',
 48000, 'red-velvet-cake.jpg', 8),

(1, 4, 'Butter Cookies',
 'Cookies butter klasik dengan rasa gurih dan aroma yang harum.',
 'Mengandung gluten, susu, dan telur.',
 28000, 'butter-cookies.jpg', 12);


-- =========================
-- PROMOS
-- =========================

INSERT INTO promos
(admin_id, product_id, judul, deskripsi, diskon, tanggal_mulai, tanggal_selesai, aktif)
VALUES
(
    1,
    1,
    'Promo Pembukaan',
    'Nikmati promo spesial untuk Roti Cokelat.',
    'Diskon 20%',
    CURDATE(),
    DATE_ADD(CURDATE(), INTERVAL 30 DAY),
    1
);