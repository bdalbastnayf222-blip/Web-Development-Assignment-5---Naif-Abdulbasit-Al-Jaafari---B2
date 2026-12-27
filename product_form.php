<?php if ($errors): ?><div class="notice error"><ul><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" enctype="multipart/form-data" class="product-form">
    <?php csrfField(); ?>
    <div class="form-grid">
        <div><label for="name">اسم المنتج</label><input id="name" name="name" maxlength="120" value="<?= e($p['name']) ?>" required></div>
        <div><label for="category">تصنيف المنتج</label><input id="category" name="category" maxlength="80" value="<?= e($p['category']) ?>" required></div>
        <div><label for="price">سعر المنتج (ريال)</label><input id="price" name="price" type="number" min="0" max="9999999999.99" step="0.01" value="<?= e($p['price']) ?>" required></div>
        <div><label for="quantity">كمية المنتج</label><input id="quantity" name="quantity" type="number" min="0" max="1000000" step="1" value="<?= e($p['quantity']) ?>" required></div>
    </div>
    <label for="description">وصف المنتج</label>
    <textarea id="description" name="description" rows="5" maxlength="3000"><?= e($p['description']) ?></textarea>
    <label for="image">صورة المنتج (اختياري)</label>
    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    <p class="muted">JPG، PNG، WebP — الحد الأقصى 2 MB.</p>
    <?php if (!empty($p['image'])): ?><div class="current-photo"><?php productImage($p); ?></div><?php endif; ?>
    <div class="actions"><button type="submit" class="btn success"><?= e($submitLabel) ?></button><a class="btn outline" href="products.php">إلغاء</a></div>
</form>
