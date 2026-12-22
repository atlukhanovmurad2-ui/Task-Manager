<?php
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

ini_set('display_errors', '0');
session_start([
    'use_strict_mode' => 1,
    'use_only_cookies' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
header("Content-Security-Policy: default-src 'self'; script-src 'self' https://cdn.jsdelivr.net; style-src 'self'; img-src 'self' data:; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");

$page = str_input($_GET, 'page', 'dashboard');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$errors = [];
$viewDir = dirname(__DIR__) . '/app/Views';

function render(string $view, array $data = []): never
{
    $directory = dirname(__DIR__) . '/app/Views';
    extract($data, EXTR_SKIP);
    $flash = take_flash();
    require $directory . '/header.php';
    require $directory . '/' . $view . '.php';
    require $directory . '/footer.php';
    exit;
}

function fail_page(int $code, string $message): never
{
    http_response_code($code);
    render('error', ['title' => $code === 404 ? 'Not found' : 'Request error', 'page' => '', 'message' => $message]);
}

if (!in_array($method, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    fail_page(405, 'This request method is not supported.');
}
if ($method === 'POST' && !check_csrf()) {
    fail_page(403, 'Your form has expired or is invalid. Return to the dashboard and try again.');
}

try {
    $pdo = Database::connect();
    $tasks = new Task($pdo);
    $statusModel = new Status($pdo);
    $tagModel = new Tag($pdo);
    $catalogs = [
        'category' => (new Category($pdo))->all(),
        'priority' => (new Priority($pdo))->all(),
        'status' => $statusModel->all(),
        'difficulty' => (new Difficulty($pdo))->all(),
        'period' => (new Period($pdo))->all(),
        'tag' => $tagModel->all(),
    ];
    $filter = new TaskFilter($_GET, $catalogs);
    $id = id_input($_GET['id'] ?? null);
    $titles = [
        'dashboard' => 'Task dashboard', 'new' => 'New task', 'edit' => 'Edit task',
        'delete' => 'Delete task', 'reports' => 'Reports', 'tags' => 'Tags',
        'tag_edit' => 'Rename tag', 'tag_delete' => 'Delete tag',
    ];

    if ($method === 'POST') {
        $action = str_input($_POST, 'action');
        if ($action === 'update_status' && $page === 'dashboard') {
            $taskId = id_input($_POST['task_id'] ?? null);
            $statusId = id_input($_POST['status_id'] ?? null);
            if ($taskId === null || !$tasks->find($taskId)) {
                fail_page(404, 'This task no longer exists.');
            }
            if ($statusId === null || !$statusModel->exists($statusId)) {
                flash('Choose a valid task status.', 'error');
            } else {
                $tasks->updateStatus($taskId, $statusId);
                flash('Task status updated.');
            }
            redirect($filter->query());
        }
        if ($action === 'save_task' && in_array($page, ['new','edit'], true)) {
            if ($page === 'edit' && ($id === null || !$tasks->find($id))) {
                fail_page(404, 'This task no longer exists.');
            }
            [$task, $errors] = TaskValidator::validate($_POST, $catalogs);
            if (!$errors) {
                $tasks->save($task, $page === 'edit' ? $id : null);
                flash($page === 'edit' ? 'Task updated.' : 'Task created.');
                redirect();
            }
            http_response_code(422);
            render('task-form', compact('page','id','catalogs','task','errors') + ['title' => $titles[$page]]);
        }
        if ($action === 'delete_task' && $page === 'delete') {
            if ($id === null || !$tasks->find($id)) {
                fail_page(404, 'This task no longer exists.');
            }
            $tasks->delete($id);
            flash('Task deleted.');
            redirect();
        }
        if (($action === 'create_tag' && $page === 'tags') ||
            ($action === 'rename_tag' && $page === 'tag_edit')) {
            if ($page === 'tag_edit' && ($id === null || !$tagModel->find($id))) {
                fail_page(404, 'This tag no longer exists.');
            }
            $name = str_input($_POST, 'name');
            if ($name === '' || !valid_text($name, 50)) {
                $errors[] = 'Tag name is required and must contain at most 50 characters.';
            } else {
                try {
                    if ($action === 'create_tag') {
                        $tagModel->create($name);
                    } else {
                        $tagModel->rename($id, $name);
                    }
                    flash($action === 'create_tag' ? 'Tag created.' : 'Tag renamed.');
                    redirect(['page' => 'tags']);
                } catch (PDOException $error) {
                    if ((int) ($error->errorInfo[1] ?? 0) !== 1062) {
                        throw $error;
                    }
                    $errors[] = 'A tag with that name already exists.';
                }
            }
            http_response_code(422);
            $tagRows = $tagModel->withCounts();
            render($page === 'tags' ? 'tags' : 'tag-form',
                compact('page','id','name','errors','tagRows') + ['title' => $titles[$page]]);
        }
        if ($action === 'delete_tag' && $page === 'tag_delete') {
            if ($id === null || !$tagModel->find($id)) {
                fail_page(404, 'This tag no longer exists.');
            }
            $tagModel->delete($id);
            flash('Tag deleted. Tasks were kept.');
            redirect(['page' => 'tags']);
        }
        fail_page(400, 'Unknown form action.');
    }

    switch ($page) {
        case 'dashboard':
            $rows = $tasks->all($filter);
            $summary = $tasks->summary($filter);
            render('dashboard', compact('page','rows','summary','catalogs','filter') + ['title' => $titles[$page]]);
        case 'new':
        case 'edit':
            $task = $page === 'new' ? [
                'title'=>'', 'description'=>'', 'due_date'=>'', 'category_id'=>null,
                'priority_id'=>null, 'status_id'=>1, 'difficulty_id'=>null, 'period_id'=>null, 'tag_ids'=>[],
            ] : ($id ? $tasks->find($id) : null);
            if (!$task) {
                fail_page(404, 'This task does not exist.');
            }
            render('task-form', compact('page','id','task','catalogs','errors') + ['title'=>$titles[$page]]);
        case 'delete':
            $record = $id ? $tasks->find($id) : null;
            if (!$record) {
                fail_page(404, 'This task does not exist.');
            }
            render('confirm-delete', compact('page','id') + ['title'=>$titles[$page], 'recordName'=>$record['title'],'kind'=>'task']);
        case 'tags':
            $tagRows = $tagModel->withCounts();
            $name = '';
            render('tags', compact('page','tagRows','name','errors') + ['title'=>$titles[$page]]);
        case 'tag_edit':
        case 'tag_delete':
            $record = $id ? $tagModel->find($id) : null;
            if (!$record) {
                fail_page(404, 'This tag does not exist.');
            }
            if ($page === 'tag_delete') {
                render('confirm-delete', compact('page','id') + ['title'=>$titles[$page],'recordName'=>$record['name'],'kind'=>'tag']);
            }
            $name = $record['name'];
            render('tag-form', compact('page','id','name','errors') + ['title'=>$titles[$page]]);
        case 'reports':
            $summary = $tasks->summary($filter);
            $distributions = [];
            foreach (['status','priority','category','tag'] as $dimension) {
                $counts = $dimension === 'tag' ? $tasks->tagDistribution($filter) : $tasks->distribution($filter, $dimension);
                $byId = array_column($counts, 'total', 'id');
                foreach ($catalogs[$dimension] as $item) {
                    $distributions[$dimension][] = ['name' => $item['name'], 'count' => (int) ($byId[$item['id']] ?? 0)];
                }
                $distributions[$dimension] ??= [];
            }
            render('reports', compact('page','summary','distributions','catalogs','filter') + ['title'=>$titles[$page]]);
        case 'export':
            if ($filter->errors) {
                fail_page(400, 'Correct the filters before exporting.');
            }
            $rows = $tasks->all($filter);
            header('Content-Type: text/csv; charset=UTF-8');
            header('Content-Disposition: attachment; filename="tasks.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['ID','Title','Description','Category','Priority','Status','Difficulty','Estimated duration','Due date','Tags','Created','Updated'], ',', '"', '');
            foreach ($rows as $row) {
                $columns = [$row['id'],$row['title'],$row['description'],$row['category'],$row['priority'],$row['status'],
                    $row['difficulty'],$row['period'],$row['due_date'],implode('; ', array_column($row['tags'], 'name')),$row['created_at'],$row['updated_at']];
                fputcsv($output, array_map('csv_cell', $columns), ',', '"', '');
            }
            fclose($output);
            exit;
        default:
            fail_page(404, 'This page does not exist.');
    }
} catch (Throwable $error) {
    error_log('Task Manager: ' . $error->getMessage());
    fail_page(500, 'Something went wrong. Check the server configuration or try again later.');
}
