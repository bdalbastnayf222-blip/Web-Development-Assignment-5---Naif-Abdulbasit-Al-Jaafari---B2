<?php
require_once 'functions.php';
requireLogin();
$stats = $pdo->query('SELECT COUNT(*) AS products, COALESCE(SUM(quantity),0) AS stock FROM products')->fetch();
$sales = $pdo->query('SELECT COUNT(*) AS sales, COALESCE(SUM(total),0) AS revenue FROM sales')->fetch();
$recent = $pdo->query('SELECT * FROM products ORDER BY id DESC LIMIT 4')->fetchAll();
$pageTitle = 'لوحة التحكم';
require 'header.php';
?>
<section class="stats">
    <div class="stat"><span>عدد المنتجات</span><strong><?= e($stats['products']) ?></strong></div>
    <div class="stat"><span>الكمية بالمخزون</span><strong><?= e($stats['stock']) ?></strong></div>
    <div class="stat"><span>عمليات البيع</span><strong><?= e($sales['sales']) ?></strong></div>
    <div class="stat"><span>إجمالي المبيعات</span><strong><?= e(money($sales['revenue'])) ?></strong></div>
</section>
<section class="panel">
    <div class="panel-heading"><h2>المنتجات الأخيرة</h2><a class="btn primary" href="add_product.php">+ إضافة منتج</a></div>
    <?php if (!$recent): ?><p class="empty">لا توجد منتجات بعد.</p><?php endif; ?>
    <div class="product-grid">
        <?php foreach ($recent as $p): ?>
            <article class="product-card">
                <?php productImage($p); ?>
                <div class="product-info"><h3><?= e($p['name']) ?></h3><p><?= e($p['category']) ?></p><strong><?= e(money($p['price'])) ?></strong><p>الكمية: <?= e($p['quantity']) ?></p>
                <a class="btn outline full" href="details.php?id=<?= e($p['id']) ?>">التفاصيل</a></div>
            </article>
        <?php endforeach; ?>
    </div>
    <a class="text-link" href="products.php">عرض جميع المنتجات</a>
</section>
<?php require 'footer.php'; ?>
