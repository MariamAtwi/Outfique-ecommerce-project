<?php
function db(): PDO {
    static $pdo;
    if (!$pdo) {
        $file = __DIR__.'/local.php';
        $c = require is_file($file) ? $file : __DIR__.'/local.example.php';
        $dsn = "mysql:host={$c['db_host']};port=".($c['db_port'] ?? 3306).";dbname={$c['db_name']};charset=utf8mb4";
        $pdo = new PDO($dsn, $c['db_user'], $c['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}

function queryDb(string $sql, array $args = []): PDOStatement {
    $stmt = db()->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}

function usesFullName(): bool {
    static $legacy;
    return $legacy ??= (bool)queryDb("SHOW COLUMNS FROM users LIKE 'full_name'")->fetch();
}

function accountColumns(): string {
    return usesFullName()
        ? "id, full_name, SUBSTRING_INDEX(full_name,' ',1) AS first_name, email, phone, role, created_at, is_active AS enabled"
        : "id, first_name, last_name, email, phone, role, created_at, status='active' AS enabled";
}

function passwordColumn(): string {
    return usesFullName() ? 'password_hash' : 'password';
}
