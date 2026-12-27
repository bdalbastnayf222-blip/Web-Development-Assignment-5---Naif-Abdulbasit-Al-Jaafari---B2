<?php
require_once 'functions.php';
requireLogin();
$p = productById($pdo, (int)($_GET['id'] ?? 0));
$pageTitle = 'تفاصيل المنتج';
require 'header.php';
?>
<section class="panel details">
    <?php productImage($p); ?>
    <div class="detail-info"><h2><?= e($p['name']) ?></h2>
        <dl><dt>التصنيف</dt><dd><?= e($p['category']) ?></dd><dt>السعر</dt><dd><?= e(money($p['price'])) ?></dd><dt>الكمية المتوفرة</dt><dd><?= e($p['quantity']) ?></dd><dt>وصف المنتج</dt><dd class="description"><?= e($p['description'] ?: 'لا يوجد وصف.') ?></dd></dl>
        <div class="actions"><a class="btn warning" href="edit_product.php?id=<?= e($p['id']) ?>">تعديل</a><a class="btn outline" href="products.php">رجوع</a></div>
        <hr>
        <h3>تسجيل عملية بيع</h3>
        <?php if ($p['quantity'] > 0): ?>
        <form method="post" action="record_sale.php" class="sale-form">
            <?php csrfField(); ?><input type="hidden" name="id" value="<?= e($p['id']) ?>">
            <label for="sale_qty">الكمية المباعة</label><input id="sale_qty" name="quantity" type="number" min="1" max="<?= e($p['quantity']) ?>" value="1" required>
            <button type="submit" class="btn success">تسجيل البيع</button>
        </form>
        <?php else: ?><p class="notice error">المنتج غير متوفر بالمخزون.</p><?php endif; ?>
    </div>
</section>
<?php require 'footer.php'; ?>
