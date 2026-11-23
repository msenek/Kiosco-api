<?php
declare(strict_types=1);

namespace App\Application\Products\CreateProduct;

use App\Application\Interfaces\IProductRepository;
use App\Domain\Entities\Product;

class CreateProductHandler 
{
    private IProductRepository $products;
    public function __construct(IProductRepository $products)
    {
        $this->products = $products;
    }


    public function handle(CreateProductRequestDto $request): CreateProductResponseDto
    {
        $product = new Product();
        $product->name = $request->name;
        $product->priceCents = $request->priceCents;
        $product->stock = $request->stock;

        $saved = $this->products->CreateProduct($product);

        $response = new CreateProductResponseDto();
        $response->id = $saved->id;
        $response->name = $saved->name;
        $response->priceCents = $saved->priceCents;
        $response->stock = $saved->stock;
        return $response;
    }
}