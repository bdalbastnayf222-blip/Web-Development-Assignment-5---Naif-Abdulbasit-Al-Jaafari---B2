<?php
require_once 'functions.php';
requireLogin();
requirePost();
$id = (int)($_POST['id'] ?? 0);
$qty = filter_var($_POST['quantity'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range'=>1,'max_range'=>1000000]]);
if ($qty === false) {
    flash('أدخل كمية بيع صحيحة.', 'error');
    redirect('details.php?id=' . $id);
}
try {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
    $stmt->execute([$id]);
    $p = $stmt->fetch();
    if (!$p || $qty > (int)$p['quantity']) {
        $pdo->rollBack();
        flash('المنتج غير موجود أو الكمية المطلوبة أكبر من المخزون.', 'error');
        redirect('products.php');
    }
    $stmt = $pdo->prepare('INSERT INTO sales (product_id,product_name,quantity,unit_price,total) VALUES (?,?,?,?,CAST(? AS DECIMAL(12,2))*?)');
    $stmt->execute([$id,$p['name'],$qty,$p['price'],$p['price'],$qty]);
    $stmt = $pdo->prepare('UPDATE products SET quantity=quantity-? WHERE id=?');
    $stmt->execute([$qty,$id]);
    $pdo->commit();
    flash('تم تسجيل عملية البيع وتحديث المخزون.');
    redirect('sales.php');
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    flash('تعذر تسجيل عملية البيع.', 'error');
    redirect('products.php');
}
