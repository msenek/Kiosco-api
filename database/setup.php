<?php
declare(strict_types=1);

$dbPath = __DIR__ . '/database.sqlite';

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$insertUser = $pdo->prepare(
    'INSERT OR IGNORE INTO users (name, email, password_hash, role)
     VALUES (:name, :email, :hash, :role)'
);
$insertUser->execute([
    'name' => 'Admin',
    'email' => 'admin@kiosco.local',
    'hash' => password_hash('admin123', PASSWORD_DEFAULT),
    'role' => 'admin',
]);
$insertUser->execute([
    'name' => 'Cajero',
    'email' => 'cajero@kiosco.local',
    'hash' => password_hash('cajero123', PASSWORD_DEFAULT),
    'role' => 'cashier',
]);

$tables = $pdo->query(
    "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'"
)->fetchAll(PDO::FETCH_COLUMN);

echo 'Tablas: ' . implode(', ', $tables) . PHP_EOL;