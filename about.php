<?php
require_once __DIR__ . '/config.php';
$page_title = 'About & Contact';
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
    <div class="container">
        <h1>About GlowGuide</h1>
        <p>Beauty, Skincare & Makeup Tips — with a heart.</p>
    </div>
</div>

<section class="section">
    <div class="container about-grid">
        <div class="about-text">
            <h2>Our Story</h2>
            <p>GlowGuide was born from a simple belief: self-care should be <strong>simple, accessible, and joyful</strong>. We curate the best skincare routines, makeup techniques, and lifestyle habits so you don't have to wade through endless information.</p>
            <p>Every article is designed with beginners in mind — clear, aesthetic, and packed with actionable tips you can use right away.</p>

            <h2>Meet the Creator</h2>
            <div class="creator-card">
                <div class="creator-avatar">JB</div>
                <div>
                    <h4>Jelyn D. Bolohabo</h4>
                    <p>BSIT 4B • Founder & Editor of GlowGuide</p>
                    <p>Beauty enthusiast, skincare nerd, and lifestyle writer dedicated to helping you glow from the inside out.</p>
                </div>
            </div>
        </div>

        <div class="about-contact">
            <h2>Get in Touch</h2>
            <p>For collaborations, inquiries, or reader feedback — we'd love to hear from you!</p>
            <ul class="contact-info">
                <li>📧 <a href="mailto:<?= ADMIN_EMAIL ?>"><?= ADMIN_EMAIL ?></a></li>
                <li>📱 <a href="https://instagram.com" target="_blank">@glowguide</a></li>
                <li>💬 Response time: 24–48 hours</li>
            </ul>

            <form action="<?= SITE_URL ?>/contact.php" method="POST" class="contact-form">
                <input type="text" name="name" placeholder="Your Name" required>
                <input type="email" name="email" placeholder="Your Email" required>
                <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>