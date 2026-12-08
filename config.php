<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site configuration
define('SITE_NAME', 'GlowGuide');
define('SITE_TAGLINE', 'Beauty, Skincare & Makeup Tips Blog');
define('SITE_URL', 'http://localhost/glowguide');
define('ADMIN_EMAIL', 'hello@glowguide.com');

// Data files
define('POSTS_FILE', __DIR__ . '/data/posts.json');
define('SUBSCRIBERS_FILE', __DIR__ . '/data/subscribers.json');

// Ensure data directory exists
if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}

// Initialize posts.json if empty
if (!file_exists(POSTS_FILE)) {
    $seed = [
        [
            "id" => 1,
            "slug" => "skincare-routine-for-glowing-skin",
            "title" => "The Ultimate Skincare Routine for Glowing Skin",
            "category" => "Skincare",
            "excerpt" => "Discover the simple, effective steps to achieve naturally radiant skin — no harsh chemicals, no complicated routines.",
            "content" => "A glowing skin starts with a consistent routine. Begin with a gentle cleanser morning and night. Follow with a hydrating toner, then a vitamin C serum in the morning or a retinol at night. Lock everything in with a moisturizer, and never skip SPF during the day. Consistency over perfection is the secret.",
            "image" => "https://images.unsplash.com/photo-1556228720-195a672e8a03?w=900&q=80",
            "author" => "Jelyn D. Bolohabo",
            "date" => "2026-11-28",
            "tags" => ["skincare", "glow", "routine", "beginner"]
        ],
        [
            "id" => 2,
            "slug" => "easy-everyday-makeup-for-beginners",
            "title" => "Easy Everyday Makeup for Beginners",
            "category" => "Makeup",
            "excerpt" => "Five minutes, five products — the beginner-friendly makeup routine that makes you look effortlessly put together.",
            "content" => "Start with a tinted moisturizer or BB cream. Add a swipe of cream blush on the apples of your cheeks. Fill in your brows lightly, apply mascara, and finish with a tinted lip balm. That's it — five products, five minutes, and you're glowing.",
            "image" => "https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?w=900&q=80",
            "author" => "Jelyn D. Bolohabo",
            "date" => "2026-11-25",
            "tags" => ["makeup", "beginners", "everyday", "easy"]
        ],
        [
            "id" => 3,
            "slug" => "best-makeup-tips-for-natural-look",
            "title" => "7 Best Makeup Tips for a Natural Look",
            "category" => "Beauty Tips",
            "excerpt" => "Learn how to enhance your natural features with these seven pro-approved makeup tips.",
            "content" => "1. Prep your skin well. 2. Choose the right foundation shade. 3. Use cream products for a skin-like finish. 4. Focus on one feature. 5. Blend, blend, blend. 6. Set with a light powder. 7. Finish with a hydrating mist.",
            "image" => "https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=900&q=80",
            "author" => "Jelyn D. Bolohabo",
            "date" => "2026-11-20",
            "tags" => ["makeup", "natural", "tips"]
        ],
        [
            "id" => 4,
            "slug" => "self-care-lifestyle-habits",
            "title" => "5 Lifestyle Habits That Transform Your Skin",
            "category" => "Lifestyle",
            "excerpt" => "Great skin isn't just about products — it's about the habits you build every day.",
            "content" => "Sleep 7–9 hours. Drink plenty of water. Eat antioxidant-rich foods. Manage stress. Move your body daily. Your skin reflects your lifestyle — treat it with care.",
            "image" => "https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=900&q=80",
            "author" => "Jelyn D. Bolohabo",
            "date" => "2026-11-15",
            "tags" => ["lifestyle", "selfcare", "habits"]
        ]
    ];
    file_put_contents(POSTS_FILE, json_encode($seed, JSON_PRETTY_PRINT));
}

if (!file_exists(SUBSCRIBERS_FILE)) {
    file_put_contents(SUBSCRIBERS_FILE, json_encode([]));
}

// Helper functions
function load_posts() {
    return json_decode(file_get_contents(POSTS_FILE), true) ?: [];
}

function save_posts($posts) {
    file_put_contents(POSTS_FILE, json_encode($posts, JSON_PRETTY_PRINT));
}

function load_subscribers() {
    return json_decode(file_get_contents(SUBSCRIBERS_FILE), true) ?: [];
}

function save_subscribers($subs) {
    file_put_contents(SUBSCRIBERS_FILE, json_encode($subs, JSON_PRETTY_PRINT));
}

function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    return trim($text, '-');
}

function e($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

function get_post_by_slug($slug) {
    foreach (load_posts() as $p) {
        if ($p['slug'] === $slug) return $p;
    }
    return null;
}