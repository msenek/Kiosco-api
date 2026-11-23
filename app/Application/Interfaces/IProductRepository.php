<?php
declare(strict_types=1);

namespace App\Application\Interfaces;

use App\Domain\Entities\Product;


interface IProductRepository
{
    public function createProduct(Product $product): Product;
    public function getAllProducts(): array;
}

