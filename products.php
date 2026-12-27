<?php
require_once 'functions.php';
requireLogin();
$q = trim((string)($_GET['q'] ?? ''));
if ($q !== '') {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE name LIKE ? OR category LIKE ? ORDER BY id DESC');
    $stmt->execute(['%' . $q . '%', '%' . $q . '%']);
    $products = $stmt->fetchAll();
} else {
    $products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
}
$pageTitle = 'إدارة المنتجات';
require 'header.php';
?>
<section class="panel">
    <div class="panel-heading"><h2>المنتجات (<?= count($products) ?>)</h2><a class="btn primary" href="add_product.php">+ إضافة منتج</a></div>
    <form class="search" method="get"><input name="q" placeholder="ابحث عن اسم أو تصنيف المنتج" value="<?= e($q) ?>" aria-label="البحث"><button class="btn primary">بحث</button><?php if ($q !== ''): ?><a class="btn outline" href="products.php">الكل</a><?php endif; ?></form>
    <?php if (!$products): ?><p class="empty">لا توجد منتجات مطابقة.</p><?php endif; ?>
    <div class="product-grid">
        <?php foreach ($products as $p): ?>
            <article class="product-card">
                <?php productImage($p); ?>
                <div class="product-info">
                    <h3><?= e($p['name']) ?></h3>
                    <p>التصنيف: <?= e($p['category']) ?></p>
                    <strong><?= e(money($p['price'])) ?></strong>
                    <p>الكمية: <?= e($p['quantity']) ?></p>
                    <a href="details.php?id=<?= e($p['id']) ?>" class="btn outline full">عرض التفاصيل</a>
                    <div class="actions">
                        <a class="btn warning" href="edit_product.php?id=<?= e($p['id']) ?>">تعديل</a>
                        <form method="post" action="delete_product.php" onsubmit="return confirm('هل تريد حذف المنتج؟');">
                            <?php csrfField(); ?><input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button type="submit" class="btn danger">حذف</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require 'footer.php'; ?>
