<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function str_input(array $data, string $key, string $default = ''): string
{
    return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : $default;
}

function id_input(mixed $value): ?int
{
    if (!is_string($value) && !is_int($value)) {
        return null;
    }
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
    return $id === false ? null : $id;
}

function valid_text(string $value, int $max): bool
{
    // Count Unicode code points, without requiring the optional mbstring extension.
    return preg_match('//u', $value) === 1 && preg_match_all('/./us', $value) <= $max;
}

function valid_date(string $value): bool
{
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return false;
    }
    [$y, $m, $d] = array_map('intval', explode('-', $value));
    return $y >= 1000 && checkdate($m, $d, $y);
}

function csrf_token(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): bool
{
    return is_string($_POST['csrf'] ?? null) && hash_equals(csrf_token(), $_POST['csrf']);
}

function url(array $params = []): string
{
    return 'index.php' . ($params ? '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986) : '');
}

function redirect(array $params = []): never
{
    header('Location: ' . url($params), true, 303);
    exit;
}

function flash(string $message, string $type = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function selected(mixed $current, mixed $expected): string
{
    return (string) $current === (string) $expected ? ' selected' : '';
}

function option_list(array $items, mixed $current): void
{
    foreach ($items as $item) {
        echo '<option value="' . e($item['id']) . '"' . selected($current, $item['id']) . '>' . e($item['name']) . '</option>';
    }
}

function csv_cell(mixed $value): string
{
    $value = (string) $value;
    return preg_match('/^[\s\x{FEFF}]*[=+@-]|^[\t\r\n]/u', $value) ? "'" . $value : $value;
}
