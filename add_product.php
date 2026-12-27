<?php
require_once 'functions.php';
requireLogin();
$p = ['name'=>'','category'=>'','price'=>'','quantity'=>'','description'=>''];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $p = productInput($_POST);
    $errors = validateProduct($p);
    if (!$errors) {
        $image = null;
        try {
            $image = uploadImage($_FILES['image'] ?? null);
            $stmt = $pdo->prepare('INSERT INTO products (name,category,price,quantity,description,image) VALUES (?,?,?,?,?,?)');
            $stmt->execute([$p['name'],$p['category'],$p['price'],$p['quantity'],$p['description'],$image]);
            flash('تمت إضافة المنتج بنجاح.');
            redirect('products.php');
        } catch (PDOException $ex) {
            removeImage($image);
            $errors[] = 'تعذر حفظ المنتج في قاعدة البيانات.';
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
}
$pageTitle = 'إضافة منتج';
$submitLabel = 'حفظ المنتج';
require 'header.php';
?>
<section class="panel form-panel"><?php require 'product_form.php'; ?></section>
<?php require 'footer.php'; ?>
