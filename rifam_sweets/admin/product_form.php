<?php
require_once "../config/database.php"; require_once "../config/auth.php"; requireAdmin();
$id = (int)($_GET['id'] ?? 0); $product=null;
if($id){ $stmt=$conn->prepare("SELECT * FROM products WHERE id=?"); $stmt->bind_param("i",$id); $stmt->execute(); $product=$stmt->get_result()->fetch_assoc(); if(!$product) die("Produk tidak ditemukan."); }
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $nama=trim($_POST['nama']); $category=(int)$_POST['category_id']; $deskripsi=trim($_POST['deskripsi']); $alergen=trim($_POST['alergen'] ?? '');
    $harga=(float)$_POST['harga']; $emoji=trim($_POST['emoji']) ?: "🍞"; $tersedia=isset($_POST['tersedia'])?1:0;
    if($id){$stmt=$conn->prepare("UPDATE products SET category_id=?,nama=?,deskripsi=?,alergen=?,harga=?,emoji=?,tersedia=? WHERE id=?");$stmt->bind_param("isssdsii",$category,$nama,$deskripsi,$alergen,$harga,$emoji,$tersedia,$id);}
    else{$stmt=$conn->prepare("INSERT INTO products(category_id,nama,deskripsi,alergen,harga,emoji,tersedia) VALUES(?,?,?,?,?,?,?)");$stmt->bind_param("isssdsi",$category,$nama,$deskripsi,$alergen,$harga,$emoji,$tersedia);}
    $stmt->execute(); header("Location: dashboard.php"); exit;
}
$categories=$conn->query("SELECT * FROM categories ORDER BY nama");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title><?= $id?'Edit':'Tambah' ?> Produk</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-bg"><header class="admin-nav"><div class="container"><a class="logo" href="../index.php"><span>Roti</span> Rasa</a><a href="dashboard.php">← Dashboard</a></div></header>
<main class="container form-page"><div class="admin-panel form-panel"><p class="eyebrow">Katalog</p><h1><?= $id?'Edit Produk':'Tambah Produk' ?></h1>
<form method="post" class="product-form"><label>Nama Produk<input name="nama" required value="<?= htmlspecialchars($product['nama']??'') ?>"></label>
<label>Kategori<select name="category_id" required><?php while($c=$categories->fetch_assoc()): ?><option value="<?= $c['id'] ?>" <?= (($product['category_id']??0)==$c['id'])?'selected':'' ?>><?= htmlspecialchars($c['nama']) ?></option><?php endwhile; ?></select></label>
<label>Alergen<input name="alergen" placeholder="Contoh: Mengandung gluten, susu, dan telur." value="<?= htmlspecialchars($product['alergen']??'') ?>"></label>
<label>Harga<input type="number" name="harga" min="0" required value="<?= htmlspecialchars($product['harga']??'') ?>"></label>
<label>Emoji Produk<input name="emoji" maxlength="20" value="<?= htmlspecialchars($product['emoji']??'🍞') ?>"></label>
<label>Deskripsi<textarea name="deskripsi" rows="5"><?= htmlspecialchars($product['deskripsi']??'') ?></textarea></label>
<label class="check"><input type="checkbox" name="tersedia" <?= (!isset($product)||$product['tersedia'])?'checked':'' ?>> Produk tersedia</label>
<div><button class="btn btn-dark" type="submit">Simpan Produk</button> <a class="btn btn-outline" href="dashboard.php">Batal</a></div></form></div></main></body></html>