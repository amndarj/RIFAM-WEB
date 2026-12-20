<?php
require_once "../config/database.php";
require_once "../config/auth.php";
requireAdmin();

$id = (int) ($_GET["id"] ?? 0);
$product = null;
$message = "";

if ($id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {
        die("Produk tidak ditemukan.");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $category_id = (int) ($_POST["category_id"] ?? 0);
    $deskripsi = trim($_POST["deskripsi"] ?? "");
    $alergen = trim($_POST["alergen"] ?? "");
    $harga = (float) ($_POST["harga"] ?? 0);
    $ketersediaan = (int) ($_POST["ketersediaan"] ?? 0);
    $gambar = $product["gambar"] ?? "";

    if ($nama === "" || $category_id <= 0) {
        $message = "Nama produk dan kategori wajib diisi.";
    } elseif ($harga < 0 || $ketersediaan < 0) {
        $message = "Harga dan stok tidak boleh kurang dari 0.";
    } else {
        if (!empty($_FILES["gambar"]["name"])) {
    $uploadError = $_FILES["gambar"]["error"];

    if ($uploadError !== UPLOAD_ERR_OK) {
            $message = "Upload gagal. Kode error: " . $uploadError;
        } else {
            $allowed = ["jpg", "jpeg", "png", "webp"];
            $extension = strtolower(pathinfo($_FILES["gambar"]["name"], PATHINFO_EXTENSION));

            if (!in_array($extension, $allowed, true)) {
                $message = "Format gambar harus JPG, JPEG, PNG, atau WEBP.";
            } else {
                $uploadDir = realpath(__DIR__ . "/../image");

                if ($uploadDir === false) {
                    $message = "Folder image tidak ditemukan.";
                } elseif (!is_writable($uploadDir)) {
                    $message = "Folder image tidak bisa ditulis.";
                } else {
                    $baseName = pathinfo($_FILES["gambar"]["name"], PATHINFO_FILENAME);
                    $baseName = preg_replace("/[^a-zA-Z0-9_-]/", "-", $baseName);
                    $fileName = time() . "-" . $baseName . "." . $extension;
                    $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $fileName;

                    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetPath)) {
                        $gambar = $fileName;
                    } else {
                        $message = "Gagal memindahkan file. Path: " . $targetPath;
                    }
                }
            }
        }
    }

        if ($message === "") {

            if ($id > 0) {

                $stmt = $conn->prepare("
                    UPDATE products
                    SET category_id = ?, nama = ?, deskripsi = ?, alergen = ?, harga = ?, gambar = ?, ketersediaan = ?
                    WHERE id = ?
                ");

                $stmt->bind_param(
                    "isssdssi",
                    $category_id,
                    $nama,
                    $deskripsi,
                    $alergen,
                    $harga,
                    $gambar,
                    $ketersediaan,
                    $id
                );

            } else {

                $admin_id = (int) $_SESSION["admin_id"];

                $stmt = $conn->prepare("
                    INSERT INTO products
                    (admin_id, category_id, nama, deskripsi, alergen, harga, gambar, ketersediaan)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->bind_param(
                    "iisssdsi",
                    $admin_id,
                    $category_id,
                    $nama,
                    $deskripsi,
                    $alergen,
                    $harga,
                    $gambar,
                    $ketersediaan
                );
            }

            if ($stmt->execute()) {
                header("Location: dashboard.php");
                exit;
            }

            $message = "Produk gagal disimpan: " . $stmt->error;
        }
    }
}

$categories = $conn->query("
    SELECT id, nama
    FROM categories
    ORDER BY nama
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id ? "Edit" : "Tambah" ?> Produk | Rifam Sweets</title>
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
            <h1><?= $id ? "Edit Produk" : "Tambah Produk" ?></h1>
            <p><?= $id ? "Perbarui informasi produk Rifam Sweets." : "Tambahkan produk baru ke katalog Rifam Sweets." ?></p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="admin-message admin-message-error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <section class="admin-panel admin-product-form">

        <div class="admin-panel-head">
            <div>
                <p class="admin-eyebrow">Informasi Produk</p>
                <h2><?= $id ? "Detail Produk" : "Produk Baru" ?></h2>
            </div>
        </div>

        <form method="post" enctype="multipart/form-data">

            <div class="admin-form-grid">

                <div class="admin-form-group">
                    <label for="nama">Nama Produk</label>
                    <input id="nama" type="text" name="nama" value="<?= htmlspecialchars($product["nama"] ?? "") ?>" placeholder="Contoh: Roti Cokelat" required>
                </div>

                <div class="admin-form-group">
                    <label for="category_id">Kategori</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>

                        <?php while ($c = $categories->fetch_assoc()): ?>
                            <option value="<?= $c["id"] ?>" <?= ((int) ($product["category_id"] ?? 0) === (int) $c["id"]) ? "selected" : "" ?>>
                                <?= htmlspecialchars($c["nama"]) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="admin-form-group">
                    <label for="harga">Harga</label>
                    <input id="harga" type="number" name="harga" min="0" step="500" value="<?= htmlspecialchars($product["harga"] ?? "") ?>" placeholder="Contoh: 12000" required>
                </div>

                <div class="admin-form-group">
                    <label for="ketersediaan">Stok / Ketersediaan</label>
                    <input id="ketersediaan" type="number" name="ketersediaan" min="0" value="<?= htmlspecialchars($product["ketersediaan"] ?? 0) ?>" required>
                </div>

                <div class="admin-form-group admin-form-full">
                    <label for="gambar">Gambar Produk</label>
                    <input id="gambar" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">

                    <?php if (!empty($product["gambar"])): ?>
                        <div class="admin-current-image">
                            <img src="../image/<?= htmlspecialchars($product["gambar"]) ?>" alt="<?= htmlspecialchars($product["nama"]) ?>">
                            <span>Gambar saat ini</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="admin-form-group admin-form-full">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Deskripsi produk"><?= htmlspecialchars($product["deskripsi"] ?? "") ?></textarea>
                </div>

                <div class="admin-form-group admin-form-full">
                    <label for="alergen">Alergen</label>
                    <input id="alergen" type="text" name="alergen" value="<?= htmlspecialchars($product["alergen"] ?? "") ?>" placeholder="Contoh: Mengandung gluten, susu, dan telur.">
                </div>

            </div>

            <div class="admin-form-actions">
                <button type="submit" class="admin-btn admin-btn-primary">
                    <?= $id ? "Simpan Perubahan" : "Simpan Produk" ?>
                </button>

                <a href="dashboard.php" class="admin-btn admin-btn-outline">Batal</a>
            </div>

        </form>

    </section>

</main>

<script src="../bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>