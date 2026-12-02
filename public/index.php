<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';

use App\Application\Exceptions\ValidationException;  
use App\Application\Exceptions\DomainException;
use App\Core\Container;
use App\Core\Router;

$routes = require __DIR__ . '/../config/routes.php';

$router = new Router($routes);
try {
  $router->dispatch(
    $_SERVER['REQUEST_METHOD'],
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH),
    new Container()
 );
 } catch (ValidationException $e) {
    json_response(['message' => $e->getMessage(), 'errors' => $e->getErrors()], 422);
  } catch (DomainException $e) {
    json_response(['message' => $e->getMessage()], $e->getStatusCode());
} catch (\Throwable $e) {
    error_log($e->getMessage());
    json_response(['message' => 'Internal Exception.'], 500);
}