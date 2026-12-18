<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Application\Exceptions\DomainException;
use App\Application\Exceptions\ValidationException;
use App\Core\Container;
use App\Core\Router;


$envFile = __DIR__ . '/../.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        $value = trim($value, "\"'");

        if ($key !== '' && getenv($key) === false) {
            putenv("{$key}={$value}");
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}


$isHttps = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
);

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',
    'secure'   => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$routes = require __DIR__ . '/../config/routes.php';
$router = new Router($routes);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$path   = is_string($path) && $path !== '' ? $path : '/';

try {
    $router->dispatch($method, $path, new Container());
} catch (ValidationException $e) {
    json_response([
        'message' => $e->getMessage(),
        'errors'  => $e->getErrors(),
    ], 422);
} catch (DomainException $e) {
    json_response(['message' => $e->getMessage()], $e->getStatusCode());
} catch (\Throwable $e) {
    error_log((string) $e);
    json_response(['message' => 'Internal Exception.'], 500);
}