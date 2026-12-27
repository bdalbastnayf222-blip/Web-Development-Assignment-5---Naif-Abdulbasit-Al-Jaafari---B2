<?php
require_once 'functions.php';
requireLogin();
requirePost();
$id = (int)($_POST['id'] ?? 0);
$p = productById($pdo, $id);
try {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id=?');
    $stmt->execute([$id]);
    removeImage($p['image']);
    flash('تم حذف المنتج بنجاح.');
} catch (PDOException $ex) {
    flash('تعذر حذف المنتج.', 'error');
}
redirect('products.php');
