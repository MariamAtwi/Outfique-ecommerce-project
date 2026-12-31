<?php
namespace Orders;

use PDO, DomainException;

require_once __DIR__.'/../../core/bootstrap.php';
foreach (['models','services'] as $folder) {
    foreach (glob(__DIR__."/$folder/*.php") as $file) require_once $file;
}

function basePath(): string {
    $prefix = strstr($_SERVER['SCRIPT_NAME'] ?? '', '/public/', true);
    return $prefix === false ? '' : '/' . trim($prefix . '/public', '/');
}

function connect(string $database = ''): PDO {
    $cfg = require __DIR__.'/../../config/local.php';
    $database = $database ?: $cfg['db_name'];
    return new PDO("mysql:host={$cfg['db_host']};dbname=$database;charset=utf8mb4",
        $cfg['db_user'], $cfg['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
}

function db(): PDO {
    static $pdo;
    return $pdo ??= connect();
}

function query(string $sql, array $params = []): \PDOStatement {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function transaction(callable $work): mixed {
    db()->beginTransaction();
    try {
        $result = $work();
        db()->commit();
        return $result;
    } catch (\Throwable $error) {
        if (db()->inTransaction()) db()->rollBack();
        throw $error;
    }
}

function field(array $data, string $key): string {
    return is_string($data[$key] ?? null) ? trim($data[$key]) : '';
}

function positive(mixed $value): int {
    $number = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>4294967295]]);
    if (!$number) throw new DomainException('Choose a valid item and a positive quantity.');
    return $number;
}

function actor(bool $admin = false): int {
    $id = positive($_SESSION['user_id'] ?? null);
    $role = query('SELECT role FROM users WHERE id=?', [$id])->fetchColumn();
    if (!$role || ($admin && $role !== 'admin')) throw new DomainException('Access denied.');
    return $id;
}

function verifyPost(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['orders_token'])
        || !hash_equals($_SESSION['orders_token'], field($_POST,'csrf'))) {
        throw new DomainException('Please reload the page and try again.');
    }
}

if (PHP_SAPI !== 'cli') {
    ini_set('display_errors','0');
    if (session_status() !== PHP_SESSION_ACTIVE) session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Lax']);
    $_SESSION['orders_token'] ??= bin2hex(random_bytes(32));
    header('Cache-Control: no-store');
    header('Content-Type: text/html; charset=utf-8');
    set_exception_handler(function ($error) {
        http_response_code($error instanceof DomainException ? 403 : 503);
        echo $error instanceof DomainException ? 'Access denied or order unavailable.' : 'Store services are temporarily unavailable.';
    });
    require_once __DIR__.'/views.php';
}
