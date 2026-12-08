</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div>
            <h4 class="logo-footer">Glow<span>Guide</span></h4>
            <p>Your daily source for beauty, skincare, and makeup tips. Curated, easy-to-understand, and aesthetic-driven.</p>
        </div>
        <div>
            <h5>Categories</h5>
            <ul>
                <li><a href="<?= SITE_URL ?>/blog.php?category=Skincare">Skincare</a></li>
                <li><a href="<?= SITE_URL ?>/blog.php?category=Makeup">Makeup</a></li>
                <li><a href="<?= SITE_URL ?>/blog.php?category=Beauty+Tips">Beauty Tips</a></li>
                <li><a href="<?= SITE_URL ?>/blog.php?category=Lifestyle">Lifestyle</a></li>
            </ul>
        </div>
        <div>
            <h5>Quick Links</h5>
            <ul>
                <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                <li><a href="<?= SITE_URL ?>/about.php">About & Contact</a></li>
                <li><a href="<?= SITE_URL ?>/blog.php">All Articles</a></li>
            </ul>
        </div>
        <div>
            <h5>Join Our Glow Community</h5>
            <p>Get weekly tips delivered to your inbox.</p>
            <?php if (!empty($_SESSION['subscribed'])): ?>
                <p class="success">✓ Thanks for subscribing!</p>
                <?php unset($_SESSION['subscribed']); ?>
            <?php else: ?>
                <form action="<?= SITE_URL ?>/subscribe.php" method="POST" class="footer-subscribe">
                    <input type="email" name="email" placeholder="Your email" required>
                    <button type="submit">Subscribe</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© <?= date('Y') ?> GlowGuide — Made with 💗 by Jelyn D. Bolohabo | BSIT 4B</p>
    </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>