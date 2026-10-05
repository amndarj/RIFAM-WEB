<?php
require_once "../config/database.php";
session_start();
if (!empty($_SESSION['admin_id'])) { header("Location: dashboard.php"); exit; }
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? "");
    $password = $_POST['password'] ?? "";
    $stmt = $conn->prepare("SELECT id, username, password, nama FROM admins WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username); $stmt->execute();
    $admin = $stmt->get_result()->fetch_assoc();
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['nama'];
        header("Location: dashboard.php"); exit;
    }
    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>Login Admin</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="admin-bg"><div class="login-box"><a href="../index.php" class="logo"><span>Roti</span> Rasa</a><h1>Login Admin</h1><p>Kelola katalog toko roti.</p>
<?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="post"><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn btn-dark full">Masuk</button></form>
<p class="hint">Demo: username <b>admin</b> · password <b>admin123</b></p><a href="../index.php" class="back">← Kembali ke website</a></div></body></html>