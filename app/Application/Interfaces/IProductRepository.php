<?php
declare(strict_types=1);

namespace App\Application\Interfaces;

use App\Domain\Entities\Product;


interface IProductRepository
{
    public function createProduct(Product $product): Product;
    public function getAllProducts(): array;
    public function getProductById(int $id): ?Product;
    public function updateProduct(Product $product): void;
    public function deleteProduct(int $id): bool;
    public function decreaseStock(int $productId, int $quantity): bool;
}

