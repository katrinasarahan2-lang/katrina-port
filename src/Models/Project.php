<?php

declare(strict_types=1);

namespace App\Models;

use App\Database;

class Project
{
    public static function count(): int
    {
        return (int) Database::get()->query('SELECT COUNT(*) FROM portfolio_projects')->fetchColumn();
    }

    public static function findById(int $id): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM portfolio_projects WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = Database::get()->prepare('SELECT * FROM portfolio_projects WHERE slug = ?');
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function all(int $limit = 0, int $offset = 0, ?string $category = null, ?string $search = null): array
    {
        $sql = 'SELECT p.*, 
                (SELECT filename FROM project_images WHERE project_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
                FROM portfolio_projects p WHERE 1=1';
        $params = [];

        if ($category) {
            $sql .= ' AND p.category = ?';
            $params[] = $category;
        }

        if ($search) {
            $sql .= ' AND (p.title LIKE ? OR p.description LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $sql .= ' ORDER BY p.sort_order ASC, p.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
        }

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function countFiltered(?string $category = null, ?string $search = null): int
    {
        $sql = 'SELECT COUNT(*) FROM portfolio_projects WHERE 1=1';
        $params = [];

        if ($category) {
            $sql .= ' AND category = ?';
            $params[] = $category;
        }

        if ($search) {
            $sql .= ' AND (title LIKE ? OR description LIKE ?)';
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        $stmt = Database::get()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public static function featured(int $limit = 6): array
    {
        $stmt = Database::get()->prepare(
            'SELECT p.*, 
             (SELECT filename FROM project_images WHERE project_id = p.id AND is_primary = 1 LIMIT 1) as primary_image
             FROM portfolio_projects p WHERE p.featured = 1 
             ORDER BY p.sort_order ASC LIMIT ' . (int) $limit
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function categories(): array
    {
        $stmt = Database::get()->query(
            'SELECT DISTINCT category FROM portfolio_projects ORDER BY category ASC'
        );
        return array_column($stmt->fetchAll(), 'category');
    }

    public static function create(array $data): int
    {
        $stmt = Database::get()->prepare(
            'INSERT INTO portfolio_projects (title, slug, description, category, featured, sort_order)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'] ?? '',
            $data['category'] ?? 'General',
            $data['featured'] ?? 0,
            $data['sort_order'] ?? 0,
        ]);
        return (int) Database::get()->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $stmt = Database::get()->prepare(
            'UPDATE portfolio_projects SET title = ?, slug = ?, description = ?, 
             category = ?, featured = ?, sort_order = ? WHERE id = ?'
        );
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'] ?? '',
            $data['category'] ?? 'General',
            $data['featured'] ?? 0,
            $data['sort_order'] ?? 0,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        // Delete associated image files
        $images = ProjectImage::byProject($id);
        foreach ($images as $image) {
            ProjectImage::deleteFile($image['filename']);
        }

        $stmt = Database::get()->prepare('DELETE FROM portfolio_projects WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
