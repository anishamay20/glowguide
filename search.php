<?php
require_once __DIR__ . '/config.php';
$q = trim($_GET['q'] ?? '');
$page_title = $q ? "Search: $q" : 'Search';
include __DIR__ . '/includes/header.php';

$results = [];
if ($q) {
    $results = array_filter(load_posts(), function ($p) use ($q) {
        return stripos($p['title'], $q) !== false
            || stripos($p['excerpt'], $q) !== false
            || stripos($p['content'], $q) !== false
            || stripos($p['category'], $q) !== false;
    });
}
?>
<div class="page-hero">
    <div class="container">
        <h1>Search Results</h1>
        <p><?= $q ? 'Results for "' . e($q) . '"' : 'Enter a search term' ?></p>
    </div>
</div>

<div class="container blog-layout">
    <div class="blog-main">
        <form action="<?= SITE_URL ?>/search.php" method="GET" class="search-form">
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="Search beauty, skincare, makeup...">
            <button type="submit" class="btn btn-primary">Search</button>
        </form>

        <div class="posts-grid">
            <?php if ($q && !$results): ?>
                <p>No results found for "<?= e($q) ?>". Try another keyword.</p>
            <?php endif; ?>
            <?php foreach ($results as $post): ?>
                <article class="post-card">
                    <a href="<?= SITE_URL ?>/blog.php?slug=<?= e($post['slug']) ?>" class="post-img">
                        <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>">
                        <span class="category-tag"><?= e($post['category']) ?></span>
                    </a>
                    <div class="post-body">
                        <h3><a href="<?= SITE_URL ?>/blog.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a></h3>
                        <p><?= e($post['excerpt']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>