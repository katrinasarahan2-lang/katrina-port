<?php

declare(strict_types=1);

$config = require dirname(__DIR__) . '/config/config.php';
$GLOBALS['config'] = $config;

// Autoload classes from src/
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = $baseDir . $relative . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

require __DIR__ . '/helpers.php';

App\Session::start($config);
App\Database::init($config['db']);

return $config;
