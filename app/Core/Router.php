<?php
declare(strict_types=1);

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $method, string $path, Container $container): void
    {
        $action = $this->routes[$method][$path] ?? null;

        if ($action === null) {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['message' => 'Ruta no encontrada']);
            return;
        }

        $action($container);
    }
}