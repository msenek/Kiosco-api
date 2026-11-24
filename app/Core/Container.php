<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use App\Application\Products\CreateProduct\CreateProductHandler;
use App\Application\Products\CreateProduct\CreateProductValidator;
use App\Application\Products\GetAllProducts\GetAllProductsHandler;
use App\Infrastructure\Repository\ProductRepository;
use App\Api\Controllers\ProductsController;

class Container
{
    private ?PDO $pdo = null;

    public function pdo(): PDO
    {
        if ($this->pdo === null) {
            $ruta = dirname(__DIR__, 2) . '/' . env('DB_DATABASE');

            $this->pdo = new PDO('sqlite:' . $ruta);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->pdo->exec('PRAGMA foreign_keys = ON;');
        }

        return $this->pdo;
    }

    public function createProductHandler(): CreateProductHandler
    {
        return new CreateProductHandler(
            new ProductRepository($this->pdo()),
            new CreateProductValidator()
        );
    }

    public function getAllProductsHandler(): GetAllProductsHandler
    {
        return new GetAllProductsHandler(
            new ProductRepository($this->pdo())
        );
    }

    public function productsController(): ProductsController
    {
        return new ProductsController(
            $this->createProductHandler(),
            $this->getAllProductsHandler()
        );
    }
}