<?php
declare(strict_types=1);

namespace App\Application\Products\DeleteProduct;

use App\Application\Exceptions\NotFoundException;
use App\Application\Interfaces\IProductRepository;

class DeleteProductHandler
{
    private IProductRepository $products;

    public function __construct(IProductRepository $products)
    {
        $this->products = $products;
    }

    public function handle(int $id): void
    {
        if (!$this->products->deleteProduct($id)) {
            throw new NotFoundException('Product not found.');
        }
    }
}