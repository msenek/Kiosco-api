<?php
declare(strict_types=1);

use App\Core\Container;

return [
    'POST' => [
        '/products' => fn(Container $c) => $c->ProductsController()->CreateProduct(),
    ],
];