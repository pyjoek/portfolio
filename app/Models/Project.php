<?php

class Project
{
    public static function all(): array
    {
        $pdo = Database::connect();
        $rows = $pdo->query(
            'SELECT * FROM projects ORDER BY sort_order ASC, id ASC'
        )->fetchAll();

        return array_map([self::class, 'normalize'], $rows);
    }

    public static function find(int $id): ?array
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? self::normalize($row) : null;
    }

    public static function create(array $data): int
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'INSERT INTO projects (title, category, year, description, tags, image_url, link, sort_order)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['category'] ?? '',
            $data['year'] ?? null,
            $data['description'] ?? '',
            is_array($data['tags'] ?? null) ? json_encode($data['tags']) : ($data['tags'] ?? '[]'),
            $data['image_url'] ?? null,
            $data['link'] ?? null,
            $data['sort_order'] ?? 0,
        ]);
        return (int) $pdo->lastInsertId();
    }

    public static function update(int $id, array $data): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare(
            'UPDATE projects SET
                title = ?, category = ?, year = ?, description = ?,
                tags = ?, image_url = ?, link = ?, sort_order = ?,
                updated_at = ' . (DB_DRIVER === 'sqlite' ? "datetime('now')" : 'CURRENT_TIMESTAMP') . '
             WHERE id = ?'
        );
        return $stmt->execute([
            $data['title'],
            $data['category'] ?? '',
            $data['year'] ?? null,
            $data['description'] ?? '',
            is_array($data['tags'] ?? null) ? json_encode($data['tags']) : ($data['tags'] ?? '[]'),
            $data['image_url'] ?? null,
            $data['link'] ?? null,
            $data['sort_order'] ?? 0,
            $id,
        ]);
    }

    public static function delete(int $id): bool
    {
        $pdo = Database::connect();
        $stmt = $pdo->prepare('DELETE FROM projects WHERE id = ?');
        return $stmt->execute([$id]);
    }

    private static function normalize(array $row): array
    {
        $tags = $row['tags'] ?? '[]';
        if (is_string($tags)) {
            $decoded = json_decode($tags, true);
            $row['tags'] = is_array($decoded) ? $decoded : [];
        }
        return $row;
    }
}
