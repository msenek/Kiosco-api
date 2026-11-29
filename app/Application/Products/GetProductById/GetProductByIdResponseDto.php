<?php
declare(strict_types=1);

namespace App\Application\Products\GetProductById;

class GetProductByIdResponseDto
{
    public int $id = 0;
    public string $name = '';
    public int $priceCents = 0;
    public int $stock = 0;
}