<?php
declare(strict_types=1);

final class Database
{
    public static function connect(): PDO
    {
        $localPath = dirname(__DIR__) . '/config/local.php';
        $local = is_file($localPath) ? require $localPath : [];
        $setting = static function (string $env, string $key, mixed $default) use ($local): mixed {
            $value = getenv($env);
            return $value !== false ? $value : ($local[$key] ?? $default);
        };
        $host = $setting('DB_HOST', 'host', '127.0.0.1');
        $port = (int) $setting('DB_PORT', 'port', 3306);
        $database = $setting('DB_NAME', 'database', 'task_manager');
        $user = $setting('DB_USER', 'username', 'task_app');
        $password = $setting('DB_PASSWORD', 'password', '');
        $timezone = $setting('APP_TIMEZONE', 'timezone', 'Asia/Baku');
        date_default_timezone_set($timezone);

        $pdo = new PDO(
            "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4",
            $user, $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );f
        // Keep PHP dates and SQL CURRENT_DATE in agreement.
        $offset = (new DateTimeImmutable())->format('P');
        $stmt = $pdo->prepare('SET time_zone = ?');
        $stmt->execute([$offset]);
        return $pdo;
    }
}
