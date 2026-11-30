<?php
declare(strict_types=1);

namespace App\Domain\Entities;

class SaleItem
{
    public ?int $id = null;
    public int $saleId = 0;
    public int $productId = 0;
    public int $quantity = 0;
    public int $unitPriceCents = 0;
}