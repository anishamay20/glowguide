<aside class="sidebar">
    <div class="widget widget-subscribe">
        <h3>Join Our Glow Community ✨</h3>
        <p>Get the latest skincare & makeup tips right in your inbox.</p>
        <?php if (!empty($_SESSION['subscribed'])): ?>
            <p class="success">✓ You're in! Welcome to the community.</p>
            <?php unset($_SESSION['subscribed']); ?>
        <?php else: ?>
            <form action="<?= SITE_URL ?>/subscribe.php" method="POST">
                <input type="email" name="email" placeholder="you@example.com" required>
                <button type="submit">Subscribe</button>
            </form>
        <?php endif; ?>
        <?php if (!empty($_SESSION['subscribe_error'])): ?>
            <p class="error"><?= e($_SESSION['subscribe_error']) ?></p>
            <?php unset($_SESSION['subscribe_error']); ?>
        <?php endif; ?>
    </div>

    <div class="widget">
        <h3>Categories</h3>
        <ul class="category-list">
            <li><a href="<?= SITE_URL ?>/blog.php?category=Skincare">💧 Skincare</a></li>
            <li><a href="<?= SITE_URL ?>/blog.php?category=Makeup">💄 Makeup</a></li>
            <li><a href="<?= SITE_URL ?>/blog.php?category=Beauty+Tips">✨ Beauty Tips</a></li>
            <li><a href="<?= SITE_URL ?>/blog.php?category=Lifestyle">🌿 Lifestyle</a></li>
        </ul>
    </div>

    <div class="widget widget-trending">
        <h3>Popular Now</h3>
        <?php
        $popular = load_posts();
        usort($popular, fn($a, $b) => strtotime($b['date']) - strtotime($a['date']));
        foreach (array_slice($popular, 0, 3) as $p): ?>
            <a class="mini-post" href="<?= SITE_URL ?>/blog.php?slug=<?= e($p['slug']) ?>">
                <img src="<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                <span><?= e($p['title']) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</aside>