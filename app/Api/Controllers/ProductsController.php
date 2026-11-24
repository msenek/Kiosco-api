<?php
declare(strict_types=1);

namespace App\Api\Controllers;

use App\Application\Products\CreateProduct\CreateProductHandler;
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

    public function createProduct(): void
    {
        $data = read_json_body();

        $response = $this->createProduct->handle(CreateProductRequestDto::fromArray($data));

        json_response($data, $status = 200);
    }

    public function getAllProducts(): void
    {
        $response = $this->getAllProducts->handle();

          json_response($response, $status = 200);
    }
}