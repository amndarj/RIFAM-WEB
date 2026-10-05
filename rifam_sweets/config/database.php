<?php

$con = mysqli_connect(
    "localhost",
    "root",
    "",
    "toko_roti"
);

if (!$con) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>