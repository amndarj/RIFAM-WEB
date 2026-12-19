<?php
require "config/database.php";

$kategoriDipilih = isset($_GET['kategori']) ? intval($_GET['kategori']) : 0;

$queryKategori = mysqli_query($conn, "
    SELECT * FROM categories
    ORDER BY nama ASC
");

if ($kategoriDipilih > 0) {
    $queryProduk = mysqli_query($conn, "
        SELECT products.*, categories.nama AS kategori
        FROM products
        INNER JOIN categories ON products.category_id = categories.id
        WHERE products.category_id = $kategoriDipilih
        ORDER BY products.id DESC
    ");
} else {
    $queryProduk = mysqli_query($conn, "
        SELECT products.*, categories.nama AS kategori
        FROM products
        INNER JOIN categories ON products.category_id = categories.id
        ORDER BY products.id DESC
    ");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk | Rifam Sweets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="index.php">
    <span class="navbar-logo"></span>
    <span>Rifam</span> Sweets
</a>        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCustomer">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCustomer">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link active" href="katalog.php">Katalog</a></li>
                <li class="nav-item"><a class="nav-link" href="promo.php">Promo</a></li>
                <li class="nav-item"><a class="nav-link" href="tentang.php">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link" href="hubungi.php">Hubungi Kami</a></li>
            </ul>
            <a href="https://wa.me/6281234567890" target="_blank" class="btn-navbar"><img src="image/whatsapp.png" alt="WhatsApp"> Pesan</a>
        </div>
    </div>
</nav>

<section class="catalog-header">
    <div class="container">
        <div class="catalog-header-grid">
            <div>
                <h1 class="catalog-title">Katalog Produk</h1>
                <div class="catalog-search">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchProduk" placeholder="Cari produk...">
                </div>
            </div>

            <div class="catalog-intro">
                <p>Pilih produk favoritmu, lalu hubungi kami untuk informasi pemesanan.</p>
            </div>
        </div>

        <div class="catalog-filter">
            <a href="katalog.php" class="category-filter <?php echo ($kategoriDipilih == 0) ? 'active' : ''; ?>">Semua</a>

            <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
                <a href="katalog.php?kategori=<?php echo $kategori['id']; ?>" class="category-filter <?php echo ($kategoriDipilih == $kategori['id']) ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($kategori['nama'] ?? ''); ?>
                </a>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="catalog-products">
    <div class="container">
        <div class="row g-4" id="productContainer">
            <?php if (mysqli_num_rows($queryProduk) > 0): ?>
                <?php while ($produk = mysqli_fetch_assoc($queryProduk)): ?>
                    <div class="col-12 col-md-6 col-lg-4 col-xl-3 product-item"
                         data-product-name="<?php echo htmlspecialchars(strtolower($produk['nama'])); ?>"
                         data-product-category="<?php echo htmlspecialchars(strtolower($produk['kategori'])); ?>">

                        <div class="catalog-card">
                            <div class="catalog-image-wrapper">
                                <?php if (!empty($produk['gambar']) && file_exists("image/" . $produk['gambar'])): ?>
                                    <img src="image/<?php echo htmlspecialchars($produk['gambar'] ?? ''); ?>" alt="<?php echo htmlspecialchars($produk['nama'] ?? ''); ?>" class="catalog-image">
                                <?php else: ?>
                                    <div class="catalog-no-image">Tidak ada gambar</div>
                                <?php endif; ?>
                            </div>

                            <div class="catalog-card-body">
                                <div class="catalog-category"><?php echo htmlspecialchars($produk['kategori'] ?? ''); ?></div>
                                <h2 class="catalog-product-name"><?php echo htmlspecialchars($produk['nama'] ?? ''); ?></h2>
                                <p class="catalog-product-description"><?php echo htmlspecialchars($produk['deskripsi'] ?? ''); ?></p>

                                <div class="catalog-card-bottom">
                                    <div class="catalog-price">Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?></div>
                                    <button type="button" class="catalog-detail-btn" data-bs-toggle="modal" data-bs-target="#detailProduk<?php echo $produk['id']; ?>">
                                        Detail <span>→</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade" id="detailProduk<?php echo $produk['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content catalog-detail-modal">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detail Produk</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    <div class="detail-product-header">
                                        <div class="detail-product-title">
                                            <div class="detail-category">
                                                <?php echo htmlspecialchars($produk['kategori'] ?? ''); ?>
                                            </div>

                                            <h2 class="detail-product-name">
                                                <?php echo htmlspecialchars($produk['nama'] ?? ''); ?>
                                            </h2>

                                            <div class="detail-product-price">
                                                Rp <?php echo number_format($produk['harga'], 0, ',', '.'); ?>
                                            </div>
                                        </div>

                                        <div class="detail-product-image">
                                            <?php if (!empty($produk['gambar']) && file_exists("image/" . $produk['gambar'])): ?>
                                                <img
                                                    src="image/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                                    alt="<?php echo htmlspecialchars($produk['nama']); ?>"
                                                >
                                            <?php else: ?>
                                                <div class="catalog-no-image">Tidak ada gambar</div>
                                            <?php endif; ?>
                                        </div>
                                    </div>


                                    <p class="detail-product-description">
                                        <?php echo nl2br(htmlspecialchars($produk['deskripsi'] ?? '')); ?>
                                    </p>

                                    <div class="detail-information">
                                        <div class="detail-information-row">
                                            <strong>Kategori</strong>
                                            <span><?php echo htmlspecialchars($produk['kategori'] ?? ''); ?></span>
                                        </div>

                                        <div class="detail-information-row">
                                            <strong>Stock</strong>
                                            <span class="<?php echo ($produk['ketersediaan'] > 0) ? 'stock-available' : 'stock-empty'; ?>">
                                                <?php echo ($produk['ketersediaan'] > 0) ? $produk['ketersediaan'] : 'Habis'; ?>
                                            </span>
                                        </div>

                                        <div class="detail-information-row">
                                            <strong>Alergen</strong>
                                            <span>
                                                <?php echo !empty($produk['alergen']) ? htmlspecialchars($produk['alergen'] ?? '') : 'Tidak ada informasi alergen'; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="catalog-empty">
                        <h3>Produk belum tersedia</h3>
                        <p>Belum ada produk dalam kategori ini.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div id="searchEmpty" class="catalog-empty d-none">
            <h3>Produk tidak ditemukan</h3>
            <p>Coba gunakan kata kunci yang berbeda.</p>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <h3>Rifam Sweets</h3>
        <p>Bakery & sweets untuk setiap momen.</p>
        <p class="mt-2">© 2026 Rifam Sweets</p>
    </div>
</footer>

<script src="bootstrap/js/bootstrap.bundle.js"></script>
<script>
const searchInput = document.getElementById("searchProduk");
const productItems = document.querySelectorAll(".product-item");
const searchEmpty = document.getElementById("searchEmpty");

searchInput.addEventListener("input", function () {
    const keyword = this.value.toLowerCase().trim();
    let jumlahHasil = 0;

    productItems.forEach(function (item) {
        const nama = item.dataset.productName;
        const kategori = item.dataset.productCategory;
        const cocok = nama.includes(keyword) || kategori.includes(keyword);

        item.style.display = cocok ? "" : "none";
        if (cocok) jumlahHasil++;
    });

    if (jumlahHasil === 0 && keyword !== "") {
        searchEmpty.classList.remove("d-none");
    } else {
        searchEmpty.classList.add("d-none");
    }
});
</script>
</body>
</html>