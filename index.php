<?php
require_once __DIR__ . '/config.php';
$page_title = 'Home';
$meta_description = 'GlowGuide — curated, easy-to-understand beauty, skincare, and makeup tips for your self-care journey.';
include __DIR__ . '/includes/header.php';

$posts = load_posts();
usort($posts, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
$featured = array_slice($posts, 0, 6);
?>

<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <span class="hero-badge">✨ Your Self-Care Journey Starts Here</span>
        <h1>Glow Up, Girl.<br>GlowGuide Has Your Back.</h1>
        <p>Curated, easy-to-understand skincare routines, makeup techniques, and lifestyle tips — designed to bring out your best self.</p>
        <a href="<?= SITE_URL ?>/blog.php" class="btn btn-primary">Explore Our Blogs</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Featured Articles</h2>
            <a href="<?= SITE_URL ?>/blog.php" class="link-more">View all →</a>
        </div>
        <div class="posts-grid">
            <?php foreach ($featured as $post): ?>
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
</section>

<section class="section about-strip">
    <div class="container about-strip-inner">
        <div>
            <h2>About GlowGuide</h2>
            <p>GlowGuide is a blog dedicated to providing curated, easy-to-understand, and actionable advice on skincare, makeup, and lifestyle habits. We believe self-care should feel simple, aesthetic, and joyful — and we're here to guide you every step of the way.</p>
            <a href="<?= SITE_URL ?>/about.php" class="btn btn-outline">Meet the Team</a>
        </div>
        <div class="about-strip-img">
            <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?w=700&q=80" alt="GlowGuide team">
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>