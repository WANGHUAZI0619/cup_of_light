<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require '../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$to = isset($_GET['to']) ? (int)$_GET['to'] : 0; // 0=下架, 1=上架

if ($id > 0 && ($to === 0 || $to === 1)) {
    $stmt = $mysqli->prepare("UPDATE products SET status = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("ii", $to, $id);
        $stmt->execute();
        $stmt->close();
    }
}

// 切完返回商品列表
header('Location: products.php');
exit;
