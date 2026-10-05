<?php
require_once "../config/database.php";
require_once "../config/auth.php";

requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$add = isset($_GET['add']);

$promo = null;
$message = "";


/* =========================================
   AMBIL DATA PROMO UNTUK EDIT
   ========================================= */

if ($id > 0) {

    $stmt = $conn->prepare("
        SELECT *
        FROM promos
        WHERE id = ?
    ");

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $promo = $stmt->get_result()->fetch_assoc();

    if (!$promo) {
        die("Promo tidak ditemukan.");
    }
}


/* =========================================
   TAMBAH / EDIT PROMO
   ========================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $judul = trim($_POST['judul'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $diskon = trim($_POST['diskon'] ?? '');

    $tanggal_mulai = $_POST['tanggal_mulai'] ?? '';
    $tanggal_selesai = $_POST['tanggal_selesai'] ?? '';

    $aktif = isset($_POST['aktif']) ? 1 : 0;


    if ($judul === '') {

        $message = "Judul promo wajib diisi.";

    } else {

        /* =========================================
           EDIT PROMO
           ========================================= */

        if ($id > 0) {

            $stmt = $conn->prepare("
                UPDATE promos
                SET
                    judul = ?,
                    deskripsi = ?,
                    diskon = ?,
                    tanggal_mulai = ?,
                    tanggal_selesai = ?,
                    aktif = ?
                WHERE id = ?
            ");

            $stmt->bind_param(
                "ssssssi",
                $judul,
                $deskripsi,
                $diskon,
                $tanggal_mulai,
                $tanggal_selesai,
                $aktif,
                $id
            );


        /* =========================================
           TAMBAH PROMO
           ========================================= */

        } else {

            $stmt = $conn->prepare("
                INSERT INTO promos
                (
                    judul,
                    deskripsi,
                    diskon,
                    tanggal_mulai,
                    tanggal_selesai,
                    aktif
                )
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "sssssi",
                $judul,
                $deskripsi,
                $diskon,
                $tanggal_mulai,
                $tanggal_selesai,
                $aktif
            );
        }


        /* =========================================
           EKSEKUSI
           ========================================= */

        if ($stmt->execute()) {

            header("Location: promos.php");
            exit;

        } else {

            $message = "Promo gagal disimpan: " . $stmt->error;
        }
    }
}


/* =========================================
   HAPUS PROMO
   ========================================= */

if (isset($_GET['delete'])) {

    $delete_id = (int)$_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM promos
        WHERE id = ?
    ");

    $stmt->bind_param("i", $delete_id);
    $stmt->execute();

    header("Location: promos.php");
    exit;
}


/* =========================================
   AMBIL SEMUA PROMO
   ========================================= */

