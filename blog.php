<?php
require_once __DIR__ . '/config.php';

$slug = $_GET['slug'] ?? '';
$category = $_GET['category'] ?? '';
$posts = load_posts();
usort($posts, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));

// Single post view
if ($slug) {
    $post = get_post_by_slug($slug);
    if (!$post) {
        http_response_code(404);
        $page_title = 'Article Not Found';
        include __DIR__ . '/includes/header.php';
        echo '<div class="container section"><h1>Article not found.</h1><a href="'.SITE_URL.'/blog.php">← Back to blog</a></div>';
        include __DIR__ . '/includes/footer.php';
        exit;
    }
    $page_title = $post['title'];
    $meta_description = $post['excerpt'];
    include __DIR__ . '/includes/header.php';
    $related = array_filter(load_posts(), fn($p) => $p['category'] === $post['category'] && $p['id'] !== $post['id']);
    $related = array_slice($related, 0, 3);
    ?>
    <div class="container article-layout">
        <article class="article-main">
            <a href="<?= SITE_URL ?>/blog.php" class="back-link">← Back to Blog</a>
            <span class="category-tag inline"><?= e($post['category']) ?></span>
            <h1><?= e($post['title']) ?></h1>
            <p class="article-meta">By <?= e($post['author']) ?> • <?= date('F d, Y', strtotime($post['date'])) ?></p>
            <img class="article-hero" src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>">
            <div class="article-content">
                <?php foreach (explode("\n", $post['content']) as $para): if (trim($para)): ?>
                    <p><?= e(trim($para)) ?></p>
                <?php endif; endforeach; ?>
            </div>
            <div class="article-tags">
                <?php foreach ($post['tags'] as $tag): ?>
                    <span class="tag">#<?= e($tag) ?></span>
                <?php endforeach; ?>
            </div>
        </article>
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
    </div>

    <?php if ($related): ?>
    <section class="section related-section">
        <div class="container">
            <h2>Related Articles</h2>
            <div class="posts-grid">
                <?php foreach ($related as $r): ?>
                <article class="post-card">
                    <a href="<?= SITE_URL ?>/blog.php?slug=<?= e($r['slug']) ?>" class="post-img">
                        <img src="<?= e($r['image']) ?>" alt="<?= e($r['title']) ?>" loading="lazy">
                    </a>
                    <div class="post-body">
                        <h3><a href="<?= SITE_URL ?>/blog.php?slug=<?= e($r['slug']) ?>"><?= e($r['title']) ?></a></h3>
                        <p><?= e($r['excerpt']) ?></p>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Category listing view
$page_title = $category ? $category . ' Articles' : 'All Articles';
include __DIR__ . '/includes/header.php';
$filtered = $category ? array_values(array_filter($posts, fn($p) => $p['category'] === $category)) : $posts;
?>
<div class="page-hero">
    <div class="container">
        <h1><?= $category ? e($category) : 'Our Blog' ?></h1>
        <p><?= $category ? "Browse our latest $category articles." : 'All our latest tips, tutorials, and guides.' ?></p>
    </div>
</div>

<div class="container blog-layout">
    <div class="blog-main">
        <div class="posts-grid">
            <?php if (!$filtered): ?>
                <p>No articles in this category yet. <a href="<?= SITE_URL ?>/blog.php">View all →</a></p>
            <?php endif; ?>
            <?php foreach ($filtered as $post): ?>
                <article class="post-card">
                    <a href="<?= SITE_URL ?>/blog.php?slug=<?= e($post['slug']) ?>" class="post-img">
                        <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
                        <span class="category-tag"><?= e($post['category']) ?></span>
                    </a>
                    <div class="post-body">
                        <h3><a href="<?= SITE_URL ?>/blog.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['excerpt']) ?></p>
                        <div class="post-meta">
                            <span><?= date('M d, Y', strtotime($post['date'])) ?></span>
                            <a href="<?= SITE_URL ?>/blog.php?slug=<?= e($post['slug']) ?>">Read more →</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>