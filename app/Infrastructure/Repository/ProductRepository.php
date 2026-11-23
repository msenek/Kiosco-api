<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Interfaces\IProductRepository;
use App\Domain\Entities\Product;
use PDO;

class ProductRepository implements IProductRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function CreateProduct(Product $product): Product
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO products (name, price_cents, stock)
            VALUES (:name, :price_cents, :stock)'
        );
        $stmt->execute([
            'name' => $product->name,
             'price_cents' => $product->priceCents,
            'stock' => $product->stock,
        ]);

        $product->id = (int) $this->pdo->lastInsertId();
        return $product;
    }

}