$promos = $conn->query("
    SELECT *
    FROM promos
    ORDER BY id DESC
");

?>


<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Kelola Promo - Roti Rasa</title>

    <link
        rel="stylesheet"
        href="../assets/style.css"
    >

</head>


<body class="admin-bg">


<header class="admin-nav">

    <div class="container">

        <a
            class="logo"
            href="../index.php"
        >
            <span>Roti</span> Rasa
        </a>

        <a href="dashboard.php">
            ← Dashboard
        </a>

    </div>

</header>


<main class="container form-page wide-form">

    <div class="admin-panel">


        <!-- =====================================
             HEADER
             ===================================== -->

        <div class="panel-head">

            <div>

                <p class="eyebrow">
                    Promosi
                </p>

                <h1>
                    Kelola Promo
                </h1>

            </div>


            <a
                class="btn btn-dark"
                href="promos.php?add=1"
            >
                + Tambah Promo
            </a>

        </div>


        <!-- =====================================
             PESAN
             ===================================== -->

        <?php if ($message): ?>

            <div class="success">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <!-- =====================================
             FORM TAMBAH / EDIT
             ===================================== -->

        <?php if ($id > 0 || $add): ?>

            <div class="promo-form">

                <h2>
                    <?= $id > 0 ? "Edit Promo" : "Tambah Promo" ?>
                </h2>


                <form method="post">


                    <!-- JUDUL PROMO -->

                    <div class="promo-form-group">

                        <label for="judul">
                            Judul Promo
                        </label>

                        <input
                            type="text"
                            id="judul"
                            name="judul"
                            placeholder="Contoh: Promo Weekend"
                            value="<?= htmlspecialchars($promo['judul'] ?? '') ?>"
                            required
                        >

                    </div>


                    <!-- DESKRIPSI -->

                    <div class="promo-form-group">

                        <label for="deskripsi">
                            Deskripsi Promo
                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="4"
                            placeholder="Contoh: Dapatkan diskon spesial setiap akhir pekan."
                        ><?= htmlspecialchars($promo['deskripsi'] ?? '') ?></textarea>

                    </div>


                    <!-- DISKON -->

                    <div class="promo-form-group">

                        <label for="diskon">
                            Diskon / Penawaran
                        </label>

                        <input
                            type="text"
                            id="diskon"
                            name="diskon"
                            placeholder="Contoh: 20% OFF"
                            value="<?= htmlspecialchars($promo['diskon'] ?? '') ?>"
                        >

                    </div>


                    <!-- TANGGAL -->

                    <div class="promo-date-grid">

                        <div class="promo-form-group">

                            <label for="tanggal_mulai">
                                Tanggal Mulai
                            </label>

                            <input
                                type="date"
                                id="tanggal_mulai"
                                name="tanggal_mulai"
                                value="<?= htmlspecialchars($promo['tanggal_mulai'] ?? '') ?>"
                            >

                        </div>


                        <div class="promo-form-group">

                            <label for="tanggal_selesai">
                                Tanggal Selesai
                            </label>

                            <input
                                type="date"
                                id="tanggal_selesai"
                                name="tanggal_selesai"
                                value="<?= htmlspecialchars($promo['tanggal_selesai'] ?? '') ?>"
                            >

                        </div>

                    </div>


                    <!-- STATUS -->

                    <div class="promo-form-group">

                        <label class="promo-check">

                            <input
                                type="checkbox"
                                name="aktif"
                                value="1"
                                <?= (
                                    !isset($promo['aktif'])
                                    || $promo['aktif']
                                ) ? 'checked' : '' ?>
                            >

                            <span>
                                Tampilkan promo di website
                            </span>

                        </label>

                    </div>


                    <!-- BUTTON -->

                    <div class="promo-actions">

                        <button
                            type="submit"
                            class="btn btn-dark"
                        >
                            <?= $id > 0 ? "Simpan Perubahan" : "Simpan Promo" ?>
                        </button>


                        <a
                            href="promos.php"
                            class="btn btn-light"
                        >
                            Batal
                        </a>

                    </div>


                </form>

            </div>

        <?php endif; ?>


        <!-- =====================================
             DAFTAR PROMO
             ===================================== -->

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>

                        <th>Judul</th>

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

                                <!-- JUDUL -->

                                <td>

                                    <strong>
                                        <?= htmlspecialchars($p['judul']) ?>
                                    </strong>


                                    <?php if (!empty($p['deskripsi'])): ?>

                                        <br>

                                        <small>
                                            <?= htmlspecialchars($p['deskripsi']) ?>
                                        </small>

                                    <?php endif; ?>

                                </td>


                                <!-- DISKON -->

                                <td>
                                    <?= htmlspecialchars(
                                        $p['diskon'] ?: '-'
                                    ) ?>
                                </td>


                                <!-- PERIODE -->

                                <td>

                                    <?= htmlspecialchars(
                                        $p['tanggal_mulai'] ?: '-'
                                    ) ?>

                                    s/d

                                    <?= htmlspecialchars(
                                        $p['tanggal_selesai'] ?: '-'
                                    ) ?>

                                </td>


                                <!-- STATUS -->

                                <td>

                                    <?php if ($p['aktif']): ?>

                                        <span class="status active">
                                            Aktif
                                        </span>

                                    <?php else: ?>

                                        <span class="status">
                                            Tidak Aktif
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- AKSI -->

                                <td>

                                    <div class="admin-actions">

                                        <a
                                            href="promos.php?id=<?= $p['id'] ?>"
                                            class="action-link"
                                        >
                                            Edit
                                        </a>


                                        <a
                                            href="promos.php?delete=<?= $p['id'] ?>"
                                            class="action-link danger"
                                            onclick="return confirm('Yakin ingin menghapus promo ini?')"
                                        >
                                            Hapus
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>


                    <?php else: ?>

                        <tr>

                            <td
                                colspan="5"
                                style="text-align:center;"
                            >
                                Belum ada promo.
                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>


    </div>

</main>


</body>
</html>