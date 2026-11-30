<?php
declare(strict_types=1);

namespace App\Application\Sale\GetSaleById;

class GetSaleByIdResponseDto
{
    public int $id = 0;
    public int $userId = 0;
    public int $totalCents = 0;
    /** @var GetSaleByIdItemResponseDto[] */
    public array $items = [];
}