<?php
declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Interfaces\IProductRepository;
use App\Domain\Entities\Product;
use Override;
use PDO;

class ProductRepository implements IProductRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function createProduct(Product $product): Product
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

    public function getAllProducts(): array
    {
        $stmt = $this->pdo->query('SELECT id, name, price_cents, stock FROM products WHERE is_active = 1 ORDER BY id');

        $products = [];
        foreach ($stmt->fetchAll() as $row)
            {
                $product = new Product();
                $product->id = (int) $row['id'];
                $product->name = $row['name'];
                $product->priceCents = (int) $row['price_cents'];
                $product->stock = (int) $row['stock'];
                $products[] = $product;
            }
        return $products;
            
    }
    
    public function getProductById(int $id): ?Product
    {
        $stmt = $this->pdo->prepare('SELECT id, name, price_cents, stock FROM products WHERE id = :id AND is_active = 1');
        $stmt->execute(['id' => $id]);

        $row = $stmt->fetch();

        if ($row === false)
            {
                return null;
            }

        $product = new Product();
            $product->id = (int) $row['id'];
            $product->name = $row['name'];
            $product->priceCents = (int) $row['price_cents'];
            $product->stock = (int) $row['stock'];


        return $product;

    }

public function updateProduct(Product $product): void
{
    $stmt = $this->pdo->prepare(
        'UPDATE products
         SET name = :name, price_cents = :price_cents, stock = :stock
         WHERE id = :id AND is_active = 1'
    );
    $stmt->execute([
        'name' => $product->name,
        'price_cents' => $product->priceCents,
        'stock' => $product->stock,
        'id' => $product->id,
    ]);
}

public function deleteProduct(int $id): bool
{
    $stmt = $this->pdo->prepare(
        'UPDATE products SET is_active = 0 WHERE id = :id AND is_active = 1'
    );
    $stmt->execute(['id' => $id]);

    return $stmt->rowCount() > 0;
}

	public function decreaseStock(int $productId, int $quantity): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE products SET stock = stock - :quantity WHERE id = :id AND is_active = 1 AND stock >= :require'
        );
        $stmt->execute([
            'id' => $productId,
            'require' => $quantity,
            'quantity' => $quantity
        ]);

        return $stmt->rowCount() > 0;
    }

}
