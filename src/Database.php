<?php

declare(strict_types=1);

namespace App;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function init(array $config): void
    {
        if (self::$instance !== null) {
            return;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        try {
            self::$instance = new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $e) {
            if (($_ENV['APP_DEBUG'] ?? false) === 'true' || ($_ENV['APP_DEBUG'] ?? false) === true) {
                throw $e;
            }
            http_response_code(503);
            exit('Database connection failed. Please check your configuration.');
        }
    }

    public static function get(): PDO
    {
        if (self::$instance === null) {
            throw new \RuntimeException('Database not initialized.');
        }
        return self::$instance;
    }
}
