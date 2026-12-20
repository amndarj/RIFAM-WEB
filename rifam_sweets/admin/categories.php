<?php
require_once "../config/database.php";
require_once "../config/auth.php";
requireAdmin();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");

    if ($nama !== "") {
        $stmt = $conn->prepare("INSERT IGNORE INTO categories (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        $stmt->execute();

        $message = $stmt->affected_rows > 0
            ? "Kategori berhasil ditambahkan."
            : "Kategori tersebut sudah tersedia.";
    }
}

if (isset($_GET["delete"])) {
    $id = (int) $_GET["delete"];

    $stmt = $conn->prepare("SELECT COUNT(*) AS jumlah FROM products WHERE category_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $jumlah = $stmt->get_result()->fetch_assoc()["jumlah"];

    if ($jumlah == 0) {
        $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }

    header("Location: categories.php");
    exit;
}

$categories = $conn->query("
    SELECT c.id, c.nama, COUNT(p.id) AS jumlah
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id, c.nama
    ORDER BY c.nama
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori | Rifam Sweets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/style.css?v=5">
</head>
<body class="admin-bg">

<header class="admin-nav">
    <div class="container admin-nav-inner">
        <a class="admin-brand" href="../index.php"><span>Rifam</span> Sweets</a>

        <nav class="admin-nav-links">
            <a href="dashboard.php">Dashboard</a>
            <a class="active" href="categories.php">Kategori</a>
            <a href="products.php">Produk</a>
            <a href="promos.php">Promo</a>
            <a href="logout.php" class="admin-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container admin-main">

    <div class="admin-title">
        <div>
            <p class="admin-eyebrow">Katalog</p>
            <h1>Kelola Kategori</h1>
            <p>Atur kategori produk yang tersedia di Rifam Sweets.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="admin-message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <section class="admin-panel">

        <div class="admin-panel-head">
            <div>
                <p class="admin-eyebrow">Tambah Data</p>
                <h2>Kategori Produk</h2>
            </div>
        </div>

        <form method="post" class="admin-category-form">
            <div>
                <label for="nama">Nama Kategori</label>
                <input id="nama" type="text" name="nama" placeholder="Contoh: Roti" required>
            </div>

            <button type="submit" class="admin-btn admin-btn-primary">Tambah Kategori</button>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <tr>
                            <td data-label="Kategori">
                                <strong><?= htmlspecialchars($c["nama"]) ?></strong>
                            </td>

                            <td data-label="Jumlah Produk"><?= (int) $c["jumlah"] ?> produk</td>

                            <td data-label="Aksi">
                                <?php if ((int) $c["jumlah"] === 0): ?>
                                    <a class="admin-danger-link" href="?delete=<?= $c["id"] ?>" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                                <?php else: ?>
                                    <span class="admin-muted">Digunakan</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </section>

</main>

<script src="../bootstrap/js/bootstrap.bundle.js"></script>
</body>

<footer>
    <div class="container">
        <h3>Rifam Sweets</h3>
        <p>Bakery & sweets untuk setiap momen.</p>
        <p class="mt-2">© 2026 Rifam Sweets</p>
    </div>
</footer>

</html>