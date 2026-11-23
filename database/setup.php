<?php
declare(strict_types=1);

$dbPath = __DIR__ . '/database.sqlite';

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');
$pdo->exec(file_get_contents(__DIR__ . '/schema.sql'));

$tables = $pdo->query(
    "SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'"
)->fetchAll(PDO::FETCH_COLUMN);

echo 'Tablas: ' . implode(', ', $tables) . PHP_EOL;