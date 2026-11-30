<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use App\Api\Controllers\ProductsController;
use App\Application\Products\CreateProduct\CreateProductHandler;
use App\Application\Products\CreateProduct\CreateProductValidator;
use App\Application\Products\GetAllProducts\GetAllProductsHandler;
use App\Application\Products\GetProductById\GetProductByIdHandler;
use App\Application\Products\UpdateProduct\UpdateProductHandler;
use App\Application\Products\UpdateProduct\UpdateProductValidator;
use App\Application\Products\DeleteProduct\DeleteProductHandler;
use App\Api\Controllers\SalesController;
use App\Application\Sale\CreateSale\CreateSaleHandler;
use App\Application\Sale\CreateSale\CreateSaleValidator;
use App\Infrastructure\Repository\SaleRepository;
use App\Infrastructure\Repository\ProductRepository;
use App\Infrastructure\Persistence\TransactionManager;
use App\Application\Sale\GetSaleById\GetSaleByIdHandler;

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
        return new GetAllProductsHandler(new ProductRepository($this->pdo()));
    }

    public function getProductByIdHandler(): GetProductByIdHandler
    {
        return new GetProductByIdHandler(new ProductRepository($this->pdo()));
    }

    public function updateProductHandler(): UpdateProductHandler
    {
    return new UpdateProductHandler(
        new ProductRepository($this->pdo()),
        new UpdateProductValidator()
    );
    }

    public function deleteProductHandler(): DeleteProductHandler
    {
    return new DeleteProductHandler(new ProductRepository($this->pdo()));
    }

    public function productsController(): ProductsController
    {
        return new ProductsController(
            $this->createProductHandler(),
            $this->getAllProductsHandler(),
            $this->getProductByIdHandler(),
            $this->updateProductHandler(),
            $this->deleteProductHandler()
        );
    }

    public function createSaleHandler(): CreateSaleHandler
{
    $pdo = $this->pdo();

    return new CreateSaleHandler(
        new SaleRepository($pdo),
        new ProductRepository($pdo),
        new TransactionManager($pdo),
        new CreateSaleValidator()
    );
}

public function salesController(): SalesController
{
    return new SalesController(
        $this->createSaleHandler(),
        $this->getSaleByIdHandler()
        );
}

public function getSaleByIdHandler(): GetSaleByIdHandler
{
    return new GetSaleByIdHandler(
        new SaleRepository($this->pdo())
    );
}
}