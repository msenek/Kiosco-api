<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Products\CreateProduct\CreateProductHandler;
use App\Application\Products\CreateProduct\CreateProductRequestDto;
use App\Application\Products\DeleteProduct\DeleteProductHandler;
use App\Application\Products\GetAllProducts\GetAllProductsHandler;
use App\Application\Products\GetProductById\GetProductByIdHandler;
use App\Application\Products\UpdateProduct\UpdateProductHandler;
use App\Application\Products\UpdateProduct\UpdateProductRequestDto;
use App\Infrastructure\Middleware\AuthMiddleware;

class ProductsController
{
    private CreateProductHandler $createProduct;
    private GetAllProductsHandler $getAllProducts;
    private GetProductByIdHandler $getProductById;
    private UpdateProductHandler $updateProduct;
    private DeleteProductHandler $deleteProduct;
    private AuthMiddleware $authMiddleware;

    public function __construct(
        CreateProductHandler $createProduct,
        GetAllProductsHandler $getAllProducts,
        GetProductByIdHandler $getProductById,
        UpdateProductHandler  $updateProduct,
        DeleteProductHandler $deleteProduct,
        AuthMiddleware $authMiddleware,
        )
    {
        $this->createProduct = $createProduct;
        $this->getAllProducts = $getAllProducts;
        $this->getProductById = $getProductById;
        $this->updateProduct = $updateProduct;
        $this->deleteProduct = $deleteProduct;
        $this->authMiddleware = $authMiddleware;
    }

    public function createProduct(): void
    {
        $this->authMiddleware->requireRole('admin');
        $data = read_json_body();

        $response = $this->createProduct->handle(CreateProductRequestDto::fromArray($data));

        json_response($response, 201);
    }

    public function getAllProducts(): void
    {
        $this->authMiddleware->requireLogin();
        $response = $this->getAllProducts->handle();

          json_response($response, 200);
    }

    public function getProductById(int $id): void
    {
        $this->authMiddleware->requireLogin();
        $response = $this->getProductById->handle($id);

        json_response($response, 200);
    }

    public function updateProduct(int $id): void
    {
       $this->authMiddleware->requireRole('admin');
       $data = read_json_body();
       $response = $this->updateProduct->handle(UpdateProductRequestDto::fromArray($id, $data));
       json_response($response);
    }

    public function deleteProduct(int $id): void
    {
    $this->authMiddleware->requireRole('admin');
    $this->deleteProduct->handle($id);
    http_response_code(204);
    }

}