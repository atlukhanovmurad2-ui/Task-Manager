<?php
declare(strict_types=1);

final class Task
{
    private const JOINS = ' FROM tasks t
        JOIN categories c ON c.id = t.category_id
        JOIN priorities p ON p.id = t.priority_id
        JOIN statuses s ON s.id = t.status_id
        LEFT JOIN difficulties d ON d.id = t.difficulty_id
        LEFT JOIN periods pe ON pe.id = t.period_id';

    public function __construct(private PDO $pdo) {}

    private function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function all(TaskFilter $filter): array
    {
        [$where, $params] = $filter->where();
        $tasks = $this->query(
            'SELECT t.*, c.name AS category, p.name AS priority, p.rank_order,
             s.name AS status, s.code AS status_code, d.name AS difficulty, pe.name AS period'
            . self::JOINS . $where . ' ORDER BY ' . $filter->order(), $params
        )->fetchAll();
        // Fetch tags in batches rather than joining them into the task result.
        // One row per task, no N+1 queries or GROUP_CONCAT truncation.
        $byTask = [];
        foreach (array_chunk(array_column($tasks, 'id'), 500) as $ids) {
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $tags = $this->query(
                "SELECT tt.task_id, g.id, g.name FROM task_tags tt JOIN tags g ON g.id = tt.tag_id
                 WHERE tt.task_id IN ($placeholders) ORDER BY g.name", $ids
            )->fetchAll();
            foreach ($tags as $tag) {
                $byTask[$tag['task_id']][] = ['id' => $tag['id'], 'name' => $tag['name']];
            }
        }
        foreach ($tasks as &$task) {
            $task['tags'] = $byTask[$task['id']] ?? [];
        }
        unset($task);
        return $tasks;
    }

    public function find(int $id): ?array
    {
        $task = $this->query('SELECT * FROM tasks WHERE id = ?', [$id])->fetch();
        if (!$task) {
            return null;
        }
        $task['tag_ids'] = $this->query('SELECT tag_id FROM task_tags WHERE task_id = ?', [$id])->fetchAll(PDO::FETCH_COLUMN);
        return $task;
    }

    /** Save task and junction rows atomically. Validated input only. */
    public function save(array $values, ?int $id = null): int
    {
        $tags = $values['tag_ids'];
        unset($values['tag_ids']);
        $this->pdo->beginTransaction();
        try {
            if ($id === null) {
                $this->query(
                    'INSERT INTO tasks (title,description,category_id,priority_id,status_id,difficulty_id,period_id,due_date)
                     VALUES (:title,:description,:category_id,:priority_id,:status_id,:difficulty_id,:period_id,:due_date)',
                    $values
                );
                $id = (int) $this->pdo->lastInsertId();
            } else {
                $locked = $this->query('SELECT id FROM tasks WHERE id = ? FOR UPDATE', [$id])->fetchColumn();
                if ($locked === false) {
                    throw new RuntimeException('Task no longer exists.');
                }
                $this->query(
                    'UPDATE tasks SET title=:title, description=:description, category_id=:category_id,
                     priority_id=:priority_id, status_id=:status_id, difficulty_id=:difficulty_id,
                     period_id=:period_id, due_date=:due_date, updated_at=CURRENT_TIMESTAMP WHERE id=:id',
                    $values + ['id' => $id]
                );
                $this->query('DELETE FROM task_tags WHERE task_id = ?', [$id]);
            }
            $stmt = $this->pdo->prepare('INSERT INTO task_tags (task_id, tag_id) VALUES (?, ?)');
            foreach ($tags as $tag) {
                $stmt->execute([$id, $tag]);
            }
            $this->pdo->commit();
            return $id;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    public function updateStatus(int $id, int $status): void
    {
        $this->query('UPDATE tasks SET status_id = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?', [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM tasks WHERE id = ?', [$id]);
    }

    /** Same filter as the list: all values calculated in SQL, never in JS. */
    public function summary(TaskFilter $filter): array
    {
        [$where, $params] = $filter->where();
        $row = $this->query(
            "SELECT COUNT(*) AS total,
             COALESCE(SUM(s.code = 'pending'), 0) AS pending,
             COALESCE(SUM(s.code = 'in_progress'), 0) AS in_progress,
             COALESCE(SUM(s.code = 'completed'), 0) AS completed,
             COALESCE(SUM(s.code = 'cancelled'), 0) AS cancelled,
             COALESCE(SUM(s.code IN ('pending','in_progress') AND t.due_date < CURRENT_DATE), 0) AS overdue,
             COALESCE(SUM(s.code IN ('pending','in_progress') AND t.due_date BETWEEN CURRENT_DATE AND CURRENT_DATE + INTERVAL 7 DAY), 0) AS upcoming"
            . self::JOINS . $where, $params
        )->fetch();
        return array_map('intval', $row);
    }

    public function distribution(TaskFilter $filter, string $dimension): array
    {
        [$where, $params] = $filter->where();
        // Allowlist dimensions; never interpolate caller-supplied SQL.
        $columns = ['category' => 'c', 'priority' => 'p', 'status' => 's'];
        if (!isset($columns[$dimension])) {
            throw new InvalidArgumentException('Unknown report dimension.');
        }
        $alias = $columns[$dimension];
        return $this->query(
            "SELECT $alias.id, $alias.name, COUNT(t.id) AS total" . self::JOINS . $where
            . " GROUP BY $alias.id, $alias.name", $params
        )->fetchAll();
    }

    public function tagDistribution(TaskFilter $filter): array
    {
        [$where, $params] = $filter->where();
        return $this->query(
            'SELECT g.id, g.name, COUNT(DISTINCT t.id) AS total' . self::JOINS
            . ' JOIN task_tags tt ON tt.task_id = t.id JOIN tags g ON g.id = tt.tag_id'
            . $where . ' GROUP BY g.id, g.name ORDER BY g.name', $params
        )->fetchAll();
    }
}
