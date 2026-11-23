<?php
declare(strict_types=1);

use App\Core\Container;

return [
    'GET' => [
        '/products' => fn(Container $c) => $c->productsController()->GetAllProducts(),
    ],
    'POST' => [
        '/products' => fn(Container $c) => $c->ProductsController()->CreateProduct(),
    ],
    
];