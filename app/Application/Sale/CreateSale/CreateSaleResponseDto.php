<?php
declare(strict_types=1);

namespace App\Application\Sale\CreateSale;

class CreateSaleResponseDto
{
    public int $id = 0;
    public int $totalCents = 0;
    /** @var CreateSaleItemResponseDto[] */
    public array $items = [];
}