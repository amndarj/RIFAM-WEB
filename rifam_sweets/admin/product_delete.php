<?php
require_once "../config/database.php"; require_once "../config/auth.php"; requireAdmin();
$id=(int)($_GET['id']??0);
if($id){$stmt=$conn->prepare("DELETE FROM products WHERE id=?");$stmt->bind_param("i",$id);$stmt->execute();}
header("Location: dashboard.php"); exit;
?>