<?php
declare(strict_types=1);

namespace App\Domain\Entities;

class Product {
    public ?int $id = null;
    public string $name = '';
    public int $priceCents = 0;
    public int $stock = 0;

}