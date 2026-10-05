<?php
require_once "../config/database.php"; require_once "../config/auth.php"; requireAdmin();
$total = $conn->query("SELECT COUNT(*) n FROM products")->fetch_assoc()['n'];
$available = $conn->query("SELECT COUNT(*) n FROM products WHERE tersedia=1")->fetch_assoc()['n'];
$cats = $conn->query("SELECT COUNT(*) n FROM categories")->fetch_assoc()['n'];
$promoTotal = $conn->query("SELECT COUNT(*) n FROM promos")->fetch_assoc()['n'];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Dashboard Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-bg"><header class="admin-nav"><div class="container"><a class="logo" href="../index.php"><span>Roti</span> Rasa</a><div>Halo, <?= htmlspecialchars($_SESSION['admin_name']) ?> · <a href="logout.php">Logout</a></div></div></header>
<main class="container admin-main"><div class="admin-title"><div><p class="eyebrow">Administrator</p><h1>Dashboard</h1></div><div class="admin-actions"><a class="btn btn-outline" href="promos.php">Kelola Promo</a> <a class="btn btn-dark" href="product_form.php">+ Tambah Produk</a></div></div>
<div class="stats"><div><b><?= $total ?></b><span>Total Produk</span></div><div><b><?= $available ?></b><span>Produk Tersedia</span></div><div><b><?= $cats ?></b><span>Kategori</span></div><div><b><?= $promoTotal ?></b><span>Total Promo</span></div></div>
<div class="admin-panel"><div class="panel-head"><h2>Daftar Produk</h2><a href="categories.php">Kelola Kategori →</a></div>
<div class="table-wrap"><table><thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Alergen</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
<?php $rows=$conn->query("SELECT p.*, c.nama kategori FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC"); while($p=$rows->fetch_assoc()): ?>
<tr><td><?= htmlspecialchars($p['emoji']) ?> <?= htmlspecialchars($p['nama']) ?></td><td><?= htmlspecialchars($p['kategori']) ?></td><td>Rp <?= number_format($p['harga'],0,',','.') ?></td><td><?= htmlspecialchars($p['alergen'] ?: '—') ?></td><td><span class="<?= $p['tersedia']?'status-ok':'status-off' ?>"><?= $p['tersedia']?'Tersedia':'Tidak tersedia' ?></span></td><td><a href="product_form.php?id=<?= $p['id'] ?>">Edit</a> · <a class="danger" onclick="return confirm('Hapus produk ini?')" href="product_delete.php?id=<?= $p['id'] ?>">Hapus</a></td></tr>
<?php endwhile; ?></tbody></table></div></div></main></body></html>