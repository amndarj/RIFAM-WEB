<?php

require "config/database.php";


// =========================
// DATA PROMO AKTIF
// =========================

$queryPromo = mysqli_query($con, "
    SELECT
        promos.*,
        products.nama AS produk,
        products.gambar,
        products.harga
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
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Promo | Rifam Sweets</title>

    <link rel="stylesheet" href="bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="assets/style.css">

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
                        class="nav-link"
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
                        class="nav-link active"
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
     HEADER
================================================== -->

<section class="promo-header">

    <div class="container">


        <div class="promo-header-grid">


            <div>


                <h1 class="promo-title-main">

                    Promo Spesial

                </h1>


                <p class="promo-description-main">

                    Temukan berbagai promo menarik
                    dari Rifam Sweets dan nikmati
                    pilihan favoritmu dengan harga
                    yang lebih spesial.

                </p>


            </div>



            <div class="promo-highlight">


                <div class="promo-highlight-title">

                    Lebih Manis, Lebih Hemat

                </div>


                <p class="promo-highlight-text">

                    Nikmati promo pilihan
                    dari Rifam Sweets.

                </p>


            </div>


        </div>


    </div>

</section>



<!-- ==================================================
     DAFTAR PROMO
================================================== -->

<section class="promo-section">

    <div class="container">


        <?php if (mysqli_num_rows($queryPromo) > 0) { ?>


            <div class="row g-4">


                <?php while ($promo = mysqli_fetch_assoc($queryPromo)) { ?>


                    <div class="col-md-6 col-lg-4">


                        <div class="promo-page-card">


                            <!-- GAMBAR -->

                            <div class="promo-page-image-wrapper">


                                <?php if (
                                    !empty($promo['gambar']) &&
                                    file_exists("image/" . $promo['gambar'])
                                ) { ?>


                                    <img
                                        src="image/<?php echo htmlspecialchars($promo['gambar']); ?>"
                                        alt="<?php echo htmlspecialchars($promo['produk']); ?>"
                                        class="promo-image">


                                <?php } else { ?>


                                    <div class="promo-page-no-image">

                                        Tidak ada gambar

                                    </div>


                                <?php } ?>


                            </div>



                            <!-- ISI -->

                            <div class="promo-page-card-body">


                                <!-- DISKON -->

                                <?php if (!empty($promo['diskon'])) { ?>


                                    <div class="promo-page-badge">

                                        <?php echo htmlspecialchars(
                                            $promo['diskon']
                                        ); ?>

                                    </div>


                                <?php } ?>



                                <!-- JUDUL -->

                                <h2 class="promo-page-title">

                                    <?php echo htmlspecialchars(
                                        $promo['judul']
                                    ); ?>

                                </h2>



                                <!-- PRODUK -->

                                <div class="promo-page-product">

                                    <?php echo htmlspecialchars(
                                        $promo['produk']
                                    ); ?>

                                </div>



                                <!-- DESKRIPSI -->

                                <p class="promo-description">

                                    <?php echo nl2br(
                                        htmlspecialchars(
                                            $promo['deskripsi']
                                        )
                                    ); ?>

                                </p>



                                <!-- PERIODE -->

                                <div class="promo-period">


                                    <strong>
                                        Periode Promo
                                    </strong>


                                    <br>


                                    <?php

                                    if (
                                        !empty($promo['tanggal_mulai']) &&
                                        !empty($promo['tanggal_selesai'])
                                    ) {

                                        echo date(
                                            'd M Y',
                                            strtotime($promo['tanggal_mulai'])
                                        );

                                        echo " - ";

                                        echo date(
                                            'd M Y',
                                            strtotime($promo['tanggal_selesai'])
                                        );

                                    } elseif (
                                        !empty($promo['tanggal_mulai'])
                                    ) {

                                        echo "Mulai ";

                                        echo date(
                                            'd M Y',
                                            strtotime($promo['tanggal_mulai'])
                                        );

                                    } else {

                                        echo "Tidak ditentukan";

                                    }

                                    ?>


                                </div>



                                <!-- CTA -->

                                <div class="promo-cta">


                                    <a
                                        href="hubungi.php"
                                        class="btn-promo">

                                        Hubungi Kami →

                                    </a>


                                </div>


                            </div>


                        </div>


                    </div>


                <?php } ?>


            </div>


        <?php } else { ?>


            <div class="promo-empty">


                <h3>

                    Belum Ada Promo

                </h3>


                <p>

                    Saat ini belum ada promo aktif
                    dari Rifam Sweets.
                    Nantikan promo berikutnya!

                </p>


            </div>


        <?php } ?>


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



<!-- ==================================================
     WHATSAPP
================================================== -->

<a
    href="hubungi.php"
    class="whatsapp-float">

    💬 Pesan sekarang

</a>



<script
    src="bootstrap/js/bootstrap.bundle.js">
</script>


</body>

</html>