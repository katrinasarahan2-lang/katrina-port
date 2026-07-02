<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class PasswordReset
{
    public static function create(int $adminId): string
    {
        // Invalidate existing tokens
        $stmt = Database::get()->prepare('DELETE FROM password_resets WHERE admin_id = ?');
        $stmt->execute([$adminId]);

        $token = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', time() + 3600); // 1 hour

        $stmt = Database::get()->prepare(
            'INSERT INTO password_resets (admin_id, token, expires_at) VALUES (?, ?, ?)'
        );
        $stmt->execute([$adminId, $token, $expires]);

        return $token;
    }

    public static function findValidToken(string $token): ?array
    {
        $stmt = Database::get()->prepare(
            'SELECT pr.*, a.email, a.username FROM password_resets pr
             JOIN admins a ON pr.admin_id = a.id
             WHERE pr.token = ? AND pr.expires_at > NOW() LIMIT 1'
        );
        $stmt->execute([$token]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function deleteByToken(string $token): bool
    {
        $stmt = Database::get()->prepare('DELETE FROM password_resets WHERE token = ?');
        return $stmt->execute([$token]);
    }

    public static function cleanup(): void
    {
        Database::get()->exec('DELETE FROM password_resets WHERE expires_at < NOW()');
    }
}
