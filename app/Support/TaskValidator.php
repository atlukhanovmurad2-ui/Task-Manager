<?php
declare(strict_types=1);

final class TaskValidator
{
    public static function validate(array $data, array $catalogs): array
    {
        $values = [
            'title' => str_input($data, 'title'),
            'description' => str_input($data, 'description'),
            'due_date' => str_input($data, 'due_date'),
        ];
        $errors = [];
        foreach (['title','description','due_date'] as $field) {
            if (array_key_exists($field, $data) && !is_string($data[$field])) {
                $errors[] = 'Invalid ' . str_replace('_', ' ', $field) . ' input.';
            }
        }
        if ($values['title'] === '' || !valid_text($values['title'], 150)) {
            $errors[] = 'Title is required and must contain at most 150 characters.';
        }
        if (!valid_text($values['description'], 5000)) {
            $errors[] = 'Description must contain at most 5,000 characters.';
        }
        if ($values['due_date'] !== '' && !valid_date($values['due_date'])) {
            $errors[] = 'Enter a valid due date or leave it empty.';
        }
        foreach (['category','priority','status','difficulty','period'] as $key) {
            $field = $key . '_id';
            $raw = $data[$field] ?? '';
            $id = id_input($raw);
            $values[$field] = $id;
            $optional = in_array($key, ['difficulty','period'], true);
            if ($optional && $raw === '') {
                continue;
            }
            if ($id === null || !in_array($id, array_map('intval', array_column($catalogs[$key], 'id')), true)) {
                $errors[] = 'Choose a valid ' . $key . '.';
            }
        }
        $tagIds = [];
        $rawTags = $data['tag_ids'] ?? [];
        $validTags = array_map('intval', array_column($catalogs['tag'], 'id'));
        if (!is_array($rawTags)) {
            $errors[] = 'Invalid tag selection.';
        } else {
            foreach ($rawTags as $raw) {
                $id = id_input($raw);
                if ($id === null || !in_array($id, $validTags, true)) {
                    $errors[] = 'Invalid tag selection.';
                    break;
                }
                $tagIds[] = $id;
            }
        }
        $values['tag_ids'] = array_values(array_unique($tagIds));
        $values['description'] = $values['description'] === '' ? null : $values['description'];
        $values['due_date'] = $values['due_date'] === '' ? null : $values['due_date'];
        return [$values, $errors];
    }
}
