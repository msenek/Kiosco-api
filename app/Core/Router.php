<?php
declare(strict_types=1);

namespace App\Core;

use App\Application\Exceptions\NotFoundException;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function dispatch(string $method, string $path, Container $container): void
    {
        foreach ($this->routes[$method] ?? [] as $pattern => $action) {
            $params = $this->match($pattern, $path);

            if ($params !== null) {
                $action($container, $params);
                return;
            }
        }

        throw new NotFoundException('Ruta no encontrada.');
    }

    private function match(string $pattern, string $path): ?array
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern) . '$#';

        if (preg_match($regex, $path, $matches) !== 1) {
            return null;
        }

        return array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
    }
}