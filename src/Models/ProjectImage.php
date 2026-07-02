<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class ProjectImage
{
    public static function count(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM project_images')->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM project_images WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function byProject(int $projectId): array
    {
        $stmt = Database::get()->prepare(
            'SELECT * FROM project_images WHERE project_id = ? ORDER BY sort_order ASC, created_at ASC'
        );
        $stmt->execute([$projectId]);
        return $stmt->fetchAll();
    }

    public static function create(int $projectId, string $filename, string $altText = '', bool $isPrimary = false): int
    {
        if ($isPrimary) {
            self::clearPrimary($projectId);
        }

        $sortStmt = Database::get()->prepare(
            'SELECT COALESCE(MAX(sort_order), 0) + 1 FROM project_images WHERE project_id = ?'
        );
        $sortStmt->execute([$projectId]);
        $sortOrder = (int) $sortStmt->fetchColumn();

        $stmt = Database::get()->prepare(
            'INSERT INTO project_images (project_id, filename, alt_text, is_primary, sort_order)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$projectId, $filename, $altText, $isPrimary ? 1 : 0, $sortOrder]);
        return (int) Database::get()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        if (!empty($data['is_primary'])) {
            $image = self::findById($id);
            if ($image) {
                self::clearPrimary((int) $image['project_id']);
            }
        }

        $stmt = Database::get()->prepare(
            'UPDATE project_images SET alt_text = ?, is_primary = ?, sort_order = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['alt_text'] ?? '',
            !empty($data['is_primary']) ? 1 : 0,
            $data['sort_order'] ?? 0,
            $id,
        ]);
    }

    public static function replaceFilename(int $id, string $newFilename): bool
    {
        $stmt = Database::get()->prepare('UPDATE project_images SET filename = ? WHERE id = ?');
        return $stmt->execute([$newFilename, $id]);
    }

    public static function delete(int $id): bool
    {
        $image = self::findById($id);
        if (!$image) {
            return false;
        }

        self::deleteFile($image['filename']);
        $stmt = Database::get()->prepare('DELETE FROM project_images WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public static function deleteFile(string $filename): void
    {
        $path = dirname(__DIR__, 2) . '/assets/uploads/' . basename($filename);
        if (file_exists($path)) {
            unlink($path);
        }
    }

    private static function clearPrimary(int $projectId): void
    {
        $stmt = Database::get()->prepare(
            'UPDATE project_images SET is_primary = 0 WHERE project_id = ?'
        );
        $stmt->execute([$projectId]);
    }
}
