<?php
declare(strict_types=1);

final class Tag extends Lookup
{
    protected const TABLE = 'tags';
    protected const ORDER = 'name';

    public function withCounts(): array
    {
        return $this->pdo->query(
            'SELECT g.id, g.name, COUNT(tt.task_id) AS task_count
             FROM tags g LEFT JOIN task_tags tt ON tt.tag_id = g.id
             GROUP BY g.id, g.name ORDER BY g.name'
        )->fetchAll();
    }

    public function create(string $name): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO tags (name) VALUES (?)');
        $stmt->execute([$name]);
    }

    public function rename(int $id, string $name): void
    {
        $stmt = $this->pdo->prepare('UPDATE tags SET name = ? WHERE id = ?');
        $stmt->execute([$name, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM tags WHERE id = ?');
        $stmt->execute([$id]);
    }
}
