<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    $file = __DIR__ . '/data/messages.json';
    $msgs = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $msgs[] = [
        'name' => $name,
        'email' => $email,
        'message' => $message,
        'date' => date('Y-m-d H:i:s')
    ];
    file_put_contents($file, json_encode($msgs, JSON_PRETTY_PRINT));

    $_SESSION['contact_sent'] = true;
    header('Location: ' . SITE_URL . '/about.php');
    exit;
}

header('Location: ' . SITE_URL . '/about.php');
exit;