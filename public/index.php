<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Container;

$container = new Container();
$count = $container->pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();

header('Content-Type: application/json');
echo json_encode(['status' => 'ok', 'users' => (int) $count]);