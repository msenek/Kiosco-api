<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Products\CreateProduct\CreateProductHandler;
use App\Application\Products\CreateProduct\CreateProductRequest;
use App\Application\Products\CreateProduct\CreateProductRequestDto;

class ProductsController
{
    private CreateProductHandler $createProduct;
    public function __construct(CreateProductHandler $createProduct)
    {
        $this->createProduct = $createProduct;
    }

    public function CreateProduct(): void
    {
        $data = json_decode(file_get_contents('php://input'), true) ?? [];

        $response = $this->createProduct->handle(CreateProductRequestDto::fromArray($data));

        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode($response);

    }
}