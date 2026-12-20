<?php
declare(strict_types=1);

/** Shared interface for reference entities. Table/column names are code constants. */
abstract class Lookup
{
    protected const TABLE = '';
    protected const ORDER = 'id';

    public function __construct(protected PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM ' . static::TABLE . ' ORDER BY ' . static::ORDER)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM ' . static::TABLE . ' WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function exists(int $id): bool
    {
        return $this->find($id) !== null;
    }
}
