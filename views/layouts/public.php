<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= e($settings['hero_description'] ?? 'Creative Portfolio') ?>">
    <title><?= e($title ?? 'Portfolio') ?> | <?= e($settings['hero_title'] ?? 'Katrina Portfolio') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
</head>
<body>
    <?php
    if (!isset($settings)) {
        $settings = \App\Models\Setting::getAll();
    }
    ?>
    <header class="site-header" id="site-header">
        <nav class="navbar container">
            <a href="<?= baseUrl() ?>/" class="logo">
                <span class="logo-text"><?= e($settings['hero_title'] ?? 'Katrina') ?></span>
            </a>
            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-menu" id="nav-menu">
                <li><a href="<?= baseUrl() ?>/" class="nav-link">Home</a></li>
                <li><a href="<?= baseUrl() ?>/about" class="nav-link">About</a></li>
                <li><a href="<?= baseUrl() ?>/portfolio" class="nav-link">Portfolio</a></li>
                <li><a href="<?= baseUrl() ?>/contact" class="nav-link">Contact</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <?php if ($success = flash('success')): ?>
            <div class="alert alert-success container" role="alert"><?= e($success) ?></div>
        <?php endif; ?>
        <?php if ($error = flash('error')): ?>
            <div class="alert alert-error container" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-brand">
                <h3><?= e($settings['hero_title'] ?? 'Katrina Portfolio') ?></h3>
                <p><?= e($settings['footer_tagline'] ?? '') ?></p>
            </div>
            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?= baseUrl() ?>/">Home</a></li>
                    <li><a href="<?= baseUrl() ?>/about">About</a></li>
                    <li><a href="<?= baseUrl() ?>/portfolio">Portfolio</a></li>
                    <li><a href="<?= baseUrl() ?>/contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h4>Connect</h4>
                <div class="social-links">
                    <?php if (!empty($settings['social_facebook'])): ?>
                        <a href="<?= e($settings['social_facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook">FB</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_twitter'])): ?>
                        <a href="<?= e($settings['social_twitter']) ?>" target="_blank" rel="noopener" aria-label="Twitter">X</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_linkedin'])): ?>
                        <a href="<?= e($settings['social_linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn">IN</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_instagram'])): ?>
                        <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram">IG</a>
                    <?php endif; ?>
                    <?php if (!empty($settings['social_github'])): ?>
                        <a href="<?= e($settings['social_github']) ?>" target="_blank" rel="noopener" aria-label="GitHub">GH</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="footer-bottom container">
            <p><?= e($settings['footer_text'] ?? '© 2026 Katrina Portfolio') ?></p>
        </div>
    </footer>

    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
