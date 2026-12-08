<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $redirect = $_SERVER['HTTP_REFERER'] ?? SITE_URL . '/index.php';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['subscribe_error'] = 'Please enter a valid email address.';
        header('Location: ' . $redirect);
        exit;
    }

    $subs = load_subscribers();
    foreach ($subs as $s) {
        if ($s['email'] === $email) {
            $_SESSION['subscribed'] = true;
            header('Location: ' . $redirect);
            exit;
        }
    }

    $subs[] = ['email' => $email, 'date' => date('Y-m-d H:i:s')];
    save_subscribers($subs);
    $_SESSION['subscribed'] = true;
    header('Location: ' . $redirect);
    exit;
}

header('Location: ' . SITE_URL . '/index.php');
exit;