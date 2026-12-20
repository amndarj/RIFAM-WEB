<?php
require_once "../config/database.php";
require_once "../config/auth.php";
requireAdmin();

$id = (int) ($_GET["id"] ?? 0);
$add = isset($_GET["add"]);
$message = "";
$promo = null;

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM promos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $promo = $stmt->get_result()->fetch_assoc();

    if (!$promo) {
        die("Promo tidak ditemukan.");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $product_id = (int) ($_POST["product_id"] ?? 0);
    $judul = trim($_POST["judul"] ?? "");
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $diskon = trim($_POST["diskon"] ?? "");
    $tanggal_mulai = $_POST["tanggal_mulai"] ?? "";
    $tanggal_selesai = $_POST["tanggal_selesai"] ?? "";
    $aktif = isset($_POST["aktif"]) ? 1 : 0;
    $admin_id = (int) $_SESSION["admin_id"];

    if ($product_id <= 0 || $judul === "") {
        $message = "Produk dan judul promo wajib diisi.";
    } elseif ($id > 0) {
        $stmt = $conn->prepare("
            UPDATE promos
            SET product_id = ?, judul = ?, deskripsi = ?, diskon = ?, tanggal_mulai = ?, tanggal_selesai = ?, aktif = ?
            WHERE id = ?
        ");
        $stmt->bind_param("isssssii", $product_id, $judul, $deskripsi, $diskon, $tanggal_mulai, $tanggal_selesai, $aktif, $id);

        if ($stmt->execute()) {
            header("Location: promos.php");
            exit;
        }

        $message = "Promo gagal diperbarui: " . $stmt->error;
    } else {
        $stmt = $conn->prepare("
            INSERT INTO promos
            (admin_id, product_id, judul, deskripsi, diskon, tanggal_mulai, tanggal_selesai, aktif)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisssssi", $admin_id, $product_id, $judul, $deskripsi, $diskon, $tanggal_mulai, $tanggal_selesai, $aktif);

        if ($stmt->execute()) {
            header("Location: promos.php");
            exit;
        }

        $message = "Promo gagal ditambahkan: " . $stmt->error;
    }
}

if (isset($_GET["delete"])) {
    $delete_id = (int) $_GET["delete"];

    $stmt = $conn->prepare("DELETE FROM promos WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    header("Location: promos.php");
    exit;
}

$products = $conn->query("
    SELECT id, nama
    FROM products
    ORDER BY nama
");

$promos = $conn->query("
    SELECT pr.*, p.nama AS produk
    FROM promos pr
    JOIN products p ON pr.product_id = p.id
    ORDER BY pr.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promo | Rifam Sweets</title>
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
            <a href="products.php">Produk</a>
            <a class="active" href="promos.php">Promo</a>
            <a href="logout.php" class="admin-logout">Logout</a>
        </nav>
    </div>
</header>

<main class="container admin-main">

    <div class="admin-title">
        <div>
            <p class="admin-eyebrow">Promosi</p>
            <h1>Kelola Promo</h1>
            <p>Buat dan kelola promo produk Rifam Sweets.</p>
        </div>

        <div class="admin-actions">
            <a class="admin-btn admin-btn-primary" href="promos.php?add=1">Tambah Promo</a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="admin-message admin-message-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($id > 0 || $add): ?>

        <section class="admin-panel admin-promo-form">

            <div class="admin-panel-head">
                <div>
                    <p class="admin-eyebrow">Data Promo</p>
                    <h2><?= $id > 0 ? "Edit Promo" : "Tambah Promo" ?></h2>
                </div>
            </div>

            <form method="post">

                <div class="admin-form-grid">

                    <div class="admin-form-group">
                        <label for="product_id">Produk</label>
                        <select id="product_id" name="product_id" required>
                            <option value="">Pilih produk</option>

                            <?php while ($product = $products->fetch_assoc()): ?>
                                <option value="<?= $product["id"] ?>" <?= ((int) ($promo["product_id"] ?? 0) === (int) $product["id"]) ? "selected" : "" ?>>
                                    <?= htmlspecialchars($product["nama"]) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="admin-form-group">
                        <label for="judul">Judul Promo</label>
                        <input id="judul" type="text" name="judul" value="<?= htmlspecialchars($promo["judul"] ?? "") ?>" placeholder="Contoh: Promo Pembukaan" required>
                    </div>

                    <div class="admin-form-group admin-form-full">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi promo"><?= htmlspecialchars($promo["deskripsi"] ?? "") ?></textarea>
                    </div>

                    <div class="admin-form-group">
                        <label for="diskon">Diskon / Penawaran</label>
                        <input id="diskon" type="text" name="diskon" value="<?= htmlspecialchars($promo["diskon"] ?? "") ?>" placeholder="Contoh: Diskon 20%">
                    </div>

                    <div class="admin-form-group">
                        <label for="tanggal_mulai">Tanggal Mulai</label>
                        <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="<?= htmlspecialchars($promo["tanggal_mulai"] ?? "") ?>">
                    </div>

                    <div class="admin-form-group">
                        <label for="tanggal_selesai">Tanggal Selesai</label>
                        <input id="tanggal_selesai" type="date" name="tanggal_selesai" value="<?= htmlspecialchars($promo["tanggal_selesai"] ?? "") ?>">
                    </div>

                </div>

                <label class="admin-check">
                    <input type="checkbox" name="aktif" value="1" <?= (!isset($promo["aktif"]) || $promo["aktif"]) ? "checked" : "" ?>>
                    <span>Aktifkan promo di website</span>
                </label>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn admin-btn-primary">
                        <?= $id > 0 ? "Simpan Perubahan" : "Simpan Promo" ?>
                    </button>

                    <a href="promos.php" class="admin-btn admin-btn-outline">Batal</a>
                </div>

            </form>

        </section>

    <?php endif; ?>

    <section class="admin-panel">

        <div class="admin-panel-head">
            <div>
                <p class="admin-eyebrow">Data Promo</p>
                <h2>Daftar Promo</h2>
            </div>
        </div>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Promo</th>
                        <th>Produk</th>
                        <th>Diskon</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($promos->num_rows > 0): ?>

                        <?php while ($p = $promos->fetch_assoc()): ?>

                            <tr>
                                <td data-label="Promo">
                                    <strong><?= htmlspecialchars($p["judul"] ?? "") ?></strong>

                                    <?php if (!empty($p["deskripsi"])): ?>
                                        <small class="admin-table-description"><?= htmlspecialchars($p["deskripsi"]) ?></small>
                                    <?php endif; ?>
                                </td>

                                <td data-label="Produk"><?= htmlspecialchars($p["produk"]) ?></td>

                                <td data-label="Diskon"><?= htmlspecialchars($p["diskon"] ?: "-") ?></td>

                                <td data-label="Periode">
                                    <?php if (!empty($p["tanggal_mulai"]) && !empty($p["tanggal_selesai"])): ?>
                                        <?= htmlspecialchars($p["tanggal_mulai"]) ?>
                                        s/d
                                        <?= htmlspecialchars($p["tanggal_selesai"]) ?>
                                    <?php elseif (!empty($p["tanggal_mulai"])): ?>
                                        Mulai <?= htmlspecialchars($p["tanggal_mulai"]) ?>
                                    <?php elseif (!empty($p["tanggal_selesai"])): ?>
                                        Sampai <?= htmlspecialchars($p["tanggal_selesai"]) ?>
                                    <?php else: ?>
                                        <?= htmlspecialchars($p["tanggal"] ?? "-") ?>
                                    <?php endif; ?>
                                </td>
                                
                                <td data-label="Status">
                                    <?php if ((int) $p["aktif"] === 1): ?>
                                        <span class="admin-status admin-status-ok">Aktif</span>
                                    <?php else: ?>
                                        <span class="admin-status admin-status-off">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>

                                <td data-label="Aksi">
                                    <div class="admin-table-actions">
                                        <a href="promos.php?id=<?= $p["id"] ?>">Edit</a>
                                        <a class="danger" href="promos.php?delete=<?= $p["id"] ?>" onclick="return confirm('Hapus promo ini?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="admin-empty">Belum ada promo.</td>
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