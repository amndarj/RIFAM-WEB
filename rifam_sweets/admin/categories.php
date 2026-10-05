<?php
require_once "../config/database.php"; require_once "../config/auth.php"; requireAdmin();
$message="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
 $nama=trim($_POST['nama']??'');
 if($nama){
    $stmt = $conn->prepare("INSERT IGNORE INTO categories(nama) VALUES(?)");
    $stmt->bind_param("s", $nama);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $message = "Kategori berhasil ditambahkan.";
    } else {
        $message = "Kategori tersebut sudah tersedia.";
    }
}
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $stmt=$conn->prepare("DELETE FROM categories WHERE id=?");$stmt->bind_param("i",$id);@$stmt->execute(); header("Location: categories.php");exit; }
$categories=$conn->query("SELECT c.*, COUNT(p.id) jumlah FROM categories c LEFT JOIN products p ON p.category_id=c.id GROUP BY c.id ORDER BY c.nama");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Kategori</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-bg"><header class="admin-nav"><div class="container"><a class="logo" href="../index.php"><span>Roti</span> Rasa</a><a href="dashboard.php">← Dashboard</a></div></header>
<main class="container form-page"><div class="admin-panel"><p class="eyebrow">Katalog</p><h1>Kelola Kategori</h1><?php if($message): ?><div class="success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post" class="inline-form"><input name="nama" placeholder="Nama kategori baru" required><button class="btn btn-dark">+ Tambah</button></form>
<div class="table-wrap"><table><thead><tr><th>Kategori</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead><tbody><?php while($c=$categories->fetch_assoc()): ?><tr><td><?= htmlspecialchars($c['nama']) ?></td><td><?= $c['jumlah'] ?></td><td><?php if($c['jumlah']==0): ?><a class="danger" onclick="return confirm('Hapus kategori?')" href="?delete=<?= $c['id'] ?>">Hapus</a><?php else: ?>—<?php endif; ?></td></tr><?php endwhile; ?></tbody></table></div></div></main></body></html>