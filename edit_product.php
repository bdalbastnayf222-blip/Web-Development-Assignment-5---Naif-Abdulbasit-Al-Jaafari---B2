<?php
require_once 'functions.php';
requireLogin();
$id = (int)($_GET['id'] ?? 0);
$original = productById($pdo, $id);
$p = $original;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $p = array_merge($original, productInput($_POST));
    $errors = validateProduct($p);
    if (!$errors) {
        $image = null;
        try {
            $image = uploadImage($_FILES['image'] ?? null);
            $stmt = $pdo->prepare('UPDATE products SET name=?,category=?,price=?,quantity=?,description=?,image=? WHERE id=?');
            $stmt->execute([$p['name'],$p['category'],$p['price'],$p['quantity'],$p['description'],$image ?? $original['image'],$id]);
            if ($image) removeImage($original['image']);
            flash('تم تعديل المنتج بنجاح.');
            redirect('products.php');
        } catch (PDOException $ex) {
            removeImage($image);
            $errors[] = 'تعذر تعديل المنتج.';
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}
$pageTitle = 'تعديل المنتج';
$submitLabel = 'حفظ التعديلات';
require 'header.php';
?>
<section class="panel form-panel"><?php require 'product_form.php'; ?></section>
<?php require 'footer.php'; ?>
