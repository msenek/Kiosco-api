<?php
declare(strict_types=1);

namespace App\Domain\Entities;

class Sale
{
    public ?int $id = null;
    public int $userId = 0;
    public int $totalCents = 0;
    /** @var SaleItem[] */
    public array $items = [];
}