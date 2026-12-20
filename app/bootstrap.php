<?php
declare(strict_types=1);

require_once __DIR__ . '/Support/helpers.php';
spl_autoload_register(static function (string $class): void {
    if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*$/D', $class)) {
        return;
    }
    foreach ([__DIR__, __DIR__ . '/Models', __DIR__ . '/Support'] as $directory) {
        $file = $directory . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
