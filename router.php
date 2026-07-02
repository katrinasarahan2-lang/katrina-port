<?php

declare(strict_types=1);

/**
 * Router script for PHP built-in development server.
 * Usage: php -S localhost:8000 router.php
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

// Serve static files directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    $ext = pathinfo($uri, PATHINFO_EXTENSION);
    $staticExtensions = ['css', 'js', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'ico', 'svg', 'woff', 'woff2'];

    if (in_array(strtolower($ext), $staticExtensions, true)) {
        return false;
    }
}

// Route install.php directly
if ($uri === '/install.php') {
    require __DIR__ . '/install.php';
    return true;
}

require __DIR__ . '/index.php';
