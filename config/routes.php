<?php
declare(strict_types=1);

use App\Core\Container;

return [
    'GET' => [
        '/products'      => fn(Container $c, array $params) => $c->productsController()->getAllProducts(),
        '/products/{id}' => fn(Container $c, array $params) => $c->productsController()->getProductById((int) $params['id']),
        '/sales/{id}'    => fn(Container $c, array $params) => $c->salesController()->getSaleById((int) $params['id']),
    ],
    'POST' => [
        '/auth/login'  => fn(Container $c, array $params) => $c->authController()->login(),
        '/auth/logout' => fn(Container $c, array $params) => $c->authController()->logout(),

        '/products' => fn(Container $c, array $params) => $c->productsController()->createProduct(),
        '/sales' => fn(Container $c, array $params) => $c->salesController()->createSale(),
    ],
    'PUT' => [
        '/products/{id}' => fn(Container $c, array $params) => $c->productsController()->updateProduct((int) $params['id']),
    ],
    'DELETE' => [
        '/products/{id}' => fn(Container $c, array $params) => $c->productsController()->deleteProduct((int) $params['id']),
    ],
];