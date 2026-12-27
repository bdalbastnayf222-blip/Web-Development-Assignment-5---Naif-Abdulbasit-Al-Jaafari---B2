<?php
session_start();
require_once __DIR__ . '/config.php';

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}

function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function csrfToken(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfField(): void {
    echo '<input type="hidden" name="csrf" value="' . e(csrfToken()) . '">';
}

function requirePost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('طريقة الطلب غير مسموحة.');
    }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrfToken(), $_POST['csrf'])) {
        http_response_code(403);
        exit('انتهت صلاحية الطلب، أعد تحميل الصفحة.');
    }
}

function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function showFlash(): void {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="notice ' . e($f['type']) . '" role="status">' . e($f['message']) . '</div>';
    }
}

function productById(PDO $pdo, int $id): array {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    if (!$product) {
        http_response_code(404);
        exit('المنتج غير موجود.');
    }
    return $product;
}

function productInput(array $post): array {
    return [
        'name' => trim((string)($post['name'] ?? '')),
        'category' => trim((string)($post['category'] ?? '')),
        'price' => trim((string)($post['price'] ?? '')),
        'quantity' => trim((string)($post['quantity'] ?? '')),
        'description' => trim((string)($post['description'] ?? ''))
    ];
}

function validateProduct(array $p): array {
    $errors = [];
    if ($p['name'] === '' || mb_strlen($p['name']) > 120) $errors[] = 'أدخل اسم المنتج (حتى 120 حرفًا).';
    if ($p['category'] === '' || mb_strlen($p['category']) > 80) $errors[] = 'أدخل تصنيف المنتج (حتى 80 حرفًا).';
    if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $p['price'])) $errors[] = 'أدخل سعرًا صحيحًا غير سالب، بخانتين عشريتين على الأكثر.';
    if (filter_var($p['quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000000]]) === false) $errors[] = 'أدخل كمية صحيحة بين صفر ومليون.';
    if (mb_strlen($p['description']) > 3000) $errors[] = 'الوصف يجب ألا يتجاوز 3000 حرف.';
    return $errors;
}

function uploadImage(?array $file): ?string {
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) return null;
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('اختر صورة لا يزيد حجمها على 2 MB.');
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if (!isset($types[$mime]) || !getimagesize($file['tmp_name'])) {
        throw new RuntimeException('نوع الصورة غير مدعوم. اختر JPG أو PNG أو WebP.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $types[$mime];
    if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/uploads/' . $filename)) {
        throw new RuntimeException('تعذر حفظ الصورة.');
    }
    return $filename;
}

function removeImage(?string $filename): void {
    if ($filename && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $filename)) {
        $path = __DIR__ . '/uploads/' . $filename;
        if (is_file($path)) unlink($path);
    }
}

function money($value): string {
    return number_format((float)$value, 2) . ' ر.ي';
}

function productImage(array $p): void {
    if (!empty($p['image'])) {
        echo '<img class="product-image" src="uploads/' . e($p['image']) . '" alt="' . e($p['name']) . '">';
    } else {
        echo '<div class="product-image placeholder"><span>صورة المنتج</span></div>';
    }
}
