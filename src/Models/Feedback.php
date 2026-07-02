<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Feedback
{
    public static function count(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM feedback')->fetchColumn();
    }

    public static function unreadCount(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM feedback WHERE is_read = 0')->fetchColumn();
    }

    public static function all(int $limit = 20, int $offset = 0, ?string $search = null): array
    {
        $sql = 'SELECT * FROM feedback WHERE 1=1';
        $params = [];

        if ($search) {
            $sql .= ' AND (name LIKE ? OR email LIKE ? OR message LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY created_at DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countAll(?string $search = null): int
    {
        $sql = 'SELECT COUNT(*) FROM feedback WHERE 1=1';
        $params = [];

        if ($search) {
            $sql .= ' AND (name LIKE ? OR email LIKE ? OR message LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function create(string $name, string $email, string $message): int
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO feedback (name, email, message) VALUES (?, ?, ?)'
        );
        $stmt->execute([$name, $email, $message]);
        return (int) Database::get()->lastInsertId();
    }

    public static function markRead(int $id): bool
    {
        $stmt = Database::get()->prepare('UPDATE feedback SET is_read = 1 WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::get()->prepare('DELETE FROM feedback WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
