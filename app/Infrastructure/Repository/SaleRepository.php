<?php

declare(strict_types=1);

namespace App\Infrastructure\Repository;

use App\Application\Interfaces\ISaleRepository;
use App\Domain\Entities\Sale;
use App\Domain\Entities\SaleItem;
use PDO;


class SaleRepository implements ISaleRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }


    public function createSale(Sale $sale): Sale
    {
        $stmt = $this->pdo->prepare('INSERT INTO sales (user_id, total_cents) VALUES (:user_id, :total_cents)');
        $stmt->execute([
            'user_id' => $sale->userId,
            'total_cents' => $sale->totalCents,
        ]);

        $sale->id = (int) $this->pdo->lastInsertId();


        $itemStmt = $this->pdo->prepare('INSERT INTO sale_items 
        (sale_id, product_id, quantity, unit_price_cents) VALUES (:sale_id, :product_id, :quantity, :unit_price_cents)');

        foreach ($sale->items as $item) {
            $item->saleId = $sale->id;
            $itemStmt->execute([
                    'sale_id' => $item->saleId,
                    'product_id' => $item->productId,
                    'quantity' => $item->quantity,
                    'unit_price_cents' => $item->unitPriceCents
                ]);
        }
        return $sale;
    }


    public function getSaleById(int $id): ?Sale
    {
        $stmt = $this->pdo->prepare('SELECT id, user_id, total_cents FROM sales WHERE id = :id');
        $stmt->execute(['id' => $id]);
        //traigo array assoc
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $sale = new Sale();
        $sale->id = (int) $row['id'];
        $sale->userId = (int) $row['user_id'];
        $sale->totalCents = (int) $row['total_cents'];

        $stmt = $this->pdo->prepare(
            'SELECT id, sale_id, product_id, quantity, unit_price_cents
         FROM sale_items
         WHERE sale_id = :sale_id'
        );

        $stmt->execute(['sale_id' => $id]);

        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $itemRow) {
            $item = new SaleItem();

            $item->id = (int) $itemRow['id'];
            $item->saleId = (int) $itemRow['sale_id'];
            $item->productId = (int) $itemRow['product_id'];
            $item->quantity = (int) $itemRow['quantity'];
            $item->unitPriceCents = (int) $itemRow['unit_price_cents'];

            $sale->items[] = $item;
        }

        return $sale;
    }
}
