<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#38205e">
    <title><?= e($title) ?> | Task Manager</title>
    <link rel="stylesheet" href="assets/style.css?v=purple1">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">✓</span> Task Manager</a>
        <nav aria-label="Main navigation">
            <a href="index.php"<?= in_array($page ?? '', ['dashboard','edit','delete'], true) ? ' aria-current="page"' : '' ?>>Tasks</a>
            <a href="<?= e(url(['page'=>'reports'])) ?>"<?= ($page ?? '') === 'reports' ? ' aria-current="page"' : '' ?>>Reports</a>
            <a href="<?= e(url(['page'=>'tags'])) ?>"<?= in_array($page ?? '', ['tags','tag_edit','tag_delete'], true) ? ' aria-current="page"' : '' ?>>Tags</a>
        </nav>
        <a class="button primary nav-new" href="<?= e(url(['page'=>'new'])) ?>">+ New task</a>
    </div>
</header>
<main id="main" class="container">
    <?php if ($flash): ?>
        <div class="notice <?= $flash['type'] === 'error' ? 'error' : 'success' ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>
