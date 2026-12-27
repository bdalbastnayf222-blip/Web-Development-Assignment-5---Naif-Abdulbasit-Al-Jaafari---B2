<?php
require_once 'functions.php';
requireLogin();
$rows = $pdo->query('SELECT * FROM sales ORDER BY id DESC')->fetchAll();
$total = $pdo->query('SELECT COALESCE(SUM(total), 0) FROM sales')->fetchColumn();
$pageTitle = 'سجل المبيعات';
require 'header.php';
?>
<section class="panel">
    <div class="panel-heading"><h2>عمليات البيع المسجلة</h2><a class="btn outline" href="products.php">اختيار منتج للبيع</a></div>
    <div class="table-wrap"><table><thead><tr><th>رقم العملية</th><th>اسم المنتج</th><th>سعر الوحدة</th><th>الكمية</th><th>الإجمالي</th><th>التاريخ</th></tr></thead><tbody>
        <?php foreach ($rows as $sale): ?>
        <tr><td><?= e($sale['id']) ?></td><td><?= e($sale['product_name']) ?></td><td><?= e(money($sale['unit_price'])) ?></td><td><?= e($sale['quantity']) ?></td><td><?= e(money($sale['total'])) ?></td><td><?= e($sale['sold_at']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="6" class="empty">لم تسجل أي عملية بيع بعد.</td></tr><?php endif; ?>
    </tbody><tfoot><tr><th colspan="4">إجمالي المبيعات</th><th colspan="2"><?= e(money($total)) ?></th></tr></tfoot></table></div>
</section>
<?php require 'footer.php'; ?>
