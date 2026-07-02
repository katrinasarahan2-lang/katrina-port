<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'Admin Login') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><?= e($title ?? 'Admin Login') ?></h1>
            </div>

            <?php if ($success = flash('success')): ?>
                <div class="alert alert-success" role="alert"><?= e($success) ?></div>
            <?php endif; ?>
            <?php if ($error = flash('error')): ?>
                <div class="alert alert-error" role="alert"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['reset_link'])): ?>
                <div class="alert alert-info" role="alert">
                    <strong>Reset Link (Demo):</strong><br>
                    <a href="<?= e($_SESSION['reset_link']) ?>"><?= e($_SESSION['reset_link']) ?></a>
                </div>
                <?php unset($_SESSION['reset_link']); ?>
            <?php endif; ?>

            <?= $content ?>

            <div class="auth-footer">
                <a href="<?= baseUrl() ?>/">← Back to Website</a>
            </div>
        </div>
    </div>
</body>
</html>
