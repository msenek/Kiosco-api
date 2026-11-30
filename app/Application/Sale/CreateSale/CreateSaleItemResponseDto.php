<?php
declare(strict_types=1);

namespace App\Application\Sale\CreateSale;

class CreateSaleItemResponseDto
{
    public int $productId = 0;
    public int $quantity = 0;
    public int $unitPriceCents = 0;
}