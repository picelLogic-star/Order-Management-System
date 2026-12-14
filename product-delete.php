<?php
require_once 'db.php';
require_once 'functions.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    setFlash('success', 'Product deleted.');
}
header("Location: products.php");
exit;
?>