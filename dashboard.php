<?php
require_once __DIR__ . '/../config.php';
if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Handle new post creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
    $posts = load_posts();
    $id = $posts ? max(array_column($posts, 'id')) + 1 : 1;
    $title = trim($_POST['title']);
    $posts[] = [
        'id' => $id,
        'slug' => slugify($title),
        'title' => $title,
        'category' => $_POST['category'],
        'excerpt' => trim($_POST['excerpt']),
        'content' => trim($_POST['content']),
        'image' => trim($_POST['image']) ?: 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?w=900&q=80',
        'author' => 'Jelyn D. Bolohabo',
        'date' => date('Y-m-d'),
        'tags' => array_map('trim', explode(',', $_POST['tags'] ?? ''))
    ];
    save_posts($posts);
    $msg = 'Post created!';
}

// Handle delete
if (isset($_GET['delete'])) {
    $posts = array_filter(load_posts(), fn($p) => $p['id'] != $_GET['delete']);
    save_posts(array_values($posts));
    header('Location: dashboard.php');
    exit;
}

$posts = load_posts();
$subs = load_subscribers();
$msgsFile = __DIR__ . '/../data/messages.json';
$msgs = file_exists($msgsFile) ? json_decode(file_get_contents($msgsFile), true) : [];
?>
<!DOCTYPE html>
<html><head><title>Dashboard — GlowGuide</title>
<link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head><body>
<div class="container" style="padding:40px 24px">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:32px">
        <h1>Admin Dashboard</h1>
        <div>
            <a class="btn btn-outline" href="<?= SITE_URL ?>/index.php">View Site</a>
            <a class="btn btn-primary" href="logout.php">Logout</a>
        </div>
    </div>

    <?php if (!empty($msg)): ?><p class="success"><?= e($msg) ?></p><?php endif; ?>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:40px">
        <div class="widget"><h3><?= count($posts) ?></h3><p>Total Articles</p></div>
        <div class="widget"><h3><?= count($subs) ?></h3><p>Subscribers</p></div>
        <div class="widget"><h3><?= count($msgs) ?></h3><p>Messages</p></div>
    </div>

    <h2 style="margin-bottom:16px">Add New Article</h2>
    <form method="POST" class="contact-form widget" style="max-width:700px">
        <input type="hidden" name="action" value="create">
        <input type="text" name="title" placeholder="Title" required>
        <select name="category" required style="padding:12px;border:1px solid #f4d8e4;border-radius:10px">
            <option>Skincare</option><option>Makeup</option><option>Beauty Tips</option><option>Lifestyle</option>
        </select>
        <input type="text" name="excerpt" placeholder="Short excerpt" required>
        <textarea name="content" rows="6" placeholder="Full content" required></textarea>
        <input type="text" name="image" placeholder="Image URL (optional)">
        <input type="text" name="tags" placeholder="Tags, comma separated">
        <button class="btn btn-primary" style="background:#ec4899;color:#fff">Create Post</button>
    </form>

    <h2 style="margin:40px 0 16px">All Articles</h2>
    <div class="widget">
        <table style="width:100%;border-collapse:collapse">
            <tr style="border-bottom:1px solid #f4d8e4;text-align:left">
                <th style="padding:10px">Title</th><th>Category</th><th>Date</th><th>Action</th>
            </tr>
            <?php foreach (array_reverse($posts) as $p): ?>
            <tr style="border-bottom:1px solid #f9e9f0">
                <td style="padding:10px"><?= e($p['title']) ?></td>
                <td><?= e($p['category']) ?></td>
                <td><?= e($p['date']) ?></td>
                <td><a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete this post?')" style="color:#e11d48">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <h2 style="margin:40px 0 16px">Subscribers</h2>
    <div class="widget">
        <?php if (!$subs): ?><p>No subscribers yet.</p><?php else: ?>
        <ul style="list-style:none">
            <?php foreach ($subs as $s): ?>
                <li style="padding:6px 0;border-bottom:1px solid #f9e9f0"><?= e($s['email']) ?> <small style="color:#7a6a76">— <?= e($s['date']) ?></small></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
    </div>

    <h2 style="margin:40px 0 16px">Messages</h2>
    <div class="widget">
        <?php if (!$msgs): ?><p>No messages yet.</p><?php else: ?>
        <?php foreach ($msgs as $m): ?>
            <div style="padding:12px 0;border-bottom:1px solid #f9e9f0">
                <strong><?= e($m['name']) ?></strong> &lt;<?= e($m['email']) ?>&gt;<br>
                <p style="margin-top:6px"><?= nl2br(e($m['message'])) ?></p>
                <small style="color:#7a6a76"><?= e($m['date']) ?></small>
            </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
</body></html>