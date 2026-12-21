<?php
declare(strict_types=1);

final class TaskFilter
{
    public const SORTS = [
        'newest' => 't.created_at DESC, t.id DESC',
        'oldest' => 't.created_at ASC, t.id ASC',
        'due' => 't.due_date IS NULL, t.due_date ASC, t.id ASC',
        'priority' => 'p.rank_order DESC, t.id DESC',
        'title' => 't.title ASC, t.id ASC',
    ];
    public const SORT_LABELS = [
        'newest' => 'Newest first', 'oldest' => 'Oldest first', 'due' => 'Due date',
        'priority' => 'Highest priority', 'title' => 'Title A–Z',
    ];
    public array $values = [];
    public array $errors = [];

    public function __construct(array $input, array $catalogs)
    {
        $q = str_input($input, 'q');
        if (valid_text($q, 150)) {
            $this->values['q'] = $q;
        } else {
            $this->errors[] = 'Search must contain at most 150 characters.';
        }
        foreach (['category','priority','status','tag'] as $key) {
            $raw = $input[$key] ?? '';
            if ($raw === '') {
                continue;
            }
            $id = id_input($raw);
            $ids = array_map('intval', array_column($catalogs[$key], 'id'));
            if ($id !== null && in_array($id, $ids, true)) {
                $this->values[$key] = $id;
            } else {
                $this->errors[] = 'Invalid ' . $key . ' filter.';
            }
        }
        foreach (['from','to'] as $key) {
            $raw = str_input($input, $key);
            if ($raw !== '') {
                if (valid_date($raw)) {
                    $this->values[$key] = $raw;
                } else {
                    $this->errors[] = 'Invalid due date.';
                }
            }
        }
        if (isset($this->values['from'], $this->values['to']) && $this->values['from'] > $this->values['to']) {
            $this->errors[] = 'The start due date must not be after the end date.';
            unset($this->values['from'], $this->values['to']);
        }
        $sort = str_input($input, 'sort', 'newest');
        $this->values['sort'] = isset(self::SORTS[$sort]) ? $sort : 'newest';
    }

    public function query(): array
    {
        return array_filter($this->values, static fn($v) => $v !== '');
    }

    public function where(): array
    {
        $conditions = [];
        $params = [];
        if (($q = $this->values['q'] ?? '') !== '') {
            $conditions[] = '(LOCATE(:q1, t.title) > 0 OR LOCATE(:q2, COALESCE(t.description, \'\')) > 0
                OR EXISTS (SELECT 1 FROM task_tags st JOIN tags sg ON sg.id = st.tag_id
                           WHERE st.task_id = t.id AND LOCATE(:q3, sg.name) > 0))';
            $params += ['q1' => $q, 'q2' => $q, 'q3' => $q];
        }
        foreach (['category','priority','status'] as $field) {
            if (isset($this->values[$field])) {
                $conditions[] = 't.' . $field . '_id = :' . $field;
                $params[$field] = $this->values[$field];
            }
        }
        if (isset($this->values['tag'])) {
            $conditions[] = 'EXISTS (SELECT 1 FROM task_tags ft WHERE ft.task_id = t.id AND ft.tag_id = :tag)';
            $params['tag'] = $this->values['tag'];
        }
        if (isset($this->values['from'])) {
            $conditions[] = 't.due_date >= :date_from';
            $params['date_from'] = $this->values['from'];
        }
        if (isset($this->values['to'])) {
            $conditions[] = 't.due_date <= :date_to';
            $params['date_to'] = $this->values['to'];
        }
        return [$conditions ? ' WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function order(): string
    {
        return self::SORTS[$this->values['sort']];
    }
}
