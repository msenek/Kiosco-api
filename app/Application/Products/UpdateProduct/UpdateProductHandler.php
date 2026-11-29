<?php
declare(strict_types=1);

namespace App\Application\Products\UpdateProduct;

use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\IProductRepository;

class UpdateProductHandler
{
    private IProductRepository $products;
    private UpdateProductValidator $validator;

    public function __construct(IProductRepository $products, UpdateProductValidator $validator)
    {
        $this->products = $products;
        $this->validator = $validator;
    }

     public function handle(UpdateProductRequestDto $request): UpdateProductResponseDto
    {
        $this->validator->validate($request);

        $product = $this->products->getProductById($request->id);

        if ($product === null) {
            throw new NotFoundException('El producto no existe.');
        }

        $product->name = $request->name;
        $product->priceCents = $request->priceCents;
        $product->stock = $request->stock;

        $this->products->updateProduct($product);

        $response = new UpdateProductResponseDto();
        $response->id = $product->id;
        $response->name = $product->name;
        $response->priceCents = $product->priceCents;
        $response->stock = $product->stock;
        return $response;
    }
}