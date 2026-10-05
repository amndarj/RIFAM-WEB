<?php
require_once "config/database.php";
$categories = $conn->query("SELECT * FROM categories ORDER BY nama");
$products = $conn->query("SELECT p.*, c.nama AS kategori FROM products p JOIN categories c ON p.category_id=c.id ORDER BY p.id DESC");
$today = date('Y-m-d');
$promos = $conn->query("SELECT * FROM promos WHERE aktif=1 AND (tanggal_mulai IS NULL OR tanggal_mulai <= '$today') AND (tanggal_selesai IS NULL OR tanggal_selesai >= '$today') ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Roti Rasa — Toko Roti</title><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="header"><div class="container nav">
<a href="index.php" class="logo"><span>Roti</span> Rasa</a>
<nav><a href="#home">Beranda</a><a href="#katalog">Katalog</a><a href="#promo">Promo</a><a href="#tentang">Tentang Kami</a><a href="#kontak">Kontak</a></nav>
<a class="btn btn-dark small" href="#kontak">Hubungi Kami</a>
</div></header>

<section id="home" class="hero"><div class="container hero-grid">
<div><p class="eyebrow">Freshly baked every day</p><h1>Roti hangat,<br><em>rasa yang dekat.</em></h1>
<p class="hero-text">Temukan berbagai pilihan roti, pastry, cake, dan cookies yang dibuat dengan bahan berkualitas.</p>
<a href="#katalog" class="btn btn-dark">Lihat Katalog</a></div>
<div class="hero-art"><div class="circle">🍞<small>BAKED<br>with love</small></div><div class="float">🥐</div><div class="float f2">🍰</div></div>
</div></section>

<section id="katalog" class="section"><div class="container">
<div class="section-head"><div><p class="eyebrow">Our products</p><h2>Katalog Produk</h2></div><p>Pilih produk favoritmu, lalu hubungi kami untuk informasi pemesanan.</p></div>
<div class="tools"><input id="search" placeholder="Cari produk..."><div id="filters"><button class="filter active" data-cat="all">Semua</button>
<?php while($c=$categories->fetch_assoc()): ?><button class="filter" data-cat="<?= htmlspecialchars($c['nama']) ?>"><?= htmlspecialchars($c['nama']) ?></button><?php endwhile; ?>
</div></div>
<div class="grid" id="productGrid">
<?php while($p=$products->fetch_assoc()): ?>
<article class="product" data-category="<?= htmlspecialchars($p['kategori']) ?>" data-name="<?= htmlspecialchars(strtolower($p['nama'])) ?>">
<div class="product-img"><?= htmlspecialchars($p['emoji']) ?></div><div class="product-body">
<span class="tag"><?= htmlspecialchars($p['kategori']) ?></span><h3><?= htmlspecialchars($p['nama']) ?></h3>
<p><?= htmlspecialchars($p['deskripsi']) ?></p>
<?php if(!empty($p['alergen'])): ?><p class="allergen"><strong>Alergen:</strong> <?= htmlspecialchars($p['alergen']) ?></p><?php endif; ?>
<div class="product-bottom"><strong>Rp <?= number_format($p['harga'],0,',','.') ?></strong>
<?php if($p['tersedia']): ?><a target="_blank" href="https://wa.me/6281234567890?text=Halo%20Roti%20Rasa%2C%20saya%20tertarik%20dengan%20<?= urlencode($p['nama']) ?>">Hubungi →</a><?php else: ?><span class="sold">Tidak tersedia</span><?php endif; ?>
</div></div></article>
<?php endwhile; ?>
</div><p id="empty" class="empty" style="display:none">Produk tidak ditemukan.</p>
</div></section>

<section id="promo" class="section promo-section"><div class="container">
<div class="section-head"><div><p class="eyebrow">Special offers</p><h2>Promo</h2></div><p>Dapatkan penawaran menarik dari Roti Rasa selama periode promo berlangsung.</p></div>
<?php if($promos && $promos->num_rows > 0): ?>
<div class="promo-grid">
<?php while($promo=$promos->fetch_assoc()): ?>
<article class="promo-card">
<?php if(!empty($promo['diskon'])): ?><span class="promo-badge"><?= htmlspecialchars($promo['diskon']) ?></span><?php endif; ?>
<h3><?= htmlspecialchars($promo['judul']) ?></h3>
<p><?= htmlspecialchars($promo['deskripsi']) ?></p>
<?php if($promo['tanggal_mulai'] || $promo['tanggal_selesai']): ?>
<small>Periode:
<?= $promo['tanggal_mulai'] ? date('d/m/Y', strtotime($promo['tanggal_mulai'])) : '—' ?>
s.d.
<?= $promo['tanggal_selesai'] ? date('d/m/Y', strtotime($promo['tanggal_selesai'])) : '—' ?>
</small>
<?php endif; ?>
</article>
<?php endwhile; ?>
</div>
<?php else: ?><p class="empty">Belum ada promo yang sedang berlangsung.</p><?php endif; ?>
</div></section>

<section id="tentang" class="section about"><div class="container two">
<div class="about-box">🍞<span>Since 2020</span></div><div><p class="eyebrow">Tentang Kami</p><h2>Dibuat sederhana,<br><em>dibuat sepenuh hati.</em></h2>
<p>Roti Rasa adalah toko roti lokal yang menghadirkan roti dan pastry fresh dengan cita rasa rumahan.</p><p>Setiap produk dibuat dengan perhatian pada kualitas bahan dan rasa.</p></div>
</div></section>

<section id="kontak" class="section"><div class="container contact"><div><p class="eyebrow">Let's talk</p><h2>Tertarik dengan produk kami?</h2><p>Untuk pemesanan, ketersediaan, atau pertanyaan lainnya, silakan hubungi kami.</p></div>
<div class="contact-list"><a href="https://wa.me/6281234567890" target="_blank">☏ <span><small>WhatsApp</small>0812-3456-7890</span></a><a href="mailto:halo@rotirasa.com">✉ <span><small>Email</small>halo@rotirasa.com</span></a><div>⌖ <span><small>Alamat</small>Jl. Melati No. 10, Surabaya</span></div></div></div></section>
<footer><div class="container">© 2026 Roti Rasa · Freshly baked with love.</div></footer>
<script src="assets/script.js"></script>
</body></html>
