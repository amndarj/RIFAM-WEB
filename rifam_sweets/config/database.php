<?php
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "rifam_sweets"
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>