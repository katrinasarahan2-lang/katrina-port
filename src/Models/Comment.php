<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Comment
{
    public static function count(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM comments')->fetchColumn();
    }

    public static function byProject(int $projectId, bool $approvedOnly = true): array
    {
        $sql = 'SELECT * FROM comments WHERE project_id = ?';
        if ($approvedOnly) {
            $sql .= ' AND is_approved = 1';
        }
        $sql .= ' ORDER BY created_at DESC';

        $stmt = Database::get()->prepare($sql);
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public static function all(int $limit = 20, int $offset = 0, ?string $search = null): array
    {
        $sql = 'SELECT c.*, p.title as project_title FROM comments c 
                JOIN portfolio_projects p ON c.project_id = p.id WHERE 1=1';
        $params = [];

        if ($search) {
            $sql .= ' AND (c.name LIKE ? OR c.comment LIKE ? OR p.title LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY c.created_at DESC LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countAll(?string $search = null): int
    {
        $sql = 'SELECT COUNT(*) FROM comments c 
                JOIN portfolio_projects p ON c.project_id = p.id WHERE 1=1';
        $params = [];

        if ($search) {
            $sql .= ' AND (c.name LIKE ? OR c.comment LIKE ? OR p.title LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function create(int $projectId, string $name, ?string $email, string $comment): int
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO comments (project_id, name, email, comment) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$projectId, $name, $email, $comment]);
        return (int) Database::get()->lastInsertId();
    }

    public static function delete(int $id): bool
    {
        $stmt = Database::get()->prepare('DELETE FROM comments WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function toggleApproval(int $id): bool
    {
        $stmt = Database::get()->prepare(
            'UPDATE comments SET is_approved = NOT is_approved WHERE id = ?'
        );
        return $stmt->execute([$id]);
    }
}
