<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Reaction
{
    public static function count(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM reactions')->fetchColumn();
    }

    public static function countsByProject(int $projectId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT reaction_type, COUNT(*) as count FROM reactions 
             WHERE project_id = ? GROUP BY reaction_type'
        );
        $stmt->execute([$projectId]);

        $counts = ['like' => 0, 'love' => 0, 'clap' => 0];
        while ($row = $stmt->fetch()) {
            $counts[$row['reaction_type']] = (int) $row['count'];
        }
        return $counts;
    }

    public static function hasReacted(int $projectId, string $type, string $ipHash): bool
    {
        $stmt = Database::get()->prepare(
            'SELECT id FROM reactions WHERE project_id = ? AND reaction_type = ? AND ip_hash = ?'
        );
        $stmt->execute([$projectId, $type, $ipHash]);
        return (bool) $stmt->fetch();
    }

    public static function add(int $projectId, string $type, string $ipHash): bool
    {
        if (!in_array($type, ['like', 'love', 'clap'], true)) {
            return false;
        }

        if (self::hasReacted($projectId, $type, $ipHash)) {
            return false;
        }

        $stmt = Database::get()->prepare(
            'INSERT INTO reactions (project_id, reaction_type, ip_hash) VALUES (?, ?, ?)'
        );
        return $stmt->execute([$projectId, $type, $ipHash]);
    }

    public static function remove(int $projectId, string $type, string $ipHash): bool
    {
        $stmt = Database::get()->prepare(
            'DELETE FROM reactions WHERE project_id = ? AND reaction_type = ? AND ip_hash = ?'
        );
        return $stmt->execute([$projectId, $type, $ipHash]);
    }

    public static function toggle(int $projectId, string $type, string $ipHash): array
    {
        if (self::hasReacted($projectId, $type, $ipHash)) {
            self::remove($projectId, $type, $ipHash);
            $action = 'removed';
        } else {
            self::add($projectId, $type, $ipHash);
            $action = 'added';
        }

        return [
            'action' => $action,
            'counts' => self::countsByProject($projectId),
        ];
    }
}
