<?php
declare(strict_types=1);

namespace App\Application\Products\GetAllProducts;

use App\Application\Interfaces\IProductRepository;
use App\Application\Products\GetAllProducts\GetAllProductsResponseDto;

class GetAllProductsHandler
{
    private IProductRepository $products;

    public function __construct(IProductRepository $products)
    {
        $this->products = $products;
    }

    public function handle(): array
    {
        $responses = [];

        foreach($this->products->GetAllProducts() as $product)
            {
            $response = new GetAllProductsResponseDto();
            $response->id = $product->id;
            $response->name = $product->name;
            $response->priceCents = $product->priceCents;
            $response->stock = $product->stock;
            $responses[] = $response;
            }
        return $responses;

    }
}