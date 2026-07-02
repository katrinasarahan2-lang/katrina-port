<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin') ?> | Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="admin-body">
    <div class="admin-layout">
        <aside class="admin-sidebar" id="admin-sidebar">
            <div class="sidebar-header">
                <a href="<?= baseUrl() ?>/admin/dashboard" class="sidebar-logo">Admin Panel</a>
            </div>
            <nav class="sidebar-nav">
                <a href="<?= baseUrl() ?>/admin/dashboard" class="sidebar-link">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="<?= baseUrl() ?>/admin/projects" class="sidebar-link">
                    <span class="icon">📁</span> Projects
                </a>
                <a href="<?= baseUrl() ?>/admin/images" class="sidebar-link">
                    <span class="icon">🖼️</span> Images
                </a>
                <a href="<?= baseUrl() ?>/admin/content" class="sidebar-link">
                    <span class="icon">✏️</span> Content
                </a>
                <a href="<?= baseUrl() ?>/admin/comments" class="sidebar-link">
                    <span class="icon">💬</span> Comments
                </a>
                <a href="<?= baseUrl() ?>/admin/feedback" class="sidebar-link">
                    <span class="icon">📩</span> Feedback
                </a>
                <hr>
                <a href="<?= baseUrl() ?>/" class="sidebar-link" target="_blank">
                    <span class="icon">🌐</span> View Site
                </a>
                <form action="<?= baseUrl() ?>/admin/logout" method="POST" class="logout-form">
                    <?= \App\CSRF::field() ?>
                    <button type="submit" class="sidebar-link logout-btn">
                        <span class="icon">🚪</span> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Toggle sidebar">☰</button>
                <h1 class="page-title"><?= e($title ?? 'Admin') ?></h1>
                <span class="admin-user"><?= e(\App\Auth::user()['username'] ?? 'Admin') ?></span>
            </header>

            <div class="admin-content">
                <?php if ($success = flash('success')): ?>
                    <div class="alert alert-success" role="alert"><?= e($success) ?></div>
                <?php endif; ?>
                <?php if ($error = flash('error')): ?>
                    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>

    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
