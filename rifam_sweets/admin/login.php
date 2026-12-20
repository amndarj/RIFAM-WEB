<?php
require_once "../config/database.php";
session_start();

if (!empty($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, username, password, nama FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $admin = $stmt->get_result()->fetch_assoc();

    if ($admin && password_verify($password, $admin["password"])) {
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["nama"];

        header("Location: dashboard.php");
        exit;
    }

    $error = "Username atau password salah.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Rifam Sweets</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/style.css?v=5">
</head>
<body class="admin-bg">
    <div class="admin-login-wrapper">
        <div class="admin-login-box">
    <a href="../index.php" class="admin-logo"><span>Rifam</span> Sweets</a>
    <h1>Login Admin</h1>
    
    <?php if ($error): ?>
        <div class="admin-alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="admin-form-group">
            <label for="username">Username</label>
            <input id="username" type="text" name="username" required autocomplete="username">
        </div>

        <div class="admin-form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
        </div>

        <button type="submit" class="admin-login-button">Masuk</button>
    </form>

    <a href="../index.php" class="admin-back-link">← Kembali ke website</a>
</div> 
    </div>
</body>
</html>