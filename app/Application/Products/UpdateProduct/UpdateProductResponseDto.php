<?php
declare(strict_types=1);

namespace App\Application\Products\UpdateProduct;

class UpdateProductResponseDto
{
    public int $id = 0;
    public string $name = '';
    public int $priceCents = 0;
    public int $stock = 0;
}