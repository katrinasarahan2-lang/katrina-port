<?php

declare(strict_types=1);

/**
 * Load environment variables from .env file.
 */
function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\n\r\0\x0B\"'");

        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

loadEnv(dirname(__DIR__) . '/.env');

function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

return [
    'app_name' => env('APP_NAME', 'Katrina Portfolio'),
    'app_url' => rtrim((string) env('APP_URL', 'http://localhost:8000'), '/'),
    'app_env' => env('APP_ENV', 'production'),
    'app_debug' => filter_var(env('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
    'session_lifetime' => (int) env('SESSION_LIFETIME', 7200),
    'upload_max_size' => (int) env('UPLOAD_MAX_SIZE', 5242880),
    'allowed_image_types' => array_map('trim', explode(',', (string) env('ALLOWED_IMAGE_TYPES', 'jpg,jpeg,png,gif,webp'))),
    'mail_from' => env('MAIL_FROM', 'noreply@example.com'),
    'mail_from_name' => env('MAIL_FROM_NAME', 'Katrina Portfolio'),
    'db' => [
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'name' => env('DB_NAME', 'katrinaport'),
        'user' => env('DB_USER', 'root'),
        'pass' => env('DB_PASS', ''),
        'charset' => 'utf8mb4',
    ],
];
