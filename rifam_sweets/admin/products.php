<?php
require_once "../config/database.php";
require_once "../config/auth.php";
requireAdmin();

$products = $conn->query("
    SELECT p.*, c.nama AS kategori
    FROM products p
    JOIN categories c ON p.category_id = c.id
    ORDER BY p.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk | Rifam Sweets</title>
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
            <a href="categories.php">Kategori</a>
            <a class="active" href="products.php">Produk</a>
            <a href="promos.php">Promo</a>
            <a href="logout.php" class="admin-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container admin-main">

    <div class="admin-title">
        <div>
            <p class="admin-eyebrow">Katalog</p>
            <h1>Daftar Produk</h1>
            <p>Kelola seluruh produk yang tersedia di Rifam Sweets.</p>
        </div>

        <div class="admin-actions">
            <a class="admin-btn admin-btn-primary" href="product_form.php">Tambah Produk</a>
        </div>
    </div>

    <section class="admin-panel">

        <div class="admin-panel-head">
            <div>
                <p class="admin-eyebrow">Data Produk</p>
                <h2>Semua Produk</h2>
            </div>

            <span class="admin-product-count">
                <?= $products->num_rows ?> Produk
            </span>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($products->num_rows > 0): ?>

                        <?php while ($p = $products->fetch_assoc()): ?>

                            <tr>
                                <td data-label="Produk">
                                    <div class="admin-product-name">
                                        <?php if (!empty($p["gambar"])): ?>
                                            <img src="../image/<?= htmlspecialchars($p["gambar"]) ?>" alt="<?= htmlspecialchars($p["nama"]) ?>">
                                        <?php else: ?>
                                            <div class="admin-product-placeholder"></div>
                                        <?php endif; ?>

                                        <span><?= htmlspecialchars($p["nama"]) ?></span>
                                    </div>
                                </td>

                                <td data-label="Kategori"><?= htmlspecialchars($p["kategori"]) ?></td>

                                <td data-label="Harga">
                                    Rp <?= number_format($p["harga"], 0, ",", ".") ?>
                                </td>

                                <td data-label="Stok"><?= (int) $p["ketersediaan"] ?></td>

                                <td data-label="Status">
                                    <?php if ((int) $p["ketersediaan"] > 0): ?>
                                        <span class="admin-status admin-status-ok">Tersedia</span>
                                    <?php else: ?>
                                        <span class="admin-status admin-status-off">Habis</span>
                                    <?php endif; ?>
                                </td>

                                <td data-label="Aksi">
                                    <div class="admin-table-actions">
                                        <a href="product_form.php?id=<?= $p["id"] ?>">Edit</a>

                                        <a class="danger" href="product_delete.php?id=<?= $p["id"] ?>" onclick="return confirm('Hapus produk ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="admin-empty">
                                Belum ada produk.
                            </td>
                        </tr>

                    <?php endif; ?>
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