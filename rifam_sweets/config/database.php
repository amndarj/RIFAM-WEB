<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "toko_roti"
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>