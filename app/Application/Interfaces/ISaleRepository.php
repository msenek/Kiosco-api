<?php
namespace App\Application\Interfaces;

use App\Domain\Entities\Sale;

interface ISaleRepository
{
    public function createSale(Sale $sale): Sale;
    public function getSaleById(int $id): ?Sale;
}