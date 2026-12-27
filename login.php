<?php
require_once 'functions.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requirePost();
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        unset($_SESSION['csrf']);
        redirect('index.php');
    }
    $error = 'اسم المستخدم أو كلمة المرور غير صحيحة.';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>تسجيل الدخول</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-body">
    <main class="login-box">
        <div class="login-title"><h1>نظام إدارة المنتجات</h1><p>تسجيل الدخول إلى لوحة التحكم</p></div>
        <?php if ($error): ?><div class="notice error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <?php csrfField(); ?>
            <label for="username">اسم المستخدم</label><input id="username" name="username" required autocomplete="username">
            <label for="password">كلمة المرور</label><input id="password" name="password" type="password" required autocomplete="current-password">
            <button class="btn primary full" type="submit">دخول</button>
        </form>
        <p class="muted text-center">Web Development · Lab 5 · B2</p>
    </main>
</body>
</html>
