<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Setting
{
    public static function get(string $key, ?string $default = null): ?string
    {
        $stmt = Database::get()->prepare('SELECT setting_value FROM settings WHERE setting_key = ?');
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? $row['setting_value'] : $default;
    }

    public static function getAll(): array
    {
        $stmt = Database::get()->query('SELECT setting_key, setting_value FROM settings');
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public static function set(string $key, ?string $value): bool
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        return $stmt->execute([$key, $value]);
    }

    public static function setMany(array $settings): bool
    {
        $db = Database::get();
        $db->beginTransaction();

        try {
            foreach ($settings as $key => $value) {
                self::set($key, $value);
            }
            $db->commit();
            return true;
        } catch (\Exception $e) {
            $db->rollBack();
            return false;
        }
    }
}
