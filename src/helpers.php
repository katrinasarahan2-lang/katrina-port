<?php

declare(strict_types=1);

/**
 * Escape output for HTML context (XSS prevention).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Redirect to a URL and exit.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Get the base application URL.
 */
function baseUrl(): string
{
    global $config;
    return $config['app_url'] ?? '';
}

/**
 * Generate asset URL.
 */
function asset(string $path): string
{
    return baseUrl() . '/assets/' . ltrim($path, '/');
}

/**
 * Generate upload URL.
 */
function uploadUrl(string $filename): string
{
    return baseUrl() . '/assets/uploads/' . ltrim($filename, '/');
}

/**
 * Flash message helpers.
 */
function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $value;
}

/**
 * Old input helper for form repopulation.
 */
function old(string $key, string $default = ''): string
{
    return e($_SESSION['_old'][$key] ?? $default);
}

function setOld(array $data): void
{
    $_SESSION['_old'] = $data;
}

function clearOld(): void
{
    unset($_SESSION['_old']);
}

/**
 * Create URL-safe slug from string.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text) ?? '';
    $text = preg_replace('/[\s-]+/', '-', $text) ?? '';
    return trim($text, '-');
}

/**
 * Truncate text to a maximum length.
 */
function truncate(string $text, int $length = 150): string
{
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    return mb_substr($text, 0, $length) . '...';
}

/**
 * Parse JSON setting safely.
 */
function parseJsonSetting(?string $value, mixed $default = []): mixed
{
    if ($value === null || $value === '') {
        return $default;
    }

    $decoded = json_decode($value, true);
    return json_last_error() === JSON_ERROR_NONE ? $decoded : $default;
}

/**
 * Get client IP address.
 */
function clientIp(): string
{
    $keys = ['HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    foreach ($keys as $key) {
        if (!empty($_SERVER[$key])) {
            $ip = explode(',', (string) $_SERVER[$key])[0];
            return trim($ip);
        }
    }
    return '0.0.0.0';
}

/**
 * Hash IP for reaction tracking.
 */
function hashIp(string $ip): string
{
    return hash('sha256', $ip . (getenv('APP_KEY') ?: 'katrinaport_secret'));
}

/**
 * Render a view with layout.
 */
function view(string $template, array $data = [], ?string $layout = 'public'): void
{
    extract($data);
    $viewPath = dirname(__DIR__) . '/views/' . $template . '.php';
    $layoutPath = dirname(__DIR__) . '/views/layouts/' . $layout . '.php';

    if (!file_exists($viewPath)) {
        http_response_code(500);
        echo 'View not found: ' . e($template);
        return;
    }

    ob_start();
    require $viewPath;
    $content = ob_get_clean();

    if ($layout && file_exists($layoutPath)) {
        require $layoutPath;
    } else {
        echo $content;
    }
}

/**
 * JSON response helper.
 */
function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/**
 * Check if request is POST.
 */
function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Get query parameter.
 */
function query(string $key, mixed $default = null): mixed
{
    return $_GET[$key] ?? $default;
}

/**
 * Pagination helper.
 */
function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int) ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));

    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => ($currentPage - 1) * $perPage,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
    ];
}
