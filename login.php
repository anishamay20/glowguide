<?php
require_once __DIR__ . '/../config.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Default credentials: admin / glowguide2026
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';
    if ($u === 'admin' && $p === 'glowguide2026') {
        $_SESSION['admin'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Invalid credentials.';
}
?>
<!DOCTYPE html>
<html><head><title>Admin Login — GlowGuide</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head><body>
<div style="max-width:400px;margin:80px auto;padding:32px;background:#fff;border-radius:16px;box-shadow:0 8px 24px rgba(236,72,153,.15)">
    <h2 style="margin-bottom:20px">Admin Login</h2>
    <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
    <form method="POST" class="contact-form">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button class="btn btn-primary" type="submit" style="padding:12px;background:#ec4899;color:#fff;border:none;border-radius:10px">Login</button>
    </form>
    <p style="margin-top:16px;font-size:.8rem;color:#7a6a76">Default: admin / glowguide2026</p>
</div>
</body></html>