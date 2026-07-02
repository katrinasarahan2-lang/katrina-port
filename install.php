<?php

declare(strict_types=1);

/**
 * Katrina Portfolio Installer
 * Run once:
 * php install.php
 */

function loadEnv(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);

        $_ENV[trim($key)] = trim($value, " \t\n\r\0\x0B\"'");
    }
}

function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? $default;
}

loadEnv(__DIR__ . '/.env');

$dbHost = env('DB_HOST', '127.0.0.1');
$dbPort = env('DB_PORT', '3306');
$dbName = env('DB_NAME', 'katrinaport');
$dbUser = env('DB_USER', 'root');
$dbPass = env('DB_PASS', '');

try {

    $pdo = new PDO(
        "mysql:host={$dbHost};port={$dbPort};charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]
    );

    echo "Connected to MySQL\n";

    $pdo->exec("
        CREATE DATABASE IF NOT EXISTS `$dbName`
        CHARACTER SET utf8mb4
        COLLATE utf8mb4_unicode_ci
    ");

    echo "Database ready.\n";

    $pdo->exec("USE `$dbName`");

    $schemaFile = __DIR__ . '/database/schema.sql';

    if (!file_exists($schemaFile)) {
        throw new Exception("schema.sql not found.");
    }

    $schema = file_get_contents($schemaFile);

    if ($schema === false) {
        throw new Exception("Unable to read schema.sql");
    }

    // Remove CREATE DATABASE and USE statements if present
    $schema = preg_replace('/CREATE DATABASE.*?;/si', '', $schema);
    $schema = preg_replace('/USE\s+`?.*?`?;/si', '', $schema);

    // Remove SQL comments
    $schema = preg_replace('/--.*(\r\n|\r|\n)/', '', $schema);

    // Split into statements
    $queries = preg_split('/;[\r\n]+/', $schema);

    foreach ($queries as $query) {

        $query = trim($query);

        if ($query === '') {
            continue;
        }

        $pdo->exec($query);
    }

    echo "Schema imported successfully.\n";

    $password = password_hash(
        env('ADMIN_PASSWORD', 'Admin@123456'),
        PASSWORD_DEFAULT
    );

    $username = env('ADMIN_USERNAME', 'admin');
    $email = env('ADMIN_EMAIL', 'admin@example.com');

    $stmt = $pdo->prepare("
        UPDATE admins
        SET
            username = ?,
            email = ?,
            password_hash = ?
        WHERE id = 1
    ");

    $stmt->execute([
        $username,
        $email,
        $password
    ]);

    echo "Admin account updated.\n";

    $uploadDir = __DIR__ . '/assets/uploads';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    echo "\n";
    echo "=====================================\n";
    echo "Installation completed successfully.\n";
    echo "=====================================\n";
    echo "Website: http://localhost:8000\n";
    echo "Admin:   http://localhost:8000/admin/login\n";
    echo "Username: {$username}\n";
    echo "Password: " . env('ADMIN_PASSWORD', 'Admin@123456') . "\n";

} catch (Throwable $e) {

    echo "\nINSTALLATION FAILED\n";
    echo "-------------------\n";
    echo $e->getMessage() . "\n";

    exit(1);
}