<?php
require_once __DIR__ . '/../config.php';
$page_title = $page_title ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($page_title) ?> | <?= SITE_NAME ?></title>
    <meta name="description" content="<?= e($meta_description ?? 'GlowGuide — your daily source for beauty, skincare & makeup tips. Easy, actionable, and aesthetic-driven.') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= SITE_URL ?>/index.php" class="logo">Glow<span>Guide</span></a>
        <nav class="main-nav">
            <a href="<?= SITE_URL ?>/index.php">Home</a>
            <a href="<?= SITE_URL ?>/blog.php">Blog</a>
            <a href="<?= SITE_URL ?>/blog.php?category=Skincare">Skincare</a>
            <a href="<?= SITE_URL ?>/blog.php?category=Makeup">Makeup</a>
            <a href="<?= SITE_URL ?>/blog.php?category=Beauty+Tips">Beauty Tips</a>
            <a href="<?= SITE_URL ?>/blog.php?category=Lifestyle">Lifestyle</a>
            <a href="<?= SITE_URL ?>/about.php">About</a>
        </nav>
        <form class="header-search" action="<?= SITE_URL ?>/search.php" method="GET">
            <input type="text" name="q" placeholder="Search articles..." aria-label="Search">
            <button type="submit">🔍</button>
        </form>
    </div>
</header>
<main>