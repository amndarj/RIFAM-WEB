<?php

require "config/database.php";


// =========================
// DATA PRODUK PILIHAN
// =========================

$queryProduk = mysqli_query($con, "
    SELECT
        products.*,
        categories.nama AS kategori
    FROM products
    INNER JOIN categories
        ON products.category_id = categories.id
    ORDER BY products.id DESC
    LIMIT 3
");


// =========================
// DATA PROMO AKTIF
// =========================

$queryPromo = mysqli_query($con, "
    SELECT
        promos.*,
        products.nama AS produk,
        products.gambar
    FROM promos
    INNER JOIN products
        ON promos.product_id = products.id
    WHERE promos.aktif = 1
    AND (
        promos.tanggal_mulai IS NULL
        OR promos.tanggal_mulai <= CURDATE()
    )
    AND (
        promos.tanggal_selesai IS NULL
        OR promos.tanggal_selesai >= CURDATE()
    )
    ORDER BY promos.id DESC
    LIMIT 2
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Rifam Sweets | Bakery & Sweets</title>

    <link
        rel="stylesheet"
        href="bootstrap/css/bootstrap.css">
    <link
        rel="stylesheet"
        href="assets/style.css">
</head>


<body>


<!-- ==================================================
     NAVBAR
================================================== -->

<nav class="navbar navbar-expand-lg navbar-custom">

    <div class="container">


        <a
            class="navbar-brand"
            href="index.php">

            🍰 <span>Rifam</span> Sweets

        </a>


        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarCustomer">

            <span class="navbar-toggler-icon"></span>

        </button>


        <div
            class="collapse navbar-collapse"
            id="navbarCustomer">


            <ul class="navbar-nav ms-auto">


                <li class="nav-item">

                    <a
                        class="nav-link active"
                        href="index.php">

                        Beranda

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="katalog.php">

                        Katalog

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="promo.php">

                        Promo

                    </a>

                </li>


                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="hubungi.php">

                        Hubungi Kami

                    </a>

                </li>


            </ul>


            <a
                href="hubungi.php"
                class="btn-navbar">

                💬 Pesan

            </a>


        </div>

    </div>

</nav>



<!-- ==================================================
     HERO
================================================== -->

<section class="hero">


    <div class="container">


        <div class="hero-content">


            <div class="hero-small-title">

                Dekat, lezat, siap berbagi

            </div>


            <h1 class="hero-title">

                Rifam Sweets

            </h1>


            <p class="hero-text">

                Pilihan bakery, cake, dan berbagai
                sajian manis untuk menemani hari
                biasa sampai hari istimewa.

            </p>


            <div class="hero-buttons">


                <a
                    href="katalog.php"
                    class="btn-yellow">

                    🍰 Lihat Katalog

                </a>


                <a
                    href="hubungi.php"
                    class="btn-outline-white">

                    💬 Pesan Sekarang

                </a>


            </div>


        </div>

    </div>


</section>



<!-- ==================================================
     PRODUK PILIHAN
================================================== -->

<section class="section">


    <div class="container">


        <div class="section-label">

            Pilihan di Etalase

        </div>


        <h2 class="section-title">

            Favorit dari Rifam Sweets

        </h2>


        <p class="section-description">

            Temukan beberapa produk pilihan yang
            bisa kamu nikmati untuk menemani hari
            atau berbagi bersama orang tersayang.

        </p>


        <div class="row g-4">


            <?php if (mysqli_num_rows($queryProduk) > 0) { ?>


                <?php while ($produk = mysqli_fetch_assoc($queryProduk)) { ?>


                    <div class="col-md-6 col-lg-4">


                        <div class="product-card">


                            <?php if (
                                !empty($produk['gambar']) &&
                                file_exists("image/" . $produk['gambar'])
                            ) { ?>


                                <img
                                    src="image/<?php echo htmlspecialchars($produk['gambar']); ?>"
                                    alt="<?php echo htmlspecialchars($produk['nama']); ?>"
                                    class="product-image">


                            <?php } else { ?>


                                <div
                                    class="product-image bg-light d-flex align-items-center justify-content-center">

                                    Tidak ada gambar

                                </div>


                            <?php } ?>


                            <div class="product-content">


                                <div class="product-category">

                                    <?php echo htmlspecialchars(
                                        $produk['kategori']
                                    ); ?>

                                </div>


                                <div class="product-name">

                                    <?php echo htmlspecialchars(
                                        $produk['nama']
                                    ); ?>

                                </div>


                                <div class="product-description">

                                    <?php echo htmlspecialchars(
                                        $produk['deskripsi']
                                    ); ?>

                                </div>


                                <div class="product-price">

                                    Rp <?php echo number_format(
                                        $produk['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ); ?>

                                </div>


                            </div>


                        </div>


                    </div>


                <?php } ?>


            <?php } else { ?>


                <div class="col-12">

                    <p class="text-muted">

                        Belum ada produk.

                    </p>

                </div>


            <?php } ?>


        </div>


        <div class="text-center mt-5">


            <a
                href="katalog.php"
                class="btn-yellow">

                Lihat Semua Produk

            </a>


        </div>


    </div>


</section>



<!-- ==================================================
     PROMO
================================================== -->

<?php if (mysqli_num_rows($queryPromo) > 0) { ?>


<section class="promo-section">


    <div class="container">


        <div class="section-label">

            Promo Spesial

        </div>


        <h2 class="section-title">

            Lebih manis dengan promo

        </h2>


        <p
            class="section-description"
            style="color:#e1eee7;">

            Jangan lewatkan promo menarik dari
            Rifam Sweets.

        </p>


        <div class="row g-4">


            <?php while ($promo = mysqli_fetch_assoc($queryPromo)) { ?>


                <div class="col-md-6">


                    <div class="promo-card">


                        <?php if (
                            !empty($promo['gambar']) &&
                            file_exists("image/" . $promo['gambar'])
                        ) { ?>


                            <img
                                src="image/<?php echo htmlspecialchars($promo['gambar']); ?>"
                                alt="<?php echo htmlspecialchars($promo['produk']); ?>"
                                class="promo-image">


                        <?php } else { ?>


                            <div
                                class="promo-image bg-light d-flex align-items-center justify-content-center">

                                Tidak ada gambar

                            </div>


                        <?php } ?>


                        <div class="promo-content">


                            <span class="promo-badge">

                                <?php echo htmlspecialchars(
                                    $promo['diskon']
                                ); ?>

                            </span>


                            <div class="promo-title">

                                <?php echo htmlspecialchars(
                                    $promo['judul']
                                ); ?>

                            </div>


                            <div class="promo-product">

                                <?php echo htmlspecialchars(
                                    $promo['produk']
                                ); ?>

                            </div>


                            <p class="promo-description">

                                <?php echo htmlspecialchars(
                                    $promo['deskripsi']
                                ); ?>

                            </p>


                        </div>


                    </div>


                </div>


            <?php } ?>


        </div>


        <div class="text-center mt-5">


            <a
                href="promo.php"
                class="btn-yellow">

                Lihat Semua Promo

            </a>


        </div>


    </div>


</section>


<?php } ?>



<!-- ==================================================
     KEUNGGULAN
================================================== -->

<section class="section">


    <div class="container">


        <div class="text-center mb-5">


            <div class="section-label">

                Tentang Kami

            </div>


            <h2 class="section-title">

                Dibuat untuk menemani setiap momen

            </h2>


        </div>


        <div class="row g-4">


            <div class="col-md-4">


                <div class="why-box">


                    <div class="why-icon">
                        🥐
                    </div>


                    <h3>
                        Fresh & Lezat
                    </h3>


                    <p>

                        Pilihan bakery dan sweets
                        dengan rasa yang cocok
                        untuk dinikmati kapan saja.

                    </p>


                </div>

            </div>


            <div class="col-md-4">


                <div class="why-box">


                    <div class="why-icon">
                        ❤️
                    </div>


                    <h3>
                        Dibuat dengan Cinta
                    </h3>


                    <p>

                        Setiap sajian dibuat untuk
                        memberikan pengalaman yang
                        menyenangkan bagi pelanggan.

                    </p>


                </div>

            </div>


            <div class="col-md-4">


                <div class="why-box">


                    <div class="why-icon">
                        🎂
                    </div>


                    <h3>
                        Untuk Setiap Momen
                    </h3>


                    <p>

                        Cocok untuk menemani hari biasa,
                        berkumpul, maupun merayakan
                        momen spesial.

                    </p>


                </div>

            </div>


        </div>


    </div>

</section>



<!-- ==================================================
     CTA HUBUNGI KAMI
================================================== -->

<section class="contact-section">


    <div class="container">


        <div class="contact-box">


            <h2>

                Mau pesan sesuatu yang manis?

            </h2>


            <p>

                Pilih produk favoritmu dan hubungi
                Rifam Sweets melalui WhatsApp untuk
                melakukan pemesanan.

            </p>


            <a
                href="hubungi.php"
                class="btn-yellow">

                💬 Hubungi Kami

            </a>


        </div>


    </div>


</section>



<!-- ==================================================
     FOOTER
================================================== -->

<footer>


    <div class="container">


        <h3>

            Rifam Sweets

        </h3>


        <p>

            Bakery & sweets untuk setiap momen.

        </p>


        <p class="mt-2">

            © 2026 Rifam Sweets

        </p>


    </div>


</footer>



<script
    src="bootstrap/js/bootstrap.bundle.js">
</script>


</body>

</html>