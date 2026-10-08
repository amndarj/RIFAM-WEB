<?php
require_once "../config/database.php";
require_once "../config/auth.php";
requireAdmin();

$id = (int) ($_GET["id"] ?? 0);

if ($id > 0) {
    $stmt = $conn->prepare("SELECT gambar FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if ($product) {
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0 && !empty($product["gambar"])) {
            $imagePath = "../image/" . $product["gambar"];

            if (is_file($imagePath)) {
                unlink($imagePath);
            }
        }
    }
}

header("Location: dashboard.php");
exit;
?>