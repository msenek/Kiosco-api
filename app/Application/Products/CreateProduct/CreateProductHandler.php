<?php
declare(strict_types=1);

namespace App\Application\Products\CreateProduct;

use App\Application\Interfaces\IProductRepository;
use App\Domain\Entities\Product;

class CreateProductHandler 
{
    private IProductRepository $products;
    private CreateProductValidator $validator;

    public function __construct(IProductRepository $products, CreateProductValidator $validator)
    {
        $this->products = $products;
        $this->validator = $validator;

    }


    public function handle(CreateProductRequestDto $request): CreateProductResponseDto
    {
        $this->validator->validate($request);

        
        $product = new Product();
        $product->name = $request->name;
        $product->priceCents = $request->priceCents;
        $product->stock = $request->stock;

        $saved = $this->products->createProduct($product);

        $response = new CreateProductResponseDto();
        $response->id = $saved->id;
        $response->name = $saved->name;
        $response->priceCents = $saved->priceCents;
        $response->stock = $saved->stock;
        return $response;
    }
}