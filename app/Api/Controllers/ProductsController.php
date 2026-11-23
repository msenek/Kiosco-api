<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Products\CreateProduct\CreateProductHandler;
use App\Application\Products\CreateProduct\CreateProductRequest;
use App\Application\Products\CreateProduct\CreateProductRequestDto;
use App\Application\Products\GetAllProducts\GetAllProductsHandler;

class ProductsController
{
    private CreateProductHandler $createProduct;
    private GetAllProductsHandler $getAllProducts;
    public function __construct(CreateProductHandler $createProduct, GetAllProductsHandler $getAllProducts)
    {
        $this->createProduct = $createProduct;
        $this->getAllProducts = $getAllProducts;

    }

    public function CreateProduct(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        $response = $this->createProduct->handle(CreateProductRequestDto::fromArray($data));

        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode($response);
    }

    public function GetAllProducts(): void
    {
        $response = $this->getAllProducts->handle();

          http_response_code(200);
          header('Content-Type: application/json');
          echo json_encode($response);
    }
}