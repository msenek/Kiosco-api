<?php
declare(strict_types=1);

namespace App\Application\Products\GetProductById;

use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\IProductRepository;

class GetProductByIdHandler
{
    private IProductRepository $products;

    public function __construct(IProductRepository $products)
    {
        $this->products = $products;
    }

    public function handle(int $id): GetProductByIdResponseDto
    {
        $product = $this->products->getProductById($id);

  if ($product === null) 
        {
            throw new NotFoundException('Product Not Found.');
        }

        $response = new GetProductByIdResponseDto();
        
        $response->id = $product->id;
        $response->name = $product->name;
        $response->priceCents = $product->priceCents;
        $response->stock = $product->stock;
        return $response;
    }
}
