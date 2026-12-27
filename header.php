<?php
$pageTitle = $pageTitle ?? 'إدارة المنتجات';
$active = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | تكليف تطوير الويب</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">لوحة التحكم</div>
        <nav aria-label="القائمة الرئيسية">
            <a class="<?= $active === 'index.php' ? 'active' : '' ?>" href="index.php">الرئيسية</a>
            <a class="<?= $active === 'add_product.php' ? 'active' : '' ?>" href="add_product.php">إضافة منتج</a>
            <a class="<?= in_array($active, ['products.php','edit_product.php','details.php'], true) ? 'active' : '' ?>" href="products.php">إدارة المنتجات</a>
            <a class="<?= $active === 'sales.php' ? 'active' : '' ?>" href="sales.php">سجل المبيعات</a>
        </nav>
        <form method="post" action="logout.php" class="logout-form">
            <?php csrfField(); ?>
            <button type="submit" class="logout">تسجيل الخروج</button>
        </form>
    </aside>
    <main>
        <header class="topbar">
            <div><h1><?= e($pageTitle) ?></h1><p>تكليف المحاضرة الخامسة — تطوير الويب</p></div>
            <span class="user"><?= e($_SESSION['username'] ?? '') ?></span>
        </header>
        <?php showFlash(); ?>
