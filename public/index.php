<?php
require __DIR__ . '/../vendor/autoload.php';

use App\Core\Container;
use App\Core\Router;

$routes = require __DIR__ . '/../config/routes.php';

$router = new Router($routes);
$router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    new Container()
);