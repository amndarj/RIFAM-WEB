USE toko_roti;

ALTER TABLE products ADD COLUMN alergen TEXT AFTER deskripsi;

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
